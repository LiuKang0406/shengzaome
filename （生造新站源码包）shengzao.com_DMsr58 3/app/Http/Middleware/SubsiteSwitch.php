<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * SubsiteSwitch
 * ------------------------------------------------------------
 * 同一域名下通过路径前缀（如 /user1/、/user2/）切换联系人信息。
 *
 * 工作流：
 *   1. 读 REQUEST_URI 第一段，匹配 config('subsites') 中声明的 slug
 *   2. 命中 → 剥掉前缀，改写 REQUEST_URI，让后续路由正常匹配 /、/{category} 等
 *      同时在容器里绑定当前 subsite slug 与对应 Company 覆盖数据
 *   3. subsite 模式下用 output buffer 智能改写响应中的绝对路径，
 *      让 href="/about" 自动变成 href="/user1/about"（排除静态资源/协议 URL）
 *
 * 配套改 CommonController View Composer（merge overrides + 导航 controller 前缀）。
 * header.blade.php 里手动改的 href="{{ $base_href }}" 是冗余但安全的双保险。
 * ------------------------------------------------------------
 */
class SubsiteSwitch
{
    // 这些目录下的资源永远不改写前缀（静态资源 + 后台）
    private const SKIP_DIRS = [
        '/Static/', '/Uploads/', '/uploads/', '/images/', '/img/',
        '/css/', '/js/', '/system/', '/vendor/', '/storage/',
        '/favicon', '/apple-', // favicon / app icons
    ];

    public function handle($request, Closure $next)
    {
        // 0) 后台路由直接跳过（/system/* /admin/* /Uploads /Static /video-files 等）
        //    避免剥前缀 + 改 forceRootUrl 干扰上传、视频等 API 请求
        $path = $request->getPathInfo();
        $skipPrefixes = ['/system/', '/admin/', '/Uploads/', '/Static/', '/video-files/'];
        foreach ($skipPrefixes as $p) {
            if (str_starts_with($path, $p)) {
                return $next($request);
            }
        }

        // 1) 取出子站白名单（slug => overrides[]）
        $subsites = config('subsites', []);

        // 2) 解析 URI 第一段
        $firstSlash = strpos($path, '/', 1);
        $firstSeg = $firstSlash === false
            ? substr($path, 1)
            : substr($path, 1, $firstSlash - 1);

        $subsite = null;
        if ($firstSeg !== '' && isset($subsites[$firstSeg])) {
            $subsite = $firstSeg;
        }

        // 3) 剥前缀：改 REQUEST_URI + 清所有 Symfony memoized 属性缓存
        if ($subsite !== null) {
            $strippedPath = $firstSlash === false ? '/' : substr($path, $firstSlash);
            $request->server->set('REQUEST_URI', $strippedPath);

            // 反射清空所有可能被 memoize 的属性，让 getPathInfo()/getRequestUri() 重新从 server 解析
            foreach (['pathInfo', 'requestUri', 'baseUrl', 'basePath'] as $propName) {
                try {
                    $ref = new \ReflectionProperty($request, $propName);
                    $ref->setAccessible(true);
                    $ref->setValue($request, null);
                } catch (\ReflectionException $e) {
                    // 属性不存在于当前类层级（比如某些 Laravel 版本 override 了），跳过
                }
            }
        }

        $activeRequest = $request;

        // 4) 容器绑定 / URL 前缀 —— 必须在 $next() 之前
        app()->instance('request', $activeRequest);
        app()->instance('app.subsite', $subsite);
        app()->instance('app.subsite_overrides',
            $subsite !== null ? $subsites[$subsite] : []);

        $baseHref = $subsite !== null ? '/' . $subsite . '/' : '/';
        view()->share('base_href', $baseHref);
        view()->share('subsite', $subsite);

        if ($subsite !== null) {
            $currentHost = app('url')->to('/');
            app('url')->forceRootUrl(rtrim($currentHost, '/') . '/' . $subsite);
        }

        // 5) 执行下游
        $response = $next($activeRequest);

        // 6) 响应后改写 href/action 绝对路径（让硬编码 href="/xxx" 自动带前缀）
        if ($subsite !== null && $response instanceof Response) {
            $content = $response->getContent();
            $rewritten = self::rewriteAbsoluteLinks($content, $subsite);
            if ($rewritten !== $content) {
                $response->setContent($rewritten);
            }
        }

        return $response;
    }

    /**
     * 把响应里所有 href/action 指向"前端路由"的绝对路径改写为带 subsite 前缀。
     *
     * 规则：
     *   ✅ href="/about"          → href="/user1/about"
     *   ✅ href="/"               → href="/user1"
     *   ❌ href="/Static/xxx"     → 不动（静态资源）
     *   ❌ href="/about.jpg"      → 不动（带扩展名）
     *   ❌ href="https://..."     → 不动（协议 URL）
     *   ❌ href="#section"        → 不动（锚点）
     */
    public static function rewriteAbsoluteLinks(string $buffer, string $subsite): string
    {
        $skipDirs = self::SKIP_DIRS;
        $skipExts = ['.jpg', '.jpeg', '.png', '.gif', '.svg', '.webp', '.ico',
                     '.css', '.js', '.woff', '.woff2', '.ttf', '.eot', '.otf',
                     '.pdf', '.doc', '.xls', '.zip', '.mp4', '.mp3'];

        $prefix = '/' . $subsite;

        return preg_replace_callback(
            '#\b(href|action)\s*=\s*["\'](/[^"\']+)["\']#i',
            function ($m) use ($prefix, $skipDirs, $skipExts, $subsite) {
                $attr  = strtolower($m[1]); // href / action
                $path  = $m[2];             // /xxx 或 /
                $full  = $m[0];

                // 1) 已经带了 subsite 前缀（可能是 composer prepend 或 base_href 注入的）
                if (str_starts_with($path, $prefix)) {
                    return $full;
                }
                // 2) 锚点 / 协议（不会出现，因为 regex 只匹配 "/..."，保险起见）
                if ($path === '#' || str_starts_with($path, '//')) {
                    return $full;
                }
                // 3) 已知静态/后台目录
                foreach ($skipDirs as $d) {
                    if (str_starts_with($path, $d)) {
                        return $full;
                    }
                }
                // 4) 带扩展名（.html 特例：前端路由的 .html 后缀保留，但不加前缀？
                //    不，前端 article 路由就是 /xxx/123.html —— 要加前缀。
                //    只跳过明显的资源扩展名）
                $pathLower = strtolower($path);
                foreach ($skipExts as $ext) {
                    if (str_ends_with($pathLower, $ext)) {
                        return $full;
                    }
                }

                // 5) 命中 → 加前缀
                $newPath = $path === '/' ? $prefix : $prefix . $path;
                return $attr . '="' . $newPath . '"';
            },
            $buffer
        );
    }
}

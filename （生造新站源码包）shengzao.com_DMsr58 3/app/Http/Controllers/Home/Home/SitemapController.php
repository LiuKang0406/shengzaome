<?php
namespace App\Http\Controllers\Home\Home;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Models\Article;
use App\Models\Column;

class SitemapController
{
    /**
     * 动态生成 XML sitemap
     * 路由: GET /sitemap.xml
     */
    public function xml()
    {
        $base = rtrim(config('app.url', 'https://shengzaome.com'), '/');

        $urls = [];

        // 首页
        $urls[] = [
            'loc'        => $base . '/',
            'lastmod'    => date('Y-m-d'),
            'changefreq' => 'daily',
            'priority'   => '1.0',
        ];

        // 所有启用的栏目
        $columns = Column::where('state', '1')
            ->where('controller', '!=', '')
            ->get();

        foreach ($columns as $col) {
            $urls[] = [
                'loc'        => $base . '/' . ltrim($col->controller, '/'),
                'lastmod'    => $col->updated_at ? $col->updated_at->format('Y-m-d') : date('Y-m-d'),
                'changefreq' => 'weekly',
                'priority'   => '0.8',
            ];
        }

        // 所有已发布文章（最多 5000）
        $articles = Article::where([
            ['state', '1'],
            ['is_delete', '1']
        ])->orderBy('id', 'desc')->take(5000)->get();

        foreach ($articles as $art) {
            if (!$art->article_column) continue;
            $urls[] = [
                'loc'        => $base . '/' . ltrim($art->article_column->controller, '/') . '/' . ($art->slug ?: $art->id) . '.html',
                'lastmod'    => $art->updated_at ? $art->updated_at->format('Y-m-d') : $art->created_at->format('Y-m-d'),
                'changefreq' => 'monthly',
                'priority'   => '0.6',
            ];
        }

        // 构建 XML
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= "    <lastmod>{$u['lastmod']}</lastmod>\n";
            $xml .= "    <changefreq>{$u['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$u['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return Response::make($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * 视频 sitemap：http://www.google.com/schemas/sitemap-video/1.1
     * 路由: GET /sitemap-video.xml
     */
    public function videoXml()
    {
        $base = rtrim(config('app.url', 'https://shengzaome.com'), '/');

        $videoColumnIds = Column::where('state', '1')
            ->where('template_article', 'video-article')
            ->pluck('id')->all();

        $articles = Article::whereIn('cid', $videoColumnIds)
            ->where([['state', '1'], ['is_delete', '1']])
            ->orderBy('id', 'desc')->take(2000)->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"'
              . ' xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">' . "\n";

        foreach ($articles as $art) {
            if (!$art->article_column) continue;

            $content = (string) $art->content;
            $src = '';
            if (preg_match('#<source[^>]*src=["\']([^"\']+)["\']#i', $content, $m)) {
                $src = $m[1];
            } elseif (preg_match('#<video[^>]*src=["\']([^"\']+)["\']#i', $content, $m)) {
                $src = $m[1];
            }
            if ($src === '') continue;

            $loc = $base . '/' . ltrim($art->article_column->controller, '/') . '/' . ($art->slug ?: $art->id) . '.html';
            $thumb = !empty($art->litpic) ? $base . '/' . ltrim($art->litpic, '/') : $base . '/Static/Home/imgs/logo.png';
            $title = trim(strip_tags($art->title));
            $desc = mb_substr(trim(strip_tags($art->description ?: $art->title)), 0, 200);
            $contentLoc = preg_match('#^https?://#i', $src)
                ? $src
                : $base . '/' . ltrim($this->encodePath($src), '/');
            $pubDate = optional($art->created_at)->toIso8601String();

            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= "    <video:video>\n";
            $xml .= "      <video:thumbnail_loc>" . htmlspecialchars($thumb, ENT_XML1, 'UTF-8') . "</video:thumbnail_loc>\n";
            $xml .= "      <video:title>" . htmlspecialchars($title, ENT_XML1, 'UTF-8') . "</video:title>\n";
            $xml .= "      <video:description>" . htmlspecialchars($desc, ENT_XML1, 'UTF-8') . "</video:description>\n";
            $xml .= "      <video:content_loc>" . htmlspecialchars($contentLoc, ENT_XML1, 'UTF-8') . "</video:content_loc>\n";
            if ($pubDate) {
                $xml .= "      <video:publication_date>" . htmlspecialchars($pubDate, ENT_XML1, 'UTF-8') . "</video:publication_date>\n";
            }
            $xml .= "    </video:video>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return Response::make($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * 按路径逐段做 URL 编码（兼容中文/空格文件名）
     */
    private function encodePath($path)
    {
        // 数据库里部分地址已是百分号编码，避免二次编码（%25E7）
        if (preg_match('/%[0-9A-Fa-f]{2}/', $path)) {
            return $path;
        }
        return implode('/', array_map('rawurlencode', explode('/', $path)));
    }

    /**
     * 动态生成 sitemap.txt（兼容旧爬虫）
     */
    public function txt()
    {
        $base = rtrim(config('app.url', 'https://shengzaome.com'), '/');
        $lines = [$base . '/'];

        $columns = Column::where('state', '1')->where('controller', '!=', '')->get();
        foreach ($columns as $col) {
            $lines[] = $base . '/' . ltrim($col->controller, '/');
        }

        $articles = Article::where([['state', '1'], ['is_delete', '1']])
            ->orderBy('id', 'desc')->take(5000)->get();
        foreach ($articles as $art) {
            if (!$art->article_column) continue;
            $lines[] = $base . '/' . ltrim($art->article_column->controller, '/') . '/' . ($art->slug ?: $art->id) . '.html';
        }

        return Response::make(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}

<!DOCTYPE html>
<html lang="{{ $html_lang }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    @php
        // ===== 视频 URL 识别辅助函数 =====
        if (!function_exists('convertYoutubeUrl')) {
            function convertYoutubeUrl($url) {
                $url = trim($url);
                // youtube.com/watch?v=XXX、shorts/XXX、embed/XXX、live/XXX、youtu.be/XXX
                $pattern = '~(?:youtube\.com/(?:shorts/|watch\?v=|embed/|live/)|youtu\.be/)([a-zA-Z0-9_-]{11})~i';
                if (preg_match($pattern, $url, $m)) {
                    return 'https://www.youtube.com/embed/' . $m[1];
                }
                // 纯 11 位 ID
                if (preg_match('~^[a-zA-Z0-9_-]{11}$~', $url)) {
                    return 'https://www.youtube.com/embed/' . $url;
                }
                return '';
            }
        }
        if (!function_exists('convertVimeoUrl')) {
            function convertVimeoUrl($url) {
                $url = trim($url);
                $pattern = '~(?:vimeo\.com/|player\.vimeo\.com/video/)(\d+)~i';
                if (preg_match($pattern, $url, $m)) {
                    return 'https://player.vimeo.com/video/' . $m[1];
                }
                return '';
            }
        }
        if (!function_exists('detectVideoSource')) {
            function detectVideoSource($url) {
                $yt = convertYoutubeUrl($url);
                if ($yt !== '') {
                    preg_match('~embed/([a-zA-Z0-9_-]{11})~', $yt, $m);
                    $poster = $m ? "https://img.youtube.com/vi/{$m[1]}/hqdefault.jpg" : '';
                    return ['type' => 'youtube', 'embed' => $yt, 'poster' => $poster];
                }
                $vm = convertVimeoUrl($url);
                if ($vm !== '') {
                    return ['type' => 'vimeo', 'embed' => $vm, 'poster' => ''];
                }
                return null;
            }
        }
        if (!function_exists('extractVideoFromContent')) {
            function extractVideoFromContent($html) {
                // 1. iframe embed（YouTube/Vimeo/或其他）
                if (preg_match('#<iframe[^>]*src=["\']([^"\']+)["\'][^>]*>.*?</iframe>#is', $html, $m)) {
                    return ['src' => $m[1], 'kind' => 'iframe'];
                }
                // 2. <video src>
                if (preg_match('#<video[^>]*src=["\']([^"\']+)["\']#i', $html, $m)) {
                    return ['src' => $m[1], 'kind' => 'video'];
                }
                // 3. <source src>
                if (preg_match('#<source[^>]*src=["\']([^"\']+)["\']#i', $html, $m)) {
                    return ['src' => $m[1], 'kind' => 'video'];
                }
                // 4. href 里的 YouTube/Vimeo 链接
                if (preg_match('#href=["\']([^"\']*(?:youtube\.com|youtu\.be|vimeo\.com)[^"\']*)["\']#i', $html, $m)) {
                    return ['src' => $m[1], 'kind' => 'link'];
                }
                // 5. 正文中裸写的 YouTube/Vimeo URL
                if (preg_match('#(https?://[^\s<>"\')]+(?:youtube\.com|youtu\.be|vimeo\.com)[^\s<>"\')]*)#i', $html, $m)) {
                    return ['src' => $m[1], 'kind' => 'link'];
                }
                return null;
            }
        }

        $baseUrl = rtrim(config('app.url', 'https://shengzaome.com'), '/');
        $seo_title = $article->title . ' | ' . ($category->type_name ?? '');
        $seo_keywords = $article->keywords ?? $category->keywords ?? '';
        $seo_description = $article->description ?? ($article->title ?? '');
        $seo_type = 'video.other';
        $seo_image = !empty($article->litpic) ? url($article->litpic) : $baseUrl . '/Static/Home/imgs/logo.png';

        // 从正文提取视频地址，播放器单独输出（观看页）
        $rawContent = (string) $article->content;
        $videoInfo = extractVideoFromContent($rawContent);

        $videoSrc = '';           // 原始提取到的 src
        $videoType = 'local';     // youtube / vimeo / local
        $videoEmbed = '';         // 最终 embed URL（iframe 用）
        $videoPoster = '';        // 海报图（YouTube 自动生成）
        $contentHtml = trim($rawContent); // 从正文里移除播放器标记后的内容

        if ($videoInfo) {
            $videoSrc = $videoInfo['src'];

            // 先尝试 YouTube/Vimeo 识别
            $detected = detectVideoSource($videoSrc);
            if ($detected) {
                $videoType = $detected['type'];
                $videoEmbed = $detected['embed'];
                $videoPoster = $detected['poster'];
            } elseif ($videoInfo['kind'] === 'iframe' && preg_match('#^https?://#i', $videoSrc)) {
                // 其他 iframe（比如 Bilibili 等），直接透传
                $videoType = 'iframe';
                $videoEmbed = $videoSrc;
            } else {
                // 本地视频 mp4
                $videoType = 'local';
            }

            // 从正文移除第一个视频块（iframe 或 <video>），正文其余部分保留
            if ($videoInfo['kind'] === 'iframe') {
                $contentHtml = preg_replace('#<iframe\b.*?</iframe>#is', '', $contentHtml, 1);
            } else {
                $contentHtml = preg_replace('#<video\b.*?</video>#is', '', $contentHtml, 1);
            }
            $contentHtml = trim($contentHtml);
        }

        // 本地视频的 URL 处理（保持原有逻辑）
        $encodePath = function ($path) {
            if (preg_match('/%[0-9A-Fa-f]{2}/', $path)) {
                return $path;
            }
            return implode('/', array_map('rawurlencode', explode('/', $path)));
        };
        $localVideoUrl = '';
        $localVideoEncoded = '';
        $videoExt = '';
        $localCanPlay = true;
        $mimeMap = ['mp4'=>'video/mp4','webm'=>'video/webm','ogg'=>'video/ogg','m4v'=>'video/mp4','mov'=>'video/quicktime'];
        if ($videoType === 'local' && $videoSrc !== '') {
            $localVideoEncoded = $encodePath($videoSrc);
            if (preg_match('#^https?://#i', $videoSrc)) {
                $localVideoUrl = $videoSrc;
            } else {
                $localVideoUrl = $baseUrl . '/' . ltrim($localVideoEncoded, '/');
            }
            $videoExt = strtolower(pathinfo(parse_url($videoSrc, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION) ?: 'mp4');
            $localCanPlay = in_array($videoExt, ['mp4','webm','ogg','m4v'], true);
        }

        $watchUrl = $baseUrl . '/' . ltrim($category->controller, '/') . '/' . $article->id . '.html';

        $seo_video = null;
        if ($videoSrc) {
            $contentUrl = ($videoType === 'local') ? $localVideoUrl : (($videoType === 'youtube') ? convertYoutubeUrl($videoSrc) : '');
            $seo_video = [
                '@context' => 'https://schema.org',
                '@type' => 'VideoObject',
                'name' => $article->title,
                'description' => mb_substr(trim(strip_tags($seo_description)), 0, 200),
                'thumbnailUrl' => [$videoPoster ?: $seo_image],
                'uploadDate' => optional($article->created_at)->toIso8601String(),
            ];
            if ($contentUrl) {
                $seo_video['contentUrl'] = $contentUrl;
                $seo_video['embedUrl'] = $contentUrl;
            } else {
                $seo_video['embedUrl'] = $watchUrl;
            }
        }
    @endphp
    @include('Home.Public.seo-head')
    @include('Home.Public.resouce')
</head>

<body>
    @include('Home.Public.header')

    <div class="container">
        <div class="row">
            <div class="left">
                @include('Home.Public.left')
            </div>
            <div class="right">
                @include('Home.Public.breadmenu')

                <div class="articleArticle videoWatch">
                    <h1>{{$article->title}}</h1>
                    <div class="info">
                        <small>Published: <time datetime="{{$article->created_at->toIso8601String()}}">{{date('Y-m-d',strtotime($article->created_at))}}</time></small>
                        <small>Views: {{$article->click}}</small>
                        <small class="back" onclick="history.back()">Back</small>
                    </div>

                    @if ($videoSrc)
                    <div class="videoPlayer">
                        @if ($videoType === 'youtube' || $videoType === 'vimeo' || $videoType === 'iframe')
                        <!-- YouTube / Vimeo / 其他 iframe 嵌入 -->
                        <div class="videoIframe" style="position:relative;width:100%;padding-bottom:56.25%;height:0;overflow:hidden;background:#000;">
                            <iframe src="{{ $videoEmbed }}"
                                    style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen
                                    loading="lazy"></iframe>
                        </div>
                        @else
                        @if ($localCanPlay)
                        <!-- 本地可播放视频 (mp4/webm/ogg/m4v) -->
                        <video controls preload="metadata" playsinline
                               @if (!empty($article->litpic)) poster="{{ url($article->litpic) }}" @endif>
                            <source src="{{ $localVideoEncoded }}" type="{{ $mimeMap[$videoExt] ?? 'video/mp4' }}">
                        </video>
                        @else
                        <!-- 浏览器不支持的格式 (mov/avi等)：降级为下载 -->
                        <div style="padding:30px 20px;text-align:center;background:#f5f5f5;border-radius:8px;border:1px solid #e0e0e0;margin:15px 0;">
                            <p style="color:#555;font-size:15px;margin:0 0 15px 0;">⚠ This video format (.{{ $videoExt }}) cannot be played directly in web browsers. Please download and watch locally.</p>
                            <a href="{{ $localVideoEncoded }}" download style="display:inline-block;padding:12px 30px;background:#1a73e8;color:#fff;text-decoration:none;border-radius:6px;font-size:14px;">⬇ Download Video</a>
                        </div>
                        @endif
                        @endif
                    </div>
                    @endif

                    <div class="desc">Summary: {{$article->description}}</div>
                    @if ($contentHtml !== '')
                    <article>{!! \App\Models\Article::applyAutoLink($contentHtml, $article->autolink ?? '0') !!}</article>
                    @endif

                    @php
                        $waNumber = $company->whatsapp_number ?? '8618103718582';
                        $waText = rawurlencode('Inquiry Source: ' . url()->current());
                    @endphp
                    <div class="zxLink">
                        <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener">Contact Us</a>
                        <a class="msgLink" href="/message?model={{ urlencode($article->conf_data['arccfg_xinghao'] ?? '') }}" target="_blank">Leave a Message</a>
                        <p>24/7 Free Hotline {{$company->company_400}}</p>
                    </div>
                </div>
                <div class="prevNext">
                    <ul>
                        {!!$article::prev($article->id,$category->id)!!}
                        {!!$article::next($article->id,$category->id)!!}
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @include('Home.Public.footer')
    @include('Home.Public.footerjs')

</body>

</html>

<!DOCTYPE html>
<html lang="{{ $html_lang }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    @php
        $baseUrl = rtrim(config('app.url', 'https://shengzaome.com'), '/');
        $seo_title = $article->title . ' | ' . ($category->type_name ?? '');
        $seo_keywords = $article->keywords ?? $category->keywords ?? '';
        $seo_description = $article->description ?? ($article->title ?? '');
        $seo_type = 'video.other';
        $seo_image = !empty($article->litpic) ? url($article->litpic) : $baseUrl . '/Static/Home/imgs/logo.png';

        // 从正文提取视频地址，播放器单独输出（观看页）
        $rawContent = (string) $article->content;
        $videoSrc = '';
        if (preg_match('#<source[^>]*src=["\']([^"\']+)["\']#i', $rawContent, $m)) {
            $videoSrc = $m[1];
        } elseif (preg_match('#<video[^>]*src=["\']([^"\']+)["\']#i', $rawContent, $m)) {
            $videoSrc = $m[1];
        }
        $encodePath = function ($path) {
            // 数据库里部分地址已是百分号编码，避免二次编码（%25E7）
            if (preg_match('/%[0-9A-Fa-f]{2}/', $path)) {
                return $path;
            }
            return implode('/', array_map('rawurlencode', explode('/', $path)));
        };
        $videoSrcEncoded = $videoSrc ? $encodePath($videoSrc) : '';
        if ($videoSrc && preg_match('#^https?://#i', $videoSrc)) {
            $videoUrl = $videoSrc;
        } elseif ($videoSrc) {
            $videoUrl = $baseUrl . '/' . ltrim($videoSrcEncoded, '/');
        } else {
            $videoUrl = '';
        }
        // 只把第一个视频提到上方播放器，正文里其余视频保留（一篇文章可能插了多个视频）
        $contentHtml = $videoSrc ? trim(preg_replace('#<video\b.*?</video>#is', '', $rawContent, 1)) : trim($rawContent);
        $watchUrl = $baseUrl . '/' . ltrim($category->controller, '/') . '/' . $article->id . '.html';

        $seo_video = null;
        if ($videoUrl) {
            $seo_video = [
                '@context' => 'https://schema.org',
                '@type' => 'VideoObject',
                'name' => $article->title,
                'description' => mb_substr(trim(strip_tags($seo_description)), 0, 200),
                'thumbnailUrl' => [$seo_image],
                'uploadDate' => optional($article->created_at)->toIso8601String(),
                'contentUrl' => $videoUrl,
                'embedUrl' => $watchUrl,
            ];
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
                        <video controls preload="metadata" playsinline
                               @if (!empty($article->litpic)) poster="{{ url($article->litpic) }}" @endif>
                            <source src="{{ $videoSrcEncoded }}" type="video/mp4">
                        </video>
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

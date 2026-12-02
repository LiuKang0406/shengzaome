<!DOCTYPE html>
<html lang="<?php echo e($html_lang); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <?php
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
    ?>
    <?php echo $__env->make('Home.Public.seo-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.Public.resouce', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <?php echo $__env->make('Home.Public.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="container">
        <div class="row">
            <div class="left">
                <?php echo $__env->make('Home.Public.left', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="right">
                <?php echo $__env->make('Home.Public.breadmenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <div class="articleArticle videoWatch">
                    <h1><?php echo e($article->title); ?></h1>
                    <div class="info">
                        <small>Published: <time datetime="<?php echo e($article->created_at->toIso8601String()); ?>"><?php echo e(date('Y-m-d',strtotime($article->created_at))); ?></time></small>
                        <small>Views: <?php echo e($article->click); ?></small>
                        <small class="back" onclick="history.back()">Back</small>
                    </div>

                    <?php if($videoSrc): ?>
                    <div class="videoPlayer">
                        <video controls preload="metadata" playsinline
                               <?php if(!empty($article->litpic)): ?> poster="<?php echo e(url($article->litpic)); ?>" <?php endif; ?>>
                            <source src="<?php echo e($videoSrcEncoded); ?>" type="video/mp4">
                        </video>
                    </div>
                    <?php endif; ?>

                    <div class="desc">Summary: <?php echo e($article->description); ?></div>
                    <?php if($contentHtml !== ''): ?>
                    <article><?php echo $contentHtml; ?></article>
                    <?php endif; ?>

                    <?php
                        $waNumber = $company->whatsapp_number ?? '8618103718582';
                        $waText = rawurlencode('Inquiry Source: ' . url()->current());
                    ?>
                    <div class="zxLink">
                        <a href="https://wa.me/<?php echo e($waNumber); ?>?text=<?php echo e($waText); ?>" target="_blank" rel="noopener">Contact Us</a>
                        <a class="msgLink" href="/message?model=<?php echo e(urlencode($article->conf_data['arccfg_xinghao'] ?? '')); ?>" target="_blank">Leave a Message</a>
                        <p>24/7 Free Hotline <?php echo e($company->company_400); ?></p>
                    </div>
                </div>
                <div class="prevNext">
                    <ul>
                        <?php echo $article::prev($article->id,$category->id); ?>

                        <?php echo $article::next($article->id,$category->id); ?>

                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('Home.Public.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.Public.footerjs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/video-article.blade.php ENDPATH**/ ?>
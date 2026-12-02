<!DOCTYPE html>
<html lang="<?php echo e($html_lang); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <?php
        $seo_title = $article->title . ' | ' . ($category->type_name ?? '');
        $seo_keywords = $article->keywords ?? $category->keywords ?? '';
        $seo_description = $article->description ?? ($article->title ?? '');
        $seo_type = 'article';
        $seo_image = !empty($article->litpic) ? url($article->litpic) : ($baseUrl ?? 'https://shengzaome.com') . '/Static/Home/imgs/logo.png';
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

                <div class="articleArticle">
                    <h1><?php echo e($article->title); ?></h1>
                    <div class="info">
                        <small>Published: <time datetime="<?php echo e($article->created_at->toIso8601String()); ?>"><?php echo e(date('Y-m-d',strtotime($article->created_at))); ?></time></small>
                        <small>Views: <?php echo e($article->click); ?></small>
                        <small class="back" onclick="history.back()">Back</small>
                    </div>
                    <div class="desc">Summary: <?php echo e($article->description); ?></div>
                    <article><?php echo $article->content; ?></article>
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
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/article-article.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=0">
    <title><?php echo e($article->title); ?>_<?php echo e($category->seo_title); ?></title>
    <meta name="keywords" content="<?php echo e($article->keywords); ?>"/>
    <meta name="description" content="<?php echo e($article->description); ?>"/>
    <?php echo $__env->make('Home.public.stylejs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <?php echo $__env->make('Home.public.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div id="bannerinner">
        <img src="<?php echo e($top_category->type_banner); ?>" alt="">
    </div>

    <section class="container">
        <?php echo $__env->make('Home.public.left', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="right">
            <div class="box">
                <div class="bread">
                    当前位置：<?php echo $bread_crumb; ?>

                </div>
                <div class="main">
                    <div class="article">
                        <h3><?php echo $article->title; ?></h3>
                        <div class="info">日期：<em><?php echo e(date('Y-m-d',strtotime($article->created_at))); ?></em>&emsp;&emsp;点击：<em><?php echo e($article->click); ?></em>次&emsp;&emsp;
                            所属栏目：<a href="/<?php echo e($category->controller); ?>/"><?php echo e($category->type_name); ?></a>
                        </div>
                        <article><?php echo $article->content; ?></article>
                        
                    </div>
                </div>

                <?php echo $__env->make('Home.public.newsproducts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </section>

    <?php echo $__env->make('Home.public.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/backUP/article.blade.php ENDPATH**/ ?>
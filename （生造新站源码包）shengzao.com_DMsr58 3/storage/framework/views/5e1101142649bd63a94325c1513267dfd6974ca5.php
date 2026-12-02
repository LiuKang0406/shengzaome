<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"  content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=0">
    <title><?php echo e($category->seo_title); ?></title>
    <meta name="keywords" content="<?php echo e($category->keywords); ?>"/>
    <meta name="description" content="<?php echo e($category->description); ?>"/>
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
                    <div class="list_images">
                        <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="libox">
                                <a href="<?php echo e($item->arcurl); ?>" class="img">
                                    <img src="<?php echo e($item->litpic); ?>" alt="<?php echo e($item->title); ?>">
                                </a>
                                <dl>
                                    <dt><a href="<?php echo e($item->arcurl); ?>"><?php echo e($item->title); ?></a></dt>
                                    <dd><a href="<?php echo e($item->arcurl); ?>">查看详情</a></dd>
                                </dl>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                    <div class="fy"><?php echo e($list->links()); ?></div>
                </div>
                <?php echo $__env->make('Home.public.newsproducts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </section>

    <?php echo $__env->make('Home.public.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/backUP/list-images.blade.php ENDPATH**/ ?>
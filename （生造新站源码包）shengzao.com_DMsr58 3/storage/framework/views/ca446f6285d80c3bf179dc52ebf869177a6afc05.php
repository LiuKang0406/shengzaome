<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title><?php echo e($category->seo_title); ?></title>
    <meta name="keywords" content="<?php echo e($category->keywords); ?>"/>
    <meta name="description" content="<?php echo e($category->description); ?>"/>
    <?php echo $__env->make('Home.P.Resouce', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <?php echo $__env->make('Home.P.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.P.Bannerinner', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.P.BreadNav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <section class="list_article">
        <div class="leftImg">
            <img src="/Static/Home/images/ask.png" alt="">
        </div>
        <div class="rightInfo">
            <div class="lartitle">
                CT-<strong>GRANITE</strong>
            </div>

            <dl class="rttl">
                <dt><?php echo e($category->type_name); ?></dt>
                <dd><?php echo e($category->type_name_en); ?></dd>
            </dl>

            <ul class="rnews">
                <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <a href="<?php echo e($item->arcurl); ?>">
                        <span><?php echo e($item->title); ?></span>
                        <em>[ <?php echo e(date('m-d',strtotime($item->created_at))); ?> ]</em>
                    </a>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>

    <?php echo $__env->make('Home.P.Footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>


</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/list-service.blade.php ENDPATH**/ ?>
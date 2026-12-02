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

    <?php echo $__env->make('Home.P.BreadNav2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section class="list_article3">
        <div class="left">
            <dl class="title">
                <dt><?php echo e($top_category->type_name); ?></dt>
                <dd><?php echo e($top_category->type_name_en); ?></dd>
            </dl>
            <?php $__currentLoopData = $children_category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <dl class="list">
                <dt class="<?php echo e($item['id']==$category['id']?"active":''); ?>"><a href="<?php echo e($item['controller']); ?>"><?php echo e($item['type_name']); ?></a></dt>
                <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <dd><a href="<?php echo e($item2['controller']); ?>" class="<?php echo e($item2['id']==$category['id']?"active":''); ?>"><?php echo e($item2['type_name']); ?></a></dd>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </dl>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="rightlist">
            <ul class="rnews">
                <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <a href="<?php echo e($item->arcurl); ?>">
                        <span><?php echo e($item->title); ?></span>
                        <em>[<?php echo e(date('m-d',strtotime($item->created_at))); ?>]</em>
                    </a>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>


    <?php echo $__env->make('Home.P.Footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/list-article.blade.php ENDPATH**/ ?>
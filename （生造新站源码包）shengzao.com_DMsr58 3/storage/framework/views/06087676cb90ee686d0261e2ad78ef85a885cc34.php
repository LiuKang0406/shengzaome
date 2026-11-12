<?php $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="videoLi hidden" data-controller="<?php echo e($item->article_column->controller); ?>">
        <a href="<?php echo e($item->arcurl); ?>">
            <img src="<?php echo e($item->litpic); ?>" alt="<?php echo e($item->title); ?>"  data-src="<?php echo e($item->litpic); ?>" class="lazy">
            <div class="videoname"><?php echo e($item->title); ?></div>
        </a>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH /Users/liukang/Desktop/英文官网/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/Public/videosList.blade.php ENDPATH**/ ?>
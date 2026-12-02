<div class="smbox">
    <div class="title"><strong>推荐资讯</strong></div>
    <ul class="newul">
        <?php $__currentLoopData = $arclist::arclist($cid=[1,2],$row=8,$orderBy="id",$sortBy="desc"); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a href="<?php echo e($item->arcurl); ?>"><?php echo e($item->title); ?></a> <span><?php echo e(date('Y-m-d',strtotime($item->created_at))); ?></span></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<div class="smbox">
    <div class="title"><strong>热门业务</strong></div>
    <ul class="imgul">
        <?php $__currentLoopData = $arclist::arclist($cid=[3],$row=4,$orderBy="id",$sortBy="desc"); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
             <li><a href="<?php echo e($item->arcurl); ?>"><img src="<?php echo e($item->litpic==''?'/Static/Default/default.jpg':$item->litpic); ?>" alt="<?php echo e($item->title); ?>"> <span><?php echo e($item->title); ?></span></a></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>

<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/backUP/public/newsproducts.blade.php ENDPATH**/ ?>
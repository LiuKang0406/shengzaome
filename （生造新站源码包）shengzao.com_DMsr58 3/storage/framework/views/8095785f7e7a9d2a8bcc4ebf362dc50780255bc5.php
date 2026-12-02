<!DOCTYPE html>
<html lang="<?php echo e($html_lang); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <?php
        $seo_title = $category->seo_title ?? ($category->type_name ?? '');
        $seo_keywords = $category->keywords ?? '';
        $seo_description = $category->description ?? '';
        $seo_type = 'website';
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

                <div class="listArtilcle">
                    <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="listArtilcleLi">
                        <a href="<?php echo e($item->arcurl); ?>">
                            <img src="<?php echo e($item->litpic); ?>" alt="<?php echo e($item->title); ?>"  data-src="<?php echo e($item->litpic); ?>" class="lazy">
                        </a>
                        <dl>
                            <dt><a href="<?php echo e($item->arcurl); ?>"><?php echo e($item->title); ?></a></dt>
                            <dd>
                                <p class="clamp"><?php echo e($item->description); ?></p>
                            </dd>
                            <dd><small>Posted: <?php echo e(date('m-d',strtotime($item->created_at))); ?></small><small>Views: <?php echo e($item->click); ?></small></dd>
                            <dd>
                                <a href="<?php echo e($item->arcurl); ?>">
                                    <span>View More</span>
                                    <em><img src="/Static/Home/imgs/right.png" alt=""></em>
                                </a>
                            </dd>
                        </dl>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if($list->hasPages()): ?>
                    <div class="fenye">
                        <?php echo e($list->links()); ?>

                    </div>
                <?php endif; ?>

                <div class="fenyeMob ">
                    <?php if($list->onFirstPage()): ?>
                        <a href="javascript:void(0);" style="pointer-events: none; cursor: default;">Prev</a>
                    <?php else: ?>
                        <a href="<?php echo e($list->previousPageUrl()); ?>">Prev</a>
                    <?php endif; ?>

                    <span><?php echo e($list->currentPage()); ?> / <?php echo e($list->lastPage()); ?></span>

                    <?php if($list->hasMorePages()): ?>
                        <a href="<?php echo e($list->nextPageUrl()); ?>">Next</a>
                    <?php else: ?>
                        <a href="javascript:void(0);" style="pointer-events: none; cursor: default;">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('Home.Public.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.Public.footerjs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/list-article.blade.php ENDPATH**/ ?>
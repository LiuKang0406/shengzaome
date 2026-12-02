<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title><?php echo e($article->title); ?>_<?php echo e($category->seo_title); ?></title>
    <meta name="keywords" content="<?php echo e($article->keywords); ?>"/>
    <meta name="description" content="<?php echo e($article->description); ?>"/>
    <?php echo $__env->make('Home.P.Resouce', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <?php echo $__env->make('Home.P.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.P.Bannerinner', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section class="list_images2">
        <div class="left">
            <dl class="title">
                <dt><?php echo e($top_category->type_name); ?></dt>
                <dd><?php echo e($top_category->type_name_en); ?></dd>
            </dl>
            <div class="moreNav">
                <img src="/Static/Home/images/zkai.svg" alt="">
            </div>
            <div class="leftNavBox">
                <?php $__currentLoopData = $children_category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="list_boxs">
                        <div class="<?php echo e($item['id'] == $category['id'] ? 'list_top active' : 'list_top'); ?>"><a href="<?php echo e($item['controller']); ?>"><?php echo e($item['type_name']); ?></a></div>
                        <?php if(count($item['children'])>0): ?>
                        <div class="list_down" >
                            <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="<?php echo e($item2['id'] == $category['id'] ? 'active' : ''); ?>"><a href="<?php echo e($item2['controller']); ?>"><?php echo e($item2['type_name']); ?></a></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <div class="images_article">
            <div class="images_title">
                <h2><?php echo e($article->title); ?></h2>
                <p>添加时间：<?php echo e(date('Y-m-d',strtotime($article->created_at))); ?></p>
            </div>
            <div class="images_content"><?php echo $article->content; ?></div>
        </div>
    </section>
    <script>
       $('.moreNav img').click(function(){
            $('.leftNavBox').toggleClass('show');
        })
    </script>
    <?php echo $__env->make('Home.P.Footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>
</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/images-article.blade.php ENDPATH**/ ?>
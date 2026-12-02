<!DOCTYPE html>
<html lang="<?php echo e($html_lang); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <?php $seo_title=$category->seo_title??($category->type_name??''); $seo_keywords=$category->keywords??''; $seo_description=$category->description??''; $seo_type='website'; ?>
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
                <div class="page">
                        <h2><?php echo e($category->type_name); ?></h2>
                        <div class="pageContent"><?php echo $category->content; ?></div>
                        <?php $inquiryFormClass = 'pageForm'; ?>
                        <?php echo $__env->make('Home.Public.inquiry-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('Home.Public.footerjs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.Public.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/pageform.blade.php ENDPATH**/ ?>
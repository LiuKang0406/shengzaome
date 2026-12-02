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
    <?php echo $__env->make('Home.P.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.P.Bannerinner', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <section class="about_page">
        <div class="leftImg">
            <img src="/Static/Home/images/about.png" alt="">
        </div>
        <div class="rightInfo">
            <div class="lartitle">
                CT-<strong>GRANITE</strong>
            </div>
            <dl class="rttl">
                <dt>昆山森特精密</dt>
                <dd>专业大理石精密量具生产商</dd>
            </dl>
            <div class="about"><?php echo $category->content; ?></div>
            <div class="imp">
                <ul>
                    <li class="tli"><strong>16</strong>年</li>
                    <li class="tl1">经验丰富</li>
                    <li class="tl2">Experienced</li>
                </ul>
                <ul>
                    <li class="tli"><strong>20000</strong>m²</li>
                    <li class="tl1">自有工厂</li>
                    <li class="tl2">Own factory</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="footer_title">
        <dl>
            <dt>源头<strong>工厂</strong> 生产<strong>直销</strong></dt>
            <dd>why choose us</dd>
        </dl>
    </section>
    <section class="videobox">

    </section>

    <?php echo $__env->make('Home.P.Footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>
</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/about.blade.php ENDPATH**/ ?>
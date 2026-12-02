<div class="top">
    <div class="center flex-start">
        <div class="companyName"><?php echo e($company->company_name); ?></div>
        <p class="flex-end"><?php echo e($company->company_other); ?></p>
    </div>
</div>
<!-- header -->

<header>
    <div class="center">
        <a href="<?php echo e($base_href ?? '/'); ?>">
            <img src="/Static/Home/imgs/logo.png" alt="">
        </a>

        <div class="telBox">
            <div class="topTool">
                <a href="tel:<?php echo e($company->company_400); ?>"><span><img src="/Static/Home/imgs/tel.png" alt=""> <?php echo e($company->company_400); ?></span></a>
                <a href="tel:<?php echo e($company->company_tel); ?>"><span><img src="/Static/Home/imgs/mobile.png" alt=""> <?php echo e($company->company_tel); ?></span></a>
            </div>
            <div class="bottom">7×24 Hour Free Consultation</div>
        </div>

        <div class="bohao" data-tel="<?php echo e($company->company_400); ?>">
            <img src="/Static/Home/imgs/bohao.png" alt="">
        </div>

    </div>
</header>


<!-- menu -->
<div class="menu">
    <div class="center">
        <div class="link <?php echo e(request()->path() === 'index/index' || request()->path() === '' ? ' active' : ''); ?>">
            <a href="<?php echo e($base_href ?? '/'); ?>">Home</a>
        </div>
        <?php $__currentLoopData = $web_nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div  class='<?php echo e(isset($top_category) && $item['id']==$top_category->id?'link active':'link'); ?>'>
            <a href="<?php echo e($item['controller']); ?>" class="<?php echo e(isset($item['dropdown'])?'right-icon':''); ?>" ><?php echo e($item['type_name']); ?> </a>
                <?php if(isset($item['dropdown'])): ?>
                <ul>
                    <?php $__currentLoopData = $item['dropdown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><a href="<?php echo e($item2['controller']); ?>"><?php echo e($item2['type_name']); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php
            $alibabaUrl = trim((string) ($company->company_taobao ?? ''));
            if ($alibabaUrl === '') {
                $alibabaUrl = 'https://shszjd.m.en.alibaba.com';
            } elseif (!preg_match('#^https?://#i', $alibabaUrl)) {
                $alibabaUrl = 'https://' . $alibabaUrl;
            }
        ?>
        <div class="tao">
            <a href="<?php echo e($alibabaUrl); ?>" target="_blank">
                <img src="/Static/Home/imgs/alibaba.png" alt=""> Alibaba Store 
            </a>
        </div>
    </div>
</div>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/Public/header.blade.php ENDPATH**/ ?>
<footer>
    <div class="navbox">
        <div class="center">
            <ul class="menu">
                <?php if(isset($web_nav)): ?>
                    <li><a href="/">主页</a></li>
                    <?php $__currentLoopData = $web_nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="<?php echo e($item['controller']); ?>/"><?php echo e($item['type_name']); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="center main">
        <div class="left">
            <a href="<?php echo e($webset->web_url); ?>" title="<?php echo e($webset->web_name); ?>"><img src="<?php echo e($webset->web_logo); ?>" alt="<?php echo e($webset->web_name); ?>" height="60"></a>
        </div>
        <div class="cent">
            <ul>
                <li><?php echo e($webset->web_copyright); ?></li>
                <li>公司：<?php echo e($company->company_name); ?></li>
                <!--<li>地址：<?php echo e($company->company_adderss); ?></li>-->
                <li>电话：<?php echo e($company->company_tel); ?></li>
                <!--<li>邮箱：<?php echo e($company->company_email); ?></li>-->
                <li>备案：<a href="https://beian.miit.gov.cn/" rel='nofollow' target="_blank">沪ICP备2023016380号-1</a></li>
                <li><a href="<?php echo e($webset->web_url); ?>/sitemap.html" target="_blank">html网站地图</a>&emsp;<a href="<?php echo e($webset->web_url); ?>/sitemap.txt" target="_blank">txt网站地图</a></li>
            </ul>
        </div>
       
    </div>
</footer>

<?php echo $__env->make('WebPlugins.kefu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/backUP/public/footer.blade.php ENDPATH**/ ?>
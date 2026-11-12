<footer>
    <div class="footerTop">
        <div class="center">
            <div class="tel"><img src="/Static/Home/imgs/tels.png" alt=""> <?php echo e($company->company_400); ?></div>
            <div class="company"><?php echo e($company->company_name); ?></div>
            <div class="drop">Friendly Links
                <ul>
                    <?php $__currentLoopData = $friendlinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><a href="<?php echo e($item->url); ?>" target="_blank"><?php echo e($item->link_name); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="footerBody">
        <div class="center">
            <?php $__currentLoopData = $web_nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class='<?php echo e(isset($top_category) && $item['id'] == $top_category->id ? 'link' : 'link'); ?>'>
                    <a href="<?php echo e($item['controller']); ?>"
                        class="<?php echo e(isset($item['dropdown']) ? 'right-icon' : ''); ?>"><?php echo e($item['type_name']); ?> </a>
                    <?php if(isset($item['dropdown'])): ?>
                        <ul>
                            <?php $__currentLoopData = $item['dropdown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><a href="<?php echo e($item2['controller']); ?>"><?php echo e($item2['type_name']); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <dl>
                <dt><img src="<?php echo e($company->whatsapp_qr_path ?? '/Static/Home/imgs/whatsapp-qr.jpg'); ?>" alt="WhatsApp QR"></dt>
                <dd><strong>Scan WhatsApp to Contact</strong></dd>
            </dl>
            <dl>
                <dt>Contact Info</dt>
                <dd>Contact: <?php echo e($company->company_contact); ?></dd>
                <dd>Mobile: <?php echo e($company->company_tel); ?>  (WeChat same number)</dd>
                <dd>Toll Free: <?php echo e($company->company_400); ?></dd>
                <dd>Landline: <?php echo e($company->company_landline); ?></dd>
                <dd>Email: <?php echo e($company->company_email); ?></dd>
                <dd>Address:  <?php echo e($company->company_adderss); ?></dd>
            </dl>
        </div>
    </div>
    <div class="footerBottom">
        <div class="center"><?php echo e($company->company_name); ?></div>
    </div>
</footer>

<div class="toolfooter">
    <a href="/">
        <dl>
            <dt><img src="/Static/Home/svgs/home.svg" alt=""></dt>
            <dd>Home</dd>
        </dl>
    </a>
    <a href="tel:<?php echo e($company->company_tel); ?>">
        <dl>
            <dt><img src="/Static/Home/svgs/phonecall.svg" alt=""></dt>
            <dd>Call</dd>
        </dl>
    </a>
    <a href="javascript:void(0);" class="copy-wechat" data-wechat="<?php echo e($company->company_tel); ?>">
        <dl>
            <dt><img src="/Static/Home/svgs/wechat.svg" alt=""></dt>
            <dd>WeChat</dd>
        </dl>
    </a>
    <a href="/message">
        <dl>
            <dt><img src="/Static/Home/svgs/comment.svg" alt=""></dt>
            <dd>Message</dd>
        </dl>
    </a>
    <a href="https://shszjd.m.en.alibaba.com" target="_blank">
        <dl>
            <dt><img src="/Static/Home/imgs/alibaba.png" alt=""></dt>
            <dd>Alibaba</dd>
        </dl>
    </a>
</div>

<?php echo $__env->make('WebPlugins.kefu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php echo $set->baidu_sem ?? ''; ?>

<?php /**PATH /Users/liukang/Desktop/英文官网/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/Public/footer.blade.php ENDPATH**/ ?>
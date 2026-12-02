<div class="topbar">
    <div class="center toptool">
        <strong>欢迎访问<?php echo e($company->company_name); ?></strong>
        <div class="links" >如果您有业务需求，欢迎来电</div>
    </div>
</div>
<header>
    <div class="center header">
        <h1>
            <a href="<?php echo e($webset->web_url); ?>" title="<?php echo e($webset->web_name); ?>">
                <img src="<?php echo e($webset->web_logo); ?>" alt="<?php echo e($webset->web_name); ?>" height="60">
            </a>
        </h1>
          <dl>
            <dt><strong>免费法律咨询</strong></dt>
            <dd>普法 守法 尊法</dd>
        </dl>
        <div class="tel">
            <div class="box">
                <div class="icon"><span class="iconfont icon-dianhua"></span></div>
                <ul>
                    <li class="li_1">7*24小时全国客服电话</li>
                    <li class="li_2"><?php echo e($company->company_tel); ?></li>
                </ul>
            </div>
        </div>
    </div>
</header>
<nav class="nav">
    <div class="center">
        <ul class="menu">
                <li class=''><a href="/">主页</a></li>
                <?php $__currentLoopData = $web_nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class='<?php echo e(isset($top_category) && $item['id']==$top_category->id?'active':''); ?>'><a href="<?php echo e($item['controller']); ?>"><?php echo e($item['type_name']); ?></a>
                        <?php if(isset($item['dropdown'])): ?>
                            <dl>
                                <?php $__currentLoopData = $item['dropdown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <dd><a href="<?php echo e($item2['controller']); ?>"><?php echo e($item2['type_name']); ?></a></dd>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </dl>
                        <?php endif; ?>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
</nav>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/backUP/public/header.blade.php ENDPATH**/ ?>
<div class="secondMenu">
    <ul>
        <li><strong><?php echo e($top_category->type_name); ?></strong></li>
        <?php $__currentLoopData = $children_category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="<?php echo e($item['id'] == $category['id'] ? 'active' : ''); ?>"><a
                    href="<?php echo e($item['controller']); ?>"><?php echo e($item['type_name']); ?></a></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

  
    <dl>
        <dt>Contact Info</dt>
        <dd>Contact: <?php echo e($company->company_contact); ?></dd>
        <dd>Mobile: <?php echo e($company->company_tel); ?> (WeChat same number)</dd>
        <dd>Toll Free: <?php echo e($company->company_400); ?></dd>
        <dd>Landline: <?php echo e($company->company_landline); ?></dd>
        <dd>Email: <?php echo e($company->company_email); ?></dd>
        <dd>Address:  <?php echo e($company->company_adderss); ?></dd>
    </dl>
</div>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/Public/left.blade.php ENDPATH**/ ?>
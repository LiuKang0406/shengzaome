<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">栏目选择</li>
        </ol>
        <div class="box">
            <div class="tab-box">
                <form action="<?php echo e(route('article.article_create_view')); ?>" method="get">
                    <div class="tab-body">
                        <div class="tab-li active">
                            <div class="input-row ">
                                <label>
                                    <select class="select-block" name="id">
                                        <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item->id); ?>"><?php echo e(str_repeat('|—',$item->level)); ?><?php echo e($item->type_name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="tab-footer">
                        <button class="button-green button-2x"><i class="fa fa-save fa-fw"></i>&nbsp;下一步</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Column/Column_select.blade.php ENDPATH**/ ?>
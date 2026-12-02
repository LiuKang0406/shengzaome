<!DOCTYPE html>
<html lang="en">

<head>
    <head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>
</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">区域管理</li>
        </ol>
        <div class="display-flex mb-10">
            <?php if($bread!='0'): ?>
                <button class="button-white button-2x mr-10" onclick="javascript:history.back(-1);"><i class="fa fa-chevron-left"></i></button>
            <?php endif; ?>
            <button class="button-green button-2x mr-10 updatestate_switch" title="开启" data-state="1"><i class="fa fa-play-circle-o"></i></button>
            <button class="button-red button-2x mr-10 updatestate_switch"   title="禁用" data-state="0"><i class="fa fa-pause-circle-o"></i></button>
            <a class="button-blue button-2x" title="开启全国推广" href="<?php echo e(route('area.area_open_all')); ?>"><i class="fa fa-podcast"></i></a>
            <div class="display-flex toolbox">
                <button class="button-green button-2x" title="更新排序" id="updatesort"><i class="fa fa-arrows-v"></i></button>
                <a class="button-gery button-2x ml-10" title="全部区域" href="<?php echo e(route('area.index')); ?>"><i class="fa fa-navicon"></i></a>
            </div>
        </div>

        <div>
            <table class="table table-fixed">
                <tbody>
                    <tr>
                        <th width="40" class="th40px">
                            <div class="display-flex"><label class="input-checkbox-nowords"><input type="checkbox" name="checkbox" id="checkall"><em></em></label></div>
                        </th>
                        <th width="70">ID</th>
                        <th width="150">区域</th>
                        <th>代码</th>
                        <th width="120">禁用子城市数</th>
                        <th width="85">推广状态</th>
                        <th width="60">排序</th>
                    </tr>
                    <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="display-flex">
                                    <label class="input-checkbox-nowords">
                                        <input type="checkbox" name="id" class="area" value="<?php echo e($item->id); ?>"><em></em>
                                    </label>
                                </div>
                            </td>
                            <td><?php echo e($item->id); ?></td>
                            <td>
                                <?php if($item->number!=0): ?>
                                <a href="<?php echo e(route('area.index',['id'=>$item->id])); ?>" class="ftc-green"><?php echo e($item->area_name); ?></a>
                                <?php else: ?>
                                <?php echo e($item->area_name); ?>

                                <?php endif; ?>
                            </td>
                            <td><?php echo e($item->area_code); ?></td>
                            <td><?php echo e($item->area_close); ?></td>
                            <td><?php if($item->state==1): ?> <span>正常</span> <?php else: ?> <span class="ftc-red">禁用</span> <?php endif; ?></td>
                            <td><input type="number" class="input-small" onchange="addsort('<?php echo e($item->id); ?>',this.value)" value="<?php echo e($item->sort); ?>"> </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
            </table>
        </div>
    </div>
    <?php echo $__env->make('Admin.System.Public.Sort', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>

</html><?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Area/Area.blade.php ENDPATH**/ ?>
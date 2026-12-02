<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">移动栏目</li>
        </ol>


        <div class="display-flex mb-10">
            <button class="button-white button-2x mr-10" onclick="javascript:history.back(-1);"><i class="fa fa-chevron-left"></i></button>
        </div>

        <div class="tip-box-green mb-10">提示：不允许从父级移动到子级目录，只允许子级到更高级或同级或不同父级的情况 <span data-hide="show"><i class="fa fa-times"></i></span></div>

        <form id="getForm">
            <div class="tab-box">
                <div class="tab-body">
                    <div class="tab-li active">
                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">你选择的栏目是</span>
                                <input type="text" class="input" placeholder="请输入" name="type_name" maxlength="100" value="<?php echo e($category->type_name); ?>" readonly style="background-color: #f2f2f2">
                            </label>
                        </div>

                        <input type="hidden" name="old_id"  value="<?php echo e($category->id); ?>">
                        <input type="hidden" name="old_pid" value="<?php echo e($category->pid); ?>">

                        <div class="input-row">
                            <label>
                                <span class="span-input-title">移动到的栏目</span>
                                <select class="select-block" name="pid">
                                    <option value="0">顶级栏目</option>
                                    <?php if($list): ?>
                                        <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item->id); ?>"><?php echo e(str_repeat('|—',$item->level)); ?><?php echo e($item->type_name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </select>
                            </label>
                        </div>

                    </div>
                </div>
                <div class="tab-footer">
                    <button class="button-green button-2x" id="save"><i class="fa fa-save fa-fw"></i>&nbsp;保存</button>
                </div>
            </div>
        </form>
    </div>
    <script>

        // 移动栏目
        $('#save').click(function(event){
            event.preventDefault();
            var obj={};
            obj.url="<?php echo e(route('column.column_move')); ?>";
            obj.param= $('#getForm').serializeObject();
            obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
            ajaxPostSuccessReload(obj);
        })

    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Column/Column_move_view.blade.php ENDPATH**/ ?>
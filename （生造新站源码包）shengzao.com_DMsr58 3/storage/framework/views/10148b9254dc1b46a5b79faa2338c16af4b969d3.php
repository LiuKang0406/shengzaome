<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">日志列表</li>
        </ol>
        <div class="display-flex mb-10">
            <button class="button-red button-2x" title="清空日志" id="dellogs"><i class="fa fa-trash-o"></i></button>
        </div>
        <div class="mb-10">
            <table class="table table-fixed">
                    <tr>
                        <th width="60" class="th40px">ID</th>
                        <th width="100">管理员</th>
                        <th>动作</th>
                        <th width="120">操作IP</th>
                        <th width="165">时间</th>
                    </tr>
                    <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="td40px"><?php echo e($item->id); ?></td>
                        <td><?php echo e($item->username); ?></td>
                        <td><?php echo e($item->action); ?></td>
                        <td><?php echo e($item->ip); ?></td>
                        <td><?php echo e($item->created_at); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
        </div>

        <div class="fenyes">
            <?php echo e($list->links()); ?>

            <div class="fy">共<em><?php echo e($list->lastPage()); ?></em>页<em><?php echo e($list->total()); ?></em>条</div>
        </div>
    </div>
   <script>
            $('#dellogs').click(function(){
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您是否真的要清空网站日志么？",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="<?php echo e(route('logs.logs_destory')); ?>";
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
            })

   </script>
</body>

</html><?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Logs/Logs.blade.php ENDPATH**/ ?>
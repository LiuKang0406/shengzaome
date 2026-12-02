<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">模型管理</li>
        </ol>
        <div class="display-flex mb-10">
            <button class="button-green button-2x" title="创建模型" data-modelstatic="model" data-modelid="1"><i
                    class="fa fa-plus"></i></button>
        </div>

        <?php if(session('tip')): ?>
            <div class="tip-box-green mb-10"> <?php echo e(session('tip')); ?><span data-hide="show"><i class="fa fa-times"></i></span></div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="tip-box-red mb-10"> <?php echo e(session('error')); ?><span data-hide="show"><i class="fa fa-times"></i></span></div>
        <?php endif; ?>

        <div class="mb-10">
            <table class="table table-fixed">
                <tr>
                    <th class="th40px" width="80">ID</th>
                    <th width="200">模型名称</th>
                    <th width="200">模型字段</th>
                    <th width="200">创建日期</th>
                    <th width="100">字段总数</th>
                    <th>操作</th>
                </tr>
                <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($item->id); ?></td>
                    <td><?php echo e($item->mouldname); ?></td>
                    <td><?php echo e($item->mouldfields); ?></td>
                    <td><?php echo e($item->created_at); ?></td>
                    <td>
                        <a href="<?php echo e(route('fields.index',['id'=>$item->id])); ?>" class="ftc-green ftc" title="字段数量"><?php echo e($item->fields_count); ?></a>
                    </td>
                    <td>
                        <a href="<?php echo e(route('fields.index',['id'=>$item->id])); ?>" class="button-blue button" title="创建字段"><i class="fa fa-globe"></i></a>
                        <a href="" class="button-green button" ><i class="fa fa-edit"></i></a>
                        <a href="<?php echo e(route('moulds.delete',['id'=>$item->id])); ?>" class="button-red button delthis"><i class="fa fa fa-trash-o"></i></a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($list->total()==0): ?>
                <tr>
                    <td colspan="6">
                        <div class="nodata">
                            很抱歉，目前暂无数据！
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <div class="win-background" data-model="hide" data-modelbox="1">
        <div class="innerbox">
            <div class="modelbox">
                <form method="post" id="dataObj">
                    <div class="header">
                        <div class="titlebox">
                            <i class="fa fa-warning"></i><em>创建模型</em>
                        </div>
                        <span data-cancel="btn"><i class="fa fa-times"></i></span>
                    </div>
                    <div class="body">
                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>模型名称</span>
                                <input type="text" name="mouldname" class="input" required maxlength="100"
                                    placeholder="请输入">
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>模型字段(必须由英文、数字或下划线组成)</span>
                                <input type="text" name="mouldfields" class="input" required maxlength="100"
                                    placeholder="请输入">
                            </label>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="button-2x button-red" type="submit" id="saveForm">确定</span>
                        <span class="button-2x button-grey" data-cancel="btn">取消</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        var saveForm = $('#saveForm');
        saveForm.click(function(event) {
            event.preventDefault();
            var params = $('#dataObj').serializeObject();
            if (params.mouldname == '') {
                $.fn.alertshoweasy({
                    title: '模型名称必须填写',
                    icon: "fa fa-warning"
                });
                return;
            }
            if (params.mouldfields == '') {
                $.fn.alertshoweasy({
                    title: '模型字段必须填写',
                    icon: "fa fa-warning"
                });
                return;
            }

            $.fn.lodingtip(true);
            $.ajax({
                type: "POST",
                url: "<?php echo e(route('moulds.create')); ?>",
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                data: params,
                success(res) {
                    $.fn.alertshoweasy({
                        title: res.info,
                        icon: "fa fa-meh-o"
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                },
                error(err){
                    $.fn.alertshoweasy({
                        title: err.responseJSON.message,
                        icon: "fa fa-meh-o"
                    });
                },
                complete(){
                    $.fn.lodingtip(false);
                }
            });
        })

        $('.delthis').click(function(event){
            event.preventDefault();
            var url=$(this).attr('href');
            $.fn.inquire({
                    theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                    title: "危险操作",
                    icon: "fa fa-warning",
                    info: '确定要删除吗？删除后无法撤销，会一并删除子集字段以及文章字段',
                    btninfo: ['确定', '取消']
                }, function () {
                    window.location=url;
                }, function (){})
        })
    </script>
    
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Moulds/Moulds.blade.php ENDPATH**/ ?>
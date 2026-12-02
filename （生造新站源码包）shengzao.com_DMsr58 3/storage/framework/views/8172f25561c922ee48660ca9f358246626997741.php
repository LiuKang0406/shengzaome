<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>
<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">密钥管理</li>
        </ol>

        <div class="display-flex mb-10">
            <button class="button-green button-2x" title="创建密钥" id="created"><i class="fa fa-key"></i></button>
        </div>

        <?php if(session('tip')): ?>
            <div class="tip-box-green mb-10"> <?php echo e(session('tip')); ?><span data-hide="show"><i class="fa fa-times"></i></span></div>
        <?php endif; ?>
        <div class="mb-10">
            <table class="table table-fixed">
                <tr>
                    <th class="th40px" width="60">ID</th>
                    <th width="120">平台</th>
                    <th>密钥</th>
                    <th width="120">是否到期</th>
                    <th width="120">是否启用</th>
                    <th width="180">创建日期</th>
                    <th width="120">备注</th>
                    <th width="75">操作</th>
                </tr>
                <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($item->id); ?></td>
                        <td><?php echo e($item->platform); ?></td>
                        <td><?php echo e($item->key); ?></td>
                        <td>
                            <a href="<?php echo e(route('aikeys.updatestate',['becomedue'=>$item->becomedue==1?0:1,'aid'=>$item->id,'field'=>'becomedue'])); ?>"
                                class="button switch_<?php echo e($item->becomedue); ?>">
                                <?php echo e($item->becomedue == 0 ? '到期' : '正常'); ?>

                            </a>
                        </td>
                        <td>
                            <a href="<?php echo e(route('aikeys.updatestate',['isusing'=>$item->isusing==1?0:1,'aid'=>$item->id,'field'=>'isusing'])); ?>"
                                class="button switch_<?php echo e($item->isusing); ?>">
                                <?php echo e($item->isusing == 0 ? '禁用' : '启用'); ?>

                            </a>
                        </td>
                        <td><?php echo e($item->created_at); ?></td>
                        <td><?php echo e($item->remarks); ?></td>
                        <td>
                            <div class="display-flex">
                                <a href="<?php echo e(route('aikeys.delete',['aid'=>$item->id])); ?>" class="button-red button delthis"><i class="fa fa-trash-o"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($list->total()==0): ?>
                <tr>
                    <td colspan="8">
                        <div class="nodata">
                            很抱歉，目前暂无数据！
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
        <div class="fenyes">
            <?php echo e($list->links()); ?>

            <div class="fy">共<em><?php echo e($list->lastPage()); ?></em>页<em><?php echo e($list->total()); ?></em>条</div>
        </div>
    </div>

    <div class="win-background" id="createBox" style="display:none">
        <div class="innerbox">
            <div class="modelbox">
                <form action="<?php echo e(route('aikeys.create')); ?>" method="post" id="myData">
                    <div class="header">
                        <div class="titlebox">
                            <i class="fa fa-key"></i><em>KEY</em>
                        </div>
                        <span data-cancel="btn"><i class="fa fa-times"></i></span>
                    </div>
                    <div class="body">
                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>密钥KEY</span>
                                <input type="text" class="input" placeholder="请输入" name="key" required>
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span>所属平台</span>
                                <select class="select-block" name="platform">
                                    <option value="ChatGpt">ChatGpt</option>
                                    <option value="通义千问">通义千问</option>
                                    <option value="文心一言">文心一言</option>
                                </select>
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span>是否启用</span>
                                <div class="check-box-border">
                                    <label class="input-radio mr-10"><input type="radio" name="isusing" value="1" ><em></em><span>启用</span>&emsp;</label>
                                    <label class="input-radio mr-10"><input type="radio" name="isusing" value="0" checked><em></em><span>禁用</span></label>
                                </div>
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span>备注</span>
                                <input type="text" class="input" placeholder="请输入" name="remarks" maxlength="255">
                            </label>
                        </div>

                    </div>
                    <div class="footer">
                        <button type="submit" class="button-2x button-red" id="save">确定</button>
                        <span class="button-2x button-grey" id="cancelBox">取消</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        $('#created').click(function() {
            $('#createBox').show();
        })
        $('#cancelBox').click(function() {
            $('#createBox').hide();
        })
        $('#save').click(function(event) {
            event.preventDefault();
            var formData = $('#myData').serialize();
            $.ajax({
                url: "<?php echo e(route('aikeys.create')); ?>",
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.state == 0) {
                        $.fn.alertshoweasy({
                            title: response.info,
                            icon: "fa fa-warning"
                        });
                    }
                    if (response.state == 1) {
                        $.fn.alertshoweasy({
                            title: response.info,
                            icon: "fa fa-warning"
                        });
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                }
            });
        })
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Aikeys/Aikeys.blade.php ENDPATH**/ ?>
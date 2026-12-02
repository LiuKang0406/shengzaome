<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">创建图片</li>
        </ol>
        <form id="getForm">
        <div class="tab-box">
            <div class="tab-body">
                <div class="tab-li active">
                    <div class="input-row">
                        <label>
                            <span class="span-input-title"><small class="required">*</small>所在位置</span>
                            <select class="select-block" name="position">
                                <option value="">请选择...</option>
                                <?php if($picture_item): ?>
                                        <?php $__currentLoopData = $picture_item; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item['item']); ?>" <?php if($item['item']==$picture->position): ?> selected <?php endif; ?>><?php echo e($item['name']); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </select>
                        </label>
                    </div>
                    <input type="hidden" name="id" value="<?php echo e($picture->id); ?>">

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">图片名称</span>
                            <input type="text" class="input" placeholder="请输入" name="title" value="<?php echo e($picture->title); ?>" maxlength="60">
                        </label>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">图片描述</span>
                            <textarea class="textarea" placeholder="请输入" name="description" maxlength="255"><?php echo e($picture->description); ?></textarea>
                        </label>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">关联栏目ID</span>
                            <input type="number" class="input number" placeholder="请输入" value="<?php echo e($picture->cid); ?>"  name="cid">
                        </label>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">图片链接</span>
                            <input type="text" class="input url" placeholder="请输入" value="<?php echo e($picture->link); ?>" name="link" maxlength="255">
                        </label>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">排序</span>
                            <input type="number" class="input number" placeholder="请输入"  value="<?php echo e($picture->sort); ?>" name="sort">
                        </label>
                    </div>
                    
                   

                    <div class="input-block pd-5-0-5-0 ">
                        <span class="span-input-title"><small class="required">*</small>图片</span>
                        <input type="text" class="input" placeholder="请选择图片" readonly name="litpic" value="<?php echo e($picture->litpic); ?>" data-imgitem="litpic" >
                        <label class="uploadimg_parrent">
                            <span class="button-green button-2x"><i class="fa fa-image fa-fw"></i>&nbsp;上传</span>
                            <input type="file" style="display: none;" onchange="uploadImg(event,'litpic')" accept="image/gif,image/jpeg,image/png">
                        </label>
                        <span class="button-2x button-yellow" data-targest="litpic" data-preview="imagepreview" data-imgsrc="<?php echo e($picture->litpic); ?>"><i class="fa fa-search"></i></span>
                    </div>
                   

                    <div class="input-block pd-5-0-5-0 ">
                        <span class="span-input-title">打开方式</span>
                        <div class="check-box-border">
                            <label class="input-radio mr-10"><input type="radio" name="target" value="_self" <?php echo e($picture->target=="_self"?'checked':''); ?>><em></em><span>直接</span>&emsp;</label>
                            <label class="input-radio mr-10"><input type="radio" name="target" value="_target" <?php echo e($picture->target=="_target"?'checked':''); ?>><em></em><span>跳转</span></label>
                        </div>
                    </div>

                    <div class="input-block pd-5-0-5-0 ">
                        <span class="span-input-title">发布状态</span>
                        <div class="check-box-border">
                            <label class="input-radio mr-10"><input type="radio" name="state" value="1" <?php echo e($picture->state=="1"?'checked':''); ?>><em></em><span>正常</span>&emsp;</label>
                            <label class="input-radio mr-10"><input type="radio" name="state" value="0" <?php echo e($picture->state=="0"?'checked':''); ?>><em></em><span>审核</span></label>
                        </div>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">调用字段</span>
                            <input type="text" class="input" placeholder="请输入" name='call_field' value="<?php echo e($picture->call_field); ?>" maxlength="255">
                        </label>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">备注</span>
                            <input type="text" class="input" placeholder="请输入" name="remark" value="<?php echo e($picture->remark); ?>" maxlength="255">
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
        var imgupload_obj={
            url: "<?php echo e(route('uploadimg.index')); ?>",
            headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')}
        };

        // 3、保存
        var save=$('#save');
        save.click(function(event){
           event.preventDefault();
           var obj={};
           obj.url="<?php echo e(route('picture.picture_update')); ?>";
           obj.param= $('#getForm').serializeObject();
           obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
           if(obj.param.position==''){
                    $.fn.alertshoweasy({
                        title: '请选择一个所在位置',
                        icon: "fa fa-warning"
                    });
                    return false;
            }
            if(obj.param.litpic==''){
                    $.fn.alertshoweasy({
                        title: '请上传一张图片',
                        icon: "fa fa-warning"
                    });
                    return false;
            }
            ajaxPostSuccessReload(obj);
        })

    </script>
</body>

</html><?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Picture/Picture_update_view.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">水印设置</li>
        </ol>
        <div class="tip-box-green mb-10">提示：水印只针对于文档内图片上传 <span data-hide="show"><i class="fa fa-times"></i></span></div>
        <form id="getForm">
            <div class="tab-box">
                <div class="tab-body">
                    <div class="tab-li active">

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">水印状态</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="watermark_state" value="0" <?php echo e($watermark->watermark_state=='0'?'checked':''); ?>><em></em><span>关闭</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="watermark_state" value="1" <?php echo e($watermark->watermark_state=='1'?'checked':''); ?>><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">水印图片</span>
                            <input type="text" class="input" placeholder="请选择图片" readonly name="watermark_image" data-imgitem="watermark_image" value="<?php echo e($watermark->watermark_image); ?>">
                            <label>
                                <span class="button-green button-2x"><i class="fa fa-image fa-fw"></i>&nbsp;上传</span>
                                <input type="file" style="display: none;" onchange="uploadImg(event,'watermark_image')" accept="image/gif,image/jpeg,image/png">
                            </label>
                            <span class="button-2x button-yellow" data-targest="watermark_image" data-preview="imagepreview" data-imgsrc="<?php echo e($watermark->watermark_image); ?>"><i class="fa fa-search"></i></span>
                        </div>

                
                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">水印位置</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="watermark_location" value="rightbottom" <?php echo e($watermark->watermark_location=='rightbottom'?'checked':''); ?>><em></em><span>右下</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="watermark_location" value="lefttop"     <?php echo e($watermark->watermark_location=='lefttop'?'checked':''); ?>><em></em><span>左上</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="watermark_location" value="righttop"    <?php echo e($watermark->watermark_location=='righttop'?'checked':''); ?>><em></em><span>右上</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="watermark_location" value="leftbottom"  <?php echo e($watermark->watermark_location=='leftbottom'?'checked':''); ?>><em></em><span>左下</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="watermark_location" value="center"      <?php echo e($watermark->watermark_location=='center'?'checked':''); ?>><em></em><span>正中</span></label>
                            </div>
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
        $('#getForm').serializeObject();
        var save=$('#save');
        save.click(function(event){
           event.preventDefault();
           var obj={};
           obj.url="<?php echo e(route('watermark.watermark_update')); ?>";
           obj.param= $('#getForm').serializeObject();
           obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
           if(obj.param.watermark_state=='1'){ // 开启状态下要有图片或者文字
                if(obj.param.watermark_image==''){
                    $.fn.alertshow({
                        theme: 'black', // 主题：white grey black blue green yellow red
                        title: '水印图片必须上传',
                        autoclose: false, //true 会自动关闭  false需要手动关闭
                        time: "3000", //自动关闭 可以填写时间
                        ftc: "14px", //字体大小
                        icon: "fa fa-warning"
                    });
                    return false;
                }
           }
           ajaxPostSuccessReload(obj);
        })
    </script>
</body>

</html><?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Watermark/Watermark.blade.php ENDPATH**/ ?>
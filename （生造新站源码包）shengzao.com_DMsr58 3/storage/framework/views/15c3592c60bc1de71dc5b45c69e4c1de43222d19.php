
<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">网站设置</li>
        </ol>

        <form id="getForm">
            <div class="tab-box">
                <div class="tab-header">
                    <span class="active"><i class="fa fa-send-o fa-fw"></i>&nbsp;基本选项</span>
                    <span class=""><i class="fa fa-file-word-o fa-fw"></i>&nbsp;网站说明</span>
                </div>
                <div class="tab-body">
                    <div class="tab-li active">

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">网站名称</span>
                                <input type="text" class="input" placeholder="请输入"  name="web_name" maxlength="35" value="<?php echo e($webset->web_name); ?>">
                            </label>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">网站LOGO</span>
                            <input type="text" class="input" placeholder="请选择图片" readonly name="web_logo" data-imgitem="web_logo" value="<?php echo e($webset->web_logo); ?>">
                            <label class="uploadimg_parrent">
                                <span class="button-green button-2x"><i class="fa fa-image fa-fw"></i>&nbsp;上传</span>
                                <input type="file" style="display: none;" onchange="uploadImg(event,'web_logo')" accept="image/gif,image/jpeg,image/png">
                            </label>
                            <span class="button-2x button-yellow" data-targest="web_logo" data-preview="imagepreview" data-imgsrc="<?php echo e($webset->web_logo); ?>"><i class="fa fa-search"></i></span>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">标题</span>
                                <input type="text" class="input" placeholder="请输入" name="web_title" value="<?php echo e($webset->web_title); ?>"  maxlength="100">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">关键词</span>
                                <input type="text" class="input" placeholder="请输入" name="web_keywords" value="<?php echo e($webset->web_keywords); ?>" maxlength="155">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">摘要</span>
                                <textarea class="textarea" placeholder="请输入" name="web_description" maxlength="255"><?php echo e($webset->web_description); ?></textarea>
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">网址</span>
                                <input type="text" class="input url" placeholder="请输入" name="web_url" value="<?php echo e($webset->web_url); ?>" maxlength="100">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">备案号</span>
                                <input type="text" class="input" placeholder="请输入" name="web_record" value="<?php echo e($webset->web_record); ?>" maxlength="100">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">版权说明</span>
                                <input type="text" class="input" placeholder="请输入" name="web_copyright" value="<?php echo e($webset->web_copyright); ?>" maxlength="100">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">首页模板</span>
                                <input type="text" class="input" placeholder="请输入" name="web_indextemplate" value="<?php echo e($webset->web_indextemplate); ?>" maxlength="100">
                            </label>
                        </div>

                      

                    </div>

                    <div class="tab-li tab-style">
                        <textarea id="content" name="content"><?php echo e($webset->content); ?></textarea>
                    </div>
                </div>
                <div class="tab-footer">
                    <button class="button-green button-2x" id="save"><i class="fa fa-save fa-fw"></i>&nbsp;保存</button>
                </div>
            </div>
        </form>

    </div>
    
    <script>
        // 1、实例化一个富文本编辑器        
        var content_obj={
            url: "<?php echo e(route('uploadimg.uploadimg_richtext')); ?>",
            el:"#content",
            token:$('meta[name="csrf-token"]').attr('content')
        };
        content_text(content_obj);
        // 2、图片上传，只需要给一个图片对象就可以了
        // 单图上传：给一个data-imgitem="logo" 
        // 上传时间：onchange="uploadImg(event,'logo')"
        // 事件方法：admin.js里存在一个uploadImg方法会自动调用
        var imgupload_obj={
            url: "<?php echo e(route('uploadimg.index')); ?>",
            headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')}
        };
        // 3、保存
        var save=$('#save');
        save.click(function(event){
           event.preventDefault();
           var obj={};
           obj.url="<?php echo e(route('webset.webset_update')); ?>";
           obj.param= $('#getForm').serializeObject();
           obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
           ajaxPostSuccessNoReload(obj);
        })
    </script>
</body>

</html><?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Webset/Webset.blade.php ENDPATH**/ ?>
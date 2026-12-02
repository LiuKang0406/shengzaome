<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">创建单页</li>
        </ol>
        <form id="getForm">
        <div class="tab-box">
            <div class="tab-header">
                <span class="active"><i class="fa fa-send-o fa-fw"></i>&nbsp;基本选项</span>
                <span class=""><i class="fa fa-cog fa-fw"></i>&nbsp;高级设置</span>
                <span class=""><i class="fa fa-sliders fa-fw"></i>&nbsp;优化设置</span>
                <span class=""><i class="fa fa-file-word-o fa-fw"></i>&nbsp;栏目内容</span>
            </div>
            <div class="tab-body">
                <div class="tab-li active">
                    <div class="input-row ">
                        <label>
                            <span class="span-input-title"><small class="required">*</small>单页标题</span>
                            <input type="text" class="input" placeholder="请输入" name="title" maxlength="60" value="<?php echo e($page->title); ?>">
                        </label>
                    </div>

                    <input type="hidden" name="id" value="<?php echo e($page->id); ?>">


                    <div class="input-block pd-5-0-5-0 ">
                        <span class="span-input-title">封面图片</span>
                        <input type="text" class="input" placeholder="请选择图片" readonly name="litpic" data-imgitem="litpic" value="<?php echo e($page->litpic); ?>">
                        <label>
                            <span class="button-green button-2x"><i class="fa fa-image fa-fw"></i>&nbsp;上传</span>
                            <input type="file" style="display: none;" onchange="uploadImg(event,'litpic')" accept="image/gif,image/jpeg,image/png">
                        </label>
                        <span class="button-2x button-yellow" data-targest="litpic" data-preview="imagepreview"  data-imgsrc="<?php echo e($page->litpic); ?>"><i class="fa fa-search"></i></span>
                    </div>

                    <div class="input-block pd-5-0-5-0 ">
                        <span class="span-input-title">发布状态</span>
                        <div class="check-box-border">
                            <label class="input-radio mr-10"><input type="radio" name="state" value="1" <?php echo e($page->state=='1'?"checked":""); ?>><em></em><span>正常</span>&emsp;</label>
                            <label class="input-radio mr-10"><input type="radio" name="state" value="0" <?php echo e($page->state=='0'?"checked":""); ?>><em></em><span>审核</span></label>
                        </div>
                    </div>

                    <div class="input-block pd-5-0-5-0 ">
                        <span class="span-input-title">打开方式</span>
                        <div class="check-box-border">
                            <label class="input-radio mr-10"><input type="radio" name="target" value="_self"  <?php echo e($page->target=='_self'?"checked":""); ?>><em></em><span>直链</span>&emsp;</label>
                            <label class="input-radio mr-10"><input type="radio" name="target" value="_blank" <?php echo e($page->target=='_blank'?"checked":""); ?>><em></em><span>新建</span></label>
                        </div>
                    </div>
                  

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">调用字段</span>
                            <input type="text" class="input" placeholder="请输入" name="call_field" maxlength="60" value="<?php echo e($page->call_field); ?>">
                        </label>
                    </div>

                </div>
                <div class="tab-li">

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">单页模板</span>
                            <input type="text" class="input" placeholder="请输入" name="template" maxlength="60" value="<?php echo e($page->template); ?>">
                        </label>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">排序</span>
                            <input type="number" class="input number" placeholder="请输入" name="sort" maxlength="60" value="<?php echo e($page->sort); ?>">
                        </label>
                    </div>
                    
                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">点击</span> 
                            <input type="number" class="input number" placeholder="请输入"  name="click" maxlength="60" value="<?php echo e($page->click); ?>">
                        </label>
                    </div>
                    
                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">赞</span>
                            <input type="number" class="input number" placeholder="请输入"  name="fabulous" maxlength="60" value="<?php echo e($page->fabulous); ?>">
                        </label>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">日期</span>
                            <input type="text" class="input dateico" id="created_at"  name="created_at" readonly placeholder="请输入" value="<?php echo e($page->created_at); ?>">
                        </label>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">作者</span>
                            <input type="text" class="input " placeholder="请输入" name="writer" maxlength="20"  value="<?php echo e($page->writer); ?>">
                        </label>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">来源</span>
                            <input type="text" class="input " placeholder="请输入" name="source" maxlength="20"  value="<?php echo e($page->source); ?>">
                        </label>
                    </div>

                </div>
                <div class="tab-li">

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">SEO标题</span>
                            <input type="text" class="input" placeholder="请输入" name="seotitle" maxlength="60" value="<?php echo e($page->seotitle); ?>">
                        </label>
                    </div>
                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">关键词</span>
                            <input type="text" class="input" placeholder="请输入" name="keywords" maxlength="160" value="<?php echo e($page->keywords); ?>">
                        </label>
                    </div>
                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">摘要</span>
                            <textarea class="textarea" placeholder="请输入" name="description" maxlength="255"><?php echo e($page->description); ?></textarea>
                        </label>
                    </div>

                    <div class="input-row ">
                        <label>
                            <span class="span-input-title">自定义URL</span>
                            <input type="text" class="input url" placeholder="请输入" name="url_suffix" maxlength="100" value="<?php echo e($page->url_suffix); ?>">
                        </label>
                    </div>

                </div>
                <div class="tab-li tab-style">
                    <textarea id="content" name="content"><?php echo e($page->content); ?></textarea>
                </div>
            </div>
            <div class="tab-footer">
                <button class="button-green button-2x" id="save"><i class="fa fa-save fa-fw"></i>&nbsp;保存</button>
            </div>
        </div>
        </form>

    </div>
 
    <script>
        // 1、富文本编辑器
        var content_obj={
            url: "<?php echo e(route('uploadimg.uploadimg_richtext')); ?>",
            el:"#content",
            token:$('meta[name="csrf-token"]').attr('content')
        };
        content_text(content_obj);

         // 2、创建日期
         laydate.render({
            elem: '#created_at',
            theme:"#0ba360",
            showBottom: false,
            format: 'yyyy-MM-dd', //指定时间格式
            value: new Date(), // 创建日期默认为当天
        });

        // 3、图片上传
        var imgupload_obj={
            url: "<?php echo e(route('uploadimg.index')); ?>",
            headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')}
        };

        // 4、保存
        var save=$('#save');
        save.click(function(event){
           event.preventDefault();
           var obj={};
           obj.url="<?php echo e(route('page.page_update')); ?>";
           obj.param= $('#getForm').serializeObject();

           if(obj.param.title==''){
                $.fn.alertshoweasy({
                    title: '单页标题必须填写',
                    icon: "fa fa-warning"
                });
                return false;
           }

           obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
           ajaxPostSuccessReload(obj);
        })
        
    </script>
</body>

</html><?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Page/Page_update_view.blade.php ENDPATH**/ ?>
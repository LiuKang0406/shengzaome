<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">创建栏目</li>
        </ol>
        <div class="display-flex mb-10">
            <button class="button-white button-2x mr-10" onclick="javascript:history.back(-1);"><i class="fa fa-chevron-left"></i></button>
        </div>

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
                                <span class="span-input-title"><small class="required">*</small>栏目名称(中文)</span>
                                <input type="text" class="input" placeholder="请输入" name="type_name" maxlength="100">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title"><small class="required">*</small>所属栏目</span>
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

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title"><small class="required">*</small>栏目模型</span>
                                <select class="select-block" name="mouldsid">
                                    <?php $__currentLoopData = $moulds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mitem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($mitem->id); ?>"><?php echo e($mitem->mouldname); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title"><small class="required">*</small>控制器</span>
                                <input type="text" class="input abc" placeholder="请输入" name="controller" maxlength="100">
                            </label>
                        </div>


                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">展示类型</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="type_item" value="list" checked><em></em><span>列表</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="type_item" value="page"><em></em><span>单页</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="type_item" value="out"><em></em><span>外链</span></label>
                            </div>
                        </div>


                        <div class="input-row">
                            <label>
                                <span class="span-input-title">外部链接地址</span>
                                <input type="text" class="input url" placeholder="请输入" name="out_url" maxlength="255">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">分页条数</span>
                                <input type="number" class="input number" placeholder="请输入" name="pagination">
                            </label>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">首页显示</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="is_index" value="1" checked><em></em><span>显示</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="is_index" value="0"><em></em><span>隐藏</span></label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">显示状态</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="state" value="1" checked><em></em><span>正常</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="state" value="0"><em></em><span>隐藏</span></label>
                            </div>
                        </div>


                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">打开方式</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="target" value="_self" checked><em></em><span>直接</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="target" value="_blank"><em></em><span>新建</span></label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">评论状态</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="comment" value="0" checked><em></em><span>禁止</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="comment" value="1"><em></em><span>允许</span></label>
                            </div>
                        </div>

                    </div>
                    <div class="tab-li">
                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">栏目模板</span>
                                <input type="text" class="input " placeholder="请输入" name="template" maxlength="30">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">文章模板</span>
                                <input type="text" class="input " placeholder="请输入" name="template_article" maxlength="30">
                            </label>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">封面图片</span>
                            <input type="text" class="input" placeholder="请选择图片" readonly name="type_banner" data-imgitem="type_banner">
                            <label>
                                <span class="button-green button-2x"><i class="fa fa-image fa-fw"></i>&nbsp;上传</span>
                                <input type="file" style="display: none;" onchange="uploadImg(event,'type_banner')" accept="image/gif,image/jpeg,image/png">
                            </label>
                            <span class="button-2x button-yellow" data-targest="type_banner" data-preview="imagepreview"  data-imgsrc=""><i class="fa fa-search"></i></span>
                        </div>



                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">排序</span>
                                <input type="number" class="input number" placeholder="请输入" name="sort" maxlength="3">
                            </label>
                        </div>


                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">首页排序</span>
                                <input type="number" class="input number" placeholder="请输入" name="sort_index" maxlength="3">
                            </label>
                        </div>


                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">栏目名称(英文)</span>
                                <input type="text" class="input" placeholder="请输入" name="type_name_en" maxlength="100">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">栏目附加名称</span>
                                <input type="text" class="input" placeholder="请输入" name="type_name_attach" maxlength="30">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">宣传语(中文)</span>
                                <input type="text" class="input" placeholder="请输入" name="ads_cn" maxlength="255">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">宣传语(英文)</span>
                                <input type="text" class="input" placeholder="请输入" name="ads_en" maxlength="255">
                            </label>
                        </div>

                    </div>
                    <div class="tab-li">

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">标题</span>
                                <input type="text" class="input" placeholder="请输入" name="seo_title" maxlength="100">
                            </label>
                        </div>
                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">关键词</span>
                                <input type="text" class="input" placeholder="请输入" name="keywords" maxlength="175">
                            </label>
                        </div>
                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">摘要</span>
                                <textarea class="textarea" placeholder="请输入" name="description" maxlength="255"></textarea>
                            </label>
                        </div>

                    </div>
                    <div class="tab-li tab-style">
                        <textarea id="content" name="content"></textarea>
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

        // 2、图片上传
        var imgupload_obj={
            url: "<?php echo e(route('uploadimg.index')); ?>",
            headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')}
        };

        // 保存数据
        $('#save').click(function(event){
            event.preventDefault();
            var obj={};
            obj.url="<?php echo e(route('column.column_create')); ?>";
            obj.param= $('#getForm').serializeObject();
            obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};

            if(obj.param.type_name==""){
                $.fn.alertshoweasy({
                    title: '栏目名称不能为空',
                    icon: "fa fa-warning"
                });
                return false;
            }

            if(obj.param.controller==""){
                $.fn.alertshoweasy({
                    title: '控制权不能为空',
                    icon: "fa fa-warning"
                });
                return false;
            }

            if(obj.param.type_item=="out"){
                if(obj.param.out_url==''){
                    $.fn.alertshoweasy({
                        title: '栏目类型为外链时，必须填写链接地址！',
                        icon: "fa fa-warning"
                    });
                    return false;
                }
            }

            if(obj.param.type_item!="out" && obj.param.template==""){
                $.fn.alertshoweasy({
                    title: '栏目类型不为外链时，栏目模板必须填写',
                    icon: "fa fa-warning"
                });
                return false;
            }
            ajaxPostSuccessReload(obj);
        })
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Column/Column_create.blade.php ENDPATH**/ ?>
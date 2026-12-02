<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">公司信息</li>
        </ol>
        <form id="getForm">
            <div class="tab-box">
                <div class="tab-header">
                    <span class="active"><i class="fa fa-send-o fa-fw"></i>&nbsp;基本选项</span>
                    <span class=""><i class="fa fa-file-word-o fa-fw"></i>&nbsp;公司信息</span>
                </div>
                <div class="tab-body">
                    <div class="tab-li active">

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">公司名称</span>
                                <input type="text" class="input" placeholder="请输入" name="company_name" value="<?php echo e($company->company_name); ?>" maxlength="70">
                            </label>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">官方公众号</span>
                            <input type="text" class="input" placeholder="请选择图片" readonly name="company_cpwechat" value="<?php echo e($company->company_cpwechat); ?>" data-imgitem="company_cpwechat">
                            <label>
                                <span class="button-green button-2x"><i class="fa fa-image fa-fw"></i>&nbsp;上传</span>
                                <input type="file" style="display: none;" onchange="uploadImg(event,'company_cpwechat')" accept="image/gif,image/jpeg,image/png">
                            </label>
                            <span class="button-2x button-yellow" data-targest="company_cpwechat" data-preview="imagepreview" data-imgsrc="<?php echo e($company->company_cpwechat); ?>"><i class="fa fa-search"></i></span>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">客服微信二维码</span>
                            <input type="text" class="input" placeholder="请选择图片" readonly name="company_userwechat" value="<?php echo e($company->company_userwechat); ?>" data-imgitem="company_userwechat">
                            <label>
                                <span class="button-green button-2x"><i class="fa fa-image fa-fw"></i>&nbsp;上传</span>
                                <input type="file" style="display: none;" onchange="uploadImg(event,'company_userwechat')" accept="image/gif,image/jpeg,image/png">
                            </label>
                            <span class="button-2x button-yellow" data-targest="company_userwechat" data-preview="imagepreview" data-imgsrc="<?php echo e($company->company_userwechat); ?>"><i class="fa fa-search"></i></span>
                        </div>


                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">公司地址</span>
                                <input type="text" class="input" placeholder="请输入" name="company_adderss" value="<?php echo e($company->company_adderss); ?>"  maxlength="110">
                            </label>
                        </div>



                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">联系人</span>
                                <input type="text" class="input" placeholder="请输入" name="company_contact" value="<?php echo e($company->company_contact); ?>" maxlength="10">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">客服QQ</span>
                                <input type="text" class="input" placeholder="请输入" name="company_qq" value="<?php echo e($company->company_qq); ?>" maxlength="20">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">手机</span>
                                <input type="text" class="input url" placeholder="请输入" name="company_tel" value="<?php echo e($company->company_tel); ?>" maxlength="35">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">400电话</span>
                                <input type="text" class="input" placeholder="请输入" name="company_400" value="<?php echo e($company->company_400); ?>" maxlength="35">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">座机</span>
                                <input type="text" class="input" placeholder="请输入" name="company_landline" value="<?php echo e($company->company_landline); ?>" maxlength="35">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">邮箱</span>
                                <input type="text" class="input email" placeholder="请输入" name="company_email" value="<?php echo e($company->company_email); ?>" maxlength="55">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">淘宝店铺</span>
                                <textarea class="textarea" placeholder="请输入" name="company_taobao" maxlength="800"><?php echo e($company->company_taobao); ?></textarea>
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">其他</span>
                                <input type="text" class="input" placeholder="请输入" name="company_other" value="<?php echo e($company->company_other); ?>"   maxlength="110">
                            </label>
                        </div>
                    </div>

                    <div class="tab-li tab-style">
                        <textarea id="content" name="content" maxlength="255"><?php echo e($company->content); ?></textarea>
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
        $('#getForm').serializeObject();
        var save=$('#save');
        save.click(function(event){
           event.preventDefault();
           var obj={};
           obj.url="<?php echo e(route('company.company_update')); ?>";
           obj.param= $('#getForm').serializeObject();
           obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
           ajaxPostSuccessNoReload(obj);
        })
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Company/Company.blade.php ENDPATH**/ ?>

<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">高级设置</li>
        </ol>

        <form id="getForm">
            <div class="tab-box">
                <div class="tab-body">
                    <div class="tab-li active">

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">网站状态</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="web_state" value="1" <?php echo e($set->web_state=='1'?'checked':''); ?>><em></em><span>开启</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="web_state" value="0" <?php echo e($set->web_state=='0'?'checked':''); ?>><em></em><span>关闭</span>&emsp;&emsp;</label>
                            </div>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">关站提示语</span>
                                <input type="text" class="input" placeholder="" name="web_state_tip" value="<?php echo e($set->web_state_tip); ?>" maxlength="100">
                            </label>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">客服系统</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="kf_state" value="0" <?php echo e($set->kf_state=='0'?'checked':''); ?>><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="kf_state" value="1" <?php echo e($set->kf_state=='1'?'checked':''); ?>><em></em><span>开启</span>&emsp;&emsp;</label>
                            </div>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">客服QQ</span>
                                <input type="text" class="input" placeholder="多个请以|隔开 如：111111|222222|333333" name="kf_qq" value="<?php echo e($set->kf_qq); ?>" maxlength="100">
                            </label>
                        </div>


                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">访客留言</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="message_state" value="0" <?php echo e($set->message_state=='0'?'checked':''); ?>><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="message_state" value="1" <?php echo e($set->message_state=='1'?'checked':''); ?>><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">文章图集</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="article_picturestate" value="0" <?php echo e($set->article_picturestate=='0'?'checked':''); ?>><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="article_picturestate" value="1" <?php echo e($set->article_picturestate=='1'?'checked':''); ?>><em></em><span>开启</span>&emsp;&emsp;</label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">文章评论</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="comment_state" value="0" <?php echo e($set->comment_state=='0'?'checked':''); ?>><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="comment_state" value="1" <?php echo e($set->comment_state=='1'?'checked':''); ?>><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">会员注册</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="registe_state" value="0" <?php echo e($set->registe_state=='0'?'checked':''); ?>><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="registe_state" value="1" <?php echo e($set->registe_state=='1'?'checked':''); ?>><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">分站系统</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="area_state" value="0" <?php echo e($set->area_state=='0'?'checked':''); ?>><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="area_state" value="1" <?php echo e($set->area_state=='1'?'checked':''); ?>><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">百度统计</span>
                                <textarea class="textarea" placeholder="请输入" name="baidu_sem" maxlength="800"><?php echo e($set->baidu_sem); ?></textarea>
                            </label>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">百度推送</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="baiduts_state" value="0" <?php echo e($set->baiduts_state=='0'?'checked':''); ?>><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="baiduts_state" value="1" <?php echo e($set->baiduts_state=='1'?'checked':''); ?>><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">百度推送API</span>
                                <input type="text" class="input" placeholder="请输入" name="baiduts_api" value="<?php echo e($set->baiduts_api); ?>" maxlength="255">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">AI接口地址</span>
                                <input type="text" class="input" placeholder="请输入" name="ai_url" value="<?php echo e($set->ai_url); ?>" maxlength="255">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">其他代码</span>
                                <textarea class="textarea" placeholder="请输入" name="other_code" maxlength="2000"><?php echo e($set->other_code); ?></textarea>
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
        var save=$('#save');
        save.click(function(event){
           event.preventDefault();
           var obj={};
           obj.url="<?php echo e(route('set.set_update')); ?>";
           obj.param= $('#getForm').serializeObject();
           obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
           ajaxPostSuccessNoReload(obj);
        })
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Set/Set.blade.php ENDPATH**/ ?>

<!DOCTYPE html>
<html lang="en">
<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>
<body>
    <div id="admin">
        <div id="header">
            <span><img src="/Static/Admin/imgs/logo.svg" alt=""></span>
            <div class="tools">
                <div class="tipinfo">欢迎回来，尊敬的 <?php echo e(session('administrators')->username); ?> ! 今天是<?php echo e(date('Y-m-d',time())); ?>，请继续加油！&emsp;</div>
                <a href="<?php echo e(route('index.index')); ?>" target="_blank" title="前台预览">
                    <i class="fa fa-home"></i>
                </a>
                <a href="javascript:;" title="生成百度地图" id="buildSitemap">
                    <i class="fa fa-list-alt"></i>
                </a>

                <a href="javascript:;" title="推送到百度" id="tsbaidu">
                    <i class="fa fa-paw"></i>
                </a>

                <a href="javascript:;" title="清空缓存" title="清空缓存"  id="clearCache">
                    <i class="fa fa-trash-o"></i>
                </a>
                <a href="<?php echo e(route('login.login_out')); ?>" title="退出">
                    <i class="fa fa-power-off"></i>
                </a>
            </div>
        </div>
        <div id="body">
            <div class="left">
                <div class="navbar">
                    <dl>
                        <dt><a href="<?php echo e(route('admin.body')); ?>" target="rightiframe"><small><img src="/Static/Admin/icons/1.png" alt=""></small><span>控制面板</span></a></dt>
                    </dl>
                    <dl>
                        <dt><small><img src="/Static/Admin/icons/2.png" alt=""></small><span>文档管理</span></dt>
                        <dd>
                            <div class="li">
                                <a href="<?php echo e(route('article.index')); ?>" target="rightiframe"><span>文档列表</span></a>
                            </div>
                            
                            
                            <div class="li">
                                <a href="<?php echo e(route('article.article_recycle_view')); ?>" target="rightiframe"><span>回收站</span></a>
                            </div>
                        </dd>
                    </dl>
                    <dl>
                        <dt class=""><small><img src="/Static/Admin/icons/3.png" alt=""></small><span>栏目管理</span></dt>
                        <dd class="">
                            <div class="li">
                                <a href="<?php echo e(route('column.index')); ?>" target="rightiframe"><span>栏目列表</span></a>
                            </div>

                            <div class="li">
                                <a href="<?php echo e(route('column.column_create_view')); ?>" target="rightiframe"><span>创建栏目</span></a>
                            </div>

                        </dd>
                    </dl>
                    <dl>
                        <dt><small><img src="/Static/Admin/icons/4.png" alt=""></small> <span>图片管理</span></dt>
                        <dd>
                            <!--<div class="li">-->
                            <!--    <a href="<?php echo e(route('images.index')); ?>" target="rightiframe"><span>资源图片</span></a>-->
                            <!--</div>-->
                            <div class="li">
                                <a href="<?php echo e(route('picture.index')); ?>" target="rightiframe"><span>图片列表</span></a>
                            </div>
                            <div class="li">
                                <a href="<?php echo e(route('picture.picture_create_view')); ?>" target="rightiframe"><span>创建图片</span></a>
                            </div>
                        </dd>
                    </dl>


                    <!--<dl>-->
                    <!--    <dt><small><img src="/Static/Admin/icons/5.png" alt=""></small> <span>单页管理</span></dt>-->
                    <!--    <dd>-->
                    <!--        <div class="li">-->
                    <!--            <a href="<?php echo e(route('page.index')); ?>" target="rightiframe"><span>单页列表</span></a>-->
                    <!--        </div>-->
                    <!--        <div class="li">-->
                    <!--            <a href="<?php echo e(route('page.page_create_view')); ?>" target="rightiframe"><span>创建单页</span></a>-->
                    <!--        </div>-->
                    <!--    </dd>-->
                    <!--</dl>-->



                    <!--<dl>-->
                    <!--    <dt><small><img src="/Static/Admin/icons/robs.png" alt=""></small><span>自动发布</span></dt>-->
                    <!--    <dd>-->
                    <!--        <div class="li">-->
                    <!--            <a href="<?php echo e(route('keywords_auto.index')); ?>" target="rightiframe"><span>关键词库</span></a>-->
                    <!--        </div>-->
                    <!--        <div class="li">-->
                    <!--            <a href="<?php echo e(route('aikeys.index')); ?>" target="rightiframe"><span>密钥管理</span></a>-->
                    <!--        </div>-->
                    <!--        <div class="li">-->
                    <!--            <a href="<?php echo e(route('ai.index')); ?>" target="rightiframe"><span>智能创作</span></a>-->
                    <!--        </div>-->
                    <!--    </dd>-->
                    <!--</dl>-->

                    <dl>
                        <dt><small><img src="/Static/Admin/icons/7.png" alt=""></small><span>网站设置</span></dt>
                        <dd>
                            <div class="li">
                                <a href="<?php echo e(route('webset.index')); ?>" target="rightiframe"><span>基本设置</span></a>
                            </div>

                            <div class="li">
                                <a href="<?php echo e(route('company.index')); ?>" target="rightiframe"><span>公司信息</span></a>
                            </div>

                            <!--<div class="li">-->
                            <!--    <a href="<?php echo e(route('watermark.index')); ?>" target="rightiframe"><span>水印设置</span></a>-->
                            <!--</div>-->

                            <div class="li">
                                <a href="<?php echo e(route('set.index')); ?>" target="rightiframe"><span>高级设置</span></a>
                            </div>

                        </dd>
                    </dl>

                    <!--<dl>-->
                    <!--    <dt><small><img src="/Static/Admin/icons/8.png" alt=""></small><span>模型字段</span></dt>-->
                    <!--    <dd>-->
                    <!--        <div class="li">-->
                    <!--            <a href="<?php echo e(route('moulds.index')); ?>" target="rightiframe"><span>模型管理</span></a>-->
                    <!--        </div>-->
                    <!--    </dd>-->
                    <!--</dl>-->

                    <dl>
                        <dt><small><img src="/Static/Admin/icons/9.png" alt=""></small><span>管理列表</span></dt>
                        <dd>
                            <div class="li">
                                <a href="<?php echo e(route('administrators.index')); ?>" target="rightiframe"><span>管理员列表</span></a>
                            </div>

                        </dd>
                    </dl>

                    <!--<dl>-->
                    <!--    <dt><small><img src="/Static/Admin/icons/10.png" alt=""></small><span>会员管理</span></dt>-->
                    <!--    <dd>-->
                    <!--        <div class="li">-->
                    <!--            <a href="<?php echo e(route('member.index')); ?>" target="rightiframe"><span>会员列表</span></a>-->
                    <!--        </div>-->
                    <!--    </dd>-->
                    <!--</dl>-->

                    <dl>
                        <dt><small><img src="/Static/Admin/icons/11.png" alt=""></small><span>友情链接</span></dt>
                        <dd>
                            <div class="li">
                                <a href="<?php echo e(route('friendlinks.index')); ?>" target="rightiframe"><span>友链列表</span></a>
                            </div>
                        </dd>
                    </dl>

                    <!--<dl>-->
                    <!--    <dt><small><img src="/Static/Admin/icons/12.png" alt=""></small><span>区域管理</span></dt>-->
                    <!--    <dd>-->
                    <!--        <div class="li">-->
                    <!--            <a href="<?php echo e(route('area.index')); ?>" target="rightiframe"><span>区域列表</span></a>-->
                    <!--        </div>-->

                    <!--        <div class="li">-->
                    <!--            <a href="<?php echo e(route('area_set.index')); ?>" target="rightiframe"><span>区域设置</span></a>-->
                    <!--        </div>-->
                    <!--    </dd>-->
                    <!--</dl>-->

                    <dl>
                        <dt><small><img src="/Static/Admin/icons/13.png" alt=""></small><span>留言管理</span></dt>
                        <dd>
                            <div class="li">
                                <a href="<?php echo e(route('message.index')); ?>" target="rightiframe"><span>留言列表</span></a>
                            </div>
                        </dd>
                    </dl>

                    <dl>
                        <dt><small><img src="/Static/Admin/icons/14.png" alt=""></small><span>网站日志</span></dt>
                        <dd>
                            <div class="li">
                                <a href="<?php echo e(route('logs.index')); ?>" target="rightiframe"><span>操作日志</span></a>
                            </div>
                        </dd>
                    </dl>

                </div>

            </div>
            <div class="center">
                <iframe src="<?php echo e(route('admin.body')); ?>" frameborder="0" id="rightiframe" name="rightiframe"></iframe>
                <div class="bottom">
                    <a href="" title="前台预览">
                        <i class="fa fa-globe"></i>
                    </a>

                    <a href="" title="生成百度地图">
                        <i class="fa fa-paw"></i>
                    </a>

                    <a href="" title="清空缓存">
                        <i class="fa fa-trash-o"></i>
                    </a>

                    <a href="" title="网站设置">
                        <i class="fa fa-cog"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script>
        $('.navbar dl dt').click(function () {
            if (!$(this).siblings('dd').hasClass('active')) {
                $('.navbar dl dd').removeClass('active');
                $(this).siblings('dd').removeClass('active');
                $(this).siblings('dd').addClass('active');
            } else {
                $('.navbar dl dd').removeClass('active');
                $(this).siblings('dd').removeClass('active');
            }

            if (!$(this).hasClass('activeTop')) {
                $('.navbar dl dt').removeClass('activeTop');
                $(this).removeClass('activeTop');
                $(this).addClass('activeTop');
            } else {
                $('.navbar dl dt').removeClass('activeTop');
                $(this).removeClass('activeTop');
            }
        })

        $('.navbar .li a').click(function () {
            $('.navbar .li a').removeClass('activelinks');
            $(this).addClass('activelinks');
        })

        $('.body .left').hover(function () {
            $('.rightmask').addClass('show');
        }, function () {
            $('.rightmask').removeClass('show');
        })

        // 生成网站地图
        $('#buildSitemap').click(function(){
            $.fn.inquire({
                theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                title: "操作提示",
                icon: "fa fa-warning",
                info: "您是否真的要生成全站网站地图，会同时生成2种格式，html、txt？",
                btninfo: ['生成', '取消']
            }, function () {
                $.get("<?php echo e(route('admin.makesitemap')); ?>", function(res){
                        if(res){
                            $.fn.alertshoweasy({
                                title: res.info,
                                icon: "fa fa-warning"
                            });
                        }
                });
            }, function () {})
        })

        // 清理缓存
        $('#clearCache').click(function(){
            $.fn.inquire({
                theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                title: "操作提示",
                icon: "fa fa-warning",
                info: "您是否要真的清除网站缓存？",
                btninfo: ['确定', '取消']
            }, function () {
                $.get("<?php echo e(route('admin.clearcache')); ?>", function(res){
                        if(res){
                            $.fn.alertshoweasy({
                                title: res.info,
                                icon: "fa fa-warning"
                            });
                        }
                });
            }, function () {})
        })

        // 推送到百度tsbaidu
        $('#tsbaidu').click(function(){
            $.fn.inquire({
                theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                title: "操作提示",
                icon: "fa fa-warning",
                info: "您是否真的要推送到百度么？每天最多只能推送3次",
                btninfo: ['推送', '取消']
            }, function () {
                $.get("<?php echo e(route('admin.tsbaidu')); ?>", function(res){
                    var res=JSON.parse(res);
                    if(res.success>0){
                        $.fn.alertshoweasy({
                            title: '推送成功',
                            icon: "fa fa-warning"
                        });
                    }
                });
            }, function () {})
        })
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/Desktop/英文官网/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Admin/Admin.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <div class="boxtool mb-10">
            <a href="<?php echo e(route('column.column_create_view')); ?>" class="b">
                <dl>
                    <dt><i class="fa fa-fw fa-align-justify"></i></dt>
                    <dd>创建栏目</dd>
                </dl>
            </a>
            <a href="<?php echo e(route('picture.picture_create_view')); ?>" class="c">
                <dl>
                    <dt><i class="fa fa-fw fa-image"></i></dt>
                    <dd>创建图片</dd>
                </dl>
            </a>

            <a href="<?php echo e(route('page.page_create_view')); ?>" class="d">
                <dl>
                    <dt><i class="fa fa-fw fa-paste"></i></dt>
                    <dd>创建单页</dd>
                </dl>
            </a>

            <a href="<?php echo e(route('logs.index')); ?>" class="e">
                <dl>
                    <dt><i class="fa fa-fw fa-file-text-o"></i></dt>
                    <dd>查看日志</dd>
                </dl>
            </a>

            <a href="<?php echo e(route('message.index')); ?>" class="f">
                <dl>
                    <dt><i class="fa fa-fw fa-envelope-o"></i></dt>
                    <dd>查看留言</dd>
                </dl>
            </a>
        </div>

        <table class="table table-fixed">
            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">网站状态</td>
                <td><?php echo e($set->web_state == '1' ? '开启' : '关闭'); ?></td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">客服状态</td>
                <td><?php echo e($set->kf_state == '1' ? '开启' : '关闭'); ?></td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">文档</td>
                <td>已发布文章数量 <span class="ftc-red"><?php echo e($article_count); ?></span> 篇；
                    待未上架文档数量 <span class="ftc-red"><?php echo e($article_count2); ?></span> 篇；
                    回收站文档数量 <span class="ftc-red"><?php echo e($article_count3); ?></span> 篇
                </td>
            </tr>


            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">未读留言</td>
                <td>您有 <span class="ftc-red"><?php echo e($message_count); ?></span> 条未读留言<?php if($message_count > 0): ?>
                        ，请去处理，<a href="" class='button-red button'>查看全部</a>
                    <?php endif; ?>
                </td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">版本</td>
                <td>google cms 7.1plus，暂无新版本更新</td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">操作系统</td>
                <td>PHP<?php echo e(PHP_VERSION); ?>、系统<?php echo e(PHP_OS); ?></td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">数据库</td>
                <td>Mysql 5.7</td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">日志</td>
                <td>日志数量 <span class="ftc-red"><?php echo e($logs_count); ?></span>
                    <?php if($logs_count > 500): ?>
                        日志数量过载，请去清理，<a href="" class='button-red button'>前去处理</a>
                    <?php endif; ?>
                </td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">系统状态</td>
                <td id="sysShow">本系统已激活</td>
            </tr>

            <tr style="display: none" id="sys">
                <td width="250" class="td40px" style="background: #f2f2f2">格式化系统</td>
                <td><a href="<?php echo e(route('admin.format')); ?>" onclick="return false"
                        class="button-red button resetAll">全局格式化</a></td>
            </tr>
        </table>

        <div id="spiderbox">
            <div class="panel">
                <div class="title">蜘蛛来访记录(仅记录最后一次的来访日期)</div>
                <?php
                $bgc = ['bgc-red', 'bgc-blue', 'bgc-green', 'bgc-yellow', 'bgc-black'];
                ?>
                <ul>
                    <?php $__currentLoopData = $spider; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><span><?php echo e($item->spider); ?>蜘蛛：</span>
                            <div><strong class="<?php echo e($bgc[rand(0, 4)]); ?>"><?php echo e($item->updated_at); ?></strong></div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function() {
            var clickCount = 0;
            $("#sysShow").click(function() {
                clickCount++;
                setTimeout(function() {
                    if (clickCount === 3) {
                        $('#sys').show();
                        clickCount = 0;
                    }
                }, 2000);
            });
        });

        var resetAll = $('.resetAll');
        resetAll.click(function() {
            $.fn.promptshow({
                title: "如需初始化，请输入'初始化系统'",
                type: 2, //1文本类型 2长文本textarea 三种
                icon: "fa fa-lock",
                width: "500px",
                value: "",
                theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                btninfo: ['确定', '取消']
            }, function(res) {
                var val = res.value; // promp的值
                var id = res.id; // 关闭弹窗的回调ID
                if (val == '初始化系统') {
                    $.get("<?php echo e(route('admin.format')); ?>", function(data) {
                        if (data.state == '1') {
                            $.fn.alertshoweasy({
                                title: data.info,
                                icon: "fa fa-warning"
                            });
                            $.fn.promptclose(id); // 关闭弹窗
                        }
                    });
                } else {
                    $.fn.alertshoweasy({
                        title: '输入错误',
                        icon: "fa fa-warning"
                    });
                }
            }, function(res) {
                // alert('取消');
            })
        })
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/Desktop/英文官网/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Body/Body.blade.php ENDPATH**/ ?>
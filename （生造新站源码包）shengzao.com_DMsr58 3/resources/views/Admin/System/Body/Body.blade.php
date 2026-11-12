<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <div class="boxtool mb-10">
            <a href="{{ route('column.column_create_view') }}" class="b">
                <dl>
                    <dt><i class="fa fa-fw fa-align-justify"></i></dt>
                    <dd>创建栏目</dd>
                </dl>
            </a>
            <a href="{{ route('picture.picture_create_view') }}" class="c">
                <dl>
                    <dt><i class="fa fa-fw fa-image"></i></dt>
                    <dd>创建图片</dd>
                </dl>
            </a>

            <a href="{{ route('page.page_create_view') }}" class="d">
                <dl>
                    <dt><i class="fa fa-fw fa-paste"></i></dt>
                    <dd>创建单页</dd>
                </dl>
            </a>

            <a href="{{ route('logs.index') }}" class="e">
                <dl>
                    <dt><i class="fa fa-fw fa-file-text-o"></i></dt>
                    <dd>查看日志</dd>
                </dl>
            </a>

            <a href="{{ route('message.index') }}" class="f">
                <dl>
                    <dt><i class="fa fa-fw fa-envelope-o"></i></dt>
                    <dd>查看留言</dd>
                </dl>
            </a>
        </div>

        <table class="table table-fixed">
            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">网站状态</td>
                <td>{{ $set->web_state == '1' ? '开启' : '关闭' }}</td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">客服状态</td>
                <td>{{ $set->kf_state == '1' ? '开启' : '关闭' }}</td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">文档</td>
                <td>已发布文章数量 <span class="ftc-red">{{ $article_count }}</span> 篇；
                    待未上架文档数量 <span class="ftc-red">{{ $article_count2 }}</span> 篇；
                    回收站文档数量 <span class="ftc-red">{{ $article_count3 }}</span> 篇
                </td>
            </tr>


            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">未读留言</td>
                <td>您有 <span class="ftc-red">{{ $message_count }}</span> 条未读留言@if ($message_count > 0)
                        ，请去处理，<a href="" class='button-red button'>查看全部</a>
                    @endif
                </td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">版本</td>
                <td>google cms 7.1plus，暂无新版本更新</td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">操作系统</td>
                <td>PHP{{ PHP_VERSION }}、系统{{ PHP_OS }}</td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">数据库</td>
                <td>Mysql 5.7</td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">日志</td>
                <td>日志数量 <span class="ftc-red">{{ $logs_count }}</span>
                    @if ($logs_count > 500)
                        日志数量过载，请去清理，<a href="" class='button-red button'>前去处理</a>
                    @endif
                </td>
            </tr>

            <tr>
                <td width="250" class="td40px" style="background: #f2f2f2">系统状态</td>
                <td id="sysShow">本系统已激活</td>
            </tr>

            <tr style="display: none" id="sys">
                <td width="250" class="td40px" style="background: #f2f2f2">格式化系统</td>
                <td><a href="{{ route('admin.format') }}" onclick="return false"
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
                    @foreach ($spider as $item)
                        <li><span>{{ $item->spider }}蜘蛛：</span>
                            <div><strong class="{{ $bgc[rand(0, 4)] }}">{{ $item->updated_at }}</strong></div>
                        </li>
                    @endforeach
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
                    $.get("{{ route('admin.format') }}", function(data) {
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

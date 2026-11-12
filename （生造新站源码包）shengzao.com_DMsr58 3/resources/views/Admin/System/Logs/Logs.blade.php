<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">日志列表</li>
        </ol>
        <div class="display-flex mb-10">
            <button class="button-red button-2x" title="清空日志" id="dellogs"><i class="fa fa-trash-o"></i></button>
        </div>
        <div class="mb-10">
            <table class="table table-fixed">
                    <tr>
                        <th width="60" class="th40px">ID</th>
                        <th width="100">管理员</th>
                        <th>动作</th>
                        <th width="120">操作IP</th>
                        <th width="165">时间</th>
                    </tr>
                    @foreach($list as $item)
                    <tr>
                        <td class="td40px">{{$item->id}}</td>
                        <td>{{$item->username}}</td>
                        <td>{{$item->action}}</td>
                        <td>{{$item->ip}}</td>
                        <td>{{$item->created_at}}</td>
                    </tr>
                    @endforeach
            </table>
        </div>

        <div class="fenyes">
            {{$list->links()}}
            <div class="fy">共<em>{{$list->lastPage()}}</em>页<em>{{$list->total()}}</em>条</div>
        </div>
    </div>
   <script>
            $('#dellogs').click(function(){
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您是否真的要清空网站日志么？",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="{{route('logs.logs_destory')}}";
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
            })

   </script>
</body>

</html>
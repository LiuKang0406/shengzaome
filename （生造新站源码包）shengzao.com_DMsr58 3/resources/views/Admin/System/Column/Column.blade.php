<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">栏目管理</li>
        </ol>
        @if(count($list)!=0)
            <div class="display-flex mb-10">
                <a class="button-green button-2x" title="创建栏目" href="{{route('column.column_create_view')}}"><i class="fa fa-plus"></i></a>
                <div class="display-flex toolbox">
                    <button class="button-green button-2x" title="更新排序" id="updatesort"><i class="fa fa-arrows-v"></i></button>
                </div>
            </div>
        @endif
        <div>
            <table class="table table-fixed" id="column">
                <thead>
                        <tr id="theader">
                            <th width="60"  class="th40px">ID</th>
                            <th width="55">图片</th>
                            <th>栏目名称</th>
                            <th width="100">栏目模型</th>
                            <th width="100">文章数量</th>
                            <th width="150">控制器</th>
                            <th width="120">页面模板</th>
                            <th width="100">栏目类型</th>
                            <th width="100">首页推荐</th>
                            <th width="100">显示状态</th>
                            <th width="65">分页数</th>
                            <th width="60">排序</th>
                            <th width="95">添加内容</th>
                            <th width="75">操作</th>
                        </tr>
                </thead>
                <tbody id="tbody">
                    @if(count($list)!=0)
                        @foreach ($list as $item)
                            <tr id="{{$item->id}}" pid="{{$item->pid}}">
                                <td>{{$item->id}}</td>
                                <td data-preview="imagepreview" data-imgsrc="{{$item->type_banner}}">
                                    @if($item->type_banner!='')
                                        <img src="/Static/Admin/imgs/jpg.png" alt="" width="22" style="cursor: pointer">
                                    @endif
                                </td>
                                <td class="icon-folder">{{str_repeat('|—',$item->level)}} <span class="ftc-red" style="font-size: 12px">{{$item->pid=='0'?'[ 顶 ]':''}}</span> {{$item->type_name}}</td>
                                <td>{{$item->moulds->mouldname}}</td>
                                <td>{{$item->column_article_count}}</td>
                                <td>{{$item->controller}}</td>
                                <td>{{$item->template}}</td>
                                <td>
                                    @if($item->type_item=='list')
                                        列表
                                    @elseif($item->type_item=='page')
                                        单页
                                    @elseif($item->type_item=='out')
                                        外链
                                    @endif
                                </td>
                                <td>{{$item->is_index=='1'?'推荐':'内页'}}</td>
                                <td><span class="{{$item->state=='1'?'':'ftc-red'}}">{{$item->state=='1'?'正常':'隐藏'}}</span></td>
                                <td><input type="number" class="input-small" value="{{$item->pagination}}" onchange="updatepagination('{{$item->id}}',this.value)"></td>
                                <td><input type="number" class="input-small" name="sort" onchange="addsort('{{$item->id}}',this.value)" value="{{$item->sort}}"></td>
                                <td>
                                    <a href="{{route('article.article_create_view',['id'=>$item->id])}}" class="button-black button"><i class="fa fa-plus"></i>&nbsp;添加文章</a>
                                </td>
                                <td>
                                    <div class="display-flex">
                                        <a href="/{{$item->controller}}/" target="_blank" class="button-blue button"><i class="fa fa-globe"></i></a>
                                        <a href="{{route('column.column_update_view',['id'=>$item->id])}}" class="button-green button"><i class="fa fa-edit"></i></a>
                                        <!--<a href="{{route('column.column_move_view',['id'=>$item->id])}}" class="button-yellow button" title="移动栏目"><i class="fa fa-random"></i></a>-->
                                        <!--<a href="javascript:;" class="button-red button delthis" data-id="{{$item->id}}"><i class="fa fa-trash-o"></i></a>-->
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="14">
                                <div class="nodata">
                                    很抱歉，目前暂无数据！
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    <script>

        $('.delthis').click(function(){
                var id=$(this).attr('data-id');
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您是否真的要删除当前栏目吗，删除当前栏目会删除当前栏目下的所有栏目和文章！",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="{{route('column.column_delete_one')}}";
                    obj.param= {id:id};
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
        })

        // 更新排序-----------------------------------------------------
        var arr=[];
        var obj={
            url:"{{route('column.column_sort_update')}}",
            headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')},
            param:{arr:arr}
        };

        $("#updatesort").click(function(){
            if(obj.param.arr.length=='0'){
                $.fn.alertshoweasy({
                    title:"更新失败，请至少更新一个排序",
                    icon:"fa fa-warning"
                });
                return false;
            }else{
                ajaxPostSuccessReload(obj);
            }
        })

        // ajax 修改分页
        var updatepagination = function(id,val){
            var obj={
                url:"{{route('column.column_pagination_update')}}",
                headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')},
                param:{
                    id:id,
                    pagination:val
                }
            };
            ajaxPostSuccessNoReload(obj);
        }

    </script>
</body>

</html>

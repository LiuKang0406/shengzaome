<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">图片列表</li>
        </ol>
        
        <div class="display-flex mb-10">
            <a class="button-green button-2x" href="{{route('picture.picture_create_view')}}"><i class="fa fa-file-image-o"></i></a>
            <span class="button-red button-2x ml-10 del_picture"><i class="fa fa-trash-o"></i></span>

            <form class="display-flex toolbox" method="get" action="{{route('picture.picture_search')}}">
                <input type="text" class="input input-border-grey ml-10" style="width: 220px;" name="key" value="{{$key['key']}}" maxlength="30" placeholder="请输入关键词">
                <button class="button-green button-2x"><i class="fa fa-search"></i></button>
                <a class="button-gery button-2x ml-10" title="全部图片" href="{{route('picture.index')}}"><i class="fa fa-navicon"></i></a>
            </form>
        </div>

        <div class="mb-10">
            <table class="table table-fixed">
                    <tr>
                        <th width="40" class="th40px">
                            <div class="display-flex">
                                <label class="input-checkbox-nowords">
                                    <input type="checkbox" type="checkbox" name="checkbox" id="checkall"><em></em>
                                </label>
                            </div>
                        </th>
                        <th width="60">ID</th>
                        <th width="55">图片</th>
                        <th>图片名称</th>
                        <th>图片链接</th>
                        <th width="150">所在位置</th>
                        <th width="100">关联栏目ID</th>
                        <th width="100">发布状态</th>
                        <th>调用字段</th>
                        <th width="60">排序</th>
                        <th>备注</th>
                        <th width="70">操作</th>
                    </tr>
                    @if($list->total()!=0)
                    @foreach($list as $item)
                    <tr>
                        <td>
                            <div class="display-flex">
                                <label class="input-checkbox-nowords">
                                    <input type="checkbox" name="id" class="area" value="{{$item->id}}"><em></em>
                                </label>
                            </div>
                        </td>
                        <td>{{$item->id}}</td>
                        <td data-preview="imagepreview" data-imgsrc="{{$item->litpic}}">
                            @if($item->litpic!='')
                                <img src="/Static/Admin/imgs/jpg.png" width="22" style="cursor: pointer">
                            @endif
                        </td>
                        <td>{{$item->title}}</td>
                        <td>{{$item->link}}</td>
                        <td>
                            @foreach ($picture_item as $value)
                                @if(  $item->position==$value['item'] )
                                    {{$value['name']}}
                                @endif
                            @endforeach
                        </td>
                        <td>{{$item->cid}}</td>
                        <td>
                            @if($item->state=='0')
                            <span class="ftc-red">审核</span>
                            @else
                            <span>正常</span>
                            @endif
                        </td>
                        <td>{{$item->call_field}}</td>
                        <td>{{$item->sort}}</td>
                        <td>{{$item->remark}}</td>
                        <td>
                            <div class="display-flex">
                                <a class="button-green button" href="{{route('picture.picture_update_view',['id'=>$item->id])}}"><i class="fa fa-edit"></i></a>
                                <a href="javascript:;" class="button-red button delthis" data-id="{{$item->id}}"><i class="fa fa-trash-o"></i></a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else 
                        <tr>
                            <td colspan="12">
                                <div class="nodata">
                                    很抱歉，目前暂无数据！
                                </div>
                            </td>
                        </tr>
                    @endif
            </table>
        </div>

        <div class="fenyes">
            {{$list->appends($key)->links()}}
            <div class="fy">共<em>{{$list->lastPage()}}</em>页<em>{{$list->total()}}</em>条</div>
        </div>
    </div>
    <script>
            $('.delthis').click(function(){
                var id=$(this).attr('data-id');
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您是否真的要删除当前这个图片吗！",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="{{route('picture.picture_delete_one')}}";
                    obj.param= {id:id};
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
            })

            // 批量删除
            var checkall= $('#checkall');
            checkall.click(function(){
                if(this.checked){   
                    $(".area").prop("checked", true);  
                }else{   
                    $(".area").prop("checked", false);
                } 
            })

            $('.del_picture').click(function(){
                var param={ url:"{{route('picture.picture_delete')}}" };
                state_update(param,'您是否真的要删除当前图片么');
            });
            function state_update(param,info){
                var id=[];
                $('input[name="id"]:checked').each(function(){  
                    id.push($(this).val());
                });
                if(id.length==0){
                    $.fn.alertshoweasy({
                        title:"请先选择至少一个图片",
                        icon: "fa fa-warning"
                    });
                    return false;
                }
                var obj={
                    url:param.url,
                    headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')},
                    param:{id:id}
                };

                $.fn.inquire({
                    theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                    title: "操作提示",
                    icon: "fa fa-warning",
                    info: info,
                    btninfo: ['确定', '取消']
                }, function () {
                    ajaxPostSuccessReload(obj);
                }, function (){})
            }
           
    </script>
</body>

</html>
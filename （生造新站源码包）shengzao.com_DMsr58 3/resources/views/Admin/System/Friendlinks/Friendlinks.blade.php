<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">友链列表</li>
        </ol>
        <div class="display-flex mb-10">
            @if($keywords)
                <button class="button-white button-2x mr-10" onclick="javascript:history.back(-1);"><i class="fa fa-chevron-left"></i></button>
            @endif
            <button class="button-green button-2x mr-10 " data-modelstatic="model" data-modelid="1"><i class="fa fa-edit"></i></button>
           
            <button class="button-red button-2x mr-10 del_friendlinks"><i class="fa fa-trash-o"></i></button>
            <form class="display-flex toolbox" action="{{route('friendlinks.friendlinks_search')}}" method="post">
                @csrf
                <input type="text" class="input input-border-grey ml-10" name="keywords" value="{{$keywords}}" style="width: 220px;" maxlength="35" placeholder="请输入关键词">
                <button class="button-green button-2x"><i class="fa fa-search"></i></button>
                <span class="button-green button-2x ml-10" title="更新排序" id="updatesort"><i class="fa fa-arrows-v"></i></span>
                <a class="button-gery button-2x ml-10" title="全部友链" href="{{route('friendlinks.index')}}"><i class="fa fa-navicon"></i></a>
            </form>
        </div>
        <div class="mb-10">
            <table class="table table-fixed">
                <tbody>
                    <tr>
                        <th width="40" class="th40px">
                            <div class="display-flex">
                                <label class="input-checkbox-nowords">
                                    <input type="checkbox" type="checkbox" name="checkbox" id="checkall"><em></em>
                                </label>
                            </div>
                        </th>
                        <th width="60">ID</th>
                        <th>友链名称</th>
                        <th>友链链接</th>
                        <th width="60">排序</th>
                        <th width="70">操作</th>
                    </tr>
                    @if($list->total()!=0)
                        @foreach ($list as $item)
                            <tr>
                                <td>
                                    <div class="display-flex">
                                        <label class="input-checkbox-nowords">
                                            <input type="checkbox" name="id" class="area" value="{{$item->id}}"><em></em>
                                        </label>
                                    </div>
                                </td>
                                <td>{{$item->id}}</td>
                                <td>{{$item->link_name}}</td>
                                <td>{{$item->url}}</td>
                                <td><input type="text" class="input-small" name="sort" onchange="addsort('{{$item->id}}',this.value)" value="{{$item->sort}}"></td>
                                <td>
                                    <div class="display-flex">
                                        <a href="javascript:;" class="button-green button editthis" data-obj='{"id":"{{$item->id}}","link_name":"{{$item->link_name}}","url":"{{$item->url}}","sort":"{{$item->sort}}"}'><i class="fa fa-edit"></i></a>
                                        <a href="javascript:;" class="button-red button delthis" data-id="{{$item->id}}"><i class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6">
                                <div class="nodata">
                                     很抱歉，目前暂无数据！
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="fenyes">
            {{$list->appends(['keywords'=>$keywords])->links()}}
            <div class="fy">共<em>{{$list->lastPage()}}</em>页<em>{{$list->total()}}</em>条</div>
        </div>
    </div>

    <!-- 友链 -->
    <div class="win-background" data-model="hide" data-modelbox="1">
        <div class="innerbox">
                <div class="modelbox">
                    <div class="header">
                        <div class="titlebox">
                            <i class="fa fa-link"></i><em>创建友链</em>
                        </div>
                        <span  data-cancel="btn"><i class="fa fa-times"></i></span>
                    </div>
                    <form id="getForm">
                        <div class="body">
                            <div class="input-col">
                                <label>
                                    <span><small class="required">*</small>友链名称</span>
                                    <input type="text" class="input" name="link_name" maxlength="30" placeholder="请输入">
                                </label>
                            </div>

                            <div class="input-col">
                                <label>
                                    <span><small class="required">*</small>友链链接</span>
                                    <input type="text" class="input url" name="url" maxlength="60" placeholder="请输入" value="http://">
                                </label>
                            </div>

                            <div class="input-col">
                                <label>
                                    <span>排序</span>
                                    <input type="number" class="input number"  name="sort" placeholder="请输入">
                                </label>
                            </div>
                        </div>
                        <div class="footer">
                            <span class="button-2x button-red" id="save">确定</span>
                            <span class="button-2x button-white" data-cancel="btn">取消</span>
                        </div>
                    </form>
                </div>
        </div>
    </div>
    <!-- 友链 -->

    <!-- 友链 修改 -->
    <div class="win-background" style="display: none" id="update_friendlinks">
        <div class="innerbox">
                <div class="modelbox">
                    <div class="header">
                        <div class="titlebox">
                            <i class="fa fa-link"></i><em>修改友链</em>
                        </div>
                        <span id="cancel-btn-span"><i class="fa fa-times"></i></span>
                    </div>
                    <form id="getForm2">
                        <div class="body">
                            <div class="input-col">
                                <label>
                                    <span><small class="required">*</small>友链名称</span>
                                    <input type="text" class="input" name="link_name" id="link_name" maxlength="30" placeholder="请输入">
                                </label>
                            </div>
                            <input type="hidden" name="id" id="fid">
                            <div class="input-col">
                                <label>
                                    <span><small class="required">*</small>友链链接</span>
                                    <input type="text" class="input url" name="url" id="url" maxlength="60" placeholder="请输入" value="http://">
                                </label>
                            </div>

                            <div class="input-col">
                                <label>
                                    <span>排序</span>
                                    <input type="number" class="input number" id="sort" name="sort" placeholder="请输入">
                                </label>
                            </div>
                        </div>
                        <div class="footer">
                            <span class="button-2x button-red" id="friendlinks-btn">确定</span>
                            <span class="button-2x button-white" id="cancel-btn">取消</span>
                        </div>
                    </form>
                </div>
        </div>
    </div>
    <!-- 友链 修改-->
   
    <script>
            $('.delthis').click(function(){
                var id=$(this).attr('data-id');
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您是否真的要删除当前友链！",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="{{route('friendlinks.friendlinks_delete_one')}}";
                    obj.param= {id:id};
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
            })

            // 创建超链接
            $('#save').click(function(event){
                event.preventDefault();
                var obj={};
                obj.url="{{route('friendlinks.friendlinks_create')}}";
                obj.param= $('#getForm').serializeObject();
                if(obj.param.link_name==""){
                    $.fn.alertshoweasy({
                        title:'请填写友链名称',
                        icon:"fa fa-warning"
                    });
                    return false;
                }

                if(obj.param.url==""){
                    $.fn.alertshoweasy({
                        title:'请填写友链地址',
                        icon:"fa fa-warning"
                    });
                    return false;
                }

                if(!isUrl(obj.param.url)){
                    $.fn.alertshoweasy({
                        title:'友链地址错误，请重新填写',
                        icon:"fa fa-warning"
                    });
                    return false;
                }
                obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                ajaxPostSuccessReload(obj); 
            })

            // 修改排序
            var arr=[]; 
            var obj={
                url:"{{route('friendlinks.friendlinks_sort_update')}}", 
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

            // 修改窗口
            $('.editthis').click(function(){
                var data=JSON.parse($(this).attr('data-obj'));
                $('#link_name').val(data.link_name);
                $('#url').val(data.url);
                $('#sort').val(data.sort);
                $('#fid').val(data.id);
                $("#update_friendlinks").show();
            })
            // 关闭修改窗口
            $("#cancel-btn-span,#cancel-btn").click(function(){
                $('#link_name').val("");
                $('#url').val("");
                $('#sort').val("");
                $('#fid').val("");
                $("#update_friendlinks").hide();
            })
            // 保存修改
            $('#friendlinks-btn').click(function(event){
                event.preventDefault();
                var obj={};
                obj.url="{{route('friendlinks.friendlinks_info_update')}}";
                obj.param= $('#getForm2').serializeObject();
                if(obj.param.link_name==""){
                    $.fn.alertshoweasy({
                        title:'请填写友链名称',
                        icon:"fa fa-warning"
                    });
                    return false;
                }

                if(obj.param.url==""){
                    $.fn.alertshoweasy({
                        title:'请填写友链地址',
                        icon:"fa fa-warning"
                    });
                    return false;
                }

                if(!isUrl(obj.param.url)){
                    $.fn.alertshoweasy({
                        title:'友链地址错误，请重新填写',
                        icon:"fa fa-warning"
                    });
                    return false;
                }
                obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                ajaxPostSuccessReload(obj); 
            })
            
            // 全选删除
            var checkall= $('#checkall');
            checkall.click(function(){
                if(this.checked){   
                    $(".area").prop("checked", true);  
                }else{   
                    $(".area").prop("checked", false);
                } 
            })

            var param={ url:"{{route('friendlinks.friendlinks_delete')}}" };
            $('.del_friendlinks').click(function(){
                var id=[];
                $('input[name="id"]:checked').each(function(){  
                    id.push($(this).val());
                });
                if(id.length==0){
                    $.fn.alertshoweasy({
                        title:"请先选择一个友情链接",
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
                    info: "您是否真的要删除当前友情链接么?",
                    btninfo: ['确定', '取消']
                }, function () {
                    ajaxPostSuccessReload(obj);
                }, function (){})
            });

    </script>
</body>

</html>
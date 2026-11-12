<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">回收站</li>
        </ol>
        <div class="display-flex mb-10">
            <button class="button-yellow button-2x off_article" title="批量还原:还原状态为下架"><i class="fa fa fa-retweet"></i></button>
            <button class="button-red button-2x ml-10 desoory_article" title="彻底删除:删错所选的"><i class="fa fa-eraser"></i></button>
            <button class="button-black button-2x ml-10 desoory_article_all" title="清空回收站"><i class="fa fa-trash"></i></button>
            <form action="{{route('article.article_recycle_view')}}" method="get" class="display-flex toolbox">
                <select class="select-block ml-10" style="width: 200px;" name="cid">
                    <option value="">所属栏目：请选择</option>
                        @foreach($column as $item)
                            <option value="{{$item->id}}" {{$item->id==$cid?"selected":""}}>{{str_repeat('|—',$item->level)}}{{$item->type_name}}</option>
                        @endforeach
                </select>

                <input type="text" class="input input-border-grey dateico ml-10" style="width: 220px;" id="created_at" value="{{$created_at}}" name="created_at" placeholder="请选择时间段" readonly>
                <input type="text" class="input input-border-grey ml-10" style="width: 220px;" name="key" value="{{$key}}" maxlength="30" placeholder="请输入关键词">
                <button class="button-green button-2x"><i class="fa fa-search"></i></button>
                <a class="button-gery button-2x ml-10" title="全部回收站文档" href="{{route('article.article_recycle_view')}}"><i class="fa fa-navicon"></i></a>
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
                        <th width="55">图片</th>
                        <th>文档名称</th>
                        <th width="70">标记</th>
                        <th width="150">所属栏目</th>
                        <th width="100">打开方式</th>
                        <th width="85">文档评论</th>
                        <th width="95">显示状态</th>
                        <th width="158">删除日期</th>
                        <th width="60">排序</th>
                        <th width="60">点击</th>
                        <th width="60">赞</th>
                        <th width="68">操作</th>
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
                            <td data-preview="imagepreview" data-imgsrc="{{$item->bigpic}}">
                                @if($item->bigpic!='')
                                    <img src="/Static/Admin/imgs/jpg.png" width="22" style="cursor: pointer">
                                @endif
                            </td>

                            <td class="icon-word">{{$item->title}}</td>
                            <td>
                                @if($item->flag=="index")
                                主页
                                @elseif($item->flag=="top")
                                头条
                                @elseif($item->flag=="hot")
                                热门
                                @elseif($item->flag=="recommend")
                                推荐
                                @endif
                            </td>
                            <td>{{$item->article_column->type_name}}</td>
                            <td>
                                @if($item->target=='_self')
                                直接打开
                                @else
                                新建窗口
                                @endif
                            </td>
                            <td>
                                @if($item->comment=='0')
                                <span class="ftc-red">禁止</span>
                                @else
                                <span>允许</span>
                                @endif
                            </td>
                            <td>
                                @if($item->is_delete=='0')
                                <span  class="ftc-red">回收站暂存</span>
                                @endif
                            </td>
                            <td>{{$item->updated_at}}</td>
                            <td>{{$item->sort}}</td>
                            <td>{{$item->click}}</td>
                            <td>{{$item->fabulous}}</td>
                            <td>
                                <div class="display-flex">
                                    <button class="button-blue button"><i class="fa fa-globe"></i></button>
                                    <a href="javascript:;" class="button-yellow button recycle" data-id="{{$item->id}}"><i class="fa fa-reply"></i></a>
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
        <div class="fenyes">
            {{$list->appends(['cid'=>$cid,'state'=>$state,'created_at'=>$created_at,'key'=>$key])->links()}}
            <div class="fy">共<em>{{$list->lastPage()}}</em>页<em>{{$list->total()}}</em>条</div>
        </div>
    </div>
    <script>

            // 还原单个
            $('.recycle').click(function(){
                var id=$(this).attr('data-id');
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您是否真的要还原当前文章吗，还原后的文档未下架状态",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="{{route('article.article_recycle_one')}}";
                    obj.param= {id:id};
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
            })

            // 彻底删除全部
            $('.desoory_article_all').click(function(){
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您是否真的要彻底清空回收站的全部内容么？清空后无法找回！",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="{{route('article.article_destory_all')}}";
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
            })

            laydate.render({
                elem: '#created_at',
                theme: '#0ba360',
                range: '到'
            });

            // 批量删除
            var checkall= $('#checkall');
            checkall.click(function(){
                if(this.checked){
                    $(".area").prop("checked", true);
                }else{
                    $(".area").prop("checked", false);
                }
            })

            // 批量还原
            $('.off_article').click(function(){
                var param={ url:"{{route('article.article_recycle')}}" };
                state_update(param,'您是否真的要还原当前文档么，还原后的文档未下架状态');
            });

            $('.desoory_article').click(function(){
                var param={ url:"{{route('article.article_destory')}}" };
                state_update(param,'您是否真的要永久删除所选文档么，删除后将不可找回！');
            })

            function state_update(param,info){
                var id=[];
                $('input[name="id"]:checked').each(function(){
                    id.push($(this).val());
                });
                if(id.length==0){
                    $.fn.alertshoweasy({
                        title:"请先选择至少一个文档",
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

<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">移动栏目</li>
        </ol>


        <div class="display-flex mb-10">
            <button class="button-white button-2x mr-10" onclick="javascript:history.back(-1);"><i class="fa fa-chevron-left"></i></button>
        </div>

        <div class="tip-box-green mb-10">提示：不允许从父级移动到子级目录，只允许子级到更高级或同级或不同父级的情况 <span data-hide="show"><i class="fa fa-times"></i></span></div>

        <form id="getForm">
            <div class="tab-box">
                <div class="tab-body">
                    <div class="tab-li active">
                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">你选择的栏目是</span>
                                <input type="text" class="input" placeholder="请输入" name="type_name" maxlength="100" value="{{$category->type_name}}" readonly style="background-color: #f2f2f2">
                            </label>
                        </div>

                        <input type="hidden" name="old_id"  value="{{$category->id}}">
                        <input type="hidden" name="old_pid" value="{{$category->pid}}">

                        <div class="input-row">
                            <label>
                                <span class="span-input-title">移动到的栏目</span>
                                <select class="select-block" name="pid">
                                    <option value="0">顶级栏目</option>
                                    @if($list)
                                        @foreach ($list as $item)
                                            <option value="{{$item->id}}">{{str_repeat('|—',$item->level)}}{{$item->type_name}}</option>
                                        @endforeach
                                    @endif
                                </select>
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

        // 移动栏目
        $('#save').click(function(event){
            event.preventDefault();
            var obj={};
            obj.url="{{route('column.column_move')}}";
            obj.param= $('#getForm').serializeObject();
            obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
            ajaxPostSuccessReload(obj);
        })

    </script>
</body>

</html>

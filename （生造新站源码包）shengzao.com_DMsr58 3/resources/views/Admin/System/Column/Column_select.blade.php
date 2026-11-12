<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">栏目选择</li>
        </ol>
        <div class="box">
            <div class="tab-box">
                <form action="{{route('article.article_create_view')}}" method="get">
                    <div class="tab-body">
                        <div class="tab-li active">
                            <div class="input-row ">
                                <label>
                                    <select class="select-block" name="id">
                                        @foreach ($list as $item)
                                            <option value="{{$item->id}}">{{str_repeat('|—',$item->level)}}{{$item->type_name}}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="tab-footer">
                        <button class="button-green button-2x"><i class="fa fa-save fa-fw"></i>&nbsp;下一步</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{$category->seo_title}}</title>
    <meta name="keywords" content="{{$category->keywords}}"/>
    <meta name="description" content="{{$category->description}}"/>
    @include('Home.P.Resouce')
</head>
<body>
    @include('Home.P.nav')
    @include('Home.P.Bannerinner')
    @include('Home.P.BreadNav2')
    <section class="single_page">
        <div class="leftmenu">
            <dl class="title">
                <dt>关于我们</dt>
                <dd>About</dd>
            </dl>
            <ul>
                @foreach ($children_category as $item)
                <dl class="list">
                    <dt class="{{$item['id']==$category['id']?"active":''}}"><a href="{{$item['controller']}}">{{$item['type_name']}}</a></dt>
                    @foreach ($item['children'] as $item2)
                    <dd><a href="{{$item2['controller']}}" class="{{$item2['id']==$category['id']?"active":''}}">{{$item2['type_name']}}</a></dd>
                    @endforeach
                </dl>
                @endforeach
            </ul>
        </div>
        <div class="rightmain">
            <h3>{{$category->type_name}}</h3>
            <div class="single_content">{!!$category->content!!}</div>
        </div>
    </section>
    @include('Home.P.Footer')
</body>
</html>

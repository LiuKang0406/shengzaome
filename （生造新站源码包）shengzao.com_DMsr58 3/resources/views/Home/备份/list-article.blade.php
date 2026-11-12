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

    <section class="list_article3">
        <div class="left">
            <dl class="title">
                <dt>{{$top_category->type_name}}</dt>
                <dd>{{$top_category->type_name_en}}</dd>
            </dl>
            @foreach ($children_category as $item)
            <dl class="list">
                <dt class="{{$item['id']==$category['id']?"active":''}}"><a href="{{$item['controller']}}">{{$item['type_name']}}</a></dt>
                @foreach ($item['children'] as $item2)
                <dd><a href="{{$item2['controller']}}" class="{{$item2['id']==$category['id']?"active":''}}">{{$item2['type_name']}}</a></dd>
                @endforeach
            </dl>
            @endforeach
        </div>
        <div class="rightlist">
            <ul class="rnews">
                @foreach ($list as $item)
                <li>
                    <a href="{{$item->arcurl}}">
                        <span>{{$item->title}}</span>
                        <em>[{{date('m-d',strtotime($item->created_at))}}]</em>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </section>


    @include('Home.P.Footer')
</body>

</html>

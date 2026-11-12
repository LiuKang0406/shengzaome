<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{$article->title}}_{{$category->seo_title}}</title>
    <meta name="keywords" content="{{$article->keywords}}"/>
    <meta name="description" content="{{$article->description}}"/>
    @include('Home.P.Resouce')
</head>

<body>
    @include('Home.P.nav')
    @include('Home.P.Bannerinner')

    <section class="list_images2">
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
        <div class="images_article">
            <div class="images_title">
                <h2>{{$article->title}}</h2>
                <p>添加时间：{{date('Y-m-d',strtotime($article->created_at))}}</p>
            </div>
            @if ($article->litpic!='')
            <div class="images_top">
                <img src="{{$article->litpic}}" alt="{{$article->title}}">
            </div>
            @endif
            <div class="images_content">{!!$article->content!!}</div>
        </div>
    </section>

    @include('Home.P.Footer')
</body>

</html>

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

    <section class="list_images">
        <div class="left">
            <dl class="title">
                <dt>{{$top_category->type_name}}</dt>
                <dd>{{$top_category->type_name_en}}</dd>
            </dl>
            @foreach ($children_category as $item)
                <dl class="list">
                    <dt class="{{ $item['id'] == $category['id'] ? 'active' : '' }}"><a
                            href="{{ $item['controller'] }}">{{ $item['type_name'] }}</a></dt>
                    @foreach ($item['children'] as $item2)
                        <dd class="{{ $item2['id'] == $category['id'] ? 'active' : '' }}"><a
                                href="{{ $item2['controller'] }}">{{ $item2['type_name'] }}</a></dd>
                    @endforeach
                </dl>
            @endforeach

        </div>
        <div class="right">
            @foreach ($list as $item)
                <div class="libox">
                    <a href="{{ $item->arcurl }}" class="img"><img
                            src="{{ $item->litpic == '' ? '/Static/Default/default.jpg' : $item->litpic }}"
                            alt="{{ $item->title }}"></a>
                    <a href="{{ $item->arcurl }}" class="tt">{{ $item->title }}</a>
                </div>
            @endforeach
        </div>
    </section>
    @include('Home.P.Footer')
</body>

</html>

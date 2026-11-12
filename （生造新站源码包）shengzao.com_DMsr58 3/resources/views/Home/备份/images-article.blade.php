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
            <div class="moreNav">
                <img src="/Static/Home/images/zkai.svg" alt="">
            </div>
            <div class="leftNavBox">
                @foreach ($children_category as $item)
                <div class="list_boxs">
                        <div class="{{ $item['id'] == $category['id'] ? 'list_top active' : 'list_top' }}"><a href="{{ $item['controller'] }}">{{ $item['type_name'] }}</a></div>
                        @if (count($item['children'])>0)
                        <div class="list_down" >
                            @foreach ($item['children'] as $item2)
                            <div class="{{ $item2['id'] == $category['id'] ? 'active' : '' }}"><a href="{{ $item2['controller'] }}">{{ $item2['type_name'] }}</a></div>
                            @endforeach
                        </div>
                        @endif
                </div>
                @endforeach
            </div>
        </div>
        <div class="images_article">
            <div class="images_title">
                <h2>{{$article->title}}</h2>
                <p>添加时间：{{date('Y-m-d',strtotime($article->created_at))}}</p>
            </div>
            <div class="images_content">{!!$article->content!!}</div>
        </div>
    </section>
    <script>
       $('.moreNav img').click(function(){
            $('.leftNavBox').toggleClass('show');
        })
    </script>
    @include('Home.P.Footer')
</body>
</html>

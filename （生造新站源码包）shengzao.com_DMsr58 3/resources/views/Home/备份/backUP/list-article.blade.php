<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=0">
    <title>{{$category->seo_title}}</title>
    <meta name="keywords" content="{{$category->keywords}}"/>
    <meta name="description" content="{{$category->description}}"/>
    @include('Home.public.stylejs')
</head>

<body>
    @include('Home.public.header')
    <div id="bannerinner">
        <img src="{{$top_category->type_banner}}" alt="">
    </div>
    <section class="container">
        @include('Home.public.left')
        <div class="right">
            <div class="box">
                <div class="bread">
                    当前位置：{!!$bread_crumb!!}
                </div>
                <div class="main">
                    <div class="newsbox">
                        @foreach ($list as $item)
                            <dl>
                                <dt>
                                    <strong>{{date('m-d',strtotime($item->created_at))}}</strong>
                                    <em>{{date('Y',strtotime($item->created_at))}}</em>
                                </dt>
                                <dd class="desc">
                                    <a href="{{$item->arcurl}}">{{$item->title}}</a>
                                    <p>摘要：{{$item->description}}</p>
                                </dd>
                                <dd class="more">
                                    <a href="{{$item->arcurl}}">查看详情</a>
                                </dd>
                            </dl>
                        @endforeach
                    </div>
                    <div class="fy">{{$list->links()}}</div>
                </div>
                @include('Home.public.newsproducts')
            </div>
        </div>
    </section>
    @include('Home.public.footer')
</body>

</html>

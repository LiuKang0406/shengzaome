<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=0">
    <title>{{$article->title}}_{{$category->seo_title}}</title>
    <meta name="keywords" content="{{$article->keywords}}"/>
    <meta name="description" content="{{$article->description}}"/>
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
                    <div class="article">
                        <h3>{!!$article->title!!}</h3>
                        <div class="info">日期：<em>{{date('Y-m-d',strtotime($article->created_at))}}</em>&emsp;&emsp;点击：<em>{{$article->click}}</em>次&emsp;&emsp;
                            所属栏目：<a href="/{{$category->controller}}/">{{$category->type_name}}</a>
                        </div>
                        <article>{!!$article->content!!}</article>
                        {{-- <ul>
                            <li>上一篇：<a href="">由媒体来宣布下任总统了？”既然下任总统的官宣不是由媒体来报...</a></li>
                            <li>下一篇：<a href="">而在9日特朗普曾在推特上表示，“从什么时候开始...</a></li>
                        </ul> --}}
                    </div>
                </div>

                @include('Home.public.newsproducts')
            </div>
        </div>
    </section>

    @include('Home.public.footer')
</body>

</html>

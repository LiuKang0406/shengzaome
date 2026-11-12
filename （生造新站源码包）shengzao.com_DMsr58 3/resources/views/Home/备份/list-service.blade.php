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
    @include('Home.P.BreadNav')
    <section class="list_article">
        <div class="leftImg">
            <img src="/Static/Home/images/ask.png" alt="">
        </div>
        <div class="rightInfo">
            <div class="lartitle">
                CT-<strong>GRANITE</strong>
            </div>

            <dl class="rttl">
                <dt>{{$category->type_name}}</dt>
                <dd>{{$category->type_name_en}}</dd>
            </dl>

            <ul class="rnews">
                @foreach ($list as $item)
                <li>
                    <a href="{{$item->arcurl}}">
                        <span>{{$item->title}}</span>
                        <em>[ {{date('m-d',strtotime($item->created_at))}} ]</em>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </section>

    @include('Home.P.Footer')
</body>


</html>

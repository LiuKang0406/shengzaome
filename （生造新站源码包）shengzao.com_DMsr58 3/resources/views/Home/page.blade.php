<!DOCTYPE html>
<html lang="{{ $html_lang }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <title>{{$category->seo_title}}</title>
    <meta name="keywords" content="{{$category->keywords}}"/>
    <meta name="description" content="{{$category->description}}"/>
    @include('Home.Public.resouce')
</head>

<body>
    @include('Home.Public.header')
    @include('Home.Public.banner')

    <div class="container">
        <div class="row">
            <div class="left">
                @include('Home.Public.left')
            </div>
            <div class="right">
                @include('Home.Public.breadmenu')
                <div class="page">
                        <h2>{{$category->type_name}}</h2>
                        <div class="pageContent">{!!$category->content!!}</div>
                </div>
            </div>
        </div>
    </div>
    @include('Home.Public.footer')
    @include('Home.Public.footerjs')
</body>

</html>

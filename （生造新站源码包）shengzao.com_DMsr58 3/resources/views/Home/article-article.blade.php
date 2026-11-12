<!DOCTYPE html>
<html lang="{{ $html_lang }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <title>{{$article->title}}_{{$category->seo_title}}</title>
    <meta name="keywords" content="{{$article->keywords}}"/>
    <meta name="description" content="{{$article->description}}"/>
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

                <div class="articleArticle">
                    <h3>{{$article->title}}</h3>
                    <div class="info"><small>Published: {{date('Y-m-d',strtotime($article->created_at))}}</small><small>Views: {{$article->click}}</small><small class="back" onclick="history.back()">Back</small></div>
                    <div class="desc">Summary: {{$article->description}}</div>
                    <article>{!!$article->content!!}</article>
                    <div class="wraing">
                        <p>Website Notice: Some content in this article is collected from online sources. If any infringement occurs, please notify us through proper channels.</p>
                    </div>
                    <div class="zxLink">
                        <a href="{{$set->other_code}}"  target="_blank">Contact Us</a>
                        <p>24/7 Free Hotline {{$company->company_400}}</p>
                    </div>
                </div>
                <div class="prevNext">
                    <ul>
                        {!!$article::prev($article->id,$category->id)!!}
                        {!!$article::next($article->id,$category->id)!!}
                    </ul>
                </div>

            </div>
        </div>
    </div>
    @include('Home.Public.footer')
    @include('Home.Public.footerjs')

</body>

</html>

<!DOCTYPE html>
<html lang="{{ $html_lang }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    @php
        $seo_title = $article->title . ' | ' . ($category->type_name ?? '');
        $seo_keywords = $article->keywords ?? $category->keywords ?? '';
        $seo_description = $article->description ?? ($article->title ?? '');
        $seo_type = 'article';
        $seo_image = !empty($article->litpic) ? url($article->litpic) : ($baseUrl ?? 'https://shengzaome.com') . '/Static/Home/imgs/logo.png';
    @endphp
    @include('Home.Public.seo-head')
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
                    <h1>{{$article->title}}</h1>
                    <div class="info">
                        <small>Published: <time datetime="{{$article->created_at->toIso8601String()}}">{{date('Y-m-d',strtotime($article->created_at))}}</time></small>
                        <small>Views: {{$article->click}}</small>
                        <small class="back" onclick="history.back()">Back</small>
                    </div>
                    <div class="desc">Summary: {{$article->description}}</div>
                    <article>{!!$article->content!!}</article>
                    <div class="wraing">
                        <p>Website Notice: Some content in this article is collected from online sources. If any infringement occurs, please notify us through proper channels.</p>
                    </div>
                    @php
                        $waNumber = $company->whatsapp_number ?? '8617600380406';
                        $waText = rawurlencode('Inquiry Source: ' . url()->current());
                    @endphp
                    <div class="zxLink">
                        <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener">Contact Us</a>
                        <a class="msgLink" href="/message" target="_blank">Leave a Message</a>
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

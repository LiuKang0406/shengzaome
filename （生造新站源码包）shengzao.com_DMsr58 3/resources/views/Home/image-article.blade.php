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
                    <h1 class="articleTitle">{{$article->title}}</h1>
                    <div class="articleSwiper">
                        <div class="leftMain">
                            <div class="swiper-container">
                                <div class="swiper-wrapper">
                                    @if(isset($article->conf_data['arccfg_piclist']) && $article->conf_data['arccfg_piclist']!="")
                                        @foreach (explode('|', $article->conf_data['arccfg_piclist']) as $item)
                                            <div class="swiper-slide" style="background-image:url({{$item}})"></div>
                                        @endforeach
                                    @else
                                  
                                        <div class="swiper-slide" style="background-image:url({{$article->litpic}})"></div>
                                    @endif
                                </div>
                                <div class="swiper-pagination"></div>
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>
                        </div>
                        <div class="rightInfo">
                            <ul>
                                <li>Series: <small>{{$article->article_column->type_name}}</small></li>
                                <li>Model: <small>{{$article->conf_data['arccfg_xinghao'] ?? '-'}}</small></li>
                                <li>Sold：<small>{{$article->conf_data['arccfg_sales'] ??  ''}}</small></li>
                                <li>Views：<small>{{$article->click}}</small></li>
                                <li>Operation：<small onclick="history.back()">Back</small></li>
                                <li>Inquiry：<a href="https://wa.me/{{ $company->whatsapp_number ?? '8617600380406' }}" target="_blank">Online Chat</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="atoptitle">
                        <strong>Introduction</strong>
                    </div>
                    <article class="articlePro">{!!$article->content!!}</article>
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
    <script>
        var swiper = new Swiper('.swiper-container', {
            effect: 'flip',
            grabCursor: true,
            pagination: {
                el: '.swiper-pagination',
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    </script>
</body>

</html>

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

    <div class="container">
        <div class="row">
            <div class="left">
                @include('Home.Public.left')
            </div>
            <div class="right">
                @include('Home.Public.breadmenu')
                <div class="articleArticle">
                    <h1 class="articleTitle">{{$article->title}}</h1>
                    <div class="salesActions">
                        <a class="btnQuote" href="#inquiry">Get a Quote</a>
                        <a class="btnWa" href="https://wa.me/{{ $company->whatsapp_number ?? '8618103718582' }}" target="_blank" rel="noopener">Chat on WhatsApp</a>
                        @php
                            $manualLink = trim((string) ($article->conf_data['arccfg_manual'] ?? ''));
                            if ($manualLink !== '' && !preg_match('#^https?://#i', $manualLink) && strpos($manualLink, '/') !== 0) {
                                $manualLink = '/' . $manualLink;
                            }
                        @endphp
                        @if($manualLink !== '')
                        <a class="btnManual" href="{{ $manualLink }}" target="_blank" rel="noopener">Download Manual</a>
                        @endif
                        <span>Reply within 12 hours · Factory direct price</span>
                    </div>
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
                                <li>Model: <small>{{$article->conf_data['arccfg_xinghao'] ?? '-'}}</small></li>
                                <li>Operation：<small onclick="history.back()">Back</small></li>
                            </ul>
                        </div>
                    </div>
                    @php
                        $paramMap = [
                            'Power' => 'arccfg_power',
                            'Purpose' => 'arccfg_purpose',
                            'Features' => 'arccfg_features',
                            'Working Range' => 'arccfg_workingrange',
                            'Warranty' => 'arccfg_warranty',
                        ];
                        $params = [];
                        foreach ($paramMap as $paramLabel => $paramKey) {
                            $paramValue = trim((string) ($article->conf_data[$paramKey] ?? ''));
                            if ($paramValue !== '') {
                                $params[$paramLabel] = $paramValue;
                            }
                        }
                    @endphp
                    @if(count($params))
                    <div class="paramBlock">
                        <h2>Specifications</h2>
                        <table class="paramTable">
                            @foreach($params as $paramLabel => $paramValue)
                            <tr>
                                <th>{{ $paramLabel }}</th>
                                <td>{!! nl2br(e($paramValue)) !!}</td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                    @endif
                    <div class="atoptitle">
                        <strong>Introduction</strong>
                    </div>
                    <article class="articlePro">{!!$article->processed_content!!}</article>
                    @if(isset($relatedManuals) && $relatedManuals->count())
                    <div class="relatedManuals">
                        <h2>Manuals &amp; Downloads</h2>
                        <ul>
                            @foreach($relatedManuals as $manualItem)
                            <li>
                                <a class="mName" href="{{ $manualItem->arcurl }}">{{ $manualItem->title }}</a>
                                @if(!empty($manualItem->conf_data['arccfg_manual']))
                                <a class="mBtn" href="{{ $manualItem->conf_data['arccfg_manual'] }}" target="_blank" rel="noopener">Download PDF</a>
                                @endif
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    @php
                        $waNumber = $company->whatsapp_number ?? '8618103718582';
                        $waText = rawurlencode('Inquiry Source: ' . url()->current());
                    @endphp
                    <div class="zxLink">
                        <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener">Contact Us</a>
                        <a class="msgLink" href="#inquiry">Get a Quote</a>
                        <p>24/7 Free Hotline {{$company->company_400}}</p>
                    </div>

                    <div class="salesTrust">
                        <span>Factory Direct Price</span>
                        <span>Reply within 12 Hours</span>
                        <span>Worldwide Shipping</span>
                        <span>Technical Support</span>
                    </div>

                    <div class="inquiryBlock" id="inquiry">
                        <h2>Get a Quote</h2>
                        <p class="inquirySub">Tell us your workpiece, material and thickness. Our engineer will reply within 12 hours.</p>
                        @include('Home.Public.inquiry-form', ['inquiryModel' => $article->conf_data['arccfg_xinghao'] ?? '', 'inquiryHideTitle' => true])
                    </div>

                    @if(isset($related) && count($related))
                    <div class="relatedBlock">
                        <h2>Related Models</h2>
                        <div class="relatedList">
                            @foreach ($related as $ritem)
                            <a class="relatedLi" href="{{ $ritem->arcurl }}">
                                <div class="relatedImg"><img src="{{ $ritem->litpic }}" alt="{{ $ritem->title }}"></div>
                                <strong>{{ $ritem->title }}</strong>
                                <em>{{ $ritem->conf_data['arccfg_xinghao'] ?? '' }}</em>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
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

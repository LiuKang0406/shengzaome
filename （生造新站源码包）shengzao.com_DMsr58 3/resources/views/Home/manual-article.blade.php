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

                @php
                    $manualFile = trim((string) ($article->conf_data['arccfg_manual'] ?? ''));
                    if ($manualFile !== '' && !preg_match('#^https?://#i', $manualFile) && strpos($manualFile, '/') !== 0) {
                        $manualFile = '/' . $manualFile;
                    }
                    $waNumber = $company->whatsapp_number ?? '8618103718582';
                    $waText = rawurlencode('Inquiry Source: ' . url()->current());
                @endphp

                <div class="articleArticle manualArticle">
                    <h1>{{$article->title}}</h1>
                    <div class="info">
                        <small>Published: <time datetime="{{$article->created_at->toIso8601String()}}">{{date('Y-m-d',strtotime($article->created_at))}}</time></small>
                        <small class="back" onclick="history.back()">Back</small>
                    </div>

                    @if($manualFile !== '')
                    <div class="manualDownload">
                        <div class="manualType">PDF</div>
                        <div class="manualMeta">
                            <strong>{{ $article->title }}</strong>
                            <small>English edition · Free download · No registration required</small>
                        </div>
                        <a class="manualBtn" href="{{ $manualFile }}" target="_blank" rel="noopener">Download Manual</a>
                    </div>
                    @endif

                    @if(!empty($article->description))
                    <div class="desc">Summary: {{$article->description}}</div>
                    @endif

                    @php
                        $applicableModels = array_values(array_filter(array_map('trim', explode(',', (string) ($article->conf_data['arccfg_models'] ?? '')))));
                    @endphp
                    @if(count($applicableModels))
                    <div class="manualModels">
                        <span>Applicable models:</span>
                        <strong>{{ implode(' · ', $applicableModels) }}</strong>
                    </div>
                    @endif

                    @if(isset($relatedProducts) && $relatedProducts->count())
                    <div class="relatedProducts">
                        <h2>Products covered by this manual</h2>
                        <div class="rpList">
                            @foreach($relatedProducts as $productItem)
                            <a class="rpItem" href="{{ $productItem->arcurl }}">
                                @if(!empty($productItem->litpic))
                                <img src="{{ $productItem->litpic }}" alt="{{ $productItem->title }}">
                                @endif
                                <span>{{ $productItem->title }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <article>{!!$article->processed_content!!}</article>

                    <div class="manualHelp">
                        <strong>Can't find the manual for your model?</strong>
                        <p>Tell us the model number and our engineers will send the correct manual within 12 hours.</p>
                        <div class="manualHelpLinks">
                            <a class="manualWa" href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener">Chat on WhatsApp</a>
                            <a class="manualQuote" href="/message" target="_blank">Get a Quote</a>
                        </div>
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

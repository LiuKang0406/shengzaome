<!DOCTYPE html>
<html lang="{{ $html_lang }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    @php $seo_title=$category->seo_title??($category->type_name??''); $seo_keywords=$category->keywords??''; $seo_description=$category->description??''; $seo_type='website'; @endphp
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
                <div class="page">
                        <h2>{{$category->type_name}}</h2>
                        <div class="pageContent">{!!$category->content!!}</div>
                        @php $inquiryFormClass = 'pageForm'; @endphp
                        @include('Home.Public.inquiry-form')
                </div>
            </div>
        </div>
    </div>
    @include('Home.Public.footerjs')
    @include('Home.Public.footer')
</body>

</html>

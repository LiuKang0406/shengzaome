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
                        @php
                            // page 模板优先读取栏目 content，为空时 fallback 到该栏目下的第一条文章
                            $pageBody = trim((string) ($category->content ?? ''));
                            if ($pageBody === '') {
                                $catId = $category->id ?? $category->cid ?? null;
                                if ($catId) {
                                    $firstArticle = Illuminate\Support\Facades\DB::table('cms_article')
                                        ->where('cid', $catId)
                                        ->where('state', '1')
                                        ->where('is_delete', '1')
                                        ->orderByDesc('id')
                                        ->first(['content']);
                                    if ($firstArticle && !empty($firstArticle->content)) {
                                        $pageBody = (string) $firstArticle->content;
                                    }
                                }
                            }
                        @endphp
                        <div class="pageContent">{!! $pageBody !== '' ? $pageBody : '<p style="text-align:center;color:#999;">(Content not set yet. Please edit this page from the admin panel → 栏目管理.)</p>' !!}</div>
                </div>
            </div>
        </div>
    </div>
    @include('Home.Public.footer')
    @include('Home.Public.footerjs')
</body>

</html>

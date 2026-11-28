<!DOCTYPE html>
<html lang="{{ $html_lang }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    @php
        $seo_title = $category->seo_title ?? ($category->type_name ?? '');
        $seo_keywords = $category->keywords ?? '';
        $seo_description = $category->description ?? '';
        $seo_type = 'website';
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

                <div class="listArtilcle">
                    @foreach ($list as $item)
                    <div class="listArtilcleLi">
                        <a href="{{$item->arcurl}}">
                            <img src="{{$item->litpic}}" alt="{{$item->title}}"  data-src="{{ $item->litpic }}" class="lazy">
                        </a>
                        <dl>
                            <dt><a href="{{$item->arcurl}}">{{$item->title}}</a></dt>
                            <dd>
                                <p class="clamp">{{ $item->description }}</p>
                            </dd>
                            <dd><small>Posted: {{date('m-d',strtotime($item->created_at))}}</small><small>Views: {{$item->click}}</small></dd>
                            <dd>
                                <a href="{{$item->arcurl}}">
                                    <span>View More</span>
                                    <em><img src="/Static/Home/imgs/right.png" alt=""></em>
                                </a>
                            </dd>
                        </dl>
                    </div>
                    @endforeach
                </div>

                @if ($list->hasPages())
                    <div class="fenye">
                        {{ $list->links() }}
                    </div>
                @endif

                <div class="fenyeMob ">
                    @if ($list->onFirstPage())
                        <a href="javascript:void(0);" style="pointer-events: none; cursor: default;">Prev</a>
                    @else
                        <a href="{{ $list->previousPageUrl() }}">Prev</a>
                    @endif

                    <span>{{ $list->currentPage() }} / {{ $list->lastPage() }}</span>

                    @if ($list->hasMorePages())
                        <a href="{{ $list->nextPageUrl() }}">Next</a>
                    @else
                        <a href="javascript:void(0);" style="pointer-events: none; cursor: default;">Next</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @include('Home.Public.footer')
    @include('Home.Public.footerjs')

</body>

</html>

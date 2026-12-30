<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WTGZLG8V"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div class="top">
    <div class="center flex-start">
        <div class="companyName">{{$company->company_name}}</div>
        <p class="flex-end">{{$company->company_other}}</p>
    </div>
</div>
<!-- header -->

<header>
    <div class="center">
        <a href="{{ $base_href ?? '/' }}">
            <img src="/Static/Home/imgs/logo.png" alt="">
        </a>

        <div class="telBox">
            <div class="topTool">
                <a href="tel:{{$company->company_400}}"><span><img src="/Static/Home/imgs/tel.png" alt=""> {{$company->company_400}}</span></a>
                <a href="tel:{{$company->company_tel}}"><span><img src="/Static/Home/imgs/mobile.png" alt=""> {{$company->company_tel}}</span></a>
            </div>
            <div class="bottom">7×24 Hour Free Consultation</div>
        </div>

        <div class="bohao" data-tel="{{$company->company_400}}">
            <img src="/Static/Home/imgs/bohao.png" alt="">
        </div>

    </div>
</header>


<!-- menu -->
<div class="menu">
    <div class="center">
        <div class="link {{ request()->path() === 'index/index' || request()->path() === '' ? ' active' : '' }}">
            <a href="{{ $base_href ?? '/' }}">Home</a>
        </div>
        @foreach ($web_nav as $item)
        <div  class='{{isset($top_category) && $item['id']==$top_category->id?'link active':'link'}}'>
            <a href="{{ $item['controller'] }}" class="{{isset($item['dropdown'])?'right-icon':''}}" >{{$item['type_name']}} </a>
                @if(isset($item['dropdown']))
                <ul>
                    @foreach ($item['dropdown'] as $item2)
                    <li><a href="{{ $item2['controller'] }}">{{$item2['type_name']}}</a></li>
                    @endforeach
                </ul>
                @endif
        </div>
        @endforeach
        @php
            $alibabaUrl = trim((string) ($company->company_taobao ?? ''));
            if ($alibabaUrl === '') {
                $alibabaUrl = 'https://shszjd.m.en.alibaba.com';
            } elseif (!preg_match('#^https?://#i', $alibabaUrl)) {
                $alibabaUrl = 'https://' . $alibabaUrl;
            }
        @endphp
        {{-- Alibaba Store 入口已隐藏 --}}
        {{-- <div class="tao">
            <a href="{{ $alibabaUrl }}" target="_blank">
                <img src="/Static/Home/imgs/alibaba.png" alt=""> Alibaba Store
            </a>
        </div> --}}
    </div>
</div>

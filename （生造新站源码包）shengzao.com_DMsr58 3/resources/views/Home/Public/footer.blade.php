<footer>
    <div class="footerTop">
        <div class="center">
            <div class="tel"><img src="/Static/Home/imgs/tels.png" alt=""> {{ $company->company_400 }}</div>
            <div class="company">{{ $company->company_name }}</div>
            <div class="drop">Friendly Links
                <ul>
                    @foreach ($friendlinks as $item)
                    <li><a href="{{$item->url}}" target="_blank">{{$item->link_name}}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="footerBody">
        <div class="center">
            @foreach ($web_nav as $item)
                <div class='{{ isset($top_category) && $item['id'] == $top_category->id ? 'link' : 'link' }}'>
                    <a href="{{ $item['controller'] }}"
                        class="{{ isset($item['dropdown']) ? 'right-icon' : '' }}">{{ $item['type_name'] }} </a>
                    @if (isset($item['dropdown']))
                        <ul>
                            @foreach ($item['dropdown'] as $item2)
                                <li><a href="{{ $item2['controller'] }}">{{ $item2['type_name'] }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
            <dl>
                <dt><img src="{{ $company->whatsapp_qr_path ?? '/Static/Home/imgs/whatsapp-qr.jpg' }}" alt="WhatsApp QR"></dt>
                <dd><strong>Scan WhatsApp to Contact</strong></dd>
            </dl>
            <dl>
                <dt>Contact Info</dt>
                <dd>Contact: {{ $company->company_contact }}</dd>
                <dd>Mobile: {{ $company->company_tel }}  (WeChat same number)</dd>
                <dd>Toll Free: {{ $company->company_400 }}</dd>
                <dd>Landline: {{ $company->company_landline }}</dd>
                <dd>Email: {{ $company->company_email }}</dd>
                <dd>Address:  {{ $company->company_adderss }}</dd>
            </dl>
        </div>
    </div>
    <div class="footerBottom">
        <div class="center">{{ $company->company_name }}</div>
    </div>
</footer>

<div class="toolfooter">
    <a href="/">
        <dl>
            <dt><img src="/Static/Home/svgs/home.svg" alt=""></dt>
            <dd>Home</dd>
        </dl>
    </a>
    <a href="tel:{{ $company->company_tel }}">
        <dl>
            <dt><img src="/Static/Home/svgs/phonecall.svg" alt=""></dt>
            <dd>Call</dd>
        </dl>
    </a>
    <a href="javascript:void(0);" class="copy-wechat" data-wechat="{{ $company->company_tel }}">
        <dl>
            <dt><img src="/Static/Home/svgs/wechat.svg" alt=""></dt>
            <dd>WeChat</dd>
        </dl>
    </a>
    <a href="/message">
        <dl>
            <dt><img src="/Static/Home/svgs/comment.svg" alt=""></dt>
            <dd>Message</dd>
        </dl>
    </a>
    <a href="https://shszjd.m.en.alibaba.com" target="_blank">
        <dl>
            <dt><img src="/Static/Home/imgs/alibaba.png" alt=""></dt>
            <dd>Alibaba</dd>
        </dl>
    </a>
</div>

@include('WebPlugins.kefu')

{!! $set->baidu_sem ?? '' !!}

<footer>
    <div class="navbox">
        <div class="center">
            <ul class="menu">
                @if(isset($web_nav))
                    <li><a href="/">主页</a></li>
                    @foreach ($web_nav as $item)
                        <li><a href="{{$item['controller']}}/">{{$item['type_name']}}</a></li>
                    @endforeach
                @endif
            </ul>
        </div>
    </div>
    <div class="center main">
        <div class="left">
            <a href="{{$webset->web_url}}" title="{{$webset->web_name}}"><img src="{{$webset->web_logo}}" alt="{{$webset->web_name}}" height="60"></a>
        </div>
        <div class="cent">
            <ul>
                <li>{{$webset->web_copyright}}</li>
                <li>公司：{{$company->company_name}}</li>
                <!--<li>地址：{{$company->company_adderss}}</li>-->
                <li>电话：{{$company->company_tel}}</li>
                <!--<li>邮箱：{{$company->company_email}}</li>-->
                <li>备案：<a href="https://beian.miit.gov.cn/" rel='nofollow' target="_blank">沪ICP备2023016380号-1</a></li>
                <li><a href="{{$webset->web_url}}/sitemap.html" target="_blank">html网站地图</a>&emsp;<a href="{{$webset->web_url}}/sitemap.txt" target="_blank">txt网站地图</a></li>
            </ul>
        </div>
       
    </div>
</footer>

@include('WebPlugins.kefu')


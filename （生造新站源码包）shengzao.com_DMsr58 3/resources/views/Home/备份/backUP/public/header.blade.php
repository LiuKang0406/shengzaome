<div class="topbar">
    <div class="center toptool">
        <strong>欢迎访问{{$company->company_name}}</strong>
        <div class="links" >如果您有业务需求，欢迎来电</div>
    </div>
</div>
<header>
    <div class="center header">
        <h1>
            <a href="{{$webset->web_url}}" title="{{$webset->web_name}}">
                <img src="{{$webset->web_logo}}" alt="{{$webset->web_name}}" height="60">
            </a>
        </h1>
          <dl>
            <dt><strong>免费法律咨询</strong></dt>
            <dd>普法 守法 尊法</dd>
        </dl>
        <div class="tel">
            <div class="box">
                <div class="icon"><span class="iconfont icon-dianhua"></span></div>
                <ul>
                    <li class="li_1">7*24小时全国客服电话</li>
                    <li class="li_2">{{$company->company_tel}}</li>
                </ul>
            </div>
        </div>
    </div>
</header>
<nav class="nav">
    <div class="center">
        <ul class="menu">
                <li class=''><a href="/">主页</a></li>
                @foreach ($web_nav as $item)
                    <li class='{{isset($top_category) && $item['id']==$top_category->id?'active':''}}'><a href="{{$item['controller']}}">{{$item['type_name']}}</a>
                        @if(isset($item['dropdown']))
                            <dl>
                                @foreach ($item['dropdown'] as $item2)
                                    <dd><a href="{{$item2['controller']}}">{{$item2['type_name']}}</a></dd>
                                @endforeach
                            </dl>
                        @endif
                    </li>
                @endforeach
        </ul>
    </div>
</nav>

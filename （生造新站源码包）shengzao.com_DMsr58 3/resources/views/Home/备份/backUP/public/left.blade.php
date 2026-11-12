<div class="left">
    <div class="box">
        {{-- <div class="tbox">
            <h2>快捷导航</h2>
            <ul>
                @foreach ($children_category as $item)
                <li class="{{$item['id']==$category['id']?"active":''}}"><a href="{{$item['controller']}}">{{$item['type_name']}}</a></li>
                @endforeach
            </ul>
        </div> --}}

        <div class="tbox">
            <h3>联系方式</h3>
            <img src="/Static/Home/imgs/kefu.jpg" alt="">
            <ol>
                <li><img src="/Static/Home/imgs/m5.png" alt=""> <em>{{$company->company_name}}</em></li>
                <li><img src="/Static/Home/imgs/m1.png" alt=""> <em>{{$company->company_tel}}</em></li>
                <!--<li><img src="/Static/Home/imgs/m2.png" alt=""> <em>{{$company->company_email}}</em></li>-->
                <!--<li><img src="/Static/Home/imgs/m3.png" alt=""> <em>{{$company->company_landline}}</em></li>-->
                <!--<li><img src="/Static/Home/imgs/m4.png" alt=""> <em>{{$company->company_adderss}}</em></li>-->
            </ol>
        </div>
    </div>
</div>

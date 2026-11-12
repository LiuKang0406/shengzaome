<div class="smbox">
    <div class="title"><strong>推荐资讯</strong></div>
    <ul class="newul">
        @foreach ($arclist::arclist($cid=[1,2],$row=8,$orderBy="id",$sortBy="desc") as $item)
            <li><a href="{{$item->arcurl}}">{{$item->title}}</a> <span>{{date('Y-m-d',strtotime($item->created_at))}}</span></li>
        @endforeach
    </ul>
</div>
<div class="smbox">
    <div class="title"><strong>热门业务</strong></div>
    <ul class="imgul">
        @foreach ($arclist::arclist($cid=[3],$row=4,$orderBy="id",$sortBy="desc") as $item)
             <li><a href="{{$item->arcurl}}"><img src="{{$item->litpic==''?'/Static/Default/default.jpg':$item->litpic}}" alt="{{$item->title}}"> <span>{{$item->title}}</span></a></li>
        @endforeach
    </ul>
</div>


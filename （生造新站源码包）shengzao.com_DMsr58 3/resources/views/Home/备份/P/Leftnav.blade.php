<ul>
    @foreach ($children_category as $item)
    <li class="{{$item['id']==$category['id']?"active":''}}"><a href="{{$item['controller']}}">{{$item['type_name']}}</a></li>
    @endforeach
</ul>

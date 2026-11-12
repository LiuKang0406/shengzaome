@foreach ($videos as $item)
    <div class="videoLi hidden" data-controller="{{ $item->article_column->controller }}">
        <a href="{{ $item->arcurl }}">
            <img src="{{ $item->litpic }}" alt="{{ $item->title }}"  data-src="{{ $item->litpic }}" class="lazy">
            <div class="videoname">{{ $item->title }}</div>
        </a>
    </div>
@endforeach

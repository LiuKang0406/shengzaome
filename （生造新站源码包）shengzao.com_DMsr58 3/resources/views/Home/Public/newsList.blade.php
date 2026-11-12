@foreach ($newsList as $item)
    <div class="newsLi hidden" data-controller="{{ $item->article_column->controller }}">
        <a href="{{ $item->arcurl }}"><img src="{{ $item->litpic }}" alt="{{ $item->title }}"  data-src="{{ $item->litpic }}" class="lazy"></a>
        <dl>
            <dt><a href="{{ $item->arcurl }}">{{ $item->title }}</a></dt>
            <dd>Posted: {{ date('m-d', strtotime($item->created_at)) }}</dd>
            <dd>Views: {{ $item->click }}</dd>
        </dl>
    </div>
@endforeach

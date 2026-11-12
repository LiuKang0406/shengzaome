@foreach ($articles as $item)
    <div class="productsLi hidden" data-controller="{{ $item->article_column->controller }}">
        <a href="{{ $item->arcurl }}">
            <img src="{{ $item->litpic }}" alt="{{ $item->title }}"  data-src="{{ $item->litpic }}" class="lazy">
        </a>
        <dl>
            <dt><a href="{{ $item->arcurl }}">{{ $item->title }}</a></dt>
            <dd>Series: <a href="/{{ $item->article_column->controller }}">{{ $item->article_column->type_name }}</a></dd>
            <dd>Model: {{$item->conf_data['arccfg_xinghao'] ?? '-' }}</dd>
        </dl>
    </div>
@endforeach

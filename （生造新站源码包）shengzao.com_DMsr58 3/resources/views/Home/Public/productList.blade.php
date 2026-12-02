@foreach ($articles as $item)
    <div class="productsLi hidden" data-controller="{{ $item->article_column->controller }}">
        <a href="{{ $item->arcurl }}">
            <img src="{{ $item->litpic }}" alt="{{ $item->title }}"  data-src="{{ $item->litpic }}" class="lazy">
        </a>
        <dl>
            <dt><a href="{{ $item->arcurl }}">{{ $item->title }}</a></dt>
            <dd>Model: {{$item->conf_data['arccfg_xinghao'] ?? '-' }}</dd>
        </dl>
    </div>
@endforeach

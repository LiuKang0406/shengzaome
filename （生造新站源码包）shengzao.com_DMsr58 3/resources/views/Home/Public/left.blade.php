<div class="secondMenu">
    <ul>
        <li><strong>{{ $top_category->type_name }}</strong></li>
        @foreach ($children_category as $item)
            <li class="{{ $item['id'] == $category['id'] ? 'active' : '' }}"><a
                    href="{{ $item['controller'] }}">{{ $item['type_name'] }}</a></li>
        @endforeach
    </ul>

  
    <dl>
        <dt>Contact Info</dt>
        <dd>Contact: {{ $company->company_contact }}</dd>
        <dd>Mobile: {{ $company->company_tel }} (WeChat same number)</dd>
        <dd>Toll Free: {{ $company->company_400 }}</dd>
        <dd>Landline: {{ $company->company_landline }}</dd>
        <dd>Email: {{ $company->company_email }}</dd>
        <dd>Address:  {{ $company->company_adderss }}</dd>
    </dl>
</div>

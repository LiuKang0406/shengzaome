<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li>关键词</li>
            <li class="active">自动内链</li>
        </ol>
        <div class="display-flex mb-10">
            <button class="button-green button-2x" title="新增关键词内链" data-modelstatic="model" data-modelid="11"><i class="fa fa-plus"></i></button>
            <button class="button-red button-2x ml-10 del_all" title="批量删除"><i class="fa fa-trash-o"></i></button>
            <a class="button-gery button-2x ml-10" title="清空缓存（修改后自动清，手动清用于调试）" href="{{ route('keyword_links.flush') }}"><i class="fa fa-refresh"></i></a>

            <form class="display-flex toolbox ml-10" method="get" action="{{ route('keyword_links.index') }}">
                <select class="select-block" style="width: 140px;" name="state">
                    <option value="">全部状态</option>
                    <option value="1" {{ $state === '1' ? 'selected' : '' }}>启用</option>
                    <option value="0" {{ $state === '0' ? 'selected' : '' }}>禁用</option>
                </select>
                <input type="text" class="input input-border-grey ml-10" style="width: 220px;"
                    value="{{ $key }}" name="key" placeholder="搜索关键词">
                <button class="button-green button-2x"><i class="fa fa-search"></i></button>
                <a class="button-gery button-2x ml-10" title="全部" href="{{ route('keyword_links.index') }}"><i class="fa fa-navicon"></i></a>
            </form>
        </div>
        <div class="mb-10">
            <table class="table table-fixed">
                <tr>
                    <th width="40" class="th40px">
                        <label class="input-checkbox-nowords">
                            <input type="checkbox" id="checkall"><em></em>
                        </label>
                    </th>
                    <th width="60">ID</th>
                    <th width="180">关键词</th>
                    <th>目标链接</th>
                    <th width="80">打开方式</th>
                    <th width="70">权重</th>
                    <th width="90">单篇上限</th>
                    <th width="80">状态</th>
                    <th width="180">创建/更新</th>
                    <th width="160">操作</th>
                </tr>
                @if ($list->total() != 0)
                    @foreach ($list as $item)
                        <tr>
                            <td>
                                <label class="input-checkbox-nowords">
                                    <input type="checkbox" name="id" class="area" value="{{ $item->id }}"><em></em>
                                </label>
                            </td>
                            <td>{{ $item->id }}</td>
                            <td><strong>{{ $item->keyword }}</strong></td>
                            <td><a href="{{ $item->url }}" target="_blank" rel="noopener">{{ $item->url }}</a></td>
                            <td>{{ $item->target }}</td>
                            <td>{{ $item->sort }}</td>
                            <td>{{ $item->max_replace == 0 ? '不限' : $item->max_replace }}</td>
                            <td>
                                @if ($item->state)
                                    <span class="color-green">启用</span>
                                @else
                                    <span class="color-gray">禁用</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $item->created_at }}</small><br>
                                <small class="color-gray">{{ $item->updated_at }}</small>
                            </td>
                            <td>
                                <div class="display-flex">
                                    @php
                                        $obj = [
                                            'id'          => $item->id,
                                            'keyword'     => $item->keyword,
                                            'url'         => $item->url,
                                            'target'      => $item->target,
                                            'sort'        => $item->sort,
                                            'max_replace' => $item->max_replace,
                                            'state'       => $item->state,
                                        ];
                                    @endphp
                                    <button class="button-green button editthis" title="编辑"
                                        data-obj='@json($obj)'>
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button class="button-red button del_one ml-10" title="删除" data-id="{{ $item->id }}">
                                        <i class="fa fa-trash-o"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="10">
                            <div class="nodata">暂无数据 — 点左侧绿色按钮新增第一条关键词内链</div>
                        </td>
                    </tr>
                @endif
            </table>
        </div>

        <div class="fenyes">
            {{ $list->appends(['key' => $key, 'state' => $state])->links() }}
            <div class="fy">共<em>{{ $list->lastPage() }}</em>页<em>{{ $list->total() }}</em>条</div>
        </div>
    </div>

    <!-- 新增/编辑弹窗（复用后台自带的 model 组件） -->
    <script>
    (function(){
        const urlCreate = "{{ route('keyword_links.create') }}";
        const urlUpdate = "{{ route('keyword_links.update') }}";
        const urlDel    = "{{ route('keyword_links.delete') }}";
        const urlDelOne = "{{ route('keyword_links.delete_one') }}";

        // 批量删除
        document.querySelector('.del_all')?.addEventListener('click', function(){
            const ids = [...document.querySelectorAll('input.area:checked')].map(i => i.value);
            if (!ids.length) return alert('请先勾选');
            if (!confirm('确认删除选中的 ' + ids.length + ' 条？')) return;
            const fd = new FormData();
            ids.forEach(id => fd.append('id[]', id));
            fetch(urlDel, { method:'POST', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}, body: fd })
                .then(r => r.json()).then(d => { alert(d.info); location.reload(); });
        });

        // 单条删除
        document.querySelectorAll('.del_one').forEach(btn => {
            btn.addEventListener('click', function(){
                const id = this.dataset.id;
                if (!confirm('确认删除 #' + id + ' ?')) return;
                const fd = new FormData();
                fd.append('id', id);
                fetch(urlDelOne, { method:'POST', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}, body: fd })
                    .then(r => r.json()).then(d => { alert(d.info); location.reload(); });
            });
        });

        // 全选
        document.getElementById('checkall')?.addEventListener('change', function(){
            document.querySelectorAll('input.area').forEach(i => i.checked = this.checked);
        });

        // 编辑按钮 — 弹出简单表单
        document.querySelectorAll('.editthis').forEach(btn => {
            btn.addEventListener('click', function(){
                const o = JSON.parse(this.dataset.obj);
                showForm(o);
            });
        });

        // 新增按钮
        document.querySelector('[data-modelid="11"]')?.addEventListener('click', function(){
            showForm({});
        });

        function showForm(data){
            const isEdit = !!data.id;
            const html = `
                <div class="modal-mask" style="position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;display:flex;align-items:center;justify-content:center;">
                    <div style="background:#fff;padding:20px;border-radius:8px;width:480px;max-width:95vw;">
                        <h3 style="margin:0 0 15px;">${isEdit ? '编辑' : '新增'}关键词内链</h3>
                        <div style="margin-bottom:10px;"><label style="width:90px;display:inline-block;">关键词 *</label><input id="f-keyword" class="input" style="width:300px;" value="${data.keyword || ''}" placeholder="如 cold welding machine"></div>
                        <div style="margin-bottom:10px;"><label style="width:90px;display:inline-block;">目标链接 *</label><input id="f-url" class="input" style="width:300px;" value="${data.url || ''}" placeholder="/cold-welding-machine.html 或 https://..."></div>
                        <div style="margin-bottom:10px;"><label style="width:90px;display:inline-block;">打开方式</label>
                            <select id="f-target" class="input" style="width:120px;">
                                <option value="_self"  ${(data.target ?? '_self')==='_self' ?'selected':''}>当前窗口</option>
                                <option value="_blank" ${(data.target ?? '_self')==='_blank'?'selected':''}>新窗口</option>
                            </select>
                        </div>
                        <div style="margin-bottom:10px;"><label style="width:90px;display:inline-block;">权重(降序)</label><input id="f-sort" class="input" style="width:80px;" type="number" value="${data.sort ?? 2}"></div>
                        <div style="margin-bottom:10px;"><label style="width:90px;display:inline-block;">单篇上限</label><input id="f-max" class="input" style="width:80px;" type="number" min="0" value="${data.max_replace ?? 5}"><small class="color-gray"> 0=不限</small></div>
                        <div style="margin-bottom:15px;"><label style="width:90px;display:inline-block;">状态</label>
                            <label><input type="radio" name="f-state" value="1" ${(data.state ?? 1)==1?'checked':''}> 启用</label>
                            <label class="ml-10"><input type="radio" name="f-state" value="0" ${(data.state ?? 1)==0?'checked':''}> 禁用</label>
                        </div>
                        <div style="text-align:right;">
                            <button class="button-gery mr-10" id="f-cancel">取消</button>
                            <button class="button-green" id="f-submit">保存</button>
                        </div>
                    </div>
                </div>`;
            const wrap = document.createElement('div');
            wrap.innerHTML = html;
            document.body.appendChild(wrap);
            wrap.querySelector('#f-cancel').onclick = () => wrap.remove();
            // 点击遮罩不关闭，避免误操作
            wrap.querySelector('.modal-mask').onclick = function (e) {
                if (e.target === this) {
                    // 不做任何事，用户只能通过取消按钮或保存来关闭
                }
            };
            wrap.querySelector('#f-submit').onclick = () => {
                const payload = {
                    keyword: document.getElementById('f-keyword').value.trim(),
                    url:     document.getElementById('f-url').value.trim(),
                    target:  document.getElementById('f-target').value,
                    sort:    document.getElementById('f-sort').value,
                    max_replace: document.getElementById('f-max').value,
                    state:   document.querySelector('input[name="f-state"]:checked').value,
                };
                if (!payload.keyword || !payload.url) return alert('关键词和链接必填');
                if (isEdit) payload.id = data.id;
                const fd = new FormData();
                Object.entries(payload).forEach(([k,v]) => fd.append(k, v));
                const url = isEdit ? urlUpdate : urlCreate;
                fetch(url, { method:'POST', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}, body: fd })
                    .then(r => r.json()).then(d => {
                        alert(d.info);
                        if (d.state !== '0') location.reload();
                    }).catch(err => alert('网络错误'));
            };
        }
    })();
    </script>
</body>

</html>

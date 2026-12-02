<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">修改文档</li>
        </ol>

        <div class="display-flex mb-10">
            <button class="button-white button-2x mr-10" onclick="javascript:history.back(-1);"><i class="fa fa-chevron-left"></i></button>
        </div>

        <form id="getForm">
            <div class="tab-box">
                <div class="tab-header">
                    <span class="active"><i class="fa fa-send-o fa-fw"></i>&nbsp;基本选项</span>
                    <span class=""><i class="fa fa-cog fa-fw"></i>&nbsp;高级设置</span>
                    @if($shtml!='')
                    <span class=""><i class="fa fa-cog fa-fw"></i>&nbsp;{{$moldus->mouldname}}</span>
                    @endif
                    <span class=""><i class="fa fa-file-word-o fa-fw"></i>&nbsp;正文内容</span>
                </div>
                <div class="tab-body">
                    <div class="tab-li active">

                        <input type="hidden" name="id" value="{{ $article->id }}">

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title"><small class="required">*</small>所属栏目</span>
                                <select class="select-block" name="cid">
                                    <option value="">请选择栏目...</option>
                                    @if ($column)
                                        @foreach ($column as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $article->cid ? 'selected' : '' }}>
                                                {{ str_repeat('|—', $item->level) }}{{ $item->type_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title"><small class="required">*</small>文档标题</span>
                                <input type="text" class="input" placeholder="请输入" name="title"
                                    value="{{ $article->title }}" maxlength="120">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">URL Slug</span>
                                <input type="text" class="input" placeholder="如 sz-1800-cold-welding-machine（留空则用 ID 链接）" name="slug"
                                    value="{{ $article->slug ?? '' }}" maxlength="170">
                            </label>
                        </div>


                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">关键词</span>
                                <input type="text" class="input" placeholder="请输入" name="keywords" maxlength="60"
                                    value="{{ $article->keywords }}">
                            </label>
                        </div>
                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">摘要</span>
                                <textarea class="textarea" placeholder="请输入" name="description" maxlength="765">{{ $article->description }}</textarea>
                            </label>
                        </div>


                        {{-- <div class="input-row ">
                        <label>
                            <span class="span-input-title">自定义URL</span>
                            <input type="text" class="input abc" placeholder="请输入" name="urlsuffix" maxlength="100" value="{{$article->urlsuffix}}">
                        </label>
                    </div> --}}

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">简标题</span>
                                <input type="text" class="input" placeholder="请输入" name="shorttitle"
                                    value="{{ $article->shorttitle }}" maxlength="36">
                            </label>
                        </div>


                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">标记</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="flag" value="index"
                                        {{ $article->flag == 'index' ? 'checked' : '' }}><em></em><span>主页</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="flag" value="hot"
                                        {{ $article->flag == 'hot' ? 'checked' : '' }}><em></em><span>热门</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="flag" value="recommend"
                                        {{ $article->flag == 'recommend' ? 'checked' : '' }}><em></em><span>推荐</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="flag" value="top"
                                        {{ $article->flag == 'top' ? 'checked' : '' }}><em></em><span>头条</span></label>
                            </div>
                        </div>

                        <input type="hidden" name="bigpic" data-bigpic="litpic" value="{{ $article->bigpic }}">

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">缩略图</span>
                            <input type="text" class="input" placeholder="请选择图片" name="litpic" readonly
                                data-imgitem="litpic" value="{{ $article->litpic }}">
                            <label>
                                <span class="button-green button-2x"><i class="fa fa-image fa-fw"></i>&nbsp;上传</span>
                                <input type="file" style="display: none;" onchange="uploadImg_Two(event,'litpic')"
                                    accept="image/gif,image/jpeg,image/png">
                            </label>
                            <span class="button-2x button-yellow" data-targest="litpic" data-preview="imagepreview"
                                data-imgsrc="{{ $article->bigpic }}"><i class="fa fa-search"></i></span>
                        </div>

                        @if ($set->article_picturestate == '1')
                            <div class="input-block pd-5-0-5-0">
                                <span class="span-input-title">图集上传</span>
                                <div class="imagebox" id="atlas">
                                    {{-- 循环 --}}
                                    @if ($article->atlas)
                                        @foreach (json_decode($article->atlas) as $iteminner)
                                            <div class="imgli">
                                                <div class="ctbox">
                                                    <img src="{{ $iteminner }}" data-preview="imagepreview"
                                                        data-imgsrc="{{ $iteminner }}">
                                                    <input type="hidden" name="atlas[]"
                                                        value="{{ $iteminner }}">
                                                </div>
                                                <span class="remvoe"><i class="fa fa-times"></i></span>
                                            </div>
                                        @endforeach
                                    @endif
                                    {{-- 循环 --}}
                                </div>
                                <label class="moreimage">
                                    <span class="button-grey button-2x"><i class="fa fa-plus fa-fw"></i></span>
                                    <input type="file" style="display: none;"
                                        onchange="uploadImg_Atlas(event,'#atlas')"
                                        accept="image/gif,image/jpeg,image/png">
                                </label>
                            </div>
                        @endif

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">显示状态</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="state" value="1"
                                        {{ $article->state == '1' ? 'checked' : '' }}><em></em><span>正常</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="state" value="0"
                                        {{ $article->state == '0' ? 'checked' : '' }}><em></em><span>下架</span></label>
                            </div>
                        </div>


                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">打开方式</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="target" value="_self"
                                        {{ $article->target == '_self' ? 'checked' : '' }}><em></em><span>直链</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="target" value="_blank"
                                        {{ $article->target == '_blank' ? 'checked' : '' }}><em></em><span>新建</span></label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">评论状态</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="comment" value="1"
                                        {{ $article->comment == '1' ? 'checked' : '' }}><em></em><span>允许</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="comment" value="0"
                                        {{ $article->comment == '0' ? 'checked' : '' }}><em></em><span>禁止</span></label>
                            </div>
                        </div>

                    </div>
                    <div class="tab-li">
                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">自动内链</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="autolink"
                                        value="0"
                                        {{ $article->autolink == '0' ? 'checked' : '' }}><em></em><span>关闭</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="autolink"
                                        value="1"
                                        {{ $article->autolink == '1' ? 'checked' : '' }}><em></em><span>开启</span></label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">自定义模板状态</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="template_state"
                                        value="0"
                                        {{ $article->template_state == '0' ? 'checked' : '' }}><em></em><span>关闭</span>&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="template_state"
                                        value="1"
                                        {{ $article->template_state == '1' ? 'checked' : '' }}><em></em><span>开启</span></label>
                            </div>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">自定义文档模板</span>
                                <input type="text" class="input" placeholder="请输入" name="template"
                                    maxlength="60" value="{{ $article->template }}">
                            </label>
                        </div>


                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">排序</span>
                                <input type="number" class="input number" placeholder="请输入" name="sort"
                                    value="{{ $article->sort }}">
                            </label>
                        </div>


                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">点击</span>
                                <input type="number" class="input number" placeholder="请输入" name="click"
                                    value="{{ $article->click }}">
                            </label>
                        </div>


                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">赞</span>
                                <input type="number" class="input number" placeholder="请输入" name="fabulous"
                                    value="{{ $article->fabulous }}">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">日期</span>
                                <input type="text" class="input dateico" id="created_at" readonly
                                    placeholder="请输入" name="created_at" value="{{ $article->created_at }}">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">作者</span>
                                <input type="text" class="input " placeholder="请输入" name="writer"
                                    maxlength="20" value="{{ $article->writer }}">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">来源</span>
                                <input type="text" class="input " placeholder="请输入" name="source"
                                    maxlength="20" value="{{ $article->source }}">
                            </label>
                        </div>

                    </div>

                    @if($shtml!='')
                    <div class="tab-li">
                        {!!$shtml!!}
                    </div>
                    @endif

                    <div class="tab-li tab-style">
                        <textarea id="content" name="content">{{ $article->content }}</textarea>
                    </div>
                </div>
                <div class="tab-footer">
                    <button class="button-green button-2x" id="save"><i
                            class="fa fa-save fa-fw"></i>&nbsp;保存</button>
                </div>
            </div>
        </form>

    </div>
    <script>
        // 2、创建日期
        laydate.render({
            elem: '#created_at',
            theme: "#0ba360",
            showBottom: false,
            format: 'yyyy-MM-dd', //指定时间格式
            value: new Date(), // 创建日期默认为当天
        });

        // 2、图片上传：含缩略图
        var imgupload_obj_hasthumb = {
            url: "{{ route('uploadimg.uploadimg_hasthumb') }}",
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            }
        };
    </script>

    {{-- @if ($set->article_picturestate == '1')
        <script>
            // 3、图片手动排序
            Sortable.create(document.getElementById("atlas"));
            // 多图上传图集类型
            function uploadImg_Atlas(event, el) {
                var atlasObj = {
                    url: "{{ route('uploadimg.index') }}",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    }
                };
                var formData = new FormData(); // 创建form对象
                var file = event.target.files[0];
                var el = $(el);
                var imglilength = el.find('.imgli').length;
                if (imglilength >= 5) {
                    $.fn.alertshoweasy({
                        title: '上传图集最多5张',
                        icon: "fa fa-warning"
                    });
                    return false;
                }
                formData.append("file", file); // 通过append向form对象添加数据
                formData.append("item", 'uploadimglist'); // 通过append向form对象添加数据
                $.fn.lodingtip(true);
                $.ajax({
                    type: "POST",
                    url: atlasObj.url,
                    headers: atlasObj.headers,
                    processData: false,
                    contentType: false,
                    data: formData,
                    success: function(msg) {
                        $.fn.lodingtip(false);
                        var html = `
                            <div class="imgli">
                                <div class="ctbox">
                                    <img src="${msg.imgUrl}" data-preview="imagepreview" data-imgsrc="${msg.imgUrl}">
                                    <input type="hidden" name="atlas[]" value="${msg.imgUrl}">
                                </div>
                                <span class="remvoe"><i class="fa fa-times"></i></span>
                            </div>
                        `;
                        el.append(html);
                    }
                });
            }
        </script>
    @endif --}}

    <script>
        var uploadImagesUrl="{{ route('uploadimg.index') }}";
        var _token="{{ csrf_token() }}";
        var richContent="{{ route('uploadimg.uploadimg_richtext') }}";

        $('body').on('click', '.remvoe', function() {
            var that = $(this);
            that.parent('.imgli').remove();
        })

        // 富文本编辑器
        var content_obj = {
            url: "{{ route('uploadimg.uploadimg_richtext') }}",
            el: "#content",
            item: 'article',
            token: $('meta[name="csrf-token"]').attr('content')
        };
        content_text(content_obj);

        // 保存数据

        var imgupload_obj = {
            url: "{{ route('uploadimg.index') }}",
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            }
        };

    
        // 3、保存
        var save = $('#save');
        save.click(function(event) {
            event.preventDefault();
            var obj = {};
            obj.url = "{{ route('article.article_update') }}";
            obj.param = $('#getForm').serializeObject();

            if (obj.param.title == '') {
                $.fn.alertshoweasy({
                    title: '文档标题必须填写',
                    icon: "fa fa-warning"
                });
                return false;
            }

            if (obj.param.cid == '') {
                $.fn.alertshoweasy({
                    title: '所属栏目必须选择',
                    icon: "fa fa-warning"
                });
                return false;
            }

            obj.headers = {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            };
            ajaxPostSuccessReload(obj);
        })
    </script>
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">图片库</li>
        </ol>

        <div class="lrbox">
            {{-- <div class="fileImages">
                <dl>
                    <dt class="active"><img src="/Static/Admin/imgs/fimgs.png" alt=""> 全部图片</dt>
                    @foreach ($resultFiles as $key => $item)
                        <dd><img src="/Static/Admin/imgs/fimgs.png" alt="">{{ $key }} <span
                                class="ftc-green">({{ $item }})</span></dd>
                    @endforeach
                </dl>
            </div> --}}

            <div class="fileImagesList">
                <table class="table table-fixed mb-10">
                    <tbody>
                        <tr>
                            <th width="55" class="th40px">图片</th>
                            <th width="455">图片名称</th>
                            <th width="155">所属文件夹</th>
                            <th width="155">图片容量</th>
                            <th width="155">图片宽度</th>
                            <th width="155">图片高度</th>
                            <th width="155">图片格式</th>
                            <th width="255">创建日期</th>
                            <th>操作</th>
                        </tr>
                        @foreach ($currentPageFiles as $item)
                            <tr>
                                <td data-preview="imagepreview" data-imgsrc="{{ asset($item['imgUrl']) }}"><img
                                        src="{{ asset($item['imgUrl']) }}" class="thimgs"></td>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['folder'] }}</td>
                                <td>{{ $item['size'] }}KB</td>
                                <td>{{ $item['width'] }}px</td>
                                <td>{{ $item['height'] }}px</td>
                                <td>{{ $item['format'] }}</td>
                                <td>{{ $item['fileCreationTime'] }}</td>
                                <td>
                                    <div class="display-flex">
                                        <a href="javascript:;" class="button-blue button" data-preview="imagepreview"
                                            data-imgsrc="{{ asset($item['imgUrl']) }}"><i class="fa fa-eye"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination">
                    @if ($currentPage > 1)
                        <a href="{{ url('/system/images?page=' . ($currentPage - 1)) }}"
                            class="button-white button button-2x">上一页</a>
                    @endif

                    @for ($i = 1; $i <= count($files); $i++)
                        <a href="{{ url('/system/images?page=' . $i) }}"
                            class="{{ $currentPage == $i ? 'active button-white button button-2x' : 'button-white button button-2x' }}">{{ $i }}</a>
                    @endfor

                    @if ($currentPage < count($files))
                        <a href="{{ url('/system/images?page=' . ($currentPage + 1)) }}"
                            class="button-white button button-2x">下一页</a>
                    @endif


                </div>
            </div>
        </div>

    </div>
</body>

</html>

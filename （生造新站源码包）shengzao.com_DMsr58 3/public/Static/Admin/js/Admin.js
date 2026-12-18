// postajax提交数据 返回成功状态刷新当前页面
var ajaxPostSuccessReload = function (obj) {
    $.fn.lodingtip(true);
    $.ajax({
        type: "POST",
        url: obj.url,
        headers: obj.headers,
        data: obj.param,
        dataType: 'json',
        success: function (msg) {
            $.fn.lodingtip(false);
            // 成功状态刷新当前页面
            if (msg.state == '1') {
                $.fn.alertshoweasy({
                    title: msg.info,
                    icon: "fa fa-smile-o"
                });
                setTimeout(function () {
                    window.location.reload();
                }, 1500)
            }
            // 失败状态
            if (msg.state == '0') {
                $.fn.alertshoweasy({
                    title: msg.info || '保存失败',
                    icon: "fa fa-meh-o"
                });
                return false;
            }
            // 跳转到指定URL
            if (msg.state == '2') {
                $.fn.alertshoweasy({
                    title: msg.info,
                    icon: "fa fa-smile-o"
                });
                setTimeout(function () {
                    window.location = msg.url;
                }, 1500)
            }
        },
        error: function (xhr, textStatus, errorThrown) {
            $.fn.lodingtip(false);
            var info = '请求失败';
            try {
                var r = xhr.responseJSON || {};
                if (r.info) info = r.info;
                else if (xhr.responseText && xhr.responseText.indexOf('SQLSTATE') > -1) {
                    var m = xhr.responseText.match(/SQLSTATE\[[^\]]+\]:\s*(.*)/);
                    if (m) info = '数据库错误: ' + m[1];
                } else if (xhr.responseText && xhr.responseText.indexOf('TokenMismatch') > -1) {
                    info = 'CSRF 令牌已过期，请刷新页面后重试';
                }
            } catch (e) {}
            $.fn.alertshoweasy({
                title: info,
                icon: "fa fa-meh-o"
            });
            console.error('ajaxPostSuccessReload error:', textStatus, errorThrown, xhr.responseText);
        }
    });
}

// postajax提交数据 返回成功状态无刷新
var ajaxPostSuccessNoReload = function (obj) {
    $.fn.lodingtip(true);
    $.ajax({
        type: "POST",
        url: obj.url,
        headers: obj.headers,
        data: obj.param,
        dataType: 'json',
        success: function (msg) {
            $.fn.lodingtip(false);
            if (msg.state == '1') {
                $.fn.alertshoweasy({
                    title: msg.info,
                    icon: "fa fa-smile-o"
                });
                return false;
            }
            if (msg.state == '0') {
                $.fn.alertshoweasy({
                    title: msg.info || '保存失败',
                    icon: "fa fa-meh-o"
                });
                return false;
            }
        },
        error: function (xhr, textStatus, errorThrown) {
            $.fn.lodingtip(false);
            var info = '请求失败';
            try {
                if (xhr.responseJSON && xhr.responseJSON.info) info = xhr.responseJSON.info;
                else if (xhr.responseText && xhr.responseText.indexOf('TokenMismatch') > -1) info = 'CSRF 令牌已过期，请刷新页面后重试';
            } catch (e) {}
            $.fn.alertshoweasy({
                title: info,
                icon: "fa fa-meh-o"
            });
        }
    });
}



// 获取序号-全局
var addsort = function (id, sort) {
    var option = { id: id, sort: sort };
    arr.forEach(item => {
        if (item.id == id) {
            if (item.sort != sort) {
                item.sort = sort;
            }
        }
    })
    if (JSON.stringify(arr).indexOf(JSON.stringify(option)) == -1) {
        arr.push(option);
    }
}

// ajax图片上传-单图,无刷新
var uploadImg = function (event, el) {
    var formData = new FormData();      // 创建form对象
    var file = event.target.files[0];
    formData.append("item", el);
    formData.append("file", file);      // 通过append向form对象添加数据
    $.fn.lodingtip(true);
    $.ajax({
        type: "POST",
        url: imgupload_obj.url,
        headers: imgupload_obj.headers,
        processData: false,
        contentType: false,
        data: formData,
        success: function (msg) {
            $.fn.lodingtip(false);
            if (msg.state == '1') {
                $("[data-imgitem='" + el + "']").val('').val(msg.imgUrl);
                $("[data-targest='" + el + "']").attr("data-imgsrc", msg.imgUrl);
                $.fn.alertshoweasy({
                    title: msg.info,
                    icon: "fa fa-meh-o"
                });
                return false;
            }
            if (msg.state == '0') {
                $.fn.alertshoweasy({
                    title: msg.info,
                    icon: "fa fa-meh-o"
                });
                return false;
            }
        }
    });
}


// 动态AJAX无刷新上传 模型专用
var AjaxUploadImg = function (e) {
    var el = e.currentTarget.id;

    var file = e.target.files[0];
    var imageType = /image.*/;

    if (!file.type.match(imageType)) {
        $.fn.alertshoweasy({
            title: "只能上传图片文件!",
            icon: "fa fa-meh-o"
        });
        return;
    }

    if (file.size > 1 * 1024 * 1024) {
        $.fn.alertshoweasy({
            title: "图片大小不能超过1MB!",
            icon: "fa fa-meh-o"
        });
        return;
    }

    var formData = new FormData();      // 创建form对象
    formData.append("file", file);      // 通过append向form对象添加数据
    $.fn.lodingtip(true);
    $.ajax({
        type: "POST",
        url: uploadImagesUrl,
        headers: {
            'X-CSRF-Token': _token
        },
        processData: false,
        contentType: false,
        data: formData,
        success: function (msg) {
            $.fn.lodingtip(false);
            if (msg.state == '1') {
                $(`._${el}`).val(msg.imgUrl);
                $(`.${el}`).text(msg.imgUrl);
                $(`._${el}`).attr("data-imgsrc", msg.imgUrl);
                $.fn.alertshoweasy({
                    title: msg.info,
                    icon: "fa fa-meh-o"
                });
                return false;
            }
            if (msg.state == '0') {
                $.fn.alertshoweasy({
                    title: msg.info,
                    icon: "fa fa-meh-o"
                });
                return false;
            }
        }
    });

}

// 多图上传
var AjaxUploadImgs = function (event, el, key) {
    var atlasObj = {
        url: uploadImagesUrl,
        headers: {
            'X-CSRF-Token': _token
        }
    };
    var formData = new FormData(); // 创建form对象
    var file = event.target.files[0];

    var imageType = /image.*/;

    if (!file.type.match(imageType)) {
        $.fn.alertshoweasy({
            title: "只能上传图片文件!",
            icon: "fa fa-meh-o"
        });
        return;
    }

    if (file.size > 1 * 1024 * 1024) {
        $.fn.alertshoweasy({
            title: "图片大小不能超过1MB!",
            icon: "fa fa-meh-o"
        });
        return;
    }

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
        success: function (msg) {
            var imgurl = msg.imgUrl;
            $.fn.lodingtip(false);
            var html = `
                <div class="imgli">
                    <div class="ctbox">
                        <img src="${msg.imgUrl}" data-preview="imagepreview" data-imgsrc="${msg.imgUrl}">
                        <input type="hidden" name="custom[${key}][conf_value][]" value="${imgurl}">
                    </div>
                    <span class="remvoe"><i class="fa fa-times"></i></span>
                </div>
            `;
            el.append(html);
        }
    });
}

// ajax图片上传-单图带缩略图,无刷新
var uploadImg_Two = function (event, el) {
    var formData = new FormData();      // 创建form对象
    var file = event.target.files[0];
    formData.append("file", file);      // 通过append向form对象添加数据
    $.fn.lodingtip(true);
    $.ajax({
        type: "POST",
        url: imgupload_obj_hasthumb.url,
        headers: imgupload_obj_hasthumb.headers,
        processData: false,
        contentType: false,
        data: formData,
        success: function (msg) {
            $.fn.lodingtip(false);
            if (msg.state == '1') {
                $("[data-imgitem='" + el + "']").val('').val(msg.imgUrl.litpic);
                $("[data-bigpic='" + el + "']").val('').val(msg.imgUrl.bigpic);
                $("[data-targest='" + el + "']").attr("data-imgsrc", msg.imgUrl.bigpic);
                $.fn.alertshoweasy({
                    title: msg.info,
                    icon: "fa fa-meh-o"
                });
                return false;
            }
            if (msg.state == '0') {
                $.fn.alertshoweasy({
                    title: msg.info,
                    icon: "fa fa-meh-o"
                });
                return false;
            }
        }
    });
}

// ajax富文本编辑器图片上传
var content_text = function (content_obj) {
    tinymce.init({
        selector: content_obj.el,
        language: 'zh_CN',
        menubar: false, //隐藏上面的一个工具栏标题栏
        branding: false,
        plugins: 'image code batchUploadImage imagetools link hr table media preview ',
        toolbar: " removeformat  lineheight  | alignleft  aligncenter alignright alignjustify |  fontselect fontsizeselect | table  media  forecolor backcolor bold italic underline  strikethrough formats | bullist  numlist outdent  indent blockquote | image batchUploadImage imagetools | code link hr | preview | undo  redo ",
        height: 550,
        file_picker_types:'media',
        images_reuse_filename: true,
        fontsize_formats: '12px 13px 14px 15px 16px 17px 18px 19px 20px 21px 22px 23px 24px 36px 48px',
        content_style: "img {max-width:100%;}",
        content_css: 'default,/Static/Home/style/article-content.css?v=20261204a',
        convert_urls: false,
        file_picker_callback:function (callback, value, meta) {
            if (meta.filetype == 'media'){
                var formData = new FormData();
                var input = document.createElement("input");
                input.setAttribute("type", "file");
                input.setAttribute("accept", "video/mp4,video/webm,video/quicktime,video/mp4v,video/ogg,video/*");
                input.onchange = function(e) {
                    let file = this.files[0];
                    $.fn.lodingtip(true);
                    formData.set('file',file);
                    $.ajax({
                        url: videourl,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response){
                            $.fn.alertshoweasy({
                                title: '文件上传成功！',
                                icon: "fa fa-meh-o"
                            });
                            var video_path=response.video_path;
                            callback(video_path, { text: '视频' });
                        },
                        error: function(xhr, status, error){
                            $.fn.alertshoweasy({
                                title: '上传失败，请联系管理员',
                                icon: "fa fa-meh-o"
                            });
                            console.error(xhr, status, error);
                        },
                        complete: function() {
                            $.fn.lodingtip(false);
                        }
                    });
                };
                input.click();
            }
        },
        setup: function (editor) {
            editor.on('blur', function () {
                $(content_obj.el).val(tinymce.activeEditor.getContent())
            });
        },
        images_upload_handler: function (blobInfo, succFun, failFun) {
            var xhr, formData;
            var config = {
                headers: { "Content-Type": "multipart/form-data" }
            };
            var file = blobInfo.blob();
            xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            xhr.open('POST', content_obj.url);
            xhr.setRequestHeader("X-CSRF-Token", content_obj.token);
            xhr.onload = function () {
                var json;
                if (xhr.status != 200) {
                    failFun('HTTP Error: ' + xhr.status);
                    return;
                }
                json = JSON.parse(xhr.responseText);

                if (json.state == 0) {
                    failFun('提示:' + json.info);
                }
                if (!json || typeof json.location != 'string') {
                    failFun('Invalid JSON: ' + xhr.responseText);
                    return;
                }
                succFun(json.location);
            };
            formData = new FormData();
            formData.append('file', file);
            formData.append('item', content_obj.item == null ? "" : content_obj.item);
            xhr.send(formData, config);
        }
    });
}


var isUrl = function (str) {
    var v = new RegExp('^(?!mailto:)(?:(?:http|https|ftp)://|//)(?:\\S+(?::\\S*)?@)?(?:(?:(?:[1-9]\\d?|1\\d\\d|2[01]\\d|22[0-3])(?:\\.(?:1?\\d{1,2}|2[0-4]\\d|25[0-5])){2}(?:\\.(?:[0-9]\\d?|1\\d\\d|2[0-4]\\d|25[0-4]))|(?:(?:[a-z\\u00a1-\\uffff0-9]+-?)*[a-z\\u00a1-\\uffff0-9]+)(?:\\.(?:[a-z\\u00a1-\\uffff0-9]+-?)*[a-z\\u00a1-\\uffff0-9]+)*(?:\\.(?:[a-z\\u00a1-\\uffff]{2,})))|localhost)(?::\\d{2,5})?(?:(/|\\?|#)[^\\s]*)?$', 'i');
    return v.test(str);
}

// Manual PDF 字段：点击按钮选择 PDF，上传成功后自动回填链接
$(document).on('click', '.btnPdfUpload', function () {
    var inputId = $(this).data('input');
    var $tip = $(this).next('.pdfUploadTip');
    var input = document.createElement('input');
    input.setAttribute('type', 'file');
    input.setAttribute('accept', 'application/pdf');
    input.onchange = function () {
        var file = this.files[0];
        if (!file) {
            return;
        }
        if ((file.name.split('.').pop() || '').toLowerCase() !== 'pdf') {
            $tip.text('只支持 PDF 文件').css('color', '#D9001B');
            return;
        }
        var formData = new FormData();
        formData.set('file', file);
        $tip.text('上传中...').css('color', '#666');
        $.fn.lodingtip(true);
        $.ajax({
            url: pdfurl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                $.fn.lodingtip(false);
                $('#' + inputId).val(response.url);
                $tip.text('已上传：' + response.url).css('color', '#2e7d32');
            },
            error: function (xhr) {
                $.fn.lodingtip(false);
                var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : '上传失败，请重试';
                $tip.text(msg).css('color', '#D9001B');
            }
        });
    };
    input.click();
});



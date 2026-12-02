<!DOCTYPE html>
<html lang="en">

<head>
    <?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <link rel="stylesheet" href="/Static/Admin/css/ai.css?id=1333">
    <script src="/Static/Admin/plugins/layer/layer.js"></script>
</head>

<body>
    <div class="aimain">
        <div class="aibody">
            <div class="scrollbox"></div>
        </div>
        <div class="aifooter">
            <div class="footercenter">
                <textarea class="textarea" name="content" placeholder="请输入内容" required></textarea>
                <select class="selecter" name="lang">
                    <option value="中文" selected>中文</option>
                    <option value="英语">英语</option>
                    <option value="德语">德语</option>
                    <option value="日语">日语</option>
                    <option value="韩语">韩语</option>
                    <option value="法语">法语</option>
                    <option value="俄语">俄语</option>
                    <option value="阿拉伯语">阿拉伯语</option>
                    <option value="西班牙语">西班牙语</option>
                </select>
                <button type="submit" id="getGpt">确定</button>
                <span class="clear">清屏</span>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {

            // 获取记录
            var allMessages = getMessages();
            if (allMessages.length > 0) {
                var scrollbox = $('.scrollbox');
                allMessages.forEach(element => {
                    if (element.type == 'user') {
                        var text = `
                            <div class="user">
                               <div class="center">
                                    <div class="info">${element.info}</div>
                                </div>
                            </div>
                        `;
                    }
                    if (element.type == 'ai') {
                        var text = `
                                <div class="ai" id="${element.id}">
                                    <div class="center">
                                        <div class="thumb">
                                            <img src="/Static/Admin/imgs/robots.png" alt="">
                                        </div>
                                        <div class="info">
                                            <div class="infoinner">
                                                ${element.info}
                                            </div>
                                            <div class="tools">
                                                <i class="copyThis" data-id="${element.id}" data-content="${element.info}"><img src="/Static/Admin/imgs/copy.png" alt="">复制</i>
                                                <i data-id="${element.id}" class="removeThis"><img src="/Static/Admin/imgs/delete.png" alt="">删除</i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                    }
                    scrollbox.append(text);
                });
                $('html, body').scrollTop($(document).height());
            }

            // 获取select元素和checkbox元素
            var selectElement = $('.selecter');
            // var checkboxElement = $('[name="textlong"]');
            // // 监听checkbox的change事件
            // checkboxElement.on('change', function() {
            //                 // 将选中状态存储在本地存储中
            //                 localStorage.setItem('isTextLong', checkboxElement.prop('checked'));
            // });
            // 监听select的change事件
            selectElement.on('change', function() {
                // 将选中的值存储在本地存储中
                localStorage.setItem('selectedLang', selectElement.val());
            });

            // 页面加载时检查本地存储中的值并设置选中状态
            $(window).on('load', function() {
                // 检查本地存储中是否有选中的语言值
                var selectedLang = localStorage.getItem('selectedLang');
                if (selectedLang) {
                    selectElement.val(selectedLang);
                }

                // 检查本地存储中是否有选中的checkbox值
                // var isTextLong = localStorage.getItem('isTextLong');
                // if (isTextLong === 'true') {
                //     checkboxElement.prop('checked', true);
                // }
            });

            // 清除本地存储并刷新页面
            $('.clear').on('click', function() {
                location.reload();
                localStorage.removeItem('messages');
            });

            $('#getGpt').on('click', function(event) {
                event.preventDefault();
                var formdata = $('#formdata').serialize();
                if ($('.textarea').val() == '') {
                    $.fn.alertshoweasy({
                        title: '请填写生成的内容大纲',
                        icon: "fa fa-warning"
                    });
                    return;
                }
                var scrollbox = $('.scrollbox');
                var data = {
                    content: $('.textarea').val(),
                    lang: $('.selecter').val(),
                    _token: "<?php echo e(csrf_token()); ?>"
                };

                $.ajax({
                    method: 'POST',
                    url: "<?php echo e(route('ai.askailist')); ?>",
                    data: data,
                    beforeSend() {
                        $.fn.lodingtip(true);
                        var text = `
                            <div class="user">
                                <div class="center">
                                    <div class="info">${$('.textarea').val()}</div>
                                </div>
                            </div>
                        `;
                        var id = 'id' + Date.now() + Math.random().toString(36).substring(2);
                        var loading = `
                            <div class="ai loading">
                                <div class="center">
                                    <div class="thumb">
                                        <img src="/Static/Admin/imgs/robots.png" alt="">
                                    </div>
                                    <div class="info">
                                        <div class="infoinner">
                                            AI正在思考中，请耐心等待...
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        var obj = {
                            id: id,
                            type: 'user',
                            info: $('.textarea').val()
                        };
                        saveMessage(obj);
                        $('.textarea').val('');
                        scrollbox.append(text);
                        scrollbox.append(loading);
                        $('html, body').scrollTop($(document).height());
                    },
                    success: function(response) {
                        var id = 'id' + Date.now() + Math.random().toString(36).substring(2);
                        // 请求成功后的处理逻辑
                        var text = `
                            <div class="ai" id="${id}">
                                <div class="center">
                                <div class="thumb">
                                    <img src="/Static/Admin/imgs/robots.png" alt="">
                                </div>
                                <div class="info">
                                    <div class="infoinner">
                                        ${response.info}
                                    </div>
                                    <div class="tools">
                                        <i class="copyThis" data-id="${id}" data-content="${response.info}"><img src="/Static/Admin/imgs/copy.png" alt="">复制</i>
                                        <i data-id="${id}" class="removeThis"><img src="/Static/Admin/imgs/delete.png" alt="">删除</i>
                                    </div>
                                </div>
                                </div>
                            </div>
                        `;
                        scrollbox.append(text);
                        var obj = {
                            id: id,
                            type: 'ai',
                            info: response.info
                        };
                        saveMessage(obj);
                        $('html, body').scrollTop($(document).height());
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status == 500) {
                            $.fn.alertshoweasy({
                                title: xhr.responseJSON.info,
                                icon: "fa fa-warning"
                            });
                        }
                    },
                    complete() {
                        $.fn.lodingtip(false);
                        $('.scrollbox').find('.loading').remove();
                    }
                });
            })

            function saveMessage(message) {
                // 先从localStorage中获取已有的对话记录
                const existingMessages = JSON.parse(localStorage.getItem('messages')) || [];

                // 将新的对话记录添加到数组中
                existingMessages.push(message);

                // 将更新后的对话记录重新保存到localStorage中
                localStorage.setItem('messages', JSON.stringify(existingMessages));
            }

            // 获取对话记录
            function getMessages() {
                return JSON.parse(localStorage.getItem('messages')) || [];
            }

            $('body').on('click', '.removeThis', function() {
                var id = $(this).attr('data-id');
                $.fn.inquire({
                    theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                    title: "操作提示",
                    icon: "fa fa-warning",
                    info: '确定要删除当前这个内容吗',
                    btninfo: ['确定', '取消']
                }, function() {
                    // 从localStorage中获取存储的数组数据
                    const storedData = JSON.parse(localStorage.getItem('messages'));
                    // 要删除的对象的ID
                    const idToDelete = id;
                    // 使用filter方法筛选出除了要删除的对象之外的其他对象
                    const updatedData = storedData.filter(obj => obj.id !== idToDelete);
                    // 将更新后的数组重新存储到localStorage中
                    localStorage.setItem('messages', JSON.stringify(updatedData));
                    $("#" + id).remove();
                }, function() {})
            })

            $(document).on('click', '.copyThis', function() {
                var content = $(this).attr('data-content');
                content = content.replace(/\<br\>/g, '\r'); // 将 <br> 转换为换行符
                if (navigator.clipboard && navigator.clipboard.write) {
                    // 如果浏览器支持 Clipboard.write() 方法
                    navigator.clipboard.write([
                        new ClipboardItem({
                            'text/html': new Blob([content], {
                                type: 'text/html'
                            }),
                            'text/plain': new Blob([content], {
                                type: 'text/plain'
                            })
                        })
                    ]).then(function() {
                        layer.msg("复制成功");
                    }, function() {
                        layer.msg("复制失败");
                    });
                } else {
                    // 如果浏览器不支持 Clipboard.write() 方法
                    var input = document.createElement('textarea');
                    input.value = content;
                    document.body.appendChild(input);
                    input.select();
                    document.execCommand('copy');
                    input.remove();
                    layer.msg("复制成功");
                }
            });

        });
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Ai/ai.blade.php ENDPATH**/ ?>
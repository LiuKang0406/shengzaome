; (function ($) {
    // 隐藏背景色块-提示
    $.fn.hidtip = function () {
        $("span[data-hide='show']").each(function () {
            $(this).click(function () {
                $(this).parent('div').addClass('hidtip');
                var that = $(this);
                setTimeout(function () {
                    $('.hidtip').remove();
                }, 1000)
            })
        })
    }
    // 静态模态框
    $.fn.modelstatic = function () {
        $("[data-modelstatic='model']").each(function () {
            $(this).click(function () {
                var attrid = $(this).attr('data-modelid');
                $("[data-modelbox=" + attrid + "]").attr('data-model', 'show');
            })
        })
    }
    // 静态模态框
    $.fn.modelstaticclose = function (id) {
        $("[data-modelbox='" + id + "']").attr('data-model', 'hide');
    }

    // 静态模态框关闭取消按钮执行
    $.fn.modelcancel = function () {
        $("[data-cancel='btn']").each(function () {
            var that = $(this);
            that.click(function () {
                that.parents(".win-background").attr('data-model', 'hide');
            })
        })
    }

    // tip提示框简单版本
    $.fn.alertshoweasy = function (data) {
        var id = Date.parse(new Date());
        var html = `
            <div class="win-background" data-id="${id}">
                <div class="innerbox">
                    <div class="small-tip-black" style="font-size:14px"><i class="${data.icon}"></i> <span>${data.title}</span></div>
                </div>
            </div>
        `;
        $('body').append(html);
        setTimeout(function () {
            $('body').find(".win-background[data-id=" + id + "]").remove();
        }, 1200)
    }

    // tip提示框
    $.fn.alertshow = function (data) {
        var id = Date.parse(new Date());
        var html = `
            <div class="win-background" data-id="${id}">
                <div class="innerbox">
                    <div class="small-tip-${data.theme}" style="font-size:${data.ftc}"><i class="${data.icon}"></i> <span>${data.title}</span></div>
                </div>
            </div>
        `;
        $('body').append(html);
        if (data.autoclose == false) { //不会自动关闭 需要点击关闭
            $('body').on('click', ".win-background[data-id=" + id + "]", function () {
                $(this).remove();
            })
        } else {
            setTimeout(function () {
                $('body').find(".win-background[data-id=" + id + "]").remove();
            }, data.time)
        }
    }
    // 询问弹窗
    $.fn.inquire = function (data, funa, funb) {
        var id = Date.parse(new Date());
        var html = `
            <div class="win-background" data-id="${id}">
                <div class="innerbox">
                        <div class="inquirebox">
                            <div class="header">
                                <div class="titlebox">
                                    <i class="${data.icon}"></i><em>${data.title}</em>
                                </div>
                                <span data-close="${id}"><i class="fa fa-times"></i></span>
                            </div>
                            <div class="body">${data.info}</div>
                            <div class="footer">
                                <span class="button-2x button-${data.theme[0]}" data-sure="${id}">${data.btninfo[0]}</span>
                                <span class="button-2x button-${data.theme[1]}" data-close="${id}">${data.btninfo[1]}</span>
                            </div>
                        </div>
                </div>
            </div>
        `;
        $('body').append(html);
        $('body').on('click', "span[data-sure=" + id + "]", function () {
            $('body').find(".win-background[data-id=" + id + "]").remove();
            setTimeout(function () {
                funa();
            }, 200)
        })
        $('body').on('click', "span[data-close=" + id + "]", function () {
            $('body').find(".win-background[data-id=" + id + "]").remove();
            setTimeout(function () {
                funb();
            }, 200)
        })
    }
    // loding
    $.fn.lodingtip = function (state) {
        var loding = `
        <div class="win-background" id="loadingtip">
                <div class="innerbox">
                    <div class="loading"></div>
                </div>
        </div>
        `;
        if (state == true) {
            $('body').append(loding);
        } else {
            $('body').find('#loadingtip').remove();
        }

    }
    // prompt
    $.fn.promptshow = function (data, funa, funb) {
        var id = Date.parse(new Date());
        if (data.type == 1) {
            var html = `
            <div class="win-background" data-id="${id}">
                <div class="innerbox">
                        <div class="promptbox" style="width:${data.width}">
                            <div class="header">
                                <div class="titlebox">
                                    <i class="${data.icon}"></i><em>${data.title}</em>
                                </div>
                                <span data-close="${id}"><i class="fa fa-times"></i></span>
                            </div>
                            <div class="body">
                                <input type="${data.type}" data-inpval="${id}" class="input-2x input-border-grey" value="${data.value}" placeholder="请输入">
                            </div>
                            <div class="footer">
                                <span class="button-2x button-${data.theme[0]}" data-sure="${id}">${data.btninfo[0]}</span>
                                <span class="button-2x button-${data.theme[1]}" data-close="${id}">${data.btninfo[1]}</span>
                            </div>
                        </div>
                </div>
            </div>
            `;
        } else {
            var html = `
            <div class="win-background" data-id="${id}">
                <div class="innerbox">
                        <div class="promptbox" style="width:${data.width}">
                            <div class="header">
                                <div class="titlebox">
                                    <i class="${data.icon}"></i><em>${data.title}</em>
                                </div>
                                <span data-close="${id}"><i class="fa fa-times"></i></span>
                            </div>
                            <div class="body">
                                <textarea class="textarea" data-inpval="${id}" placeholder="请输入">${data.value}</textarea>
                            </div>
                            <div class="footer">
                                <span class="button-2x button-${data.theme[0]}" data-sure="${id}">${data.btninfo[0]}</span>
                                <span class="button-2x button-${data.theme[1]}" data-close="${id}">${data.btninfo[1]}</span>
                            </div>
                        </div>
                </div>
            </div>
            `;
        }
        $('body').append(html);
        $('body').on('click', "span[data-sure=" + id + "]", function () {
            var inputval = $('body').find("[data-inpval=" + id + "]").val();
            return funa({
                value: inputval,
                id: id
            });
        })
        $('body').on('click', "span[data-close=" + id + "]", function () {
            $('body').find(".win-background[data-id=" + id + "]").remove();
            setTimeout(function () {
                funb();
            }, 200)
        })
    }

    $.fn.promptclose = function (id) {
        $('body').find(".win-background[data-id=" + id + "]").remove();
    }

    $.fn.tabbox = function () {
        $('.tab-box').each(function () {
            var that = $(this);
            var span = $(this).find('.tab-header span');
            var body = $(this).find('.tab-body .tab-li');
            span.click(function () {
                $(this).addClass('active').siblings('span').removeClass('active');
                var id = $(this).index();
                body.removeClass('active');
                body.eq(id).addClass('active');
            })
        })
    }

    $.fn.imagepreview = function () {
        $('body').on('click', "[data-preview='imagepreview']", function () {
            var imgsrc = $(this).attr('data-imgsrc');
            if(imgsrc==''){
                return false;
            }
            var html = `
                <div class="win-background" id="imagepreview">
                        <div class="innerbox">
                            <img src="${imgsrc}" style="max-height:500px;max-width:500px;" />
                        </div>
                    </div>
                </div>
            `;
            $('body').append(html);
        })
        $('body').on('click', "#imagepreview", function () {
            $('#imagepreview').remove();
        })
        $('body').on('click', "#imagepreview img", function () {
            return false;
        })
    }
    // 获取表单数据
    $.fn.serializeObject = function() {
        var data = {};  // 创建空对象
        var formData = new FormData(this[0]);  // 创建 FormData 对象
        for (var key of formData.keys()) {  // 遍历 FormData 对象的键
          var values = formData.getAll(key);  // 获取该键的所有值
          var isCheckbox = false;  // 是否为 checkbox 表单元素的标志
          var isArray = false;  // 是否为数组的标志
          if (values.length > 1) {  // 如果有多个值，则将值存储为数组
            isArray = true;
          }
          if (this.find('[name="' + key + '"]').is(':checkbox')) {  // 判断该表单元素是否为 checkbox
            isCheckbox = true;
            if (this.find('[name="' + key + '"]:checked').length === 1) {  // 如果是单选模式，则将值存储为数组
              isArray = true;
            }
          }
          if (isCheckbox) {  // 如果该表单元素为 checkbox
            if (!isArray) {  // 如果值不为数组，则将其转换为数组
              values = [values[0]];
            }
            var checkedValues = [];  // 存储选中的值的数组
            $.each(values, function(index, value) {
              if (value !== 'on') {  // 如果值不为'on'，则将其添加到选中的值的数组中
                checkedValues.push(value);
              }
            });
            if (checkedValues.length === 0) {  // 如果选中的值的数组为空，则将其设为 null
              checkedValues = null;
            }
            data[key] = checkedValues;  // 将选中的值的数组存储到对象中
          } else {  // 如果该表单元素不为 checkbox
            if (values.length > 1) {  // 如果有多个值，则将值存储为数组
              data[key] = values;
            } else {  // 如果只有一个值，则将值存储为字符串
              data[key] = values[0];
            }
          }
        }
        return data;  // 返回转换后的对象
    };


})(jQuery);


$(function () {
    $.fn.hidtip();
    $.fn.modelstatic();  //静态模态框-打开
    $.fn.modelcancel();  //静态模态框-关闭
    $.fn.tabbox();       //静态选项卡-关闭
    $.fn.imagepreview(); //图片预览器111
})

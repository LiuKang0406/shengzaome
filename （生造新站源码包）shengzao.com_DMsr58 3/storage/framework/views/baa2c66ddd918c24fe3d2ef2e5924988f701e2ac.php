<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li>字段列表</li>
            <li class="active"><?php echo e($moulds->mouldname); ?></li>
        </ol>
        <div class="display-flex mb-10">
            <button class="button-white button-2x mr-10" onclick="javascript:history.back(-1);"><i class="fa fa-chevron-left"></i></button>
            <button class="button-green button-2x" title="创建字段" data-modelstatic="model" data-modelid="1"><i
                    class="fa fa-plus"></i></button>
        </div>

        <div class="tip-box-green mb-10">所属模型：<?php echo e($moulds->mouldname); ?></div>

        <div class="mb-10">
            <table class="table table-fixed">
                <tr>
                    <th class="th40px" width="70">ID</th>
                    <th>字段类型</th>
                    <th>字段类型描述</th>
                    <th>字段名称（中文）</th>
                    <th>调用字段</th>
                    <th>字段选项</th>
                    <th>字段默认值</th>
                    <th>创建日期</th>
                    <th>操作</th>
                </tr>
                <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($item->id); ?></td>
                        <td><?php echo e($item->fieldtype); ?> </td>
                        <td><?php echo e($item->fieldtypeinfo); ?> </td>
                        <td><?php echo e($item->fieldname); ?></td>
                        <td><?php echo e($item->fieldconfig); ?></td>
                        <td><?php echo e($item->fieldtypeoption); ?></td>
                        <td><?php echo e($item->fieldtypedefaultvalue); ?></td>
                        <td><?php echo e($item->created_at); ?></td>
                        <td>
                            <a href="#" class="button-green button" title="修改字段"><i class="fa fa-edit"></i></a>
                            <a href="<?php echo e(route('fields.delete',['id'=>$item->id])); ?>" class="button-red button delthis" title="删除字段"><i class="fa fa-times"></i></a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($list->total()==0): ?>
                <tr>
                    <td colspan="9">
                        <div class="nodata">
                            很抱歉，目前暂无数据！
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <div class="win-background" data-model="hide" data-modelbox="1">
        <div class="innerbox">
            <div class="modelbox" style="max-width:850px!important;width:850px">
                <form method="post" id="dataObj">
                    <div class="header">
                        <div class="titlebox">
                            <i class="fa fa-warning"></i><em>创建字段</em>
                        </div>
                        <span data-cancel="btn"><i class="fa fa-times"></i></span>
                    </div>
                    <input type="hidden" name="mouldsid" value="<?php echo e($moulds->id); ?>">
                    <div class="body">

                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>所属模型</span>
                                <input type="text" class="input" required maxlength="200"
                                    placeholder="请输入" value="<?php echo e($moulds->mouldname); ?>(不可修改)" disabled>
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>字段类型</span>
                                <select class="select-block" id="fieldtype" name="fieldtype">
                                    <optgroup label="文本">
                                        <option value="input">Input单行文本</option>
                                        <option value="textarea">Textarea多行文本</option>
                                        <option value="html">HTML文本</option>
                                    </optgroup>
                                    <optgroup label="枚举">
                                        <option value="options">Options下拉数据</option>
                                        <option value="radio">Radio单选</option>
                                        <option value="checkbox">Checkbox多选</option>
                                    </optgroup>
                                    <optgroup label="时间">
                                        <option value="time">Time时间</option>
                                        <option value="timebetween">TimeBetween时间日期范围</option>
                                    </optgroup>
                                    <optgroup label="资源">
                                        <option value="image">单图上传</option>
                                        <option value="images">多图上传</option>
                                    </optgroup>

                                    <optgroup label="视频">
                                        <option value="video">视频上传</option>
                                    </optgroup>

                                    <optgroup label="内容">
                                        <option value="richcontent">富文本</option>
                                    </optgroup>
                                </select>
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>字段名称(中文提示)</span>
                                <input type="text" name="fieldname" class="input" required maxlength="200"
                                    placeholder="请输入">
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>调用字段名称(系统会自动补全：arccfg_abc)</span>
                                <input type="text" name="fieldconfig" class="input" required maxlength="250"
                                    placeholder="请输入">
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span id="meiju">枚举选项(当字段类型为枚举型时必须给予初始枚举选项select、radio、checkbox (用|分开，如'男|女|人妖'))</span>
                                <input type="text" name="fieldtypeoption" class="input" required maxlength="255"
                                    placeholder="请输入">
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span>字段默认值</span>
                                <input type="text" name="fieldtypedefaultvalue" class="input" required
                                    maxlength="250" placeholder="请输入">
                            </label>
                        </div>

                    </div>
                    <div class="footer">
                        <span class="button-2x button-red" type="submit" id="saveForm">确定</span>
                        <span class="button-2x button-grey" data-cancel="btn">取消</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        var fieldtype=$("#fieldtype");
        fieldtype.change(function(){
            var selecter=$(this).val();
            if(['options','radio','checkbox'].includes(selecter)){
                $.fn.alertshoweasy({
                    title: `枚举选项(当字段类型为枚举型时必须给予初始枚举选项select、radio、checkbox (用|分开，如'男|女|人妖'))`,
                    icon: "fa fa-warning"
                });
                var req=`<small class="required">*</small>枚举选项(当字段类型为枚举型时必须给予初始枚举选项select、radio、checkbox (用|分开，如'男|女|人妖'))`;
            }else{
                var req=`枚举选项(当字段类型为枚举型时必须给予初始枚举选项select、radio、checkbox (用|分开，如'男|女|人妖'))`;
            }
            $('#meiju').html(req);
        });
        var saveForm = $('#saveForm');
        saveForm.click(function(event) {
            event.preventDefault();
            var params = $('#dataObj').serializeObject();
            if (params.mouldname == '') {
                $.fn.alertshoweasy({
                    title: '模型名称必须填写',
                    icon: "fa fa-warning"
                });
                return;
            }
            if (params.mouldfields == '') {
                $.fn.alertshoweasy({
                    title: '模型字段必须填写',
                    icon: "fa fa-warning"
                });
                return;
            }

            if(['options','radio','checkbox'].includes(params.fieldtype) && params.fieldtypeoption==''){
                $.fn.alertshoweasy({
                    title: `枚举选项(当字段类型为枚举型时必须给予初始枚举选项select、radio、checkbox (用|分开，如'男|女|人妖'))`,
                    icon: "fa fa-warning"
                });
                return;
            }
            $.fn.lodingtip(true);
            $.ajax({
                type: "POST",
                url: "<?php echo e(route('fields.create')); ?>",
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                data: params,
                success(res) {
                    $.fn.alertshoweasy({
                        title: res.info,
                        icon: "fa fa-meh-o"
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                },
                error(err) {
                    $.fn.alertshoweasy({
                        title: err.responseJSON.message,
                        icon: "fa fa-meh-o"
                    });
                },
                complete() {
                    $.fn.lodingtip(false);
                }
            });
        })

        $('.delthis').click(function(event){
            event.preventDefault();
            var url=$(this).attr('href');
            $.fn.inquire({
                    theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                    title: "危险操作",
                    icon: "fa fa-warning",
                    info: '确定要删除吗？删除后无法撤销，会一并删除字段以及文章字段',
                    btninfo: ['确定', '取消']
                }, function () {
                    window.location=url;
                }, function (){})
        })
    </script>
    
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Fields/Fields.blade.php ENDPATH**/ ?>
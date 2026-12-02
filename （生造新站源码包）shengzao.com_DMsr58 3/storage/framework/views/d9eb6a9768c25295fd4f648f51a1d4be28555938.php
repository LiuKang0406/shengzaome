<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">关键词库</li>
        </ol>
        <div class="display-flex mb-10">
            <button class="button-green button-2x" title="批量创建关键词" data-modelstatic="model" data-modelid="2"><i
                    class="fa fa-chain-broken"></i></button>
            <button class="button-red button-2x ml-10 del_keywordsall" title="批量删除关键词"><i
                    class="fa fa-trash-o"></i></button>



            <form class="display-flex toolbox" method="get" action="<?php echo e(route('keywords_auto.index')); ?>">

                <select class="select-block ml-10" style="width: 300px;" name="cid">
                        <option value="0">关键词数</option>
                        <?php $__currentLoopData = $columnlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($item->id); ?>" <?php echo e($cid==$item->id?"selected":''); ?>>
                                <?php echo e(str_repeat('|—',$item->level)); ?><?php echo e($item->type_name); ?> [ 总计：<?php echo e($item->keywords_count); ?> 未使用：<?php echo e($item->keywordsgettimes_count); ?> ]
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <input type="text" class="input input-border-grey ml-10" style="width: 220px;"
                    value="<?php echo e($key); ?>" name="key" placeholder="请输入关键词">
                <button class="button-green button-2x"><i class="fa fa-search"></i></button>
                <a class="button-gery button-2x ml-10" title="全部关键词" href="<?php echo e(route('keywords_auto.index')); ?>"><i
                        class="fa fa-navicon"></i></a>
            </form>
        </div>
        <div class="mb-10">
            <table class="table table-fixed">
                <tr>
                    <th width="40" class="th40px">
                        <div class="display-flex">
                            <label class="input-checkbox-nowords">
                                <input type="checkbox" type="checkbox" name="checkbox" id="checkall"><em></em>
                            </label>
                        </div>
                    </th>
                    <th width="60">ID</th>
                    <th width="120">栏目ID</th>
                    <th>关键词</th>
                    <th width="100">成功次数</th>
                    <th width="100">生成次数</th>
                    <th width="180">创建日期</th>
                    <th width="180">最后拉取日期</th>
                    <th width="135">操作</th>
                </tr>
                <?php if($list->total() != 0): ?>
                    <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="display-flex">
                                    <label class="input-checkbox-nowords">
                                        <input type="checkbox" name="id" class="area"
                                            value="<?php echo e($item->id); ?>"><em></em>
                                    </label>
                                </div>
                            </td>
                            <td><?php echo e($item->id); ?></td>
                            <td><?php echo e($item->column->type_name); ?> [<?php echo e($item->cid); ?>]</td>
                            <td><?php echo e($item->keyword); ?></td>
                            <td><?php echo e($item->getsuccess); ?></td>
                            <td><?php echo e($item->gettimes); ?></td>
                            <td><?php echo e($item->created_at); ?></td>
                            <td><?php echo e($item->get_at); ?></td>
                            <td>
                                <div class="display-flex">
                                    <a href="javascript:;" class="button-green button editthis"
                                        data-obj='{"id":"<?php echo e($item->id); ?>","keyword":"<?php echo e($item->keyword); ?>"}'>
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="javascript:;" class="button-blue button getChatGpt"
                                        data-id="<?php echo e($item->id); ?>">手动拉取</a>
                                    <a href="javascript:;" class="button-red button delthis"
                                        data-id="<?php echo e($item->id); ?>"><i class="fa fa-trash-o"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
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

        <div class="fenyes">
            <?php echo e($list->links()); ?>

            <div class="fy">共<em><?php echo e($list->lastPage()); ?></em>页<em><?php echo e($list->total()); ?></em>条</div>
        </div>
    </div>


    <!-- 关键词批量 -->
    <div class="win-background" data-model="hide" data-modelbox="2">
        <div class="innerbox">
            <div class="modelbox">
                <div class="header">
                    <div class="titlebox">
                        <i class="fa fa-link"></i><em>批量创建自动关键词</em>
                    </div>
                    <span data-cancel="btn"><i class="fa fa-times"></i></span>
                </div>
                <div class="body">
                    <div class="input-col">
                        <label class="mb-10">
                            <textarea class="textarea" placeholder="格式：关键词 一行一个，最多20000个一次" id="keywords" style="min-height: 300px"></textarea>
                        </label>
                        <label>
                            <select class="select-block" name="cid" id="columncid">
                                <?php $__currentLoopData = $columnlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->id); ?>">
                                        <?php echo e(str_repeat('|—',$item->level)); ?><?php echo e($item->type_name); ?> [ 总计：<?php echo e($item->keywords_count); ?> 未使用：<?php echo e($item->keywordsgettimes_count); ?> ]
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </label>

                    </div>
                </div>
                <div class="footer">
                    <span class="button-2x button-red" id="save2">确定</span>
                    <span class="button-2x button-white" data-cancel="btn">取消</span>
                </div>
            </div>
        </div>
    </div>
    <!-- 关键词批量 -->

    <!-- 友链 修改 -->
    <div class="win-background" style="display: none" id="update_keywordauto">
        <div class="innerbox">
            <div class="modelbox">
                <div class="header">
                    <div class="titlebox">
                        <i class="fa fa-link"></i><em>修改自动关键词</em>
                    </div>
                    <span id="cancel-btn-span"><i class="fa fa-times"></i></span>
                </div>
                <form id="getForm2">
                    <div class="body">
                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>关键词(只能是单个)</span>
                                <input type="text" class="input" name="keyword" id="keyword" maxlength="30"
                                    placeholder="请输入">
                            </label>
                        </div>
                        <input type="hidden" name="id" id="fid">
                    </div>
                    <div class="footer">
                        <span class="button-2x button-red" id="keyword-btn">确定</span>
                        <span class="button-2x button-white" id="cancel-btn">取消</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- 友链 修改-->

    <script>
        $('.delthis').click(function() {
            var id = $(this).attr('data-id');
            $.fn.inquire({
                theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                title: "操作提示",
                icon: "fa fa-warning",
                info: "您是否真的要删除当前关键词吗",
                btninfo: ['确定', '取消']
            }, function() {
                var obj = {};
                obj.url = "<?php echo e(route('keywords_auto.keywords_delete_one')); ?>";
                obj.param = {
                    id: id
                };
                obj.headers = {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                };
                ajaxPostSuccessReload(obj);
            }, function() {})
        })

        // 1、创建单个友链
        $('#save').click(function(event) {
            event.preventDefault();
            var obj = {};
            obj.url = "<?php echo e(route('keywords_auto.keywords_create')); ?>";
            obj.param = $('#getForm').serializeObject();
            if (obj.param.keyword == "") {
                $.fn.alertshoweasy({
                    title: '请填写关键词名称',
                    icon: "fa fa-warning"
                });
                return false;
            }

            obj.headers = {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            };
            ajaxPostSuccessReload(obj);
        })
        // 2、修改
        // 修改窗口 打开
        $('.editthis').click(function() {
            var data = JSON.parse($(this).attr('data-obj'));
            $('#keyword').val(data.keyword);
            $('#link').val(data.link);
            $('#sort').val(data.sort);
            $('#fid').val(data.id);
            $("#update_keywordauto").show();
        })
        // 关闭修改窗口
        $("#cancel-btn-span,#cancel-btn").click(function() {
            $('#keyword').val("");
            $('#link').val("");
            $('#sort').val("");
            $('#fid').val("");
            $("#update_keywordauto").hide();
        })
        // 保存修改
        $('#keyword-btn').click(function(event) {
            event.preventDefault();
            var obj = {};
            obj.url = "<?php echo e(route('keywords_auto.keywords_update')); ?>";
            obj.param = $('#getForm2').serializeObject();
            if (obj.param.keyword == "") {
                $.fn.alertshoweasy({
                    title: '请填写关键词名称',
                    icon: "fa fa-warning"
                });
                return false;
            }

            obj.headers = {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            };
            ajaxPostSuccessReload(obj);
        })
        // 3、批量删除

        // 全选删除
        var checkall = $('#checkall');
        checkall.click(function() {
            if (this.checked) {
                $(".area").prop("checked", true);
            } else {
                $(".area").prop("checked", false);
            }
        })
        var param = {
            url: "<?php echo e(route('keywords_auto.keywords_delete')); ?>"
        };
        $('.del_keywordsall').click(function() {
            var id = [];
            $('input[name="id"]:checked').each(function() {
                id.push($(this).val());
            });
            if (id.length == 0) {
                $.fn.alertshoweasy({
                    title: "请先选择一个关键词",
                    icon: "fa fa-warning"
                });
                return false;
            }
            var obj = {
                url: param.url,
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                param: {
                    id: id
                }
            };

            $.fn.inquire({
                theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                title: "操作提示",
                icon: "fa fa-warning",
                info: "您是否真的要删除当前关键词么?",
                btninfo: ['确定', '取消']
            }, function() {
                ajaxPostSuccessReload(obj);
            }, function() {})
        });

        // 4、批量创建
        $('#save2').click(function() {
            var keylist = $('#keywords').val();
            var columncid=$('#columncid').val();
            var obj = {};
            obj.url = "<?php echo e(route('keywords_auto.keywords_auto_create_list')); ?>";
            obj.param = {
                keylist: keylist,
                cid:columncid
            };
            if (obj.param.keylist == '') {
                $.fn.alertshoweasy({
                    title: '关键词必须填写',
                    icon: "fa fa-warning"
                });
                return false;
            }
            obj.headers = {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            };
            ajaxPostSuccessReload(obj);
        })

        var getChatGpt = $('.getChatGpt');
        getChatGpt.click(function() {
            var id = $(this).attr('data-id');
            var url = `<?php echo e(route('keywords_auto.getgpt')); ?>?id=${id}`;
            $.fn.lodingtip(true);
            $.ajax({
                type: "GET",
                url: url,
                success: function(res) {
                    console.log(res);
                    $.fn.alertshoweasy({
                        title: res.info,
                        icon: "fa fa-warning"
                    });
                    return false;
                },
                error: function(err) {
                    console.log(err);
                },
                complete:function(com){
                    $.fn.lodingtip(false);
                }
            });
        })
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Keywords/keywords_auto.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="en">

<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">单页管理</li>
        </ol>
        <div class="display-flex mb-10">
            <a class="button-green button-2x" href="<?php echo e(route('page.page_create_view')); ?>"><i class="fa fa-sticky-note-o"></i></a>
            <button class="button-yellow button-2x ml-10 close_page"><i class="fa fa-level-down"></i></button>
            <button class="button-blue button-2x ml-10 on_page" title="批量上架"><i class="fa fa-level-up"></i></button>
            <button class="button-red button-2x ml-10 del_page"><i class="fa fa-trash-o"></i></button>
            <form class="display-flex toolbox" method="get" action="<?php echo e(route('page.page_search')); ?>">
                <select class="select-block ml-10" style="width: 200px;" name="state">
                    <option value="">发布状态：请选择</option>
                    <option value="1" <?php echo e($paginate_parm['state']=='1'?'selected':''); ?>>正常</option>
                    <option value="0" <?php echo e($paginate_parm['state']=='0'?'selected':''); ?>>下架</option>
                </select>
                <input type="text" class="input input-border-grey dateico ml-10" style="width: 220px;" readonly id="created_at" value="<?php echo e($paginate_parm['created_at']); ?>" name="created_at" placeholder="请选择时间段">
                <input type="text" class="input input-border-grey ml-10" style="width: 220px;" name="key" value="<?php echo e($paginate_parm['key']); ?>" maxlength="30" placeholder="请输入关键词">
                <button class="button-green button-2x"><i class="fa fa-search"></i></button>
                <a class="button-gery button-2x ml-10" title="全部单页" href="<?php echo e(route('page.index')); ?>"><i class="fa fa-navicon"></i></a>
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
                        <th width="55">图片</th>
                        <th>单页名称</th>
                        <th>调用字段</th>
                        <th width="100">打开方式</th>
                        <th width="100">状态</th>
                        <th width="155">发布日期</th>
                        <th width="60">排序</th>
                        <th width="60">点击</th>
                        <th width="60">赞</th>
                        <th width="96">操作</th>
                    </tr>
                    <?php if($list->total()!=0): ?>
                        <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="display-flex">
                                    <label class="input-checkbox-nowords">
                                        <input type="checkbox" name="id" class="area" value="<?php echo e($item->id); ?>"><em></em>
                                    </label>
                                </div>
                            </td>
                            <td><?php echo e($item->id); ?></td>
                            <td data-preview="imagepreview" data-imgsrc="<?php echo e($item->litpic); ?>">
                                <?php if($item->litpic!=''): ?>
                                    <img src="/Static/Admin/imgs/jpg.png" width="22" style="cursor: pointer">
                                <?php endif; ?>
                            </td>
                            <td class="icon-page"><?php echo e($item->title); ?></td>
                            <td><?php echo e($item->call_field); ?></td>
                            <td>
                                <?php if($item->target=='_self'): ?>
                                直接打开
                                <?php else: ?>
                                新建窗口
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($item->state=='1'): ?>
                                <span>正常</span>
                                <?php elseif($item->state=='0'): ?>
                                <span  class="ftc-red">下架</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($item->created_at); ?></td>
                            <td><?php echo e($item->sort); ?></td>
                            <td><?php echo e($item->click); ?></td>
                            <td><?php echo e($item->fabulous); ?></td>
                            <td>
                                <div class="display-flex">
                                    <a href="javascript:;" class="button-blue button"><i class="fa fa-globe"></i></a>
                                    <a class="button-green button" href="<?php echo e(route('page.page_update_view',['id'=>$item->id])); ?>"><i class="fa fa-edit"></i></a>
                                    <a href="javascript:;" data-id="<?php echo e($item->id); ?>" class="button-red button delthis"><i class="fa fa-trash-o"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?> 
                    <tr>
                        <td colspan="12">
                            <div class="nodata">
                                很抱歉，目前暂无数据！
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
            </table>
        </div>

        <div class="fenyes">
            <?php echo e($list->appends($paginate_parm)->links()); ?>

            <div class="fy">共<em><?php echo e($list->lastPage()); ?></em>页<em><?php echo e($list->total()); ?></em>条</div>
        </div>
    </div>
    <script>
            $('.delthis').click(function(){
                var id=$(this).attr('data-id');
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您是否真的要删除当前这个单页吗！",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="<?php echo e(route('page.page_delete_one')); ?>";
                    obj.param= {id:id};
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
            })

            laydate.render({
                elem: '#created_at',
                theme: '#0ba360',
                range: '到'
            });


            // 批量删除
            var checkall= $('#checkall');
            checkall.click(function(){
                if(this.checked){   
                    $(".area").prop("checked", true);  
                }else{   
                    $(".area").prop("checked", false);
                } 
            })

            $('.del_page').click(function(){
                var param={ url:"<?php echo e(route('page.page_delete')); ?>" };
                state_update(param,'您是否真的要删除当前所选的单页吗?');
            });

            $('.close_page').click(function(){
                var param={ url:"<?php echo e(route('page.page_close')); ?>" };
                state_update(param,'您是否真的要下架当前所选的单页吗?');
            })

            $('.on_page').click(function(){
                var param={ url:"<?php echo e(route('page.page_on')); ?>" };
                state_update(param,'您是否真的要上架当前所选的单页吗?');
            })

            function state_update(param,info){
                var id=[];
                $('input[name="id"]:checked').each(function(){  
                    id.push($(this).val());
                });
                if(id.length==0){
                    $.fn.alertshoweasy({
                        title:"请先选择至少一个单页选项",
                        icon: "fa fa-warning"
                    });
                    return false;
                }
                var obj={
                    url:param.url,
                    headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')},
                    param:{id:id}
                };

                $.fn.inquire({
                    theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                    title: "操作提示",
                    icon: "fa fa-warning",
                    info: info,
                    btninfo: ['确定', '取消']
                }, function () {
                    ajaxPostSuccessReload(obj);
                }, function (){})
            }
           
    </script>
</body>

</html><?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Page/Page.blade.php ENDPATH**/ ?>
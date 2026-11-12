<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">栏目管理</li>
        </ol>
        <?php if(count($list)!=0): ?>
            <div class="display-flex mb-10">
                <a class="button-green button-2x" title="创建栏目" href="<?php echo e(route('column.column_create_view')); ?>"><i class="fa fa-plus"></i></a>
                <div class="display-flex toolbox">
                    <button class="button-green button-2x" title="更新排序" id="updatesort"><i class="fa fa-arrows-v"></i></button>
                </div>
            </div>
        <?php endif; ?>
        <div>
            <table class="table table-fixed" id="column">
                <thead>
                        <tr id="theader">
                            <th width="60"  class="th40px">ID</th>
                            <th width="55">图片</th>
                            <th>栏目名称</th>
                            <th width="100">栏目模型</th>
                            <th width="100">文章数量</th>
                            <th width="150">控制器</th>
                            <th width="120">页面模板</th>
                            <th width="100">栏目类型</th>
                            <th width="100">首页推荐</th>
                            <th width="100">显示状态</th>
                            <th width="65">分页数</th>
                            <th width="60">排序</th>
                            <th width="95">添加内容</th>
                            <th width="75">操作</th>
                        </tr>
                </thead>
                <tbody id="tbody">
                    <?php if(count($list)!=0): ?>
                        <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr id="<?php echo e($item->id); ?>" pid="<?php echo e($item->pid); ?>">
                                <td><?php echo e($item->id); ?></td>
                                <td data-preview="imagepreview" data-imgsrc="<?php echo e($item->type_banner); ?>">
                                    <?php if($item->type_banner!=''): ?>
                                        <img src="/Static/Admin/imgs/jpg.png" alt="" width="22" style="cursor: pointer">
                                    <?php endif; ?>
                                </td>
                                <td class="icon-folder"><?php echo e(str_repeat('|—',$item->level)); ?> <span class="ftc-red" style="font-size: 12px"><?php echo e($item->pid=='0'?'[ 顶 ]':''); ?></span> <?php echo e($item->type_name); ?></td>
                                <td><?php echo e($item->moulds->mouldname); ?></td>
                                <td><?php echo e($item->column_article_count); ?></td>
                                <td><?php echo e($item->controller); ?></td>
                                <td><?php echo e($item->template); ?></td>
                                <td>
                                    <?php if($item->type_item=='list'): ?>
                                        列表
                                    <?php elseif($item->type_item=='page'): ?>
                                        单页
                                    <?php elseif($item->type_item=='out'): ?>
                                        外链
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($item->is_index=='1'?'推荐':'内页'); ?></td>
                                <td><span class="<?php echo e($item->state=='1'?'':'ftc-red'); ?>"><?php echo e($item->state=='1'?'正常':'隐藏'); ?></span></td>
                                <td><input type="number" class="input-small" value="<?php echo e($item->pagination); ?>" onchange="updatepagination('<?php echo e($item->id); ?>',this.value)"></td>
                                <td><input type="number" class="input-small" name="sort" onchange="addsort('<?php echo e($item->id); ?>',this.value)" value="<?php echo e($item->sort); ?>"></td>
                                <td>
                                    <a href="<?php echo e(route('article.article_create_view',['id'=>$item->id])); ?>" class="button-black button"><i class="fa fa-plus"></i>&nbsp;添加文章</a>
                                </td>
                                <td>
                                    <div class="display-flex">
                                        <a href="/<?php echo e($item->controller); ?>/" target="_blank" class="button-blue button"><i class="fa fa-globe"></i></a>
                                        <a href="<?php echo e(route('column.column_update_view',['id'=>$item->id])); ?>" class="button-green button"><i class="fa fa-edit"></i></a>
                                        <!--<a href="<?php echo e(route('column.column_move_view',['id'=>$item->id])); ?>" class="button-yellow button" title="移动栏目"><i class="fa fa-random"></i></a>-->
                                        <!--<a href="javascript:;" class="button-red button delthis" data-id="<?php echo e($item->id); ?>"><i class="fa fa-trash-o"></i></a>-->
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="14">
                                <div class="nodata">
                                    很抱歉，目前暂无数据！
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>

        $('.delthis').click(function(){
                var id=$(this).attr('data-id');
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您是否真的要删除当前栏目吗，删除当前栏目会删除当前栏目下的所有栏目和文章！",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="<?php echo e(route('column.column_delete_one')); ?>";
                    obj.param= {id:id};
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
        })

        // 更新排序-----------------------------------------------------
        var arr=[];
        var obj={
            url:"<?php echo e(route('column.column_sort_update')); ?>",
            headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')},
            param:{arr:arr}
        };

        $("#updatesort").click(function(){
            if(obj.param.arr.length=='0'){
                $.fn.alertshoweasy({
                    title:"更新失败，请至少更新一个排序",
                    icon:"fa fa-warning"
                });
                return false;
            }else{
                ajaxPostSuccessReload(obj);
            }
        })

        // ajax 修改分页
        var updatepagination = function(id,val){
            var obj={
                url:"<?php echo e(route('column.column_pagination_update')); ?>",
                headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')},
                param:{
                    id:id,
                    pagination:val
                }
            };
            ajaxPostSuccessNoReload(obj);
        }

    </script>
</body>

</html>
<?php /**PATH /Users/liukang/Desktop/英文官网/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Column/Column.blade.php ENDPATH**/ ?>
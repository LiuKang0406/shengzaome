<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">文档管理</li>
        </ol>
        <div class="display-flex mb-10">
            <button class="button-yellow button-2x off_article" title="批量下架"><i class="fa fa-level-down"></i></button>
            <button class="button-blue button-2x ml-10 on_article" title="批量上架"><i class="fa fa-level-up"></i></button>
            <button class="button-red button-2x ml-10 del_article" title="删除文档"><i class="fa fa-trash-o"></i></button>
            <form action="<?php echo e(route('article.index')); ?>" method="get" class="display-flex toolbox">
                <select class="select-block ml-10" style="width: 200px;" name="cid">
                    <option value="">所属栏目：请选择</option>
                        <?php $__currentLoopData = $column; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($item->id); ?>" <?php echo e($item->id===$cid?"selected":""); ?>><?php echo e(str_repeat('|—',$item->level)); ?><?php echo e($item->type_name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <select class="select-block ml-10" style="width: 200px;" name="state">
                    <option value="">显示状态：请选择</option>
                    <option value="1" <?php echo e($state=='1'?"selected":''); ?>>正常</option>
                    <option value="0" <?php echo e($state=='0'?"selected":''); ?>>下架</option>
                </select>
                <input type="text" class="input input-border-grey dateico ml-10" style="width: 220px;" id="created_at" value="<?php echo e($created_at); ?>" name="created_at" placeholder="请选择时间段" readonly>
                <input type="text" class="input input-border-grey ml-10" style="width: 220px;" name="key" value="<?php echo e($key); ?>" maxlength="30" placeholder="请输入关键词">
                <button class="button-green button-2x"><i class="fa fa-search"></i></button>
                <a class="button-gery button-2x ml-10" title="全部文档" href="<?php echo e(route('article.index')); ?>"><i class="fa fa-navicon"></i></a>
            </form>
        </div>
        <div class="mb-10">
            <table class="table table-fixed">
                <tbody>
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
                        <th>文档名称</th>
                        <th width="70">标记</th>
                        <th width="150">所属栏目</th>
                        <th width="100">打开方式</th>
                        
                        <th width="85">显示状态</th>
                        <th width="158">发布日期</th>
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
                            <td data-preview="imagepreview" data-imgsrc="<?php echo e($item->bigpic); ?>">
                                <?php if($item->bigpic!=''): ?>
                                    <img src="/Static/Admin/imgs/jpg.png" width="22" style="cursor: pointer">
                                <?php endif; ?>
                            </td>
                            <td class="icon-word"><?php echo e($item->title); ?></td>
                            <td>
                                <?php if($item->flag=="index"): ?>
                                主页
                                <?php elseif($item->flag=="top"): ?>
                                头条
                                <?php elseif($item->flag=="hot"): ?>
                                热门
                                <?php elseif($item->flag=="recommend"): ?>
                                推荐
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($item->article_column->type_name); ?></td>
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
                                    <a href="/<?php echo e($item->article_column->controller); ?>/<?php echo e($item->id); ?>.html?time=<?php echo e(time()); ?>" target="_blank" class="button-blue button"><i class="fa fa-globe"></i></a>
                                    <a class="button-green button" href="<?php echo e(route('article.article_update_view',['id'=>$item->id])); ?>"><i class="fa fa-edit"></i></a>
                                    <a href="javascript:;" class="button-red button delthis" data-id="<?php echo e($item->id); ?>"><i class="fa fa fa-trash-o"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="13">
                                <div class="nodata">
                                    很抱歉，目前暂无数据！
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="fenyes">
            <?php echo e($list->appends(['cid'=>$cid,'state'=>$state,'created_at'=>$created_at,'key'=>$key])->links()); ?>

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
                    info:"您是否真的要删除当前文章吗！",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="<?php echo e(route('article.article_delete_one')); ?>";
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

            // 批量删除
            $('.del_article').click(function(){
                var param={ url:"<?php echo e(route('article.article_delete')); ?>" };
                state_update(param,'您是否真的要删除当前文档么');
            });

            // 批量下架
            $('.off_article').click(function(){
                var param={ url:"<?php echo e(route('article.article_close')); ?>" };
                state_update(param,'您是否真的要下架当前文档么');
            })

            // 批量上架
            $('.on_article').click(function(){
                var param={ url:"<?php echo e(route('article.article_on')); ?>" };
                state_update(param,'您是否真的要上架当前文档么');
            })

            function state_update(param,info){
                var id=[];
                $('input[name="id"]:checked').each(function(){
                    id.push($(this).val());
                });
                if(id.length==0){
                    $.fn.alertshoweasy({
                        title:"请先选择至少一个文档",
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

</html>
<?php /**PATH /Users/liukang/Desktop/英文官网/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Article/Article.blade.php ENDPATH**/ ?>
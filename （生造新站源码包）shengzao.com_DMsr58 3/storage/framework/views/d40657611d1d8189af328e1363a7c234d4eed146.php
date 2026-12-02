<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">文档关键词</li>
        </ol>
        <div class="display-flex mb-10">
            <form class="display-flex toolbox" method="get" action="<?php echo e(route('keywords.keywords_search')); ?>">
                <input type="text" class="input input-border-grey ml-10" style="width: 220px;" name="key" placeholder="请输入关键词">
                <button class="button-green button-2x"><i class="fa fa-search"></i></button>
                <a class="button-gery button-2x ml-10" title="全部关键词" href="<?php echo e(route('keywords.index')); ?>"><i class="fa fa-navicon"></i></a>
            </form>
        </div>
        <div class="mb-10">
            <table class="table table-fixed">
                    <tr>
                        <th class="th40px">关键词</th>
                        <th>文章是否发布</th>
                        <th width="50">操作</th>
                    </tr>
                    <?php if($list->total()!=0): ?>
                        <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($item->keyword); ?></td>
                            <td><?php echo e($item->total); ?></td>
                            <td>
                                <div class="display-flex">
                                    <button class="button-blue button" title="查看关联近似文章列表"><i class="fa fa-eye"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="3">
                            <div class="nodata">
                                很抱歉，目前暂无数据！
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
            </table>
        </div>

        <div class="fenyes">
            <?php echo e($list->appends(isset($key))->links()); ?>

            <div class="fy">共<em><?php echo e($list->lastPage()); ?></em>页<em><?php echo e($list->total()); ?></em>条</div>
        </div>
    </div>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Keywords/Keywords.blade.php ENDPATH**/ ?>
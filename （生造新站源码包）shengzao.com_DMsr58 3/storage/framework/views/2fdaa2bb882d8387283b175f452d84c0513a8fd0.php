<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">图片库</li>
        </ol>

        <div class="lrbox">
            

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
                        <?php $__currentLoopData = $currentPageFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td data-preview="imagepreview" data-imgsrc="<?php echo e(asset($item['imgUrl'])); ?>"><img
                                        src="<?php echo e(asset($item['imgUrl'])); ?>" class="thimgs"></td>
                                <td><?php echo e($item['name']); ?></td>
                                <td><?php echo e($item['folder']); ?></td>
                                <td><?php echo e($item['size']); ?>KB</td>
                                <td><?php echo e($item['width']); ?>px</td>
                                <td><?php echo e($item['height']); ?>px</td>
                                <td><?php echo e($item['format']); ?></td>
                                <td><?php echo e($item['fileCreationTime']); ?></td>
                                <td>
                                    <div class="display-flex">
                                        <a href="javascript:;" class="button-blue button" data-preview="imagepreview"
                                            data-imgsrc="<?php echo e(asset($item['imgUrl'])); ?>"><i class="fa fa-eye"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <div class="pagination">
                    <?php if($currentPage > 1): ?>
                        <a href="<?php echo e(url('/system/images?page=' . ($currentPage - 1))); ?>"
                            class="button-white button button-2x">上一页</a>
                    <?php endif; ?>

                    <?php for($i = 1; $i <= count($files); $i++): ?>
                        <a href="<?php echo e(url('/system/images?page=' . $i)); ?>"
                            class="<?php echo e($currentPage == $i ? 'active button-white button button-2x' : 'button-white button button-2x'); ?>"><?php echo e($i); ?></a>
                    <?php endfor; ?>

                    <?php if($currentPage < count($files)): ?>
                        <a href="<?php echo e(url('/system/images?page=' . ($currentPage + 1))); ?>"
                            class="button-white button button-2x">下一页</a>
                    <?php endif; ?>


                </div>
            </div>
        </div>

    </div>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Images/Images.blade.php ENDPATH**/ ?>
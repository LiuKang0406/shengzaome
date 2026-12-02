<section class="StockCode">
    <div class="w1520">
        <div class="box flexBetween">
            <div class="boxLeft">
                <div class="banner">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="item">
                                    <div class="logo_">
                                        <img src="/Static/Home/images/img8.png" alt="">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="button">
                        <div>
                            <p class="prev">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="20px" height="13px">
                                    <path fill-rule="evenodd" stroke="rgb(0, 0, 0)" opacity="0.2" stroke-width="2px"
                                        stroke-linecap="butt" stroke-linejoin="miter" fill="none"
                                        d="M16.242,10.639 L9.743,4.139 L3.244,10.639 " />
                                </svg>
                            </p>
                            <p class="next"><svg xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="19px" height="13px">
                                    <path fill-rule="evenodd" stroke="rgb(0, 0, 0)" stroke-width="2px"
                                        stroke-linecap="butt" stroke-linejoin="miter" opacity="0.2" fill="none"
                                        d="M15.748,2.289 L8.743,9.295 L1.739,2.289 " />
                                </svg></p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>
<footer class="index_footer">
    <div class="w1520">
        <div class="box">
            <div class="boxTop flexBetween">
                <?php $__currentLoopData = $web_nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="item">
                    <h5><?php echo e($item['type_name']); ?></h5>
                    <ul>
                        <?php if(isset($item['dropdown'])): ?>
                            <?php $__currentLoopData = $item['dropdown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e($item2['controller']); ?>"><?php echo e($item2['type_name']); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="item">
                    <h5>联系我们 </h5>
                    <div class="info">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="16px" height="16px">
                                <path fill-rule="evenodd" fill="rgb(255, 255, 255)"
                                    d="M15.690,14.111 C16.327,13.006 15.974,12.156 14.846,11.308 C13.520,10.311 12.224,9.639 11.292,10.714 C11.292,10.714 10.303,11.888 7.393,9.142 C4.008,5.929 5.429,4.789 5.429,4.789 C6.606,3.609 5.858,2.730 4.870,1.397 C3.883,0.066 2.886,-0.355 1.455,0.790 C-1.304,2.997 2.586,8.182 4.553,10.197 L4.552,10.197 C4.552,10.197 7.543,13.279 9.425,14.305 L10.431,14.867 C11.875,15.604 13.497,15.941 14.639,15.256 C14.639,15.256 15.189,14.973 15.690,14.111 Z" />
                            </svg>
                            <a href="tel:+86 021-54332841"><?php echo e($company->company_tel); ?></a>
                        </div>
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="16px" height="20px">
                                <path fill-rule="evenodd" fill="rgb(255, 255, 255)"
                                    d="M2.477,13.982 C-0.599,10.933 -0.619,5.970 2.431,2.897 C2.446,2.881 2.461,2.867 2.477,2.851 C5.570,-0.224 10.586,-0.224 13.679,2.851 C16.755,5.899 16.775,10.863 13.726,13.936 C13.710,13.952 13.695,13.967 13.679,13.982 L8.078,19.548 L2.477,13.982 ZM8.078,10.839 C9.390,10.839 10.455,9.775 10.455,8.464 C10.456,7.152 9.392,6.088 8.079,6.088 C8.079,6.088 8.078,6.088 8.078,6.088 C6.765,6.088 5.702,7.152 5.702,8.464 C5.703,9.774 6.766,10.837 8.078,10.839 Z" />
                            </svg>
                            <?php echo e($company->company_adderss); ?>

                        </div>
                    </div>
                </div>
            </div>

            <div class="boxBot flexBetween">
                <div class="left">
                    <?php echo e($webset->web_copyright); ?> <?php echo e($company->company_name); ?> <span> &nbsp;</span>
                    <a href="https://beian.miit.gov.cn/" rel='nofollow' target="_blank"><?php echo e($webset->web_record); ?></a>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="/Static/Home/js/index.js" type="text/javascript" ></script>
<style type="text/css" media="all">
    .shenKplay {
        position: absolute;
        left: 5vw;
        bottom: .2rem;
        z-index: 3;
        cursor: pointer;
    }
    .CorporateCulture_box {
        position: relative;
    }
</style>
<script>
    $(window).scroll(function () {
        var topS = $(window).scrollTop();
        if (topS > 100) {
            $('.index_header').addClass('active');
        } else {
            $('.index_header').removeClass('active');
        }
    });
</script>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/P/Footer.blade.php ENDPATH**/ ?>
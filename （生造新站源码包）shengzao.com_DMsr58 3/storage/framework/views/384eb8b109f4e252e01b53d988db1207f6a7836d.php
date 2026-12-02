<header class="index_header  inner">
    <div class="w1520">
        <div class="box flexBetween">
            <div class="flexBetween">
                <div class="logo">
                    <a href="/">
                        <img src="/Static/Home/images/fb6e684b292ee2abda70ea3517e13939.png" alt="昆山森特精密机械有限公司 " class="img1">
                        <img src="/Static/Home/images/f92e0dbb35b3da5c6d28c584a77e9175.png" alt="昆山森特精密机械有限公司 " class="img2">
                    </a>
                </div>
            </div>
            <nav class="nav flexBetween">
                <div class="item ">
                    <p><a href="/">首页 </a></p>
                </div>
                <?php $__currentLoopData = $web_nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div  class='<?php echo e(isset($top_category) && $item['id']==$top_category->id?'item active':'item'); ?>'>
                    <p><a href="<?php echo e($item['controller']); ?>"><?php echo e($item['type_name']); ?> </a></p>
                    <div class="select">
                        <?php if(isset($item['dropdown'])): ?>
                        <ul class="main_ flexCenter">
                            <?php $__currentLoopData = $item['dropdown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e($item2['controller']); ?>"><?php echo e($item2['type_name']); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
            <div class="flexBetween">
                <div class="Search">
                    <a>
                        <img src="/Static/Home/images/search.svg" class="svgmoresearch" alt="">
                    </a>
                </div>

                <div class="menu">
                    <img src="/Static/Home/images/more.svg" class="svgmoresearch" alt="">
                    <img src="/Static/Home/images/close.svg" class="svgclosesearch" >
                </div>
            </div>
        </div>
    </div>
    <div class="search_container">
        <span class="closeBox">
            <img src="/Static/Home/images/close.svg" alt="">
        </span>
        <form  method="post">
            <div class="box_search">
                <input type="text" name="keywords" placeholder="请输入搜索内容">
                <input type="hidden" name="channelid" id="channelid" value="1,50,65" /> <label>
                    <input type="submit">
                </label>
            </div>
        </form>
    </div>
</header>

<div class="MobileMain">
    <section class="HeaderMobile">
        <div class="box">
            <div class="logo">
                <a href="/">
                    <img src="/Static/Home/images/f92e0dbb35b3da5c6d28c584a77e9175.png" alt="昆山森特精密机械有限公司 ">
                </a>
            </div>
            <div class="button">
                <div class="search">
                    <a>
                        <p> <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="19px" height="20px">
                                <path fill-rule="evenodd" fill="rgb(0, 0, 0)"
                                    d="M8.501,0.689 C13.165,0.689 16.946,4.478 16.947,9.153 C16.947,11.133 16.255,13.050 14.991,14.571 L18.307,17.895 C18.565,18.147 18.530,18.600 18.230,18.908 C17.923,19.208 17.472,19.241 17.222,18.983 L13.905,15.659 C10.321,18.650 4.997,18.162 2.013,14.570 C-0.971,10.977 -0.484,5.640 3.100,2.649 C4.617,1.383 6.528,0.690 8.501,0.689 ZM8.501,2.213 C4.118,2.213 1.589,5.753 1.589,9.154 C1.589,12.555 4.110,16.110 8.498,16.110 C12.884,16.110 15.407,12.555 15.407,9.154 C15.407,5.753 12.884,2.213 8.501,2.213 Z">
                                </path>
                            </svg>
                        </p>
                    </a>
                </div>


                <div class="menu active">
                    <a>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </a>

                </div>

                <div class="menu">
                    <div class="menu_btn">
                        <p>
                            <span></span>
                            <span></span>
                            <span></span>
                        </p>
                    </div>
                </div>


            </div>
        </div>
    </section>
    <div class="MobileNav">
        <div class="box">
            <div class="box_scroll">
                <div class="item">
                    <p>
                        <a href="/">首页 </a>
                        <font>
                            <svg t="1661846059662" class="icon" viewBox="0 0 1024 1024" version="1.1"
                                xmlns="http://www.w3.org/2000/svg" p-id="3099" width="22" height="22">
                                <path
                                    d="M326.7079 958.51045l-63.278185-60.523445L651.328255 512.841158 257.924327 124.944664l66.024739-60.523445 445.672362 448.419939L326.7079 958.51045z"
                                    p-id="3100" fill="#999999"></path>
                            </svg>
                        </font>
                    </p>
                </div>
                <?php $__currentLoopData = $web_nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="item">
                    <p><a href="<?php echo e($item['controller']); ?>"><?php echo e($item['type_name']); ?> </a><span><i></i></span></p>
                    <?php if(isset($item['dropdown'])): ?>
                    <ul>
                        <?php $__currentLoopData = $item['dropdown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e($item2['controller']); ?>"><?php echo e($item2['type_name']); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
        </div>
    </div>
</div>
<section class="menu_container">
    <div class="w1520">
        <div class="box">
            <div class="searchBox">
                <form action="#" method="post">
                    <div class="flexStart">
                        <p> <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="26px" height="25px">
                                <path fill-rule="evenodd" fill="rgb(7, 49, 144)"
                                    d="M12.361,0.066 C18.656,0.065 23.761,5.179 23.762,11.490 C23.762,14.163 22.828,16.751 21.122,18.805 L25.598,23.291 C25.946,23.632 25.899,24.243 25.495,24.658 C25.080,25.064 24.471,25.109 24.133,24.760 L19.656,20.273 C14.818,24.311 7.630,23.652 3.603,18.803 C-0.425,13.952 0.232,6.749 5.070,2.710 C7.117,1.002 9.697,0.066 12.361,0.066 ZM12.361,2.123 C6.444,2.123 3.030,6.901 3.030,11.492 C3.030,16.084 6.433,20.882 12.357,20.882 C18.278,20.882 21.683,16.084 21.683,11.492 C21.683,6.901 18.278,2.123 12.361,2.123 Z" />
                            </svg>
                        </p>
                        <div>
                            <input type="text" name="keywords" id="" placeholder="Search">
                            <input type="hidden" name="channelid" id="channelid" value="1,50,65" />
                        </div>
                    </div>
                </form>
            </div>

            <div class="navBox flexBetween">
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
            </div>

            <div class="footerBox flexBetween">
                <div class="left flexBetween">
                    <p>
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            width="16px" height="16px">
                            <path fill-rule="evenodd" fill="rgb(7, 49, 144)"
                                d="M15.690,14.239 C16.327,13.135 15.974,12.286 14.846,11.439 C13.520,10.442 12.224,9.771 11.292,10.845 C11.292,10.845 10.303,12.018 7.393,9.275 C4.008,6.065 5.429,4.927 5.429,4.927 C6.606,3.748 5.858,2.869 4.870,1.538 C3.883,0.209 2.886,-0.212 1.455,0.932 C-1.304,3.136 2.586,8.315 4.552,10.329 L4.552,10.329 C4.552,10.329 7.543,13.408 9.425,14.433 L10.431,14.994 C11.875,15.730 13.497,16.067 14.639,15.383 C14.639,15.383 15.189,15.100 15.690,14.239 Z" />
                        </svg>
                        <a href="tel:+86 021-54332841">13913252437</a>
                    </p>
                    <p>
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            width="16px" height="20px">
                            <path fill-rule="evenodd" fill="rgb(7, 49, 144)"
                                d="M2.477,14.113 C-0.599,11.067 -0.619,6.109 2.431,3.040 C2.446,3.024 2.461,3.009 2.477,2.993 C5.570,-0.078 10.586,-0.078 13.679,2.993 C16.755,6.039 16.775,10.997 13.725,14.067 C13.710,14.083 13.695,14.097 13.679,14.113 L8.078,19.673 L2.477,14.113 ZM8.078,10.973 C9.390,10.973 10.455,9.910 10.455,8.601 C10.456,7.290 9.392,6.227 8.079,6.227 C8.079,6.227 8.078,6.227 8.078,6.227 C6.765,6.227 5.702,7.290 5.702,8.601 C5.703,9.909 6.766,10.972 8.078,10.973 Z" />
                        </svg>
                        江苏省昆山市张浦镇新吴东街185号
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/P/nav.blade.php ENDPATH**/ ?>
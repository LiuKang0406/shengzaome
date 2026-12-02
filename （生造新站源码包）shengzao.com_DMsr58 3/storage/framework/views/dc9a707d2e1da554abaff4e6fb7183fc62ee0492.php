<!DOCTYPE html>
<html lang="<?php echo e($html_lang); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <?php
        $seo_title = 'Welding Equipment Manufacturer | Cold Welders & Spot Welders';
        $seo_site_name = 'Shengzao';
        $seo_keywords = 'welding equipment manufacturer, cold welding machine manufacturer, spot welder supplier, cold welder, laser welding machine, welding equipment supplier China';
        $seo_description = 'Shengzao is a welding equipment manufacturer in China since 2007, supplying cold welders, spot welders and laser welding machines at factory prices.';
        $seo_type = 'website';
    ?>
    <?php echo $__env->make('Home.Public.seo-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.Public.resouce', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <?php echo $__env->make('Home.Public.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- banner -->
    <div class="swiper swiperBanner" id="pc">
        <div class="swiper-wrapper swiper-wrapper-banner">
            <?php $__currentLoopData = $picture::banner($position = 'bannerpc', $row = '6',$sort='sort',$desc='asc'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="swiper-slide bannerLink" data-url="<?php echo e($item->link ?? '/'); ?>">
                <img src="<?php echo e($item->litpic); ?>" alt="<?php echo e(!empty($item->title) ? $item->title : 'Welding equipment manufacturer - Shengzao'); ?>">
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="swiper-pagination swiper-pagination-banner"></div>
        <div class="swiper-button-prev swiper-button-prev-banner"></div>
        <div class="swiper-button-next swiper-button-next-banner"></div>
    </div>

    <div class="swiper swiperBannerMob" id="mob">
        <div class="swiper-wrapper swiper-wrapper-banner-mob">
            <?php $__currentLoopData = $picture::banner($position = 'bannermob', $row = '6',$sort='sort',$desc='asc'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="swiper-slide bannerLink" data-url="<?php echo e($item->link ?? '/'); ?>">
                <img src="<?php echo e($item->litpic); ?>" alt="<?php echo e(!empty($item->title) ? $item->title : 'Welding equipment manufacturer - Shengzao'); ?>">
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="swiper-pagination swiper-pagination-banner-mob"></div>
        <div class="swiper-button-prev swiper-button-prev-banner-mob"></div>
        <div class="swiper-button-next swiper-button-next-banner-mob"></div>
    </div>

    <div class="gonggao">
        <div class="icon"><img src="/Static/Home/imgs/laba.png" alt=""> Announcements:</div>
        <div class="scroll">
            <?php $__currentLoopData = $article::arclist($cid = [26], $row = 5, $orderBy = 'id', $sortBy = 'desc', $flag = ''); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($item->arcurl); ?>"><em><?php echo e($item->title); ?></em>
                    <span>Posted: <?php echo e(date('m-d', strtotime($item->created_at))); ?></span><span>Views: <?php echo e($item->click); ?></span></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="titleTool">
        <div class="left">
            <strong>PRODUCTS CENTER</strong>
            <p>Products</p>
        </div>
        <div class="right">
            <a href="/chanpin">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>

    <div class="toolBar">
        <div class="liLinks proToollink">
            <?php $__currentLoopData = $category::soncolumn($tid = 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="/<?php echo e($item['controller']); ?>" <?php echo e($key == 0 ? 'class=active' : ''); ?>

                    data-controller="<?php echo e($item['controller']); ?>"><?php echo e($item['type_name']); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>


    <div class="productsList">
        <?php $__currentLoopData = $article::arclist($cid = [8], $row = 8, $orderBy = 'sort', $sortBy = 'asc', $flag = ''); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="productsLi" data-controller="<?php echo e($item->article_column->controller); ?>">
                <a href="<?php echo e($item->arcurl); ?>">
                    <img src="<?php echo e($item->litpic); ?>" alt="<?php echo e($item->title); ?>">
                </a>
                <dl>
                    <dt><a href="<?php echo e($item->arcurl); ?>"><?php echo e($item->title); ?></a></dt>
                    <dd>Model: <?php echo e($item->conf_data['arccfg_xinghao'] ?? '-'); ?></dd>
                </dl>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php $categoryIds = [11,14,7,12]; ?>
             <!--<?php $categoryIds = [7, 9, 10, 11, 12, 13, 14]; ?>-->
        <?php $__currentLoopData = $categoryIds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('Home.Public.productList', [
                'articles' => $article::arclist(
                    $cid = [$categoryId],
                    $row = 8,
                    $orderBy = 'sort',
                    $sortBy = 'asc',
                    $flag = ''),
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

   

    <div class="titleTool">
        <div class="left">
            <strong>WHY CHOOSE US</strong>
            <p>Why Choose Us?</p>
        </div>
        <div class="right">
            <a href="/wenhua">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>


    <div class="swiper swiper-advantage">
        <div class="swiper-wrapper swiper-wrapper-advantage">
            <?php $__currentLoopData = $picture::banner($position = 'advantage', $row = '10'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="swiper-slide">
                <a href="<?php echo e($item->link); ?>"><img src="<?php echo e($item->litpic); ?>" alt="<?php echo e($item->title); ?>"></a>
                <dl>
                    <dt><?php echo e($item->title); ?></dt>
                    <dd><?php echo e($item->description); ?></dd>
                </dl>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="swiper-button-prev swiper-button-prev-advantage"></div>
        <div class="swiper-button-next swiper-button-next-advantage"></div>
    </div>

    <div class="titleTool ">
        <div class="left">
            <strong>VIDEO CENTER</strong>
            <p>Video Center</p>
        </div>
        <div class="right">
            <a href="/videos">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>

    <div class="toolBar mb3">
        <div class="liLinks liLinksVidel">
            <?php $__currentLoopData = $category::soncolumn($tid = 16); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="/<?php echo e($item['controller']); ?>" <?php echo e($key == 0 ? 'class=active' : ''); ?>

                    data-id="<?php echo e($item['id']); ?>"
                    data-controller="<?php echo e($item['controller']); ?>"><?php echo e($item['type_name']); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="videoBox">
        <?php $__currentLoopData = $article::arclist($cid = [17], $row = 6, $orderBy = 'id', $sortBy = 'desc', $flag = ''); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="videoLi" data-controller="<?php echo e($item->article_column->controller); ?>">
                <a href="<?php echo e($item->arcurl); ?>">
                    <img src="<?php echo e($item->litpic); ?>" data-src="<?php echo e($item->litpic); ?>" class="lazy" alt="<?php echo e($item->title); ?>">
                    <div class="videoname"><?php echo e($item->title); ?></div>
                </a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php
            $categoryIds = [18, 19, 20, 21,33];
        ?>

        <?php $__currentLoopData = $categoryIds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('Home.Public.videosList', [
                'videos' => $article::arclist(
                    $cid = [$categoryId],
                    $row = 6,
                    $orderBy = 'id',
                    $sortBy = 'desc',
                    $flag = ''),
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="titleTool mrt0">
        <div class="left">
            <strong>Honor Credentials</strong>
            <p>Honor Credentials</p>
        </div>
        <div class="right">
            <a href="/rongyu">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>

    <div class="swiper-container swiper-honner">
        <div class="swiper-wrapper">
            <?php $__currentLoopData = $article::arclist($cid = [5], $row = 5, $orderBy = 'id', $sortBy = 'desc', $flag = ''); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="swiper-slide">
                    <img src="<?php echo e($item->litpic); ?>" alt="">
                    <div class="name"><?php echo e($item->title); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    
     <div class="titleTool mrt0">
        <div class="left">
            <h1>Welding Equipment Manufacturer in China</h1>
        </div>
        <div class="right">
            <a href="/about">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>

    <div class="aboutBox">
        <div class="left">
            <dl>
                <dt><?php echo e($company->company_name); ?></dt>
                <dd><?php echo $company->content; ?></dd>
            </dl>
            <?php echo $__env->make('Home.Public.inquiry-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="right">
            <img src="/Static/Home/imgs/about.jpg" class="aboutImg">
            <img src="/Static/Home/imgs/shebei.jpg" class="proImg">
            <div class="linksLists">
                <strong>Since 2007</strong>
                <a href="/wenhua">Company Culture</a>
                <a href="/rongyu">Honor Credentials</a>
                <a href="/oem">OEM Customization</a>
                <a href="/shouhou">Sales Service</a>
                <a href="/job">Join Us</a>
            </div>
        </div>
    </div>

    <div class="titleTool mrt0">
        <div class="left">
            <strong>NEWS</strong>
            <p>News</p>
        </div>
        <div class="right">
            <a href="/newscenter">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>

    <div class="toolBar mb3">
        <div class="liLinks liLinksNews">
            <?php $__currentLoopData = $category::soncolumn($tid = 22); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="/<?php echo e($item['controller']); ?>" <?php echo e($key == 0 ? 'class=active' : ''); ?>

                    data-id="<?php echo e($item['id']); ?>"
                    data-controller="<?php echo e($item['controller']); ?>"><?php echo e($item['type_name']); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="newsBox">
        <?php $__currentLoopData = $article::arclist($cid = [23], $row = 3, $orderBy = 'id', $sortBy = 'desc', $flag = ''); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="newsLi" data-controller="<?php echo e($item->article_column->controller); ?>">
                <a href="<?php echo e($item->arcurl); ?>"><img src="<?php echo e($item->litpic); ?>" alt="<?php echo e($item->title); ?>" data-src="<?php echo e($item->litpic); ?>" class="lazy"></a>
                <dl>
                    <dt><a href="<?php echo e($item->arcurl); ?>"><?php echo e($item->title); ?></a></dt>
                    <dd>Posted: <?php echo e(date('m-d', strtotime($item->created_at))); ?></dd>
                    <dd>Views: <?php echo e($item->click); ?></dd>
                </dl>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php
            $categoryIds = [24, 25, 26];
        ?>

        <?php $__currentLoopData = $categoryIds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('Home.Public.newsList', [
                'newsList' => $article::arclist(
                    $cid = [$categoryId],
                    $row = 3,
                    $orderBy = 'id',
                    $sortBy = 'desc',
                    $flag = ''),
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    
    <?php echo $__env->make('Home.Public.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.Public.footerjs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <script>
        var link=$('.bannerLink');
        link.click(function(){
            var link=$(this).attr('data-url');
            window.location=link;
        })
    
        function handleHoverEvent(linkSelector, containerSelector) {
            $(linkSelector).mouseenter(function() {
                // Remove active class from all links
                $(linkSelector).removeClass('active');
                // Add active class to current hover link
                $(this).addClass('active');
                var controllerValue = $(this).data('controller');

                // Hide all matching containers
                $(containerSelector).addClass('hidden');
                // Show containers matching current data-controller
                $(containerSelector + '[data-controller="' + controllerValue + '"]').removeClass('hidden');
            });
        }

        $(document).ready(function() {
            handleHoverEvent('.proToollink a', '.productsLi');
            handleHoverEvent('.liLinksVidel a', '.videoLi');
            handleHoverEvent('.liLinksNews a', '.newsLi');
        });

        $(document).ready(function() {
            function scrollUp() {
                var firstChild = $('.scroll a:first-child');
                var height = firstChild.outerHeight();
                firstChild.animate({
                    'margin-top': -height + 'px'
                }, 500, function() {
                    firstChild.detach().appendTo('.scroll').removeAttr('style');
                });
            }
            setInterval(scrollUp, 2000);
        });

        var swiper1 = new Swiper('.swiperBanner', {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
            },
            navigation: {
                nextEl: '.swiper-button-next-banner',
                prevEl: '.swiper-button-prev-banner',
            }
        });

        var swiper1 = new Swiper('.swiperBannerMob', {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination-banner-mob',
            },
            navigation: {
                nextEl: '.swiper-button-next-banner-mob',
                prevEl: '.swiper-button-prev-banner-mob',
            }
        });

        var swiper2;

        function initSwiper() {
            var screenWidth = window.innerWidth;
            if (screenWidth <= 768) {
                swiper2 = new Swiper(".swiper-advantage", {
                    slidesPerView: 2,
                    spaceBetween: 15,
                    navigation: {
                        nextEl: '.swiper-button-next-advantage',
                        prevEl: '.swiper-button-prev-advantage',
                    },
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    }
                });
            } else {
                swiper2 = new Swiper(".swiper-advantage", {
                    slidesPerView: 4,
                    spaceBetween: 15,
                    navigation: {
                        nextEl: '.swiper-button-next-advantage',
                        prevEl: '.swiper-button-prev-advantage',
                    },
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    }
                });
            }
        }
        initSwiper();
        window.addEventListener('resize', function() {
            if (swiper2) {
                swiper2.destroy();
            }
            initSwiper();
        });

        var swiper3 = new Swiper('.swiper-honner', {
            slidesPerView: 3,
            spaceBetween: 15,
            centeredSlides: true,
            loop: true,
            pagination: {
                el: '.swiper-pagination-honner',
                clickable: true,
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
        });
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/index.blade.php ENDPATH**/ ?>
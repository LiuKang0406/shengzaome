<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title><?php echo e($webset->web_title); ?></title>
    <meta name="keywords" content="<?php echo e($webset->web_keywords); ?>" />
    <meta name="description" content="<?php echo e($webset->web_description); ?>" />
    <?php echo $__env->make('Home.P.Resouce', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <?php echo $__env->make('Home.P.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- 内页banner模型 -->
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
    <section class="index_banner">
        <div class="banner">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <div class="swiper-slide swiper-slide1" data-title="联系我们">

                        <div class="img">
                            <div class="lpk_pc">
                                <img src="/Static/Home/images/banner.jpg" alt="">
                            </div>
                            <div class="lpk_phone">
                                <img src="/Static/Home/images/banner.jpg" alt="">
                            </div>
                        </div>

                        <div class="position">
                            <div class="w1520">
                                <div class="box">
                                    <h5>
                                        <p>CT GRANMITE OUAIIITY</p>
                                    </h5>
                                    <h6>专业大理石量具生产人家</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide swiper-slide2" data-title="企业资质">
                        <div class="img">
                            <div class="lpk_pc">
                                <img src="/Static/Home/images/banner.jpg" alt="">
                            </div>
                            <div class="lpk_phone">
                                <img src="/Static/Home/images/banner.jpg" alt="">
                            </div>
                        </div>
                        <div class="position">
                            <div class="w1520">
                                <div class="box">
                                    <h5>
                                        <p>每一处细节都展现着匠人的心血与技艺</p>
                                    </h5>
                                    <h6>大理石标准件，不仅是建筑装饰的完美之选，更是品味与品质的象征。</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide swiper-slide3" data-title="非标件">
                        <div class="img">
                            <div class="lpk_pc">
                                <img src="/Static/Home/images/banner.jpg" alt="">
                            </div>
                            <div class="lpk_phone">
                                <img src="/Static/Home/images/banner.jpg" alt="">
                            </div>
                        </div>
                        <div class="position">
                            <div class="w1520">
                                <div class="box">
                                    <h5>
                                        <p>从独特的形状到复杂的雕刻</p>
                                    </h5>
                                    <h6>大理石非标件展现了无限的可能性和创造力。它们不拘泥于传统</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="widgets">
            <div class="btn-area"></div>
        </div>

    </section>

    <section class="index_news index_news_1">
        <div class="w1520 p74 ">
            <div class="index_title wow animate__slideInUp">
                <div class="content0">
                    MARBLE STANDARD </div>
                <div class="content1 ">
                    大理石标准品 </div>
                <div class="content2">
                    <div class="index_link">
                        <a href="/standard"> <span>更多产品</span></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="w1520 p74_">
            <div class="box m58 wow animate__slideInUp">
                <div class="banner">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <?php $__currentLoopData = $article::arclist($cid = [4, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16], $row = 12, $orderBy = 'id', $sortBy = 'desc'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="swiper-slide">
                                    <a class="item" href="<?php echo e($item->arcurl); ?>">
                                        <div class="content0">
                                            <img src="<?php echo e($item->litpic == '' ? '/Static/Default/default.jpg' : $item->litpic); ?>"
                                                alt="">
                                        </div>
                                        <div class="content1">
                                            <div class="content2"><?php echo e(date('Y-m-d', strtotime($item->created_at))); ?></div>
                                            <div class="content3 ellipsis2"><?php echo e($item->title); ?> </div>
                                            <div class="content4 ellipsis2"><?php echo e($item->description); ?></div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
                <div class="controls flexBetween">
                    <div class="button prev">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            width="17.5px" height="24.5px">
                            <path fill-rule="evenodd" stroke="rgb(153, 153, 153)" stroke-width="3px"
                                stroke-linecap="butt" stroke-linejoin="miter" opacity="0.502" fill="none"
                                d="M14.428,3.692 L6.620,11.500 L14.428,19.308 " />
                        </svg>
                    </div>
                    <div class="prog">
                        <div class="progressbar progressbar1"></div>
                    </div>
                    <div class="button next">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            width="17.5px" height="25.5px">
                            <path fill-rule="evenodd" stroke="rgb(153, 153, 153)" stroke-width="3px"
                                stroke-linecap="butt" stroke-linejoin="miter" opacity="0.502" fill="none"
                                d="M2.589,19.461 L10.192,11.453 L2.184,3.851 " />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="index_news index_news2">
        <div class="w1520 p74 ">
            <div class="index_title wow animate__slideInUp">
                <div class="content0">
                    Customized products </div>
                <div class="content1 ">
                    花岗石精密结构件 </div>
                <div class="content2">
                    <div class="index_link">
                        <a href="/nonstandard"> <span>更多产品</span></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="w1520 p74_">
            <div class="box m58 wow animate__slideInUp">
                <div class="banner">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <?php $__currentLoopData = $article::arclist($cid = [5], $row = 12, $orderBy = 'id', $sortBy = 'desc'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="swiper-slide">
                                    <a class="item" href="<?php echo e($item->arcurl); ?>">
                                        <div class="content0">
                                            <img src="<?php echo e($item->litpic == '' ? '/Static/Default/default.jpg' : $item->litpic); ?>"
                                                alt="">
                                        </div>
                                        <div class="content1">
                                            <div class="content2"><?php echo e(date('Y-m-d', strtotime($item->created_at))); ?>

                                            </div>
                                            <div class="content3 ellipsis2"><?php echo e($item->title); ?> </div>
                                            <div class="content4 ellipsis2"><?php echo e($item->description); ?></div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>
                    </div>
                </div>
                <div class="controls flexBetween">
                    <div class="button prev">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            width="17.5px" height="24.5px">
                            <path fill-rule="evenodd" stroke="rgb(153, 153, 153)" stroke-width="3px"
                                stroke-linecap="butt" stroke-linejoin="miter" opacity="0.502" fill="none"
                                d="M14.428,3.692 L6.620,11.500 L14.428,19.308 " />
                        </svg>
                    </div>
                    <div class="prog">
                        <div class="progressbar progressbar2"></div>
                    </div>
                    <div class="button next">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            width="17.5px" height="25.5px">
                            <path fill-rule="evenodd" stroke="rgb(153, 153, 153)" stroke-width="3px"
                                stroke-linecap="butt" stroke-linejoin="miter" opacity="0.502" fill="none"
                                d="M2.589,19.461 L10.192,11.453 L2.184,3.851 " />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <video class="audio1x" muted="" autoplay="" x5-playsinline="true" webkit-playsinline="true"
        x-webkit-airplay="true" playsinline="true" x5-video-player-type="h5" x5-video-orientation-type="h5"
        x5-video-player-fullscreen="true" preload="auto" x5-video-orientation="portrait">
        <source src="/Static/Home/images/1080.mp4" type="video/mp4">
    </video>


    <div class="l-container" id="l-container">
        <div class="l-block" id="block2">
            <span class="l-block-item" id="block2-item">
                <img src="/Static/Home/images/dws.svg">
            </span>
            <video class="audio2x" muted="" autoplay="" x5-playsinline="true" webkit-playsinline="true"
                x-webkit-airplay="true" playsinline="true" x5-video-player-type="h5" x5-video-orientation-type="h5"
                x5-video-player-fullscreen="true" preload="auto" x5-video-orientation="portrait">
                <source src="/Static/Home/images/1080.mp4" type="video/mp4">
            </video>
        </div>

    </div>
    <script>
        window.onbeforeunload = function() {
            window.scrollTo(0, 0);
        }

        const controller = new ScrollMagic.Controller();
        const item = document.querySelector("#block2-item");
        new ScrollMagic.Scene({
            triggerElement: "#block2",
            duration: 2500,
            triggerHook: "onLeave",
            reverse: true,
            offset: 0,
            duration: 2700
        }).on("progress", function(event) {
            const scale = 1 + 7.5 * event.progress;
            const opacity = 1 - event.progress;
            TweenMax.set(item, {
                scale,
                opacity
            });
        }).setPin("#block2").addTo(controller);



        const $element = $('#l-container');
        let lastScrollTop = 0;
        $(window).scroll(function() {
            const elementTop = $element.offset().top;
            const elementHeight = $element.outerHeight();
            const scrollTop = $(window).scrollTop();
            const windowHeight = $(window).height();
            const visibleDistance = elementTop - scrollTop - windowHeight;
            if (visibleDistance < 0 && visibleDistance > -elementHeight) {
                if (scrollTop > lastScrollTop) {
                    $('#block2-item').removeClass('op1');
                } else if (scrollTop < lastScrollTop) {
                    if (visibleDistance > -3523.125) {
                        $('#block2-item').addClass('op1');
                    }
                }
            } else {
                $('#block2-item').removeClass('op1');
            }
            lastScrollTop = scrollTop;
        });
    </script>


    <section class="index_equipment bg p74_">
        <div class="w1520 p74">
            <div class="index_title wow animate__slideInUp">
                <div class="content0">Our Products</div>
                <div class="content1">卓越品质 值得信赖</div>
            </div>
        </div>
        <div class="box m58 p74_">
            <div class="list flexBetween">
                <div class="item wow animate__slideInUp">
                    <a href="/process">
                        <div class="img"><img src="/Static/Home/images/dsl_1.jpg" alt="762*555"> </div>
                        <div class="position">
                            <div class="content0">
                                Marble processing process </div>
                            <div class="content1">
                                大理石加工过程 </div>
                            <div class="content2">
                                <div class="content3">
                                    在大理石的世界里，每一块石料都是自然的杰作，经过工匠们的巧手雕琢，揭开它们的真实面貌。切割、打磨、雕刻，每一个步骤都是艺术与技艺的完美结合。 </div>
                            </div>
                        </div>
                        <div class="icon"><img src="/Static/Home/images/d708a411a5ee0ac16745ec923c779ce1.png"
                                alt="762*555"></div>
                    </a>
                </div>
                <div class="item wow animate__slideInUp">
                    <a href="/standard">
                        <div class="img"><img src="/Static/Home/images/dsl_2.jpg" alt="762*555"> </div>
                        <div class="position">
                            <div class="content0">
                                Standard parts </div>
                            <div class="content1">
                                标准件 </div>
                            <div class="content2">
                                <div class="content3">
                                    经典之选，品质之选。每一块标准件都是精心挑选的大理石材料，经过精湛工艺打造而成。无论是优雅的线条还是华丽的雕花，每一处细节都展现着匠人的心血与技艺。</div>
                            </div>

                        </div>
                        <div class="icon"><img src="/Static/Home/images/f588ffa6d3d47940fec8b8407cfc685a.png"
                                alt="762*555"></div>
                    </a>
                </div>
                <div class="item wow animate__slideInUp">
                    <a href="/nonstandard">
                        <div class="img"><img src="/Static/Home/images/dsl_3.jpg" alt="762*555"> </div>
                        <div class="position">
                            <div class="content0">
                                Non standard marble parts </div>
                            <div class="content1">
                                大理石非标件 </div>
                            <div class="content2">
                                <div class="content3">创意的独舞，个性的张扬。每一块非标件都是独一无二的艺术品，蕴含着设计师的灵感和工匠的智慧。</div>
                            </div>

                        </div>
                        <div class="icon"><img src="/Static/Home/images/db25e22a48ae4152a14e6e5987a3090b.png"
                                alt="762*555"></div>
                    </a>
                </div>
                <div class="item wow animate__slideInUp">
                    <a href="/equipment">
                        <div class="img"><img src="/Static/Home/images/dsl_4.jpg" alt="762*555"> </div>
                        <div class="position">
                            <div class="content0">
                                Processing equipment and raw materials </div>
                            <div class="content1">
                                加工设备及原材 </div>
                            <div class="content2">
                                <div class="content3">
                                    现代工艺的精髓，质量的保证。先进的数控切割机、磨边机、雕刻机等设备，为大理石加工提供了高效、精准的工具。
                                </div>
                            </div>
                        </div>
                        <div class="icon"><img src="/Static/Home/images/ce3fee3c4d825d12733941f85c4ef403.png"
                                alt="762*555"></div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="index_about" id="footer_number">
        <div class="img">
            <img src="/Static/Home/images/footerbanner.jpg" alt="">
        </div>
        <div class="w1520">
            <div class="box">
                <div class="index_title wow animate__slideInUp">
                    <div class="content0">
                        Company introduction </div>
                    <div class="content1">
                        公司愿景 <br>愿以各界朋友精诚合作，共同发展 </div>
                </div>
                <div class="info wow animate__slideInUp">专业，稳定，高效作为公司经营理念，始终坚持“重视质量，客户至上”的原则，以客户满意为宗旨，公司自创立以来积极开拓
                    创新，以质量求生存，以服务赢得用户，以管理求效益，愿以各界朋友精诚合作，共同发展。</div>
                <div class="link wow animate__slideInUp">
                    <div class="index_link">
                        <a href="/aboutst"> <span>了解我们</span></a>
                    </div>
                </div>
                <div class="big_data flexBetween">
                    <div class="ite  wow animate__slideInUp">
                        <div class="top"> <span class="counter">16</span> <span>年</span> </div>
                        <div class="bot">经验丰富</div>
                    </div>
                    <p></p>
                    <div class="ite  wow animate__slideInUp">
                        <div class="top"> <span class="counter">20000</span>m² </div>
                        <div class="bot">货源充足 </div>
                    </div>
                    <p></p>
                    <div class="ite  wow animate__slideInUp">
                        <div class="top"> <span>￥</span> </div>
                        <div class="bot">薄利多销</div>
                    </div>
                    <p></p>
                    <div class="ite wow animate__slideInUp">
                        <div class="top"> <span class="counter">1000</span> <span>套</span> </div>
                        <div class="bot">发货快速</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php echo $__env->make('Home.P.Footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>


<script>
    $('.counter').countUp();

    var index_banner = new Swiper('.index_banner .banner .swiper-container', {
        autoplay: {
            delay: 12000,
            waitForTransition: false,
            disableOnInteraction: false
        },
        effect: 'fade',
        speed: 800,
        watchSlidesProgress: true,
        pagination: {
            el: ".index_banner .widgets .btn-area",
            clickable: true,
            renderBullet: function(index, className) {
                const title = $('.index_banner .banner .swiper-slide').eq(index + 0).attr('data-title')
                return ` `
            }
        },
        on: {
            init: function() {},
            slideChange: function() {
                var delay = this.params.autoplay.delay;
                delay = delay / 1000;
                $('.widgets .swiper-pagination-bullet').removeClass('play');
                $('.widgets .swiper-pagination-bullet-active').addClass('play');
                $('.widgets .btn-area .bullet_outer .liner').css({
                    "transition": 0 + 's linear',
                    "width": '0%'
                })
                $('.widgets .btn-area .play .bullet_outer .liner').css({
                    "transition": delay + 's linear',
                    "width": '100%'
                })
            },
            slideChangeTransitionEnd: function() {

            },
        }
    });


    $(window).scroll(function() {
        var topS = $(window).scrollTop();
        if (topS > 100) {
            $('.index_header').addClass('active');
        } else {
            $('.index_header').removeClass('active');
        }
    });
</script>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/index.blade.php ENDPATH**/ ?>
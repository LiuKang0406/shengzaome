<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=0">
    <title><?php echo e($webset->web_title); ?></title>
    <meta name="keywords" content="<?php echo e($webset->web_keywords); ?>"/>
    <meta name="description" content="<?php echo e($webset->web_description); ?>"/>
    <?php echo $__env->make('Home.public.stylejs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <?php echo $__env->make('Home.public.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div id="banner">
        <div class="swiper-container swiper-container-banner">
            <div class="swiper-wrapper">
                <?php $__currentLoopData = $picture::banner($position='bannerpc',$row="3"); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide">
                        <a href="<?php echo e($item->link); ?>">
                            <img src="<?php echo e($item->litpic); ?>" alt="<?php echo e($item->title); ?>" width="100%" loading="lazy">
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>

    <section id="boxhot">
        <div class="left">
            <dl>
                <dt>热门业务</dt>
                <dd>BUSSINESS CENTER</dd>
            </dl>
            <ul>
                <li><a href="/yewuchanpin/2.html">婚姻家庭</a></li>
                <li><a href="/yewuchanpin/7.html">合同纠纷</a></li>
                <li><a href="/yewuchanpin/11.html">拆迁安置</a></li>
                <li><a href="/yewuchanpin/6.html">刑事辩护</a></li>
                <li><a href="/yewuchanpin/3.html">交通事故</a></li>
                <li><a href="/yewuchanpin/5.html">债权债务</a></li>
                <li><a href="/yewuchanpin/7.html">合同纠纷</a></li>
                <li><a href="/yewuchanpin/8.html">房产纠纷</a></li>
            </ul>
            <strong><span class="iconfont icon-dianhua1"></span><em><?php echo e($company->company_tel); ?></em></strong>
        </div>
        <div class="right">
            <?php $__currentLoopData = $article::arclist($cid=[3],$row=6,$orderBy="id",$sortBy="desc"); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="libox">
                    <a href="<?php echo e($item->arcurl); ?>" class="img">
                        <img src="<?php echo e($item->litpic==''?'/Static/Default/default.jpg':$item->litpic); ?>" alt="<?php echo e($item->title); ?>">
                    </a>
                    <dl>
                        <dt><a href="<?php echo e($item->arcurl); ?>"><?php echo e($item->title); ?></a></dt>
                        <dd><a href="<?php echo e($item->arcurl); ?>">查看详情</a></dd>
                    </dl>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <section class="secondbanner">
        <div class="tbox">
        </div>
        <dl>
            <dt>专业服务 <span>真正的一站式服务</span> </dt>
            <dd>我们期待与您的合作 7*24小时,客服电话 <?php echo e($company->company_tel); ?></dd>
        </dl>
    </section>

    <!--<section class="avantages">-->
    <!--    <h2>-->
    <!--        <dl>-->
    <!--            <dt>我们的优势</dt>-->
    <!--            <dd>WE HAVE THE ADVANTAGE OF</dd>-->
    <!--        </dl>-->
    <!--    </h2>-->

    <!--    <div class="avantagebox">-->
    <!--        <?php $__currentLoopData = $picture::banner($position='advantage',$row="4"); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>-->
    <!--            <dl>-->
    <!--                <dt><?php echo e($item->title); ?></dt>-->
    <!--                <dd class="pinfo"><?php echo e($item->description); ?></dd>-->
    <!--                <dd class="pimg"><img src="<?php echo e($item->litpic); ?>" alt="<?php echo e($item->title); ?>" loading="lazy"></dd>-->
    <!--            </dl>-->
    <!--        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
    <!--    </div>-->

    <!--    <div class="more">-->
    <!--        <a href="/guanyuwomen">查看更多</a>-->
    <!--    </div>-->
    <!--</section>-->

    <section class="about">
        <div class="abtitle">
            <h4>关于<?php echo e($company->company_name); ?></h4>
            <p>用心服务好每一个客户，争取每一次好评</p>
        </div>

        <div class="infobox">
            <div class="left">
                <img src="/Static/Home/imgs/company.jpg" alt="" loading="lazy">
            </div>
            <div class="right"><?php echo $company->content; ?></div>
        </div>
    </section>

    <section class="news">
        <div class="title">
            <dl>
                <dt>新闻中心</dt>
                <dd>NEWS CENTER</dd>
            </dl>
        </div>
        <div class="askbox">
            <div class="box">
                <a href="/gongsixinwen" class="img">
                    <span>业内新闻</span>
                    <img src="/Static/Home/imgs/a1.jpg" alt="" loading="lazy">
                </a>
                <ul>
                    <?php $__currentLoopData = $article::arclist($cid=[1],$row=5,$orderBy="id",$sortBy="desc"); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="title">
                        <a href="<?php echo e($item->arcurl); ?>"><?php echo e($item->title); ?></a>
                        <div class="info">发布：<?php echo e(date('Y-m-d',strtotime($item->created_at))); ?> 点击：<?php echo e($item->click); ?>次</div>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <div class="box">
                <a href="/hynews" class="img">
                    <span>法律知识</span>
                    <img src="/Static/Home/imgs/a2.jpg" alt="" loading="lazy">
                </a>
                <ul>
                    <?php $__currentLoopData = $article::arclist($cid=[2],$row=5,$orderBy="id",$sortBy="desc"); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="title">
                        <a href="<?php echo e($item->arcurl); ?>"><?php echo e($item->title); ?></a>
                        <div class="info">发布：<?php echo e(date('Y-m-d',strtotime($item->created_at))); ?> 点击：<?php echo e($item->click); ?>次</div>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <div class="box">
                <a href="/hywenda" class="img">
                    <span>行业问答</span>
                    <img src="/Static/Home/imgs/a3.jpg" alt="" loading="lazy">
                </a>
                <ul>
                    <?php $__currentLoopData = $article::arclist($cid=[6],$row=5,$orderBy="id",$sortBy="desc"); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="title">
                        <a href="<?php echo e($item->arcurl); ?>"><?php echo e($item->title); ?></a>
                        <div class="info">发布：<?php echo e(date('Y-m-d',strtotime($item->created_at))); ?> 点击：<?php echo e($item->click); ?>次</div>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </section>

    <?php echo $__env->make('Home.public.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="flinks">
        <div class="center">
            友情链接：<?php $__currentLoopData = $friendlinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <a href="<?php echo e($item->url); ?>" target="_blank"><?php echo e($item->link_name); ?></a>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <script>
        var swiper1 = new Swiper('.swiper-container-banner', {
            autoplay: {
                delay: 5000,
                stopOnLastSlide: false,
                disableOnInteraction: true,
            },

            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            }
        });

    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/backUP/index.blade.php ENDPATH**/ ?>
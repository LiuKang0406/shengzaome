<!DOCTYPE html>
<html lang="<?php echo e($html_lang); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <?php
        $seo_title = $article->title . ' | ' . ($category->type_name ?? '');
        $seo_keywords = $article->keywords ?? $category->keywords ?? '';
        $seo_description = $article->description ?? ($article->title ?? '');
        $seo_type = 'article';
        $seo_image = !empty($article->litpic) ? url($article->litpic) : ($baseUrl ?? 'https://shengzaome.com') . '/Static/Home/imgs/logo.png';
    ?>
    <?php echo $__env->make('Home.Public.seo-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.Public.resouce', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <?php echo $__env->make('Home.Public.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="container">
        <div class="row">
            <div class="left">
                <?php echo $__env->make('Home.Public.left', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="right">
                <?php echo $__env->make('Home.Public.breadmenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="articleArticle">
                    <h1 class="articleTitle"><?php echo e($article->title); ?></h1>
                    <div class="salesActions">
                        <a class="btnQuote" href="#inquiry">Get a Quote</a>
                        <a class="btnWa" href="https://wa.me/<?php echo e($company->whatsapp_number ?? '8618103718582'); ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
                        <?php
                            $manualLink = trim((string) ($article->conf_data['arccfg_manual'] ?? ''));
                            if ($manualLink !== '' && !preg_match('#^https?://#i', $manualLink) && strpos($manualLink, '/') !== 0) {
                                $manualLink = '/' . $manualLink;
                            }
                        ?>
                        <?php if($manualLink !== ''): ?>
                        <a class="btnManual" href="<?php echo e($manualLink); ?>" target="_blank" rel="noopener">Download Manual</a>
                        <?php endif; ?>
                        <span>Reply within 12 hours · Factory direct price</span>
                    </div>
                    <div class="articleSwiper">
                        <div class="leftMain">
                            <div class="swiper-container">
                                <div class="swiper-wrapper">
                                    <?php if(isset($article->conf_data['arccfg_piclist']) && $article->conf_data['arccfg_piclist']!=""): ?>
                                        <?php $__currentLoopData = explode('|', $article->conf_data['arccfg_piclist']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="swiper-slide" style="background-image:url(<?php echo e($item); ?>)"></div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                  
                                        <div class="swiper-slide" style="background-image:url(<?php echo e($article->litpic); ?>)"></div>
                                    <?php endif; ?>
                                </div>
                                <div class="swiper-pagination"></div>
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>
                        </div>
                        <div class="rightInfo">
                            <ul>
                                <li>Model: <small><?php echo e($article->conf_data['arccfg_xinghao'] ?? '-'); ?></small></li>
                                <li>Operation：<small onclick="history.back()">Back</small></li>
                            </ul>
                        </div>
                    </div>
                    <?php
                        $paramMap = [
                            'Power' => 'arccfg_power',
                            'Purpose' => 'arccfg_purpose',
                            'Features' => 'arccfg_features',
                            'Working Range' => 'arccfg_workingrange',
                            'Warranty' => 'arccfg_warranty',
                        ];
                        $params = [];
                        foreach ($paramMap as $paramLabel => $paramKey) {
                            $paramValue = trim((string) ($article->conf_data[$paramKey] ?? ''));
                            if ($paramValue !== '') {
                                $params[$paramLabel] = $paramValue;
                            }
                        }
                    ?>
                    <?php if(count($params)): ?>
                    <div class="paramBlock">
                        <h2>Specifications</h2>
                        <table class="paramTable">
                            <?php $__currentLoopData = $params; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paramLabel => $paramValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <th><?php echo e($paramLabel); ?></th>
                                <td><?php echo nl2br(e($paramValue)); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </table>
                    </div>
                    <?php endif; ?>
                    <div class="atoptitle">
                        <strong>Introduction</strong>
                    </div>
                    <article class="articlePro"><?php echo $article->content; ?></article>
                    <?php if(isset($relatedManuals) && $relatedManuals->count()): ?>
                    <div class="relatedManuals">
                        <h2>Manuals &amp; Downloads</h2>
                        <ul>
                            <?php $__currentLoopData = $relatedManuals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manualItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a class="mName" href="<?php echo e($manualItem->arcurl); ?>"><?php echo e($manualItem->title); ?></a>
                                <?php if(!empty($manualItem->conf_data['arccfg_manual'])): ?>
                                <a class="mBtn" href="<?php echo e($manualItem->conf_data['arccfg_manual']); ?>" target="_blank" rel="noopener">Download PDF</a>
                                <?php endif; ?>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    <?php
                        $waNumber = $company->whatsapp_number ?? '8618103718582';
                        $waText = rawurlencode('Inquiry Source: ' . url()->current());
                    ?>
                    <div class="zxLink">
                        <a href="https://wa.me/<?php echo e($waNumber); ?>?text=<?php echo e($waText); ?>" target="_blank" rel="noopener">Contact Us</a>
                        <a class="msgLink" href="#inquiry">Get a Quote</a>
                        <p>24/7 Free Hotline <?php echo e($company->company_400); ?></p>
                    </div>

                    <div class="salesTrust">
                        <span>Factory Direct Price</span>
                        <span>Reply within 12 Hours</span>
                        <span>Worldwide Shipping</span>
                        <span>Technical Support</span>
                    </div>

                    <div class="inquiryBlock" id="inquiry">
                        <h2>Get a Quote</h2>
                        <p class="inquirySub">Tell us your workpiece, material and thickness. Our engineer will reply within 12 hours.</p>
                        <?php echo $__env->make('Home.Public.inquiry-form', ['inquiryModel' => $article->conf_data['arccfg_xinghao'] ?? '', 'inquiryHideTitle' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>

                    <?php if(isset($related) && count($related)): ?>
                    <div class="relatedBlock">
                        <h2>Related Models</h2>
                        <div class="relatedList">
                            <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ritem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a class="relatedLi" href="<?php echo e($ritem->arcurl); ?>">
                                <div class="relatedImg"><img src="<?php echo e($ritem->litpic); ?>" alt="<?php echo e($ritem->title); ?>"></div>
                                <strong><?php echo e($ritem->title); ?></strong>
                                <em><?php echo e($ritem->conf_data['arccfg_xinghao'] ?? ''); ?></em>
                            </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="prevNext">
                    <ul>
                        <?php echo $article::prev($article->id,$category->id); ?>

                        <?php echo $article::next($article->id,$category->id); ?>

                    </ul>
                </div>

            </div>
        </div>
    </div>
    <?php echo $__env->make('Home.Public.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.Public.footerjs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <script>
        var swiper = new Swiper('.swiper-container', {
            effect: 'flip',
            grabCursor: true,
            pagination: {
                el: '.swiper-pagination',
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/image-article.blade.php ENDPATH**/ ?>
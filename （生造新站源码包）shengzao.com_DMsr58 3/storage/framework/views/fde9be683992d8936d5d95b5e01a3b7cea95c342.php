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

                <?php
                    $manualFile = trim((string) ($article->conf_data['arccfg_manual'] ?? ''));
                    if ($manualFile !== '' && !preg_match('#^https?://#i', $manualFile) && strpos($manualFile, '/') !== 0) {
                        $manualFile = '/' . $manualFile;
                    }
                    $waNumber = $company->whatsapp_number ?? '8618103718582';
                    $waText = rawurlencode('Inquiry Source: ' . url()->current());
                ?>

                <div class="articleArticle manualArticle">
                    <h1><?php echo e($article->title); ?></h1>
                    <div class="info">
                        <small>Published: <time datetime="<?php echo e($article->created_at->toIso8601String()); ?>"><?php echo e(date('Y-m-d',strtotime($article->created_at))); ?></time></small>
                        <small class="back" onclick="history.back()">Back</small>
                    </div>

                    <?php if($manualFile !== ''): ?>
                    <div class="manualDownload">
                        <div class="manualType">PDF</div>
                        <div class="manualMeta">
                            <strong><?php echo e($article->title); ?></strong>
                            <small>English edition · Free download · No registration required</small>
                        </div>
                        <a class="manualBtn" href="<?php echo e($manualFile); ?>" target="_blank" rel="noopener">Download Manual</a>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($article->description)): ?>
                    <div class="desc">Summary: <?php echo e($article->description); ?></div>
                    <?php endif; ?>

                    <?php
                        $applicableModels = array_values(array_filter(array_map('trim', explode(',', (string) ($article->conf_data['arccfg_models'] ?? '')))));
                    ?>
                    <?php if(count($applicableModels)): ?>
                    <div class="manualModels">
                        <span>Applicable models:</span>
                        <strong><?php echo e(implode(' · ', $applicableModels)); ?></strong>
                    </div>
                    <?php endif; ?>

                    <?php if(isset($relatedProducts) && $relatedProducts->count()): ?>
                    <div class="relatedProducts">
                        <h2>Products covered by this manual</h2>
                        <div class="rpList">
                            <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $productItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a class="rpItem" href="<?php echo e($productItem->arcurl); ?>">
                                <?php if(!empty($productItem->litpic)): ?>
                                <img src="<?php echo e($productItem->litpic); ?>" alt="<?php echo e($productItem->title); ?>">
                                <?php endif; ?>
                                <span><?php echo e($productItem->title); ?></span>
                            </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <article><?php echo $article->content; ?></article>

                    <div class="manualHelp">
                        <strong>Can't find the manual for your model?</strong>
                        <p>Tell us the model number and our engineers will send the correct manual within 12 hours.</p>
                        <div class="manualHelpLinks">
                            <a class="manualWa" href="https://wa.me/<?php echo e($waNumber); ?>?text=<?php echo e($waText); ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
                            <a class="manualQuote" href="/message" target="_blank">Get a Quote</a>
                        </div>
                    </div>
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

</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/manual-article.blade.php ENDPATH**/ ?>
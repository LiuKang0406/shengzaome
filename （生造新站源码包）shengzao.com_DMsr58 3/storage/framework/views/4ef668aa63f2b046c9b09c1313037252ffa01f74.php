<!DOCTYPE html>
<html lang="<?php echo e($html_lang ?? 'en'); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <title>Thank You - Inquiry Received | Shengzao</title>
    <meta name="robots" content="noindex, nofollow" />
    <meta name="description" content="Thank you for contacting Shengzao. Our sales engineers will reply within 12 hours." />
    <?php echo $__env->make('Home.Public.resouce', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <?php echo $__env->make('Home.Public.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="thankYou">
        <div class="tyBox">
            <div class="tyIcon">&#10003;</div>
            <h1>Thank You!</h1>
            <p class="tyMsg">Your inquiry has been received. Our sales engineers will reply within 12 hours (Mon&ndash;Sat).</p>
            <p class="tyHint">Need an answer sooner? Message us directly on WhatsApp.</p>
            <div class="tyLinks">
                <a class="tyWa" href="https://wa.me/<?php echo e($company->whatsapp_number ?? '8618103718582'); ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
                <a class="tyHome" href="/">Back to Home</a>
            </div>
            <ul class="tyNext">
                <li><a href="/jingmilenghanji">Browse Products</a></li>
                <li><a href="/manuals">Download Manuals</a></li>
                <li><a href="/videos">Watch Videos</a></li>
            </ul>
        </div>
    </div>

    <?php echo $__env->make('Home.Public.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.Public.footerjs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Google Ads 转化统计：在下方粘贴 Google Ads 提供的 AW- 转化代码（gtag 已加载时自动上报 generate_lead） -->
    <script>
        if (typeof gtag === 'function') {
            gtag('event', 'generate_lead', {
                'event_category': 'inquiry',
                'event_label': 'Contact Form - Thank You'
            });
        }
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/thank-you.blade.php ENDPATH**/ ?>
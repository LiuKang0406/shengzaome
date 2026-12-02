<?php
    $ctaModel = isset($ctaModel) && $ctaModel !== '' ? '?model=' . urlencode($ctaModel) : '';
?>
<div class="listCta">
    <div class="listCtaText">
        <strong>Can't find the right model?</strong>
        <span>Send us your workpiece, material and thickness — our engineer will recommend the right machine and send you a quotation within 12 hours.</span>
    </div>
    <a class="listCtaBtn" href="/message<?php echo e($ctaModel); ?>">Get a Quote</a>
</div>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/Public/list-cta.blade.php ENDPATH**/ ?>
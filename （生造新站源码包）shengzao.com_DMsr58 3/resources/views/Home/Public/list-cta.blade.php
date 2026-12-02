@php
    $ctaModel = isset($ctaModel) && $ctaModel !== '' ? '?model=' . urlencode($ctaModel) : '';
@endphp
<div class="listCta">
    <div class="listCtaText">
        <strong>Can't find the right model?</strong>
        <span>Send us your workpiece, material and thickness — our engineer will recommend the right machine and send you a quotation within 12 hours.</span>
    </div>
    <a class="listCtaBtn" href="/message{{ $ctaModel }}">Get a Quote</a>
</div>

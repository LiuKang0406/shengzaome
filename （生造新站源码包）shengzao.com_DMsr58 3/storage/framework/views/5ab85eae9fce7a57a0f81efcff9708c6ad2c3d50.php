<!-- WhatsApp + WeChat + Back to Top Plugin -->
<style>
    @media  only screen and (max-device-width:1024px){#_kefu{display:none}}@media  only screen and (min-device-width:1025px){#_kefu{width:135px;position:fixed;z-index:999999;right:5px;top:35%;border-radius:3px;border:1px solid #ddd;border-top:2px solid #25D366;box-shadow:0 0 7px #999;background-color:#fff}#_kefu>._wa{padding:5px 10px;border-bottom:1px solid #ddd;background-image:linear-gradient(to top,#e8f5e9 0,white 100%)}#_kefu>._wa:hover{background-image:linear-gradient(-60deg,#25D366 0,#128C7E 100%)}#_kefu>._wa:hover a{color:#fff}#_kefu>._wa a{display:flex;align-items:center;justify-content:center;font-size:12px;color:#333}#_kefu>._wa img{width:22px;height:22px;margin-right:5px}#_kefu>._wx{padding:10px;border-bottom:1px solid #ddd}#_kefu>._wx img{width:100%;display:block;border-radius:2px}#_kefu>._wx ._tip{padding-top:5px;font-size:12px;color:#666;text-align:center}#_kefu>._top{cursor:pointer;padding:5px 0;display:flex;color:#fff;align-items:center;justify-content:center;background-color:#25D366;font-size:12px;border-radius:0 0 3px 3px;transition:all 300ms;opacity:.75}#_kefu>._top:hover{opacity:1}}
</style>
<div id="_kefu">
    <div class='_wa'>
        <a href="https://wa.me/<?php echo e($company->whatsapp_number ?? '8617600380406'); ?>" target="_blank" rel='nofollow'>
            <img src="/Static/Plugins/kefu/wa.svg" alt=""> WhatsApp Chat
        </a>
    </div>
    <div class='_wx'>
        <img src="<?php echo e($company->whatsapp_qr_path ?? '/Static/Home/imgs/whatsapp-qr.jpg'); ?>" alt="WhatsApp QR Code">
        <div class="_tip">WhatsApp - Scan to Chat</div>
    </div>
    <div class="_top">Back to Top</div>
</div>
<script>
    $(function () {
        $("._top").on('click', function () {
            $("html,body").animate({ scrollTop: 0 }, 300);
        });
    });
</script>
<!-- WhatsApp + WeChat Plugin -->
<?php /**PATH /Users/liukang/Desktop/英文官网/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/WebPlugins/kefu.blade.php ENDPATH**/ ?>
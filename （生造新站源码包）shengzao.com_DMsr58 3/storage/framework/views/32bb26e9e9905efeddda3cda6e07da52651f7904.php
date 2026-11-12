<script src="/Static/Home/swiper/js/swiper.min.js"></script>
<script src="/Static/Home/js/jquery-2.2.4.min.js"></script>
<script>
    var swiper = new Swiper('.swiper-container-left', {
        slidesPerView: 1,
        spaceBetween: 0,
        slidesPerGroup: 1,
        loop: true,
        effect: 'flip',
        loopFillGroupWithBlank: true,
        pagination: {
            el: '.swiper-pagination-left',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next-left',
            prevEl: '.swiper-button-prev-left',
        },
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
    });
</script>


<script>
    $('.copy-wechat').click(function() {
        var wechatID = $(this).data('wechat');
        var $temp = $("<textarea>");
        $("body").append($temp);
        $temp.val(wechatID).select();
        document.execCommand("copy");
        $temp.remove();
        alert("WeChat ID copied: " + wechatID + ". Please add this contact in WeChat");
    });

    $('.bohao').click(function() {
        var phoneNumber = $(this).data('tel');
        window.location.href = 'tel:' + phoneNumber;
    });
</script>

<script>
        $(document).ready(function() {
            $(window).on('scroll', function() {
                $('.lazy').each(function() {
                    if ($(this).offset().top < $(window).scrollTop() + $(window).height()) {
                        $(this).attr('src', $(this).data('src'));
                        $(this).removeClass('lazy');
                    }
                });
            });
            $(window).trigger('scroll');
        });
    </script>
<?php /**PATH /Users/liukang/Desktop/英文官网/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/Public/footerjs.blade.php ENDPATH**/ ?>
<?php
    $inquiryModel = isset($inquiryModel) && $inquiryModel !== '' ? $inquiryModel : (string) request()->query('model', '');
?>
<form id="inquiryForm" class="inquiryForm <?php echo e($inquiryFormClass ?? ''); ?>" action="<?php echo e(route('idxmessage.create')); ?>" method="post" novalidate>
    <?php echo csrf_field(); ?>
    <div class="hpField" aria-hidden="true">
        <input type="text" name="hp_website" id="inqWebsite" tabindex="-1" autocomplete="off">
    </div>
    <?php if(!isset($inquiryHideTitle) || !$inquiryHideTitle): ?>
    <p class="formTitle">Get a Free Quote</p>
    <?php endif; ?>
    <div class="formLi">
        <input type="text" id="inqName" name="name" placeholder="Your Name *" maxlength="50" autocomplete="name" class="mr20px">
        <input type="email" id="inqEmail" name="email" placeholder="Email *" maxlength="120" autocomplete="email">
    </div>
    <div class="formLi">
        <input type="tel" id="inqTel" name="tel" placeholder="Phone / WhatsApp" maxlength="30" autocomplete="tel" class="mr20px">
        <input type="text" id="inqCountry" name="country" placeholder="Country" maxlength="60" autocomplete="country-name">
    </div>
    <div class="formLi">
        <input type="text" id="inqCompany" name="company" placeholder="Company" maxlength="120" autocomplete="organization" class="mr20px">
        <input type="text" id="inqQuantity" name="quantity" placeholder="Quantity / MOQ" maxlength="30">
    </div>
    <div class="formLi">
        <input type="text" id="inqProduct" name="product" placeholder="Product / Model" maxlength="120" value="<?php echo e($inquiryModel); ?>">
    </div>
    <div class="formLi">
        <textarea id="inqContent" name="content" placeholder="Tell us your workpiece, material, thickness or any requirement" maxlength="2000"></textarea>
    </div>
    <input type="hidden" id="inqSource" name="source_url" value="">
    <div class="formLi">
        <button type="submit" id="inqSubmit">Submit</button>
    </div>
    <p class="formNote">We usually reply within 12 hours. Your information is only used for quotation.</p>
    <div class="formTip" id="inqTip" role="status"></div>
</form>
<script>
(function () {
    var form = document.getElementById('inquiryForm');
    if (!form) { return; }
    var tip = document.getElementById('inqTip');
    var btn = document.getElementById('inqSubmit');
    var source = document.getElementById('inqSource');
    var sending = false;

    if (source) { source.value = window.location.href; }

    function showTip(msg, isError) {
        if (!tip) { return; }
        tip.textContent = msg;
        tip.className = 'formTip ' + (isError ? 'err' : 'ok');
        tip.style.display = 'block';
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (sending) { return; }

        var name = (document.getElementById('inqName').value || '').trim();
        var email = (document.getElementById('inqEmail').value || '').trim();
        var tel = (document.getElementById('inqTel').value || '').trim();
        var content = (document.getElementById('inqContent').value || '').trim();

        if (!name) {
            showTip('Please enter your name.', true);
            return;
        }
        if (!email && !tel) {
            showTip('Please leave your email or phone number so we can reply.', true);
            return;
        }
        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
            showTip('Please enter a valid email address.', true);
            return;
        }
        if (tel && !/^[0-9+\-\s()]{6,30}$/.test(tel)) {
            showTip('Please enter a valid phone number.', true);
            return;
        }

        sending = true;
        if (btn) { btn.disabled = true; btn.textContent = 'Sending...'; }
        if (source) { source.value = window.location.href; }

        fetch(form.getAttribute('action'), {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        }).then(function (res) {
            return res.json().then(function (json) { return { ok: res.ok, status: res.status, json: json }; });
        }).then(function (result) {
            if (result.ok) {
                // 提交成功跳转成功页，便于 Google Ads 统计转化
                window.location.href = '/thank-you';
                return;
            } else {
                var msg = 'Submission failed. Please try again or contact us on WhatsApp.';
                if (result.json && result.json.errors) {
                    var keys = Object.keys(result.json.errors);
                    if (keys.length && result.json.errors[keys[0]].length) {
                        msg = result.json.errors[keys[0]][0];
                    }
                } else if (result.json && result.json.message) {
                    msg = result.json.message;
                }
                showTip(msg, true);
            }
        }).catch(function () {
            showTip('Network error. Please try again or contact us on WhatsApp.', true);
        }).then(function () {
            sending = false;
            if (btn) { btn.disabled = false; btn.textContent = 'Submit'; }
        });
    });
})();
</script>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/Public/inquiry-form.blade.php ENDPATH**/ ?>
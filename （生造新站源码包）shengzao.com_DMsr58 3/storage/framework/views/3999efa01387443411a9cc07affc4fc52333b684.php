<footer>
    <div class="footerTop">
        <div class="center">
            <div class="tel"><img src="/Static/Home/imgs/tels.png" alt=""> <?php echo e($company->company_400); ?></div>
            <div class="company"><?php echo e($company->company_name); ?></div>
            <div class="drop">Friendly Links
                <ul>
                    <?php $__currentLoopData = $friendlinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><a href="<?php echo e($item->url); ?>" target="_blank"><?php echo e($item->link_name); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="footerBody">
        <div class="center">
            <?php $__currentLoopData = $web_nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class='<?php echo e(isset($top_category) && $item['id'] == $top_category->id ? 'link' : 'link'); ?>'>
                    <a href="<?php echo e($item['controller']); ?>"
                        class="<?php echo e(isset($item['dropdown']) ? 'right-icon' : ''); ?>"><?php echo e($item['type_name']); ?> </a>
                    <?php if(isset($item['dropdown'])): ?>
                        <ul>
                            <?php $__currentLoopData = $item['dropdown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><a href="<?php echo e($item2['controller']); ?>"><?php echo e($item2['type_name']); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <dl>
                <dt><img src="<?php echo e($company->whatsapp_qr_path ?? '/Static/Home/imgs/whatsapp-qr.jpg'); ?>" alt="WhatsApp QR"></dt>
                <dd><strong>Scan WhatsApp to Contact</strong></dd>
            </dl>
            <dl>
                <dt>Contact Info</dt>
                <dd>Contact: <?php echo e($company->company_contact); ?></dd>
                <dd>Mobile: <?php echo e($company->company_tel); ?>  (WeChat same number)</dd>
                <dd>Toll Free: <?php echo e($company->company_400); ?></dd>
                <dd>Landline: <?php echo e($company->company_landline); ?></dd>
                <dd>Email: <?php echo e($company->company_email); ?></dd>
                <dd>Address:  <?php echo e($company->company_adderss); ?></dd>
            </dl>
        </div>
    </div>
    <div class="footerBottom">
        <div class="center"><?php echo e($company->company_name); ?></div>
    </div>
</footer>

<div class="toolfooter">
    <a href="/">
        <dl>
            <dt><img src="/Static/Home/svgs/home.svg" alt=""></dt>
            <dd>Home</dd>
        </dl>
    </a>
    <a href="tel:<?php echo e($company->company_tel); ?>">
        <dl>
            <dt><img src="/Static/Home/svgs/phonecall.svg" alt=""></dt>
            <dd>Call</dd>
        </dl>
    </a>
    <a href="https://wa.me/<?php echo e($company->whatsapp_number ?? '8618103718582'); ?>" target="_blank" rel="noopener">
        <dl>
            <dt><img src="/Static/Plugins/kefu/wa.svg" alt=""></dt>
            <dd>WhatsApp</dd>
        </dl>
    </a>
    <a href="/message">
        <dl>
            <dt><img src="/Static/Home/svgs/comment.svg" alt=""></dt>
            <dd>Message</dd>
        </dl>
    </a>
    <?php
        $alibabaUrl = trim((string) ($company->company_taobao ?? ''));
        if ($alibabaUrl === '') {
            $alibabaUrl = 'https://shszjd.m.en.alibaba.com';
        } elseif (!preg_match('#^https?://#i', $alibabaUrl)) {
            $alibabaUrl = 'https://' . $alibabaUrl;
        }
    ?>
    <a href="<?php echo e($alibabaUrl); ?>" target="_blank">
        <dl>
            <dt><img src="/Static/Home/imgs/alibaba.png" alt=""></dt>
            <dd>Alibaba</dd>
        </dl>
    </a>
</div>

<?php echo $__env->make('WebPlugins.kefu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php echo $set->baidu_sem ?? ''; ?>


<!-- ====== Google Translate Widget ====== -->
<!-- 隐藏原生 element，用自定义按钮控制 -->
<div id="google_translate_element" style="display:none"></div>

<script type="text/javascript">
window.__GOOGLE_TRANSLATE_CONFIG = {
    defaultLang: 'en',
    // 页面中文骨架自动触发翻译
    autoTranslate: true
};

function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'en,zh-CN,zh-TW,ja,ko,fr,de,es,ru,ar',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false
    }, 'google_translate_element');

    // 如果 cookie 有语言偏好，自动应用
    var saved = document.cookie.match(/(?:^|;\s*)googtrans=([^;]+)/);
    if (saved && saved[1]) {
        // 已有 cookie（用户之前选过），什么也不做
    } else if (window.__GOOGLE_TRANSLATE_CONFIG.autoTranslate) {
        // 默认自动把剩余中文翻成英文 — 设 cookie 触发 translate
        document.cookie = "googtrans=/zh-CN/en; path=/; domain=." + location.host.replace(/^www\./, "");
    }
}

// 自定义语言按钮
(function(){
    var switchBox = document.getElementById('langSwitch');
    if (!switchBox) return;

    var btn = switchBox.querySelector('.lang-btn');
    var menu = switchBox.querySelector('.lang-menu');
    var btns = switchBox.querySelectorAll('.lang-menu button');

    // 读取当前 cookie
    function currentLang() {
        var m = document.cookie.match(/(?:^|;\s*)googtrans=([^;]+)/);
        if (!m) return 'en';
        var parts = decodeURIComponent(m[1]).split('/');
        return parts[2] || 'en';
    }

    // 更新按钮显示
    function updateLabel() {
        var code = currentLang();
        var names = {'en':'English','zh-CN':'简体中文','zh-TW':'繁體中文','ja':'日本語','ko':'한국어',
                     'fr':'Français','de':'Deutsch','es':'Español','ru':'Русский','ar':'العربية'};
        btn.querySelector('span').textContent = names[code] || code;
    }

    // 设置 cookie + 刷新
    function setLang(code) {
        document.cookie = "googtrans=/auto/" + code + "; path=/; domain=." + location.host.replace(/^www\./, "");
        location.reload();
    }

    // 下拉开关
    btn.addEventListener('click', function(e){
        e.stopPropagation();
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    });

    btns.forEach(function(b){
        b.addEventListener('click', function(){
            setLang(this.dataset.lang);
        });
    });

    document.addEventListener('click', function(e){
        if (!switchBox.contains(e.target)) menu.style.display = 'none';
    });

    updateLabel();
})();
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- Google Translate 样式补丁 -->
<style>
/* 隐藏原生顶部栏 */
.goog-te-banner-frame { display: none !important; }
body { top: 0 !important; }
/* 隐藏原生 select（我们用自定义按钮）*/
#google_translate_element select,
.goog-te-gadget-simple { display: none !important; }

/* 自定义语言按钮 */
.lang-switch { position: relative; margin-left: auto; }
.lang-btn {
    background: linear-gradient(135deg,#1a73e8,#0d47a1);
    color: #fff; border: none; border-radius: 20px;
    padding: 8px 16px; font-size: 13px; cursor: pointer;
    display: flex; align-items: center; gap: 6px;
    font-weight: 500; box-shadow: 0 2px 8px rgba(26,115,232,.3);
    transition: transform .15s, box-shadow .15s;
}
.lang-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(26,115,232,.45); }
.lang-menu {
    position: absolute; top: 110%; right: 0; margin: 4px 0 0;
    background: #fff; border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,.15);
    padding: 6px; min-width: 160px;
    list-style: none; z-index: 9999;
}
.lang-menu li button {
    width: 100%; text-align: left; padding: 8px 14px;
    background: transparent; border: none; border-radius: 6px;
    font-size: 13px; color: #333; cursor: pointer;
    transition: background .15s;
}
.lang-menu li button:hover { background: #e8f0fe; color: #1a73e8; }
@media (max-width: 768px) {
    .lang-btn { padding: 6px 12px; font-size: 12px; }
    .lang-btn span { display: none; }
}
</style>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/Public/footer.blade.php ENDPATH**/ ?>
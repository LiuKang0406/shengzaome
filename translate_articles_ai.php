<?php
/**
 * AI 翻译脚本 — 使用 MyMemory 免费 API（神经网络翻译）
 * 服务器运行: php translate_articles_ai.php
 * 
 * 策略:
 * 1. 遍历所有已发布文章
 * 2. 对 title_en / keywords_en / description_en / content_en 全量重新翻译（覆盖之前的术语替换）
 * 3. 保留 HTML 标签结构，只翻译标签之间的纯文本
 * 4. 每次请求前 sleep 避免触发 API 频率限制
 * 5. 进度每 10 篇保存一次，支持断点续跑
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==========================================\n";
echo " AI 翻译脚本 (MyMemory Neural)\n";
echo "==========================================\n\n";

// ---- 配置 ----
$apiUrl = 'https://api.mymemory.translated.net/get';
$fromLang = 'zh-CN';
$toLang = 'en';
$maxTextLen = 480;  // MyMemory 单次建议 <500 字符
$sleepBetweenCalls = 0.8;  // 秒，避免 429 rate limit
$progressFile = __DIR__ . 'translate_progress.json';

// ---- 加载进度（断点续跑）----
$doneIds = [];
if (file_exists($progressFile)) {
    $doneIds = json_decode(file_get_contents($progressFile), true) ?: [];
    echo "💾 断点续跑 — 已完成 " . count($doneIds) . " 篇，继续剩余\n\n";
}

// ---- 获取所有已发布文章 ----
$all = DB::table('cms_article as a')
    ->where('a.state', '1')
    ->where('a.is_delete', '1')
    ->select('a.id', 'a.title', 'a.content', 'a.keywords', 'a.description', 'a.title_en', 'a.content_en', 'a.keywords_en', 'a.description_en')
    ->orderBy('a.id', 'asc')
    ->get();

$targets = $all->filter(function($art) use ($doneIds) {
    return !in_array($art->id, $doneIds);
})->values();

echo "📝 本次待翻译文章: " . count($targets) . " / " . count($all) . "\n\n";

// ---- API 调用 ----
function translateChunk($text, $from = 'zh-CN', $to = 'en') {
    global $apiUrl;

    if (empty(trim($text))) return '';
    // 纯英文检测：如果 80%+ 字符是 ASCII，跳过
    $asciiCount = preg_match_all('/[\x00-\x7F]/', $text);
    $total = mb_strlen($text, 'UTF-8');
    if ($total > 0 && $asciiCount / $total > 0.8 && mb_strlen($text) < 50) {
        return $text;  // 短文本全是英文，可能是型号/代码，保留
    }

    // URL 编码 + POST
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'q' => mb_substr($text, 0, 490, 'UTF-8'),
        'langpair' => "{$from}|{$to}",
    ]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Shengzaome-AI-Translator/1.0');
    $resp = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || empty($resp)) {
        return false;
    }
    $json = json_decode($resp, true);
    return $json['responseData']['translatedText'] ?? false;
}

// ---- 长文本自动分片翻译 + 重组 ----
function translateText($text) {
    global $maxTextLen, $sleepBetweenCalls;

    if (empty(trim($text))) return '';

    // 简单文本（<400 字）直接翻
    if (mb_strlen(strip_tags($text), 'UTF-8') <= 400) {
        usleep($sleepBetweenCalls * 1000000);
        $r = translateChunk($text);
        return $r !== false ? $r : $text;
    }

    // 长文本：按 HTML 标签拆成段落，逐段翻
    // 用 DOMDocument 解析 HTML（保留标签结构）
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $wrapped = '<?xml encoding="UTF-8"><root>' . $text . '</root>';
    $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();

    // 遍历所有文本节点，逐段翻译
    $textNodes = [];
    $xp = new DOMXPath($dom);
    foreach ($xp->query('//text()') as $node) {
        if (trim($node->nodeValue) !== '') {
            $textNodes[] = $node;
        }
    }

    $count = 0;
    $total = count($textNodes);
    foreach ($textNodes as $node) {
        $orig = $node->nodeValue;
        $trimmed = trim($orig);
        if ($trimmed === '') continue;

        // URL / Email / 短英文代码跳过
        if (preg_match('/^(https?:|mailto:|\+?\d|SKU|Model|SZ-[A-Z]|V\d+\.\d)/i', $trimmed)) continue;
        // 全英文短文本可能是型号
        if (preg_match('/^[A-Z0-9\s\-\/&]+$/', $trimmed) && strlen($trimmed) < 30) continue;

        usleep($sleepBetweenCalls * 1000000);
        $translated = translateChunk($trimmed);
        if ($translated !== false && $translated !== '') {
            // 保留原空白
            $leading = substr($orig, 0, strlen($orig) - strlen(ltrim($orig)));
            $trailing = substr($orig, strlen(rtrim($orig)));
            $node->nodeValue = $leading . $translated . $trailing;
        }
        $count++;
        // 每 20 段 echo 一下进度
        if ($count % 20 === 0) {
            echo "   [progress] {$count}/{$total} text nodes translated\n";
        }
    }

    // 导出 HTML（去掉 xml 包装）
    $html = $dom->saveHTML();
    $html = preg_replace('/^<\?xml[^>]*\?>/', '', $html);
    $html = preg_replace('/<!DOCTYPE[^>]*>/', '', $html);
    $html = preg_replace('/<root>/', '', $html, 1);
    $html = preg_replace('/<\/root>/', '', $html, 1);
    return trim($html);
}

// ---- 主循环 ----
$success = 0;
$fail = 0;

foreach ($targets as $idx => $art) {
    echo "\n[".($idx+1)."/".count($targets)."] Article #{$art->id} | " . mb_substr($art->title, 0, 40) . "\n";
    $updates = [];

    // 1. title_en
    if (!empty($art->title)) {
        usleep(500000);
        $t = translateChunk($art->title);
        if ($t) { $updates['title_en'] = $t; echo "   ✅ title_en: {$t}\n"; }
    }

    // 2. keywords_en
    if (!empty($art->keywords)) {
        usleep(500000);
        $t = translateChunk($art->keywords);
        if ($t) { $updates['keywords_en'] = $t; echo "   ✅ keywords_en\n"; }
    }

    // 3. description_en
    if (!empty($art->description)) {
        usleep(500000);
        $t = translateChunk($art->description);
        if ($t) { $updates['description_en'] = $t; echo "   ✅ description_en\n"; }
    }

    // 4. content_en (HTML)
    if (!empty($art->content)) {
        echo "   📖 Translating content (".mb_strlen($art->content)." chars)...\n";
        $translated = translateText($art->content);
        if (!empty($translated)) {
            $updates['content_en'] = $translated;
            echo "   ✅ content_en (".strlen($translated)." bytes)\n";
        }
    }

    // 写入 DB
    if (!empty($updates)) {
        try {
            DB::table('cms_article')->where('id', $art->id)->update($updates);
            $success++;
        } catch (\Exception $e) {
            echo "   ❌ DB fail: " . $e->getMessage() . "\n";
            $fail++;
        }
    } else {
        $fail++;
    }

    // 保存进度
    $doneIds[] = $art->id;
    file_put_contents($progressFile, json_encode($doneIds));
}

echo "\n==========================================\n";
echo " DONE\n";
echo "==========================================\n";
echo "Success: $success\n";
echo "Fail: $fail\n";
echo "Progress saved: $progressFile\n";
echo "Resume by running this script again (断点续跑)\n";
echo "Cleanup: rm $progressFile\n";

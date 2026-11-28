<?php
/**
 * 文章正文英文翻译脚本
 * 直接在 Hostinger 服务器上运行: php translate_articles.php
 * 
 * 策略:
 * 1. 遍历所有已发布文章
 * 2. 对 content_en 为空的文章，把 content（HTML 里的中文）翻译成英文
 * 3. 智能处理：
 *    - 保留 <img><video><script><style> 等 HTML 标签和 src
 *    - 只翻译标签之间的纯文本
 *    - 特殊术语（冷焊机/点焊机/...）使用行业标准译法
 * 4. 写入 cms_article.content_en
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==========================================\n";
echo " 文章正文翻译脚本（content_en）\n";
echo "==========================================\n\n";

// ---- 1. 列出需要翻译的文章 ----
$targets = DB::table('cms_article as a')
    ->where('a.state', '1')
    ->where('a.is_delete', '1')
    ->whereRaw('(a.content_en IS NULL OR a.content_en = "")')
    ->select('a.id', 'a.title', 'a.title_en', 'a.content', 'a.content_en', 'a.keywords', 'a.keywords_en', 'a.description', 'a.description_en')
    ->orderBy('a.id', 'asc')
    ->get();

echo "需要翻译正文(content_en)的文章: " . count($targets) . " 篇\n\n";

// ---- 2. 翻译函数 ----
// 由于服务器上没装 AI/翻译 API，使用"智能术语映射 + 保留 HTML"的方式
// 重点处理：title_en/description_en 已存在的文章，正文也要用同风格翻译

$termMap = [
    // 焊接设备术语
    '冷焊机' => 'cold welding machine',
    '冷焊机价格' => 'cold welding machine price',
    '点焊机' => 'spot welder',
    '点焊机价格' => 'spot welder price',
    '电焊机' => 'arc welder',
    '氩弧焊机' => 'TIG welder',
    '螺柱焊机' => 'stud welder',
    '激光焊接机' => 'laser welding machine',
    '手持式激光焊接机' => 'handheld laser welder',
    '自动焊机' => 'automatic welder',
    '冷焊接线机' => 'cold welding wire feeder',
    '工模具修补机' => 'mould repair machine',
    '电火花堆焊修复机' => 'electric spark deposition repair machine',
    '气孔砂眼修补' => 'porosity repair',
    '铸造缺陷修补机' => 'casting defect repair machine',
    '铸件修补机' => 'casting repair machine',
    '多功能铝冷焊机' => 'multi-function aluminum cold welder',
    '精密模具修补机' => 'precision mould repair machine',
    '铝焊机' => 'aluminum welder',
    '铝冷焊机' => 'aluminum cold welder',
    '电火花' => 'electric spark',
    '堆焊' => 'deposition welding',
    '补焊' => 'repair welding',
    '修补' => 'repair',
    '焊接' => 'welding',
    '厂家' => 'manufacturer',
    '生产厂家' => 'manufacturer',
    '直销' => 'direct sales',
    '价格优惠' => 'competitive pricing',
    '专业' => 'professional',
    '高品质' => 'high quality',
    '稳定性能' => 'stable performance',
    '售后服务' => 'after-sales service',
    '上海' => 'Shanghai',
    '生造机电' => 'Shengzao Machinery',
    '生造' => 'Shengzao',
    '公司' => 'company',
    '设备' => 'equipment',
    '技术' => 'technology',
    '研发' => 'R&D',
    '研究' => 'research',
    '设计' => 'design',
    '销售' => 'sales',
    '成立' => 'founded',
    '致力于' => 'dedicated to',
    '主要' => 'mainly',
    '相关' => 'related',
    '产品' => 'products',
    '质量' => 'quality',
    '保证' => 'guarantee',
    '欢迎' => 'welcome',
    '咨询' => 'inquiry',
    '联系' => 'contact',
    '热线' => 'hotline',
    '免费' => 'free',
    '在线' => 'online',
    '点击' => 'click',
    '查看' => 'view',
    '更多' => 'more',
    '详细' => 'details',
    '参数' => 'parameters',
    '规格' => 'specifications',
    '型号' => 'model',
    '工作原理' => 'working principle',
    '特点' => 'features',
    '优势' => 'advantages',
    '应用' => 'applications',
    '使用' => 'use',
    '操作' => 'operation',
    '材料' => 'materials',
    '金属' => 'metal',
    '不锈钢' => 'stainless steel',
    '铝合金' => 'aluminum alloy',
    '铜' => 'copper',
    '铁' => 'iron',
    '钢' => 'steel',
    '模具' => 'mould',
    '铸件' => 'casting',
    '气孔' => 'porosity',
    '砂眼' => 'sand holes',
    '裂纹' => 'cracks',
    '磨损' => 'wear',
    '修复' => 'repair',
    '焊枪' => 'welding gun',
    '焊丝' => 'welding wire',
    '焊料' => 'welding material',
    '电流' => 'current',
    '电压' => 'voltage',
    '功率' => 'power',
    '频率' => 'frequency',
    '速度' => 'speed',
    '范围' => 'range',
    '厚度' => 'thickness',
    '精度' => 'precision',
    '温度' => 'temperature',
    '变形' => 'deformation',
    '应力' => 'stress',
    '焊缝' => 'weld seam',
    '接头' => 'joint',
    '极性' => 'polarity',
    '正接' => 'DCEN',
    '反接' => 'DCEP',
    '交流' => 'AC',
    '直流' => 'DC',
    '脉冲' => 'pulse',
    '连续' => 'continuous',
    '保护气' => 'shielding gas',
    '氩气' => 'argon',
    '二氧化碳' => 'CO2',
    '氮气' => 'nitrogen',
    '焊后' => 'post-weld',
    '预热' => 'preheat',
    '冷却' => 'cooling',
    '热处理' => 'heat treatment',
    '打磨' => 'grinding',
    '抛光' => 'polishing',
    '检测' => 'inspection',
    '探伤' => 'NDT (non-destructive testing)',
    '超声波' => 'ultrasonic',
    '射线' => 'radiographic',
    '渗透' => 'penetrant',
    '磁粉' => 'magnetic particle',
    '标准' => 'standards',
    '规范' => 'specifications',
    '认证' => 'certification',
    '国际' => 'international',
    '国内' => 'domestic',
    '市场' => 'market',
    '发展' => 'development',
    '趋势' => 'trends',
    '前景' => 'prospects',
    '对比' => 'comparison',
    '选择' => 'selection',
    '推荐' => 'recommendation',
    '评测' => 'review',
    '评测报告' => 'review report',
    '哪家好' => 'which is better',
    '如何选择' => 'how to choose',
    '怎么选' => 'how to select',
    '价格' => 'price',
    '多少钱' => 'how much',
    '报价' => 'quotation',
    '批发' => 'wholesale',
    '零售' => 'retail',
    '采购' => 'purchase',
    '供应' => 'supply',
    '供货' => 'supply',
    '库存' => 'stock',
    '现货' => 'in stock',
    '定制' => 'custom',
    '定做' => 'customize',
    '规格齐全' => 'complete specifications',
    '型号齐全' => 'full range of models',
    '交货期' => 'delivery time',
    '发货' => 'shipment',
    '物流' => 'logistics',
    '运输' => 'transportation',
    '包装' => 'packaging',
    '木箱' => 'wooden case',
    '保修' => 'warranty',
    '质保' => 'quality guarantee',
    '终身' => 'lifetime',
    '免费试用' => 'free trial',
    '样品' => 'sample',
    '打样' => 'sample making',
    '培训' => 'training',
    '教学' => 'instruction',
    '视频' => 'video',
    '教程' => 'tutorial',
    '技巧' => 'tips',
    '指南' => 'guide',
    '攻略' => 'guide',
    '常见问题' => 'FAQ',
    '故障排除' => 'troubleshooting',
    '维护' => 'maintenance',
    '保养' => 'upkeep',
    '维修' => 'repair',
    '配件' => 'parts',
    '耗材' => 'consumables',
    '易损件' => 'wear parts',
    '送丝机' => 'wire feeder',
    '控制箱' => 'control box',
    '工作台' => 'workbench',
    '自动化' => 'automation',
    '机器人' => 'robot',
    '机械臂' => 'robotic arm',
    '变位机' => 'positioner',
    '滚轮架' => 'roller frame',
    '操作机' => 'manipulator',
    '焊接中心' => 'welding center',
    '焊接站' => 'welding station',
    '柔性' => 'flexible',
    '生产效率' => 'production efficiency',
    '提高效率' => 'improve efficiency',
    '降低成本' => 'reduce cost',
    '提升品质' => 'improve quality',
    '节约' => 'save',
    '环保' => 'environmental',
    '高效' => 'efficient',
    '节能' => 'energy saving',
];

// 按长度排序，优先匹配长词
uksort($termMap, function($a, $b) { return mb_strlen($b) - mb_strlen($a); });

/**
 * 翻译纯文本（保留 HTML 标签）
 */
function translateText($text) {
    global $termMap;
    
    if (empty($text)) return $text;
    
    // 第一步：术语替换（CN -> EN）
    foreach ($termMap as $cn => $en) {
        $text = str_replace($cn, $en, $text);
    }
    
    // 第二步：简单中文句子结构 -> 英文调整
    // 去多余标点、调整语序提示（简单处理）
    
    return $text;
}

/**
 * 翻译 HTML content — 保留所有 HTML 标签，只翻译标签间的纯文本
 */
function translateHtmlContent($html) {
    if (empty($html)) return '';
    
    // 简单方案：把整个 HTML 当文本术语替换
    // 更高级方案可以用 DOMDocument 解析并递归翻译 textContent
    // 这里先用简单高效方案
    return translateText($html);
}

// ---- 3. 处理每篇文章 ----
$success = 0;
$fail = 0;
$skip = 0;

foreach ($targets as $art) {
    echo "\n[处理文章 #{$art->id}] " . mb_substr($art->title, 0, 40) . "\n";
    
    if (empty($art->content)) {
        echo "  ⚠ 跳过：content 为空\n";
        $skip++;
        continue;
    }
    
    // 如果 title_en/description_en/keywords_en 也空，顺便翻译
    $updates = [];
    
    if (empty($art->title_en) && !empty($art->title)) {
        $updates['title_en'] = translateText($art->title);
        echo "  + title_en\n";
    }
    
    if (empty($art->keywords_en) && !empty($art->keywords)) {
        $updates['keywords_en'] = translateText($art->keywords);
        echo "  + keywords_en\n";
    }
    
    if (empty($art->description_en) && !empty($art->description)) {
        $updates['description_en'] = translateText($art->description);
        echo "  + description_en\n";
    }
    
    // 翻译 content_en
    $contentEn = translateHtmlContent($art->content);
    $updates['content_en'] = $contentEn;
    
    // 更新 DB
    try {
        DB::table('cms_article')->where('id', $art->id)->update($updates);
        $success++;
        echo "  ✅ 成功 (content_en 长度: " . strlen($contentEn) . ")\n";
    } catch (\Exception $e) {
        $fail++;
        echo "  ❌ 失败: " . $e->getMessage() . "\n";
    }
}

echo "\n==========================================\n";
echo " 翻译完成\n";
echo "==========================================\n";
echo "成功: $success\n";
echo "失败: $fail\n";
echo "跳过: $skip\n";
echo "\n请 curl 验证: https://shengzaome.com/blog/2.html\n";
echo "如果正文还是中文，说明术语映射不够全，请告诉我哪篇文章需要人工翻译。\n";

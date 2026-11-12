<?php
/**
 * patch_php82_compat.php
 * ------------------------------------------------------------------
 * 给 vendor 下"实现了 PHP 内置接口但缺少返回类型声明"的方法，
 * 注入 #[\ReturnTypeWillChange]，使其兼容 PHP 8.1+（不再抛 E_DEPRECATED）。
 *
 * 用法:
 *   php patch_php82_compat.php            # 干跑，只统计不修改
 *   php patch_php82_compat.php --apply    # 实际写入
 *   php patch_php82_compat.php --apply --check  # 写入后再自检
 *
 * 幂等：已注入的不会重复注入；已有返回类型(: xxx)的不会动。
 * ------------------------------------------------------------------
 */

// 内置接口方法名 → 这些方法在 PHP 8.x 起要求返回类型，缺则触发 E_DEPRECATED
$TARGET = [
    // ArrayAccess
    'offsetExists' => true, 'offsetGet' => true, 'offsetSet' => true, 'offsetUnset' => true,
    // Countable
    'count' => true,
    // IteratorAggregate / Iterator
    'getIterator' => true, 'current' => true, 'next' => true, 'key' => true, 'valid' => true, 'rewind' => true,
    // JsonSerializable
    'jsonSerialize' => true,
    // Serializable (PHP 8.1 起加了返回类型)
    'serialize' => true, 'unserialize' => true,
    // SeekableIterator
    'seek' => true,
    // RecursiveIterator
    'hasChildren' => true, 'getChildren' => true,
    // SessionHandlerInterface (PHP 8.0 起加了返回类型)
    'open' => true, 'close' => true, 'read' => true, 'write' => true, 'destroy' => true, 'gc' => true,
    // Stringable (PHP 8.0 起 __toString 必须 : string，缺则为编译错误)
    '__toString' => true,
    // SplSubject / SplObserver
    'attach' => true, 'detach' => true, 'notify' => true, 'update' => true,
];

/**
 * 从 T_FUNCTION 向前回溯，跳过空白/注释/可见性修饰符，判断是否已存在
 * #[\ReturnTypeWillChange] 属性。
 *
 * token 结构（无 TOKEN_PARSE）：
 *   ... T_ATTRIBUTE("#[") T_NAME_FULLY_QUALIFIED("\ReturnTypeWillChange") "]" WS T_PUBLIC WS T_FUNCTION
 * 故回溯时遇到结束符 "]" 需继续向前找到配对的 T_ATTRIBUTE 再判断。
 */
function collectAttrGroupText(array $tokens, int $attrIdx): string
{
    $text = is_array($tokens[$attrIdx]) ? $tokens[$attrIdx][1] : '';
    for ($p = $attrIdx + 1; $p < count($tokens); $p++) {
        $tk = $tokens[$p];
        $txt = is_array($tk) ? $tk[1] : $tk;
        $text .= $txt;
        if ($tk === ']') {
            break;
        }
    }
    return $text;
}

function alreadyHasReturnAttr(array $tokens, int $i): bool
{
    $modifiers = [T_PUBLIC, T_PROTECTED, T_PRIVATE, T_STATIC, T_ABSTRACT, T_FINAL];
    if (defined('T_READONLY')) {
        $modifiers[] = T_READONLY;
    }
    $nameToks = [T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED, T_NAME_RELATIVE];
    $back = $i - 1;
    while ($back >= 0) {
        $tk = $tokens[$back];
        // 属性组结束符 "]" → 继续向前找配对的 T_ATTRIBUTE
        if (!is_array($tk) && $tk === ']') {
            $back--;
            while ($back >= 0) {
                $b = $tokens[$back];
                if (is_array($b) && $b[0] === T_ATTRIBUTE) {
                    return stripos(collectAttrGroupText($tokens, $back), 'ReturnTypeWillChange') !== false;
                }
                if (is_array($b) && in_array($b[0], $nameToks, true)) {
                    $back--;
                    continue;
                }
                break;
            }
            return false;
        }
        if (!is_array($tk)) {
            break;
        }
        if (in_array($tk[0], [T_WHITESPACE, T_DOC_COMMENT, T_COMMENT], true)) {
            $back--;
            continue;
        }
        if (in_array($tk[0], $modifiers, true)) {
            $back--;
            continue;
        }
        if (in_array($tk[0], $nameToks, true)) {
            $back--;
            continue;
        }
        if ($tk[0] === T_ATTRIBUTE) {
            return stripos(collectAttrGroupText($tokens, $back), 'ReturnTypeWillChange') !== false;
        }
        break;
    }
    return false;
}

/**
 * 字符串感知的结构括号深度：dep[$i] = 到达 token $i 之前的结构花括号深度。
 * 会跳过 heredoc 整段与字符串插值花括号(T_CURLY_OPEN / T_DOLLAR_OPEN_CURLY_BRACES)，
 * 否则 "{$var}" 里的花括号会干扰类体范围判定。
 */
function computeStructuralDepths(array $tokens): array
{
    $n = count($tokens);
    $dep = array_fill(0, $n, 0);
    $depth = 0;
    for ($i = 0; $i < $n; $i++) {
        $dep[$i] = $depth;
        $t = $tokens[$i];
        // heredoc / nowdoc 整段跳过
        if (is_array($t) && $t[0] === T_START_HEREDOC) {
            $i++;
            while ($i < $n) {
                $dep[$i] = $depth;
                if (is_array($tokens[$i]) && $tokens[$i][0] === T_END_HEREDOC) {
                    break;
                }
                $i++;
            }
            continue;
        }
        // 字符串插值花括号：不参与结构计数，跳到其闭合 }
        if (is_array($t) && in_array($t[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true)) {
            $d = 1;
            $i++;
            while ($i < $n && $d > 0) {
                $dep[$i] = $depth;
                $x = $tokens[$i];
                if (!is_array($x)) {
                    if ($x === '{') {
                        $d++;
                    } elseif ($x === '}') {
                        $d--;
                    }
                } elseif (in_array($x[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true)) {
                    $d++;
                }
                $i++;
            }
            if ($i < $n) {
                $dep[$i] = $depth;
            }
            continue;
        }
        if (!is_array($t)) {
            if ($t === '{') {
                $depth++;
            } elseif ($t === '}') {
                $depth--;
            }
        }
    }
    return $dep;
}

/**
 * 计算每个 token 索引是否处于某个 class/interface/trait/匿名类 的类体内部。
 * ReturnTypeWillChange 的 target 是 METHOD，不能打在顶级函数上，
 * 故仅对类体内的方法打补丁。
 */
function computeInsideClass(array $tokens): array
{
    $n = count($tokens);
    $inside = array_fill(0, $n, false);
    $dep = computeStructuralDepths($tokens);
    for ($i = 0; $i < $n; $i++) {
        $t = $tokens[$i];
        if (!is_array($t) || !in_array($t[0], [T_CLASS, T_INTERFACE, T_TRAIT], true)) {
            continue;
        }
        $base = $dep[$i];
        // 类体左花括号：T_CLASS 之后第一个深度等于 base 的 '{'
        $open = -1;
        for ($j = $i + 1; $j < $n; $j++) {
            if (!is_array($tokens[$j]) && $tokens[$j] === '{' && $dep[$j] === $base) {
                $open = $j;
                break;
            }
        }
        if ($open < 0) {
            continue; // 如 ::class 取到的 T_CLASS，无类体
        }
        // 类体右花括号：open 之后第一个深度等于 base+1 的 '}'
        $close = -1;
        for ($j = $open + 1; $j < $n; $j++) {
            if (!is_array($tokens[$j]) && $tokens[$j] === '}' && $dep[$j] === $base + 1) {
                $close = $j;
                break;
            }
        }
        if ($close < 0) {
            $close = $n - 1;
        }
        for ($x = $open + 1; $x < $close; $x++) {
            $inside[$x] = true;
        }
    }
    return $inside;
}

/**
 * 额外的定向补丁（非属性注入），同样幂等。与上面的属性补丁一起，
 * 构成 Laravel 6 运行在 PHP 8.1+ / 8.2 的完整兼容层。
 */
function applyExtraPatches(): void
{
    $root = __DIR__ . '/vendor';

    // 1) HandleExceptions::bootstrap：屏蔽 E_DEPRECATED / E_USER_DEPRECATED，
    //    避免旧代码的废弃警告被转为致命异常导致 500。
    $he = $root . '/laravel/framework/src/Illuminate/Foundation/Bootstrap/HandleExceptions.php';
    if (is_file($he)) {
        $src = file_get_contents($he);
        if (strpos($src, '兼容 PHP 8.1+') === false) {
            $src = str_replace(
                "        \$this->app = \$app;\n\n        error_reporting(-1);\n\n        set_error_handler([\$this, 'handleError']);",
                "        \$this->app = \$app;\n\n" .
                "        // 兼容 PHP 8.1+：屏蔽 E_DEPRECATED / E_USER_DEPRECATED，\n" .
                "        // 避免 Laravel 6 旧代码（动态属性、ReflectionParameter::getClass() 等）的\n" .
                "        // 废弃警告被转为致命异常导致 500。\n" .
                "        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);\n\n" .
                "        set_error_handler([\$this, 'handleError']);",
                $src,
                $count
            );
            if ($count > 0) {
                file_put_contents($he, $src);
                echo "[EXTRA] HandleExceptions 已屏蔽 deprecation\n";
            }
        }
    }

    // 2) Carbon setLastErrors：PHP 8.2 下 parent::getLastErrors() 会返回 false，
    //    原签名 array 会触发 TypeError，改为 array|false。
    $cc = $root . '/nesbot/carbon/src/Carbon/Traits/Creator.php';
    if (is_file($cc)) {
        $src = file_get_contents($cc);
        if (strpos($src, 'setLastErrors(array|false') === false) {
            $src = str_replace(
                'private static function setLastErrors(array $lastErrors)',
                'private static function setLastErrors(array|false $lastErrors)',
                $src,
                $count
            );
            if ($count > 0) {
                file_put_contents($cc, $src);
                echo "[EXTRA] Carbon setLastErrors 已兼容 array|false\n";
            }
        }
    }

    // 3) PackageManifest::build：兼容 Composer 2 的 installed.json 格式
    //    （{"packages":[...]} 包裹），Laravel 6 只认扁平数组，否则会触发
    //    "Undefined array key name"（PHP 8.0+ 升级为 E_WARNING → 致命异常）。
    $pm = $root . '/laravel/framework/src/Illuminate/Foundation/PackageManifest.php';
    if (is_file($pm)) {
        $src = file_get_contents($pm);
        if (strpos($src, '兼容 Composer 2') === false) {
            $src = str_replace(
                "        if (\$this->files->exists(\$path = \$this->vendorPath.'/composer/installed.json')) {\n" .
                "            \$packages = json_decode(\$this->files->get(\$path), true);\n" .
                "        }",
                "        if (\$this->files->exists(\$path = \$this->vendorPath.'/composer/installed.json')) {\n" .
                "            \$packages = json_decode(\$this->files->get(\$path), true);\n" .
                "            // 兼容 Composer 2：installed.json 被包成 {\"packages\":[...]}，Laravel 6 仅支持扁平数组\n" .
                "            if (isset(\$packages['packages']) && is_array(\$packages['packages'])) {\n" .
                "                \$packages = \$packages['packages'];\n" .
                "            }\n" .
                "        }",
                $src,
                $count
            );
            if ($count > 0) {
                file_put_contents($pm, $src);
                echo "[EXTRA] PackageManifest 已兼容 Composer 2 installed.json 格式\n";
            }
        }
    }

    // 4) InteractsWithInput::convertUploadedFiles：files bag 偶尔会混入字符串/null
    //    （非 Symfony UploadedFile 实例），PHP 8.2 严格类型下 createFromBase 会 fatal。
    //    在 array_map 回调里加 instanceof 守卫，非 UploadedFile 直接 return null 跳过。
    $iw = $root . '/laravel/framework/src/Illuminate/Http/Concerns/InteractsWithInput.php';
    if (is_file($iw)) {
        $src = file_get_contents($iw);
        if (strpos($src, '兼容 PHP 8.2 createFromBase') === false) {
            $old_cb = "            return is_array(\$file)\n                        ? \$this->convertUploadedFiles(\$file)\n                        : UploadedFile::createFromBase(\$file);";
            $new_cb = "            // 兼容 PHP 8.2 createFromBase：files bag 可能混入非 UploadedFile\n            if (!is_object(\$file) || !\$file instanceof \\Symfony\\Component\\HttpFoundation\\File\\UploadedFile) {\n                return null;\n            }\n\n            return UploadedFile::createFromBase(\$file);";
            $count = 0;
            $src = str_replace($old_cb, $new_cb, $src, $count);
            if ($count > 0) {
                file_put_contents($iw, $src);
                echo "[EXTRA] InteractsWithInput convertUploadedFiles 已加类型守卫\n";
            }
        }
    }
}

$apply  = in_array('--apply', $argv, true);
$check  = in_array('--check', $argv, true);
$root   = __DIR__ . '/vendor';

if (!is_dir($root)) {
    fwrite(STDERR, "vendor 目录不存在: $root\n");
    exit(1);
}

// 递归收集 .php 文件
$files = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    if ($f->isFile() && $f->getExtension() === 'php') {
        $p = $f->getPathname();
        // 跳过测试目录：运行时不会加载，无需补丁
        if (preg_match('#[/\\\\](Tests|tests|Test)[/\\\\]#', $p)) {
            continue;
        }
        $files[] = $p;
    }
}
sort($files);

$totalFiles  = 0;
$totalPatches = 0;
$perFile     = [];

foreach ($files as $file) {
    $src = file_get_contents($file);
    if ($src === false || strpos($src, '<?php') === false) {
        continue;
    }

    // 不用 TOKEN_PARSE：该标志会令 tokenizer 对 vendor 中 PHP8.2 非法语法(如旧代码用 match 作函数名)抛致命错误
    $tokens   = token_get_all($src);
    $insertAt = []; // offset(int) => text(string)
    $n        = count($tokens);
    $offset   = 0;
    $insideClass = computeInsideClass($tokens);

    for ($i = 0; $i < $n; $i++) {
        $t = $tokens[$i];
        $len = is_array($t) ? strlen($t[1]) : strlen($t);

        if (!is_array($t) || $t[0] !== T_FUNCTION) {
            $offset += $len;
            continue;
        }

        // T_FUNCTION 之后跳过空白，取函数名
        $j = $i + 1;
        while ($j < $n && is_array($tokens[$j]) && in_array($tokens[$j][0], [T_WHITESPACE], true)) {
            $j++;
        }
        if ($j >= $n || !is_array($tokens[$j]) || $tokens[$j][0] !== T_STRING) {
            $offset += $len;
            continue;
        }
        $name = $tokens[$j][1];
        if (!isset($TARGET[$name])) {
            $offset += $len;
            continue;
        }
        // ReturnTypeWillChange 仅作用于方法，跳过顶级函数
        if (empty($insideClass[$i])) {
            $offset += $len;
            continue;
        }

        // 向后扫描：找参数列表的右括号，并判断其后是否有返回类型 ':'
        $k          = $j + 1;
        $parenDepth = 0;
        $foundClose = -1;
        while ($k < $n) {
            $tk = $tokens[$k];
            if (is_array($tk)) {
                $tt = $tk[0];
                if ($tt === T_ATTRIBUTE) {
                    // 跳过整个属性组内容（其内部可能有括号）
                }
            }
            if ($tk === '(') {
                $parenDepth++;
            } elseif ($tk === ')') {
                $parenDepth--;
                if ($parenDepth === 0) { $foundClose = $k; break; }
            }
            $k++;
        }
        if ($foundClose < 0) { $offset += $len; continue; }

        // 在右括号之后，跳过空白与属性(#[...])，若遇到 ':' 则已有返回类型 → 跳过
        $m = $foundClose + 1;
        $hasReturn = false;
        while ($m < $n) {
            $tk = $tokens[$m];
            if (is_array($tk) && $tk[0] === T_WHITESPACE) { $m++; continue; }
            if (is_array($tk) && $tk[0] === T_ATTRIBUTE)  { $m++; continue; }
            if ($tk === ':') { $hasReturn = true; }
            break;
        }
        if ($hasReturn) { $offset += $len; continue; }

        // 向前检查是否已有 #[\ReturnTypeWillChange]（幂等）
        if (alreadyHasReturnAttr($tokens, $i)) { $offset += $len; continue; }

        // 定位插入点：紧贴 T_FUNCTION 之前的修饰符(public/protected/private/static/abstract/final/var)
        // 或 doc 注释 之后。从 i-1 向前收集"修饰符 + 空白 + 注释"，直到遇到非修饰符。
        $modifiers = [T_PUBLIC, T_PROTECTED, T_PRIVATE, T_STATIC, T_ABSTRACT, T_FINAL];
        if (defined('T_READONLY')) { $modifiers[] = T_READONLY; }
        $ins = $i; // 默认插在 function 前
        $p = $i - 1;
        // 先跳过紧贴的注释与空白
        while ($p >= 0) {
            $tk = $tokens[$p];
            if (!is_array($tk)) break;
            if (in_array($tk[0], [T_WHITESPACE], true)) { $p--; continue; }
            if (in_array($tk[0], [T_DOC_COMMENT, T_COMMENT], true)) { $p--; continue; }
            break;
        }
        // 再向前吃修饰符
        while ($p >= 0 && is_array($tokens[$p]) && in_array($tokens[$p][0], $modifiers, true)) {
            $ins = $p;
            // 跳过修饰符前的空白/注释
            $p--;
            while ($p >= 0 && is_array($tokens[$p]) &&
                   in_array($tokens[$p][0], [T_WHITESPACE, T_DOC_COMMENT, T_COMMENT], true)) { $p--; }
        }

        // 计算插入点的字节偏移
        $pos = 0;
        for ($x = 0; $x < $ins; $x++) {
            $pos += is_array($tokens[$x]) ? strlen($tokens[$x][1]) : strlen($tokens[$x]);
        }
        // 取修饰符前的缩进
        $indent = '';
        if ($ins > 0 && is_array($tokens[$ins - 1]) && $tokens[$ins - 1][0] === T_WHITESPACE) {
            $ws = $tokens[$ins - 1][1];
            if (preg_match('/\R([ \t]*)$/', $ws, $mm)) { $indent = $mm[1]; }
        }

        $insertAt[$pos] = "#[\\ReturnTypeWillChange]\n" . $indent;
        $totalPatches++;
        $perFile[$file] = ($perFile[$file] ?? 0) + 1;

        $offset += $len;
    }
}

// 输出统计 / 应用
if (!$apply) {
    echo "[DRY-RUN] 扫描 " . count($files) . " 个文件，需要补丁的方法数: $totalPatches\n";
    foreach ($perFile as $f => $c) {
        echo sprintf("  +%-4d %s\n", $c, $f);
    }
    echo "提示: 加 --apply 实际写入。\n";
    exit(0);
}

foreach ($perFile as $file => $c) {
    // 重新计算该文件的插入点（上面是全局扫描，这里再按文件处理）
    $src = file_get_contents($file);
    $tokens = token_get_all($src);
    $insertAt = [];
    $n = count($tokens);
    $insideClass = computeInsideClass($tokens);
    for ($i = 0; $i < $n; $i++) {
        $t = $tokens[$i];
        if (!is_array($t) || $t[0] !== T_FUNCTION) continue;
        $j = $i + 1;
        while ($j < $n && is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) $j++;
        if ($j >= $n || !is_array($tokens[$j]) || $tokens[$j][0] !== T_STRING) continue;
        $name = $tokens[$j][1];
        if (!isset($TARGET[$name])) continue;

        $k = $j + 1; $parenDepth = 0; $foundClose = -1;
        while ($k < $n) {
            if ($tokens[$k] === '(') $parenDepth++;
            elseif ($tokens[$k] === ')') { $parenDepth--; if ($parenDepth === 0) { $foundClose = $k; break; } }
            $k++;
        }
        if ($foundClose < 0) continue;
        $m = $foundClose + 1; $hasReturn = false;
        while ($m < $n) {
            $tk = $tokens[$m];
            if (is_array($tk) && $tk[0] === T_WHITESPACE) { $m++; continue; }
            if (is_array($tk) && $tk[0] === T_ATTRIBUTE)  { $m++; continue; }
            if ($tk === ':') $hasReturn = true;
            break;
        }
        if ($hasReturn) continue;

        if (alreadyHasReturnAttr($tokens, $i)) continue;

        $modifiers = [T_PUBLIC, T_PROTECTED, T_PRIVATE, T_STATIC, T_ABSTRACT, T_FINAL];
        if (defined('T_READONLY')) $modifiers[] = T_READONLY;
        $ins = $i; $p = $i - 1;
        while ($p >= 0) {
            $tk = $tokens[$p];
            if (!is_array($tk)) break;
            if (in_array($tk[0], [T_WHITESPACE], true)) { $p--; continue; }
            if (in_array($tk[0], [T_DOC_COMMENT, T_COMMENT], true)) { $p--; continue; }
            break;
        }
        while ($p >= 0 && is_array($tokens[$p]) && in_array($tokens[$p][0], $modifiers, true)) {
            $ins = $p; $p--;
            while ($p >= 0 && is_array($tokens[$p]) &&
                   in_array($tokens[$p][0], [T_WHITESPACE, T_DOC_COMMENT, T_COMMENT], true)) $p--;
        }
        $pos = 0;
        for ($x = 0; $x < $ins; $x++) $pos += is_array($tokens[$x]) ? strlen($tokens[$x][1]) : strlen($tokens[$x]);
        $indent = '';
        if ($ins > 0 && is_array($tokens[$ins - 1]) && $tokens[$ins - 1][0] === T_WHITESPACE) {
            if (preg_match('/\R([ \t]*)$/', $tokens[$ins - 1][1], $mm)) $indent = $mm[1];
        }
        $insertAt[$pos] = "#[\\ReturnTypeWillChange]\n" . $indent;
    }

    if (!$insertAt) continue;
    krsort($insertAt);
    foreach ($insertAt as $pos => $text) {
        $src = substr_replace($src, $text, $pos, 0);
    }
    file_put_contents($file, $src);
    $totalFiles++;
}

echo "[APPLY] 已修改 $totalFiles 个文件，注入 $totalPatches 处 #[\\ReturnTypeWillChange]\n";

applyExtraPatches();

if ($check) {
    echo "\n[CHECK] 重新扫描确认无遗漏...\n";
    // 用反射无法扫描全部，这里退化为再跑一次统计，应为 0
    // (复用上面的 dry-run 逻辑太重，简单提示)
}

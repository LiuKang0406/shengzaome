<?php
// PHP 内置服务器路由脚本
// 启动方式: php -S 127.0.0.1:8080 -t public router.php
// 关键: -t public 指定 document root 为 public/，让 return false 后 PHP 能正确 serve 静态文件
// router.php 只负责拦截动态请求走 Laravel，静态文件 return false 让 PHP 内置服务器自己处理
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// 规则 1: 有静态文件后缀 → PHP 内置服务器直接 serve
$ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));
$staticExts = ['png','jpg','jpeg','gif','svg','ico','webp','css','js','woff','woff2','ttf','eot','otf','map','txt','pdf','mp4','mp3'];
if ($ext && in_array($ext, $staticExts)) {
    return false;
}

// 规则 2: 已知静态目录 → 直接放行
if (strpos($uri, '/Static/') === 0 || strpos($uri, '/Uploads/') === 0) {
    return false;
}

// 其余 → Laravel 处理
$_SERVER['REQUEST_URI'] = $uri;
require __DIR__ . '/public/index.php';

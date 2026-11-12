<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// 注册 web routes (bootstrap 已经加载)
echo "=== All registered routes ===";
foreach(Route::getRoutes() as $r) {
    echo "\n  URI: '" . $r->uri() . "' | Methods: " . implode(',', $r->methods());
}

echo "\n\n=== Try to match '/en' ===";
$request = Illuminate\Http\Request::create('/en', 'GET');
try {
    $matched = Route::getRoutes()->match($request);
    echo "MATCHED: " . $matched->uri() . " -> " . $matched->getActionName();
} catch (Exception $e) {
    echo "NO MATCH: " . get_class($e) . " - " . $e->getMessage();
}

echo "\n\n=== Try to match '/en/about' ===";
$request2 = Illuminate\Http\Request::create('/en/about', 'GET');
try {
    $matched2 = Route::getRoutes()->match($request2);
    echo "MATCHED: " . $matched2->uri() . " -> " . $matched2->getActionName();
    echo "\n  category parameter: " . $matched2->parameters()['category'];
} catch (Exception $e) {
    echo "NO MATCH: " . get_class($e) . " - " . $e->getMessage();
}

echo "\n\n=== Try to match '/' ===";
$request3 = Illuminate\Http\Request::create('/', 'GET');
try {
    $matched3 = Route::getRoutes()->match($request3);
    echo "MATCHED: " . $matched3->uri() . " -> " . $matched3->getActionName();
} catch (Exception $e) {
    echo "NO MATCH: " . get_class($e) . " - " . $e->getMessage();
}
echo "\n";

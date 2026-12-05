#!/bin/bash
# Hostinger 一键部署 —— 最终版
# 新增 Symfony FileBag 修复（full_path key 兼容 PHP 8.2+/Chrome 88+）
APP_ROOT="$(cd "$(dirname "$0")" && pwd)/（生造新站源码包）shengzao.com_DMsr58 3"
REMOTE=u368844647@195.179.237.76
SSH_KEY="-p 65002 -o ConnectTimeout=10"
ROOT=/home/u368844647/domains/shengzaome.com/public_html

echo "======================================"
echo "  Hostinger 一键部署（含 FileBag 修复）"
echo "======================================"
echo ""

# 1) SSH 连通
echo "[1/4] SSH 连通..."
ssh $SSH_KEY "$REMOTE" "echo SSH_OK" 2>/dev/null | tail -1
echo ""

# 2) 清远程缓存
echo "[2/4] 远程清缓存..."
ssh $SSH_KEY "$REMOTE" "cd $ROOT && php artisan config:clear && php artisan cache:clear && php artisan view:clear" 2>/dev/null | tail -3
echo "✅"
echo ""

# 3) rsync 同步
echo "[3/4] 同步文件..."
SYNC_LIST=(
  # === SEO 相关（不含 .env — 永远不覆盖远程 .env） ===
  ".htaccess"
  "config/database.php"
  "routes/home.php"
  "app/Http/Controllers/Home/Home/SitemapController.php"
  "public/robots.txt"
  "resources/views/Home/Public/seo-head.blade.php"
  "resources/views/Home/Public/analytics.blade.php"
  "resources/views/Home/Public/resouce.blade.php"
  "resources/views/Home/Public/header.blade.php"
  "resources/views/Home/Public/footer.blade.php"
  "resources/views/Home/index.blade.php"
  "resources/views/Home/thank-you.blade.php"
  "resources/views/WebPlugins/404.blade.php"
  "resources/views/Home/list-article.blade.php"
  "resources/views/Home/list-images.blade.php"
  "resources/views/Home/list-images2.blade.php"
  "resources/views/Home/list-images3.blade.php"
  "resources/views/Home/list-images-other.blade.php"
  "resources/views/Home/article-article.blade.php"
  "resources/views/Home/image-article.blade.php"
  "resources/views/Home/page.blade.php"
  "resources/views/Home/pageform.blade.php"
  "public/Static/Home/style/pc-styles.css"
  "public/Static/Home/style/mobile-styles.css"
  "public/Static/Home/style/article-content.css"
  # === 原有列表 ===
  "config/subsites.php"
  "app/Http/Middleware/SubsiteSwitch.php"
  "app/Http/Kernel.php"
  "app/Http/Controllers/Home/Common/CommonController.php"
  "app/Http/Controllers/Admin/System/UploadimgController.php"
  "resources/views/Home/Public/header.blade.php"
  "resources/views/Home/Public/footer.blade.php"
  "resources/views/WebPlugins/kefu.blade.php"
  "public/Static/Admin/js/Admin.js"
  "resources/views/Admin/System/Public/StyleJs.blade.php"
  "composer.json"
  "patch_php82_compat.php"
)
# 关键：Symfony FileBag + Laravel InteractsWithInput + SubsiteSwitch
VENDOR_LIST=(
  "vendor/symfony/http-foundation/FileBag.php"
  "vendor/laravel/framework/src/Illuminate/Http/Concerns/InteractsWithInput.php"
)

TOTAL=0; OK=0; FAIL=0
for f in "${SYNC_LIST[@]}" "${VENDOR_LIST[@]}"; do
  TOTAL=$((TOTAL+1))
  if [ ! -f "$APP_ROOT/$f" ]; then echo "  ⏭️  跳过: $f"; continue; fi
  ssh $SSH_KEY "$REMOTE" "mkdir -p $ROOT/$(dirname $f)" 2>/dev/null
  if rsync -az --partial -e "ssh $SSH_KEY" "$APP_ROOT/$f" "$REMOTE:$ROOT/$f" 2>/dev/null; then
    OK=$((OK+1)); echo "  ✅ $f"
  else
    FAIL=$((FAIL+1)); echo "  ❌ $f"
  fi
done
echo ""
echo "✅ $OK / $TOTAL 成功"

# 4) 服务器 finalize
echo ""
echo "[4/4] 服务器 finalize..."
ssh $SSH_KEY "$REMOTE" "cd $ROOT && \
  mkdir -p public/Uploads/images public/Uploads/litpic public/Uploads/bigpic public/video-files && \
  chmod -R 775 public/Uploads public/video-files 2>/dev/null; \
  php artisan config:clear 2>&1 | tail -1; \
  php artisan cache:clear 2>&1 | tail -1; \
  php artisan view:clear 2>&1 | tail -1; \
  echo DONE" 2>/dev/null | tail -5

echo ""
echo "======================================"
echo "  部署完成！"
echo ""
echo "  👉 必执行：phpMyAdmin 贴这 3 条 SQL"
cat <<'SQL'
ALTER TABLE `cms_message` MODIFY COLUMN `ip` VARCHAR(45) DEFAULT '' COMMENT 'IP';
ALTER TABLE `cms_article` MODIFY COLUMN `litpic` VARCHAR(255) DEFAULT '' COMMENT '缩略图';
ALTER TABLE `cms_page`    MODIFY COLUMN `litpic` VARCHAR(255) DEFAULT '' COMMENT '缩略图';
SQL
echo ""
echo "  👉 验证：后台选真 jpg 上传 → 应该成功！"
echo "======================================"
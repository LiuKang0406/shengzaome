#!/usr/bin/env bash
# =============================================================
# deploy-hostinger.sh v3 — 完全容错（任何单文件失败不挂整体）
#
# 用法：
#   bash deploy-hostinger.sh            # 完整部署
#   bash deploy-hostinger.sh --finalize # 只清缓存 + 跑补丁
# =============================================================
# 注意：刻意不用 set -e，单个文件失败只 warning 不挂整体
SSH_HOST="195.179.237.76"
SSH_PORT="65002"
SSH_USER="u368844647"
REMOTE_ROOT="/home/u368844647/domains/shengzaome.com/public_html"
SSH_OPTS="-p $SSH_PORT -o StrictHostKeyChecking=no -o ConnectTimeout=15 -o ServerAliveInterval=10 -o ServerAliveCountMax=3"

FAILED=()   # 记录失败的文件，最后汇总

echo "======================================"
echo "  Hostinger 部署脚本 v3"
echo "======================================"

ssh_exec() {
    ssh $SSH_OPTS $SSH_USER@$SSH_HOST "$@" 2>&1
}

# do_rsync 本地路径 远程目录 [--optional]
do_rsync() {
    local src="$1" dst="$2" opt="${3:-}" rc
    local ABS_SRC="$(cd "$(dirname "$src")" 2>/dev/null && pwd)/$(basename "$src")"

    if [ "$opt" = "--optional" ] && [ ! -e "$ABS_SRC" ]; then
        echo "  ⏭️  跳过（可选，本地不存在）: $src"
        return 0
    fi
    if [ ! -e "$ABS_SRC" ]; then
        echo "  ❌ 本地找不到: $src"
        FAILED+=("$src (本地不存在)")
        return 1
    fi

    ssh_exec "mkdir -p $dst" >/dev/null 2>&1
    echo -n "  rsync $src → $dst ... "
    rsync -az --timeout=30 --partial \
        -e "ssh $SSH_OPTS" "$src" "$SSH_USER@$SSH_HOST:$dst" 2>/tmp/rsync_err
    rc=$?
    if [ $rc -eq 0 ]; then
        echo "✅"
        return 0
    fi
    echo "❌ (rc=$rc)"
    FAILED+=("$src (rsync rc=$rc)")
    head -2 /tmp/rsync_err 2>/dev/null | sed 's/^/      /'
    return 1
}

# ---------- 同步清单 ----------
do_sync() {
    cd "$(dirname "$0")"

    echo ""
    echo "[同步开始] （失败文件会汇总，不会中断整体）"

    # 必传目录
    do_rsync "config/"                      "$REMOTE_ROOT/config/"
    do_rsync "app/Http/Middleware/"         "$REMOTE_ROOT/app/Http/Middleware/"
    do_rsync "resources/views/Home/Public/header.blade.php"   "$REMOTE_ROOT/resources/views/Home/Public/"
    do_rsync "resources/views/Home/Public/footer.blade.php"   "$REMOTE_ROOT/resources/views/Home/Public/"
    do_rsync "resources/views/WebPlugins/kefu.blade.php"      "$REMOTE_ROOT/resources/views/WebPlugins/"
    do_rsync "resources/views/Home/image-article.blade.php"   "$REMOTE_ROOT/resources/views/Home/"

    # —— 核心单文件 ——
    for f in \
        "app/Http/Kernel.php" \
        "app/Http/Controllers/Home/Common/CommonController.php" \
        "routes/home.php" \
        "composer.json" \
        "patch_php82_compat.php" \
        ; do
        d="$REMOTE_ROOT/$(dirname "$f")"
        do_rsync "$f" "$d"
    done

    # 图片（必传 + 可选）
    do_rsync "public/Static/Home/imgs/whatsapp-qr.jpg" \
             "$REMOTE_ROOT/public/Static/Home/imgs/"
    do_rsync "public/Static/Home/imgs/whatsapp-qr-kevin.jpg" \
             "$REMOTE_ROOT/public/Static/Home/imgs/" --optional
    do_rsync "public/Static/Home/imgs/whatsapp-qr-echo.jpg" \
             "$REMOTE_ROOT/public/Static/Home/imgs/" --optional
}

# ---------- Finalize ----------
do_finalize() {
    echo ""
    echo "[远程 finalize] 清缓存 + 补 PHP 8.2 补丁..."
    ssh_exec "cd $REMOTE_ROOT &&
      php patch_php82_compat.php --apply 2>&1 | tail -3;
      php artisan config:clear 2>&1;
      php artisan cache:clear 2>&1;
      php artisan view:clear 2>&1;
      echo FINALIZE_OK"
    echo "  ✅ finalize 完成"
}

# ---------- ALTER TABLE 提示 ----------
print_sql() {
    cat <<'EOF'

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  ⚠️  phpMyAdmin 执行（一次性，修图片路径截断 + IP v6）：
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
ALTER TABLE `cms_message` MODIFY COLUMN `ip` VARCHAR(45) DEFAULT '' COMMENT 'IP';
ALTER TABLE `cms_article` MODIFY COLUMN `litpic` VARCHAR(255) DEFAULT '' COMMENT '缩略图';
ALTER TABLE `cms_page`    MODIFY COLUMN `litpic` VARCHAR(255) DEFAULT '' COMMENT '缩略图';
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
EOF
}

# ---------- 入口 ----------
case "${1:-}" in
    --finalize) do_finalize ;;
    "")
        # 先清远程缓存（减少配置读取不一致）
        echo "[预清缓存]"
        ssh_exec "cd $REMOTE_ROOT && php artisan config:clear; php artisan view:clear"
        do_sync
        do_finalize
        print_sql
        ;;
    *) echo "用法: bash deploy-hostinger.sh [--finalize]" ;;
esac

# ---------- 汇总 ----------
echo ""
echo "======================================"
if [ ${#FAILED[@]} -eq 0 ]; then
    echo "✅ 全部成功！访问 https://shengzaome.com/ 验证"
else
    echo "⚠️  有 ${#FAILED[@]} 个文件失败（其他已同步）："
    for f in "${FAILED[@]}"; do echo "  - $f"; done
    echo "   可选：稍后单独手动补传失败文件"
fi
echo "======================================"

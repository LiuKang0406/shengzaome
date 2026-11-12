#!/usr/bin/env bash
# ============================================================================
# 本地 → 阿里云 ECS 一键上传 & 远程部署
# ============================================================================
# 用法: 先改下面 3 个变量，然后: sudo bash deploy-to-ecs.sh
# ============================================================================

set -euo pipefail

# —— 在此处填写你的 ECS 信息 ——
ECS_USER="root"
ECS_HOST="YOUR_ECS_PUBLIC_IP"          # e.g. 47.100.100.100
ECS_PORT=22

LOCAL_DIR="$(cd "$(dirname "$0")" && pwd)"

echo "=========================================="
echo "  上传部署脚本到 ECS 并执行"
echo "  目标: ${ECS_USER}@${ECS_HOST}:${ECS_PORT}"
echo "=========================================="

if [ "$ECS_HOST" = "YOUR_ECS_PUBLIC_IP" ]; then
    echo "请先修改脚本顶部的 ECS_HOST 变量！"
    exit 1
fi

# —— 同步源码到 /root/ （排除 vendor / node_modules / storage/logs 等）——
echo ""
echo "▶ 上传源码包 + SQL + deploy.sh..."

rsync -avz --progress \
    --exclude 'vendor/' \
    --exclude 'node_modules/' \
    --exclude 'storage/logs/*.log' \
    --exclude '.git/' \
    "${LOCAL_DIR}/shengzao-hostinger-final.sql" \
    "${ECS_USER}@${ECS_HOST}:/root/"

rsync -avz --progress \
    --exclude 'vendor/' \
    --exclude 'node_modules/' \
    --exclude 'storage/logs/' \
    --exclude '.git/' \
    "${LOCAL_DIR}/deploy.sh" \
    "${ECS_USER}@${ECS_HOST}:/root/"

rsync -avz --progress \
    --exclude 'vendor/' \
    --exclude 'node_modules/' \
    --exclude 'storage/logs/' \
    --exclude '.git/' \
    "${LOCAL_DIR}/（生造新站源码包）shengzao.com_DMsr58 3" \
    "${ECS_USER}@${ECS_HOST}:/root/"

echo ""
echo "▶ SSH 登录 ECS 执行部署..."
ssh -p "$ECS_PORT" "${ECS_USER}@${ECS_HOST}" 'bash /root/deploy.sh'

echo ""
echo "✅ 完成！"
echo "   浏览器访问 http://你的域名 验证"
echo "   如果是 IP 直接访问，记得先在 ECS 安全组里放通 80/443 端口"

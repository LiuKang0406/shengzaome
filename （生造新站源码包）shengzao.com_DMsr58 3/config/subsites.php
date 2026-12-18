<?php
/**
 * 子站（subsite）配置：同域名下通过路径前缀切换联系方式。
 *
 * 访问规则：
 *   https://example.com/           ← 默认 Company 表数据
 *   https://example.com/kevin/     ← kevin 配置覆盖四项
 *   https://example.com/echo/      ← echo 配置覆盖四项
 *
 * 允许覆盖的五个字段（其他联系方式/公司信息保持默认 Company 表不变）：
 *   company_contact  —— 联系人姓名（footer / left 侧栏 "Contact: xxx"）
 *   company_email    —— 邮箱（footer / left 侧栏）
 *   company_tel      —— 手机号（页脚/头部/左侧栏/tel:链接/复制微信号 等全链路）
 *   whatsapp_number  —— WhatsApp 跳转号（https://wa.me/...）
 *   whatsapp_qr_path —— WhatsApp 二维码图片路径（public 下的相对路径）
 */
return [
    'kevin' => [
        'company_contact'  => 'Kevin',
        'company_email'    => 'liukang@shengzaome.com',
        'company_tel'      => '86-176-0038-0406',
        'whatsapp_number'  => '8617600380406',
        'whatsapp_qr_path' => '/Static/Home/imgs/whatsapp-qr-kevin.jpg',
    ],

    'echo' => [
        'company_contact'  => 'Echo',
        'company_email'    => 'info@indsafetystorage.com',
        'company_tel'      => '86-136-0614-2919',
        'whatsapp_number'  => '8613606142919',
        'whatsapp_qr_path' => '/Static/Home/imgs/whatsapp-qr-echo.jpg',
    ],

    'rowan' => [
        'company_contact'  => 'Rowan',
        'company_email'    => '18856619809@163.com',
        'company_tel'      => '+86 18856619809',
        'whatsapp_number'  => '8618856619809',
        'whatsapp_qr_path' => '/Static/Home/imgs/whatsapp-qr-rowan.jpg',
    ],
];

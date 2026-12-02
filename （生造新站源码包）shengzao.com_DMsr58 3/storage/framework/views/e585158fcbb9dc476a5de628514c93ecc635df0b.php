<?php /** 新询盘通知（发给销售） */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Inquiry</title>
</head>
<body style="margin:0;padding:0;background:#f3f3f3;font-family:Arial,Helvetica,sans-serif;color:#333;">
<table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f3f3f3;padding:24px 0;">
    <tr>
        <td align="center">
            <table width="620" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff;max-width:620px;width:100%;">
                <tr>
                    <td style="background:#004da0;padding:16px 24px;color:#ffffff;font-size:18px;font-weight:bold;">
                        New Inquiry from shengzaome.com
                    </td>
                </tr>
                <tr>
                    <td style="padding:24px;">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:14px;line-height:1.7;">
                            <tr><td style="width:130px;color:#888;">Name</td><td><strong><?php echo e($data['name']); ?></strong></td></tr>
                            <tr><td style="color:#888;">Email</td><td><?php echo e($data['email'] !== '' ? $data['email'] : '-'); ?></td></tr>
                            <tr><td style="color:#888;">Phone / WhatsApp</td><td><?php echo e($data['tel'] !== '' ? $data['tel'] : '-'); ?></td></tr>
                            <tr><td style="color:#888;">Country</td><td><?php echo e($data['country'] !== '' ? $data['country'] : '-'); ?></td></tr>
                            <tr><td style="color:#888;">Company</td><td><?php echo e($data['company'] !== '' ? $data['company'] : '-'); ?></td></tr>
                            <tr><td style="color:#888;">Product / Model</td><td><?php echo e($data['product'] !== '' ? $data['product'] : '-'); ?></td></tr>
                            <tr><td style="color:#888;">Quantity / MOQ</td><td><?php echo e($data['quantity'] !== '' ? $data['quantity'] : '-'); ?></td></tr>
                            <tr><td style="color:#888;vertical-align:top;">Message</td><td><?php echo $data['content'] !== '' ? nl2br(e($data['content'])) : '-'; ?></td></tr>
                            <tr><td style="color:#888;">Source Page</td><td style="word-break:break-all;"><?php echo e($data['source_url'] !== '' ? $data['source_url'] : '-'); ?></td></tr>
                            <tr><td style="color:#888;">IP</td><td><?php echo e($data['ip']); ?></td></tr>
                        </table>
                        <p style="margin:24px 0 0;font-size:13px;color:#888;">Reply directly to this email to reach the customer. Please respond within 12 hours.</p>
                    </td>
                </tr>
                <tr>
                    <td style="background:#f3f3f3;padding:14px 24px;font-size:12px;color:#999;">
                        Shanghai Shengzao Electromechanical Equipment Co., Ltd.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Emails/inquiry-notify.blade.php ENDPATH**/ ?>
<?php /** 询盘自动回复（发给客户） */ ?>
@php
    $waNumber = config('mail.inquiry_whatsapp', '8618103718582');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>We have received your inquiry</title>
</head>
<body style="margin:0;padding:0;background:#f3f3f3;font-family:Arial,Helvetica,sans-serif;color:#333;">
<table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f3f3f3;padding:24px 0;">
    <tr>
        <td align="center">
            <table width="620" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff;max-width:620px;width:100%;">
                <tr>
                    <td style="padding:20px 24px;border-bottom:3px solid #D9001B;">
                        <img src="{{ url('/Static/Home/imgs/logo.png') }}" alt="Shanghai Shengzao" style="max-width:260px;height:auto;border:0;">
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px 24px;font-size:14px;line-height:1.8;">
                        <p style="margin:0 0 14px;">Dear {{ $data['name'] }},</p>
                        <p style="margin:0 0 14px;">Thank you for contacting Shanghai Shengzao Electromechanical Equipment Co., Ltd. We have received your inquiry and our sales engineer will reply within <strong>12 hours</strong>.</p>
                        <p style="margin:0 0 8px;color:#888;">Your inquiry summary:</p>
                        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:14px;line-height:1.7;background:#f7f7f7;padding:0;">
                            @if($data['product'] !== '')
                            <tr><td style="width:120px;padding:6px 12px;color:#888;">Product / Model</td><td style="padding:6px 12px;">{{ $data['product'] }}</td></tr>
                            @endif
                            @if($data['quantity'] !== '')
                            <tr><td style="padding:6px 12px;color:#888;">Quantity / MOQ</td><td style="padding:6px 12px;">{{ $data['quantity'] }}</td></tr>
                            @endif
                            @if($data['content'] !== '')
                            <tr><td style="padding:6px 12px;color:#888;vertical-align:top;">Message</td><td style="padding:6px 12px;">{!! nl2br(e($data['content'])) !!}</td></tr>
                            @endif
                        </table>
                        <p style="margin:22px 0 14px;">Need a faster reply? Chat with us on WhatsApp:</p>
                        <p style="margin:0 0 22px;">
                            <a href="https://wa.me/{{ $waNumber }}" style="display:inline-block;background:#25D366;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 24px;">Chat on WhatsApp</a>
                        </p>
                        <p style="margin:0;color:#888;font-size:13px;">If you did not send this inquiry, please ignore this email.</p>
                    </td>
                </tr>
                <tr>
                    <td style="background:#004da0;padding:16px 24px;color:#ffffff;font-size:12px;line-height:1.7;">
                        Shanghai Shengzao Electromechanical Equipment Co., Ltd.<br>
                        Tel: {{ config('mail.inquiry_tel', '+86 181 0371 8582') }}<br>
                        <a href="https://shengzaome.com" style="color:#ffffff;">shengzaome.com</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>

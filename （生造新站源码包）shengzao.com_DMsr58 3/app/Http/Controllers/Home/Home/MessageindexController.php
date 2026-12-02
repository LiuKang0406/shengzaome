<?php

namespace App\Http\Controllers\Home\Home;

use App\Http\Controllers\Home\Common\CommonController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MessageindexController extends CommonController
{
    public function create(Request $request)
    {
        // 蜜罐字段：正常访客不会填写，机器人填充后直接返回成功但不入库
        if (trim((string) $request->input('hp_website', '')) !== '') {
            return response()->json(['message' => 'Submitted successfully']);
        }

        // 校验规则：name 必填，email / tel 至少留一个，支持国际号码
        $rules = [
            'name'     => 'required|max:50',
            'email'    => 'nullable|email|max:120|required_without:tel',
            'tel'      => 'nullable|regex:/^[0-9+\-\s()]{6,30}$/|required_without:email',
            'country'  => 'nullable|max:60',
            'company'  => 'nullable|max:120',
            'product'  => 'nullable|max:120',
            'quantity' => 'nullable|max:30',
            'content'  => 'nullable|max:2000',
            'source_url' => 'nullable|max:255',
        ];

        $messages = [
            'name.required'          => 'Please enter your name.',
            'name.max'               => 'Name is too long.',
            'email.email'            => 'Please enter a valid email address.',
            'email.required_without' => 'Please leave your email or phone number so we can reply.',
            'tel.regex'              => 'Please enter a valid phone number.',
            'tel.required_without'   => 'Please leave your email or phone number so we can reply.',
            'content.max'            => 'Message is too long.',
        ];

        try {
            $validated = $request->validate($rules, $messages);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);
        }

        // IPv6 最长 39 字符，截断防万一
        $ip = substr((string) $request->ip(), 0, 45);

        try {
            // 简单限流：同一 IP 10 分钟内最多 5 条
            $recent = DB::table('cms_message')
                ->where('ip', $ip)
                ->where('created_at', '>=', now()->subMinutes(10))
                ->count();
            if ($recent >= 5) {
                return response()->json([
                    'message' => 'Too many submissions. Please try again later or contact us on WhatsApp.',
                ], 429);
            }

            $data = [
                'name'       => trim($validated['name']),
                'email'      => trim((string) ($validated['email'] ?? '')),
                'tel'        => trim((string) ($validated['tel'] ?? '')),
                'country'    => trim((string) ($validated['country'] ?? '')),
                'company'    => trim((string) ($validated['company'] ?? '')),
                'product'    => trim((string) ($validated['product'] ?? '')),
                'quantity'   => trim((string) ($validated['quantity'] ?? '')),
                'content'    => trim((string) ($validated['content'] ?? '')),
                'source_url' => trim((string) ($validated['source_url'] ?? '')),
                'ip'         => $ip,
            ];

            DB::table('cms_message')->insert([
                'name'       => $data['name'],
                'title'      => 'New Inquiry',
                'tel'        => $data['tel'],
                'email'      => $data['email'],
                'country'    => $data['country'],
                'company'    => $data['company'],
                'product'    => $data['product'],
                'quantity'   => $data['quantity'],
                'content'    => $data['content'],
                'source_url' => $data['source_url'],
                'ip'         => $ip,
                'read_state' => '0',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->sendInquiryMails($data);

            return response()->json(['message' => 'Submitted successfully']);
        } catch (\Exception $e) {
            Log::error('Message submission failed: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            return response()->json([
                'message' => 'Submission failed. Please try again or contact us on WhatsApp.',
            ], 500);
        }
    }

    /**
     * 发送销售通知邮件 + 客户自动回复，失败不影响表单提交
     */
    private function sendInquiryMails(array $data)
    {
        $to = config('mail.inquiry_to');

        if (!empty($to)) {
            try {
                Mail::send('Emails.inquiry-notify', ['data' => $data], function ($message) use ($data, $to) {
                    $subject = 'New Inquiry: ' . ($data['product'] !== '' ? $data['product'] : $data['name']);
                    $message->from(config('mail.from.address'), config('mail.from.name'))
                        ->to($to)
                        ->subject($subject);
                    if ($data['email'] !== '') {
                        $message->replyTo($data['email'], $data['name']);
                    }
                });
            } catch (\Exception $e) {
                Log::error('Inquiry notify mail failed: ' . $e->getMessage());
            }
        }

        if ($data['email'] !== '') {
            try {
                Mail::send('Emails.inquiry-reply', ['data' => $data], function ($message) use ($data) {
                    $message->from(config('mail.from.address'), config('mail.from.name'))
                        ->to($data['email'], $data['name'])
                        ->subject('We have received your inquiry - Shanghai Shengzao');
                });
            } catch (\Exception $e) {
                Log::error('Inquiry auto reply mail failed: ' . $e->getMessage());
            }
        }
    }
}

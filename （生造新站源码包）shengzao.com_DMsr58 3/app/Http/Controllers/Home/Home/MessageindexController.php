<?php

namespace App\Http\Controllers\Home\Home;

use App\Http\Controllers\Home\Common\CommonController;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MessageindexController extends CommonController
{
    public function create(Request $request)
    {
        $userIpAddress = $request->ip();

        // 验证规则：name 必填，tel 支持国际格式（+、-、空格、6-20位），content 可为空
        $rules = [
            'name'    => 'required|max:50',
            'tel'     => 'nullable|regex:/^[0-9+\-\s]{6,20}$/',
            'content' => 'nullable|max:500',
        ];

        $messages = [
            'name.required' => 'Please enter your name',
            'name.max'      => 'Name is too long',
            'tel.regex'     => 'Please enter a valid phone number',
            'content.max'   => 'Message is too long',
        ];

        try {
            $validatedData = $request->validate($rules, $messages);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);
        }

        try {
            // 兜底：IPv6 最长 39 字符，数据库 VARCHAR(45) 足够；截断防万一
            $ip = substr((string) $userIpAddress, 0, 45);

            \Illuminate\Support\Facades\DB::table('cms_message')->insert([
                'name'       => $validatedData['name'],
                'title'      => 'New Message',
                'tel'        => $validatedData['tel'] ?? '',
                'content'    => $validatedData['content'] ?? '',
                'ip'         => $ip,
                'read_state' => '0',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Submitted successfully']);
        } catch (\Exception $e) {
            Log::error('Message submission failed: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            return response()->json([
                'message' => 'Submission failed',
                'debug'   => $e->getMessage(),
            ], 500);
        }
    }
}

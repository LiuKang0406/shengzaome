<?php

namespace App\Http\Controllers\Admin\System;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Keys;
use App\Models\Set;
use Exception;

class AigptController extends Controller
{

    public function index()
    {
        return view('Admin/System/Ai/ai');
    }

    public function contentai(Request $request)
    {

        $content = $request->input('content');
        $chatGpt = (new Keys)->where('isusing', 1)->where('becomedue', 1)->where('platform', 'ChatGpt')->first();
        # 接口地址
        $res = (new Set)->first();
        $res = json_decode($res->set);
        $url = $res->ai_url;
        // 初始化 cURL
        $curl = curl_init();
        // 设置 cURL 选项
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, array(
            'keywords' => $content,
            'key' => $chatGpt->key
        ));
        // 发送请求并获取响应
        $response = curl_exec($curl);
        // 关闭 cURL
        curl_close($curl);
        // 处理响应
        $html = json_decode($response, true);

        if (isset($html['object']) && $html['object'] == 'chat.completion') {
            $html = $html['choices'][0]['message']['content'];
            $paragraphs = explode("\n\n", $html);
            $html = "";
            foreach ($paragraphs as $paragraph) {
                $html .= "<p>{$paragraph}</p>";
            }
            return ['state' => '1', 'info' => $html];
        }

        if ($html['error']['code'] == "insufficient_quota") {
            return ['state' => '0', 'info' => '接口密钥已经到期，请更换'];
        }
    }

    public function askailist(Request $request)
    {
        try {
            if ($request->ajax() && $request->isMethod('post')) {
                $content = $request->input('content');
                $lang = $request->input('lang');

                $keywords = "用" . $lang . "围绕" . $content;
                $chatGpt = (new Keys)->where('isusing', 1)->where('becomedue', 1)->where('platform', 'ChatGpt')->first();
                # 接口地址
                $res = (new Set)->first();
                $res = json_decode($res->set);
                $url = $res->ai_url;
                # 接口地址
                // 初始化 cURL
                $curl = curl_init();
                // 设置 cURL 选项
                curl_setopt($curl, CURLOPT_URL, $url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_TIMEOUT, 60); // 设置超时时间为 60 秒
                curl_setopt($curl, CURLOPT_POSTFIELDS, array(
                    'keywords' => $keywords,
                    'key' => $chatGpt->key
                ));
                // 发送请求并获取响应
                $response = curl_exec($curl);
                // if(!$response){
                //     return response()->json(['info' => "请求异常，请稍候再试，错误代码: text too long"], 500);
                // }
                // 关闭 cURL
                curl_close($curl);
                // 处理响应
                $html = json_decode($response, true);

                if (isset($html['object']) && $html['object'] == 'chat.completion') {
                    $html = $html['choices'][0]['message']['content'];
                    $paragraphs = explode("\n\n", $html);
                    $html = "";
                    foreach ($paragraphs as $paragraph) {
                        $html .= "<p>{$paragraph}</p>";
                    }
                    return response()->json(['info' => $html], 200);
                }
                if ($html['error']['code'] == "insufficient_quota") {
                    return response()->json(['info' => "接口密钥到期，请更换密钥"], 500);
                }
            }else{
                return response()->json(['info' => "请求异常，请稍候再试，错误代码: ajax error",'err'=>$request->input('content')], 500);
            }

        } catch (Exception $e) {
            // 异常处理程序
            // 您可以在这里处理异常，并访问 $e 对象的属性和方法
            return response()->json(['info' => "出错了，请稍候再试：errors"], 500);
        }
    }
}

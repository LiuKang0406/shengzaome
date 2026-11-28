<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class UploadvideoController extends CommonController
{

    public function create(Request $request)
    {
        $maxSize = 50 * 1024; // 50MB
        // mimes 会读取文件真实内容判断 MIME，防止改扩展名绕过
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:' . $maxSize . '|mimes:mp4',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => '只支持 MP4 格式，且文件大小不能超过50MB'], 422);
        }
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $destinationPath = public_path('video-files');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // 文件名：英文/数字短横线 + 时间戳 + 随机串，避免中文、空格和同名覆盖
            $slug = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            if ($slug === '') {
                $slug = 'video';
            }
            $fileName = $slug . '-' . date('YmdHis') . '-' . Str::random(6) . '.mp4';
            $file->move($destinationPath, $fileName);

            $videoFilePath = 'video-files/' . $fileName;
            return response()->json(['video_path' => '/'.$videoFilePath]);
        }

        return response()->json(['error' => '未上传文件。']);
    }
}

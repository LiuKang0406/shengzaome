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
        // 允许 mp4 / webm / mov / m4v（前端根据扩展名决定播放或下载）
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:' . $maxSize . '|mimes:mp4,webm,mov,m4v,ogg',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => '支持 MP4 / WebM / MOV / M4V / OGG，且文件大小不能超过 50MB'], 422);
        }
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $destinationPath = public_path('video-files');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // 保留原始扩展名（不强制改 mp4），让前端能判断播放/下载
            $ext = strtolower($file->getClientOriginalExtension() ?: 'mp4');
            if (!in_array($ext, ['mp4','webm','mov','m4v','ogg'])) {
                $ext = 'mp4';
            }
            $slug = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            if ($slug === '') {
                $slug = 'video';
            }
            $fileName = $slug . '-' . date('YmdHis') . '-' . Str::random(6) . '.' . $ext;
            $file->move($destinationPath, $fileName);

            $videoFilePath = 'video-files/' . $fileName;
            return response()->json(['video_path' => '/'.$videoFilePath]);
        }

        return response()->json(['error' => '未上传文件。']);
    }
}

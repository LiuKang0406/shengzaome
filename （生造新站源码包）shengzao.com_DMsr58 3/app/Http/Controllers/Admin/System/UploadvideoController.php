<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Image;
use App\Models\Watermark;
use Illuminate\Support\Facades\Validator;

class UploadvideoController extends CommonController
{

    public function create(Request $request)
    {
        $maxSize = 50 * 1024; 
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:' . $maxSize,
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors();
            return response()->json(['error' => '上传的文件大小不能超过50MB'], 422); // 返回第一个文件大小超过限制的错误信息
        }
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $destinationPath = public_path('video-files');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $fileName = $file->getClientOriginalName();
            $file->move($destinationPath, $fileName);

            $videoFilePath = 'video-files/' . $fileName;
            return response()->json(['video_path' => '/'.$videoFilePath]);
        }

        return response()->json(['error' => '未上传文件。']);
    }
}

<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class UploadpdfController extends CommonController
{

    public function create(Request $request)
    {
        $maxSize = 20 * 1024; // 20MB
        // mimes 读取真实 MIME，防止改扩展名绕过
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:' . $maxSize . '|mimes:pdf',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => '只支持 PDF 格式，且文件大小不能超过20MB'], 422);
        }
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $destinationPath = public_path('downloads/manuals');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // 文件名：英文/数字短横线 + 时间戳 + 随机串，避免中文、空格和同名覆盖
            $slug = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            if ($slug === '') {
                $slug = 'manual';
            }
            $fileName = $slug . '-' . date('YmdHis') . '-' . Str::random(6) . '.pdf';
            $file->move($destinationPath, $fileName);

            $pdfPath = '/downloads/manuals/' . $fileName;
            return response()->json(['url' => $pdfPath, 'pdf_path' => $pdfPath]);
        }

        return response()->json(['error' => '未上传文件。'], 422);
    }
}

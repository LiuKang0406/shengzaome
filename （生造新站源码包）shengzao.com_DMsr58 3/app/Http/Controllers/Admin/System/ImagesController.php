<?php

namespace App\Http\Controllers\Admin\System;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\File;

use App\Http\Controllers\Controller;

class ImagesController extends Controller
{
    public function index(Request $request)
    {
        $uploadsPath = public_path('Uploads'); // 指定 uploads 目录的路径
        $folders = glob($uploadsPath . '/*', GLOB_ONLYDIR); // 获取 uploads 目录下的所有文件夹

        $resultFiles = [];

        foreach ($folders as $folder) {
            $folderName = basename($folder); // 获取文件夹名称
            $files = glob($folder . '/*'); // 获取文件夹下的所有文件

            $resultFiles[$folderName] = count($files); // 将文件夹名称和文件数量添加到结果数组中
        }

        $files = [];
        $publicPath = public_path('Uploads');

        // 获取 uploads 文件夹下的所有文件夹
        $folders = File::directories($publicPath);

        foreach ($folders as $folder) {
            // 获取文件夹下的所有图片文件
            $images = File::files($folder);
            foreach ($images as $image) {
                // 获取图片的信息
                $fileSize = round(File::size($image) / 1024, 2); // 文件大小（KB）
                $imageInfo = getimagesize($image); // 图片信息
                $imageFormat = image_type_to_extension($imageInfo[2]); // 图片格式
                $imageName = pathinfo($image)['basename']; // 图片名称
                $folderName = basename($folder); // 获取所属文件夹名称
                $fileCreationTime = filectime($image); // 图片的生成时间
                // 存储图片信息
                $files[] = [
                    'imgUrl'=>str_replace(public_path(), '', $image),
                    'path' => $image,
                    'size' => $fileSize,
                    'width' => $imageInfo[0],
                    'height' => $imageInfo[1],
                    'format' => $imageFormat,
                    'name' => $imageName,
                    'folder' => $folderName, // 添加所属文件夹字段
                    'fileCreationTime'=>date('Y-m-d H:i:s',$fileCreationTime)
                ];
            }
        }
        // 按照图片的生成时间进行排序
        usort($files, function ($a, $b) {
            return strtotime($b['fileCreationTime']) - strtotime($a['fileCreationTime']);
        });

        // 分页显示图片信息
        $files = array_chunk($files, 10);
        $currentPage = request()->query('page', 1);
        $currentPageFiles = $files[$currentPage - 1] ?? [];

        return view('Admin/System/Images/Images', ['resultFiles' => $resultFiles,'currentPageFiles'=>$currentPageFiles,'currentPage'=>$currentPage,'files'=>$files]);
    }
}

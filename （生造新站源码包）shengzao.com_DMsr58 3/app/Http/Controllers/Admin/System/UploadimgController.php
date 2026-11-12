<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Image;
use App\Models\Watermark;

class UploadimgController extends CommonController
{
    // 常规上传图片 无缩略图
    public function index(Request $request){
        // null 保护：hasFile 返回 false OR file 对象为 null OR isValid 失败
        if (!$request->hasFile('file')) { return ['state' => 0,'info' => "没有发现文件"]; }
        $pic = $request->file('file');
        if ($pic === null || $pic->isValid() === false) { return ['state' => 0,'info' => "没有发现文件"]; }

        // 获取上传的文件对象
        $pic = $request->file('file');
        $size= $pic->getSize();
        // 获取上传的文件的后缀
        $ext = $pic->getClientOriginalExtension();
        if ($size > 2097152) {
            return ['state' => 0,'info' => "单张图片大小不得超过2MB,请压缩后再上传"];
        }
        if (!in_array(strtolower($ext), ['jpg','jpeg','png','gif'])) {
            return ['state' => 0,'info' => "图片格式必须为[jpg,jpeg,png,gif]格式"];
        }else{
            // 拼装出你需要使用的文件名
            $path ='/Uploads/'.$request->file('file')->store('images');
            // 图片设置水印

            // 水印位置 正文图集上传水印------------------------
            // 先判断是不是正文多图上传类目
            $item=$request->input('item');
            if(isset($item)==true && $item=='uploadimglist'){
                // 多图上传区间加水印--------------------------------------
                $watermark=new Watermark();
                $watermark=$watermark->first();
                $img = Image::make(public_path($path));
                // 加水印
                if($watermark->watermark_state==1){ // 判断水印图片是否开启
                    if($watermark->watermark_image!=''){ // 判断水印图片是否存在
                        if($watermark->watermark_location=='center'){
                            $img->insert(public_path($watermark->watermark_image), 'center', 10, 10);
                        }
                        if($watermark->watermark_location=='leftdown'){
                            $img->insert(public_path($watermark->watermark_image), 'bottom-left', 10, 10);
                        }
                        if($watermark->watermark_location=='rightbottom'){
                            $img->insert(public_path($watermark->watermark_image), 'bottom-right', 10, 10);
                        }
                        if($watermark->watermark_location=='righttop'){
                            $img->insert(public_path($watermark->watermark_image), 'top-right', 10, 10);
                        }
                        if($watermark->watermark_location=='lefttop'){
                            $img->insert(public_path($watermark->watermark_image), 'top-left', 10, 10);
                        }
                    }
                }
                $img->save();
            }
            // 水印位置 正文图集上传水印------------------------
            return ['state' => 1,'imgUrl'=>$path,'info' => "上传成功"];
        }
    }


    // 带缩略图模式
    public function uploadimg_hasthumb(Request $request){
        // null 保护前置（必须在所有业务逻辑之前）
        if (!$request->hasFile('file')) { return ['state' => 0,'info' => "没有发现文件"]; }
        $pic = $request->file('file');
        if ($pic === null || $pic->isValid() === false) { return ['state' => 0,'info' => "没有发现文件"]; }

        // 1、判断水印是否开启
        // 2、判断水印图片是否存在
        $watermark=new Watermark();
        $watermark=$watermark->first();

        // 获取上传的文件对象
        $size= $pic->getSize();
        // 获取上传的文件的后缀
        $ext = $pic->getClientOriginalExtension();

        if ($size > 2097152) {
            return ['state' => 0,'info' => "单张图片大小不得超过2MB,请压缩后再上传"];
        }
        if (!in_array(strtolower($ext), ['jpg','jpeg','png','gif'])) {
            return ['state' => 0,'info' => "图片格式必须为[jpg,jpeg,png,gif]格式"];
        }else{

            // 拼装出你需要使用的文件名
            $litpic ='/Uploads/'.$request->file('file')->store('litpic'); // 小图
            $bigpic ='/Uploads/'.$request->file('file')->store('bigpic'); // 小图


            $img = Image::make(public_path($litpic));   //小图
            // 缩略图等比缩放

            $img->resize(875, null, function ($constraint) {
                $constraint->aspectRatio();
            });


            // 先缩放 后加水印
            if($watermark->watermark_state==1){ // 判断水印图片是否开启
                if($watermark->watermark_image!=''){ // 判断水印图片是否存在
                    if($watermark->watermark_location=='center'){
                        $img->insert(public_path($watermark->watermark_image), 'center', 10, 10);
                    }
                    if($watermark->watermark_location=='leftdown'){
                        $img->insert(public_path($watermark->watermark_image), 'bottom-left', 10, 10);
                    }
                    if($watermark->watermark_location=='rightbottom'){
                        $img->insert(public_path($watermark->watermark_image), 'bottom-right', 10, 10);
                    }
                    if($watermark->watermark_location=='righttop'){
                        $img->insert(public_path($watermark->watermark_image), 'top-right', 10, 10);
                    }
                    if($watermark->watermark_location=='lefttop'){
                        $img->insert(public_path($watermark->watermark_image), 'top-left', 10, 10);
                    }
                }
            }
            $img->save();

            // 大图-----------------------------------------------
            $img = Image::make(public_path($bigpic));   //大图
            if($watermark->watermark_state==1){ // 判断水印图片是否开启
                if($watermark->watermark_image!=''){ // 判断水印图片是否存在
                    if($watermark->watermark_location=='center'){
                        $img->insert(public_path($watermark->watermark_image), 'center', 10, 10);
                    }
                    if($watermark->watermark_location=='leftdown'){
                        $img->insert(public_path($watermark->watermark_image), 'bottom-left', 10, 10);
                    }
                    if($watermark->watermark_location=='rightbottom'){
                        $img->insert(public_path($watermark->watermark_image), 'bottom-right', 10, 10);
                    }
                    if($watermark->watermark_location=='righttop'){
                        $img->insert(public_path($watermark->watermark_image), 'top-right', 10, 10);
                    }
                    if($watermark->watermark_location=='lefttop'){
                        $img->insert(public_path($watermark->watermark_image), 'top-left', 10, 10);
                    }
                }
            }
            // 缩略图等比缩放
            $img->save();

            $imgarr=[
                'litpic'=>$litpic,
                'bigpic'=>$bigpic
            ];
            return ['state' => 1,'imgUrl'=>$imgarr,'info' => "上传成功"];
        }
    }

    // 富文本编辑器图片上传 含多图模式
    public function uploadimg_richtext(Request $request){
        if (!$request->hasFile('file')) { return ['state' => 0,'info' => "没有发现文件"]; }
        $pic = $request->file('file');
        if ($pic === null || $pic->isValid() === false) { return ['state' => 0,'info' => "没有发现文件"]; }
        // 获取上传的文件对象
        $pic = $request->file('file');
        $size= $pic->getSize();
        // 获取上传的文件的后缀
        $ext = $pic->getClientOriginalExtension();
        if ($size > 2097152) {
            return ['state' => 0,'info' => "单张图片大小不得超过2MB,请压缩后再上传"];
        }
        if (!in_array(strtolower($ext), ['jpg','jpeg','png','gif'])) {
            return ['state' => 0,'info' => "图片格式必须为[jpg,jpeg,png,gif]格式"];
        }else{
            $path ='/Uploads/'.$request->file('file')->store('images');

            $item=$request->input('item');
            if(isset($item)==true && $item=='article'){
                // 多图上传区间加水印--------------------------------------
                $watermark=new Watermark();
                $watermark=$watermark->first();
                $img = Image::make(public_path($path));
                // 加水印
                if($watermark->watermark_state==1){ // 判断水印图片是否开启
                    if($watermark->watermark_image!=''){ // 判断水印图片是否存在
                        if($watermark->watermark_location=='center'){
                            $img->insert(public_path($watermark->watermark_image), 'center', 10, 10);
                        }
                        if($watermark->watermark_location=='leftdown'){
                            $img->insert(public_path($watermark->watermark_image), 'bottom-left', 10, 10);
                        }
                        if($watermark->watermark_location=='rightbottom'){
                            $img->insert(public_path($watermark->watermark_image), 'bottom-right', 10, 10);
                        }
                        if($watermark->watermark_location=='righttop'){
                            $img->insert(public_path($watermark->watermark_image), 'top-right', 10, 10);
                        }
                        if($watermark->watermark_location=='lefttop'){
                            $img->insert(public_path($watermark->watermark_image), 'top-left', 10, 10);
                        }
                    }
                }
                $img->save();
            }



            return ['state' => 1,'location' =>$path];
        }
    }


}

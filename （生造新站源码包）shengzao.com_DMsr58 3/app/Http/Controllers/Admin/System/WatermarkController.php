<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Watermark;
use Illuminate\Http\Request;

class WatermarkController extends CommonController
{
    public function index(Request $request){
        $watermark=new Watermark();
        $res=$watermark->first();
        if($res==null){
            $data=[
                'watermark_state'=>'0',
                'watermark_image'=>'',
                'watermark_location'=>'rightbottom'
            ];
            $res=$watermark->insert($data);
            $res=$watermark->first();
        }
        return view('Admin/System/Watermark/Watermark',['watermark'=>$res]);
    }

    public function watermark_update(Request $request){
        $watermark=new Watermark();
        $watermark=$watermark->first();
        $data=$request->input();
        $res=$watermark->where('id',$watermark->id)->update($data);
        if($res){
            parent::addLog("修改了图片水印设置");  // 日志写入
            return ['state'=>"1",'info'=>'修改成功'];
        }else{
            return ['state'=>"0",'info'=>'修改失败，请联系管理员'];
        }
    }
   
}

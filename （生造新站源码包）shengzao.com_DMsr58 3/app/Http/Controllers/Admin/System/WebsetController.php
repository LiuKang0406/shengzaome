<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Webset;
use Illuminate\Http\Request;

class WebsetController extends CommonController
{
    public function index(Request $request){
        $webset=new Webset();
        $res=$webset->first();
        if($res!=null){
            $res=json_decode($res->webset);
        }else{
            $data=[
                "web_name"=>"",
                "web_logo"=>"",
                "web_title"=>"",
                "web_keywords"=>"",
                "web_description"=>"",
                "web_url"=>"",
                "web_record"=>"",
                "web_copyright"=>"",
                "web_indextemplate"=>"",
                "content"=>""
            ];
            $webset->webset=json_encode($data);
            $webset->save();
            $res=json_decode($webset->first()->webset);
        }
        return view('Admin/System/Webset/Webset',['webset'=>$res]);
    }

    public function webset_update(Request $request){
        $webset=new Webset();
        $webset=$webset->first();
        $webset->webset=json_encode($request->input());
        $res=$webset->save();
        if($res){
            parent::addLog("修改了网站设置");  // 日志写入
            return ['state'=>'1','info'=>'修改成功'];
        }else{
            return ['state'=>'0','info'=>'修改失败，请联系管理员'];
        }
    }
   
}

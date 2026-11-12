<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Set;
use Illuminate\Http\Request;

class SetController extends CommonController
{
    public function index(Request $request){
        $set=new Set();
        $res=$set->first();
        if($res!=null){
            $res=json_decode($res->set);
        }else{
            $data=[
                "web_state"=>"1",
                'web_state_tip'=>'',
                "kf_state"=>"0",
                "kf_qq"=>"",
                "message_state"=>"0",
                "comment_state"=>"0",
                "article_picturestate"=>'0',
                "registe_state"=>"0",
                "area_state"=>"0",
                "baidu_sem"=>"",
                "baiduts_state"=>"0",
                "baiduts_api"=>'',
                "ai_url"=>'',
                "other_code"=>""
            ];
            $set->set=json_encode($data);
            $set->save();
            $res=json_decode($set->first()->set);
        }


        return view('Admin/System/Set/Set',['set'=>$res]);
    }

    public function set_update(Request $request){
        $set=new Set();
        $set=$set->first();
        $data=$request->input();
        if($data['web_state']=='1'){
            $data['web_state_tip']='';
        }
        $set->set=json_encode($data);
        $res=$set->save();
        if($res){
            parent::addLog("修改了系统设置");  // 日志写入
            return ['state'=>'1','info'=>'修改成功'];
        }else{
            return ['state'=>'0','info'=>'修改失败，请联系管理员'];
        }
    }

}

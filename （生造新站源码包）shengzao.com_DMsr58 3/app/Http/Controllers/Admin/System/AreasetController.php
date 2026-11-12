<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Areaset;
use Illuminate\Http\Request;

class AreasetController extends CommonController
{
  
    // 分地域模板关键词设置
    public function index(Request $request){
        $area_set=new Areaset();
        $res=$area_set->first();
        if($res!=null){
            $res=json_decode($res->area_set);
        }else{
            $data=[
                "all_title"=>"",
                'all_keywords'=>'',
                "all_description"=>"",
                "all_template"=>"Home/Areaall",
                "area_title"=>"",
                "area_keywords"=>"",
                "area_description"=>'',
                "area_tmplate"=>"Home/Area",
                "area_tmplate_article"=>""
            ];
            $area_set->area_set=json_encode($data);
            $area_set->save();
            $res=json_decode($area_set->first()->area_set);
        }
        return view('Admin/System/Areaset/Area_set',['area_set'=>$res]);
    }

    public function area_set_update(Request $request){
        $data=$request->input();
        $area_set=new Areaset();
        $area_set=$area_set->first();
        $area_set->area_set=json_encode($data);
        $res= $area_set->save();
        if($res){
            parent::addLog("修改了区域设置");  // 日志写入
            return ['state'=>'1','info'=>'修改成功'];
        }else{
            return ['state'=>'0','info'=>'修改失败，请联系管理员'];
        }
    }

}

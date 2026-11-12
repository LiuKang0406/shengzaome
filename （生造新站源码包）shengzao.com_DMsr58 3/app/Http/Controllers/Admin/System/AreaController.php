<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends CommonController
{
    public function index(Request $request,$id=0){
        $list=Area::area($area_parent_id=$id,$sort="sort",$order="desc",$num=50);
        return view('Admin/System/Area/Area',['list'=>$list,'bread'=>$id]);
    }

    public function area_state_update(Request $request){
        $id=$request->input('id');
        $state=$request->input('state');
        $res=Area::area_state($id,$state);
        if($res){
            parent::addLog("修改了推广区域的状态信息");  // 日志写入
            return ['state'=>'1','info'=>'修改成功'];
        }else{
            return ['state'=>'0','info'=>'修改失败,请联系管理员'];
        }
    }

    public function area_open_all(){
        $res=new Area();
        $count=$res->where('state','0')->count('state');
        if($count>0){
            $res->where('state','0')->update(['state'=>'1']);
        }
        parent::addLog("打开了全国区域推广");  // 日志写入
        return back();
    }

    public function area_sort_update(Request $request){
        $data=$request->input('arr');
        $area=new Area();
        $res =$area->updateBatch($data);
        if($res){
            parent::addLog("批量更新了区域排序");  // 日志写入
            return ['state'=>'1','info'=>'更新成功'];
        }else{
            return ['state'=>'0','info'=>'更新失败'];
        }
    }

}

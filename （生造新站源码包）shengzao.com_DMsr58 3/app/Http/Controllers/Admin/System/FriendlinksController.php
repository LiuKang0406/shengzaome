<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Friendlinks;
use Illuminate\Http\Request;

class FriendlinksController extends CommonController
{
    public function index(){
        $friendlinks=new Friendlinks();
        $list=$friendlinks->orderBy('sort','desc')->paginate(10);
        return view('Admin/System/Friendlinks/Friendlinks',['list'=>$list,'keywords'=>""]);
    }

    // 搜索友情链接
    public function friendlinks_search(Request $request){
        $res=$request->input();
        $friendlinks=new Friendlinks();
        $list=$friendlinks->where(function ($query) use ($res){
            $query->Where('url', 'like', "%{$res['keywords']}%")
            ->orWhere('link_name', 'like', "%{$res['keywords']}%");
        })->orderBy('sort','desc')->paginate('10');
        return view('Admin/System/Friendlinks/Friendlinks',['list'=>$list,'keywords'=>$res['keywords']]);
    }

    // 创建友情链接
    public function friendlinks_create(Request $request){
        $friendlinks=new Friendlinks();
        $data=$request->input();
        if($data['sort']==''){
           $data['sort']=1;
        }
        $res=$friendlinks->insert($data);
        if($res){
            parent::addLog("创建了一个友链");  // 日志写入
            return ['state'=>"1",'info'=>"创建成功"];
        }else{
            return ['state'=>"0",'info'=>"创建失败"];
        }
    }

    // 更新排序
    public function friendlinks_sort_update(Request $request){
        $data=$request->input('arr');
        if(count($data)==0){
            return ['state'=>'0','info'=>'更新失败，请至少更新一个排序'];
        }
        $friendlinks=new Friendlinks();
        $res=$friendlinks->updateBatch($data);
        if($res){
            parent::addLog("批量更新了友链排序");  // 日志写入
            return ['state'=>'1','info'=>'更新成功'];
        }else{
            return ['state'=>'0','info'=>'更新失败'];
        }
    }

    // 修改友情链接
    public function friendlinks_info_update(Request $request){
        $friendlinks=new Friendlinks();
        $data=$request->input();
        $id=$request->input('id');
        unset($data['id']);
        $res=$friendlinks->where('id',$id)->update($data);
        if($res){
            parent::addLog("修改了友情链接");  // 日志写入
            return ['state'=>'1','info'=>'更新成功'];
        }else{
            return ['state'=>'0','info'=>'更新失败'];
        }
    }

    // 删除多个友情链接
    public function friendlinks_delete(Request $request){
        $data=$request->input();
        $friendlinks=new Friendlinks();
        $res=$friendlinks->whereIn('id',$data['id'])->delete();
        if($res){
            parent::addLog("删除了多个友情链接");  // 日志写入
            return ['state'=>'1','info'=>'删除成功'];
        }else{
            return ['state'=>'0','info'=>'删除失败'];
        }
    }

    // 单个删除友链
    public function friendlinks_delete_one(Request $request){
        $id=$request->input('id');
        $friendlinks=new Friendlinks();
        $res=$friendlinks->where('id',$id)->delete();
        if($res){
            parent::addLog("删除了一个友情链接");  // 日志写入
            return ['state'=>'2','info'=>'删除成功','url'=>route('friendlinks.index')];
        }else{
            return ['state'=>'0','info'=>'删除失败'];
        }
    }
}

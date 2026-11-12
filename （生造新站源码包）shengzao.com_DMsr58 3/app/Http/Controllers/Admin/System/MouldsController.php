<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use App\Models\Moulds;
use App\Models\Fields;
use App\Models\Articlemfids;
use App\Models\Column;
use Exception;
class MouldsController extends CommonController
{
    public function index(){
        $list=Moulds::withCount('fields')->paginate(10);
        return view('Admin/System/Moulds/Moulds',['list'=>$list]);
    }

    public function create(Request $request){
        $data=$request->input();
        try {
            $res=Moulds::where('mouldname',$data['mouldname'])->first();
            if($res){
                return response()->json(['info' => '模型名称已经存在了'], 201);
            }
            $res=Moulds::where('mouldfields',$data['mouldfields'])->first();
            if($res){
                return response()->json(['info' => '模型字段已经存在了'], 201);
            }
            $res=Moulds::insert([
                'mouldname'=>$data['mouldname'],
                'mouldfields'=>'modcfg_'.$data['mouldfields'],
                "created_at"=>date('Y-m-d H:i:s',time())
            ]);
            if($res){
                return response()->json(['info' => '创建成功'], 200);
            }
        } catch (Exception $e) {
            return response()->json(['info' => '系统出错了'], 201);
        }
    }

    public function delete(Request $request){
        $id=$request->input('id');
        $moulds       = new Moulds;
        $fields       = new Fields;
        $articlemfids = new Articlemfids;

        # 1、先删除模型
        $fieldCfgs=$fields->where('mouldsid',$id)->pluck('fieldconfig')->toArray();
        $column=(new Column)->where('mouldsid',$id)->first();
        if($column){
            $request->session()->flash('error', '删除失败,当前模型下存在关联栏目，请先删除栏目以及栏目下的文章');
            return redirect()->route('moulds.index');
        }
        $moulds->where('id',$id)->delete();
        # 2、再删除字段
        $fields->where('mouldsid',$id)->delete();
        # 再删除字段关联的文章
        if($fieldCfgs){
            $articlemfids->whereIn('conf_name',$fieldCfgs)->delete();
        }
        $request->session()->flash('tip', '删除成功');
        return redirect()->route('moulds.index');
    }
}

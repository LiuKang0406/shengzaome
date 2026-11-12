<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use App\Models\Fields;
use App\Models\Moulds;
use App\Models\Articlemfids;
use App\Models\Column;
use Exception;

class FieldsController extends CommonController
{
    public function index($id){
        $list=Fields::with('moulds')->where('mouldsid',$id)->paginate(20);
        $moulds=Moulds::find($id);
        return view('Admin/System/Fields/Fields',['list'=>$list,'moulds'=>$moulds]);
    }

    public function create(Request $request){
        $data=$request->input();
        try {
            $res=Fields::where('fieldname',$data['fieldname'])->first();
            if($res){
                return response()->json(['info' => '自动名称已经存在'], 201);
            }
            $res=Fields::where('fieldconfig',$data['fieldconfig'])->first();
            if($res){
                return response()->json(['info' => '调用字段名称已经存在了'], 201);
            }
            $res=Fields::insert([
                'mouldsid'=>$data['mouldsid'],
                'fieldname'=>$data['fieldname'],
                'fieldtype'=>$data['fieldtype'],
                'fieldconfig'=>'arccfg_'.$data['fieldconfig'],
                'fieldtypeoption'=>$data['fieldtypeoption'],
                'fieldtypedefaultvalue'=>$data['fieldtypedefaultvalue'],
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
        $fields       = new Fields;
        $articlemfids = new Articlemfids;

        $fieldCfgs=$fields->where('mouldsid',$id)->pluck('fieldconfig')->toArray();
        $fields->where('id',$id)->delete();

        $articlemfids->whereIn('conf_name',$fieldCfgs)->delete();

        $request->session()->flash('tip', '删除成功');
        return redirect()->route('moulds.index');
    }

}

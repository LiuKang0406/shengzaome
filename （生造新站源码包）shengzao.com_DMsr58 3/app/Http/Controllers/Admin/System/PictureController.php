<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Picture;
use Illuminate\Http\Request;

class PictureController extends CommonController
{
    public function store(){

    }

    public function index(Request $request){
        $picture=new Picture();
        $picture=$picture->orderBy('id','desc')->paginate(10);
        $key=['key'=>""];
        $picture_item=config('picture.picture_item');
        return view('Admin/System/Picture/Picture',['list'=>$picture,'key'=>$key,'picture_item'=>$picture_item]);
    }

    public function picture_create_view(){
        $picture_item=config('picture.picture_item');
        return view('Admin/System/Picture/Picture_create',['picture_item'=>$picture_item]);
    }

    public function picture_create(Request $request){
        $data=$request->input();
        $picture=new Picture();
        $res= $picture->insert($data);
        if($res){
            parent::addLog("创建了一个图片");  // 日志写入
            return ['state'=>'2','info'=>'创建成功，即将发生跳转','url'=>route('picture.index')];
        }else{
            return ['state'=>'0','info'=>'创建失败，请联系管理员'];
        }
    }

    public function picture_delete_one(Request $request){
        $id=$request->input('id');
        $picture=new Picture();
        $res=$picture->where('id',$id)->delete();
        if($res){
            parent::addLog("删除了一个图片");  // 日志写入
            return ['state'=>'2','info'=>'删除成功','url'=>route('picture.index')];
        }else{
            return ['state'=>'0','info'=>'删除失败，请联系管理员'];
        }
    }

    public function picture_update_view(Request $request,$id){
        $picture_item=config('picture.picture_item');
        $picture=new Picture();
        $picture=$picture->find($id);
        $picture_item=config('picture.picture_item');
        return view('Admin/System/Picture/Picture_update_view',['picture_item'=>$picture_item,'picture'=>$picture,'picture_item'=>$picture_item]);
    }

    public function picture_update(Request $request){
        $data=$request->input();
        $picture=new Picture();
        $id=$data['id'];
        unset($data['id']);
        $res= $picture->where('id',$id)->update($data);
        if($res){
            parent::addLog("修改了一个图片");  // 日志写入
            return ['state'=>'2','info'=>'修改成功，即将发生跳转','url'=>route('picture.index')];
        }else{
            return ['state'=>'0','info'=>'修改失败，请联系管理员'];
        }
    }

    public function picture_delete(Request $request){
        $data=$request->input();
        $picture=new Picture();
        $res= $picture->whereIn('id',$data['id'])->delete();
        if($res){
            parent::addLog("批量删除了一批图片");  // 日志写入
            return ['state'=>'2','info'=>'删除成功','url'=>route('picture.index')];
        }else{
            return ['state'=>'0','info'=>'删除失败，请联系管理员'];
        }
    }

    public function picture_search(Request $request){
        $data=$request->input();
        $picture=new Picture();
        if(isset($data['key'])==null){
            $key=['key'=>""];
            return redirect()->route('picture.index');
        }else{
            $key=['key'=>$data['key']];
            $picture =  $picture->where('title','like','%'.$data['key'].'%')
                                ->orWhere('position','like','%'.$data['key'].'%')
                                ->orWhere('call_field','like','%'.$data['key'].'%')
                                ->orWhere('remark','like','%'.$data['key'].'%')
                                ->orderBy('id','desc')
                                ->paginate(10);
        }
        return view('Admin/System/Picture/Picture',['list'=>$picture,'key'=>$key]);
    }

}

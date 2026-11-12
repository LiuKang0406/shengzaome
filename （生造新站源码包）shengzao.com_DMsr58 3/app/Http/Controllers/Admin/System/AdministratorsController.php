<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use App\Models\Administrators;

class AdministratorsController extends CommonController
{
    public function index(){
        $administrators=new Administrators();
        $list=$administrators->orderBy('type','asc')->paginate(100);
        return view('Admin/System/Administrators/Administrators',['list'=>$list]);
    }

    public function administrators_create(Request $request){   
         $data=$request->input();
         $administrators=new Administrators();
         $res=$administrators->where('username',$data['username'])->first();
         if($res){
            parent::addLog("创建管理员失败，存在重复的登录账号");  // 日志写入
            return ['state'=>'0','info'=>'创建失败，存在重复的登录账号，换一个试试！'];
         }

         $res=$administrators->where('writer',$data['writer'])->first();
         if($res){
            return ['state'=>'0','info'=>'创建失败，存在重复的笔名，换一个试试！'];
         }

         $data['type']='1'; //默认为普通管理员
         $data['password']=MD5(MD5($data['password']));
         $data['created_at']=date('Y-m-d H:i:s',time());
         $res=$administrators->insert($data);
         if($res){
            parent::addLog("创建管理员成功");  // 日志写入
            return ['state'=>'2','info'=>'创建成功','url'=>route('administrators.index')];
         }else{
            return ['state'=>'0','info'=>'创建失败'];
         }
    }

    public function administrators_delete_one(Request $request){
        $id=$request->input('id');
        $administrators=new Administrators();
        $res=$administrators->find($id);
        if($res->type==0){
            parent::addLog("删除失败，超级管理员账号不能被删除");  // 日志写入
            return ['state'=>'0','info'=>'删除失败，超级管理员账号不能被删除'];
        }else{
            $res=$res->delete();
            if($res){
                parent::addLog("删除了一个管理员");  // 日志写入
                return ['state'=>'2','info'=>'删除成功','url'=>route('administrators.index')];
            }else{
                return ['state'=>'0','info'=>'删除失败，请联系管理员'];
            }
        }
    }

    public function administrators_userinfo(Request $request){
        $id=$request->input('id');
        $administrators=new Administrators();
        $res=$administrators->find($id);
        if($res){
            return $res;
        }
    }
    
    public function administrators_update(Request $request){
        $data=$request->input();
        $id=$data['id'];
        unset($data['id']);
        $administrators=new Administrators();
        $res=$administrators->where('id',$id)->update($data);
        if($res){
            parent::addLog("修改了一个管理员信息");  // 日志写入
            return ['state'=>'2','info'=>'修改成功','url'=>route('administrators.index')];
        }else{
            return ['state'=>'0','info'=>'修改失败，请联系管理员'];
        }
    }

    public function administrators_update_pwd(Request $request){
        $data=$request->input();
        $administrators=new Administrators();
        $res=$administrators->where('id',$data['id'])->update([
            'password'=>MD5(MD5($data['password']))
        ]);
        if($res){
            parent::addLog("修改了一个管理员登录密码");  // 日志写入
            return ['state'=>'2','info'=>'修改成功','url'=>route('administrators.index')];
        }else{
            return ['state'=>'0','info'=>'修改失败，请联系管理员'];
        }
    }
}

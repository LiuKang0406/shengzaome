<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends CommonController
{
    public function index(Request $request){
        $member=new Member();
        $key=$request->input('key');
        if($key==null){
            $key=['key'=>''];
            $list=$member->orderBy('id','desc')->paginate(10);
        }else{
            $key=['key'=>$key];
            $list=$member->orderBy('id','desc')
            ->orderBy('id','desc')
            ->where('username','like','%'.$key['key'].'%')
            ->orWhere('tel','like','%'.$key['key'].'%')
            ->orWhere('email','like','%'.$key['key'].'%')
            ->paginate(10);
        }
        return view('Admin/System/Member/Member',['list'=>$list,'key'=>$key]);
    }

    public function member_delete(Request $request){
        $data=$request->input();
        $member=new Member();
        $res=$member->whereIn('id',$data['id'])->delete();
        if($res){
            parent::addLog("批量删除了一批会员");  // 日志写入
            return ['state'=>'2','info'=>'删除成功','url'=>route('member.index')];
        }else{
            return ['state'=>'0','info'=>'删除失败'];
        }
    }

    public function member_delete_one(Request $request){
        $id=$request->input('id');
        $member=new Member();
        $res=$member->find($id);
        $res=$res->delete();
        if($res){
            parent::addLog("删除了一个会员");  // 日志写入
            return ['state'=>'2','info'=>'删除成功，即将跳转','url'=>route('member.index')];
        }else{
            return ['state'=>'0','info'=>'删除失败，请联系管理员'];
        }
    }

    public function member_userinfo(Request $request){
        $id=$request->input('id');
        $member=new Member();
        $res=$member->find($id);
        if($res){
            return $res;
        }
    }

    public function member_update(Request $request){
        $data=$request->input();
        $member=new Member();

        $id=$data['id'];
        unset($data['id']);
        if($data['password']==''){
            unset($data['password']);
        }else{
            $data['password']=MD5(MD5($data['password']));
        }

        $res=$member->where('id','!=',$id)->where('username',$data['username'])->first();

        if($res){
           return ['state'=>'0','info'=>'修改失败，存在重复的会员账号，换一个试试！'];
        }

        $res=$member->where('id',$id)->update($data);
        if($res){
            parent::addLog("修改了一个会员");  // 日志写入
            return ['state'=>'2','info'=>'修改成功，即将跳转','url'=>route('member.index')];
        }else{
            return ['state'=>'0','info'=>'修改失败，请联系管理员'];
        }
    }
    
    public function member_create(Request $request){
        $data=$request->input();
        $member=new Member();
        $res=$member->where('username',$data['username'])->first();
        if($res){
           return ['state'=>'0','info'=>'创建失败，存在重复的会员账号，换一个试试！'];
        }

        if($data['tel']!=''){
            $res=$member->where('tel',$data['tel'])->first();
            if($res){
               return ['state'=>'0','info'=>'创建失败，存在重复的手机号码，换一个试试！'];
            }
        }
        
        if($data['email']!=''){
            $res=$member->where('email',$data['email'])->first();
            if($res){
                return ['state'=>'0','info'=>'创建失败，存在重复的邮箱地址，换一个试试！'];
            }
        }

        $data['item']='0'; //默认为系统会员

        $data['password']=MD5(MD5($data['password']));
        $data['created_at']=date('Y-m-d H:i:s',time());
        $res=$member->insert($data);
        if($res){
            parent::addLog("创建了一个会员");  // 日志写入
           return ['state'=>'2','info'=>'创建成功','url'=>route('member.index')];
        }else{
           return ['state'=>'0','info'=>'创建失败'];
        }
    }
}

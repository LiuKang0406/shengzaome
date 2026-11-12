<?php

namespace App\Http\Controllers\Admin\Login;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use App\Models\Administrators;

class LoginController extends CommonController
{
    public function index(){
        parent::addLog("访问了后台登录界面");  // 日志写入
        if (session()->has('administrators')) {
            return redirect()->route('admin.index');
        }
        return view('Admin/Login/Login');
    }

    public function login_verification(Request $request){
        $data=$request->input();
        $administrators=new Administrators();
        $admin=$administrators->where('username',$data['username'])->first();
        if($admin){
             if($admin->state==1){
                if( MD5(MD5($data['password'])) != ($admin->password) ){
                    parent::addLog("尝试登录，但是登录失败，密码错误");  // 日志写入
                    return ['state'=>'0','info'=>'登录失败，密码错误'];
                }else{
                    // 写入session
                    session(['administrators'=>$admin]);
                    parent::addLog("登录了网站"); // 日志写入
                    return ['state'=>'2','info'=>'登录成功，即将发生跳转','url'=>route('admin.index')];
                }
             }else{
                parent::addLog("尝试登录，但是登录失败，该账号已被禁用");  // 日志写入
                return ['state'=>'0','info'=>'登录失败，该账号已被禁用'];
             }
        }else{
            parent::addLog("尝试登录，但是登录失败，不存在该用户");  // 日志写入
            return ['state'=>'0','info'=>'登录失败，不存在该用户'];
        }
    }

    public function login_out(Request $request){
        parent::addLog("退出了登录"); // 日志写入
        $request->session()->forget('administrators');
        return redirect()->route('login.index');
    }
}

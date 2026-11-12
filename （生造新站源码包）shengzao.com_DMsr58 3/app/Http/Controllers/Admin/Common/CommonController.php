<?php
namespace App\Http\Controllers\Admin\Common;
use App\Http\Controllers\Controller;
use App\Models\Logs;
use Request;

class CommonController extends Controller
{
    public function  __construct(){
        
    }
    public function addLog($action=null){
        // 读取session
        $administrators=session('administrators'); 
        if($administrators==null){
            $username='暂无';
        }else{
            $username=$administrators->username;
        }
        $data=[
            "username"=>$username,
            "ip"  =>Request::ip(),
            'created_at'=>date('Y-m-d H:i:s',time()),
            "action"=>$action
        ];
        $logs=new Logs();
        $logs->insert($data);
    }
    
}

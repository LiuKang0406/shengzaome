<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use App\Models\Logs;

class LogsController extends CommonController
{
    public function index(){
        $logs=new Logs();
        $list=$logs->orderBy('id','desc')->paginate(10);
        return view('Admin/System/Logs/Logs',['list'=>$list]);
    }
    
    public function logs_destory(){
        $logs=new Logs();
        $count=$logs->count();
        if($count==0){
            return ['state'=>'0','info'=>'很抱歉，日志已经被清空了，暂时没有了'];
        } 
        $res=$logs->truncate();
        if($res){
            return ['state'=>'2','info'=>'日志已经为您全部清空','url'=>route('logs.index')];
        }else{
            return ['state'=>'0','info'=>'清空失败，请联系管理员'];
        }
    }
}

<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends CommonController
{
    public function index(Request $request){
        $message=new Message();
        $paginate_parm=[ //分页参数
            'key'=>"",
            'read_state'=>"",
            'created_at'=>""
        ];
        $list=$message->orderBy('id','desc')->paginate(10);
        return view('Admin/System/Message/Message',['list'=>$list,'paginate_parm'=>$paginate_parm]);
    }

    public function message_search(Request $request){
        $message=new Message();
        $data=$request->input();
        if($data['read_state']==null && $data['created_at']==null && $data['key']==null){
            return redirect()->route('message.index');
        }else{
            $where=[];
            $paginate_parm=[ //分页参数
                'key'=>"",
                'read_state'=>"",
                'created_at'=>""
            ];

            if($data['read_state']!=null){
                array_push($where,['read_state','=',$data['read_state']]);
                $paginate_parm['read_state']=$data['read_state'];
            }


            if($data['created_at']!=null){
                $time=explode(' 到 ',$data['created_at']);
                array_push($where,['created_at','>=',$time[0]],['created_at','<=',$time[1]]);
                $paginate_parm['created_at']=$data['created_at'];
            }
          
            if($data['key']!=null){
                $paginate_parm['key']=$data['key'];
                $key=$data['key'];
                $like='%'.$key.'%';
                $list=$message->orderBy('id','desc')
                ->where($where)
                ->where(function($query) use ($like){
                    $query->where('name','like',$like)
                          ->orWhere('tel','like',$like)
                          ->orWhere('email','like',$like)
                          ->orWhere('company','like',$like)
                          ->orWhere('product','like',$like)
                          ->orWhere('country','like',$like)
                          ->orWhere('title','like',$like)
                          ->orWhere('content','like',$like);
                })
                ->paginate(10);
            }else{
                $list=$message->orderBy('id','desc')
                              ->where($where)
                              ->paginate(10);
            }
        }
        
        return view('Admin/System/Message/Message',['list'=>$list,'paginate_parm'=>$paginate_parm]);
    }

    public function message_info(Request $request){
        $message=new Message();
        $id=$request->input('id');
        $res=$message->find($id);
        $res->read_state=1;
        $res->save();
        if($res){
            return $res;
        }
    }

    public function message_update(Request $request){
       $data=$request->input();
       $message=new Message();
       $id=$data['id'];
       unset($data['id']);
       $res=$message->find($id);
       $res->follower=$data['follower'];
       $res= $res->save();
       if($res){
            parent::addLog("分配了一个留言信息");  // 日志写入
            return ['state'=>'2','info'=>'分配成功','url'=>route('message.index')];
        }else{
            return ['state'=>'0','info'=>'分配失败，请联系管理员'];
        }
    }

    public function message_delete(Request $request){
        $data=$request->input();
        $message=new Message();
        $res=$message->whereIn('id',$data['id'])->delete();
        if($res){
            parent::addLog("批量删除了一批留言信息");  // 日志写入
            return ['state'=>'2','info'=>'删除成功','url'=>route('message.index')];
        }else{
            return ['state'=>'0','info'=>'删除失败'];
        }
    }

    public function message_delete_one(Request $request){
        $id=$request->input('id');
        $message=new Message();
        $res=$message->find($id);
        $res=$res->delete();
        if($res){
            parent::addLog("删除了一个留言信息");  // 日志写入
            return ['state'=>'2','info'=>'删除成功','url'=>route('message.index')];
        }else{
            return ['state'=>'0','info'=>'删除失败，请联系管理员'];
        }
    }
}

<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends CommonController
{
    public function index(Request $request){
        $page=new Page();
        $paginate_parm=[ //分页参数
            'state'=>"",
            'created_at'=>"",
            'key'=>"",
            'whole'=>true
        ];
        $list=$page->orderBy('id','desc')->paginate(10);
        return view('Admin/System/Page/Page',['list'=>$list,'paginate_parm'=>$paginate_parm]);
    }

    public function page_create_view(Request $request){
        return view('Admin/System/Page/Page_create_view');
    }

    public function page_update_view(Request $request,$id){
        $page=new Page();
        $page=$page->find($id);
        return view('Admin/System/Page/Page_update_view',['page'=>$page]);
    }

    public function page_update(Request $request){
        $data=$request->input();
        $page=new Page();
        $id=$data['id'];
        unset($data['id']);
        // 图片路径字段截断兜底（MySQL 严格模式下防止 VARCHAR 溢出）
        if (isset($data['litpic'])) {
            $data['litpic'] = substr($data['litpic'], 0, 255);
        }
        $res=$page->where('id',$id)->update($data);
        if($res){
            parent::addLog("修改了一个单页");  // 日志写入
            return ['state'=>'2','info'=>'修改成功','url'=>route('page.index')];
        }else{
            return ['state'=>'0','info'=>'修改失败，请联系管理员'];
        }
    }

    public function page_delete_one(Request $request){
        $id=$request->input('id');
        $page=new Page();
        $res=$page->where('id',$id)->delete();
        if($res){
            parent::addLog("删除了一个单页");  // 日志写入
            return ['state'=>'2','info'=>'删除成功','url'=>route('page.index')];
        }else{
            return ['state'=>'0','info'=>'删除失败，请联系管理员'];
        }
    }

    public function page_delete(Request $request){
        $data=$request->input();
        $page=new Page();
        $res=$page->whereIn('id',$data['id'])->delete();
        if($res){
            parent::addLog("批量删除了一批单页");  // 日志写入
            return ['state'=>'1','info'=>'删除成功'];
        }else{
            return ['state'=>'0','info'=>'删除失败，请联系管理员'];
        }
    }

    public function page_close(Request $request){
        $data=$request->input();
        $page=new Page();
        $res=$page->whereIn('id',$data['id'])->update(['state'=>'0']);
        if($res){
            parent::addLog("批量下架了一批单页");  // 日志写入
            return ['state'=>'1','info'=>'下架成功'];
        }else{
            return ['state'=>'0','info'=>'下架失败，请联系管理员'];
        }
    }

    public function page_on(Request $request){
        $data=$request->input();
        $page=new Page();
        $res=$page->whereIn('id',$data['id'])->update(['state'=>'1']);
        if($res){
            parent::addLog("批量上架了一批单页");  // 日志写入
            return ['state'=>'1','info'=>'上架成功'];
        }else{
            return ['state'=>'0','info'=>'上架失败，请联系管理员'];
        }
    }

    public function page_search(Request $request){
        $page=new Page();
        $data=$request->input();
        $paginate_parm=[ //分页参数
            'state'=>"",
            'created_at'=>"",
            'key'=>"",
            'whole'=>true
        ];

        $where=[]; // 条件数组
        
        if($data['key']!=""){
            array_push($where,['title','like',"%{$data['key']}%"]);
            $paginate_parm['key']=$data['key'];
        }

        if($data['state']!=""){
            array_push($where,['state','=',$data['state']]);
            $paginate_parm['state']=$data['state'];
        }

        if($data['created_at']!=""){
            $time=explode(' 到 ',$data['created_at']);
            array_push($where,['created_at','>=',$time[0]],['created_at','<=',$time[1]]);
            $paginate_parm['created_at']=$data['created_at'];
        }

        if($data['key']=="" && $data['state']=="" && $data['created_at']==""){
            return redirect()->route('page.index');
         }
        $list=$page->where($where)->orderBy('id','desc')->paginate(10);
        return view('Admin/System/Page/Page',['list'=>$list,'paginate_parm'=>$paginate_parm]);
    }

    public function page_create(Request $request){
        $data=$request->input();
        $page=new Page();
        if($data['title']==''){
            return ['state'=>'0','info'=>'创建失败，单页标题必须填写'];
        }
        // 图片路径字段截断兜底（MySQL 严格模式下防止 VARCHAR 溢出）
        if (isset($data['litpic'])) {
            $data['litpic'] = substr($data['litpic'], 0, 255);
        }
        $res=$page->insert($data);
        if($res){
            parent::addLog("创建了一个单页");  // 日志写入
            return ['state'=>'2','info'=>'创建成功','url'=>route('page.index')];
        }else{
            return ['state'=>'0','info'=>'创建失败，请联系管理员'];
        }
    }
    
}

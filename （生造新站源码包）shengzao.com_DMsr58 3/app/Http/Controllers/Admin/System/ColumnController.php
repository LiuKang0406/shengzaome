<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Column;
use App\Models\Article;
use App\Models\Keywords;
use App\Models\Moulds;
use App\Models\Articlemfids;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ColumnController extends CommonController
{
    public function index(Request $request){
        $list=(new Column())->column();
        return view('Admin/System/Column/Column',['list'=>$list]);
    }

    // 删除单个栏目
    public function column_delete_one(Request $request){
        $column=new Column();
        $keywords=new Keywords();
        $article=new Article();
        $articlemfids=new Articlemfids();

        $id=$request->input('id');
        // 还要删除子栏目
        $idarr=$column->column_son_all($id);
        array_push($idarr,$id); //把自己也加入删除数组
        $res=$column->whereIn('id',$idarr)->delete(); //删除栏目 含自身
        // 栏目删除成功 还要删除栏目下的文章
        if($res){
            $aids=$article->whereIn('id',$idarr)->pluck('id')->toArray();
            if($aids){
                $articlemfids->where('aid',$aids)->delete();
                $article->whereIn('cid',$idarr)->delete(); // 存在删文档
                $keywords->whereIn('cid',$idarr)->delete(); // 删除文档关联的关键词
            }
            parent::addLog("删除了一个文档");  // 日志写入
            return ['state'=>'2','info'=>'彻底删除成功','url'=>route('column.index')];
        }
    }

    public function selectmoulds(Request $request){
        $list=(new Column())->column();
        return view('Admin/System/Column/Column_select',['list'=>$list]);
    }

    // 创建栏目视图
    public function column_create_view(){
        $list=(new Column())->column();
        $moulds=(new Moulds)->get();
        return view('Admin/System/Column/Column_create',['list'=>$list,'moulds'=>$moulds]);
    }

    // 更新栏目排序
    public function column_sort_update(Request $request){
        $data=$request->input('arr');
        $column=new Column();
        $res=$column->updateBatch($data);
        if($res){
            parent::addLog("批量更新了栏目排序");  // 日志写入
            return ['state'=>'1','info'=>'更新成功'];
        }else{
            return ['state'=>'0','info'=>'更新失败'];
        }
    }

    // 修改分页显示条数
    public function column_pagination_update(Request $request){
        $data=$request->input();
        $id=$data['id'];
        $pagination=$data['pagination']==''?'1':$data['pagination'];
        $column=new Column();
        $res=$column->find($id);
        $res->pagination=$pagination;
        $res=$res->save();
        if($res){
            parent::addLog("修改了前台栏目分页条数");  // 日志写入
            return ['state'=>'1','info'=>'更新成功'];
        }else{
            return ['state'=>'0','info'=>'更新失败'];
        }
    }

    // 加载修改模板
    public function column_update_view($id){
        $category=(new Column)->find($id);
        $moulds=(new Moulds)->get();
        return view('Admin/System/Column/Column_update_view',['category'=>$category,'moulds'=>$moulds]);
    }

    // 移动栏目视图
    public function column_move_view($id){
        $column=new Column();
        $category=$column->find($id);
        $list=$column->column();
        return view('Admin/System/Column/Column_move_view',['category'=>$category,'list'=>$list]);
    }

    // 移动栏目控制器
    public function column_move(Request $request){
       $column=new Column();
       $data=$request->input();
       // 被选中的栏目是不是顶级栏目
       // old_pid旧的pid
       // id为新选中的id
       if($data['old_pid']=='0' && $data['pid']=='0'){
            return ['state'=>'0','info'=>'移动失败，当前栏目已经是顶级栏目'];
       }

       if($data['old_id']==$data['pid']){
            return ['state'=>'0','info'=>'移动失败，移动对象和目标相同'];
       }else{
            // 获取当前栏目的子ID
            $column_son_all=$column->column_son_all($data['old_id']);
            if(in_array($data['pid'],$column_son_all)){
                return ['state'=>'0','info'=>'移动失败，不能移动到子类上'];
            }else{
                $res=$column->where('id',$data['old_id'])->update([ 'pid'=>$data['pid'] ]);
                if($res){
                    parent::addLog("移动了一个栏目");  // 日志写入
                    return ['state'=>'2','info'=>'移动成功，即将发生跳转','url'=>route('column.index')];
                }else{
                    return ['state'=>'0','info'=>'移动失败，请联系管理员'];
                }
            }

       }
    }

    // 修改栏目信息
    public function column_update(Request $request){
        $column=new Column();
        $data=$request->input();

        if($data['type_item']=='list'){
            if(!$data['template']){
                return ['state'=>'0','info'=>"栏目模板不存在，请填写完整"];
            }
            if (!View::exists('Home.'.$data['template'])) {
                return ['state'=>'0','info'=>$data['template'].'视图模板不存在'];
            }
            if (!View::exists('Home.'.$data['template_article'])) {
                return ['state'=>'0','info'=>$data['template_article'].'文章视图模板不存在'];
            }
        }

        if($data['type_item']=='page'){
            if(!$data['template']){
                return ['state'=>'0','info'=>"栏目视图模板不存在，请填写完整"];
            }
        }

        if($data['type_item']=='out'){
            if($data['out_url']==''){
                return ['state'=>'0','info'=>"请填写外部链接地址"];
            }
            if(filter_var($data['out_url'], FILTER_VALIDATE_URL) == false){
                return ['state'=>'0','info'=>"外部链接地址不是一个合法的网址"];
            }
        }

        $id=$data['id'];
        unset($data['id']);
        // 中文内容变更后清空英文快照，避免前台仍展示旧的 content_en
        if (isset($data['content'])) {
            $oldColumn = $column->where('id', $id)->first();
            if ($oldColumn && trim((string) $data['content']) !== trim((string) $oldColumn->content)) {
                $data['content_en'] = '';
            }
        }
        // 还需要做判断----------------------------------------------
                // 判断栏目名称是否存在？
                $hastype_name=$column->where('type_name',$data['type_name'])->where('id','!=',$id)->first();

                if($hastype_name){
                    return ['state'=>'0','info'=>"存在重复的栏目名称"];
                }
                // 判断栏目控制器是否存在？
                $hascontroller=$column->where('controller',$data['controller'])->where('id','!=',$id)->first();

                if($hascontroller){
                    return ['state'=>'0','info'=>"存在重复的控制器名称"];
                }

                // 判断模板是否存在
                if(!$data['template']){
                    return ['state'=>'0','info'=>"栏目模板不存在，请填写完整"];
                }

                // 未填写排序数量默认为1
                $data['sort']=$data['sort']==''?"1":$data['sort'];
                $data['sort_index']=$data['sort_index']==''?"1":$data['sort_index'];
                $data['pagination']=$data['pagination']==''?"10":$data['pagination'];
        // 还需要做判断----------------------------------------------

        $res=$column->where('id',$id)->update($data);
        if($res){
            parent::addLog("修改了栏目信息");  // 日志写入
            return ['state'=>'1','info'=>'修改成功'];
        }else{
            return ['state'=>'0','info'=>'修改失败'];
        }
    }

    // 创建栏目
    public function column_create(Request $request){
        $column=new Column();
        $data=$request->input();

        // 判断栏目名称是否存在？
        $hastype_name=$column->where('type_name',$data['type_name'])->first();

        if($hastype_name){
            return ['state'=>'0','info'=>"存在重复的栏目名称"];
        }
        // 判断栏目控制器是否存在？
        $hascontroller=$column->where('controller',$data['controller'])->first();

        if($hascontroller){
            return ['state'=>'0','info'=>"存在重复的控制器名称"];
        }

        if($data['type_item']=='list'){
            if(!$data['template']){
                return ['state'=>'0','info'=>"栏目模板不存在，请填写完整"];
            }
            if (!View::exists('Home.'.$data['template'])) {
                return ['state'=>'0','info'=>$data['template'].'视图模板不存在'];
            }
            if (!View::exists('Home.'.$data['template_article'])) {
                return ['state'=>'0','info'=>$data['template_article'].'文章视图模板不存在'];
            }
        }

        if($data['type_item']=='page'){
            if(!$data['template']){
                return ['state'=>'0','info'=>"栏目视图模板不存在，请填写完整"];
            }
        }

        if($data['type_item']=='out'){
            if($data['out_url']==''){
                return ['state'=>'0','info'=>"请填写外部链接地址"];
            }
            if(filter_var($data['out_url'], FILTER_VALIDATE_URL) == false){
                return ['state'=>'0','info'=>"外部链接地址不是一个合法的网址"];
            }
        }

        // 未填写排序数量默认为1
        $data['sort']=$data['sort']==''?"1":$data['sort'];
        $data['sort_index']=$data['sort_index']==''?"1":$data['sort_index'];
        $data['pagination']=$data['pagination']==''?"10":$data['pagination'];

        // 写入数据库
        $res=$column->insert($data);

        if($res){
            parent::addLog("创建了一个栏目");  // 日志写入
            return ['state'=>'2','info'=>"栏目创建成功",'url'=>route('column.index')];
        }else{
            return ['state'=>'0','info'=>'栏目创建失败，请联系管理员'];
        }
    }


}

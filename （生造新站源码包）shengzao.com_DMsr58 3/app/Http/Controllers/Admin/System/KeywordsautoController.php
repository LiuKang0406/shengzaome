<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Keywordsauto;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Column;
use App\Models\Set;
use App\Models\Keys;

class KeywordsautoController extends CommonController
{
    public function index(Request $request){
        $key=$request->input('key',false);
        $cid=$request->input('cid',false);

        $list=(new Keywordsauto)->where(function($query) use($key){
            if($key){
                $query->where('keyword','like','%'.$key.'%');
            }
        })
        ->where(function($query) use($cid){
            if($cid){
                $query->where('cid',$cid);
            }
        })
        ->with('column')
        ->orderBy('gettimes','asc')
        ->paginate(10);

        $list->appends(['key' => $key]);

        $columnlist = (new Column)->columnkeyword();

        return view('Admin/System/Keywords/keywords_auto',['list'=>$list,'key'=>$key,'columnlist'=>$columnlist,'cid'=>$cid]);
    }

    public function keywords_create(Request $request){
        $data=$request->input();
        $keywordsauto=new Keywordsauto();
        $res=$keywordsauto->where('keyword',$data['keyword'])->first();
        if($res){
            return ['state'=>"0",'info'=>"创建失败,存在相同的关键词"];
        }
        $res=$keywordsauto->insert($data);
        if($res){
            parent::addLog("创建了一个关键词");  // 日志写入
            return ['state'=>"2",'info'=>"创建成功",'url'=>route('keywords_auto.index')];
        }else{
            return ['state'=>"0",'info'=>"创建失败"];
        }
    }

    public function keywords_update(Request $request){
        $keywordsauto=new Keywordsauto();
        $data=$request->input();
        $id=$request->input('id');
        unset($data['id']);
        $res=$keywordsauto->where('id','!=',$id)->where('keyword',$data['keyword'])->first();
        if($res){
            return ['state'=>"0",'info'=>"创建失败,存在相同的关键词"];
        }
        $res=$keywordsauto->where('id',$id)->update($data);
        if($res){
            parent::addLog("更新了一个关键词");  // 日志写入
            return ['state'=>'1','info'=>'更新成功'];
        }else{
            return ['state'=>'0','info'=>'更新失败'];
        }
    }

    public function keywords_delete(Request $request){
        $data=$request->input();
        $keywordsauto=new Keywordsauto();
        $res=$keywordsauto->whereIn('id',$data['id'])->delete();
        if($res){
            parent::addLog("批量删除了一批关键词");  // 日志写入
            return ['state'=>'1','info'=>'删除成功'];
        }else{
            return ['state'=>'0','info'=>'删除失败'];
        }
    }

    public function keywords_delete_one(Request $request){
        $id=$request->input('id');
        $keywordsauto=new Keywordsauto();
        $res=$keywordsauto->where('id',$id)->delete();
        if($res){
            parent::addLog("删除了一个关键词");  // 日志写入
            return ['state'=>'2','info'=>'删除成功','url'=>route('keywords_auto.index')];
        }else{
            return ['state'=>'0','info'=>'删除失败'];
        }
    }

    public function keywords_auto_create_list(Request $request){
        $data=$request->input('keylist');
        $cid=$request->input('cid');
        $keywordsauto=new Keywordsauto();
        $arr=trim($data);
        if (strpos($arr, "\n") !== false) {
            $arr=explode("\n",$arr);
        } else {
            $arr=[$arr];
        }

        $newArray = array_map(function($value) use ($cid){
            return array(
                "keyword" =>trim($value),
                'cid'=>$cid,
                'created_at'=>date('Y-m-d H:i:s',time())
            );
        }, $arr);

        if(count($arr)==0){
            return ['state'=>'0','info'=>'必须存在至少一个关键词'];
        }
        if(count($arr)>=20000){
            return ['state'=>'0','info'=>'一次创建不能超过20000个关键词'];
        }
        $res=$keywordsauto->insert($newArray);
        if($res){
            parent::addLog("批量创建了一批关键词");  // 日志写入
            return ['state'=>'2','info'=>'批量创建成功','url'=>route('keywords_auto.index')];
        }else{
            return ['state'=>'0','info'=>'批量创建失败'];
        }
    }

    public function getgpt(Request $request){
        # 手动拉取
        if($request->id){
            $keyword=(new Keywordsauto())->find($request->id);
            $cid=$keyword->cid;
        }else{
        # 自动拉取
            $cid=$request->cid;
            # 随机取
            if($request->cid=='rand'){
                $keyword=(new Keywordsauto())->where('gettimes',0)->orderBy('created_at','desc')->first();
            }else{
            # 按类目取
                $keyword=(new Keywordsauto())->where('cid',$cid)->where('gettimes',0)->orderBy('created_at','desc')->first();
            }
            if($keyword){
                $cid=$keyword->cid;
            }else{
                return ['state'=>'0','info'=>'关键词不足，请补充'];
            }
        }

        // http://43.153.17.128/92526.php
        $url = 'http://43.153.17.128/92526.php';
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, array('keywords' =>$keyword->keyword));
        $response = curl_exec($curl);
        curl_close($curl);
        $html=json_decode($response,true);
        if (isset($html) && $html=='Error') {
            return ['state' => '0', 'info' => 'Gemini Error'];
        }
        $html = json_decode($response, true);

       if (isset($html) && $html!='Error') {
            $html=$html['candidates'][0]['content']['parts'][0]['text'];
            $html = str_replace('*', '', $html);
            $description = mb_substr($html, 0, 150, 'utf-8');
            $paragraphs = explode("\n\n", $html);
            $html = "";
            $img='/Uploads/rand/a ('.rand(1, 94).').jpg';
            foreach ($paragraphs as $key=>$paragraph) {
                 $html .= "<p>{$paragraph}</p>";
            }
            $article=[
                'title'=>$keyword->keyword,
                'cid'=>$cid,
                'click'=>rand(100, 1000),
                'writer'=>'切特',
                'source'=>'网络',
                'litpic'=>$img,
                'keywords'=>$keyword->keyword,
                'description'=>preg_replace('/[\r\n\t\#\@\$\%\^\&\*\(\)\[\]\+\_\{\}\:\;\"\'\<\>\?\|\\\]/', '', $description),
                'state'=>'1',
                'fabulous'=>rand(100, 1000),
                'is_delete'=>1,
                'sort'=>1,
                'created_at'=>date('Y-m-d H:i:s',time()),
                'content'=>$html
            ];

            $ares=Article::insert($article);
            if($ares){
                (new Keywordsauto())->where('id',$keyword->id)->update([
                    'cid'=>$keyword->cid,
                    'keyword'=>$keyword->keyword,
                    'gettimes'=>$keyword->gettimes+1,
                    'getsuccess'=>$keyword->getsuccess+1,
                    'get_at'=>date('Y-m-d H:i:s',time()),
                    'updated_at'=>date('Y-m-d H:i:s',time())
                ]);
                return ['state'=>'1','info'=>'文章创建成功'];
            }else{
                return ['state'=>'0','info'=>'文章创建失败'];
            }
        }

        if($html['error']['code']=="insufficient_quota"){
            return ['state'=>'0','info'=>'接口密钥已经到期，请更换'];
        }
    }

}

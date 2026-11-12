<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类

use App\Models\Webset;
use App\Models\Set;
use App\Models\Spider;
use Illuminate\Support\Facades\File;

use App\Models\Article;
use App\Models\Column;
use App\Models\Logs;
use App\Models\Message;
use App\Models\Articlemfids;
use App\Models\Moulds;
use App\Models\Fields;
use App\Models\Keywordsauto;
use App\Models\Friendlinks;
use App\Models\Page;
use App\Models\Picture;
use App\Models\Member;


use Cache;

class AdminController extends CommonController
{
    public function index(){
        return view('Admin/System/Admin/Admin');
    }

    public function body(){
        // 系统默认首页
        $message=new Message();
        $message_count=$message->where('read_state','0')->count();
        $logs=new Logs();
        $logs_count=$logs->count();

        // 设置
        $set=new Set();
        $set=$set->first();
        $set=json_decode($set->set);

        // 网站设置
        $webset=new Webset();
        $webset=$webset->first();
        $webset=json_decode($webset->webset);

        $article=new Article();

        $article_count=$article->where('state','1')->where('is_delete','1')->count();
        $article_count2=$article->where('state','0')->where('is_delete','1')->count();
        $article_count3=$article->where('is_delete','0')->count();
        $spider = Spider::all();

        return view('Admin/System/Body/Body',['message_count'=>$message_count,'logs_count'=>$logs_count,'set'=>$set,'webset'=>$webset,'article_count'=>$article_count,'article_count2'=>$article_count2,'article_count3'=>$article_count3,'spider'=>$spider]);
    }

    // 清理缓存
    public function clearcache(){
        Cache::flush();
        return ['state'=>'1','info'=>'前台缓存已经清除完成,请刷新前台即可！'];
    }

    //格式化系统

    public function format(){
        (new Article)->truncate();
        (new Column)->truncate();
        (new Logs)->truncate();
        (new Message)->truncate();
        (new Articlemfids)->truncate();
        (new Moulds)->truncate();
        (new Fields)->truncate();
        (new Keywordsauto)->truncate();
        (new Friendlinks)->truncate();
        (new Page)->truncate();
        (new Picture)->truncate();
        (new Member)->truncate();

        $directory = public_path('Uploads');
        File::cleanDirectory($directory);
        return ['state'=>'1','info'=>'初始化完成'];
    }

    // 生成网站地图
    public function makesitemap(){

        // 网站首页地址参数
        $webset=new Webset();
        $webset=$webset->first();
        $webset=json_decode($webset->webset);
        if($webset->web_url==''){
            return ['state'=>'0','info'=>'请先在网站基本设置里，填写跟网址 如http://www.baidu.com'];
        }
        // 网站地图插件
        $txt='';  //txt  格式
        $html=''; //html 格式
        //  读取文档
        $article=Article::all_article($number=5000);
    
        foreach($article as $item){
            $txt.=$webset->web_url.$item->arcurl."\r\n";
            $html.=<<<EOF
            <li><a href="$webset->web_url$item->arcurl">$item->title</a></li>
EOF;
        }
        //  读取栏目
        $column=Column::column();
        foreach($column as $item){
            $txt.=$webset->web_url.'/'.$item->controller."\r\n";
            $html.=<<<EOF
            <li><a href="$webset->web_url/$item->controller">$item->type_name</a></li>
EOF;
        }

        $htmlall=<<<EOF
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>$webset->web_title</title>
            <meta name="keywords" content="$webset->web_keywords" />
            <meta name="description" content="$webset->web_description" />
        </head>
        <body>
        <ul>
         $html
        </ul>
        </body>
        </html>
EOF;
        $path = public_path();
        $maketxt=file_put_contents($path."/sitemap.txt",$txt);
        $makehtml=file_put_contents($path."/sitemap.html",$htmlall);
        if($maketxt && $makehtml){
            return ['state'=>'1','info'=>'网站地图生成成功，请到根目录下查看！'];
        }else{
            return ['state'=>'0','info'=>'生成错误，请联系管理员'];
        }

    }

    // 推送到百度
    public function tsbaidu(){
        // 网站首页地址参数
        $webset=new Webset();
        $webset=$webset->first();
        $webset=json_decode($webset->webset);
        if($webset->web_url==''){
            return ['state'=>'0','info'=>'请先在网站基本设置里，填写跟网址 如http://www.baidu.com'];
        }
        $tsURL=[$webset->web_url];

        //  读取文档
        $article=Article::all_article($number=5000);
        foreach($article as $item){
            array_push($tsURL,$webset->web_url.$item->arcurl.'.html');
        }

        //  读取栏目
        $column=Column::column();
        foreach($column as $item){
            array_push($tsURL,$webset->web_url.'/'.$item->controller);
        }
        // 设置
        $set=new Set();
        $set=$set->first();
        $set=json_decode($set->set);
        if($set->baiduts_state=='0' && $set->baiduts_api==''){
            return ['state'=>'0','info'=>'请先在高级设置里开启百度推送，并填写API地址'];
        }
        $api = $set->baiduts_api;
        $ch = curl_init();
        $options =  array(
            CURLOPT_URL => $api,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => implode("\n", $tsURL),
            CURLOPT_HTTPHEADER => array('Content-Type: text/plain'),
        );
        curl_setopt_array($ch, $options);
        $result = curl_exec($ch);
        return $result;
    }
}

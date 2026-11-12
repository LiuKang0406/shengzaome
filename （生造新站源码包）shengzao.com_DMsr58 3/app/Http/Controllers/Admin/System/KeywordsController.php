<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Keywords;
use Illuminate\Http\Request;
use DB;
class KeywordsController extends CommonController
{
    public function index(Request $request){
        $keywords=new Keywords();
        $list=$keywords->select('keyword', DB::raw('count(*) as total'))
        ->groupBy('keyword')
        ->orderBy('total','desc')
        ->paginate(10);
        return view('Admin/System/Keywords/Keywords',['list'=>$list]);
    }

    public function keywords_search(Request $request){
        $key=$request->input('key');
        $key=['key'=>$key];
        $keywords=new Keywords();
        $list=$keywords->select('keyword', DB::raw('count(*) as total'))
        ->where('keyword','like','%'.$key['key'].'%')
        ->groupBy('keyword')
        ->orderBy('total','desc')
        ->paginate(10);
        return view('Admin/System/Keywords/Keywords',['list'=>$list,'key'=>$key]);
    }
}

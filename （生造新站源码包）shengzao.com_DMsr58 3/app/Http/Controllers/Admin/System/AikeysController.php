<?php

namespace App\Http\Controllers\Admin\System;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Keys;

class AikeysController extends Controller
{
    public function index()
    {
        $list = (new Keys)->paginate(10);
        return view('Admin/System/Aikeys/Aikeys', ['list' => $list]);
    }

    public function create(Request $request)
    {
        $data = $request->input();
        $res = (new Keys)->where('key', $data['key'])->first();
        if ($res) {
            return ['state' => '0', 'info' => '创建失败，密钥已经存在'];
        } else {
            $key=new Keys();

            $key->key        = $data['key'];
            $key->remarks    = $data['remarks'];
            $key->platform   = $data['platform'];
            $key->isusing    = 0;
            $key->created_at = date('Y-m-d H:i:s', time());

            if ($key->save()) {
                return ['state' => '1', 'info' => '创建成功'];
            }
        }
    }

    public function updatestate(Request $request){
        $field=$request->field;
        $aid=$request->aid;

        if($field=='becomedue'){
            $becomedue=$request->becomedue;
            $res=(new Keys)->where('id',$aid)->update([
                'becomedue'=>$becomedue
            ]);
        }
        if($field=='isusing'){
            (new Keys)::query()->update(['isusing' => 0,'updated_at'=>date('Y-m-d H:i:s', time())]);
            $res=(new Keys)->where('id',$aid)->update([
                'isusing'=>1
            ]);
        }
        if($res){
            return redirect()->route('aikeys.index');
        }
    }

    public function delete(Request $request){
        $res=(new Keys)->where('id',$request->aid)->delete();
        if($res){
            $request->session()->flash('tip', '删除成功');
            return redirect()->route('aikeys.index');
        }else{
            $request->session()->flash('tip', '删除失败');
            return redirect()->route('aikeys.index');
        }
    }

}

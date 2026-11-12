<?php

namespace App\Http\Controllers\Admin\System;
use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends CommonController
{
    public function index(Request $request){
        $company=new Company();
        $res=$company->first();
        if($res!=null){
            $res=json_decode($res->company);
        }else{
            $data=[
                "company_name"=>"",
                "company_cpwechat"=>"",
                "company_userwechat"=>"",
                "company_adderss"=>"",
                "company_contact"=>"",
                "company_qq"=>"",
                "company_taobao"=>"",
                "company_tel"=>"",
                "company_400"=>"",
                "company_landline"=>"",
                "company_email"=>'',
                "company_other"=>'',
                "content"=>""
            ];
            $company->company=json_encode($data);
            $company->save();
            $res=$company->first();
        }
        return view('Admin/System/Company/Company',['company'=>$res]);
    }

    public function company_update(Request $request){
        $company=new Company();
        $company=$company->first();
        $company->company=json_encode($request->input());
        $res=$company->save();
        if($res){
            parent::addLog("修改了公司信息");  // 日志写入
            return ['state'=>'1','info'=>"修改成功"];
        }else{
            return ['state'=>'0','info'=>"修改失败，请联系管理员"];
        }
    }
}

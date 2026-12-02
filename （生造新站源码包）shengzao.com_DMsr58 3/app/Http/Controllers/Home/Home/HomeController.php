<?php
namespace App\Http\Controllers\Home\Home;
use App\Http\Controllers\Home\Common\CommonController;
use App\Models\Article;
use App\Models\Picture;
use App\Models\Column;
use Jenssegers\Agent\Agent;
use Exception;
class HomeController extends CommonController
{
    public function index(){
        try {
            $data=['article'=>new Article(),'picture'=>new Picture(),'category'=>new Column()];
            $agent = new Agent();
            if($agent->isMobile()){
                return view('Home/index',$data);
            }else{
                return view('Home/index',$data);

            }
        } catch (Exception $e) {
            abort(404, '系统异常');
        }
    }

    // 表单提交成功页（Google Ads 转化统计用）
    public function thankYou()
    {
        return view('Home/thank-you');
    }

}

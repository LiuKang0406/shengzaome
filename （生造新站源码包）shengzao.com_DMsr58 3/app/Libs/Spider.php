<?php
namespace App\Libs;
use App\Models\Spider as SpiderModel;

class Spider{
 
    protected static $instance =null;
    private function __construct()
    {
        $this->savespider();
    }

   
    public static function getInstance(){
        if(self::$instance instanceof self){
            return self::$instance;
        }
        return new self();
    }

    // 蜘蛛入库
    private function savespider(){
        $spider = $this->verificationspider();
        $spiderModel=new SpiderModel();
        if(in_array($spider,['Baiduspider','Googlebot','Sogou','360Spider'])){
            $spiderModel=$spiderModel->updateOrCreate(
                ['spider' => $spider],
                ['updated_at'=>date('Y-m-d H:i:s',time())]
            );
        }
    }

    // 判断蜘蛛
    private function verificationspider(){
        $httpuser = $_SERVER['HTTP_USER_AGENT'] ?? '';
        if(stripos($httpuser,'Baiduspider') !== false){
            return "Baiduspider";
        }
        if(stripos($httpuser,'Googlebot') !== false){
            return "Googlebot";
        }
        if(stripos($httpuser,'Sogou') !== false){
            return "Sogou";
        }
        if(stripos($httpuser,'360Spider') !== false){
            return "360Spider";
        }
    }
}
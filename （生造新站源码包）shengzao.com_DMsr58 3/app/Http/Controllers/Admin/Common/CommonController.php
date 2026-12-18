<?php
namespace App\Http\Controllers\Admin\Common;
use App\Http\Controllers\Controller;
use App\Models\Logs;
use Request;

class CommonController extends Controller
{
    public function  __construct(){
        
    }
    public function addLog($action=null){
        try {
            // 读取session
            $administrators = session('administrators');
            if ($administrators == null) {
                $username = '暂无';
            } else {
                $username = $administrators->username;
            }
            $data = [
                "username"   => $username,
                "ip"         => substr(Request::ip(), 0, 45),  // 兜底截断到 VARCHAR(45)，兼容 IPv4/IPv6
                'created_at' => date('Y-m-d H:i:s', time()),
                "action"     => $action
            ];
            $logs = new Logs();
            $logs->insert($data);
        } catch (\Exception $e) {
            // 日志写失败不影响主流程（如 ip 列太短、表不存在等）
            \Log::warning('addLog failed: ' . $e->getMessage());
        }
    }
    
}

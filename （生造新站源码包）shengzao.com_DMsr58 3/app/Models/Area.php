<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Exception;

class Area extends Model
{
    // use SoftDeletes;
    protected $table = 'cms_area';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;

    public static function area($area_parent_id=0,$sort="area_sort",$order="desc",$num=10){
        $list= self::where('area_parent_id',$area_parent_id)->orderBy('state','desc')->orderBy("$sort",$order)->take($num)->get();
        foreach($list as $item){
            $item->number=self::where('area_parent_id',$item->id)->count('area_parent_id');
            $item->area_close=self::where('area_parent_id',$item->id)->where('state','0')->count('id');
        }
        return $list;
    }

    // 返回全部区域，处于正常推广状态的
    public static function areaall(){
        $area=self::where('state','1')->where('area_parent_id','0')->orderBy('sort','desc')->get();
        foreach($area as $item){
            $item->sonarea=self::where('state','1')->where('area_parent_id',$item->id)->orderBy('sort','desc')->get();
        }
        return $area;
    }

    // 查询当前的区域列表
    public static function arealist($id){
        $area=self::where('state','1')->where('area_parent_id',$id)->orderBy('sort','desc')->get();
        return $area;
    }

    // 修改区域状态 开启关闭
    public static function area_state($id=[],$state='1'){
        return self::whereIn('id',$id)->update(['state'=>$state]);
    }
    
    // 批量更新排序
    public function updateBatch($multipleData = []) //排序更新
    {
        try {
            if (empty($multipleData)) {
                throw new \Exception("数据不能为空");
            }
            $tableName = DB::getTablePrefix() . $this->getTable(); // 表名
            $firstRow  = current($multipleData);

            $updateColumn = array_keys($firstRow);
            $referenceColumn = isset($firstRow['id']) ? 'id' : current($updateColumn);
            unset($updateColumn[0]);
            $updateSql = "UPDATE " . $tableName . " SET ";
            $sets      = [];
            $bindings  = [];
            foreach ($updateColumn as $uColumn) {
                $setSql = "`" . $uColumn . "` = CASE ";
                foreach ($multipleData as $data) {
                    $setSql .= "WHEN `" . $referenceColumn . "` = ? THEN ? ";
                    $bindings[] = $data[$referenceColumn];
                    $bindings[] = $data[$uColumn];
                }
                $setSql .= "ELSE `" . $uColumn . "` END ";
                $sets[] = $setSql;
            }
            $updateSql .= implode(', ', $sets);
            $whereIn   = collect($multipleData)->pluck($referenceColumn)->values()->all();
            $bindings  = array_merge($bindings, $whereIn);
            $whereIn   = rtrim(str_repeat('?,', count($whereIn)), ',');
            $updateSql = rtrim($updateSql, ", ") . " WHERE `" . $referenceColumn . "` IN (" . $whereIn . ")";
            return DB::update($updateSql, $bindings);
        } catch (\Exception $e) {
            return false;
        }
    }
}
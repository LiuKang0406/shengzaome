<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Traits\BilingualFields;

class Column extends Model
{
    use BilingualFields;

    protected $table = 'cms_column';
    protected $primaryKey = "id";
    public    $timestamps = true;
    public    $incrementing = false;
    public    $son_id = [];


    # 传入一个ID获取当前栏目ID以及下级子ID
    public static function getAllChildIds($categoryIds)
    {
        $descendants = [];
        foreach ($categoryIds as $id) {
            $children = Column::where('pid', $id)->orderBy('sort','asc')->pluck('id')->toArray();
            if (!empty($children)) {
                $descendants = array_merge($descendants, self::getAllChildIds($children));
            }
            $descendants[] = $id;
        }
        $descendants = array_unique($descendants);
        
        return $descendants;
    }

    public function keywords()
    {
        return $this->hasMany(Keywordsauto::class, 'cid', 'id');
    }

    public function keywordsgettimes()
    {
        return $this->hasMany(Keywordsauto::class, 'cid', 'id');
    }

    # 获取当前单个栏目
    public function category($category = '')
    {
        $res = self::where('controller', $category)->where('state', '1')->first();
        if ($res) {
            return $res;
        } else {
            abort(404, '栏目不存在');
        }
    }

    # 获取顶级栏目
    public function getTopCategory($category = '')
    {
        $column = Column::find($category);
        $topColumn = $column;
        while ($topColumn->pid !== 0) {
            $topColumn = Column::find($topColumn->pid);
        }
        return $topColumn;
    }

    # 根据当前栏目控制器获取面包屑导航
    public  function bread_crumb($controller)
    {
        $homeLabel = 'Home';

        $category = Column::where('controller', $controller)->first();
        $breadcrumbs = [];
        while ($category) {
            array_unshift($breadcrumbs, $category);
            $category = Column::find($category->pid);
        }
        $breadcrumbHtml = '';
        foreach ($breadcrumbs as $breadcrumb) {
            $breadcrumbHtml .= '<a href="/' . $breadcrumb->controller . '"/>' . $breadcrumb->type_name . '</a>&nbsp;&gt;&nbsp;';
        }
        $breadcrumbHtml = '<a href="/">' . $homeLabel . '</a>&nbsp;&gt;&nbsp;' . rtrim($breadcrumbHtml, '&nbsp;&gt;&nbsp;');
        return $breadcrumbHtml;
    }

    #  一对多关联 栏目关联文章
    public function column_article()
    {
        return $this->hasMany('App\Models\Article', 'cid', 'id');
    }

    # 关联模型
    public function moulds()
    {
        return $this->hasOne('App\Models\Moulds', 'id', 'mouldsid');
    }


    #  获取后台栏目列表
    public static function column()
    {
        $info = self::orderBy('sort', 'asc')->withCount('column_article')->with('moulds')->get();
        $result = self::column_level($info, 0, 0);
        return $result;
    }

    # 获取后台栏目含关键词

    public static function columnkeyword(){
        $info = self::orderBy('sort', 'asc')->withCount('keywords')->withCount(['keywordsgettimes'=>function($query){
            $query->where('gettimes', 0);
        }])->get();
        $result = self::column_level($info, 0, 0);
        return $result;
    }

    # 子目录树专用
    public function children()
    {
        return $this->hasMany(Column::class, 'pid', 'id');
    }

    # 子目录树
    public function children_tree($id = null)
    {
        $columns = Column::select('id', 'type_name', 'type_name_en', 'controller', 'state', 'pid')->where('pid', $id ?? $this->id)->where('state', '1')->orderBy('sort', 'asc')->get();
        $tree = [];
        foreach ($columns as $column) {
            $tree[] = [
                'id' => $column->id,
                'active' => $column->id == $id ? 'active' : '',
                'type_name' => $column->type_name,
                'controller' => '/' . $column->controller,
                'children' => $column->children_tree(),
            ];
        }
        return $tree;
    }

    #  分类树
    public static function get_indexnav($parentId = 0)
    {
        $columns = Column::where('pid', $parentId)->where('state', '1')->orderBy('sort', 'asc')->get();
        $navigation = [];

        foreach ($columns as $column) {
            $item = [
                'type_name' => $column->type_name,
                'controller' => '/' . $column->controller,
                'id' => $column->id,
                'pid' => $column->pid
            ];

            $subColumns = Column::where('pid', $column->id)->orderBy('sort')->get();

            if (!$subColumns->isEmpty()) {
                $item['dropdown'] = self::get_indexnav($column->id);
            }

            $navigation[] = $item;
        }

        return $navigation;
    }

    #  栏目无限极分类查询
    public static function column_level($data, $pid, $level)
    {
        static $array = [];
        foreach ($data as $_k => $v) {
            if ($pid == $v->pid) {
                $v->level = $level;
                $array[] = $v;
                self::column_level($data, $v->id, $level + 1);
            }
        }
        return $array;
    }

    public static function column_top($cid = null)
    {
        $category = self::orderBy('sort', 'asc')->orderBy('id', 'asc')->get();
        $arr = $category->pluck('pid', 'id');
        while ($arr[$cid]) {
            $cid = $arr[$cid];
        }
        $topCategory = null;
        foreach ($category as $item) {
            if ($item->id == $cid) {
                $topCategory = $item;
            }
        }
        return $topCategory;
    }

    public static function soncolumn($tid)
    {
        $list = self::select(['id','type_name','type_name_en','controller'])
        ->where('is_index','1')
        ->where('state','1')
        ->where('pid', $tid)
        ->orderBy('sort', 'asc')
        ->get();
        return $list;
    }

    #  获取子分类是个ID数组 # 不含自身
    public function column_son_all($id)
    {
        $list = $this->where('pid', $id)->orderBy('sort', 'asc')->get();
        foreach ($list as $value) {
            $this->son_id[] = $value->id;
            $this->column_son_all($value->id);
        }
        return $this->son_id;
    }

    #  获取一个子分类树
    public static function column_son_tree($tid)
    {
        $web_nav = Cache::get('web_nav');
        $obj = null;
        foreach ($web_nav as $item) {
            if ($tid == $item['id']) {
                $obj = $item;
            }
        }
        return $obj;
    }

    #  获取子分类 # 不含自身 # 前台模块专用 排除 隐藏状态的
    public function column_son($id)
    {
        $list = $this->where('pid', $id)->where('state', '1')->orderBy('sort', 'asc')->get();
        foreach ($list as $value) {
            $this->son_id[] = $value->id;
            $this->column_son($value->id);
        }
        return $this->son_id;
    }


    #  更新排序
    public function updateBatch($multipleData = [])
    {
        try {
            if (empty($multipleData)) {
                throw new \Exception("数据不能为空");
            }
            $tableName = DB::getTablePrefix() . $this->getTable(); #  表名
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
        } catch (\Exception) {
            return false;
        }
    }
}

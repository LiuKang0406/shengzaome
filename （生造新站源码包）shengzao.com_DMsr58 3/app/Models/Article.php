<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Column;
use App\Traits\BilingualFields;
class Article extends Model
{
    use BilingualFields;

    protected $table = 'cms_article';
    protected $primaryKey = "id";
    protected $fillable = ['*'];
    public    $timestamps = true;
    public    $incrementing = false;

    /**
     * Return empty prefix for single-language mode
     */
    public static function localePrefix()
    {
        return '';
    }

    public    static $selectField = [
        'id',
        'cid',
        'title',
        'title_en',
        'sort',
        'flag',
        'click',
        'writer',
        'source',
        'litpic',
        'keywords',
        'keywords_en',
        'description',
        'description_en',
        'content',
        'content_en',
        'state',
        'target',
        'fabulous',
        'is_delete',
        'created_at'
    ];




    # 传递一个栏目ID获取所有后代栏目内容
    public static function arclist($cid=[],$row=10,$orderBy='id',$sortBy='desc',$flag=''){
        $cids=Column::getAllChildIds($cid);
        $list = self::select(self::$selectField)
        ->with('article_column')
        ->with('articlemfids')
        ->where(function ($query) use ($flag) {
            if ($flag) {
                $query->where('flag', $flag);
            }
        })
        ->where([
            ['state', '1'],
            ['is_delete', '1']
        ])
        ->whereIn('cid',$cids)
        ->orderBy($orderBy, $sortBy)
        ->take($row)
        ->get();
        foreach ($list as $item) {
            if(!file_exists(public_path($item->litpic)) || $item->litpic==''){
                $item->litpic="/Static/Default/default.jpg";
            }
            $item->arcurl = self::localePrefix() . '/' . $item->article_column->controller . '/' . $item->id.'.html';
        }
        return $list;
    }

    public static function prev($aid,$cid){
        $prefix = self::localePrefix();
        $prevArticle = self::where('id', '<', $aid)
            ->with('article_column')
            ->where([
                ['cid',$cid],
                ['state', '1'],
                ['is_delete', '1']
            ])
            ->orderBy('id', 'desc')
            ->first();

        if($prevArticle){
            $label = 'Previous: ';
            $html = "<li>" . $label . "<a href='" . $prefix . "/" . $prevArticle->article_column->controller . '/' . $prevArticle->id.'.html' . " '> ".$prevArticle->title." </a></li>";
        }else{
            $html ='';
        }
        return $html;
    }

    public static function next($aid){
        $prefix = self::localePrefix();
        $nextArticle = self::where('id', '>', $aid)
            ->with('article_column')
            ->where([
                ['state', '1'],
                ['is_delete', '1']
            ])
            ->orderBy('id', 'asc')
            ->first();
            if($nextArticle){
                $label = 'Next: ';
                $html = "<li>" . $label . "<a href='" . $prefix . "/" . $nextArticle->article_column->controller . '/' . $nextArticle->id.'.html' . " '> ".$nextArticle->title." </a></li>";
            }else{
                $html ='';
            }
            return $html;
    }

    # 获取当前栏目下的所有文章
    public static function listarticle($category){
        $column = Column::where('controller', $category)->first();
        if (!$column) {
            abort(404, '栏目不存在');
        }
        $cid = Column::getAllChildIds([$column->id]);

        $list_article = self::select(self::$selectField)
        ->with('articlemfids')
        ->whereIn('cid', $cid)
        ->where([
            ['state', '1'],
            ['is_delete', '1']
        ])
         ->orderByRaw("FIELD(cid, " . implode(',', $cid) . ")")
        ->orderBy('sort', 'asc')
        ->paginate($column->pagination);

        $list_article->load('articlemfids');

        $page = request()->input('page');

        if($page>$list_article->lastPage()){
            abort(404, '列表不存在');
        }

        foreach ($list_article as $item) {
            if(!file_exists(public_path($item->litpic)) || $item->litpic==''){
                $item->litpic="/Static/Default/default.jpg";
            }
            $item->arcurl = self::localePrefix() . '/' . $item->article_column->controller . '/' . $item->id.'.html';
        }
        return $list_article;
    }

    // 定义与Articlemfids模型的关联关系
    public function articlemfids()
    {
        return $this->hasMany(Articlemfids::class, 'aid', 'id');
    }

    // 定义访问器获取关联的数据
    public function getConfDataAttribute()
    {
        $confData = [];
        foreach ($this->articlemfids as $articlemfid) {
            $confData[$articlemfid->conf_name] = $articlemfid->conf_value;
        }
        return $confData;
    }

    # 获取文章
    public function article($aid){
        $article =$this->where('id',$aid)
        ->with('articlemfids')
        ->where(
            [
                ['state', '1'],
                ['is_delete', '1']
            ]
        )->first();
        if($article){
            return $article;
        }else{
            abort(404, '文章不存在');
        }
    }

    // 获取所有文档（不含回收站、不含审核状态的）用作生成sitemap
    public static function all_article()
    {
        $list = self::select(self::$selectField)->where([
            ['state', '1'],
            ['is_delete', '1']
        ])
        ->orderBy('id', 'desc')
        ->take(5000)
        ->get();

        foreach ($list as $item) {
            $item->arcurl = self::localePrefix() . '/' . $item->article_column->controller . '/' . $item->id.'.html';
        }
        return $list;
    }

    # 关联模型
    public function article_column()
    {
        return $this->hasOne('App\Models\Column', 'id', 'cid'); //id:为被关联模型的自增ID字段  iid:为本模型的关联字段
    }

}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Keywordsauto extends Model
{
    protected $table = 'cms_keywords_auto';
    protected $primaryKey='id';
    public    $timestamps = true;
    public    $incrementing = false;

    # 关联模型
    public function column()
    {
        return $this->hasOne('App\Models\Column', 'id', 'cid'); //id:为被关联模型的自增ID字段  iid:为本模型的关联字段
    }
}

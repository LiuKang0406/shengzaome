<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Fields extends Model
{
    protected $table = 'cms_fields';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;

    public function moulds()
    {
        return $this->hasOne(Moulds::class, 'id', 'mouldsid');
    }

    public function getFieldtypeinfoAttribute()
    {
        $aliases = [
            'input' => 'Input单行文本',
            'textarea' => 'Textarea多行文本',
            'html' => 'HTML文本',
            'options' => 'Options下拉数据',
            'radio' => 'Radio单选',
            'checkbox'=>"Checkbox多选",
            'time' => 'Time时间',
            'timebetween' => 'TimeBetween时间日期范围',
            'image' => '单图上传',
            'images' => '多图上传',
            'richcontent' => '富文本',
        ];
        return $aliases[$this->attributes['fieldtype']] ?? null;
    }
}

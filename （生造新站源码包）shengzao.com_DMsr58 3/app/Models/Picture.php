<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Picture extends Model
{
    protected $table = 'cms_picture';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;

    public static function banner($position=null,$row='4',$sort='sort',$desc='asc'){
        return self::where('position',$position)->where('state','1')->orderBy($sort,$desc)->take($row)->get();
    }
}

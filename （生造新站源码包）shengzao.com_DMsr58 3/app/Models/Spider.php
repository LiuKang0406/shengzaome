<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Spider extends Model
{
    protected $table = 'cms_spider';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;
    protected $guarded=[];
}
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Watermark extends Model
{
    protected $table = 'cms_watermark';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;
}
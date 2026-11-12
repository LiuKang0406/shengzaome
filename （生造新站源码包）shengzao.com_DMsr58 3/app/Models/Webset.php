<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Webset extends Model
{
    protected $table = 'cms_webset';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;
}
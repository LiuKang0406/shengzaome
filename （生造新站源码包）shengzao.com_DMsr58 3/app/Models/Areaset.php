<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Exception;

class Areaset extends Model
{
    protected $table = 'cms_area_set';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;
}
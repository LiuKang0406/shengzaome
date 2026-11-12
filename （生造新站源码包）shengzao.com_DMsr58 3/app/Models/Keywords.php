<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Keywords extends Model
{
    protected $table = 'cms_keywrods';
    protected $primaryKey=['tid','aid'];
    protected $fillable=['keyword','sort'];
    public    $timestamps = true;
    public    $incrementing = false;
     
}
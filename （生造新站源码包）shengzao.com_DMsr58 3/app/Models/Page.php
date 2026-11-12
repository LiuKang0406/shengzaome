<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $table = 'cms_page';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;
   
}
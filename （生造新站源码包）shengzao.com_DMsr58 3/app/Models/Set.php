<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Set extends Model
{
    protected $table = 'cms_set';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;
}
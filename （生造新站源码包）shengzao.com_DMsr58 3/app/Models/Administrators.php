<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Administrators extends Model
{
    protected $table = 'cms_administrators';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;
}
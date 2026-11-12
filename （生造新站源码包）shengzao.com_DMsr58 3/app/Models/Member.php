<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'cms_member';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;
}
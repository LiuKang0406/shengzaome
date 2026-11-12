<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = 'cms_company';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;
}
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Logs extends Model
{
    protected $table = 'cms_logs';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;
}
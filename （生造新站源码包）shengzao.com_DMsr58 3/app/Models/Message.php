<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'cms_message';
    protected $primaryKey = 'id';
    public    $timestamps = true;
    protected $fillable = ['name', 'title', 'tel', 'content', 'ip', 'read_state', 'follower'];
}

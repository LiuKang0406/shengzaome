<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articlemfids extends Model
{
    protected $table = 'cms_article_mfids';
    protected $primaryKey = "id";
    protected $fillable = ['*'];
    public    $timestamps = true;
    public    $incrementing = false;


}

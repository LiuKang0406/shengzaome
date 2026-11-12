<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Moulds extends Model
{
    protected $table = 'cms_moulds';
    protected $primaryKey="id";
    public    $timestamps = true;
    public    $incrementing = false;

    public function fields()
    {
        return $this->hasMany(Fields::class, 'mouldsid', 'id');
    }
}

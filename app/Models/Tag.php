<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    public $timestamps = false;
    protected $fillable = ['nama_tag'];

    public function works()
    {
        return $this->belongsToMany(Work::class, 'work_tag');
    }
}

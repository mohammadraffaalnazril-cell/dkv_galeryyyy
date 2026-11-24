<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nama_category', 'slug'];

    public function works()
    {
        return $this->hasMany(Work::class);
    }
}

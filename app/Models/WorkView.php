<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkView extends Model
{
    public $timestamps = false;
    protected $fillable = ['work_id', 'user_id', 'viewed_at'];
    protected function casts(): array { return ['viewed_at' => 'datetime']; }

    public function work() { return $this->belongsTo(Work::class); }
    public function user() { return $this->belongsTo(User::class); }
}

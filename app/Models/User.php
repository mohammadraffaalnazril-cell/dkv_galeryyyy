<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama_lengkap', 'email', 'username', 'password', 'role',
        'foto_profil', 'bio', 'instagram', 'behance', 'website',
        'sekolah', 'github', 'linkedin',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function works()
    {
        return $this->hasMany(Work::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function workViews()
    {
        return $this->hasMany(WorkView::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }
}

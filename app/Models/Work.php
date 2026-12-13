<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'judul', 'deskripsi',
        'thumbnail', 'file_karya', 'status', 'is_featured',
        'views_count', 'likes_count', 'downloads_count',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }

    public function user()    { return $this->belongsTo(User::class); }
    public function category(){ return $this->belongsTo(Category::class); }
    public function tags()    { return $this->belongsToMany(Tag::class, 'work_tag'); }
    public function images()  { return $this->hasMany(WorkImage::class)->orderBy('urutan'); }
    public function likes()     { return $this->hasMany(Like::class); }
    public function views()     { return $this->hasMany(WorkView::class); }
    public function comments()  { return $this->hasMany(Comment::class); }
    public function bookmarks() { return $this->hasMany(Bookmark::class); }

    public function scopePublished($q) { return $q->where('status', 'published'); }
    public function scopeFeatured($q)  { return $q->where('is_featured', true); }
}

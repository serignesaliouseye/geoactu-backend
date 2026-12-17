<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'author_id', 'title', 'slug', 'excerpt', 'content',
        'featured_image', 'image_caption', 'source', 'status', 'is_featured',
        'comments_enabled', 'seo_title', 'seo_description', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'comments_enabled' => 'boolean',
    ];

    public function category() { return $this->belongsTo(Category::class); }
    public function author()   { return $this->belongsTo(User::class, 'author_id'); }
    public function tags()     { return $this->belongsToMany(Tag::class); }
    public function comments() { return $this->hasMany(Comment::class); }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where('published_at', '<=', now());
    }
}

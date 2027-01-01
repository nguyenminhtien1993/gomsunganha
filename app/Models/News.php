<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'news';
    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'image',
        'category',
        'status',
        'views',
        'published_at',
        'user_id'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'views' => 'integer'
    ];

    protected $appends = ['image_url', 'category_name'];

    // Relationships
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('backend/img/logo/logo_nganha.png'); // Default image  neu khong co anh trong 1 ban tin 
    }

    public function getCategoryNameAttribute()
    {
        $categories = [
            'events' => 'Sự kiện/Giải thưởng',
            'promotions' => 'Khuyến mãi',
            'community' => 'Cộng đồng'
        ];
        
        return $categories[$this->category] ?? 'Khác';
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->where('published_at', '<=', now());
    }

    public function scopeByCategory($query, $category)
    {
        if ($category) {
            return $query->where('category', $category);
        }
        return $query;
    }

    // Methods
    public function incrementViews()
    {
        $this->increment('views');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            if (!$news->slug) {
                $news->slug = Str::slug($news->title);
            }
        });
    }
}
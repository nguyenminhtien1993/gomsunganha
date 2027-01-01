<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class Upload extends Model
{
    protected $fillable = [
        'path',
        'original_filename',
        'size',
        'title',
    ];

   /* @array $appends */
    public $appends = ['url', 'uploaded_time', 'size_in_kb'];

    public function getUrlAttribute()
    {
        return Storage::disk('s3')->url($this->path);
    }
     public function getUploadedTimeAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getSizeInKbAttribute()
    {
        return number_format($this->size / 1024, 2);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'auth_by');
    }
     public static function boot()
    {
        parent::boot();
        static::creating(function ($image) {
            // $image->auth_by = Auth::user()->id();
        });
    }

}
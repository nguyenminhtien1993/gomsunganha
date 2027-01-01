<?php

namespace App\Models;

use App\Enums\BannerEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'image',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'type' => BannerEnum::class,
    ];
}

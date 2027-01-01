<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Product extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'name','slug','image','price','sale_price','description','category_id','status'
    ];
    // 1-1
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    // 1-n
    public function images()
    {
        return $this->hasMany(ProductImage::class,'product_id','id');
    }
    
}

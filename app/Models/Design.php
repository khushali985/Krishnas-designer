<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Design extends Model
{
    protected $fillable = [
        'category_id',
        'collection_id',
        'name',
        'slug',
        'description',
        'price',
        'featured_image',
        'is_featured'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function images()
    {
        return $this->hasMany(DesignImage::class);
    }

    public function attributes()
    {
        return $this->hasMany(DesignAttribute::class);
    }
}
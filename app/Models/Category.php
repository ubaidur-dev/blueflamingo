<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model implements HasMedia
{
   use InteractsWithMedia, SoftDeletes;

   protected $fillable = [
    'name',
    'slug',
    'description',
    'parent_id',
    'is_active',
   ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    


    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    


    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    


    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    


    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('categories')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
            ->useDisk('public');
    }

    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive')->orderBy('name', 'asc');
    }

    


    public function getImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('categories');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_categories');
    }
}

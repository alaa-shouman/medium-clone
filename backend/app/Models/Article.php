<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'body',
        'excerpt',
        'clapsCount',
        'image',
        'published',
        'user_id',
    ];
protected $appends = [
        'image_path',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tags()
    {
        return $this->belongsToMany(User::class);
    }

    public function getCreatedAttribute($value): string
    {
        return Carbon::parse($value)->diffForHumans();
    }

    public function getRouteKey(): string{
        return 'slug';
    }

    public function scopePublished($query): Builder
    {
        return $query->where('published', true);
    }

    public function getImagePathAttribute(): string
    {
        return asset($this->image);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'title', 'slug', 'description', 'image'];

    protected static function booted(): void
    {
        static::creating(function ($blog) {
            $blog->slug = Str::slug($blog->title);
        });
        static::updating(function ($blog) {
            $blog->slug = Str::slug($blog->title);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->description));
        return max(1, ceil($words / 200)); // 200 kata/menit
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'course_module_id', 'title', 'slug', 'content', 'video_url',
        'duration_minutes', 'sort_order', 'is_free',
    ];

    protected function casts(): array
    {
        return ['is_free' => 'boolean'];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'course_module_id');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(LessonAttachment::class);
    }

    public function exercises(): HasMany
    {
        return $this->hasMany(Exercise::class)->orderBy('sort_order');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(LessonVideo::class)->orderBy('sort_order');
    }
}

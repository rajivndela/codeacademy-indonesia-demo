<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LessonVideo extends Model
{
    protected $fillable = [
        'lesson_id',
        'uploaded_by',
        'title',
        'description',
        'file_path',
        'mime_type',
        'thumbnail_path',
        'duration_seconds',
        'sort_order',
    ];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function watchProgress(): HasMany
    {
        return $this->hasMany(VideoWatchProgress::class);
    }
}

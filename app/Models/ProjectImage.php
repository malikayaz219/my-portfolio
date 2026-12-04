<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProjectImage extends Model
{
    protected $guarded = [];

    protected $appends = ['url'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** Bundled seed images live in public/images, uploads live on the public disk. */
    public function getUrlAttribute(): string
    {
        return str_starts_with($this->path, 'images/')
            ? asset($this->path)
            : Storage::disk('public')->url($this->path);
    }
}

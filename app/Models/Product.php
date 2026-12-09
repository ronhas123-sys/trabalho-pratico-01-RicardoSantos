<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'collection_id',
    'name',
    'slug',
    'price',
    'size',
    'description',
    'cover_image',
    'host_name',
    'published_at',
    'topics',
    'highlights',
    'transcript',
    'audio_url',
])]
class Product extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'topics' => 'array',
            'highlights' => 'array',
        ];
    }

    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    public function getAudioSourceUrlAttribute(): ?string
    {
        if (! $this->audio_url) {
            return null;
        }

        if (Str::startsWith($this->audio_url, 'https://')) {
            return $this->audio_url;
        }

        if (Str::startsWith($this->audio_url, 'http://')) {
            return null;
        }

        return asset($this->audio_url);
    }
}

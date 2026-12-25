<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id', 'title', 'slug', 'document_type', 'category', 'document_number',
    'year', 'description', 'file_path', 'file_name', 'file_size', 'status', 'published_at',
])]
class QualityDocument extends Model
{
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], trim($term)).'%';

        return $query->where(function (Builder $q) use ($like) {
            // whereLike(caseSensitive: false) memakai ILIKE di PostgreSQL
            // sehingga pencarian tetap tidak peka huruf besar/kecil.
            $q->whereLike('title', $like)
                ->orWhereLike('document_number', $like)
                ->orWhereLike('description', $like);
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }

        if (! empty($filters['year'])) {
            $query->where('year', (int) $filters['year']);
        }

        return $query;
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at && $this->published_at->lte(now());
    }

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'file_size' => 'integer',
            'published_at' => 'datetime',
        ];
    }
}

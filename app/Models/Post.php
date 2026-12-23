<?php

namespace App\Models;

use App\Support\Media;
use Carbon\Carbon;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'type',
    'title',
    'slug',
    'category',
    'excerpt',
    'body',
    'image',
    'published_at',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    public const TYPE_BERITA = 'berita';

    public const TYPE_PENGUMUMAN = 'pengumuman';

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image);
    }

    public function getSummaryAttribute(): string
    {
        if (filled($this->excerpt)) {
            return $this->excerpt;
        }

        return Str::limit(strip_tags((string) $this->body), 160);
    }

    public function getPublishedDateAttribute(): ?Carbon
    {
        return $this->published_at;
    }

    /**
     * @return array<int, string>
     */
    public function getBodyParagraphsAttribute(): array
    {
        return array_values(array_filter(array_map(
            fn (string $paragraph) => trim($paragraph),
            preg_split('/\r\n\r\n|\r\r|\n\n/', (string) $this->body) ?: []
        )));
    }
}

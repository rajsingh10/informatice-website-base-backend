<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class EventReview extends Model
{
    protected $table = 'event_reviews';

    protected $fillable = [
        'event_id',
        'title',
        'description',
        'image',
        'image_alt',
        'video',
        'video_poster',
        'media',
        'is_published',
    ];

    protected $casts = [
        'event_id'     => 'integer',
        'media'        => 'array',
        'is_published' => 'boolean',
    ];

    protected static ?bool $tableChecked = null;

    /**
     * Ensure event_reviews table exists (auto-creates if migration hasn't been run).
     */
    public static function ensureTable(): bool
    {
        if (static::$tableChecked !== null) {
            return static::$tableChecked;
        }

        try {
            if (Schema::hasTable('event_reviews')) {
                return static::$tableChecked = true;
            }

            Schema::create('event_reviews', function ($table) {
                $table->id();
                $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
                $table->string('title', 255)->nullable();
                $table->text('description')->nullable();
                $table->string('image', 1000)->nullable();
                $table->string('image_alt', 255)->nullable();
                $table->string('video', 1000)->nullable();
                $table->string('video_poster', 1000)->nullable();
                $table->json('media')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });

            return static::$tableChecked = Schema::hasTable('event_reviews');
        } catch (\Throwable $e) {
            return static::$tableChecked = false;
        }
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Normalize media array items to { url, alt, type }.
     */
    public static function normalizeMedia(?array $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $normalized = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $url = trim((string) ($item['url'] ?? ''));
            if ($url === '') {
                continue;
            }
            $type = strtolower(trim((string) ($item['type'] ?? 'image')));
            if (! in_array($type, ['image', 'video'], true)) {
                $type = 'image';
            }
            $normalized[] = [
                'url'  => $url,
                'alt'  => (string) ($item['alt'] ?? ''),
                'type' => $type,
            ];
        }

        return $normalized;
    }

    public function toPayload(): array
    {
        $video = $this->video ? (string) $this->video : null;

        return [
            'id'          => (int) $this->id,
            'eventId'     => (int) $this->event_id,
            'eventTitle'  => (string) ($this->event?->title ?? ''),
            'eventSlug'   => (string) ($this->event?->slug ?? ''),
            'title'       => (string) ($this->title ?? ''),
            'description' => (string) ($this->description ?? ''),
            'image'       => $this->image ? (string) $this->image : null,
            'imageAlt'    => $this->image_alt ? (string) $this->image_alt : null,
            'video'       => $video,
            'videoUrl'    => $video,
            'videoPoster' => $this->video_poster ? (string) $this->video_poster : null,
            'media'       => static::normalizeMedia($this->media),
            'isPublished' => (bool) $this->is_published,
            'createdAt'   => $this->created_at?->toISOString(),
            'updatedAt'   => $this->updated_at?->toISOString(),
        ];
    }
}

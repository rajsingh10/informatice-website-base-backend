<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class HeroSlide extends Model
{
    use HasFactory;

    protected $table = 'hero_slides';

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'isFeatured',
        'primaryButtonText',
        'primaryButtonUrl',
        'secondaryButtonText',
        'secondaryButtonUrl',
        'image',
        'imageAlt',
        'ratingText',
        'content',
        'order',
        'isPublished',
    ];

    protected $casts = [
        'isFeatured'  => 'boolean',
        'isPublished' => 'boolean',
        'content'     => 'array',
        'order'       => 'integer',
    ];

    protected static ?bool $hasRatingContentCols = null;

    /**
     * Ensure 'ratingText' and 'content' columns exist, attempting to add them automatically if missing.
     */
    public static function ensureRatingAndContentColumns(): bool
    {
        if (static::$hasRatingContentCols !== null) {
            return static::$hasRatingContentCols;
        }

        try {
            $hasRating = Schema::hasColumn('hero_slides', 'ratingText');
            $hasContent = Schema::hasColumn('hero_slides', 'content');

            if (! $hasRating || ! $hasContent) {
                Schema::table('hero_slides', function ($table) use ($hasRating, $hasContent) {
                    if (! $hasRating) {
                        $table->string('ratingText', 255)->nullable()->after('imageAlt');
                    }
                    if (! $hasContent) {
                        $table->json('content')->nullable()->after($hasRating ? 'ratingText' : 'imageAlt');
                    }
                });
            }

            return static::$hasRatingContentCols = (
                Schema::hasColumn('hero_slides', 'ratingText')
                && Schema::hasColumn('hero_slides', 'content')
            );
        } catch (\Throwable $e) {
            return static::$hasRatingContentCols = false;
        }
    }

    public function getFillable(): array
    {
        $fillable = $this->fillable;
        if (! static::ensureRatingAndContentColumns()) {
            $fillable = array_values(array_diff($fillable, ['ratingText', 'content']));
        }
        return $fillable;
    }

    /**
     * Public representation of a hero slide.
     */
    public function toPublicPayload(): array
    {
        $savedContent = is_array($this->content) ? $this->content : [];
        $ratingText = (string) ($this->ratingText ?? ($savedContent['ratingText'] ?? $savedContent['rating_text'] ?? ''));
        $content = array_merge($savedContent, [
            'ratingText' => $ratingText,
        ]);

        return [
            'id'                  => (int) $this->id,
            'title'               => (string) $this->title,
            'subtitle'            => (string) ($this->subtitle ?? $this->description ?? ''),
            'description'         => (string) ($this->description ?? $this->subtitle ?? ''),
            'isFeatured'          => (bool) $this->isFeatured,
            'featured'            => (bool) $this->isFeatured,
            'primaryButtonText'   => (string) ($this->primaryButtonText ?? ''),
            'primaryButtonUrl'    => (string) ($this->primaryButtonUrl ?? ''),
            'secondaryButtonText' => (string) ($this->secondaryButtonText ?? ''),
            'secondaryButtonUrl'  => (string) ($this->secondaryButtonUrl ?? ''),
            'image'               => (string) ($this->image ?? ''),
            'imageAlt'            => (string) ($this->imageAlt ?? ''),
            'ratingText'          => $ratingText,
            'content'             => $content,
            'order'               => (int) $this->order,
            'isPublished'         => (bool) $this->isPublished,
            'created_at'          => $this->created_at ? $this->created_at->toISOString() : null,
            'updated_at'          => $this->updated_at ? $this->updated_at->toISOString() : null,
        ];
    }

    /**
     * Admin representation of a hero slide.
     */
    public function toAdminPayload(): array
    {
        return $this->toPublicPayload();
    }
}


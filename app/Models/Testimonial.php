<?php

namespace App\Models;

use App\Models\Concerns\HasVideoFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Testimonial extends Model
{
    use HasVideoFields;

    protected $table = 'testimonials';

    protected $fillable = [
        'name',
        'designation',
        'company',
        'photo',
        'imageAlt',
        'rating',
        'text',
        'isFeatured',
        'video',
        'videoUrl',
        'videoPoster',
        'metric',
        'order',
        'isPublished',
    ];

    protected static ?bool $hasImageAltCol = null;

    /**
     * Dynamically filter fillable attributes based on database columns.
     */
    public function getFillable(): array
    {
        $this->ensureVideoColumns();
        $fillable = $this->fillable;
        try {
            if (static::$hasImageAltCol === null) {
                static::$hasImageAltCol = Schema::hasColumn($this->getTable(), 'imageAlt');
            }
            if (! static::$hasImageAltCol) {
                $fillable = array_values(array_diff($fillable, ['imageAlt']));
            }
        } catch (\Throwable $e) {
            // fallback
        }
        return $fillable;
    }

    /**
     * Store base64 data URI to disk and return public URL.
     */
    protected function storeBase64File(string $dataUri, string $prefix = 'media'): string
    {
        if (preg_match('/^data:([^;]+);base64,(.+)$/s', $dataUri, $matches)) {
            $mimeType = strtolower(trim($matches[1]));
            $binary = base64_decode($matches[2], true);
            if ($binary !== false) {
                $mimeMap = [
                    'video/mp4' => 'mp4',
                    'video/webm' => 'webm',
                    'video/ogg' => 'ogv',
                    'video/quicktime' => 'mov',
                    'video/x-msvideo' => 'avi',
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    'image/gif' => 'gif',
                    'image/svg+xml' => 'svg',
                ];
                $ext = $mimeMap[$mimeType] ?? ($prefix === 'vid' ? 'mp4' : 'jpg');
                $subDir = 'uploads/testimonials';
                $destDir = public_path($subDir);
                if (! file_exists($destDir)) {
                    @mkdir($destDir, 0755, true);
                }
                $filename = $prefix . '_' . uniqid() . '.' . $ext;
                file_put_contents($destDir . '/' . $filename, $binary);
                $relPath = $subDir . '/' . $filename;
                if (class_exists(\App\Http\Controllers\Admin\AuthController::class)) {
                    return \App\Http\Controllers\Admin\AuthController::publicFileUrl($relPath);
                }
                return asset($relPath);
            }
        }
        return $dataUri;
    }

    /**
     * Set the photo attribute and safely handle base64 uploads.
     */
    public function setPhotoAttribute($value): void
    {
        if (is_string($value) && str_starts_with($value, 'data:image')) {
            $value = $this->storeBase64File($value, 'photo');
        }
        $this->attributes['photo'] = $value;
    }

    /**
     * Get imageAlt attribute safely.
     */
    public function getImageAltAttribute(): string
    {
        if (array_key_exists('imageAlt', $this->attributes) && $this->attributes['imageAlt'] !== null) {
            return (string) $this->attributes['imageAlt'];
        }

        return '';
    }

    protected $casts = [
        'rating' => 'integer',
        'isFeatured' => 'boolean',
        'metric' => 'array',
        'order' => 'integer',
        'isPublished' => 'boolean',
    ];

    /**
     * Default metric structure.
     */
    public static function defaultMetric(): array
    {
        return [
            'label' => '',
            'value' => '',
        ];
    }

    /**
     * Validation rules for store/update.
     */
    public static function validationRules(bool $isUpdate = false): array
    {
        $prefix = $isUpdate ? 'sometimes|' : '';

        return [
            'name' => "{$prefix}required|string|max:255",
            'designation' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'photo' => 'nullable|string|max:1000',
            'imageAlt' => 'nullable|string|max:500',
            'rating' => "{$prefix}required|integer|min:1|max:5",
            'text' => "{$prefix}required|string",
            'isFeatured' => 'nullable|boolean',
            'video' => 'nullable',
            'videoUrl' => 'nullable',
            'video_url' => 'nullable',
            'videoPoster' => 'nullable',
            'video_poster' => 'nullable',
            'metric' => 'nullable|array',
            'metric.label' => 'nullable|string|max:255',
            'metric.value' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'isPublished' => 'nullable|boolean',
        ];
    }

    /**
     * Scope for published testimonials.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('isPublished', true);
    }

    /**
     * Scope for filtering featured testimonials.
     */
    public function scopeFeatured(Builder $query, ?bool $isFeatured = true): Builder
    {
        if ($isFeatured === null) {
            return $query;
        }

        return $query->where('isFeatured', (bool) $isFeatured);
    }

    /**
     * Scope for filtering by minimum rating.
     */
    public function scopeMinRating(Builder $query, ?int $rating): Builder
    {
        if ($rating === null || $rating < 1) {
            return $query;
        }

        return $query->where('rating', '>=', min(5, $rating));
    }

    /**
     * Resolved metric object.
     */
    public function resolvedMetric(): array
    {
        $defaults = static::defaultMetric();
        if (! is_array($this->metric)) {
            return $defaults;
        }

        return array_merge($defaults, $this->metric);
    }

    /**
     * Public payload shape defined in Informatic Website 2.0 Backend API Specification.
     */
    public function toPublicPayload(): array
    {
        return [
            'id' => (int) $this->id,
            'name' => (string) $this->name,
            'designation' => (string) ($this->designation ?? ''),
            'company' => (string) ($this->company ?? ''),
            'photo' => (string) ($this->photo ?? ''),
            'imageAlt' => (string) ($this->imageAlt ?? ''),
            'rating' => (int) ($this->rating ?? 5),
            'text' => (string) $this->text,
            'isFeatured' => (bool) $this->isFeatured,
            'video' => (string) ($this->video ?: ($this->videoUrl ?? '')),
            'videoUrl' => (string) ($this->videoUrl ?: ($this->video ?? '')),
            'videoPoster' => (string) ($this->videoPoster ?? ''),
            'metric' => $this->resolvedMetric(),
            'order' => (int) ($this->order ?? 0),
            'isPublished' => (bool) $this->isPublished,
        ];
    }

    /**
     * Admin payload includes audit timestamps.
     */
    public function toAdminPayload(): array
    {
        $payload = $this->toPublicPayload();
        $payload['createdAt'] = $this->created_at?->toISOString();
        $payload['updatedAt'] = $this->updated_at?->toISOString();

        return $payload;
    }
}

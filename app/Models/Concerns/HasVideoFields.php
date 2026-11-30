<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Schema;

trait HasVideoFields
{
    protected static array $videoColumnsChecked = [];

    /**
     * Ensure video, videoUrl, and videoPoster columns exist on the model's table.
     */
    public function ensureVideoColumns(): void
    {
        $tableName = $this->getTable();
        if (isset(static::$videoColumnsChecked[$tableName])) {
            return;
        }

        try {
            $missing = [];
            foreach (['video', 'videoUrl', 'videoPoster'] as $col) {
                if (! Schema::hasColumn($tableName, $col)) {
                    $missing[] = $col;
                }
            }

            if (! empty($missing)) {
                Schema::table($tableName, function ($table) use ($missing) {
                    foreach ($missing as $col) {
                        $table->string($col, 1024)->nullable();
                    }
                });
            }

            static::$videoColumnsChecked[$tableName] = true;
        } catch (\Throwable $e) {
            static::$videoColumnsChecked[$tableName] = false;
        }
    }

    /**
     * Set the video attribute and keep videoUrl synchronized.
     */
    public function setVideoAttribute($value): void
    {
        if (is_string($value) && str_starts_with($value, 'data:') && method_exists($this, 'storeBase64File')) {
            $value = $this->storeBase64File($value, 'vid');
        }

        $this->attributes['video'] = $value;
        if (! array_key_exists('videoUrl', $this->attributes) || empty($this->attributes['videoUrl']) || $value === '' || $value === null) {
            $this->attributes['videoUrl'] = $value;
        }
    }

    /**
     * Set the videoUrl attribute and keep video synchronized.
     */
    public function setVideoUrlAttribute($value): void
    {
        if (is_string($value) && str_starts_with($value, 'data:') && method_exists($this, 'storeBase64File')) {
            $value = $this->storeBase64File($value, 'vid');
        }

        $this->attributes['videoUrl'] = $value;
        if (! array_key_exists('video', $this->attributes) || empty($this->attributes['video']) || $value === '' || $value === null) {
            $this->attributes['video'] = $value;
        }
    }

    /**
     * Set the videoPoster attribute (handling base64 data URI if supported).
     */
    public function setVideoPosterAttribute($value): void
    {
        if (is_string($value) && str_starts_with($value, 'data:') && method_exists($this, 'storeBase64File')) {
            $value = $this->storeBase64File($value, 'poster');
        }

        $this->attributes['videoPoster'] = $value;
    }

    /**
     * Get video attribute safely with fallback to videoUrl.
     */
    public function getVideoAttribute(): string
    {
        $val = $this->attributes['video'] ?? $this->attributes['videoUrl'] ?? '';
        return (string) ($val ?? '');
    }

    /**
     * Get videoUrl attribute safely with fallback to video.
     */
    public function getVideoUrlAttribute(): string
    {
        $val = $this->attributes['videoUrl'] ?? $this->attributes['video'] ?? '';
        return (string) ($val ?? '');
    }

    /**
     * Get videoPoster attribute safely.
     */
    public function getVideoPosterAttribute(): string
    {
        return (string) ($this->attributes['videoPoster'] ?? '');
    }

    /**
     * Normalized video fields for API payloads.
     */
    public function videoPayload(): array
    {
        $video = (string) ($this->video ?: ($this->videoUrl ?? ''));
        $videoUrl = (string) ($this->videoUrl ?: ($this->video ?? ''));

        return [
            'video'       => $video,
            'videoUrl'    => $videoUrl,
            'videoPoster' => (string) ($this->videoPoster ?? ''),
        ];
    }
}

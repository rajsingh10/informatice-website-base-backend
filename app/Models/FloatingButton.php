<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class FloatingButton extends Model
{
    protected $table = 'floating_buttons';

    protected $fillable = [
        'enabled',
        'chatbotEnabled',
        'buttonText',
        'buttonLink',
        'buttonColor',
        'textColor',
        'position',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'chatbotEnabled' => 'boolean',
    ];

    protected static ?bool $hasChatbotEnabledCol = null;

    /**
     * Check if 'chatbotEnabled' column exists, attempting to add it automatically if missing.
     */
    public static function hasChatbotEnabledColumn(): bool
    {
        if (static::$hasChatbotEnabledCol !== null) {
            return static::$hasChatbotEnabledCol;
        }

        try {
            if (Schema::hasColumn('floating_buttons', 'chatbotEnabled')) {
                return static::$hasChatbotEnabledCol = true;
            }

            Schema::table('floating_buttons', function ($table) {
                $table->boolean('chatbotEnabled')->default(true)->after('enabled');
            });

            return static::$hasChatbotEnabledCol = Schema::hasColumn('floating_buttons', 'chatbotEnabled');
        } catch (\Throwable $e) {
            return static::$hasChatbotEnabledCol = false;
        }
    }

    /**
     * Dynamically filter fillable attributes based on database columns.
     */
    public function getFillable(): array
    {
        $fillable = $this->fillable;
        if (! static::hasChatbotEnabledColumn()) {
            $fillable = array_values(array_diff($fillable, ['chatbotEnabled']));
        }
        return $fillable;
    }

    /** Default button configuration */
    public static function defaults(): array
    {
        return [
            'enabled'        => true,
            'chatbotEnabled' => true,
            'buttonText'     => 'Contact us',
            'buttonLink'     => '/contact',
            'buttonColor'    => '#2563eb',
            'textColor'      => '#ffffff',
            'position'       => 'bottom-right',
            // Aliases for compatibility
            'text'           => 'Contact us',
            'link'           => '/contact',
            'screenPosition' => 'bottom-right',
        ];
    }

    /**
     * Get or create the singleton record.
     */
    public static function getSingleton(): self
    {
        $instance = static::first();

        if (! $instance) {
            $createData = [
                'enabled'     => true,
                'buttonText'  => 'Contact us',
                'buttonLink'  => '/contact',
                'buttonColor' => '#2563eb',
                'textColor'   => '#ffffff',
                'position'    => 'bottom-right',
            ];
            if (static::hasChatbotEnabledColumn()) {
                $createData['chatbotEnabled'] = true;
            }
            $instance = static::create($createData);
        }

        return $instance;
    }

    /**
     * Format payload for Admin response.
     */
    public function toPayload(): array
    {
        return [
            'id'              => $this->id,
            'enabled'         => (bool) $this->enabled,
            'chatbotEnabled'  => (bool) ($this->chatbotEnabled ?? true),
            'buttonText'      => $this->buttonText ?: 'Contact us',
            'buttonLink'      => $this->buttonLink ?: '/contact',
            'buttonColor'     => $this->buttonColor ?: '#2563eb',
            'textColor'       => $this->textColor ?: '#ffffff',
            'position'        => $this->position ?: 'bottom-right',
            // Aliases for camelCase & snake_case compatibility
            'chatbot_enabled' => (bool) ($this->chatbotEnabled ?? true),
            'text'            => $this->buttonText ?: 'Contact us',
            'link'            => $this->buttonLink ?: '/contact',
            'screenPosition'  => $this->position ?: 'bottom-right',
            'button_text'     => $this->buttonText ?: 'Contact us',
            'button_link'     => $this->buttonLink ?: '/contact',
            'button_color'    => $this->buttonColor ?: '#2563eb',
            'text_color'      => $this->textColor ?: '#ffffff',
            'screen_position' => $this->position ?: 'bottom-right',
            'updatedAt'       => $this->updated_at?->toISOString() ?? now()->toISOString(),
        ];
    }

    /**
     * Format payload for Public website response.
     */
    public function toPublicPayload(): array
    {
        return [
            'enabled'        => (bool) $this->enabled,
            'chatbotEnabled' => (bool) ($this->chatbotEnabled ?? true),
            'buttonText'     => $this->buttonText ?: 'Contact us',
            'buttonLink'     => $this->buttonLink ?: '/contact',
            'buttonColor'    => $this->buttonColor ?: '#2563eb',
            'textColor'      => $this->textColor ?: '#ffffff',
            'position'       => $this->position ?: 'bottom-right',
            'text'           => $this->buttonText ?: 'Contact us',
            'link'           => $this->buttonLink ?: '/contact',
            'screenPosition' => $this->position ?: 'bottom-right',
            'updatedAt'      => $this->updated_at?->toISOString() ?? now()->toISOString(),
        ];
    }
}


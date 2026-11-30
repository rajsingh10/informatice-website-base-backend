<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * CTA Section (Call To Action banner)
 *
 * Singleton model — only one row ever exists.
 * Supports dynamic buttons with per-button enable/disable,
 * badge, title, description, and highlights list.
 */
class CtaSection extends Model
{
    protected $table = 'cta_sections';

    protected $fillable = [
        'is_active',
        'badge_text',
        'badge_visible',
        'title',
        'description',
        'highlights',
        'bg_color',
        'bg_image',
        'buttons',
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'badge_visible' => 'boolean',
        'highlights'    => 'array',
        'buttons'       => 'array',
    ];

    // -------------------------------------------------------------------------
    //  Factory defaults
    // -------------------------------------------------------------------------

    /**
     * Default data matching the UI screenshot.
     */
    public static function defaults(): array
    {
        return [
            'is_active'     => true,
            'badge_text'    => 'Priority Care • 100% Confidential Consultations',
            'badge_visible' => true,
            'title'         => 'Ready to Begin Your Wellness & Fertility Journey?',
            'description'   => 'Get compassionate medical expertise, personalized fertility counseling, and holistic therapies tailored to your needs. Schedule your confidential consultation today.',
            'highlights'    => [
                '100% Confidential',
                'Experienced Specialists',
                'Holistic & Clinical Excellence',
            ],
            'bg_color'      => '#10754a',
            'bg_image'      => '',
            'buttons'       => [
                [
                    'id'        => 'book-appointment',
                    'label'     => 'Book Appointment',
                    'url'       => '/contact',
                    'icon'      => 'calendar',
                    'type'      => 'primary',    // primary | secondary | outline | phone
                    'is_active' => true,
                    'order'     => 1,
                ],
                [
                    'id'        => 'call-phone',
                    'label'     => 'Call 91 81558 80202',
                    'url'       => 'tel:+918155880202',
                    'icon'      => 'phone',
                    'type'      => 'phone',
                    'is_active' => true,
                    'order'     => 2,
                ],
            ],
        ];
    }

    // -------------------------------------------------------------------------
    //  Singleton helpers
    // -------------------------------------------------------------------------

    /**
     * Always return the one-and-only CTA record, creating it if absent.
     */
    public static function getSingleton(): static
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('cta_sections')) {
                if (! \Illuminate\Support\Facades\Schema::hasColumn('cta_sections', 'highlights')) {
                    \Illuminate\Support\Facades\Schema::table('cta_sections', function (\Illuminate\Database\Schema\Blueprint $table) {
                        $table->json('highlights')->nullable()->after('description');
                    });
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $instance = static::first();
        if (! $instance) {
            $instance = static::create(static::defaults());
        }

        return $instance;
    }

    // -------------------------------------------------------------------------
    //  Highlights normalization
    // -------------------------------------------------------------------------

    /**
     * Normalize highlights array.
     */
    public static function normalizeHighlights(mixed $rawHighlights): array
    {
        if (is_string($rawHighlights)) {
            $decoded = json_decode($rawHighlights, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $rawHighlights = $decoded;
            } else {
                $rawHighlights = array_filter(array_map('trim', explode("\n", $rawHighlights)));
            }
        }

        if (! is_array($rawHighlights)) {
            return static::defaults()['highlights'];
        }

        $normalized = [];
        foreach ($rawHighlights as $item) {
            if (is_string($item)) {
                $trimmed = trim($item);
                if ($trimmed !== '') {
                    $normalized[] = $trimmed;
                }
            } elseif (is_array($item)) {
                $text = (string) ($item['text'] ?? $item['label'] ?? $item['title'] ?? '');
                if ($text !== '') {
                    $normalized[] = $text;
                }
            }
        }

        return ! empty($normalized) ? array_values($normalized) : static::defaults()['highlights'];
    }

    // -------------------------------------------------------------------------
    //  Button normalization
    // -------------------------------------------------------------------------

    /**
     * Normalize a raw array of button objects into a consistent shape.
     */
    public static function normalizeButtons(array $rawButtons): array
    {
        $normalized = [];
        $order = 1;

        foreach ($rawButtons as $item) {
            if (! is_array($item)) {
                continue;
            }

            $label = (string) ($item['label'] ?? $item['text'] ?? 'Button');
            $id    = ! empty($item['id']) ? (string) $item['id'] : Str::slug($label);
            if (empty($id)) {
                $id = 'btn-' . $order;
            }

            $isActive = true;
            if (array_key_exists('is_active', $item)) {
                $isActive = (bool) filter_var($item['is_active'], FILTER_VALIDATE_BOOLEAN);
            } elseif (array_key_exists('isActive', $item)) {
                $isActive = (bool) filter_var($item['isActive'], FILTER_VALIDATE_BOOLEAN);
            } elseif (array_key_exists('enabled', $item)) {
                $isActive = (bool) filter_var($item['enabled'], FILTER_VALIDATE_BOOLEAN);
            } elseif (array_key_exists('visible', $item)) {
                $isActive = (bool) filter_var($item['visible'], FILTER_VALIDATE_BOOLEAN);
            }

            $normalized[] = [
                'id'        => $id,
                'label'     => $label,
                'url'       => (string) ($item['url'] ?? $item['link'] ?? $item['href'] ?? '#'),
                'icon'      => (string) ($item['icon'] ?? ''),
                'type'      => (string) ($item['type'] ?? 'primary'),
                'is_active' => $isActive,
                'order'     => isset($item['order']) ? (int) $item['order'] : $order,
            ];

            $order++;
        }

        usort($normalized, fn ($a, $b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));

        return array_values($normalized);
    }

    // -------------------------------------------------------------------------
    //  Payload builders
    // -------------------------------------------------------------------------

    /**
     * Build the API payload.
     *
     * @param bool $isPublic  When true only active buttons are returned.
     */
    public function toPayload(bool $isPublic = false): array
    {
        $defaults   = static::defaults();
        $buttons    = is_array($this->buttons) ? $this->buttons : $defaults['buttons'];
        $buttons    = static::normalizeButtons($buttons);
        $highlights = is_array($this->highlights) ? $this->highlights : $defaults['highlights'];

        if ($isPublic) {
            $buttons = array_values(array_filter($buttons, fn ($b) => ! empty($b['is_active'])));
        }

        return [
            'is_active'     => (bool) ($this->is_active ?? true),
            'badge_text'    => (string) ($this->badge_text ?? $defaults['badge_text']),
            'badge_visible' => (bool) ($this->badge_visible ?? true),
            'title'         => (string) ($this->title ?? $defaults['title']),
            'description'   => (string) ($this->description ?? $defaults['description']),
            'highlights'    => $highlights,
            'bg_color'      => (string) ($this->bg_color ?? $defaults['bg_color']),
            'bg_image'      => (string) ($this->bg_image ?? ''),
            'buttons'       => $buttons,
        ];
    }

    // -------------------------------------------------------------------------
    //  Button CRUD helpers
    // -------------------------------------------------------------------------

    /**
     * Add a new button to the section.
     */
    public function addButton(array $data): array
    {
        $buttons = is_array($this->buttons) ? $this->buttons : static::defaults()['buttons'];
        $buttons = static::normalizeButtons($buttons);

        $label = (string) ($data['label'] ?? $data['text'] ?? 'Button ' . (count($buttons) + 1));
        $id    = ! empty($data['id']) ? (string) $data['id'] : Str::slug($label);

        // Ensure unique ID
        if (empty($id) || $this->findButtonIndex($buttons, $id) !== null) {
            $id = Str::slug($label) . '-' . (count($buttons) + 1);
        }

        $newButton = [
            'id'        => $id,
            'label'     => $label,
            'url'       => (string) ($data['url'] ?? $data['link'] ?? $data['href'] ?? '#'),
            'icon'      => (string) ($data['icon'] ?? ''),
            'type'      => (string) ($data['type'] ?? 'primary'),
            'is_active' => isset($data['is_active'])
                ? (bool) filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN)
                : (isset($data['isActive']) ? (bool) filter_var($data['isActive'], FILTER_VALIDATE_BOOLEAN) : true),
            'order'     => isset($data['order']) ? (int) $data['order'] : count($buttons) + 1,
        ];

        $buttons[] = $newButton;
        $this->buttons = static::normalizeButtons($buttons);
        $this->save();

        return $newButton;
    }

    /**
     * Update a button by its ID.
     */
    public function updateButton(string $id, array $data): ?array
    {
        $buttons = is_array($this->buttons) ? $this->buttons : static::defaults()['buttons'];
        $idx     = $this->findButtonIndex($buttons, $id);

        if ($idx === null) {
            return null;
        }

        $current = $buttons[$idx];

        $isActive = (bool) ($current['is_active'] ?? true);
        if (array_key_exists('is_active', $data)) {
            $isActive = (bool) filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN);
        } elseif (array_key_exists('isActive', $data)) {
            $isActive = (bool) filter_var($data['isActive'], FILTER_VALIDATE_BOOLEAN);
        } elseif (array_key_exists('enabled', $data)) {
            $isActive = (bool) filter_var($data['enabled'], FILTER_VALIDATE_BOOLEAN);
        }

        $buttons[$idx] = [
            'id'        => (string) ($data['id'] ?? $current['id']),
            'label'     => (string) ($data['label'] ?? $data['text'] ?? $current['label']),
            'url'       => (string) (array_key_exists('url', $data) ? $data['url'] : ($data['link'] ?? $data['href'] ?? $current['url'] ?? '#')),
            'icon'      => (string) ($data['icon'] ?? $current['icon'] ?? ''),
            'type'      => (string) ($data['type'] ?? $current['type'] ?? 'primary'),
            'is_active' => $isActive,
            'order'     => isset($data['order']) ? (int) $data['order'] : ($current['order'] ?? $idx + 1),
        ];

        $this->buttons = static::normalizeButtons($buttons);
        $this->save();

        return $buttons[$idx];
    }

    /**
     * Delete a button by its ID.
     */
    public function deleteButton(string $id): bool
    {
        $buttons = is_array($this->buttons) ? $this->buttons : static::defaults()['buttons'];
        $idx     = $this->findButtonIndex($buttons, $id);

        if ($idx === null) {
            return false;
        }

        array_splice($buttons, $idx, 1);
        $this->buttons = static::normalizeButtons($buttons);
        $this->save();

        return true;
    }

    /**
     * Toggle a single button's is_active state.
     */
    public function toggleButton(string $id, ?bool $explicitState = null): ?array
    {
        $buttons = is_array($this->buttons) ? $this->buttons : static::defaults()['buttons'];
        $idx     = $this->findButtonIndex($buttons, $id);

        if ($idx === null) {
            return null;
        }

        $newState                       = $explicitState !== null ? $explicitState : ! (! empty($buttons[$idx]['is_active']));
        $buttons[$idx]['is_active']     = $newState;

        $this->buttons = static::normalizeButtons($buttons);
        $this->save();

        return $buttons[$idx];
    }

    /**
     * Enable or disable ALL buttons at once.
     */
    public function setAllButtonsActive(bool $state): array
    {
        $buttons = is_array($this->buttons) ? $this->buttons : static::defaults()['buttons'];
        $buttons = static::normalizeButtons($buttons);

        foreach ($buttons as &$btn) {
            $btn['is_active'] = $state;
        }
        unset($btn);

        $this->buttons = $buttons;
        $this->save();

        return $buttons;
    }

    /**
     * Reorder buttons by an ordered array of IDs.
     */
    public function reorderButtons(array $orderedIds): array
    {
        $buttons = is_array($this->buttons) ? $this->buttons : static::defaults()['buttons'];
        $byId    = [];
        foreach ($buttons as $b) {
            $byId[$b['id']] = $b;
        }

        $reordered = [];
        $order     = 1;
        foreach ($orderedIds as $oid) {
            if (isset($byId[$oid])) {
                $item          = $byId[$oid];
                $item['order'] = $order++;
                $reordered[]   = $item;
                unset($byId[$oid]);
            }
        }

        // Append any IDs not mentioned in the reorder list
        foreach ($byId as $remaining) {
            $remaining['order'] = $order++;
            $reordered[]        = $remaining;
        }

        $this->buttons = $reordered;
        $this->save();

        return $reordered;
    }

    // -------------------------------------------------------------------------
    //  Private helpers
    // -------------------------------------------------------------------------

    /**
     * Find a button's array index by its ID.
     */
    protected function findButtonIndex(array $buttons, string $id): ?int
    {
        foreach ($buttons as $i => $b) {
            if (isset($b['id']) && (string) $b['id'] === (string) $id) {
                return $i;
            }
        }

        return null;
    }
}

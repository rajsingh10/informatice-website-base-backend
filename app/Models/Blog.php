<?php

namespace App\Models;

use App\Models\Concerns\HasVideoFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasVideoFields;

    protected $table = 'blogs';

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'features',
        'sections',
        'keyTakeaways',
        'conclusion',
        'image',
        'imageAlt',
        'video',
        'videoUrl',
        'videoPoster',
        'category',
        'categories',
        'author',
        'date',
        'readTime',
        'tags',
        'isFeatured',
        'status',
        'seo',
    ];

    /**
     * Dynamically filter fillable attributes based on database columns.
     */
    public function getFillable(): array
    {
        $this->ensureVideoColumns();
        $fillable = $this->fillable;
        try {
            if (! Schema::hasColumn($this->getTable(), 'imageAlt')) {
                $fillable = array_values(array_diff($fillable, ['imageAlt']));
            }
        } catch (\Throwable $e) {
            // fallback
        }
        return $fillable;
    }

    /**
     * Get imageAlt with graceful fallback to seo.imageAlt if column not present.
     */
    public function getImageAltAttribute(): string
    {
        if (array_key_exists('imageAlt', $this->attributes) && $this->attributes['imageAlt'] !== null) {
            return (string) $this->attributes['imageAlt'];
        }

        if (is_array($this->seo) && ! empty($this->seo['imageAlt'])) {
            return (string) $this->seo['imageAlt'];
        }

        return '';
    }

    protected $casts = [
        'author'       => 'array',
        'tags'         => 'array',
        'categories'   => 'array',
        'features'     => 'array',
        'sections'     => 'array',
        'keyTakeaways' => 'array',
        'isFeatured'   => 'boolean',
        'seo'          => 'array',
        'date'         => 'date:Y-m-d',
    ];

    /**
     * Generate unique slug from title.
     */
    public static function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $counter = 1;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $counter++;
            $slug = "{$base}-{$counter}";
        }

        return $slug;
    }

    /**
     * Compute read time from HTML content (avg 200 words/min).
     */
    public static function calculateReadTime(?string $content): string
    {
        $words = str_word_count(strip_tags((string) $content));
        $minutes = max(1, (int) ceil($words / 200));
        return "{$minutes} min";
    }

    /**
     * Resolve effective SEO for this article.
     * Uses post's seo if set, else 'blog-detail' page SEO default.
     */
    public function resolveSeo(): array
    {
        if (! empty($this->seo) && is_array($this->seo) && (! empty($this->seo['title']) || ! empty($this->seo['description']))) {
            return $this->seo;
        }

        $defaultPageSeo = PageSeo::find('blog-detail');
        if ($defaultPageSeo) {
            $seo = $defaultPageSeo->toPayload();
            if (empty($seo['title'])) {
                $seo['title'] = $this->title . ' — Blog';
            }
            if (empty($seo['description'])) {
                $seo['description'] = $this->excerpt ?: '';
            }
            return $seo;
        }

        return [
            'title'        => $this->title . ' — Blog',
            'description'  => (string) ($this->excerpt ?? ''),
            'keywords'     => is_array($this->tags) ? implode(', ', $this->tags) : '',
            'ogTitle'      => $this->title,
            'ogDescription'=> (string) ($this->excerpt ?? ''),
            'ogImage'      => (string) ($this->image ?? ''),
            'canonicalUrl' => url("/blog/{$this->slug}"),
            'robots'       => 'index, follow',
            'imageAltMap'  => (object)[],
        ];
    }

    /**
     * Return structured features/sections array with:
     * - title (e.g. "Key Takeaways", "Conclusion", "Title 2")
     * - points (array of bullet points)
     * - content (paragraph text)
     */
    public function getNormalizedFeatures(): array
    {
        $raw = $this->features ?: $this->sections;
        $items = [];

        if (is_array($raw)) {
            foreach ($raw as $sec) {
                if (is_array($sec)) {
                    $title = trim((string) ($sec['title'] ?? $sec['name'] ?? ''));
                    $points = [];
                    if (isset($sec['points']) && is_array($sec['points'])) {
                        $points = array_values(array_filter(array_map('trim', $sec['points']), fn ($p) => $p !== ''));
                    } elseif (isset($sec['items']) && is_array($sec['items'])) {
                        $points = array_values(array_filter(array_map('trim', $sec['items']), fn ($p) => $p !== ''));
                    }
                    $content = trim((string) ($sec['content'] ?? $sec['description'] ?? $sec['text'] ?? ''));
                    if ($title !== '' || ! empty($points) || $content !== '') {
                        $items[] = [
                            'title'   => $title,
                            'points'  => $points,
                            'content' => $content,
                        ];
                    }
                }
            }
        }

        // If direct keyTakeaways column or attribute exists and isn't represented, add it
        if (is_array($this->keyTakeaways) && ! empty($this->keyTakeaways)) {
            $hasKeyTakeaways = false;
            foreach ($items as $item) {
                if (strtolower($item['title']) === 'key takeaways') {
                    $hasKeyTakeaways = true;
                    break;
                }
            }
            if (! $hasKeyTakeaways) {
                $items[] = [
                    'title'   => 'Key Takeaways',
                    'points'  => array_values(array_filter(array_map('trim', $this->keyTakeaways), fn ($p) => $p !== '')),
                    'content' => '',
                ];
            }
        }

        // If direct conclusion column or attribute exists and isn't represented, add it
        if (! empty($this->conclusion)) {
            $hasConclusion = false;
            foreach ($items as $item) {
                if (strtolower($item['title']) === 'conclusion') {
                    $hasConclusion = true;
                    break;
                }
            }
            if (! $hasConclusion) {
                $items[] = [
                    'title'   => 'Conclusion',
                    'points'  => [],
                    'content' => (string) $this->conclusion,
                ];
            }
        }

        return $items;
    }

    /**
     * Extract Key Takeaways bullet list.
     */
    public function getKeyTakeawaysList(): array
    {
        if (is_array($this->keyTakeaways) && ! empty($this->keyTakeaways)) {
            return array_values($this->keyTakeaways);
        }
        foreach ($this->getNormalizedFeatures() as $f) {
            if (strtolower(trim($f['title'])) === 'key takeaways') {
                return $f['points'];
            }
        }
        return [];
    }

    /**
     * Extract Conclusion paragraph text.
     */
    public function getConclusionText(): string
    {
        if (! empty($this->conclusion)) {
            return (string) $this->conclusion;
        }
        foreach ($this->getNormalizedFeatures() as $f) {
            if (strtolower(trim($f['title'])) === 'conclusion') {
                return $f['content'];
            }
        }
        return '';
    }

    /**
     * Get categories list as an array of strings.
     * Always returns an array e.g. ["Design", "Marketing"].
     */
    public function getCategoriesList(): array
    {
        // 1. If categories attribute is already a non-empty array
        if (! empty($this->categories) && is_array($this->categories)) {
            $cleaned = array_values(array_filter(array_map('trim', $this->categories), fn ($v) => $v !== ''));
            if (! empty($cleaned)) {
                return $cleaned;
            }
        }

        // 2. If categories was stored as a JSON string or comma-separated string
        if (is_string($this->categories) && trim($this->categories) !== '') {
            $decoded = json_decode($this->categories, true);
            if (is_array($decoded) && ! empty($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded), fn ($v) => $v !== ''));
            }
            if (str_contains($this->categories, ',')) {
                return array_values(array_filter(array_map('trim', explode(',', $this->categories)), fn ($v) => $v !== ''));
            }
            return [trim($this->categories)];
        }

        // 3. Fallback to primary category string
        if (! empty($this->category) && is_string($this->category)) {
            if (str_contains($this->category, ',')) {
                return array_values(array_filter(array_map('trim', explode(',', $this->category)), fn ($v) => $v !== ''));
            }
            return [trim($this->category)];
        }

        return ['General'];
    }

    /**
     * Compact payload for public feed:
     * id, title, slug, excerpt, image, category, author { name, avatar }, date, readTime, tags
     */
    public function toListPayload(): array
    {
        return [
            'id'           => (int) $this->id,
            'title'        => (string) $this->title,
            'slug'         => (string) $this->slug,
            'excerpt'      => (string) ($this->excerpt ?? ''),
            'features'     => $this->getNormalizedFeatures(),
            'sections'     => $this->getNormalizedFeatures(),
            'keyTakeaways' => $this->getKeyTakeawaysList(),
            'conclusion'   => $this->getConclusionText(),
            'image'        => (string) ($this->image ?? ''),
            'imageAlt'     => (string) ($this->imageAlt ?? ''),
            ...$this->videoPayload(),
            'category'     => (string) ($this->category ?? 'General'),
            'categories'   => $this->getCategoriesList(),
            'author'       => [
                'name'   => $this->author['name'] ?? '',
                'avatar' => $this->author['avatar'] ?? '',
            ],
            'date'         => $this->date ? $this->date->format('Y-m-d') : date('Y-m-d'),
            'readTime'     => (string) ($this->readTime ?? '1 min'),
            'tags'         => is_array($this->tags) ? array_values($this->tags) : [],
            'isFeatured'   => (bool) $this->isFeatured,
        ];
    }

    /**
     * Full payload for public article detail:
     * Adds content and author.designation
     */
    public function toDetailPayload(): array
    {
        return [
            'id'           => (int) $this->id,
            'title'        => (string) $this->title,
            'slug'         => (string) $this->slug,
            'excerpt'      => (string) ($this->excerpt ?? ''),
            'content'      => (string) ($this->content ?? ''),
            'features'     => $this->getNormalizedFeatures(),
            'sections'     => $this->getNormalizedFeatures(),
            'keyTakeaways' => $this->getKeyTakeawaysList(),
            'conclusion'   => $this->getConclusionText(),
            'image'        => (string) ($this->image ?? ''),
            'imageAlt'     => (string) ($this->imageAlt ?? ''),
            ...$this->videoPayload(),
            'category'     => (string) ($this->category ?? 'General'),
            'categories'   => $this->getCategoriesList(),
            'author'       => [
                'name'        => $this->author['name'] ?? '',
                'designation' => $this->author['designation'] ?? '',
                'avatar'      => $this->author['avatar'] ?? '',
            ],
            'date'         => $this->date ? $this->date->format('Y-m-d') : date('Y-m-d'),
            'readTime'     => (string) ($this->readTime ?? '1 min'),
            'tags'         => is_array($this->tags) ? array_values($this->tags) : [],
            'isFeatured'   => (bool) $this->isFeatured,
            'status'       => (string) ($this->status ?? 'published'),
            'seo'          => $this->resolveSeo(),
        ];
    }

    /**
     * Full model payload for admin edit/view:
     */
    public function toAdminPayload(): array
    {
        return [
            'id'           => (int) $this->id,
            'title'        => (string) $this->title,
            'slug'         => (string) $this->slug,
            'excerpt'      => (string) ($this->excerpt ?? ''),
            'content'      => (string) ($this->content ?? ''),
            'features'     => $this->getNormalizedFeatures(),
            'sections'     => $this->getNormalizedFeatures(),
            'keyTakeaways' => $this->getKeyTakeawaysList(),
            'conclusion'   => $this->getConclusionText(),
            'image'        => (string) ($this->image ?? ''),
            'imageAlt'     => (string) ($this->imageAlt ?? ''),
            ...$this->videoPayload(),
            'category'     => (string) ($this->category ?? 'General'),
            'categories'   => $this->getCategoriesList(),
            'author'       => [
                'name'        => $this->author['name'] ?? '',
                'designation' => $this->author['designation'] ?? '',
                'avatar'      => $this->author['avatar'] ?? '',
            ],
            'date'         => $this->date ? $this->date->format('Y-m-d') : date('Y-m-d'),
            'readTime'     => (string) ($this->readTime ?? '1 min'),
            'tags'         => is_array($this->tags) ? array_values($this->tags) : [],
            'isFeatured'   => (bool) $this->isFeatured,
            'status'       => (string) ($this->status ?? 'published'),
            'seo'          => is_array($this->seo) ? $this->seo : (object)[],
            'created_at'   => $this->created_at?->toISOString(),
            'updated_at'   => $this->updated_at?->toISOString(),
        ];
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventReview;
use App\Models\HomeSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventReviewController extends Controller
{
    /**
     * GET /api/admin/event-reviews — Auth Required
     * Optional query param: ?eventId=<id>
     */
    public function indexAdmin(Request $request): JsonResponse
    {
        EventReview::ensureTable();

        $query = EventReview::with('event:id,title,slug');

        $eventId = $request->query('eventId', $request->query('event_id'));
        if ($eventId !== null && $eventId !== '') {
            $query->where('event_id', (int) $eventId);
        }

        $reviews = $query->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $reviews->map->toPayload()->values(),
        ], 200);
    }

    /**
     * POST /api/admin/event-reviews — Auth Required
     */
    public function store(Request $request): JsonResponse
    {
        EventReview::ensureTable();

        $input = $this->normalizeInput($request);

        $validated = validator($input, [
            'event_id'     => ['required', 'integer', 'exists:events,id'],
            'title'        => ['nullable', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'image'        => ['nullable', 'string', 'max:1000'],
            'image_alt'    => ['nullable', 'string', 'max:255'],
            'video'        => ['nullable', 'string', 'max:1000'],
            'video_poster' => ['nullable', 'string', 'max:1000'],
            'media'        => ['nullable', 'array'],
            'media.*.url'  => ['required_with:media', 'string', 'max:1000'],
            'media.*.alt'  => ['nullable', 'string', 'max:255'],
            'media.*.type' => ['nullable', 'string', 'in:image,video'],
            'is_published' => ['nullable', 'boolean'],
        ])->validate();

        $review = EventReview::create([
            'event_id'     => (int) $validated['event_id'],
            'title'        => isset($validated['title']) ? trim((string) $validated['title']) : null,
            'description'  => isset($validated['description']) ? trim((string) $validated['description']) : null,
            'image'        => $validated['image'] ?? null,
            'image_alt'    => $validated['image_alt'] ?? null,
            'video'        => $validated['video'] ?? null,
            'video_poster' => $validated['video_poster'] ?? null,
            'media'        => EventReview::normalizeMedia($validated['media'] ?? []),
            'is_published' => array_key_exists('is_published', $validated)
                ? (bool) $validated['is_published']
                : true,
        ]);

        $review->load('event:id,title,slug');

        return response()->json([
            'success' => true,
            'message' => 'Event review created successfully.',
            'data'    => $review->toPayload(),
        ], 201);
    }

    /**
     * GET /api/admin/event-reviews/:id — Auth Required
     */
    public function showAdmin(int $id): JsonResponse
    {
        EventReview::ensureTable();

        $review = EventReview::with('event:id,title,slug')->find($id);

        if (! $review) {
            return response()->json([
                'success' => false,
                'message' => 'Event review not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $review->toPayload(),
        ], 200);
    }

    /**
     * PUT|PATCH /api/admin/event-reviews/:id — Auth Required
     */
    public function update(Request $request, int $id): JsonResponse
    {
        EventReview::ensureTable();

        $review = EventReview::find($id);

        if (! $review) {
            return response()->json([
                'success' => false,
                'message' => 'Event review not found.',
            ], 404);
        }

        $input = $this->normalizeInput($request, true);

        $validated = validator($input, [
            'event_id'     => ['sometimes', 'required', 'integer', 'exists:events,id'],
            'title'        => ['nullable', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'image'        => ['nullable', 'string', 'max:1000'],
            'image_alt'    => ['nullable', 'string', 'max:255'],
            'video'        => ['nullable', 'string', 'max:1000'],
            'video_poster' => ['nullable', 'string', 'max:1000'],
            'media'        => ['nullable', 'array'],
            'media.*.url'  => ['required_with:media', 'string', 'max:1000'],
            'media.*.alt'  => ['nullable', 'string', 'max:255'],
            'media.*.type' => ['nullable', 'string', 'in:image,video'],
            'is_published' => ['nullable', 'boolean'],
        ])->validate();

        if (array_key_exists('media', $validated)) {
            $validated['media'] = EventReview::normalizeMedia($validated['media'] ?? []);
        }

        $review->update($validated);
        $review->load('event:id,title,slug');

        return response()->json([
            'success' => true,
            'message' => 'Event review updated successfully.',
            'data'    => $review->fresh('event:id,title,slug')->toPayload(),
        ], 200);
    }

    /**
     * DELETE /api/admin/event-reviews/:id — Auth Required
     */
    public function destroy(int $id): JsonResponse
    {
        EventReview::ensureTable();

        $review = EventReview::find($id);

        if (! $review) {
            return response()->json([
                'success' => false,
                'message' => 'Event review not found.',
            ], 404);
        }

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event review deleted successfully.',
        ], 200);
    }

    /**
     * GET /api/public/events/:eventIdOrSlug/reviews — No Auth (Published Only)
     */
    public function byEventPublic(string $eventIdOrSlug): JsonResponse
    {
        EventReview::ensureTable();

        $event = ctype_digit($eventIdOrSlug)
            ? Event::find((int) $eventIdOrSlug)
            : Event::where('slug', $eventIdOrSlug)->first();

        if (! $event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found.',
            ], 404);
        }

        $reviews = EventReview::with('event:id,title,slug')
            ->where('event_id', $event->id)
            ->published()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $reviews->map->toPayload()->values(),
        ], 200);
    }

    /**
     * GET /api/public/event-reviews — No Auth (Published Only)
     * Optional query params: ?eventId=<id> or ?eventSlug=<slug>
     */
    public function indexPublic(Request $request): JsonResponse
    {
        EventReview::ensureTable();

        $query = EventReview::with('event:id,title,slug')->published();

        $eventId = $request->query('eventId', $request->query('event_id'));
        $eventSlug = $request->query('eventSlug', $request->query('event_slug'));

        if ($eventId !== null && $eventId !== '') {
            $query->where('event_id', (int) $eventId);
        } elseif ($eventSlug !== null && $eventSlug !== '') {
            $event = Event::where('slug', $eventSlug)->first();
            if (! $event) {
                return response()->json([
                    'success' => true,
                    'data'    => [],
                ], 200);
            }
            $query->where('event_id', $event->id);
        }

        $reviews = $query->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $reviews->map->toPayload()->values(),
        ], 200);
    }

    /**
     * Normalize camelCase & snake_case request keys to DB column names.
     */
    protected function normalizeInput(Request $request, bool $onlyPresent = false): array
    {
        $data = [];

        $map = [
            'event_id'     => ['eventId', 'event_id'],
            'title'        => ['title'],
            'description'  => ['description'],
            'image'        => ['image'],
            'image_alt'    => ['imageAlt', 'image_alt'],
            'video'        => ['video', 'videoUrl', 'video_url'],
            'video_poster' => ['videoPoster', 'video_poster'],
            'media'        => ['media'],
        ];

        foreach ($map as $target => $keys) {
            foreach ($keys as $key) {
                if ($request->has($key)) {
                    $data[$target] = $request->input($key);
                    break;
                }
            }
        }

        if ($request->has('isPublished') || $request->has('is_published')) {
            $raw = $request->has('isPublished') ? $request->input('isPublished') : $request->input('is_published');
            $data['is_published'] = filter_var($raw, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $raw;
        } elseif (! $onlyPresent) {
            $data['is_published'] = true;
        }

        if (isset($data['media']) && is_string($data['media'])) {
            $decoded = json_decode($data['media'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $data['media'] = $decoded;
            }
        }

        return $data;
    }

    /**
     * GET /api/public/event-reviews/settings & /api/admin/event-reviews/settings
     */
    public function getSettings(): JsonResponse
    {
        $home = HomeSection::getSingleton();
        $saved = is_array($home->sectionContent) ? ($home->sectionContent['eventReviews'] ?? []) : [];

        return response()->json([
            'success' => true,
            'data'    => [
                'title'    => (string) ($saved['title'] ?? 'Event Reviews'),
                'subtitle' => (string) ($saved['subtitle'] ?? 'Highlights & feedback from participants'),
            ],
        ], 200);
    }

    /**
     * PUT|POST /api/admin/event-reviews/settings — Auth Required
     */
    public function updateSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'    => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
        ]);

        HomeSection::ensureSectionContentColumn();
        $home = HomeSection::getSingleton();
        $allContent = is_array($home->sectionContent) ? $home->sectionContent : [];
        $current = isset($allContent['eventReviews']) && is_array($allContent['eventReviews'])
            ? $allContent['eventReviews']
            : [];

        $updated = [
            'title'    => array_key_exists('title', $validated)
                ? (string) ($validated['title'] ?? '')
                : (string) ($current['title'] ?? 'Event Reviews'),
            'subtitle' => array_key_exists('subtitle', $validated)
                ? (string) ($validated['subtitle'] ?? '')
                : (string) ($current['subtitle'] ?? 'Highlights & feedback from participants'),
        ];

        $allContent['eventReviews'] = $updated;
        $home->update(['sectionContent' => $allContent]);

        return response()->json([
            'success' => true,
            'message' => 'Event reviews settings updated.',
            'data'    => $updated,
        ], 200);
    }
}

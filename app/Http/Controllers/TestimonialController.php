<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TestimonialController extends Controller
{
    /**
     * Public list of testimonials and reviews.
     * Supports ?featured=1|0, ?rating=, ?limit=.
     * Only returns published reviews sorted by order asc, id asc.
     */
    public function indexPublic(Request $request): JsonResponse
    {
        $query = Testimonial::published();

        if ($request->has('featured') || $request->has('isFeatured')) {
            $featured = $request->query('featured', $request->query('isFeatured'));
            $query->featured(filter_var($featured, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE));
        }

        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->query('rating'));
        }

        if ($request->filled('minRating')) {
            $query->minRating((int) $request->query('minRating'));
        }

        if ($request->filled('search')) {
            $search = '%'.$request->query('search').'%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('company', 'like', $search)
                    ->orWhere('designation', 'like', $search)
                    ->orWhere('text', 'like', $search);
            });
        }

        $total = $query->count();
        $query->orderBy('order', 'asc')->orderBy('id', 'asc');

        if ($request->filled('limit')) {
            $limit = max(1, (int) $request->query('limit', 20));
            $page = max(1, (int) $request->query('page', 1));
            $reviews = $query->forPage($page, $limit)->get();
        } else {
            $reviews = $query->get();
        }

        return response()->json([
            'success' => true,
            'total' => $total,
            'data' => $reviews->map(fn ($r) => $r->toPublicPayload()),
        ], 200);
    }

    /**
     * Public single testimonial by id.
     */
    public function showPublic(int $id): JsonResponse
    {
        $testimonial = Testimonial::published()->find($id);

        if (! $testimonial) {
            return response()->json([
                'success' => false,
                'message' => 'Testimonial not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $testimonial->toPublicPayload(),
        ], 200);
    }

    /**
     * Admin list of all testimonials.
     * Returns both published and unpublished reviews.
     */
    public function indexAdmin(Request $request): JsonResponse
    {
        $query = Testimonial::query();

        if ($request->has('featured') || $request->has('isFeatured')) {
            $featured = $request->query('featured', $request->query('isFeatured'));
            $query->featured(filter_var($featured, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE));
        }

        if ($request->has('isPublished')) {
            $isPublished = filter_var($request->query('isPublished'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isPublished !== null) {
                $query->where('isPublished', $isPublished);
            }
        }

        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->query('rating'));
        }

        if ($request->filled('search')) {
            $search = '%'.$request->query('search').'%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('company', 'like', $search)
                    ->orWhere('designation', 'like', $search)
                    ->orWhere('text', 'like', $search);
            });
        }

        $total = $query->count();
        $query->orderBy('order', 'asc')->orderBy('id', 'asc');

        if ($request->filled('limit')) {
            $limit = max(1, (int) $request->query('limit', 20));
            $page = max(1, (int) $request->query('page', 1));
            $reviews = $query->forPage($page, $limit)->get();
        } else {
            $reviews = $query->get();
        }

        return response()->json([
            'success' => true,
            'total' => $total,
            'data' => $reviews->map(fn ($r) => $r->toAdminPayload()),
        ], 200);
    }

    /**
     * Admin single testimonial by id.
     */
    public function showAdmin(int $id): JsonResponse
    {
        $testimonial = Testimonial::find($id);

        if (! $testimonial) {
            return response()->json([
                'success' => false,
                'message' => 'Testimonial not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $testimonial->toAdminPayload(),
        ], 200);
    }

    /**
     * Process media input (file upload, base64 data URI, or regular URL)
     * and return a valid public URL.
     */
    protected function processMediaInput(Request $request, array $fieldKeys, string $subfolder = 'testimonials', string $defaultExt = 'mp4'): ?string
    {
        // 1. Check for uploaded files in request
        foreach ($fieldKeys as $key) {
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $ext = $file->guessExtension() ?: $file->getClientOriginalExtension() ?: $defaultExt;
                $filename = uniqid('media_') . '.' . $ext;
                $destDir = public_path('uploads/' . $subfolder);
                if (! file_exists($destDir)) {
                    @mkdir($destDir, 0755, true);
                }
                $file->move($destDir, $filename);
                $relPath = 'uploads/' . $subfolder . '/' . $filename;
                if (class_exists(\App\Http\Controllers\Admin\AuthController::class)) {
                    return \App\Http\Controllers\Admin\AuthController::publicFileUrl($relPath);
                }
                return asset($relPath);
            }
        }

        // 2. Check for string input (base64 Data URL or standard URL)
        foreach ($fieldKeys as $key) {
            $val = $request->input($key);
            if (! is_string($val) || trim($val) === '') {
                continue;
            }
            $val = trim($val);

            // If it's a base64 Data URL (e.g. data:video/mp4;base64,... or data:image/png;base64,...)
            if (preg_match('/^data:([^;]+);base64,(.+)$/s', $val, $matches)) {
                $mimeType = strtolower(trim($matches[1]));
                $base64Data = $matches[2];
                $binary = base64_decode($base64Data, true);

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
                    $ext = $mimeMap[$mimeType] ?? $defaultExt;
                    $filename = uniqid('media_') . '.' . $ext;
                    $destDir = public_path('uploads/' . $subfolder);
                    if (! file_exists($destDir)) {
                        @mkdir($destDir, 0755, true);
                    }
                    file_put_contents($destDir . '/' . $filename, $binary);
                    $relPath = 'uploads/' . $subfolder . '/' . $filename;
                    if (class_exists(\App\Http\Controllers\Admin\AuthController::class)) {
                        return \App\Http\Controllers\Admin\AuthController::publicFileUrl($relPath);
                    }
                    return asset($relPath);
                }
            }

            // Normal URL or string path
            return $val;
        }

        return null;
    }

    /**
     * Public submit a testimonial (no auth required).
     * Defaults isPublished=false so admin must approve.
     */
    public function storePublic(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), Testimonial::validationRules(false));

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Process video & videoPoster (supports file upload, base64 data URI, or URL string)
        $videoUrl = $this->processMediaInput($request, ['video', 'videoUrl', 'video_url'], 'testimonials', 'mp4');
        if ($videoUrl !== null) {
            $data['video'] = $videoUrl;
            $data['videoUrl'] = $videoUrl;
        }

        $videoPoster = $this->processMediaInput($request, ['videoPoster', 'video_poster'], 'testimonials', 'webp');
        if ($videoPoster !== null) {
            $data['videoPoster'] = $videoPoster;
        }

        // Process photo (supports file upload, base64 data URI, or URL string)
        $photoUrl = $this->processMediaInput($request, ['photo', 'avatar', 'image'], 'testimonials', 'jpg');
        if ($photoUrl !== null) {
            $data['photo'] = $photoUrl;
        }

        if (! isset($data['order']) || $data['order'] === null) {
            $maxOrder = Testimonial::max('order');
            $data['order'] = $maxOrder !== null ? $maxOrder + 1 : 1;
        }

        if (! isset($data['rating']) || $data['rating'] === null) {
            $data['rating'] = 5;
        }

        // Public submissions default to not featured, not published (pending admin approval)
        $data['isFeatured'] = filter_var($data['isFeatured'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $data['isPublished'] = false;

        if (empty($data['metric']) || ! is_array($data['metric'])) {
            $data['metric'] = Testimonial::defaultMetric();
        }

        $testimonial = Testimonial::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Testimonial submitted successfully. It will be visible after admin approval.',
            'data' => $testimonial->toPublicPayload(),
        ], 201);
    }

    /**
     * Admin create a new testimonial.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), Testimonial::validationRules(false));

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Process video & videoPoster (supports file upload, base64 data URI, or URL string)
        $videoUrl = $this->processMediaInput($request, ['video', 'videoUrl', 'video_url'], 'testimonials', 'mp4');
        if ($videoUrl !== null) {
            $data['video'] = $videoUrl;
            $data['videoUrl'] = $videoUrl;
        }

        $videoPoster = $this->processMediaInput($request, ['videoPoster', 'video_poster'], 'testimonials', 'webp');
        if ($videoPoster !== null) {
            $data['videoPoster'] = $videoPoster;
        }

        // Process photo (supports file upload, base64 data URI, or URL string)
        $photoUrl = $this->processMediaInput($request, ['photo', 'avatar', 'image'], 'testimonials', 'jpg');
        if ($photoUrl !== null) {
            $data['photo'] = $photoUrl;
        }

        if (! isset($data['order']) || $data['order'] === null) {
            $maxOrder = Testimonial::max('order');
            $data['order'] = $maxOrder !== null ? $maxOrder + 1 : 1;
        }

        if (! isset($data['rating']) || $data['rating'] === null) {
            $data['rating'] = 5;
        }

        if (! isset($data['isFeatured'])) {
            $data['isFeatured'] = false;
        }

        if (! isset($data['isPublished'])) {
            $data['isPublished'] = true;
        }

        if (empty($data['metric']) || ! is_array($data['metric'])) {
            $data['metric'] = Testimonial::defaultMetric();
        }

        $testimonial = Testimonial::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Testimonial created successfully.',
            'data' => $testimonial->toAdminPayload(),
        ], 201);    
    }

    /**
     * Admin update testimonial.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $testimonial = Testimonial::find($id);

        if (! $testimonial) {
            return response()->json([
                'success' => false,
                'message' => 'Testimonial not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), Testimonial::validationRules(true));

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Process video if provided (supports file upload, base64 data URI, or URL string)
        $hasVideoKey = $request->hasFile('video') || $request->hasFile('videoUrl') || $request->hasFile('video_url')
            || $request->has('video') || $request->has('videoUrl') || $request->has('video_url');

        if ($hasVideoKey) {
            $videoUrl = $this->processMediaInput($request, ['video', 'videoUrl', 'video_url'], 'testimonials', 'mp4');
            $data['video'] = $videoUrl ?? '';
            $data['videoUrl'] = $videoUrl ?? '';
        }

        $hasPosterKey = $request->hasFile('videoPoster') || $request->hasFile('video_poster')
            || $request->has('videoPoster') || $request->has('video_poster');
        if ($hasPosterKey) {
            $videoPoster = $this->processMediaInput($request, ['videoPoster', 'video_poster'], 'testimonials', 'webp');
            $data['videoPoster'] = $videoPoster ?? '';
        }

        // Process photo if provided (supports file upload, base64 data URI, or URL string)
        $hasPhotoKey = $request->hasFile('photo') || $request->has('photo');
        if ($hasPhotoKey) {
            $photoUrl = $this->processMediaInput($request, ['photo', 'avatar', 'image'], 'testimonials', 'jpg');
            $data['photo'] = $photoUrl ?? '';
        }

        if (array_key_exists('metric', $data) && is_array($data['metric'])) {
            $existing = is_array($testimonial->metric) ? $testimonial->metric : Testimonial::defaultMetric();
            $data['metric'] = array_merge($existing, $data['metric']);
        }

        $testimonial->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Testimonial updated successfully.',
            'data' => $testimonial->fresh()->toAdminPayload(),
        ], 200);
    }

    /**
     * Admin delete testimonial.
     */
    public function destroy(int $id): JsonResponse
    {
        $testimonial = Testimonial::find($id);

        if (! $testimonial) {
            return response()->json([
                'success' => false,
                'message' => 'Testimonial not found.',
            ], 404);
        }

        $testimonial->delete();

        return response()->json([
            'success' => true,
            'message' => 'Testimonial deleted successfully.',
        ], 200);
    }
}

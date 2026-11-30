<?php

namespace App\Http\Controllers;

use App\Models\CtaSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * CTA Section Controller
 *
 * Manages the "Call To Action" banner:
 *   - Dynamic title, description, badge text, badge visibility
 *   - Highlights checklist items
 *   - Background color and image
 *   - Multiple dynamic buttons with per-button enable/disable
 *   - Add / update / delete individual buttons
 *   - Enable all / disable all buttons in one call
 *   - Section-level visibility toggle
 */
class CtaSectionController extends Controller
{
    // -------------------------------------------------------------------------
    //  Shared helper — decode raw JSON body gracefully
    // -------------------------------------------------------------------------

    protected function parseJsonInput(Request $request): array
    {
        $input = $request->all();
        if (empty($input) && ! empty($request->getContent())) {
            $decoded = json_decode($request->getContent(), true);
            if (! is_array($decoded)) {
                $clean   = mb_convert_encoding($request->getContent(), 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252');
                $decoded = json_decode($clean, true);
            }
            if (is_array($decoded)) {
                $input = $decoded;
            }
        }

        return $input;
    }

    // =========================================================================
    //  PUBLIC ROUTES
    // =========================================================================

    /**
     * GET /api/cta
     * GET /api/public/cta
     *
     * Returns only active section data and only active buttons.
     */
    public function showPublic(): JsonResponse
    {
        $section = CtaSection::getSingleton();

        return response()->json([
            'success' => true,
            'data'    => $section->toPayload(true),
        ], 200);
    }

    // =========================================================================
    //  ADMIN ROUTES  (require auth middleware)
    // =========================================================================

    /**
     * GET /api/admin/cta
     *
     * Returns full section data including inactive buttons.
     */
    public function showAdmin(): JsonResponse
    {
        $section = CtaSection::getSingleton();

        return response()->json([
            'success' => true,
            'message' => 'CTA section fetched successfully',
            'data'    => $section->toPayload(false),
        ], 200);
    }

    /**
     * PUT|POST /api/admin/cta
     *
     * Update section-level fields:
     *   is_active, badge_text, badge_visible, title, description, highlights, bg_color, bg_image
     *   Optionally replace the whole buttons array.
     */
    public function updateSection(Request $request): JsonResponse
    {
        $input = $this->parseJsonInput($request);

        $validator = Validator::make($input, [
            'is_active'     => 'sometimes|boolean',
            'badge_text'    => 'sometimes|nullable|string|max:255',
            'badge_visible' => 'sometimes|boolean',
            'title'         => 'sometimes|nullable|string|max:500',
            'description'   => 'sometimes|nullable|string',
            'highlights'    => 'sometimes|nullable',
            'bg_color'      => 'sometimes|nullable|string|max:50',
            'bg_image'      => 'sometimes|nullable|string|max:2048',
            'buttons'       => 'sometimes|nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $section  = CtaSection::getSingleton();
        $booleans = ['is_active', 'badge_visible'];
        $strings  = ['badge_text', 'title', 'description', 'bg_color', 'bg_image'];

        foreach ($booleans as $field) {
            if (array_key_exists($field, $input)) {
                $section->{$field} = (bool) filter_var($input[$field], FILTER_VALIDATE_BOOLEAN);
            }
        }

        foreach ($strings as $field) {
            if (array_key_exists($field, $input)) {
                $section->{$field} = (string) ($input[$field] ?? '');
            }
        }

        if (array_key_exists('highlights', $input)) {
            $section->highlights = CtaSection::normalizeHighlights($input['highlights']);
        }

        if (array_key_exists('buttons', $input) && is_array($input['buttons'])) {
            $section->buttons = CtaSection::normalizeButtons($input['buttons']);
        }

        $section->save();

        return response()->json([
            'success' => true,
            'message' => 'CTA section updated successfully',
            'data'    => $section->toPayload(false),
        ], 200);
    }

    /**
     * PATCH|POST /api/admin/cta/toggle
     *
     * Toggle (or explicitly set) the section-level is_active flag.
     * Body: { "is_active": true|false }   — optional; omit to flip current state.
     */
    public function toggleSection(Request $request): JsonResponse
    {
        $input   = $this->parseJsonInput($request);
        $section = CtaSection::getSingleton();

        if (array_key_exists('is_active', $input)) {
            $section->is_active = (bool) filter_var($input[$field = 'is_active'], FILTER_VALIDATE_BOOLEAN);
        } else {
            $section->is_active = ! $section->is_active;
        }

        $section->save();

        $statusText = $section->is_active ? 'enabled' : 'disabled';

        return response()->json([
            'success' => true,
            'message' => "CTA section is now {$statusText}",
            'data'    => $section->toPayload(false),
        ], 200);
    }

    // -------------------------------------------------------------------------
    //  Button list
    // -------------------------------------------------------------------------

    /**
     * GET /api/admin/cta/buttons
     *
     * List all buttons (admin view — includes inactive).
     */
    public function getButtons(): JsonResponse
    {
        $section = CtaSection::getSingleton();
        $payload = $section->toPayload(false);

        return response()->json([
            'success' => true,
            'message' => 'Buttons fetched successfully',
            'total'   => count($payload['buttons']),
            'data'    => $payload['buttons'],
        ], 200);
    }

    // -------------------------------------------------------------------------
    //  Button CRUD
    // -------------------------------------------------------------------------

    /**
     * POST /api/admin/cta/buttons
     *
     * Add a new button.
     * Body: { label, url, icon?, type?, is_active?, order? }
     */
    public function storeButton(Request $request): JsonResponse
    {
        $input = $this->parseJsonInput($request);

        $validator = Validator::make($input, [
            'label'     => 'required|string|max:255',
            'url'       => 'sometimes|nullable|string|max:1024',
            'icon'      => 'sometimes|nullable|string|max:100',
            'type'      => 'sometimes|nullable|string|in:primary,secondary,outline,phone,ghost',
            'is_active' => 'sometimes|boolean',
            'order'     => 'sometimes|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $section   = CtaSection::getSingleton();
        $newButton = $section->addButton($input);

        return response()->json([
            'success' => true,
            'message' => 'Button added successfully',
            'data'    => $newButton,
        ], 201);
    }

    /**
     * GET /api/admin/cta/buttons/{id}
     *
     * View a single button by its ID.
     */
    public function showButton(string $id): JsonResponse
    {
        $section = CtaSection::getSingleton();
        $payload = $section->toPayload(false);

        foreach ($payload['buttons'] as $btn) {
            if ((string) $btn['id'] === (string) $id) {
                return response()->json([
                    'success' => true,
                    'data'    => $btn,
                ], 200);
            }
        }

        return response()->json([
            'success' => false,
            'message' => "Button with ID '{$id}' not found.",
        ], 404);
    }

    /**
     * PUT|PATCH /api/admin/cta/buttons/{id}
     *
     * Update a single button.
     * Body: { label?, url?, icon?, type?, is_active?, order? }
     */
    public function updateButton(Request $request, string $id): JsonResponse
    {
        $input = $this->parseJsonInput($request);

        $validator = Validator::make($input, [
            'label'     => 'sometimes|nullable|string|max:255',
            'url'       => 'sometimes|nullable|string|max:1024',
            'icon'      => 'sometimes|nullable|string|max:100',
            'type'      => 'sometimes|nullable|string|in:primary,secondary,outline,phone,ghost',
            'is_active' => 'sometimes|boolean',
            'order'     => 'sometimes|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $section = CtaSection::getSingleton();
        $updated = $section->updateButton($id, $input);

        if (! $updated) {
            return response()->json([
                'success' => false,
                'message' => "Button with ID '{$id}' not found.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Button updated successfully',
            'data'    => $updated,
        ], 200);
    }

    /**
     * DELETE /api/admin/cta/buttons/{id}
     *
     * Remove a button by its ID.
     */
    public function destroyButton(string $id): JsonResponse
    {
        $section = CtaSection::getSingleton();
        $deleted = $section->deleteButton($id);

        if (! $deleted) {
            return response()->json([
                'success' => false,
                'message' => "Button with ID '{$id}' not found.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Button deleted successfully',
        ], 200);
    }

    /**
     * PATCH /api/admin/cta/buttons/{id}/toggle
     *
     * Enable or disable a single button.
     * Body: { "is_active": true|false }  — omit to flip current state.
     */
    public function toggleButton(Request $request, string $id): JsonResponse
    {
        $input    = $this->parseJsonInput($request);
        $explicit = null;

        if (array_key_exists('is_active', $input)) {
            $explicit = (bool) filter_var($input['is_active'], FILTER_VALIDATE_BOOLEAN);
        } elseif (array_key_exists('isActive', $input)) {
            $explicit = (bool) filter_var($input['isActive'], FILTER_VALIDATE_BOOLEAN);
        } elseif (array_key_exists('enabled', $input)) {
            $explicit = (bool) filter_var($input['enabled'], FILTER_VALIDATE_BOOLEAN);
        }

        $section = CtaSection::getSingleton();
        $updated = $section->toggleButton($id, $explicit);

        if (! $updated) {
            return response()->json([
                'success' => false,
                'message' => "Button with ID '{$id}' not found.",
            ], 404);
        }

        $statusText = $updated['is_active'] ? 'enabled' : 'disabled';

        return response()->json([
            'success' => true,
            'message' => "Button is now {$statusText}",
            'data'    => $updated,
        ], 200);
    }

    // -------------------------------------------------------------------------
    //  Bulk button actions
    // -------------------------------------------------------------------------

    /**
     * POST /api/admin/cta/buttons/enable-all
     *
     * Enable every button in the section.
     */
    public function enableAllButtons(): JsonResponse
    {
        $section  = CtaSection::getSingleton();
        $buttons  = $section->setAllButtonsActive(true);

        return response()->json([
            'success' => true,
            'message' => 'All buttons enabled',
            'total'   => count($buttons),
            'data'    => $buttons,
        ], 200);
    }

    /**
     * POST /api/admin/cta/buttons/disable-all
     *
     * Disable every button in the section.
     */
    public function disableAllButtons(): JsonResponse
    {
        $section  = CtaSection::getSingleton();
        $buttons  = $section->setAllButtonsActive(false);

        return response()->json([
            'success' => true,
            'message' => 'All buttons disabled',
            'total'   => count($buttons),
            'data'    => $buttons,
        ], 200);
    }

    /**
     * PUT|PATCH /api/admin/cta/buttons/reorder
     *
     * Reorder buttons.
     * Body: { "order": ["btn-id-1", "btn-id-2", ...] }
     *   OR an array of button objects: [{ "id": "..." }, ...]
     */
    public function reorderButtons(Request $request): JsonResponse
    {
        $input    = $this->parseJsonInput($request);
        $orderIds = $input['order'] ?? ($input['ids'] ?? ($input['buttonIds'] ?? []));

        if (is_array($orderIds)) {
            $orderIds = array_map(function ($item) {
                return is_array($item) ? ($item['id'] ?? '') : (string) $item;
            }, $orderIds);
        }

        // Allow passing a plain list at the root
        if (empty($orderIds) && is_array($input) && array_is_list($input)) {
            $orderIds = array_map(function ($item) {
                return is_array($item) ? ($item['id'] ?? '') : (string) $item;
            }, $input);
        }

        if (empty($orderIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide an array of button IDs in the desired order.',
            ], 422);
        }

        $section   = CtaSection::getSingleton();
        $reordered = $section->reorderButtons($orderIds);

        return response()->json([
            'success' => true,
            'message' => 'Buttons reordered successfully',
            'data'    => $reordered,
        ], 200);
    }

    // -------------------------------------------------------------------------
    //  Reset
    // -------------------------------------------------------------------------

    /**
     * POST /api/admin/cta/reset
     *
     * Reset the entire CTA section to factory defaults.
     */
    public function reset(): JsonResponse
    {
        $section = CtaSection::getSingleton();
        $section->update(CtaSection::defaults());

        return response()->json([
            'success' => true,
            'message' => 'CTA section reset to defaults successfully',
            'data'    => $section->fresh()->toPayload(false),
        ], 200);
    }
}

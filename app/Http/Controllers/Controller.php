<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Extract normalized video, videoUrl, and videoPoster fields from a request.
     */
    protected function extractVideoFields(Request $request, bool $onlyIfPresent = false): array
    {
        $fields = [];

        $hasVideo = $request->has('video') || $request->has('videoUrl') || $request->has('video_url');
        if ($hasVideo) {
            $video = $request->input('videoUrl')
                ?: $request->input('video')
                ?: $request->input('video_url')
                ?: '';
            $fields['video'] = (string) $video;
            $fields['videoUrl'] = (string) $video;
        } elseif (! $onlyIfPresent) {
            $fields['video'] = '';
            $fields['videoUrl'] = '';
        }

        $hasPoster = $request->has('videoPoster') || $request->has('video_poster');
        if ($hasPoster) {
            $poster = $request->input('videoPoster') ?? $request->input('video_poster') ?? '';
            $fields['videoPoster'] = (string) $poster;
        } elseif (! $onlyIfPresent) {
            $fields['videoPoster'] = '';
        }

        return $fields;
    }
}

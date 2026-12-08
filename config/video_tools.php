<?php

return [
    'ffmpeg_binary' => env('FFMPEG_BINARY', 'ffmpeg'),
    'ffprobe_binary' => env('FFPROBE_BINARY', 'ffprobe'),
    'yt_dlp_binary' => env('YTDLP_BINARY', 'yt-dlp'),
    'max_upload_mb' => (int) env('VIDEO_MAX_UPLOAD_MB', 100),
    'rate_limit_per_min' => (int) env('VIDEO_RATE_LIMIT_PER_MIN', 15),
    'temp_ttl_minutes' => (int) env('VIDEO_TEMP_TTL_MINUTES', 60),
    'queue_mode' => env('VIDEO_QUEUE_MODE', 'after_response'), // after_response | queue | sync
    'storage_disk' => 'local',
    'storage_dir' => 'private/video-tools',
    'allowed_extensions' => ['mp4', 'mov', 'webm', 'mkv', 'avi', 'm4v'],
    'allowed_resolutions' => [
        'original' => null,
        '1080p' => 1080,
        '720p' => 720,
        '480p' => 480,
        '360p' => 360,
    ],
];

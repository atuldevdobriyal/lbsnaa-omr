<?php

return [
    // Image disk and folders (storage/app/private on Laravel 11+)
    'disk' => env('OMR_DISK', 'local'),
    'chunk_dir' => 'omr-chunks',
    'sheet_dir' => 'omr-sheets',

    // Chunk size sent by the browser uploader (keep below PHP upload_max_filesize)
    'chunk_size' => (int) env('OMR_CHUNK_SIZE', 1024 * 1024),
    'max_file_mb' => (int) env('OMR_MAX_FILE_MB', 40),
    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf'],

    // Sheet geometry (generated from the LBSNAA 150-question sheet design)
    'template' => resource_path('omr/template.json'),

    // Reading thresholds — tune only after testing on real scans
    'engine' => [
        'working_width' => (int) env('OMR_WORKING_WIDTH', 1240),
        'mark_threshold' => (float) env('OMR_MARK_THRESHOLD', 0.45),
        'review_low' => (float) env('OMR_REVIEW_LOW', 0.33),
        'clear_margin' => (float) env('OMR_CLEAR_MARGIN', 0.30),
    ],

    // Resolution used when splitting PDF scans into pages (needs the Imagick extension)
    'pdf_dpi' => 150,

    // LBSNAA master data (course_master, subject_master, component_master, examination_drive_component_maps).
    // Read-only. By default these four tables are read from the app's own database (DB_DATABASE);
    // set OMR_MASTER_DB only if they live in another database on the same MySQL server.
    'master' => [
        'database' => env('OMR_MASTER_DB') ?: env('DB_DATABASE'),
    ],

    // Should a double-marked answer attract negative marks?
    'multiple_counts_as_wrong' => true,
];

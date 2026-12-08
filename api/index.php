<?php

// Ensure writable /tmp directories exist on Vercel's read-only filesystem
foreach (['/tmp/views', '/tmp/cache', '/tmp/sessions'] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Forward incoming serverless requests to Laravel's public/index.php entrypoint
require __DIR__ . '/../public/index.php';

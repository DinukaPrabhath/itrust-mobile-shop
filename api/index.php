<?php

// Vercel serverless entry point.
// The deployment filesystem is read-only except /tmp, so Laravel's
// writable directories are redirected there (see vercel.json env).
foreach ([
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

require __DIR__.'/../public/index.php';

<?php
// Clean up view cache files
$viewsDir = __DIR__ . '/storage/framework/views';
if (is_dir($viewsDir)) {
    $files = glob($viewsDir . '/*.php');
    foreach ($files as $file) {
        if (basename($file) !== '.gitignore') {
            @unlink($file);
            echo "Deleted: " . basename($file) . "\n";
        }
    }
}

// Clean up cache bootstrap
$bootstrapCache = __DIR__ . '/bootstrap/cache';
if (is_dir($bootstrapCache)) {
    $files = glob($bootstrapCache . '/*.php');
    foreach ($files as $file) {
        if (basename($file) !== '.gitignore') {
            @unlink($file);
            echo "Deleted: " . basename($file) . "\n";
        }
    }
}

echo "Cleanup complete!\n";

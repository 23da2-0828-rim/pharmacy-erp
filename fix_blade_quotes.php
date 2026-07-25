<?php

$baseDir = __DIR__ . '/resources/views';

if (!is_dir($baseDir)) {
    fwrite(STDERR, "Views directory not found: {$baseDir}\n");
    exit(1);
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($baseDir, FilesystemIterator::SKIP_DOTS)
);

$changedFiles = [];

foreach ($iterator as $file) {
    if (!$file->isFile()) {
        continue;
    }

    $path = $file->getPathname();

    if (!str_ends_with($path, '.blade.php')) {
        continue;
    }

    $content = file_get_contents($path);
    $updated = str_replace('\\"', "'", $content);
    $updated = preg_replace('/old\((contact_number|email)\)/', "old('\\1')", $updated);

    if ($updated !== $content) {
        file_put_contents($path, $updated);
        $changedFiles[] = $path;
    }
}

if ($changedFiles === []) {
    echo "No Blade quote issues found.\n";
    exit(0);
}

foreach ($changedFiles as $changedPath) {
    echo "Fixed: {$changedPath}\n";
}

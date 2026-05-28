<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/src'));
$failed = false;

foreach ($iterator as $file) {
    if (!$file instanceof SplFileInfo || $file->getExtension() !== 'php') {
        continue;
    }

    $command = sprintf('php -l %s 2>&1', escapeshellarg($file->getPathname()));
    exec($command, $output, $status);
    if ($status !== 0) {
        $failed = true;
        echo implode(PHP_EOL, $output), PHP_EOL;
    }
}

if ($failed) {
    exit(1);
}

echo "lint: PHP syntax checks passed\n";

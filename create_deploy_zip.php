<?php
// create_deploy_zip.php
$rootPath = __DIR__;
$zipName = 'si-bansos-premium-v1.0.zip';
$zipPath = $rootPath . DIRECTORY_SEPARATOR . $zipName;

echo "Starting compression... this may take a moment.\n";

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Error: Cannot create zip file at $zipPath");
}

// Create recursive directory iterator
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($rootPath, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::LEAVES_ONLY
);

$fileCount = 0;
$skippedCount = 0;

$excludes = [
    '.git', 
    '.agent', 
    '.vscode', 
    'temp', 
    $zipName,
    basename(__FILE__),
    '.env',             // Don't ship local config
    'start_server',     // Don't ship local server scripts
    'integrity_check',  // Don't ship check scripts
    'lint_errors',
    'file_list',
    'checksums'
];

foreach ($files as $name => $file) {
    if (!$file->isFile()) continue;

    $filePath = $file->getRealPath();
    $relativePath = substr($filePath, strlen($rootPath) + 1);
    $relativePath = str_replace('\\', '/', $relativePath); // Standardize for zip

    // Check exclusions
    $shouldSkip = false;
    foreach ($excludes as $part) {
        if (stripos($relativePath, $part) !== false) {
            $shouldSkip = true;
            break;
        }
    }

    if ($shouldSkip) {
        $skippedCount++;
        continue;
    }

    $zip->addFile($filePath, $relativePath);
    $fileCount++;
    
    if ($fileCount % 500 == 0) {
        echo "Added $fileCount files...\r";
    }
}

$zip->close();

echo "\n\nSuccess! Created $zipName\n";
echo "Total files included: $fileCount\n";
echo "Files skipped: $skippedCount\n";
echo "Location: $zipPath\n";

<?php
$root = __DIR__;
echo "Root: $root\n";
echo 'Writable: ' . (is_writable($root) ? 'YES' : 'NO') . "\n";
$testFile = $root . '/write_test.txt';
if (@file_put_contents($testFile, 'test')) {
    echo "File Write: SUCCESS\n";
    @unlink($testFile);
} else {
    echo "File Write: FAILED\n";
}

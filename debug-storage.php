<?php
// DEBUG STORAGE - DELETE THIS FILE AFTER DEBUGGING!
echo "<h2>Storage Debug</h2>";
echo "<pre>";

// 1. Check current directory
echo "1. Current Dir: " . __DIR__ . "\n\n";

// 2. Check storage path
$storagePath = __DIR__ . '/storage/app/public';
echo "2. Storage Path: " . $storagePath . "\n";
echo "   Exists: " . (file_exists($storagePath) ? 'YES' : 'NO') . "\n";
echo "   Readable: " . (is_readable($storagePath) ? 'YES' : 'NO') . "\n\n";

// 3. List storage/app/public contents
echo "3. Contents of storage/app/public/:\n";
if (file_exists($storagePath) && is_dir($storagePath)) {
    $items = scandir($storagePath);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $fullPath = $storagePath . '/' . $item;
        $type = is_dir($fullPath) ? '[DIR]' : '[FILE]';
        $perms = decoct(fileperms($fullPath) & 0777);
        echo "   $type $item (perms: $perms)\n";
        
        // If directory, list its contents too
        if (is_dir($fullPath)) {
            $subItems = scandir($fullPath);
            foreach ($subItems as $sub) {
                if ($sub === '.' || $sub === '..') continue;
                $subFull = $fullPath . '/' . $sub;
                $subPerms = decoct(fileperms($subFull) & 0777);
                $subSize = is_file($subFull) ? ' (' . round(filesize($subFull)/1024) . 'KB)' : '';
                echo "      - $sub (perms: $subPerms)$subSize\n";
            }
        }
    }
} else {
    echo "   DIRECTORY NOT FOUND!\n";
    
    // Check parent dirs
    echo "\n   Checking parent directories:\n";
    echo "   storage/ exists: " . (file_exists(__DIR__.'/storage') ? 'YES' : 'NO') . "\n";
    echo "   storage/app/ exists: " . (file_exists(__DIR__.'/storage/app') ? 'YES' : 'NO') . "\n";
    echo "   storage/app/public/ exists: " . (file_exists(__DIR__.'/storage/app/public') ? 'YES' : 'NO') . "\n";
}

// 4. Check .htaccess
echo "\n4. .htaccess content:\n";
$htaccess = __DIR__ . '/.htaccess';
if (file_exists($htaccess)) {
    echo file_get_contents($htaccess);
} else {
    echo "   .htaccess NOT FOUND!\n";
}

// 5. Check serve.php
echo "\n\n5. serve.php exists: " . (file_exists(__DIR__.'/serve.php') ? 'YES' : 'NO') . "\n";

// 6. Check for storage/.htaccess
echo "\n6. storage/.htaccess exists: " . (file_exists(__DIR__.'/storage/.htaccess') ? 'YES' : 'NO') . "\n";
if (file_exists(__DIR__.'/storage/.htaccess')) {
    echo "   Content: " . file_get_contents(__DIR__.'/storage/.htaccess') . "\n";
}

// 7. Test direct file read
echo "\n7. Testing direct file read:\n";
$profile = $storagePath . '/profile';
if (is_dir($profile)) {
    $files = scandir($profile);
    foreach ($files as $f) {
        if ($f === '.' || $f === '..') continue;
        $fp = $profile . '/' . $f;
        echo "   File: $f\n";
        echo "   Size: " . filesize($fp) . " bytes\n";
        echo "   Readable: " . (is_readable($fp) ? 'YES' : 'NO') . "\n";
        break; // just test first file
    }
}

echo "</pre>";

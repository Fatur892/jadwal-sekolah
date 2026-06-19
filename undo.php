<?php
$dir = new RecursiveDirectoryIterator(__DIR__);
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/.*\.php$/', RegexIterator::GET_MATCH);

$count = 0;
foreach($files as $file) {
    $path = $file[0];
    if (strpos($path, 'mysql_polyfill.php') !== false) continue;
    if (strpos($path, 'fix_php8.php') !== false) continue;
    if (strpos($path, 'repair.php') !== false) continue;
    if (strpos($path, 'undo.php') !== false) continue;
    
    $content = file_get_contents($path);
    // Undo: $arr['key'] -> $arr[key]
    $newContent = preg_replace('/\$([a-zA-Z0-9_]+)\[\'([a-zA-Z0-9_]+)\'\]/', '\$$1[$2]', $content);
    
    if ($content !== $newContent) {
        file_put_contents($path, $newContent);
        $count++;
    }
}
echo "Undid $count files.\n";
?>

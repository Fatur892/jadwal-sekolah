<?php
$dir = new RecursiveDirectoryIterator(__DIR__);
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/.*\.php$/', RegexIterator::GET_MATCH);

$count = 0;
foreach($files as $file) {
    $path = $file[0];
    if (strpos($path, 'fix_php8_safe.php') !== false) continue;
    if (strpos($path, 'mysql_polyfill.php') !== false) continue;
    if (strpos($path, 'test_') !== false) continue;
    if (strpos($path, 'undo.php') !== false) continue;
    if (strpos($path, 'repair.php') !== false) continue;
    if (strpos($path, 'fix_php8.php') !== false) continue;
    
    $content = file_get_contents($path);
    $tokens = token_get_all($content);
    $newContent = "";
    $inDoubleQuotes = false;
    
    foreach ($tokens as $index => $token) {
        if (is_array($token)) {
            if ($token[0] === T_STRING && !$inDoubleQuotes) {
                // Check backwards for '['
                $isKey = false;
                $i = $index - 1;
                while($i >= 0 && is_array($tokens[$i]) && $tokens[$i][0] === T_WHITESPACE) $i--;
                if ($i >= 0 && $tokens[$i] === '[') {
                    // Check forwards for ']'
                    $j = $index + 1;
                    while($j < count($tokens) && is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) $j++;
                    if ($j < count($tokens) && $tokens[$j] === ']') {
                        $isKey = true;
                    }
                }
                
                if ($isKey) {
                    $newContent .= "'" . $token[1] . "'";
                    continue;
                }
            }
            $newContent .= $token[1];
        } else {
            if ($token === '"') {
                $inDoubleQuotes = !$inDoubleQuotes;
            }
            $newContent .= $token;
        }
    }
    
    if ($content !== $newContent) {
        file_put_contents($path, $newContent);
        $count++;
    }
}
echo "Safely fixed $count files.\n";
?>

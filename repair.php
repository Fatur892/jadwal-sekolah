<?php
$dir = new RecursiveDirectoryIterator(__DIR__);
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/.*\.php$/', RegexIterator::GET_MATCH);

$totalFixed = 0;
foreach($files as $file) {
    $path = $file[0];
    
    $maxTries = 50;
    while($maxTries-- > 0) {
        unset($output);
        exec("C:\\xampp\\php\\php.exe -l \"$path\" 2>&1", $output, $return_var);
        if ($return_var === 0) {
            break;
        }
        
        $out = implode("\n", $output);
        if (preg_match('/on line (\d+)/', $out, $m)) {
            $lineNum = (int)$m[1] - 1;
            $lines = file($path);
            
            $oldLine = $lines[$lineNum];
            // Remove the single quote in the offending line
            $lines[$lineNum] = preg_replace('/\$([a-zA-Z0-9_]+)\[\'([a-zA-Z0-9_]+)\'\]/', '\$$1[$2]', $lines[$lineNum]);
            
            if ($oldLine === $lines[$lineNum]) {
                // Check if it's on a nearby line (sometimes error is reported on next line)
                if ($lineNum > 0 && preg_match('/\$([a-zA-Z0-9_]+)\[\'([a-zA-Z0-9_]+)\'\]/', $lines[$lineNum - 1])) {
                    $lines[$lineNum - 1] = preg_replace('/\$([a-zA-Z0-9_]+)\[\'([a-zA-Z0-9_]+)\'\]/', '\$$1[$2]', $lines[$lineNum - 1]);
                    file_put_contents($path, implode("", $lines));
                    $totalFixed++;
                    continue;
                }
                echo "Failed to fix $path on line ".($lineNum+1)."\n";
                break;
            }
            
            file_put_contents($path, implode("", $lines));
            $totalFixed++;
        } else {
            break;
        }
    }
}
echo "Fixed $totalFixed syntax errors.\n";
?>

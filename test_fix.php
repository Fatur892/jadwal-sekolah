<?php
$content = file_get_contents('view/index.php');
$tokens = token_get_all($content);
$newContent = "";

foreach ($tokens as $index => $token) {
    if (is_array($token)) {
        if ($token[0] === T_STRING) {
            $isKey = false;
            $i = $index - 1;
            while($i >= 0 && is_array($tokens[$i]) && $tokens[$i][0] === T_WHITESPACE) $i--;
            if ($i >= 0 && $tokens[$i] === '[') {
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
        $newContent .= $token;
    }
}
file_put_contents('view/index.php.fix', $newContent);
exec("C:\\xampp\\php\\php.exe -l \"view/index.php.fix\" 2>&1", $out, $ret);
echo "Syntax OK? " . ($ret === 0 ? "YES" : "NO\n" . implode("\n", $out));
?>

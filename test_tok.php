<?php
$tokens = token_get_all('<?php echo "Hello {$_SESSION[foo]}";');
foreach ($tokens as $t) {
    if (is_array($t)) {
        echo token_name($t[0]) . ": " . $t[1] . "\n";
    } else {
        echo "STRING: " . $t . "\n";
    }
}

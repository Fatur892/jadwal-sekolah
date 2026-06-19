<?php
if (!function_exists('mysql_connect')) {
    $GLOBALS['mysql_polyfill_link'] = null;

    function mysql_connect($server, $username, $password) {
        $GLOBALS['mysql_polyfill_link'] = mysqli_connect($server, $username, $password);
        return $GLOBALS['mysql_polyfill_link'];
    }

    function mysql_select_db($database, $link = null) {
        $l = $link ? $link : $GLOBALS['mysql_polyfill_link'];
        return mysqli_select_db($l, $database);
    }

    function mysql_query($query, $link = null) {
        $l = $link ? $link : $GLOBALS['mysql_polyfill_link'];
        return mysqli_query($l, $query);
    }

    function mysql_fetch_array($result, $result_type = MYSQLI_BOTH) {
        return mysqli_fetch_array($result, $result_type);
    }

    function mysql_fetch_assoc($result) {
        return mysqli_fetch_assoc($result);
    }

    function mysql_fetch_row($result) {
        return mysqli_fetch_row($result);
    }

    function mysql_num_rows($result) {
        return mysqli_num_rows($result);
    }

    function mysql_insert_id($link = null) {
        $l = $link ? $link : $GLOBALS['mysql_polyfill_link'];
        return mysqli_insert_id($l);
    }

    function mysql_real_escape_string($string, $link = null) {
        $l = $link ? $link : $GLOBALS['mysql_polyfill_link'];
        return mysqli_real_escape_string($l, $string);
    }

    function mysql_error($link = null) {
        $l = $link ? $link : $GLOBALS['mysql_polyfill_link'];
        return mysqli_error($l);
    }

    function mysql_close($link = null) {
        $l = $link ? $link : $GLOBALS['mysql_polyfill_link'];
        return mysqli_close($l);
    }

    function mysql_result($result, $row, $field = 0) {
        mysqli_data_seek($result, $row);
        $res = mysqli_fetch_array($result);
        return $res[$field];
    }

    function mysql_fetch_object($result) {
        return mysqli_fetch_object($result);
    }

    function mysql_free_result($result) {
        return mysqli_free_result($result);
    }

    function mysql_num_fields($result) {
        return mysqli_num_fields($result);
    }

    function mysql_fetch_field($result, $field_offset = 0) {
        return mysqli_fetch_field_direct($result, $field_offset);
    }

    function mysql_data_seek($result, $row_number) {
        return mysqli_data_seek($result, $row_number);
    }
}
?>

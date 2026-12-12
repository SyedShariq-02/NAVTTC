<?php
// Returns the timestamp of the last database change
$file = __DIR__ . '/last_update.txt';
echo file_exists($file) ? file_get_contents($file) : '0';
?>

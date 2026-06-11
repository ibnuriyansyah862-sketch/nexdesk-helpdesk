<?php
$db = new PDO('sqlite:' . __DIR__ . '/database/test.sqlite');
$stmt = $db->query("PRAGMA table_info('users')");
foreach ($stmt as $row) {
    echo implode(' | ', $row) . PHP_EOL;
}

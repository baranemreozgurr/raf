<?php
// Genel ayarlar. Veritabanı SQLite olduğu için ayrıca kurulum gerekmez.
define('DB_FILE', __DIR__ . '/data/site.sqlite');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_UPLOAD_MB', 5);

// Site bir alt klasörde çalışsa bile bağlantıların doğru olması için taban adres
$root = str_replace('\\', '/', (string)realpath(__DIR__));
$doc  = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
define('BASE_URL', ($doc && strpos($root, $doc) === 0) ? rtrim(substr($root, strlen($doc)), '/') : '');

date_default_timezone_set('Europe/Istanbul');

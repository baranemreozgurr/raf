<?php
function db() {
    static $pdo = null;
    if ($pdo) return $pdo;
    if (!is_dir(dirname(DB_FILE))) mkdir(dirname(DB_FILE), 0755, true);
    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    install_schema($pdo);
    return $pdo;
}

function install_schema(PDO $pdo) {
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS settings (k TEXT PRIMARY KEY, v TEXT);
    CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY, username TEXT UNIQUE NOT NULL, password_hash TEXT NOT NULL);
    CREATE TABLE IF NOT EXISTS slides (id INTEGER PRIMARY KEY, title TEXT, subtitle TEXT, image TEXT, button_text TEXT, button_link TEXT, sort INTEGER DEFAULT 0);
    CREATE TABLE IF NOT EXISTS services (id INTEGER PRIMARY KEY, title TEXT, description TEXT, image TEXT, sort INTEGER DEFAULT 0);
    CREATE TABLE IF NOT EXISTS projects (id INTEGER PRIMARY KEY, title TEXT, image TEXT, sort INTEGER DEFAULT 0);
    CREATE TABLE IF NOT EXISTS testimonials (id INTEGER PRIMARY KEY, name TEXT, company TEXT, body TEXT, image TEXT, sort INTEGER DEFAULT 0);
    CREATE TABLE IF NOT EXISTS posts (id INTEGER PRIMARY KEY, title TEXT, slug TEXT UNIQUE, excerpt TEXT, content TEXT, image TEXT, published INTEGER DEFAULT 1, created_at TEXT);
    CREATE TABLE IF NOT EXISTS messages (id INTEGER PRIMARY KEY, name TEXT, email TEXT, subject TEXT, body TEXT, created_at TEXT, is_read INTEGER DEFAULT 0);
    ");
    if ((int)$pdo->query('SELECT COUNT(*) FROM settings')->fetchColumn() === 0) seed($pdo);
}

function seed(PDO $pdo) {
    $s = require __DIR__ . '/seed.php';
    $pdo->beginTransaction();
    $st = $pdo->prepare('INSERT INTO settings(k, v) VALUES(?, ?)');
    foreach ($s['settings'] as $k => $v) $st->execute([$k, $v]);
    foreach (['slides', 'services', 'projects', 'testimonials'] as $t) {
        $i = 0;
        foreach ($s[$t] as $row) {
            $row['sort'] = ++$i;
            $cols = array_keys($row);
            $q = 'INSERT INTO ' . $t . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
            $pdo->prepare($q)->execute(array_values($row));
        }
    }
    $pdo->commit();
}

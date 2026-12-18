<?php
require_once __DIR__ . '/../includes/helpers.php';
$setup = (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0;
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? '';
    if ($setup) {
        if ($u === '' || strlen($p) < 8) $err = 'Kullanıcı adı girin ve en az 8 karakterlik bir şifre seçin.';
        elseif ($p !== ($_POST['password2'] ?? '')) $err = 'Şifreler aynı değil.';
        else {
            db()->prepare('INSERT INTO users(username, password_hash) VALUES(?, ?)')->execute([$u, password_hash($p, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)db()->lastInsertId();
            redirect('index.php');
        }
    } else {
        if (($_SESSION['fails'] ?? 0) >= 5 && time() - ($_SESSION['fail_t'] ?? 0) < 300) { $err = 'Çok fazla deneme. 5 dakika sonra tekrar deneyin.'; }
        else {
            $st = db()->prepare('SELECT * FROM users WHERE username = ?'); $st->execute([$u]); $row = $st->fetch();
            if ($row && password_verify($p, $row['password_hash'])) {
                session_regenerate_id(true); $_SESSION['admin_id'] = (int)$row['id']; $_SESSION['fails'] = 0;
                redirect('index.php');
            }
            $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1; $_SESSION['fail_t'] = time();
            $err = 'Kullanıcı adı veya şifre hatalı.';
        }
    }
}
?><!DOCTYPE html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex"><title>Yönetim girişi</title><link rel="stylesheet" href="admin.css"></head>
<body class="login"><form method="post" class="box">
<h1><?= $setup ? 'İlk kurulum' : 'Yönetim girişi' ?></h1>
<?php if ($setup): ?><p>Yönetici hesabınızı oluşturun.</p><?php endif; ?>
<?php if ($err): ?><p class="flash err"><?= e($err) ?></p><?php endif; ?>
<?= csrf_field() ?>
<label class="f"><span>Kullanıcı adı</span><input name="username" required autofocus autocomplete="username"></label>
<label class="f"><span>Şifre</span><input type="password" name="password" required autocomplete="<?= $setup ? 'new-password' : 'current-password' ?>"></label>
<?php if ($setup): ?><label class="f"><span>Şifre (tekrar)</span><input type="password" name="password2" required autocomplete="new-password"></label><?php endif; ?>
<button class="btn"><?= $setup ? 'Hesabı oluştur' : 'Giriş yap' ?></button>
</form></body></html>

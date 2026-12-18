<?php
require_once __DIR__ . '/_layout.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('SELECT * FROM users WHERE id = ?'); $st->execute([$_SESSION['admin_id']]); $u = $st->fetch();
    $new = $_POST['new'] ?? '';
    if (!$u || !password_verify($_POST['current'] ?? '', $u['password_hash'])) flash('Mevcut şifre hatalı.', 'err');
    elseif (strlen($new) < 8) flash('Yeni şifre en az 8 karakter olmalı.', 'err');
    elseif ($new !== ($_POST['new2'] ?? '')) flash('Yeni şifreler aynı değil.', 'err');
    else {
        $name = trim($_POST['username'] ?? '') ?: $u['username'];
        db()->prepare('UPDATE users SET username = ?, password_hash = ? WHERE id = ?')->execute([$name, password_hash($new, PASSWORD_DEFAULT), $u['id']]);
        session_regenerate_id(true); flash('Hesap güncellendi.');
    }
    redirect('account.php');
}
$st = db()->prepare('SELECT username FROM users WHERE id = ?'); $st->execute([$_SESSION['admin_id']]); $cur = $st->fetchColumn();
admin_header('Hesabım', 'account.php');
?><form method="post" class="panel"><?= csrf_field() ?>
<label class="f"><span>Kullanıcı adı</span><input name="username" value="<?= e($cur) ?>" required></label>
<label class="f"><span>Mevcut şifre</span><input type="password" name="current" required autocomplete="current-password"></label>
<label class="f"><span>Yeni şifre (en az 8 karakter)</span><input type="password" name="new" required autocomplete="new-password"></label>
<label class="f"><span>Yeni şifre (tekrar)</span><input type="password" name="new2" required autocomplete="new-password"></label>
<p><button class="btn">Güncelle</button></p></form>
<?php admin_footer();

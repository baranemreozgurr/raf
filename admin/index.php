<?php
require_once __DIR__ . '/_layout.php'; require_admin();
admin_header('Panel', 'index.php');
$n = fn($t, $w = '1') => (int)db()->query("SELECT COUNT(*) FROM $t WHERE $w")->fetchColumn();
?>
<div class="stats">
  <a href="messages.php"><b><?= $n('messages', 'is_read = 0') ?></b>okunmamış mesaj</a>
  <a href="crud.php?e=services"><b><?= $n('services') ?></b>hizmet</a>
  <a href="crud.php?e=projects"><b><?= $n('projects') ?></b>proje görseli</a>
  <a href="crud.php?e=posts"><b><?= $n('posts') ?></b>blog yazısı</a>
</div>
<p>Soldaki menüden site içeriğini düzenleyebilirsiniz. Başlık, telefon, adres, renkler ve metinler için <a href="settings.php">Site ayarları</a>’nı kullanın.</p>
<?php admin_footer();

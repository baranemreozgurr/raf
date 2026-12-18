<?php
require_once __DIR__ . '/_layout.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $id = (int)($_POST['id'] ?? 0);
    if (($_POST['do'] ?? '') === 'delete') db()->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
    if (($_POST['do'] ?? '') === 'read') db()->prepare('UPDATE messages SET is_read = 1 WHERE id = ?')->execute([$id]);
    redirect('messages.php');
}
admin_header('Mesajlar', 'messages.php');
$rows = db()->query('SELECT * FROM messages ORDER BY id DESC')->fetchAll();
if (!$rows) echo '<p>Henüz mesaj yok.</p>';
foreach ($rows as $m): ?>
<details class="panel msg <?= $m['is_read'] ? '' : 'unread' ?>">
  <summary><b><?= e($m['subject']) ?></b> — <?= e($m['name']) ?> <small><?= e($m['created_at']) ?></small></summary>
  <p><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></p>
  <p><?= nl2br(e($m['body'])) ?></p>
  <div class="row">
    <?php if (!$m['is_read']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="read"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn s">Okundu işaretle</button></form><?php endif; ?>
    <form method="post" onsubmit="return confirm('Silinsin mi?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="linkbtn">Sil</button></form>
  </div>
</details>
<?php endforeach; admin_footer();

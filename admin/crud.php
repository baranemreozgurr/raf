<?php
require_once __DIR__ . '/_layout.php'; require_admin();
$E = entities(); $key = $_GET['e'] ?? '';
if (!isset($E[$key])) redirect('index.php');
$cfg = $E[$key]; $table = $cfg['table']; $action = $_GET['action'] ?? 'list'; $id = (int)($_GET['id'] ?? 0);
$self = 'crud.php?e=' . $key;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['do'] ?? '') === 'delete') {
        $st = db()->prepare("SELECT * FROM $table WHERE id = ?"); $st->execute([(int)$_POST['id']]);
        if ($row = $st->fetch()) {
            foreach ($cfg['fields'] as $n => $d) if ($d[1] === 'image') delete_upload($row[$n]);
            db()->prepare("DELETE FROM $table WHERE id = ?")->execute([$row['id']]);
            flash('Silindi.');
        }
        redirect($self);
    }
    // kaydet
    $vals = [];
    foreach ($cfg['fields'] as $n => [$label, $type]) {
        if ($type === 'image') { $v = resolve_image($n); if ($v === false) { flash('Görsel yüklenemedi (JPG, PNG, WEBP veya GIF, en çok ' . MAX_UPLOAD_MB . ' MB).', 'err'); redirect($self . '&action=' . ($id ? 'edit&id=' . $id : 'new')); } $vals[$n] = $v; }
        elseif ($type === 'checkbox') $vals[$n] = isset($_POST['f_' . $n]) ? 1 : 0;
        elseif ($type === 'number') $vals[$n] = (int)($_POST['f_' . $n] ?? 0);
        else $vals[$n] = trim($_POST['f_' . $n] ?? '');
    }
    if ($key === 'posts') {
        if ($vals['title'] === '') { flash('Başlık gerekli.', 'err'); redirect($self . '&action=' . ($id ? 'edit&id=' . $id : 'new')); }
        $base = $slug = slugify($vals['title']); $i = 2;
        while (true) {
            $q = db()->prepare('SELECT COUNT(*) FROM posts WHERE slug = ? AND id != ?'); $q->execute([$slug, $id]);
            if (!$q->fetchColumn()) break;
            $slug = $base . '-' . $i++;
        }
        $vals['slug'] = $slug;
    }
    if ($id) {
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($vals)));
        db()->prepare("UPDATE $table SET $set WHERE id = ?")->execute([...array_values($vals), $id]);
    } else {
        if ($key === 'posts') $vals['created_at'] = date('Y-m-d H:i:s');
        if (isset($vals['sort']) && !$vals['sort']) $vals['sort'] = 1 + (int)db()->query("SELECT COALESCE(MAX(sort),0) FROM $table")->fetchColumn();
        $cols = array_keys($vals);
        db()->prepare("INSERT INTO $table (" . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')')->execute(array_values($vals));
    }
    flash('Kaydedildi.');
    redirect($self);
}

if ($action === 'new' || $action === 'edit') {
    $row = [];
    if ($action === 'edit') {
        $st = db()->prepare("SELECT * FROM $table WHERE id = ?"); $st->execute([$id]); $row = $st->fetch();
        if (!$row) redirect($self);
    } elseif ($key === 'posts') $row = ['published' => 1];
    admin_header(($id ? 'Düzenle: ' : 'Yeni ') . $cfg['single'], $self);
    ?><form method="post" enctype="multipart/form-data" class="panel"><?= csrf_field() ?>
    <?php foreach ($cfg['fields'] as $n => [$label, $type]) field_input($n, $label, $type, $row[$n] ?? ''); ?>
    <p><button class="btn">Kaydet</button> <a class="link" href="<?= e($self) ?>">Vazgeç</a></p></form>
    <?php admin_footer(); exit;
}

$rows = db()->query("SELECT * FROM $table ORDER BY " . $cfg['order'])->fetchAll();
admin_header($cfg['label'], $self);
?><p><a class="btn" href="<?= e($self) ?>&action=new">+ Yeni <?= e($cfg['single']) ?></a></p>
<table><?php foreach ($rows as $r): ?><tr>
  <?php foreach ($cfg['list'] as $c): ?><td><?php
    if ((($cfg['fields'][$c][1] ?? '') === 'image')) { if ($r[$c]) echo '<img class="thumb s" src="' . e(img($r[$c])) . '" alt="">'; }
    else echo e($r[$c]); ?></td><?php endforeach; ?>
  <td class="act"><a href="<?= e($self) ?>&action=edit&id=<?= (int)$r['id'] ?>">Düzenle</a>
    <form method="post" onsubmit="return confirm('Silinsin mi?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="linkbtn">Sil</button></form></td>
</tr><?php endforeach; if (!$rows): ?><tr><td>Henüz kayıt yok.</td></tr><?php endif; ?></table>
<?php admin_footer();

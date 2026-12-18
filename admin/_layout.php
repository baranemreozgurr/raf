<?php
require_once __DIR__ . '/../includes/helpers.php';
header('X-Frame-Options: SAMEORIGIN');
header('X-Robots-Tag: noindex');

// Yönetilebilir içerik türleri: alan adı => [etiket, tür]
function entities() {
    return [
        'slides' => ['label' => 'Slider', 'single' => 'slayt', 'table' => 'slides', 'order' => 'sort, id', 'list' => ['title', 'image'],
            'fields' => ['title' => ['Başlık', 'text'], 'subtitle' => ['Üst yazı', 'text'], 'image' => ['Görsel', 'image'],
                         'button_text' => ['Buton yazısı', 'text'], 'button_link' => ['Buton bağlantısı (örn. /iletisim)', 'text'], 'sort' => ['Sıra', 'number']]],
        'services' => ['label' => 'Hizmetler', 'single' => 'hizmet', 'table' => 'services', 'order' => 'sort, id', 'list' => ['title', 'image'],
            'fields' => ['title' => ['Hizmet adı', 'text'], 'description' => ['Açıklama', 'textarea'], 'image' => ['Görsel (isteğe bağlı)', 'image'], 'sort' => ['Sıra', 'number']]],
        'projects' => ['label' => 'Projeler (galeri)', 'single' => 'proje', 'table' => 'projects', 'order' => 'sort, id', 'list' => ['title', 'image'],
            'fields' => ['title' => ['Başlık', 'text'], 'image' => ['Görsel', 'image'], 'sort' => ['Sıra', 'number']]],
        'testimonials' => ['label' => 'Müşteri yorumları', 'single' => 'yorum', 'table' => 'testimonials', 'order' => 'sort, id', 'list' => ['name', 'company'],
            'fields' => ['name' => ['Ad', 'text'], 'company' => ['Firma / unvan', 'text'], 'body' => ['Yorum', 'textarea'], 'image' => ['Fotoğraf', 'image'], 'sort' => ['Sıra', 'number']]],
        'posts' => ['label' => 'Blog yazıları', 'single' => 'yazı', 'table' => 'posts', 'order' => 'created_at DESC, id DESC', 'list' => ['title', 'created_at'],
            'fields' => ['title' => ['Başlık', 'text'], 'excerpt' => ['Kısa özet', 'textarea'], 'content' => ['İçerik (HTML kullanabilirsiniz)', 'textarea-lg'],
                         'image' => ['Kapak görseli', 'image'], 'published' => ['Yayında', 'checkbox']]],
    ];
}

function admin_header($title, $active = '') {
    $f = flash();
    $unread = (int)db()->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
    $items = ['index.php' => 'Panel', 'settings.php' => 'Site ayarları'];
    foreach (entities() as $k => $e) $items['crud.php?e=' . $k] = $e['label'];
    $items['messages.php'] = 'Mesajlar' . ($unread ? " ($unread)" : '');
    $items['account.php'] = 'Hesabım';
    ?><!DOCTYPE html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex"><title><?= e($title) ?> – Yönetim</title>
<link rel="stylesheet" href="<?= e(url('admin/admin.css')) ?>"></head><body>
<aside><div class="logo"><?= e(setting('site_name')) ?></div>
<nav><?php foreach ($items as $href => $label): ?><a href="<?= e($href) ?>" <?= ($active === $href) ? 'class="on"' : '' ?>><?= e($label) ?></a><?php endforeach; ?></nav>
<div class="bottom"><a href="<?= e(url()) ?>" target="_blank" rel="noopener">Siteyi görüntüle ↗</a><a href="logout.php">Çıkış</a></div></aside>
<main><h1><?= e($title) ?></h1>
<?php if ($f): ?><p class="flash <?= $f[1] === 'err' ? 'err' : 'ok' ?>"><?= e($f[0]) ?></p><?php endif;
}
function admin_footer() { echo '</main></body></html>'; }

// Bir alanı formda gösterir
function field_input($name, $label, $type, $val) {
    echo '<label class="f"><span>' . e($label) . '</span>';
    switch ($type) {
        case 'textarea':    echo '<textarea name="f_' . e($name) . '" rows="4">' . e($val) . '</textarea>'; break;
        case 'textarea-lg': echo '<textarea name="f_' . e($name) . '" rows="14">' . e($val) . '</textarea>'; break;
        case 'number':      echo '<input type="number" name="f_' . e($name) . '" value="' . e($val) . '">'; break;
        case 'checkbox':    echo '<span class="chk"><input type="checkbox" name="f_' . e($name) . '" value="1" ' . ($val ? 'checked' : '') . '> Evet</span>'; break;
        case 'image':
            echo '<input type="hidden" name="cur_' . e($name) . '" value="' . e($val) . '">';
            if ($val) echo '<img class="thumb" src="' . e(img($val)) . '" alt="">';
            echo '<input type="file" name="file_' . e($name) . '" accept="image/jpeg,image/png,image/webp,image/gif">';
            echo '<input type="text" name="url_' . e($name) . '" value="' . e(preg_match('#^https?://#', $val) ? $val : '') . '" placeholder="veya bir görsel adresi yapıştırın (https://...)">';
            if ($val) echo '<span class="chk"><input type="checkbox" name="rm_' . e($name) . '" value="1"> Görseli kaldır</span>';
            break;
        default:            echo '<input type="text" name="f_' . e($name) . '" value="' . e($val) . '">';
    }
    echo '</label>';
}

// POST'tan bir görsel alanının yeni değerini hesaplar (hata olursa false)
function resolve_image($name) {
    $cur = $_POST['cur_' . $name] ?? '';
    $up = upload_image('file_' . $name);
    if ($up === false) return false;
    if ($up !== null) { delete_upload($cur); return $up; }
    $u = trim($_POST['url_' . $name] ?? '');
    if ($u !== '' && preg_match('#^https?://#i', $u)) { if ($u !== $cur) delete_upload($cur); return $u; }
    if (!empty($_POST['rm_' . $name])) { delete_upload($cur); return ''; }
    return $cur;
}

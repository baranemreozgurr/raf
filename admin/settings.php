<?php
require_once __DIR__ . '/_layout.php'; require_admin();
$groups = [
  'Genel' => ['site_name' => ['Site adı', 'text'], 'tagline' => ['Slogan', 'text'], 'meta_desc' => ['Arama motoru açıklaması', 'textarea'], 'logo' => ['Logo', 'image'],
              'color_primary' => ['Ana vurgu rengi', 'color'], 'color_dark' => ['Koyu renk (üst bar, başlıklar)', 'color']],
  'İletişim' => ['phone' => ['Telefon', 'text'], 'email' => ['E-posta', 'text'], 'notify_email' => ['Yeni mesaj bildirimi gidecek e-posta', 'text'],
                 'address' => ['Adres', 'text'], 'map_url' => ['Harita bağlantısı', 'text'], 'instagram' => ['Instagram bağlantısı', 'text'], 'whatsapp' => ['WhatsApp bağlantısı (https://wa.me/90...)', 'text']],
  'Anasayfa' => ['intro_title' => ['Giriş başlığı', 'text'], 'intro_image' => ['Giriş görseli', 'image'], 'services_title' => ['Hizmetler başlığı', 'text'], 'services_sub' => ['Hizmetler alt yazısı', 'text'],
                 'testimonials_title' => ['Yorumlar başlığı', 'text'], 'projects_title' => ['Projeler başlığı', 'text'], 'contact_title' => ['İletişim bölümü başlığı', 'text'], 'contact_sub' => ['İletişim bölümü alt yazısı', 'text']],
  'Hakkımızda' => ['about_title' => ['Sayfa başlığı', 'text'], 'about_image' => ['Görsel', 'image'], 'about_content' => ['Metin (HTML kullanabilirsiniz)', 'textarea-lg']],
  'Alt bilgi' => ['footer_text' => ['Telif yazısı', 'text']],
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($groups as $fields) foreach ($fields as $k => [$label, $type]) {
        if ($type === 'image') {
            $v = resolve_image($k);
            if ($v === false) { flash('Görsel yüklenemedi (JPG, PNG, WEBP veya GIF, en çok ' . MAX_UPLOAD_MB . ' MB).', 'err'); redirect('settings.php'); }
            save_setting($k, $v);
        } elseif ($type === 'color') {
            $c = trim($_POST['f_' . $k] ?? '');
            if (preg_match('/^#[0-9a-fA-F]{6}$/', $c)) save_setting($k, $c);
        } else save_setting($k, trim($_POST['f_' . $k] ?? ''));
    }
    flash('Ayarlar kaydedildi.'); redirect('settings.php');
}
admin_header('Site ayarları', 'settings.php');
?><form method="post" enctype="multipart/form-data"><?= csrf_field() ?>
<?php foreach ($groups as $g => $fields): ?><fieldset class="panel"><legend><?= e($g) ?></legend>
  <?php foreach ($fields as $k => [$label, $type]) {
      if ($type === 'color') echo '<label class="f"><span>' . e($label) . '</span><input type="color" name="f_' . e($k) . '" value="' . e(setting($k)) . '"></label>';
      else field_input($k, $label, $type, setting($k));
  } ?></fieldset><?php endforeach; ?>
<p><button class="btn">Kaydet</button></p></form>
<?php admin_footer();

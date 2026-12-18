<?php
// İlk açılışta yüklenen varsayılan içerik (canraf.com.tr ana sayfasından alınmıştır).
// Her şey admin panelinden değiştirilebilir. Görseller şimdilik orijinal siteden çağrılıyor;
// panelden kendi görsellerinizi yükleyerek değiştirin.
$o = 'https://canraf.com.tr/wp-content/uploads/2025/12/';
return [
  'settings' => [
    'site_name'     => 'CanRaf Montaj Hizmetleri',
    'tagline'       => 'Hizmette Kalite, Montajda Güven',
    'meta_desc'     => 'Depo, antrepo, mağaza ve market raf sistemlerinin profesyonel montajı. Güçlü yapılar ve güvenli depolama için doğru adres.',
    'logo'          => $o . 'cropped-logo.png',
    'phone'         => '+90 542 686 42 02',
    'email'         => 'canraf@gmail.com',
    'notify_email'  => 'canraf@gmail.com',
    'address'       => 'Işık Apt, Kazım Karabekir, 829. Sk. Gaziosmanpaşa/İstanbul',
    'map_url'       => 'https://maps.app.goo.gl/2SHY84uE7jvLAaY79',
    'instagram'     => 'https://www.instagram.com/canrafmontaj/',
    'whatsapp'      => 'https://wa.me/905426864202',
    'color_primary' => '#f26a21',
    'color_dark'    => '#16306b',
    'intro_title'   => 'Güçlü yapılar ve güvenli depolama için doğru adres',
    'intro_image'   => $o . 'agir-yuk--1200x725.jpg',
    'services_title'=> 'Neler Yapıyoruz?',
    'services_sub'  => 'CanRaf, güçlü yapılar ve güvenli depolama için doğru adres!',
    'projects_title'=> 'Tamamladığımız Projelerimiz',
    'testimonials_title' => 'Müşterilerimiz Ne Diyor?',
    'contact_title' => 'Sorularınızı Bekliyoruz',
    'contact_sub'   => 'Güçlü yapılar ve güvenli depolama için doğru adres.',
    'about_title'   => 'Hakkımızda',
    'about_image'   => $o . 'agir-yuk--1200x725.jpg',
    'about_content' => '<p>CanRaf Montaj Hizmetleri; depo, antrepo, mağaza ve market raf sistemlerinin kurulumunu İstanbul merkezli ekibiyle gerçekleştirir.</p><p>Depo kapasitenizi doğru analiz eder, ihtiyacınıza uygun raf sistemini önerir ve işi zamanında, düzenli bir şekilde teslim ederiz.</p><p><em>Bu metni admin panelindeki "Ayarlar" bölümünden kendi bilgilerinizle değiştirin.</em></p>',
    'footer_text'   => '© ' . date('Y') . ' CanRaf Montaj Hizmetleri. Tüm hakları saklıdır.',
  ],
  'slides' => [
    ['title' => 'Hizmette Kalite, Montajda Güven', 'subtitle' => 'CanRaf Montaj Hizmetleri', 'image' => $o . 'sirtsirta.jpg', 'button_text' => 'Bize Ulaşın', 'button_link' => '/iletisim'],
    ['title' => 'Sağlam Yapılar, Güvenilir Montaj', 'subtitle' => 'CanRaf Montaj Hizmetleri', 'image' => $o . 'mekik.jpg', 'button_text' => 'Bize Ulaşın', 'button_link' => '/iletisim'],
    ['title' => 'Yükünüzü Hafifleten Güçlü Çözümler', 'subtitle' => 'CanRaf Montaj Hizmetleri', 'image' => $o . 'kayar.jpeg', 'button_text' => 'Bize Ulaşın', 'button_link' => '/iletisim'],
    ['title' => 'Depolama Gücünüzü Birlikte Kuruyoruz', 'subtitle' => 'CanRaf Montaj Hizmetleri', 'image' => $o . 'mezanin.jpg', 'button_text' => 'Bize Ulaşın', 'button_link' => '/iletisim'],
  ],
  'services' => [
    ['title' => 'Depo, Antrepo Raf Sistemleri',   'description' => 'Depo ve antrepolarınız için yüksek yük taşıma kapasiteli raf sistemlerinin kurulumu.', 'image' => ''],
    ['title' => 'Mekik Raf Sistemleri',           'description' => 'Yoğun depolama için mekik raf sistemlerinin montajı.', 'image' => ''],
    ['title' => 'Kayar Raf Sistemleri',           'description' => 'Alanı verimli kullanan kayar raf sistemlerinin montajı.', 'image' => ''],
    ['title' => 'Mezanin Raf Sistemleri',         'description' => 'Depo alanınızı yükseğe taşıyan mezanin raf sistemleri.', 'image' => ''],
    ['title' => 'Mağaza, Market Raf Sistemleri',  'description' => 'Mağaza ve marketler için düzenli, güvenli raf çözümleri.', 'image' => ''],
    ['title' => 'Çelik Raf Sistemleri',           'description' => 'Dayanıklı çelik raf sistemlerinin kurulumu.', 'image' => ''],
    ['title' => 'Drive-in Raf Sistemleri',        'description' => 'Yüksek yoğunluklu depolama için drive-in raf sistemleri.', 'image' => ''],
  ],
  'projects' => [
    ['title' => 'Kayar raf',   'image' => $o . 'kayar-570x696.jpeg'],
    ['title' => 'Mezanin raf', 'image' => $o . 'mezanin-570x696.jpg'],
    ['title' => 'Mekik raf',   'image' => $o . 'mekik-570x696.jpg'],
    ['title' => 'Sırt sırta raf', 'image' => $o . 'sirtsirta-570x696.jpg'],
    ['title' => 'Ağır yük rafı',  'image' => $o . 'agir-yuk--570x696.jpg'],
    ['title' => 'Proje', 'image' => $o . '1-1-570x696.jpeg'],
    ['title' => 'Proje', 'image' => $o . '1-2-570x696.jpeg'],
  ],
  'testimonials' => [
    ['name' => 'Mehmet K.', 'company' => 'THY Teknik', 'image' => $o . '6Team20.jpg', 'body' => 'Depomuzun raf kurulumunu CanRaf’a teslim ettik. Hem işçilik kalitesi hem de hızları mükemmeldi. Tam zamanında teslim ettiler, süreç boyunca sürekli bilgilendirme yaptılar. Kesinlikle tavsiye ediyorum.'],
    ['name' => 'Ayşe D.',   'company' => 'Vestel',     'image' => $o . '6Team8.jpg',  'body' => 'Profesyonel bir ekip, tertemiz işçilik! Daha önce çalıştığımız firmalara göre çok daha düzenli ve çözüm odaklıydılar. Montaj sonrası destekleri de harikaydı.'],
    ['name' => 'Serkan T.', 'company' => 'Kardemir',   'image' => $o . 'happy-man-walking-out-of-warehouse-container-door-e1765310490394.jpg', 'body' => 'Depo kapasitemizi doğru analiz edip en uygun raf sistemini önerdiler. Kurulum çok hızlı yapıldı, ekibin tecrübesi her aşamada belliydi. Gönül rahatlığıyla tekrar çalışacağım bir firma.'],
  ],
];

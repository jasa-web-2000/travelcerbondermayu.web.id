<?php
$domain = 'http://localhost/travelcerbondermayu.web.id/';
$domain = 'https://travelcerbondermayu.web.id/';
$brand = 'Travel Cerbon Dermayu';
$baner = 'src/img/jasa-travel.avif';
// $logoShared = 'src/img/jasa-travel.avif';
$logo = 'src/img/logo.avif';
$logoPanjang = 'src/img/logo.avif';
$bg_hero = 'src/img/background-hero-section.avif';
$title = $brand . " - Jasa Travel Surabaya No. 1";
$desc = $brand . " menawarkan Travel Surabaya Denpasar Semarang Jogja Jakarta dan puluhan kota-kota lainnya";
$telp = '0852-3333-5833';
// $telp2 = '0857-9190-4615';
$alamat = 'Jl. Letjend. S. Parman No.36, Kec. Waru, Sidoarjo, Jawa Timur';

$iframe = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.9452696871203!2d112.72707737402081!3d-7.360032192649038!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7e4baf0c6a5d1%3A0x34d3ea9fe00b2a2b!2sJl.%20Letjend.%20S.%20Parman%20No.36%2C%20Krajan%20Kulon%2C%20Waru%2C%20Kec.%20Waru%2C%20Kabupaten%20Sidoarjo%2C%20Jawa%20Timur%2061256!5e0!3m2!1sid!2sid!4v1797685795883!5m2!1sid!2sid';

function res_telp(string $telp)
{
    $telp = str_replace('-', '', $telp);
    $telp = preg_replace('/^0/', '62', $telp, 1);
    return $telp;
}

$res_telp = res_telp($telp);
$res_telp2 = isset($telp2) ? res_telp($telp2) : null;
$link_telp = 'tel:' . $res_telp;
$link_telp2 = isset($telp2) ? 'tel:' . $res_telp : null;
$link_whatsapp = 'https://wa.me/' . res_telp($telp) .
    '?text=' . urlencode('Halo admin ' . $domain);

$link_whatsapp2 = isset($telp2)
    ? 'https://wa.me/' . res_telp($telp2) .
    '?text=' . urlencode('Halo admin ' . $domain)
    : null;

$menu = [
    [
        'Home',
        '#',
    ],
    [
        'Tentang Kami',
        '#tentang-kami',
    ],
    [
        'Rute Travel',
        '#rute-travel',
    ],
    [
        'Galeri',
        '#galeri',
    ],
    [
        'Kontak',
        '#kontak',
    ],
];




$rute = [
    'Travel Surabaya Bali',
    'Travel Surabaya Bangkalan',
    'Travel Surabaya Banyuwangi',
    'Travel Surabaya Batu',
    'Travel Surabaya Bekasi',
    'Travel Surabaya Blitar',
    'Travel Surabaya Blora',
    'Travel Surabaya Bogor',
    'Travel Surabaya Bojonegoro',
    'Travel Surabaya Bondowoso',
    'Travel Surabaya Denpasar',
    'Travel Surabaya Depok',
    'Travel Surabaya Gresik',
    'Travel Surabaya Jakarta',
    'Travel Surabaya Jember',
    'Travel Surabaya Jogja',
    'Travel Surabaya Jombang',
    'Travel Surabaya Kediri',
    'Travel Surabaya Lamongan',
    'Travel Surabaya Lumajang',
    'Travel Surabaya Madiun',
    'Travel Surabaya Magetan',
    'Travel Surabaya Malang',
    'Travel Surabaya Mojokerto',
    'Travel Surabaya Nganjuk',
    'Travel Surabaya Ngawi',
    'Travel Surabaya Pacitan',
    'Travel Surabaya Pamekasan',
    'Travel Surabaya Pasuruan',
    'Travel Surabaya Pati',
    'Travel Surabaya Ponorogo',
    'Travel Surabaya Probolinggo',
    'Travel Surabaya Purwodadi',
    'Travel Surabaya Sampang',
    'Travel Surabaya Semarang',
    'Travel Surabaya Sidoarjo',
    'Travel Surabaya Situbondo',
    'Travel Surabaya Solo',
    'Travel Surabaya Sumenep',
    'Travel Surabaya Tangerang',
    'Travel Surabaya Trenggalek',
    'Travel Surabaya Tuban',
    'Travel Surabaya Tulungagung',

    //

    'Travel Bali Surabaya',
    'Travel Bangkalan Surabaya',
    'Travel Banyuwangi Surabaya',
    'Travel Batu Surabaya',
    'Travel Bekasi Surabaya',
    'Travel Blitar Surabaya',
    'Travel Blora Surabaya',
    'Travel Bogor Surabaya',
    'Travel Bojonegoro Surabaya',
    'Travel Bondowoso Surabaya',
    'Travel Denpasar Surabaya',
    'Travel Depok Surabaya',
    'Travel Gresik Surabaya',
    'Travel Jakarta Surabaya',
    'Travel Jember Surabaya',
    'Travel Jogja Surabaya',
    'Travel Jombang Surabaya',
    'Travel Kediri Surabaya',
    'Travel Lamongan Surabaya',
    'Travel Lumajang Surabaya',
    'Travel Madiun Surabaya',
    'Travel Magetan Surabaya',
    'Travel Malang Surabaya',
    'Travel Mojokerto Surabaya',
    'Travel Nganjuk Surabaya',
    'Travel Ngawi Surabaya',
    'Travel Pacitan Surabaya',
    'Travel Pamekasan Surabaya',
    'Travel Pasuruan Surabaya',
    'Travel Pati Surabaya',
    'Travel Ponorogo Surabaya',
    'Travel Probolinggo Surabaya',
    'Travel Purwodadi Surabaya',
    'Travel Sampang Surabaya',
    'Travel Semarang Surabaya',
    'Travel Sidoarjo Surabaya',
    'Travel Situbondo Surabaya',
    'Travel Solo Surabaya',
    'Travel Sumenep Surabaya',
    'Travel Tangerang Surabaya',
    'Travel Trenggalek Surabaya',
    'Travel Tuban Surabaya',
    'Travel Tulungagung Surabaya',
];

$kota = [
    [
        'Surabaya',
        'surabaya.jpg',
    ],
    [
        'jakarta',
        'jakarta.jpg',
    ],
    [
        'Bali',
        'bali.jpg',
    ],
    [
        'Solo',
        'solo.jpg',
    ],
    [
        'Semarang',
        'semarang.jpg',
    ],
    [
        'Jogja',
        'jogja.jpg',
    ],
    [
        'Tuban',
        'tuban.jpg',
    ],
    [
        'Banyuwangi',
        'banyuwangi.jpg',
    ],
];

$galeri = [
    'default/1.jpg',
    'default/2.jpg',
    'default/3.jpg',
    'default/4.jpg',
    'default/5.jpg',
    'default/6.jpg',
];

// $harga = [
// '3.jpeg',
// '1.jpeg',
// '2.jpeg',
// ];



$keunggulan = [
    [
        '🚗',
        'Travel Surabaya ke Berbagai Kota',
        $brand . ' melayani perjalanan dari Surabaya menuju berbagai kota tujuan seperti Jakarta, Bali, Semarang, Yogyakarta, Bandung, dan berbagai daerah lainnya. Kami siap menjadi pilihan perjalanan antar kota Anda.'
    ],

    [
        '👨‍✈️',
        'Driver Berpengalaman & Siap Melayani',
        'Perjalanan jarak dekat maupun jauh didukung oleh pengemudi berpengalaman yang memahami berbagai rute perjalanan antar kota. Kami mengutamakan keselamatan, kenyamanan, dan kelancaran perjalanan Anda.'
    ],

    [
        '🏠',
        'Layanan Antar Jemput Door to Door',
        'Nikmati kemudahan layanan ' . $brand . ' dengan antar jemput dari alamat penjemputan hingga alamat tujuan sesuai area layanan. Tidak perlu repot datang ke terminal, sehingga perjalanan menjadi lebih praktis dan nyaman.'
    ],

    [
        '🛣️',
        'Layanan Pulang Pergi Antar Kota',
        'Melayani perjalanan dari Surabaya menuju berbagai kota maupun sebaliknya, seperti Jakarta, Denpasar, Semarang, Yogyakarta, dan Bandung. Cocok untuk kebutuhan perjalanan keluarga, pekerjaan, liburan, maupun kunjungan ke luar kota.'
    ],
];


$testimonial = [
    [
        'Andi Pratama',
        'Surabaya - Jakarta',
        'Perjalanan dari Surabaya ke Jakarta berjalan lancar. Driver ramah, perjalanan nyaman, dan penjemputan sesuai kesepakatan.'
    ],
    [
        'Rina Amelia',
        'Jakarta - Surabaya',
        'Puas menggunakan layanan travel ini. Penjemputan dari Jakarta sampai Surabaya sangat praktis dan tidak perlu repot mencari kendaraan tambahan.'
    ],
    [
        'Budi Santoso',
        'Surabaya - Bali',
        'Perjalanan ke Bali terasa nyaman. Driver berpengalaman dan pelayanan sangat membantu selama perjalanan.'
    ],
    [
        'Dewi Anggraini',
        'Denpasar - Surabaya',
        'Booking travel dari Denpasar menuju Surabaya cukup mudah. Pelayanan ramah dan perjalanan berjalan dengan baik.'
    ],
    [
        'Fajar Nugroho',
        'Surabaya - Semarang',
        'Perjalanan dari Surabaya ke Semarang menyenangkan. Kendaraan nyaman dan driver memahami rute perjalanan.'
    ],
    [
        'Siti Rahmawati',
        'Yogyakarta - Surabaya',
        'Sangat terbantu dengan layanan antar jemputnya. Tidak perlu datang ke terminal dan perjalanan menuju Surabaya terasa praktis.'
    ],
    [
        'Rizky Firmansyah',
        'Surabaya - Bandung',
        'Pelayanan bagus, komunikasi mudah, dan perjalanan dari Surabaya menuju Bandung berjalan lancar.'
    ],
    [
        'Maya Putri',
        'Bandung - Surabaya',
        'Pengalaman perjalanan cukup memuaskan. Driver ramah dan layanan travel sangat membantu untuk perjalanan jarak jauh.'
    ],
];




$faq = [
    [
        "question" => "Apakah tersedia travel dari Surabaya ke luar kota?",
        "answer" => "$brand melayani perjalanan antar kota dari Surabaya menuju berbagai daerah di Pulau Jawa dan Bali. Beberapa tujuan perjalanan meliputi Jakarta, Denpasar, Semarang, Yogyakarta, Bandung, dan kota-kota lainnya. Ketersediaan perjalanan dapat dikonfirmasi langsung melalui admin."
    ],
    [
        "question" => "Bagaimana cara booking travel Surabaya?",
        "answer" => "Booking travel $brand sangat mudah. Anda cukup menghubungi admin melalui WhatsApp $telp atau telepon, kemudian informasikan tanggal keberangkatan, alamat penjemputan, kota tujuan, nama penumpang, dan jumlah kursi yang dibutuhkan."
    ],
    [
        "question" => "Apakah travel Surabaya menyediakan penjemputan langsung ke rumah?",
        "answer" => "Ya, $brand menyediakan layanan travel door to door dengan sistem antar jemput alamat sesuai jangkauan rute. Penumpang dapat dijemput dari lokasi yang telah disepakati dan diantar menuju alamat tujuan tanpa harus datang ke terminal atau pool."
    ],
    [
        "question" => "Apakah bisa pesan travel menuju Surabaya dari kota lain?",
        "answer" => "Tentu, $brand juga melayani perjalanan menuju Surabaya dari berbagai kota seperti Jakarta, Bali, Semarang, Yogyakarta, dan Bandung. Anda dapat menghubungi admin untuk menanyakan jadwal keberangkatan dan ketersediaan layanan dari kota asal."
    ],
    [
        "question" => "Berapa harga tiket travel dari Surabaya ke kota tujuan?",
        "answer" => "Harga tiket travel $brand berbeda-beda sesuai jarak perjalanan, kota tujuan, lokasi penjemputan, dan jenis layanan. Untuk mengetahui tarif travel Surabaya ke Jakarta, Bali, Semarang, Jogja, Bandung, atau rute lainnya, silakan hubungi admin melalui WhatsApp $telp."
    ],
    [
        "question" => "Apakah tersedia jadwal travel setiap hari?",
        "answer" => "Jadwal keberangkatan travel $brand mengikuti rute dan ketersediaan armada maupun perjalanan. Untuk mengetahui jadwal travel Surabaya ke kota tujuan atau perjalanan menuju Surabaya, silakan konfirmasi tanggal keberangkatan kepada admin terlebih dahulu."
    ],
];

$gtag = <<<'HTML'
  <!-- Google Tag Manager -->
  <script>
    (function(w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
      });
      var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s),
        dl = l != 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src =
        'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-K6ZXNV8X');
  </script>
  <!-- End Google Tag Manager -->
HTML;


function rupiah(int $harga)
{
    return "Rp " . number_format($harga, 0, ',', '.');
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

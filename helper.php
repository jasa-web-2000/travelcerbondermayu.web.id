<?php
$domain = 'http://localhost/travelcerbondermayu.web.id/';
$domain = 'https://travelcerbondermayu.web.id/';
$brand = 'Travel Cerbon Dermayu';
$baner = 'src/img/baner.webp';
// $logoShared = 'src/img/jasa-travel.avif';
$logo = 'src/img/logo.webp';
// $logoPanjang = 'src/img/logo.avif';
$bg_hero = 'src/img/background-hero-section.avif';
$title = $brand . " - Jasa Travel Cirebon Indramayu Subang Jabodetabek";
$desc = $brand . " melayani jasa travel Cirebon, Indramayu, Subang, dan Jabodetabek (Jakarta, Bogor, Depok, Tangerang, Bekasi, dan Bandara)";
$telp = '0821-1248-491';
// $telp2 = '0857-9190-4615';
$alamat = 'Kanci, Kec. Astanajapura, Kabupaten Cirebon, Jawa Barat';

$iframe = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.888555798998!2d108.6247563!3d-6.7834148999999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e4190c2798a6f4f%3A0xd7b42e6fd3f5818e!2sJl.%20Nasional%201%2C%20Kanci%2C%20Kec.%20Astanajapura%2C%20Kabupaten%20Cirebon%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1798000572818!5m2!1sid!2sid';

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
    'Travel Cirebon Jakarta',
    'Travel Indramayu Jakarta',
    'Travel Subang Jakarta',

    'Travel Cirebon Bogor',
    'Travel Indramayu Bogor',
    'Travel Subang Bogor',

    'Travel Cirebon Depok',
    'Travel Indramayu Depok',
    'Travel Subang Depok',

    'Travel Cirebon Tangerang',
    'Travel Indramayu Tangerang',
    'Travel Subang Tangerang',

    'Travel Cirebon Bekasi',
    'Travel Indramayu Bekasi',
    'Travel Subang Bekasi',

    'Travel Cirebon Bandara',
    'Travel Indramayu Bandara',
    'Travel Subang Bandara',


    // 

    'Travel Jakarta Cirebon',
    'Travel Jakarta Indramayu',
    'Travel Jakarta Subang',

    'Travel Bogor Cirebon',
    'Travel Bogor Indramayu',
    'Travel Bogor Subang',

    'Travel Depok Cirebon',
    'Travel Depok Indramayu',
    'Travel Depok Subang',

    'Travel Tangerang Cirebon',
    'Travel Tangerang Indramayu',
    'Travel Tangerang Subang',

    'Travel Bekasi Cirebon',
    'Travel Bekasi Indramayu',
    'Travel Bekasi Subang',

    'Travel Bandara Cirebon',
    'Travel Bandara Indramayu',
    'Travel Bandara Subang',
];

$kota = [
    [
        'Cirebon',
        'cirebon.jpg',
    ],
    [
        'Indramayu',
        'indramayu.jpg',
    ],
    [
        'Subang',
        'subang.jpg',
    ],
    [
        'Jakarta',
        'jakarta.jpg',
    ],
    [
        'Bogor',
        'bogor.jpg',
    ],
    [
        'Depok',
        'depok.jpg',
    ],
    [
        'Tangerang',
        'tangerang.jpg',
    ],
    [
        'Bandara',
        'bandara-soetta.jpg',
    ],
];

$galeri = [
    '1.jpeg',
    '2.jpeg',
    '3.jpeg',
    '4.jpeg',
    '5.jpeg',
    '6.jpeg',
];

// $harga = [
// '3.jpeg',
// '1.jpeg',
// '2.jpeg',
// ];



$keunggulan = [
    [
        '🚗',
        'Travel Tujuan Jabodetabek',
        $brand . ' melayani perjalanan dari Jabodetabek menuju Cirebon, Indramayu, dan Subang, serta sebaliknya.'
    ],

    [
        '👨‍✈️',
        'Driver Berpengalaman',
        'Pengemudi yang paham rute pantai utara Jawa Barat. Perjalanan aman dan tepat waktu.'
    ],

    [
        '🏠',
        'Antar Jemput Door to Door',
        'Dijemput dari alamat Anda dan diantar sampai tujuan. Tidak perlu repot ke terminal.'
    ],

    [
        '🛣️',
        'Pulang Pergi (PP)',
        'Layanan perjalanan pulang pergi untuk keluarga, pekerjaan, maupun liburan.'
    ],
];

$testimonial = [
    [
        'Agus Setiawan',
        'Cirebon - Jakarta',
        'Perjalanan dari Cirebon menuju Jakarta sangat nyaman. Penjemputan sesuai kesepakatan dan driver ramah selama perjalanan.'
    ],
    [
        'Nur Aisyah',
        'Jakarta - Indramayu',
        'Senang menggunakan layanan travel ini. Tidak perlu repot ke terminal karena bisa dijemput dan diantar sampai tujuan.'
    ],
    [
        'Rizal Maulana',
        'Indramayu - Bekasi',
        'Booking mudah dan komunikasi dengan admin cukup responsif. Perjalanan menuju Bekasi berjalan lancar dan nyaman.'
    ],
    [
        'Siska Permatasari',
        'Depok - Cirebon',
        'Sangat membantu untuk perjalanan pulang kampung. Driver ramah dan pengantaran sampai daerah tujuan membuat perjalanan lebih praktis.'
    ],
    [
        'Dedi Kurniawan',
        'Subang - Tangerang',
        'Pelayanan cukup memuaskan. Penjemputan jelas, kendaraan nyaman, dan perjalanan menuju Tangerang terasa lebih praktis.'
    ],
    [
        'Lina Marlina',
        'Bogor - Indramayu',
        'Perjalanan dari Bogor menuju Indramayu berjalan baik. Tidak perlu berganti kendaraan berkali-kali, jadi lebih nyaman membawa barang.'
    ],
    [
        'Hendra Gunawan',
        'Cirebon - Jakarta Selatan',
        'Sudah terbantu dengan layanan travel ini. Koordinasi penjemputan mudah dan driver cukup memahami perjalanan menuju Jakarta Selatan.'
    ],
    [
        'Fitri Handayani',
        'Bekasi - Subang',
        'Pemesanan tidak ribet dan pelayanan ramah. Perjalanan pulang ke Subang terasa nyaman karena dijemput langsung.'
    ],
];



$faq = [
    [
        "question" => "Apakah tersedia travel dari Cirebon, Indramayu, dan Subang menuju Jabodetabek?",
        "answer" => "$brand melayani perjalanan travel dari wilayah Cirebon, Indramayu, dan Subang menuju berbagai daerah di Jabodetabek. Tujuan perjalanan meliputi Jakarta, Bekasi, Depok, Tangerang, dan Bogor. Untuk memastikan jangkauan alamat dan ketersediaan perjalanan, silakan hubungi admin."
    ],
    [
        "question" => "Bagaimana cara booking travel Cerbon Dermayu?",
        "answer" => "Pemesanan travel $brand sangat mudah. Anda cukup menghubungi admin melalui WhatsApp $telp, kemudian informasikan tanggal keberangkatan, lokasi penjemputan, kota tujuan, nama penumpang, dan jumlah kursi yang dibutuhkan."
    ],
    [
        "question" => "Apakah tersedia layanan travel door to door?",
        "answer" => "Ya, $brand melayani perjalanan dengan sistem door to door sesuai jangkauan rute. Penumpang dapat dijemput dari alamat yang telah disepakati dan diantar menuju alamat tujuan sehingga perjalanan lebih praktis tanpa harus datang ke terminal."
    ],
    [
        "question" => "Apakah bisa pesan travel dari Jabodetabek menuju Cirebon, Indramayu, atau Subang?",
        "answer" => "Tentu, $brand juga melayani perjalanan dari wilayah Jabodetabek menuju Cirebon, Indramayu, dan Subang. Anda dapat melakukan pemesanan dari Jakarta, Bekasi, Depok, Tangerang, maupun Bogor dengan mengonfirmasi jadwal dan lokasi penjemputan kepada admin."
    ],
    [
        "question" => "Berapa harga tiket travel Cirebon ke Jakarta?",
        "answer" => "Tarif travel $brand menyesuaikan kota asal, lokasi tujuan, jarak perjalanan, dan jenis layanan yang dipilih. Harga perjalanan dari Cirebon, Indramayu, atau Subang menuju Jabodetabek dapat ditanyakan langsung melalui WhatsApp $telp untuk mendapatkan informasi tarif terbaru."
    ],
    [
        "question" => "Apakah travel Cerbon Dermayu berangkat setiap hari?",
        "answer" => "Ketersediaan jadwal perjalanan $brand mengikuti rute, permintaan penumpang, dan ketersediaan armada. Untuk mengetahui jadwal keberangkatan dari Cirebon, Indramayu, Subang, maupun Jabodetabek, silakan konfirmasi tanggal perjalanan kepada admin."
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

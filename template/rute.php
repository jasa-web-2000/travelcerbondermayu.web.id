<?php

require_once __DIR__ . '/../helper.php';

function e(string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/**
 * "Travel Surabaya Bekasi" => asal Surabaya, tujuan Bekasi
 * "Travel Bekasi Surabaya" => asal Bekasi, tujuan Surabaya
 */
function pecahRute(string $item): array
{
    $rute = trim(substr($item, strlen('Travel ')));
    $parts = explode(' ', $rute, 2);

    return [
        'asal' => $parts[0] ?? '',
        'tujuan' => $parts[1] ?? '',
    ];
}

/* ------------------------------------------------------------
 | 1. Cari rute berdasarkan slug
 ------------------------------------------------------------ */
$path  = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$slug  = trim(basename($path), '/');
$judul = null;

foreach ($rute as $item) {
    if (slugify($item) === $slug) {
        $judul = $item;
        break;
    }
}

if ($judul === null) {
    http_response_code(404);
    die();
}

/* ------------------------------------------------------------
 | 2. Data turunan khusus rute ini
 ------------------------------------------------------------ */
['asal' => $asal, 'tujuan' => $tujuan] = pecahRute($judul);

$kotaLain = $asal === 'Surabaya' ? $tujuan : $asal;

$pageTitle = $judul . ' | Jemput di Alamat Anda | ' . $brand;
$pageDesc  = 'Pesan ' . $judul . ' bersama ' . $brand . '. Jemput dari alamat Anda, driver yang paham rute, dan booking cukup lewat WhatsApp ' . $telp;
$canonical = $domain . 'rute/' . urlencode($slug);

$waText     = 'Halo admin, saya ingin booking ' . $judul . '. Mohon info jadwal dan tarifnya ' . $domain;
$linkWaRute = 'https://wa.me/' . res_telp($telp) . '?text=' . urlencode($waText);

$fotoUrl = $domain . $baner;

$ruteLain = array_values(array_filter(
    $rute,
    fn($r) => $r !== $judul
));
shuffle($ruteLain);
$ruteLain = array_slice($ruteLain, 0, 5);

shuffle($ruteLain);
$ruteLain = array_slice($ruteLain, 0, 5);

$langkahPesan = [
    ['Chat Kami', 'Kirim pesan via WhatsApp ' . $telp . ' dengan rute dan tanggal keberangkatan Anda.'],
    ['Kirim Alamat', 'Sebutkan alamat jemput dan jumlah penumpang. Kami cek jadwal dan tarifnya.'],
    ['Tunggu di Rumah', 'Driver datang ke alamat Anda sesuai jadwal yang sudah disepakati.'],
];


$judulTesti  = 'Pengalaman Penumpang Travel';
$testiTampil = [
    [
        'Agus Setiawan',
        $asal . ' - ' . $tujuan,
        'Perjalanan ' . $judul . ' terasa nyaman. Penjemputan sesuai kesepakatan dan driver ramah selama perjalanan.',
    ],
    [
        'Siti Nurhaliza',
        $asal . ' - ' . $tujuan,
        'Booking travel cukup mudah, admin komunikatif, dan perjalanan menuju ' . $tujuan . ' berjalan lancar.',
    ],
    [
        'Rizal Maulana',
        $tujuan . ' - ' . $asal,
        'Puas dengan layanan travel ini. Perjalanan dari ' . $tujuan . ' menuju ' . $asal . ' terasa praktis tanpa harus berganti kendaraan.',
    ],
];

$faqRute = [
    [
        'question' => 'Berapa tarif ' . $judul . '?',
        'answer'   => 'Tarif bergantung jenis mobil, titik jemput, dan jumlah penumpang. Chat ' . $brand . ' di ' . $telp . ' untuk cek harga terbaru.',
    ],
    [
        'question' => 'Bisa dijemput di depan rumah?',
        'answer'   => 'Bisa, di area layanan kami. Sebutkan alamat penjemputan saat booking, dan driver akan datang ke titik tersebut sesuai jadwal.',
    ],
    [
        'question' => 'Cara booking ' . $judul . ' bagaimana?',
        'answer'   => 'Kirim pesan WhatsApp ke ' . $telp . ' dengan tanggal, alamat jemput, dan jumlah kursi. Admin akan mengonfirmasi jadwal dan tarifnya.',
    ],
    [
        'question' => 'Apakah bisa berhenti di tengah perjalanan?',
        'answer'   => 'Bisa, selama tidak mengganggu jadwal penumpang lain. Sampaikan kebutuhan Anda ke admin sebelum keberangkatan.',
    ],
    [
        'question' => 'Apakah ada bagasi untuk koper?',
        'answer'   => 'Ada. Sebutkan jumlah dan ukuran bagasi saat booking agar admin bisa menyesuaikan kendaraannya.',
    ],
    [
        'question' => 'Apakah perlu DP untuk booking?',
        'answer'   => 'Silakan tanyakan ketentuan pembayaran ke admin saat konfirmasi jadwal, karena kebijakannya bisa berbeda untuk setiap rute.',
    ],
];



?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <?= $gtag ?? '' ?>

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="Dion Zebua" />
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1" />

    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>" />
    <link rel="canonical" href="<?= e($canonical) ?>" />

    <meta property="og:title" content="<?= e($pageTitle) ?>" />
    <meta property="og:description" content="<?= e($pageDesc) ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?= e($canonical) ?>" />
    <meta property="og:image" content="<?= e($fotoUrl) ?>" />
    <meta property="og:locale" content="id_ID" />
    <meta property="og:site_name" content="<?= e($brand) ?>" />

    <link rel="preload" href="<?= e($domain . $bg_hero) ?>" as="image" fetchpriority="high" />
    <link rel="apple-touch-icon" href="<?= e($domain . $logo) ?>" />
    <link rel="icon" href="<?= e($domain . $logo) ?>" />

    <link href="<?= e($domain) ?>src/css/output.css" rel="stylesheet" />


    <?php
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                '@id' => $canonical . '#service',
                'name' => $judul,
                'image' => e($fotoUrl),
                'serviceType' => 'Layanan travel antar kota',
                'description' => $pageDesc,
                'url' => $canonical,
                'provider' => [
                    '@type' => 'TravelAgency',
                    'name' => $brand,
                    'url' => $domain,
                    'telephone' => $telp,
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => $alamat,
                        'addressCountry' => 'ID',
                    ],
                ],
                'areaServed' => [
                    ['@type' => 'City', 'name' => $asal],
                    ['@type' => 'City', 'name' => $tujuan],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $domain],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Rute', 'item' => $domain . '#rute-travel'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $judul, 'item' => $canonical],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn($f) => [
                    '@type' => 'Question',
                    'name' => $f['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $f['answer'],
                    ],
                ], $faqRute),
            ],
        ],
    ];
    ?>
    <script type="application/ld+json">
        <?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_PRETTY_PRINT) ?>
    </script>
</head>

<body class="font-poppins text-slate-700 overflow-x-hidden">

    <?php require __DIR__ . '/header.php'; ?>

    <main class="overflow-x-hidden">

        <!-- Breadcrumb -->
        <!-- <nav class="container !pb-0 text-sm text-slate-500" aria-label="breadcrumb">
            <a href="<?= e($domain) ?>" class="text-primary hover:underline">Home</a>
            <span class="mx-1">/</span>
            <a href="#rute-lain" class="text-primary hover:underline">Rute</a>
            <span class="mx-1">/</span>
            <span><?= e($judul) ?></span>
        </nav> -->

        <!-- Hero -->
        <section class="container !pb-10">
            <div
                style="background-image: url('<?= e($domain . $bg_hero) ?>')"
                class="relative rounded-lg bg-contain bg-center bg-fixed py-10 lg:py-7">
                <div
                    class="absolute inset-0 rounded-lg bg-[radial-gradient(rgb(0_0_0_/_0.9),rgb(0_0_0_/_0.7))] md:bg-[radial-gradient(rgb(0_0_0_/_0.6),rgb(0_0_0_/_0.7))]">
                </div>

                <div class="relative z-10 grid grid-cols-12 items-center gap-y-6 [&>div]:col-span-full">
                    <div class="p-5 md:p-10 lg:p-20 md:!col-span-7">
                        <span class="inline-block mb-4 px-3 py-1 rounded-full bg-white/15 text-white text-xs uppercase tracking-wider">
                            Layanan Antar Kota
                        </span>
                        <h1 class="max-w-[500px] mb-3 text-white text-3xl leading-[40px] md:text-[40px] md:leading-[50px] lg:text-5xl lg:leading-[70px] font-bold">
                            <?= e($judul) ?>
                        </h1>
                        <p class="desc text-[17px] leading-7 !text-slate-300 !mb-5">
                            Perjalanan Travel <?= e($asal) ?> <?= e($tujuan) ?> bersama <?= e($brand) ?>.
                            Antar jemput door to door, driver berpengalaman, dan pemesanan cepat lewat WhatsApp.
                        </p>
                        <div class="flex flex-wrap gap-4 mt-7">
                            <a
                                href="<?= e($linkWaRute) ?>"
                                target="_blank"
                                rel="noopener"
                                class="flex gap-2 px-5 py-2 border-2 border-primary hover:border-primary-hover my-gradient hover:!bg-none text-slate-200 rounded-lg w-min transition-all duration-700">
                                Whatsapp
                            </a>
                            <a
                                href="<?= e($link_telp) ?>"
                                class="flex gap-2 px-5 py-2 border-2 border-slate-200 hover:border-primary-hover bg-slate-200 hover:bg-primary-hover text-slate-800 hover:text-slate-200 rounded-lg w-min transition-all duration-700">
                                Telepon
                            </a>
                        </div>
                    </div>

                    <div class="p-5 md:p-10 lg:p-20 md:!col-span-5">
                        <div class="bg-white rounded-2xl border-b-8 border-primary shadow-lg p-7">
                            <p class="text-xs uppercase tracking-wider text-slate-500">Keberangkatan</p>
                            <p class="text-2xl font-bold text-primary mb-5"><?= e($asal) ?></p>

                            <div class="w-[2px] h-8 ml-2 mb-5 bg-primary/40"></div>

                            <p class="text-xs uppercase tracking-wider text-slate-500">Tujuan</p>
                            <p class="text-2xl font-bold text-primary"><?= e($tujuan) ?></p>

                            <div class="w-full bg-slate-200 h-[1px] my-5"></div>
                            <p class="text-sm text-slate-500">
                                Penjemputan dari alamat Anda sesuai area layanan. Jadwal dan tarif dikonfirmasi langsung oleh admin.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Keunggulan -->
        <section class="container my-20">
            <div class="text-center inner-container">
                <h2 class="line-h2">Kenapa Memilih Travel Kami?</h2>
                <p class="desc">
                    Perjalanan <?= e($judul) ?> dibuat nyaman, aman, dan praktis untuk setiap penumpang.
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach ($keunggulan as $item) : ?>
                    <div class="group rounded-3xl border border-gray-100 bg-slate-100 p-8 transition hover:shadow-2xl hover:shadow-gray-600/10">
                        <span class="text-5xl"><?= $item[0] ?></span>
                        <h3 class="mt-6 mb-2 transition group-hover:text-primary"><?= e($item[1]) ?></h3>
                        <p class="text-slate-600 leading-7"><?= e($item[2]) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>


        <!-- Galeri -->
        <section class="bg-blue-50 py-20" id="galeri">
            <div class="container">
                <div class="">
                    <div class="text-center inner-container">
                        <h2 class="line-h2">Galeri Mobil Travel </h2>
                        <p class="desc">
                            Galeri ini menghadirkan berbagai koleksi foto unit, aktivitas, serta momen berkesan yang menjadi bagian dari perjalanan dan perkembangan kami.
                        </p>
                    </div>
                    <div
                        class="grid grid-cols-12 gap-x-6 gap-y-8 [&>*]:overflow-hidden [&>img]:cursor-pointer [&>img]:w-full [&>img]:object-cover [&>img]:rounded-xl [&>img]:shadow-lg [&>img]:h-72 [&>img]:transition-all [&>img]:duration-700 [&>img]:brightness-50 hover:[&>img]:brightness-90 [&>img]:col-span-full">
                        <?php if (count($galeri) > 0) : ?>
                            <?php foreach ($galeri as $key => $item) : ?>
                                <img
                                    onclick="window.open('<?= $domain . 'src/img/galeri/' . $item ?>', '_blank')"
                                    width="100"
                                    height="100"
                                    loading="lazy"
                                    src="<?= $domain . 'src/img/galeri/' . $item ?>"
                                    class="<?php
                                            echo '';
                                            // if ($key == 0) {
                                            //   echo 'sm:!col-span-12 !h-auto';
                                            // } elseif ($key == 2 || $key == 3) {
                                            //   echo 'sm:!col-span-4';
                                            // } elseif ($key == 1 || $key == 4) {
                                            //   echo 'sm:!col-span-8';
                                            // }
                                            ?> !h-auto aspect-square !col-span-6 md:!col-span-4 [backdrop-filter:drop-shadow(2px_4px_6px_black)]"
                                    alt="galeri <?= $key + 1 ?>" />
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <!-- Galeri -->



        <!-- Testimoni -->
        <section class="container my-20">
            <div class="text-center inner-container">
                <h2 class="line-h2"><?= e($judulTesti) ?></h2>
                <p class="desc">Pengalaman nyata dari penumpang kami.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($testiTampil as $t) : ?>
                    <div class="rounded-xl border p-6 shadow-2xl">
                        <p class="text-slate-500 text-[15px] leading-7 mb-5 testimoni-text"><?= e($t[2]) ?></p>
                        <div class="flex gap-x-4 items-center">
                            <img src="<?= e($domain) ?>src/img/group.png" alt="testimoni" class="w-10 border rounded-3xl p-1 bg-primary" />
                            <div>
                                <p class="font-semibold text-slate-800"><?= e($t[0]) ?></p>
                                <p class="text-slate-500 text-sm"><?= e($t[1]) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>


        <!-- Cara Pesan -->
        <section class="bg-blue-50 py-20">
            <div class="container">
                <div class="text-center inner-container">
                    <h2 class="line-h2">Cara Booking <?= e($judul) ?></h2>
                    <p class="desc">Tiga langkah mudah untuk memesan perjalanan Anda.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php foreach ($langkahPesan as $i => $langkah) : ?>
                        <div class="rounded-2xl bg-white border border-gray-200 p-7">
                            <div class="my-gradient w-11 h-11 rounded-full flex items-center justify-center text-white font-bold mb-4">
                                <?= $i + 1 ?>
                            </div>
                            <h3 class="mb-2"><?= e($langkah[0]) ?></h3>
                            <p class="text-slate-600 leading-7"><?= e($langkah[1]) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>


        <!-- Tanya Jawab -->
        <section class="my-gradient py-20">
            <div class="container">
                <div class="text-center inner-container">
                    <h2 class="line-h2 text-white">Pertanyaan Seputar <?= e($judul) ?></h2>
                    <p class="desc !text-slate-300 !mb-5">
                        Jawaban untuk pertanyaan yang sering diajukan calon penumpang.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:!grid-cols-2 gap-8">
                    <?php foreach ($faqRute as $item) : ?>
                        <div class="rounded-xl border border-gray-200 bg-white p-6">
                            <h3 class="text-lg font-semibold text-gray-900 normal-case"><?= e($item['question']) ?></h3>
                            <div class="flex gap-5 mt-2">
                                <span class="text-xl text-slate-600">&#8618;</span>
                                <p class="text-gray-600 leading-7"><?= e($item['answer']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Rute Terkait -->
        <?php if (count($ruteLain) > 0) : ?>
            <section class="container my-20" id="rute-lain">
                <div class="text-center inner-container">
                    <h2 class="line-h2">Rute Travel Terkait</h2>
                    <p class="desc">Lihat rute lain yang mungkin anda suka.</p>
                </div>
                <div class="flex flex-wrap justify-center gap-3">
                    <?php foreach ($ruteLain as $r) : ?>
                        <a
                            href="<?= e($domain) ?>rute/<?= e(slugify($r)) ?>"
                            class="px-4 py-2 rounded-full border border-primary text-primary text-sm hover:bg-primary hover:text-white transition">
                            <?= e($r) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Kontak -->
        <section class="bg-blue-50 py-20" id="kontak">
            <div class="container">
                <div class="my-gradient rounded-2xl p-10 md:p-14 text-center text-white">
                    <h2 class="!text-white mb-3">Siap Berangkat ke <?= e($tujuan) ?>?</h2>
                    <p class="text-slate-300 mb-7">Hubungi admin kami sekarang, kami siap bantu 24 jam.</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a
                            href="<?= e($linkWaRute) ?>"
                            target="_blank"
                            rel="noopener"
                            class="px-6 py-2 rounded-lg bg-white text-primary font-semibold hover:bg-slate-200 transition">
                            Booking via WhatsApp
                        </a>
                        <a
                            href="<?= e($link_telp) ?>"
                            class="px-6 py-2 rounded-lg border-2 border-white text-white font-semibold hover:bg-white hover:text-primary transition">
                            Telepon <?= e($telp) ?>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-12 text-center mt-10 gap-y-6">
                    <div class="col-span-full sm:col-span-4 p-5 border-b-2 sm:border-b-0 sm:border-r-2 border-primary">
                        <h3>Alamat</h3>
                        <p class="text-slate-600 mt-2"><?= e($alamat) ?></p>
                    </div>
                    <div class="col-span-full sm:col-span-4 p-5 border-b-2 sm:border-b-0 sm:border-r-2 border-primary">
                        <h3>Telepon</h3>
                        <p class="text-slate-600 mt-2"><?= e($telp) ?></p>
                    </div>
                    <div class="col-span-full sm:col-span-4 p-5">
                        <h3>WhatsApp</h3>
                        <p class="text-slate-600 mt-2"><?= e($telp) ?></p>
                    </div>
                </div>

                <?php if ($iframe) : ?>
                    <iframe
                        title="alamat"
                        loading="lazy"
                        src="<?= e($iframe) ?>"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        class="w-full h-60 mt-10 border-4 brightness-75 hover:brightness-100 transition-all duration-700 shadow-lg rounded-lg border-primary"></iframe>
                <?php endif; ?>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/footer.php'; ?>

</body>

</html>
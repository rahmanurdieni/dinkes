<?php
// Data Aplikasi
$page_title = "Profil Dinas Kesehatan Kota Bandung";
$page_description = "Website resmi Dinas Kesehatan Kota Bandung - Melayani masyarakat untuk kesehatan yang lebih baik";
$contact_info = [
    "alamat" => "Jl. PHH. Mustofa No. 43, Bandung",
    "telp" => "(022) 4230987",
    "email" => "dinkes@bandung.go.id"
];

// Data Bidang dan Tugas
$bidang = [
    [
        "nama" => "Bidang Kesehatan Masyarakat",
        "icon" => "https://placehold.co/100x100/1e88e5/FFFFFF?text=Masyarakat",
        "tugas" => "Mengembangkan program kesehatan masyarakat dan pencegahan penyakit",
        "kegiatan" => [
            "Program imunisasi wajib untuk anak-anak",
            "Penyuluhan kesehatan masyarakat",
            "Pengawasan sanitasi lingkungan",
            "Posyandu dan puskesmas keliling",
            "Pembinaan UKS (Usaha Kesehatan Sekolah)"
        ]
    ],
    [
        "nama" => "Bidang Pelayanan Kesehatan",
        "icon" => "https://placehold.co/100x100/1e88e5/FFFFFF?text=Pelayanan",
        "tugas" => "Mengatur sistem pelayanan kesehatan dasar dan rujukan",
        "kegiatan" => [
            "Pengelolaan jaringan Puskesmas",
            "Sistem rujukan pasien",
            "Pengawasan mutu layanan",
            "Layanan kesehatan darurat",
            "Program Jaminan Kesehatan Nasional"
        ]
    ],
    [
        "nama" => "Bidang Pencegahan & Pengendalian Penyakit",
        "icon" => "https://placehold.co/100x100/1e88e5/FFFFFF?text=Pencegahan",
        "tugas" => "Mencegah dan mengendalikan penyebaran penyakit",
        "kegiatan" => [
            "Surveilans epidemiologi",
            "Penanggulangan wabah",
            "Vaksinasi massal",
            "Pemantauan penyakit menular",
            "Pencegahan HIV/AIDS"
        ]
    ],
    [
        "nama" => "Bidang Kesehatan Keluarga & Gizi",
        "icon" => "https://placehold.co/100x100/1e88e5/FFFFFF?text=Keluarga",
        "tugas" => "Meningkatkan kesehatan ibu, anak, remaja, dan gizi",
        "kegiatan" => [
            "Kesehatan Ibu dan Anak (KIA)",
            "Pemantauan tumbuh kembang",
            "Pencegahan stunting",
            "Penyuluhan gizi seimbang",
            "Kesehatan reproduksi remaja"
        ]
    ],
    [
        "nama" => "Bidang Sumber Daya Kesehatan",
        "icon" => "https://placehold.co/100x100/1e88e5/FFFFFF?text=SDM",
        "tugas" => "Mengembangkan SDM dan fasilitas kesehatan",
        "kegiatan" => [
            "Pelatihan tenaga kesehatan",
            "Perizinan sarana kesehatan",
            "Distribusi tenaga medis",
            "Sistem informasi kesehatan",
            "Akreditasi fasilitas kesehatan"
        ]
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <style>
        :root {
            --primary-color: #1e88e5;
            --secondary-color: #0d47a1;
            --light-color: #f5f5f5;
            --dark-color: #333;
            --gray-color: #757575;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            background-color: #f9f9f9;
            color: var(--dark-color);
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2rem 0;
            text-align: center;
            position: relative;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .header-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .logo {
            width: 120px;
            margin-bottom: 1rem;
        }
        
        h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }
        
        .subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 1rem;
        }
        
        .contact-bar {
            background-color: rgba(0,0,0,0.1);
            padding: 0.5rem;
            border-radius: 5px;
            margin-top: 1rem;
        }
        
        .contact-item {
            display: inline-flex;
            align-items: center;
            margin: 0 10px;
        }
        
        main {
            padding: 2rem 0;
        }
        
        .section-title {
            color: var(--primary-color);
            margin: 2rem 0 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
        }
        
        .profile-section {
            background-color: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .bidang-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .bidang-card {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .bidang-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .bidang-icon {
            width: 100%;
            height: 150px;
            object-fit: contain;
            padding: 1rem;
            background-color: #e3f2fd;
        }
        
        .bidang-content {
            padding: 1.5rem;
        }
        
        .bidang-title {
            color: var(--primary-color);
            margin-bottom: 0.8rem;
            font-size: 1.3rem;
        }
        
        .bidang-tugas {
            color: var(--secondary-color);
            font-weight: 500;
            margin-bottom: 1rem;
        }
        
        .kegiatan-list {
            list-style-type: none;
        }
        
        .kegiatan-item {
            padding: 0.3rem 0;
            position: relative;
            padding-left: 1.5rem;
        }
        
        .kegiatan-item::before {
            content: '•';
            color: var(--primary-color);
            position: absolute;
            left: 0;
            font-weight: bold;
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin-top: 3rem;
        }
        
        .footer-info {
            max-width: 600px;
            margin: 0 auto;
        }
        
        @media (max-width: 768px) {
            .bidang-container {
                grid-template-columns: 1fr;
            }
            
            .contact-item {
                display: block;
                margin: 0.5rem 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <img src="https://placehold.co/120x120/FFFFFF/1e88e5?text=DINKES" alt="Logo Dinas Kesehatan Kota Bandung - berbentuk ular melingkar di sekitar tongkat dengan daun obat" class="logo">
            <h1>DINAS KESEHATAN KOTA BANDUNG</h1>
            <p class="subtitle">Mewujudkan Masyarakat Bandung yang Sehat, Mandiri, dan Berkeadilan</p>
            
            <div class="contact-bar">
                <span class="contact-item">
                    <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($contact_info['alamat']) ?>
                </span>
                <span class="contact-item">
                    <i class="fas fa-phone"></i> <?= htmlspecialchars($contact_info['telp']) ?>
                </span>
                <span class="contact-item">
                    <i class="fas fa-envelope"></i> <?= htmlspecialchars($contact_info['email']) ?>
                </span>
            </div>
        </div>
    </header>
    
    <main class="container">
        <section class="profile-section">
            <h2 class="section-title">Profil Dinas Kesehatan</h2>
            <p>Dinas Kesehatan Kota Bandung adalah perangkat daerah yang bertanggung jawab dalam penyelenggaraan urusan pemerintahan di bidang kesehatan pada Pemerintah Kota Bandung berdasarkan ketentuan peraturan perundang-undangan.</p>
            
            <p><strong>Visi:</strong> "Masyarakat Kota Bandung yang Sehat, Mandiri, dan Berkeadilan"</p>
            
            <p><strong>Misi:</strong></p>
            <ul class="kegiatan-list">
                <li class="kegiatan-item">Meningkatkan derajat kesehatan masyarakat melalui upaya promotif, preventif, kuratif dan rehabilitatif</li>
                <li class="kegiatan-item">Mengoptimalkan pemenuhan akses pelayanan kesehatan yang berkualitas dan merata</li>
                <li class="kegiatan-item">Menguatkan sistem kesehatan daerah yang berdaya saing dan berkeadilan</li>
            </ul>
        </section>
        
        <section>
            <h2 class="section-title">Struktur dan Bidang-Bidang</h2>
            <p>Berikut adalah bidang-bidang utama di Dinas Kesehatan Kota Bandung beserta tugas dan fungsi masing-masing:</p>
            
            <div class="bidang-container">
                <?php foreach($bidang as $item): ?>
                    <div class="bidang-card">
                        <img src="<?= htmlspecialchars($item['icon']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>" class="bidang-icon">
                        <div class="bidang-content">
                            <h3 class="bidang-title"><?= htmlspecialchars($item['nama']) ?></h3>
                            <p class="bidang-tugas"><?= htmlspecialchars($item['tugas']) ?></p>
                            
                            <p><strong>Kegiatan Utama:</strong></p>
                            <ul class="kegiatan-list">
                                <?php foreach($item['kegiatan'] as $kegiatan): ?>
                                    <li class="kegiatan-item"><?= htmlspecialchars($kegiatan) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    
    <footer>
        <div class="footer-info">
            <p><strong>DINAS KESEHATAN KOTA BANDUNG</strong></p>
            <p>Jl. PHH. Mustofa No. 43, Bandung - Telp. (022) 4230987</p>
            <p>Email: dinkes@bandung.go.id</p>
            <p>&copy; <?= date('Y') ?> - Seluruh Hak Cipta Dilindungi</p>
        </div>
    </footer>
    
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</body>
</html>
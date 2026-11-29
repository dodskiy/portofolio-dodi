<?php

return [
    'profile' => [
        'full_name' => 'Dodipratama Krois',
        'initials' => 'DK',
        'headline' => [
            'id' => 'Web & Mobile Developer',
            'en' => 'Web & Mobile Developer',
        ],
        'tagline' => [
            'id' => 'Mahasiswa Teknik Informatika Universitas Khairun yang membangun aplikasi web Laravel dan aplikasi mobile Flutter untuk instansi dan masyarakat.',
            'en' => 'Informatics Engineering student at Universitas Khairun building Laravel web systems and Flutter mobile apps for institutions and communities.',
        ],
        'bio' => [
            'id' => 'Saya mahasiswa Teknik Informatika di Universitas Khairun (Ternate, Maluku Utara) yang berfokus pada pengembangan aplikasi web dan mobile. Berpengalaman membangun sistem absensi digital untuk KPU Kota Ternate dan Kelurahan Goto (Kota Tidore Kepulauan), serta aktif memimpin proyek aplikasi mobile kampus menggunakan PHP, Laravel, Flutter, dan Git.',
            'en' => 'I am an Informatics Engineering student at Universitas Khairun (Ternate, North Maluku) focused on web and mobile application development. Experienced in building digital attendance systems for KPU Kota Ternate and Kelurahan Goto (Tidore Kepulauan), as well as leading campus mobile app projects using PHP, Laravel, Flutter, and Git.',
        ],
        'location' => 'Ternate, Maluku Utara',
        'email' => 'dodskiypratama@gmail.com',
        'whatsapp_number' => '6285754530946',
        'github_url' => 'https://github.com/dodskiy',
        'linkedin_url' => null,
        'instagram_url' => null,
        'is_available' => true,
        'availability' => [
            'id' => 'Terbuka untuk magang & proyek IT',
            'en' => 'Open for internships & IT projects',
        ],
        'cv_file' => 'files/cv-dodipratama-krois.pdf',
        'facts' => [
            [
                'value' => '5+',
                'label' => ['id' => 'Proyek Nyata Instansi & Kampus', 'en' => 'Real Institutional & Campus Projects'],
            ],
            [
                'value' => '2022',
                'label' => ['id' => 'Teknik Informatika, Unkhair', 'en' => 'Informatics Engineering, Unkhair'],
            ],
            [
                'value' => 'Juara 1 & 2',
                'label' => ['id' => 'Kompetisi Networking Daerah', 'en' => 'Regional Networking Competitions'],
            ],
        ],
    ],

    'skills' => [
        'programming' => [
            'title' => ['id' => 'Pemrograman & Pengembangan', 'en' => 'Programming & Development'],
            'items' => [
                ['name' => 'HTML & CSS', 'level' => 90, 'note' => ['id' => 'Layout responsif & semantik', 'en' => 'Responsive & semantic layout']],
                ['name' => 'PHP', 'level' => 85, 'note' => ['id' => 'Backend web & logika aplikasi', 'en' => 'Web backend & application logic']],
                ['name' => 'Laravel', 'level' => 80, 'note' => ['id' => 'MVC, Blade, routing & validasi', 'en' => 'MVC, Blade, routing & validation']],
                ['name' => 'Flutter / Dart', 'level' => 82, 'note' => ['id' => 'Aplikasi mobile Android lintas platform', 'en' => 'Cross-platform Android mobile apps']],
                ['name' => 'JavaScript', 'level' => 75, 'note' => ['id' => 'Interaktivitas UI & DOM', 'en' => 'UI interactivity & DOM']],
            ],
        ],
        'networking' => [
            'title' => ['id' => 'Jaringan & Dukungan IT', 'en' => 'Networking & IT Support'],
            'items' => [
                ['name' => 'Jaringan Komputer & LAN', 'level' => 85, 'note' => ['id' => 'Kabel LAN, topologi & konfigurasi dasar', 'en' => 'LAN cabling, topology & basic config']],
                ['name' => 'IT Support & Troubleshooting', 'level' => 85, 'note' => ['id' => 'Pemeliharaan perangkat & jaringan instansi', 'en' => 'Hardware & institutional network maintenance']],
                ['name' => 'Ethical Hacking & Cyber Security Dasar', 'level' => 78, 'note' => ['id' => 'Simulasi keamanan jaringan, analisis kerentanan & edukasi siber', 'en' => 'Network security simulation, basic vulnerability analysis & cyber awareness']],
            ],
        ],
        'tools' => [
            'title' => ['id' => 'Alat & Produktivitas', 'en' => 'Tools & Productivity'],
            'items' => [
                ['name' => 'Git & GitHub', 'level' => 85, 'note' => ['id' => 'Kontrol versi & kolaborasi kode', 'en' => 'Version control & code collaboration']],
                ['name' => 'Microsoft Office (Word & Excel)', 'level' => 88, 'note' => ['id' => 'Dokumentasi & pengolahan data', 'en' => 'Documentation & data processing']],
            ],
        ],
        'soft' => [
            'title' => ['id' => 'Komunikasi & Kolaborasi', 'en' => 'Communication & Collaboration'],
            'items' => [
                ['name' => 'Teamwork', 'level' => 90, 'note' => ['id' => 'Kolaborasi tim lomba & organisasi', 'en' => 'Competition & organization teamwork']],
                ['name' => 'Communication & Public Speaking', 'level' => 85, 'note' => ['id' => 'Presentasi proyek & koordinasi', 'en' => 'Project presentation & coordination']],
                ['name' => 'Analytical Skills', 'level' => 85, 'note' => ['id' => 'Pemecahan masalah teknis', 'en' => 'Technical problem solving']],
                ['name' => 'Customer Service & Presentation', 'level' => 82, 'note' => ['id' => 'Pelayanan pengguna & demo produk', 'en' => 'User service & product demo']],
            ],
        ],
    ],

    'experiences' => [
        [
            'position' => ['id' => 'Developer Frontend (Kerja Praktik)', 'en' => 'Frontend Developer (Internship)'],
            'organization' => 'KPU Kota Ternate',
            'type' => ['id' => 'Magang', 'en' => 'Internship'],
            'period' => ['id' => 'Jul 2025 – Agu 2025', 'en' => 'Jul 2025 – Aug 2025'],
            'is_current' => false,
            'description' => [
                'id' => 'Melaksanakan kerja praktik selama 2 bulan dan merancang serta membangun website absensi mahasiswa magang untuk digunakan secara langsung oleh instansi KPU Kota Ternate.',
                'en' => 'Completed a 2-month internship, designing and building a web-based intern attendance system deployed for daily use at KPU Kota Ternate.',
            ],
        ],
        [
            'position' => ['id' => 'Developer Mobile', 'en' => 'Mobile Developer'],
            'organization' => 'Universitas Khairun (Event & Panitia Kampus)',
            'type' => ['id' => 'Proyek Kampus', 'en' => 'Campus Project'],
            'period' => ['id' => 'Mei 2022 – Jul 2025', 'en' => 'May 2022 – Jul 2025'],
            'is_current' => false,
            'description' => [
                'id' => 'Mengembangkan proyek aplikasi mobile Android menggunakan Flutter untuk berbagai event kampus serta dipercaya sebagai Penanggung Jawab (PJ) stand mobile pada pameran teknologi kampus periode 2023–2025.',
                'en' => 'Developed Android mobile applications with Flutter for campus events and served as Person in Charge (PIC) of the mobile exhibition booth from 2023 to 2025.',
            ],
        ],
        [
            'position' => ['id' => 'IT Support', 'en' => 'IT Support'],
            'organization' => 'KPU Kota Ternate',
            'type' => ['id' => 'Magang', 'en' => 'Internship'],
            'period' => ['id' => 'Jul 2024 – Agu 2024', 'en' => 'Jul 2024 – Aug 2024'],
            'is_current' => false,
            'description' => [
                'id' => 'Mendukung operasional perangkat keras, jaringan lokal (LAN), serta pemecahan masalah teknis harian staf di lingkungan KPU Kota Ternate.',
                'en' => 'Supported hardware operations, local area network (LAN) connectivity, and daily technical troubleshooting for staff at KPU Kota Ternate.',
            ],
        ],
    ],

    'educations' => [
        [
            'institution' => 'Universitas Khairun',
            'major' => ['id' => 'S1 Teknik Informatika', 'en' => 'B.Sc. in Informatics Engineering'],
            'location' => 'Ternate, Maluku Utara',
            'period' => ['id' => '2022 – Sekarang (Mahasiswa Aktif)', 'en' => '2022 – Present (Active Student)'],
            'highlights' => [
                'id' => [
                    'Fokus belajar pengembangan web (HTML, CSS, PHP, Laravel) dan pengembangan mobile (Flutter).',
                    'Aktif dalam kepengurusan kampus dan divisi minat & bakat (Mobile App dan Ethical Hacking).',
                    'Penanggung Jawab (PJ) stand Mobile App selama Expo periode 2023–2025.',
                    'Membangun sistem absensi magang untuk KPU Kota Ternate dan Kelurahan Goto, Kota Tidore Kepulauan.',
                    'Aktif mempublikasikan proyek di GitHub (github.com/dodskiy).',
                ],
                'en' => [
                    'Focused on web development (HTML, CSS, PHP, Laravel) and mobile development (Flutter).',
                    'Active in campus student organization and special-interest divisions (Mobile App and Ethical Hacking).',
                    'Person in Charge (PIC) of the Mobile App booth during campus Expos (2023–2025).',
                    'Built digital intern attendance systems for KPU Kota Ternate and Kelurahan Goto, Tidore Kepulauan.',
                    'Actively publishing projects on GitHub (github.com/dodskiy).',
                ],
            ],
        ],
    ],

    'projects' => [
        [
            'slug' => 'sistem-absensi-kpu-kota-ternate',
            'title' => [
                'id' => 'Website Absensi Magang KPU Kota Ternate',
                'en' => 'KPU Kota Ternate Intern Attendance Website',
            ],
            'category' => 'web',
            'category_label' => ['id' => 'Web', 'en' => 'Web'],
            'year' => '2025',
            'client_or_org' => 'KPU Kota Ternate',
            'is_featured' => true,
            'tech_stack' => ['HTML', 'CSS', 'PHP', 'Laravel', 'JavaScript'],
            'demo_url' => null,
            'repo_url' => 'https://github.com/dodskiy',
            'summary' => [
                'id' => 'Sistem absensi berbasis web yang dirancang saat kerja praktik untuk mendata kehadiran mahasiswa magang di KPU Kota Ternate secara digital dan terstruktur.',
                'en' => 'A web-based attendance system built during an internship to record and track intern attendance digitally at KPU Kota Ternate.',
            ],
            'background' => [
                'id' => 'Pencatatan kehadiran mahasiswa magang sebelumnya dilakukan secara manual sehingga menyulitkan rekapitulasi laporan bulanan bagi pembimbing lapangan di instansi.',
                'en' => 'Intern attendance tracking was previously handled manually, making monthly reporting and verification cumbersome for supervisors.',
            ],
            'features' => [
                'id' => [
                    'Pencatatan jam masuk dan pulang mahasiswa magang secara real-time.',
                    'Rekapitulasi riwayat kehadiran harian dan bulanan yang mudah ditinjau.',
                    'Antarmuka web yang ringan, responsif, dan mudah digunakan oleh staf maupun peserta magang.',
                ],
                'en' => [
                    'Real-time check-in and check-out logging for interns.',
                    'Structured daily and monthly attendance recaps for quick review.',
                    'Lightweight, responsive web interface accessible across desktop and mobile browsers.',
                ],
            ],
            'outcome' => [
                'id' => 'Digunakan langsung oleh mahasiswa magang di lingkungan KPU Kota Ternate untuk menggantikan pencatatan manual dan mempercepat rekap kehadiran.',
                'en' => 'Adopted directly by interns at KPU Kota Ternate, replacing manual paper logs and streamlining attendance recaps.',
            ],
        ],
        [
            'slug' => 'aplikasi-absensi-magang-berdampak-goto',
            'title' => [
                'id' => 'Aplikasi Absensi Magang Berdampak — Kelurahan Goto',
                'en' => 'Magang Berdampak Attendance App — Kelurahan Goto',
            ],
            'category' => 'mobile',
            'category_label' => ['id' => 'Mobile', 'en' => 'Mobile'],
            'year' => '2026',
            'client_or_org' => 'Kelurahan Goto, Kota Tidore Kepulauan',
            'is_featured' => true,
            'tech_stack' => ['Flutter', 'Dart', 'PHP', 'REST API'],
            'demo_url' => null,
            'repo_url' => 'https://github.com/dodskiy',
            'summary' => [
                'id' => 'Aplikasi absensi mahasiswa peserta program Magang Berdampak yang dikembangkan untuk mendukung tertib administrasi kehadiran di Kelurahan Goto, Kota Tidore Kepulauan.',
                'en' => 'A mobile attendance application developed for the Magang Berdampak program to streamline intern check-ins at Kelurahan Goto, Tidore Kepulauan.',
            ],
            'background' => [
                'id' => 'Peserta program Magang Berdampak di tingkat kelurahan membutuhkan sistem absensi praktis langsung dari perangkat mobile agar pelaporan aktivitas lapangan lebih akurat.',
                'en' => 'Interns placed at the sub-district office needed a practical mobile-first attendance tool to keep field activity logs accurate and verifiable.',
            ],
            'features' => [
                'id' => [
                    'Absensi harian cepat melalui perangkat Android.',
                    'Catatan waktu kehadiran dan status kegiatan magang yang terstruktur.',
                    'Mendukung transparansi laporan kehadiran bagi pihak kelurahan.',
                ],
                'en' => [
                    'Fast daily check-in directly from Android devices.',
                    'Structured timestamps and internship activity status logging.',
                    'Transparent attendance reporting for sub-district supervisors.',
                ],
            ],
            'outcome' => [
                'id' => 'Mempermudah pendataan kehadiran mahasiswa Magang Berdampak di Kelurahan Goto, Kota Tidore Kepulauan secara digital.',
                'en' => 'Digitized and simplified daily attendance tracking for Magang Berdampak interns in Kelurahan Goto, Tidore Kepulauan.',
            ],
        ],
        [
            'slug' => 'proyek-aplikasi-mobile-expo-kampus',
            'title' => [
                'id' => 'Aplikasi Mobile Android — Expo Teknik Informatika',
                'en' => 'Android Mobile App Showcase — Informatics Expo',
            ],
            'category' => 'mobile',
            'category_label' => ['id' => 'Mobile', 'en' => 'Mobile'],
            'year' => '2024',
            'client_or_org' => 'HMTI & Universitas Khairun',
            'is_featured' => true,
            'tech_stack' => ['Flutter', 'Dart', 'Git', 'GitHub'],
            'demo_url' => null,
            'repo_url' => 'https://github.com/dodskiy',
            'summary' => [
                'id' => 'Rangkaian proyek aplikasi mobile Android berbasis Flutter yang dikembangkan dan dipamerkan pada kegiatan Expo serta pameran teknologi kampus periode 2023–2025.',
                'en' => 'A series of Flutter-based Android mobile applications built and showcased during campus technology Expos from 2023 to 2025.',
            ],
            'background' => [
                'id' => 'Sebagai anggota aktif dan PJ stand Mobile App, diperlukan aplikasi demonstrasi nyata untuk memperkenalkan pengembangan aplikasi Android kepada mahasiswa baru dan pengunjung Expo.',
                'en' => 'As an active member and Mobile App booth PIC, tangible demo apps were needed to introduce Android development to new students and Expo visitors.',
            ],
            'features' => [
                'id' => [
                    'Antarmuka mobile Android yang bersih dan responsif menggunakan Flutter.',
                    'Demonstrasi langsung alur navigasi dan interaksi aplikasi di stand pameran.',
                    'Kode sumber dikelola secara terstruktur melalui Git dan GitHub.',
                ],
                'en' => [
                    'Clean, responsive Android UI built with Flutter.',
                    'Live interactive demonstrations for visitors at the campus exhibition booth.',
                    'Source code managed cleanly with Git and GitHub.',
                ],
            ],
            'outcome' => [
                'id' => 'Berhasil menjadi sarana edukasi dan pameran karya divisi Mobile App selama tiga periode Expo kampus (2023–2025).',
                'en' => 'Served as a hands-on showcase for the Mobile App division across three consecutive campus Expo periods (2023–2025).',
            ],
        ],
        [
            'slug' => 'aplikasi-bank-sampah-expo-informatika-8',
            'title' => [
                'id' => 'Aplikasi Bank Sampah — Stand Mobile Expo Informatika 8.0',
                'en' => 'Waste Bank Mobile App — Informatics Expo 8.0',
            ],
            'category' => 'mobile',
            'category_label' => ['id' => 'Mobile', 'en' => 'Mobile'],
            'year' => '2025',
            'client_or_org' => 'Expo Informatika 8.0 — Stand Mobile HMTI',
            'is_featured' => true,
            'tech_stack' => ['Flutter', 'Dart', 'REST API', 'GitHub'],
            'demo_url' => null,
            'repo_url' => 'https://github.com/dodskiy',
            'summary' => [
                'id' => 'Aplikasi mobile Bank Sampah yang dipamerkan pada Stand Mobile Expo Informatika 8.0 untuk memudahkan pencatatan setoran sampah terpilah, poin nasabah, dan edukasi daur ulang.',
                'en' => 'A Waste Bank mobile application showcased at the Informatics Expo 8.0 Mobile Booth to streamline sorted waste deposits, user reward points, and recycling awareness.',
            ],
            'background' => [
                'id' => 'Pengelolaan bank sampah konvensional sering terkendala pencatatan buku manual. Aplikasi ini dirancang sebagai karya unggulan Stand Mobile Expo Informatika 8.0 untuk mendigitalkan proses setor hingga konversi poin.',
                'en' => 'Conventional waste banks often rely on manual logbooks. This app was built as a flagship demo for the Informatics Expo 8.0 Mobile Booth to digitize deposits and point conversion.',
            ],
            'features' => [
                'id' => [
                    'Katalog jenis sampah terpilah (plastik, kertas, logam) lengkap dengan estimasi nilai poin.',
                    'Riwayat transaksi setoran sampah dan saldo poin nasabah secara transparan.',
                    'Antarmuka mobile interaktif yang didemokan langsung kepada pengunjung Expo Informatika 8.0.',
                ],
                'en' => [
                    'Categorized recyclable waste catalog (plastic, paper, metal) with point value estimates.',
                    'Transparent deposit history and customer reward point balance tracking.',
                    'Interactive mobile interface demonstrated live to Informatics Expo 8.0 visitors.',
                ],
            ],
            'outcome' => [
                'id' => 'Menjadi proyek unggulan di Stand Mobile Expo Informatika 8.0 dan menarik perhatian pengunjung terhadap solusi teknologi ramah lingkungan.',
                'en' => 'Featured as a highlight project at the Informatics Expo 8.0 Mobile Booth, showcasing eco-friendly digital solutions to attendees.',
            ],
        ],
        [
            'slug' => 'laju-app-transportasi-on-demand',
            'title' => [
                'id' => 'Laju-App — Aplikasi Transportasi & Layanan On-Demand',
                'en' => 'Laju-App — On-Demand Ride & Delivery Mobile App',
            ],
            'category' => 'mobile',
            'category_label' => ['id' => 'Mobile', 'en' => 'Mobile'],
            'year' => '2025',
            'client_or_org' => 'Proyek Mandiri & Eksplorasi Produk',
            'is_featured' => true,
            'tech_stack' => ['Flutter', 'Dart', 'Maps UI', 'REST API'],
            'demo_url' => null,
            'repo_url' => 'https://github.com/dodskiy',
            'summary' => [
                'id' => 'Aplikasi mobile layanan transportasi dan pengantaran on-demand (serupa Grab) dengan alur pemesanan ojek, kurir lokal, estimasi tarif, dan pelacakan rute.',
                'en' => 'An on-demand ride-hailing and delivery mobile application (similar to Grab) featuring ride booking, local courier services, fare estimation, and route tracking.',
            ],
            'background' => [
                'id' => 'Dirancang untuk mengeksplorasi arsitektur UI/UX aplikasi super-app transportasi lokal yang cepat, ringan, dan sesuai kebutuhan mobilitas harian masyarakat.',
                'en' => 'Built to explore super-app mobile UI/UX architecture tailored for fast, lightweight local transportation and daily delivery needs.',
            ],
            'features' => [
                'id' => [
                    'Layanan multi-fitur dalam satu aplikasi: LajuRide (ojek), LajuCar, dan LajuSend (pengantaran barang).',
                    'Penentuan titik jemput dan tujuan dengan estimasi jarak serta tarif perjalanan.',
                    'Alur status pesanan real-time mulai dari pencarian driver hingga perjalanan selesai.',
                ],
                'en' => [
                    'Multi-service hub in one app: LajuRide (bike), LajuCar, and LajuSend (parcel delivery).',
                    'Pickup and drop-off selection with distance and fare estimation.',
                    'Real-time order status flow from driver matching to trip completion.',
                ],
            ],
            'outcome' => [
                'id' => 'Menghasilkan prototipe aplikasi mobile transportasi on-demand yang siap dikembangkan lebih lanjut dengan integrasi peta dan sistem pembayaran.',
                'en' => 'Delivered a functional on-demand mobility app prototype ready for further map and payment gateway integration.',
            ],
        ],
    ],

    'achievements' => [
        [
            'title' => [
                'id' => 'Pengembang Aplikasi Absensi Mahasiswa Magang Berdampak',
                'en' => 'Magang Berdampak Intern Attendance App Developer',
            ],
            'issuer' => 'Kelurahan Goto, Kota Tidore Kepulauan',
            'year' => '2026',
            'description' => [
                'id' => 'Merancang dan mengimplementasikan aplikasi absensi mahasiswa untuk program Magang Berdampak di Kelurahan Goto.',
                'en' => 'Designed and implemented an intern attendance application for the Magang Berdampak program at Kelurahan Goto.',
            ],
        ],
        [
            'title' => [
                'id' => 'Juara 1 Lomba Networking (Tim)',
                'en' => '1st Place Networking Competition (Team)',
            ],
            'issuer' => 'Expo UMMU Informatika',
            'year' => '2024',
            'description' => [
                'id' => 'Meraih peringkat pertama dalam kompetisi perakitan kabel LAN dan konfigurasi jaringan komputer secara tim.',
                'en' => 'Won first place in a team-based LAN cabling and computer networking competition.',
            ],
        ],
        [
            'title' => [
                'id' => 'Juara 2 Lomba Networking (Tim)',
                'en' => '2nd Place Networking Competition (Team)',
            ],
            'issuer' => 'Dies Natalis Teknik Informatika',
            'year' => '2024',
            'description' => [
                'id' => 'Meraih peringkat kedua dalam kompetisi jaringan komputer dan instalasi kabel LAN pada perayaan Dies Natalis Teknik Informatika.',
                'en' => 'Won second place in a computer networking and LAN installation competition at Informatics Engineering Dies Natalis.',
            ],
        ],
        [
            'title' => [
                'id' => 'Staff of the Month — Divisi Minat & Bakat Mobile App',
                'en' => 'Staff of the Month — Mobile App Interest & Talent Division',
            ],
            'issuer' => 'HMTI Universitas Khairun',
            'year' => '2024',
            'description' => [
                'id' => 'Penghargaan sebagai salah satu anggota paling aktif dan berdedikasi dalam pembelajaran serta pengembangan aplikasi mobile.',
                'en' => 'Recognized as one of the most active and dedicated members in mobile application learning and development.',
            ],
        ],
        [
            'title' => [
                'id' => 'Apresiasi Pembangunan Sistem Absensi Anak Magang (KP)',
                'en' => 'Recognition for Intern Attendance System Development',
            ],
            'issuer' => 'KPU Kota Ternate',
            'year' => '2025',
            'description' => [
                'id' => 'Membangun website sistem absensi mahasiswa magang yang digunakan untuk kebutuhan pencatatan kehadiran di KPU Kota Ternate.',
                'en' => 'Built a web-based intern attendance system deployed for attendance tracking at KPU Kota Ternate.',
            ],
        ],
    ],

    'organizations' => [
        [
            'role' => [
                'id' => 'Anggota Minat & Bakat Bidang Mobile App',
                'en' => 'Member of Mobile App Interest & Talent Division',
            ],
            'organization' => 'Himpunan Mahasiswa Teknik Informatika (HMTI) — Universitas Khairun',
            'period' => ['id' => 'Mar 2024 – Feb 2026', 'en' => 'Mar 2024 – Feb 2026'],
            'description' => [
                'id' => 'Berperan aktif sebagai anggota pengembang mobile, mengikuti pelatihan teknis, serta berkolaborasi dalam pembuatan proyek aplikasi kampus.',
                'en' => 'Active mobile developer member participating in technical workshops and collaborating on campus application projects.',
            ],
        ],
        [
            'role' => [
                'id' => 'Anggota Minat & Bakat Bidang Ethical Hacking',
                'en' => 'Member of Ethical Hacking Interest & Talent Division',
            ],
            'organization' => 'Himpunan Mahasiswa Teknik Informatika (HMTI) — Universitas Khairun',
            'period' => ['id' => 'Mar 2024 – Feb 2026', 'en' => 'Mar 2024 – Feb 2026'],
            'description' => [
                'id' => 'Aktif mempelajari dan mempraktikkan dasar keamanan siber, analisis kerentanan jaringan/web, serta berkolaborasi dalam kegiatan edukasi keamanan digital di lingkungan HMTI.',
                'en' => 'Actively learning and practicing cybersecurity fundamentals, basic network/web vulnerability analysis, and collaborating on digital security awareness initiatives within HMTI.',
            ],
        ],
        [
            'role' => [
                'id' => 'Penanggung Jawab (PJ) Stand Mobile App',
                'en' => 'Person in Charge (PIC) — Mobile App Exhibition Booth',
            ],
            'organization' => 'Expo Teknik Informatika — Universitas Khairun',
            'period' => ['id' => '2023 – 2025', 'en' => '2023 – 2025'],
            'description' => [
                'id' => 'Mengelola stand pameran aplikasi mobile dan mempresentasikan karya mahasiswa kepada pengunjung selama periode Expo 2023–2025.',
                'en' => 'Managed the mobile app exhibition booth and demonstrated student-built applications to visitors during the 2023–2025 Expos.',
            ],
        ],
        [
            'role' => [
                'id' => 'Penanggung Jawab (PJ) Stand Ethical Hacking',
                'en' => 'Person in Charge (PIC) — Ethical Hacking Exhibition Booth',
            ],
            'organization' => 'Expo Teknik Informatika — Universitas Khairun',
            'period' => ['id' => '2023 – 2025', 'en' => '2023 – 2025'],
            'description' => [
                'id' => 'Bertanggung jawab mengelola stand pameran Ethical Hacking, mendemonstrasikan simulasi keamanan jaringan dan pengujian kerentanan dasar, serta mengedukasi pengunjung Expo.',
                'en' => 'Served as PIC for the Ethical Hacking exhibition booth, demonstrating basic network security simulations, vulnerability awareness, and educating Expo visitors.',
            ],
        ],
    ],
];

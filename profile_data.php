<?php
// profile_data.php
// File ini memuat data personal page yang dirancang modular dan terbuka untuk pembaruan.
// Seluruh informasi profil, portofolio, keahlian, dan kontak dikelola secara terpusat di sini.

if (!defined('MEMBER_NAMA') || !defined('MEMBER_NIM')) {
    $identityFile = __DIR__ . '/identity.php';
    if (file_exists($identityFile)) {
        require_once $identityFile;
    }
}

return [
    // -------------------------------------------------------------
    // 1. PROFIL UTAMA (Nama, NIM, Foto/Avatar, Headline, Deskripsi)
    // -------------------------------------------------------------
    'profile' => [
        'name'          => defined('MEMBER_NAMA') ? MEMBER_NAMA : 'Muhammad Adirajasa Gumilar',
        'short_name'    => 'Adira',
        'nim'           => defined('MEMBER_NIM') ? MEMBER_NIM : '103012400224',
        'role'          => defined('MEMBER_ROUTE') ? MEMBER_ROUTE : 'm4',
        'title'         => 'Informatics Engineering Student & Machine Learning Enthusiast',
        'avatar_path'   => 'assets/images/profile.jpg',
        'location'      => 'Bandung, Indonesia',
        'status_badge'  => 'Semester 5 • Telkom University',
        'hero_tagline'  => 'Bridging basic statistics, applied mathematics for machine learning, and clean software engineering.',
        'bio_paragraphs'=> [
            'Saya adalah mahasiswa S1 Informatika di Telkom University yang memiliki ketertarikan mendalam pada statistika dasar dan matematika untuk machine learning, sistem kecerdasan buatan, serta rekayasa perangkat lunak.',
            'Fokus saya saat ini mencakup eksplorasi permodelan inferensi logika fuzzy, pengembangan game berbasis arsitektur OOP (Object-Oriented Programming), perancangan aplikasi sintesis riset ilmiah, serta aktif berkontribusi dalam kepanitiaan dan asistensi akademik.'
        ]
    ],

    // -------------------------------------------------------------
    // 2. HIGHLIGHTS / EDITORIAL INTRO (Gaya Jason Briscoe)
    // -------------------------------------------------------------
    'highlights' => [
        'Mendalami konsep dasar statistika, aljabar linier, dan kalkulus untuk machine learning',
        'Mengembangkan PoultryDerby, game balapan unggas berbasis prinsip Object-Oriented Programming (OOP)',
        'Membangun sistem inferensi Logika Fuzzy (Fuzzy Logic) untuk memprediksi rating dan preferensi anime',
        'Sedang mengembangkan aplikasi peringkasan riset ilmiah (research summary app) untuk sintesis literatur',
        'Aktif berkontribusi sebagai Panitia PRADA Ramadhan 1447 dan amanah sebagai Asisten Dosen di kampus'
    ],

    // -------------------------------------------------------------
    // 3. PENDIDIKAN & SERTIFIKASI (Education)
    // -------------------------------------------------------------
    'education' => [
        [
            'institution' => 'Telkom University',
            'degree'      => 'S1 Informatika (Informatics Engineering)',
            'period'      => '2022 - Sekarang (Semester 5)',
            'status'      => 'Aktif',
            'notes'       => 'Fokus pada Matematika untuk AI/ML, Rekayasa Perangkat Lunak, Basis Data, dan Manajemen Proyek TI.',
            'document_url'=> null
        ],
        [
            'institution' => 'SMA / Sekolah Menengah Atas',
            'degree'      => 'Jurusan MIPA (Matematika dan Ilmu Pengetahuan Alam)',
            'period'      => '2019 - 2022',
            'status'      => 'Lulus',
            'notes'       => 'Aktif dalam kegiatan ekstrakurikuler sains, teknologi, olimpiade matematika, dan organisasi kesiswaan.',
            'document_url'=> null
        ]
    ],

    // -------------------------------------------------------------
    // 4. PENGALAMAN (Hanya Panitia PRADA Ramadhan 1447 & Asisten Dosen)
    // -------------------------------------------------------------
    'experience' => [
        [
            'role'        => 'Panitia PRADA Ramadhan 1447',
            'organization'=> 'DKM & Kepanitiaan Ramadhan Telkom University',
            'type'        => 'Kepanitiaan',
            'period'      => '1447 H / 2025 - 2026',
            'description' => 'Mengoordinasikan perencanaan teknis, manajemen logistik kegiatan syiar, dan fasilitasi operasional seluruh rangkaian program PRADA Ramadhan 1447 secara terstruktur dan kolaboratif.',
            'tags'        => ['Event Management', 'Kepanitiaan', 'Team Coordination', 'Logistics']
        ],
        [
            'role'        => 'Asisten Dosen',
            'organization'=> 'Fakultas Informatika, Telkom University',
            'type'        => 'Akademik',
            'period'      => '2024 - Sekarang',
            'description' => 'Membimbing mahasiswa dalam pemahaman materi perkuliahan dan praktikum, membantu proses evaluasi tugas dan penugasan kode, serta mendukung terselenggaranya perkuliahan yang interaktif.',
            'tags'        => ['Teaching Assistance', 'Mentoring', 'Academic Support', 'Code Evaluation']
        ]
    ],

    // -------------------------------------------------------------
    // 5. KEAHLIAN (Teknis & Non-Teknis)
    // -------------------------------------------------------------
    'skills' => [
        'technical' => [
            [
                'name'     => 'Basic statistics and math for machine learning',
                'level'    => 'Mahir',
                'category' => 'Machine Learning & Math'
            ],
            [
                'name'     => 'Object-Oriented Programming (OOP)',
                'level'    => 'Mahir',
                'category' => 'Software Engineering'
            ],
            [
                'name'     => 'Fuzzy Logic & Intelligent Systems',
                'level'    => 'Mahir',
                'category' => 'Artificial Intelligence'
            ],
            [
                'name'     => 'Statistical Modeling & Probability Theory',
                'level'    => 'Kompeten',
                'category' => 'Statistics'
            ],
            [
                'name'     => 'Linear Algebra & Calculus for ML',
                'level'    => 'Kompeten',
                'category' => 'Mathematics'
            ],
            [
                'name'     => 'Python & Scientific Computing',
                'level'    => 'Mahir',
                'category' => 'Data Science'
            ],
            [
                'name'     => 'PHP (8.x) & Relational Database (MySQL)',
                'level'    => 'Menengah',
                'category' => 'Web Systems'
            ],
            [
                'name'     => 'Git & Version Control Workflow',
                'level'    => 'Mahir',
                'category' => 'DevOps'
            ]
        ],
        'non_technical' => [
            [
                'name' => 'Analytical Thinking & Problem Solving',
                'desc' => 'Menganalisis permodelan logika dan matematika secara terstruktur untuk perumusan solusi komputasi yang efisien.'
            ],
            [
                'name' => 'Academic Mentoring & Asistensi Pembelajaran',
                'desc' => 'Mampu mentransfer pemahaman konsep teknis secara jelas, empatik, dan komunikatif kepada mahasiswa praktikan.'
            ],
            [
                'name' => 'Research Synthesis & Critical Review',
                'desc' => 'Menelaah artikel ilmiah secara metodologis dan menyarikan kontribusi kunci untuk pengembangan literatur.'
            ],
            [
                'name' => 'Manajemen Koordinasi & Kepanitiaan',
                'desc' => 'Berkoordinasi solid lintas divisi dalam kepanitiaan dengan kehandalan waktu dan orientasi deliverable.'
            ],
            [
                'name' => 'Kemauan Belajar Mandiri & Adaptabilitas',
                'desc' => 'Cepat beradaptasi dengan stack teknologi baru, tools permodelan cerdas, dan metodologi riset kontemporer.'
            ]
        ]
    ],

    // -------------------------------------------------------------
    // 6. PORTOFOLIO (PoultryDerby, Fuzzy Logic, Research Summary App)
    // -------------------------------------------------------------
    'portfolio' => [
        [
            'id'          => 'proj-poultry-derby',
            'title'       => 'PoultryDerby (OOP Based Game)',
            'category'    => 'Game Development',
            'icon_type'   => 'chicken',
            'description' => 'Game simulasi balapan unggas interaktif berbasis arsitektur Object-Oriented Programming (OOP) komprehensif, mengimplementasikan konsep inheritance, polymorphism, encapsulation, dan state machine simulation.',
            'image'       => 'assets/images/project-1.svg',
            'tech_stack'  => ['OOP Architecture', 'Polymorphism', 'Game Logic', 'State Machine'],
            'demo_url'    => '#',
            'repo_url'    => '#',
            'highlights'  => [
                'Penerapan hierarki class inheritance dengan abstract base class Poultry dan subclass entitas balapan unik.',
                'Polymorphic method invocation pada implementasi special ability tiap unggas selama simulasi tick balapan.',
                'Enkapsulasi atribut kecepatan, stamina, dan status kelelahan dalam kalkulasi penentu kemenangan race.'
            ]
        ],
        [
            'id'          => 'proj-fuzzy-anime',
            'title'       => 'Fuzzy Logic System for Predicting Anime',
            'category'    => 'Artificial Intelligence',
            'icon_type'   => 'brain',
            'description' => 'Sistem komputasi cerdas berbasis Logika Fuzzy (Fuzzy Inference System) untuk memprediksi rating dan tingkat rekomendasi anime berdasarkan evaluasi parameter linguistik multi-kriteria.',
            'image'       => 'assets/images/project-2.svg',
            'tech_stack'  => ['Fuzzy Logic', 'Mamdani Inference', 'Defuzzification', 'Decision Support'],
            'demo_url'    => '#',
            'repo_url'    => '#',
            'highlights'  => [
                'Fuzzifikasi input parameter: tempo narasi (pacing), kualitas animasi grafis, dan kedalaman penulisan karakter.',
                'Evaluasi aturan inferensi Mamdani IF-THEN menggunakan operator agregasi logika Max-Min.',
                'Defuzzifikasi Center of Gravity (Centroid) untuk konversi output fuzzy menjadi crisp score rating yang presisi.'
            ]
        ],
        [
            'id'          => 'proj-research-summary',
            'title'       => 'Research Summary App (On-Progress)',
            'category'    => 'NLP & Research Tool',
            'icon_type'   => 'research',
            'description' => 'Aplikasi asisten studi pustaka dan sintesis ilmiah yang sedang aktif dikembangkan untuk mengekstraksi, meringkas, dan memetakan kontribusi penting dari jurnal serta artikel penelitian akademik secara otomatis.',
            'image'       => 'assets/images/project-3.svg',
            'tech_stack'  => ['NLP Pipeline', 'Text Summarization', 'Research Synthesis', 'On-Progress'],
            'demo_url'    => '#',
            'repo_url'    => '#',
            'highlights'  => [
                'Status On-Progress: pengembangan parser dokumen PDF dan segmentasi hierarki bab literatur.',
                'Peringkasan multi-level: Executive TL;DR, metodologi permodelan, dan ringkasan kontribusi ilmiah utama.',
                'Fitur ekspor catatan sintesis terstruktur dalam format Markdown dan metadata kutipan BibTeX.'
            ]
        ]
    ],

    // -------------------------------------------------------------
    // 7. TAUTAN & RINGKASAN SHOUTBOX / APLIKASI BERSAMA (app/)
    // -------------------------------------------------------------
    'shared_app' => [
        'url'         => 'app/',
        'name'        => 'Shoutbox • Aplikasi Bersama Kelompok',
        'route'       => defined('MEMBER_ROUTE') ? MEMBER_ROUTE : 'm4',
        'description' => 'Aplikasi shoutbox sentral kelompok ManPro yang terhubung antar server anggota (m0..m4), mendukung basis data bersama kelompok_db, otentikasi terpadu, dan header partial served_by.php.',
        'status'      => 'Siap diintegrasikan / Repo Git Kelompok'
    ],

    // -------------------------------------------------------------
    // 8. KONTAK (Tautan Media Sosial & Email Resmi)
    // -------------------------------------------------------------
    'contact' => [
        'email'       => 'adirajasag@gmail.com',
        'socials'     => [
            [
                'name'   => 'Instagram',
                'url'    => 'https://instagram.com/adiragum',
                'icon'   => 'instagram',
                'handle' => '@adiragum'
            ],
            [
                'name'   => 'GitHub',
                'url'    => 'https://github.com/gumdir',
                'icon'   => 'github',
                'handle' => '@gumdir'
            ]
        ]
    ]
];

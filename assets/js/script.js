/**
 * Akbar Fawwaz Portfolio JavaScript
 * Features:
 * 1. Dark/Light Mode Toggle
 * 2. Bilingual Toggle (EN / ID)
 * 3. Portfolio Category Filtering
 * 4. Modal Project Detail Viewer
 * 5. Dynamic Typing Animation
 * 6. Live Shoutbox Widget Integration (Fetch & AJAX Post with validation)
 */

// Portfolio Projects Data based on GitHub & CV
const projectsData = [
    {
        id: 'tubes-aka',
        category: 'software',
        badge: 'Algorithm Analysis & Streamlit',
        githubUrl: 'https://github.com/superBar21/Tubes-AKA',
        color: 'linear-gradient(135deg, #0284c7, #38bdf8)',
        svg: `<svg viewBox="0 0 400 200" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="gAka" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0f172a"/>
                    <stop offset="100%" stop-color="#1e293b"/>
                </linearGradient>
            </defs>
            <rect width="100%" height="100%" fill="url(#gAka)"/>
            <polyline points="40,150 100,130 160,110 220,90 280,70 340,50" fill="none" stroke="#38bdf8" stroke-width="2.5" stroke-dasharray="4 2"/>
            <polyline points="40,160 100,155 160,140 220,115 280,75 340,20" fill="none" stroke="#f43f5e" stroke-width="2.5"/>
            <circle cx="280" cy="70" r="4" fill="#38bdf8"/>
            <circle cx="280" cy="75" r="4" fill="#f43f5e"/>
            <text x="200" y="35" fill="#38bdf8" font-family="monospace" font-size="11" text-anchor="middle">O(N) Iterative vs O(N) Recursive</text>
            <text x="200" y="185" fill="#94a3b8" font-family="monospace" font-size="11" text-anchor="middle">Python / Streamlit / Time Complexity Analysis</text>
        </svg>`,
        tech: ['Python', 'Streamlit', 'Algorithm Analysis', 'Iterative vs Recursive'],
        en: {
            title: 'Tubes-AKA: Iterative vs Recursive Salary Projection',
            shortDesc: 'Empirical runtime and time complexity comparison between iterative and recursive arithmetic progression algorithms built with Streamlit.',
            desc: 'Developed an interactive computational analysis platform evaluating the performance difference between iterative and recursive implementations of annual salary progression models. Analyzed CPU execution times, recursion stack behavior, and arithmetic series convergence across varied input sizes using interactive data visualizations in Streamlit.',
            features: [
                'Comparative benchmark of iterative vs recursive algorithmic complexity',
                'Empirical runtime execution tracking across variable iteration depths',
                'Interactive dashboard powered by Streamlit for instant visualization',
                'Direct GitHub codebase open-source repository available'
            ]
        },
        id_lang: {
            title: 'Tubes-AKA: Perbandingan Algoritma Kenaikan Gaji',
            shortDesc: 'Analisis empiris efisiensi waktu komputasi algoritma iteratif vs rekursif berbasis deret aritmatika dengan UI Streamlit.',
            desc: 'Membangun aplikasi analisis algoritma interaktif untuk membandingkan performa antara metode iteratif dan rekursif dalam menghitung proyeksi kenaikan gaji tahunan menggunakan formula deret aritmatika. Dilengkapi visualisasi grafik waktu eksekusi CPU dan analisis overhead rekursi pada platform Streamlit.',
            features: [
                'Perbandingan kompleksitas waktu algoritma iteratif dan rekursif',
                'Pengukuran runtime empiris pada berbagai skala ukuran masukan',
                'Antarmuka visualisasi data interaktif menggunakan Streamlit',
                'Repositori kode terbuka yang dapat diakses langsung di GitHub'
            ]
        }
    },
    {
        id: 'crypto-bar',
        category: 'software',
        badge: 'Golang Asset Management',
        githubUrl: 'https://github.com/superBar21/Bar',
        color: 'linear-gradient(135deg, #00add8, #1e293b)',
        svg: `<svg viewBox="0 0 400 200" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="gGo" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0b1924"/>
                    <stop offset="100%" stop-color="#122d42"/>
                </linearGradient>
            </defs>
            <rect width="100%" height="100%" fill="url(#gGo)"/>
            <polygon points="100,60 160,60 180,100 120,100" fill="#00add8" opacity="0.8"/>
            <polygon points="130,105 190,105 210,145 150,145" fill="#00add8" opacity="0.6"/>
            <circle cx="280" cy="100" r="35" fill="none" stroke="#22d3ee" stroke-width="2"/>
            <text x="280" y="105" fill="#22d3ee" font-family="monospace" font-size="12" text-anchor="middle">GO-STRUCT</text>
            <text x="200" y="180" fill="#cbd5e1" font-family="monospace" font-size="11" text-anchor="middle">Golang / In-Memory Crypto Ledger / Transaction Engine</text>
        </svg>`,
        tech: ['Go (Golang)', 'Data Structures', 'In-Memory Ledger', 'Algorithms'],
        en: {
            title: 'Bar: Cryptocurrency Ledger & Asset Engine',
            shortDesc: 'High-performance Go console engine managing cryptocurrency listings, user portfolio ledgers, and transaction histories.',
            desc: 'Engineered a modular command-line application in Go implementing custom structured data types for crypto market feeds, multi-user asset holdings, and audit-ready transaction ledgers. Features secure key-validation routines, in-memory array manipulation, and real-time portfolio balance computations.',
            features: [
                'Engineered in Go utilizing structured arrays (arrAsetK, arrAsetP, arrTransaksi)',
                'Simulated cryptocurrency order execution with automatic transaction journaling',
                'Built-in security access verification routines and input sanity parsing',
                'Clean terminal user interface for seamless asset tracking'
            ]
        },
        id_lang: {
            title: 'Bar: Mesin Portofolio & Ledger Kripto (Go)',
            shortDesc: 'Aplikasi konsol Go berkinerja tinggi untuk manajemen aset kripto, pembukuan saldo pengguna, dan riwayat transaksi.',
            desc: 'Mengembangkan aplikasi berbasis Go dengan struktur data modular untuk mengelola data pasar kripto, kepemilikan aset pengguna, dan pencatatan riwayat transaksi secara real-time. Memiliki mekanisme validasi kunci, manipulasi array in-memory, serta kalkulasi nilai portofolio instan.',
            features: [
                'Dikembangkan dengan Go menggunakan struct dan array teroptimasi',
                'Pencatatan mutasi transaksi aset dan pembaruan saldo secara konsisten',
                'Mekanisme validasi kunci autentikasi dan parsing masukan pengguna',
                'Navigasi CLI interaktif untuk pelacakan aset digital secara efisien'
            ]
        }
    },
    {
        id: 'pentest-assessment',
        category: 'security',
        badge: 'Merdeka Siber Lab Exam',
        githubUrl: 'https://github.com/superBar21',
        color: 'linear-gradient(135deg, #b91c1c, #849688)',
        svg: `<svg viewBox="0 0 400 200" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="g1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#14191a"/>
                    <stop offset="100%" stop-color="#1f2829"/>
                </linearGradient>
            </defs>
            <rect width="100%" height="100%" fill="url(#g1)"/>
            <circle cx="200" cy="100" r="60" fill="none" stroke="#b91c1c" stroke-width="2" stroke-dasharray="6 4"/>
            <path d="M170 100 L195 125 L235 80" fill="none" stroke="#849688" stroke-width="4" stroke-linecap="round"/>
            <text x="200" y="180" fill="#cbd5d1" font-family="monospace" font-size="12" text-anchor="middle">OWASP TOP 10 / RCE / SQLi</text>
        </svg>`,
        tech: ['Burp Suite', 'SQLMap', 'OWASP Top 10', 'CVSS 3.1', 'RCE Exploit'],
        en: {
            title: 'Web App Pentesting & Vulnerability Assessment',
            shortDesc: 'Comprehensive vulnerability audit uncovering 12+ security flaws including RCE, SQLi, and OTP bypass with 100% flag capture.',
            desc: 'Executed penetration testing and security assessment across simulated CTF environments and target web applications. Successfully exploited critical security flaws: Unrestricted File Upload leading to Remote Code Execution (RCE), SQL Injections via SQLMap, and Broken Authentication (OTP bypass). Performed deep analysis of Broken Access Controls (IDOR) and business logic flaws.',
            features: [
                '12+ documented security vulnerabilities across simulated environments',
                '100% flag capture rate in practical CTF lab exams',
                'Exploited Critical RCE via malicious multipart payload bypass',
                'Demonstrated vertical privilege escalation via IDOR parameters',
                'Authored actionable remediation reports based on CWE standards & CVSS 3.1'
            ]
        },
        id_lang: {
            title: 'Pentesting Aplikasi Web & Penilaian Kerentanan',
            shortDesc: 'Audit kerentanan mendalam menemukan 12+ celah keamanan (RCE, SQLi, OTP bypass) dengan flag capture 100%.',
            desc: 'Melakukan uji penetrasi dan asesmen keamanan pada lingkungan simulasi CTF dan aplikasi web sasaran. Berhasil mengeksploitasi celah kritis: Unrestricted File Upload untuk eksekusi kode jarak jauh (RCE), SQL Injection menggunakan SQLMap, serta Broken Authentication (OTP bypass). Menganalisis kelemahan Broken Access Controls (IDOR) dan business logic.',
            features: [
                'Menemukan dan mendokumentasikan 12+ kerentanan keamanan web',
                'Mencapai 100% flag capture pada ujian lab CTF',
                'Eksploitasi RCE kritis melalui bypass filter berkas upload',
                'Mendemonstrasikan eskalasi hak akses menggunakan manipulasi IDOR',
                'Menyusun laporan remediasi komprehensif berstandar CWE & CVSS 3.1'
            ]
        }
    },
    {
        id: 'network-segmentation',
        category: 'network',
        badge: 'Merdeka Siber Lab',
        githubUrl: 'https://github.com/superBar21',
        color: 'linear-gradient(135deg, #849688, #4b5853)',
        svg: `<svg viewBox="0 0 400 200" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="g2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#14191a"/>
                    <stop offset="100%" stop-color="#1f2829"/>
                </linearGradient>
            </defs>
            <rect width="100%" height="100%" fill="url(#g2)"/>
            <rect x="70" y="80" width="50" height="40" rx="4" fill="#192022" stroke="#849688"/>
            <rect x="280" y="80" width="50" height="40" rx="4" fill="#b91c1c"/>
            <circle cx="200" cy="100" r="28" fill="#192022" stroke="#cbd5d1" stroke-width="2"/>
            <line x1="120" y1="100" x2="172" y2="100" stroke="#8a9a92" stroke-width="2" stroke-dasharray="4"/>
            <line x1="228" y1="100" x2="280" y2="100" stroke="#8a9a92" stroke-width="2" stroke-dasharray="4"/>
            <text x="200" y="104" fill="#ffffff" font-family="monospace" font-size="10" text-anchor="middle">ROUTER</text>
            <text x="95" y="104" fill="#849688" font-family="monospace" font-size="9" text-anchor="middle">FIN</text>
            <text x="305" y="104" fill="#b91c1c" font-family="monospace" font-size="9" text-anchor="middle">SEC</text>
            <text x="200" y="165" fill="#8a9a92" font-family="monospace" font-size="11" text-anchor="middle">VLAN 802.1Q / Router-on-a-Stick / ACL</text>
        </svg>`,
        tech: ['Cisco Packet Tracer', '802.1Q', 'Inter-VLAN', 'ACL L3', 'DNS & HTTP'],
        en: {
            title: 'Network Architecture & Security Segmentation Simulation',
            shortDesc: 'Enterprise network segmentation deploying Router-on-a-Stick, sub-interfaces 802.1Q, and Layer 3 ACLs.',
            desc: 'Designed and simulated enterprise-grade network topologies with strict security isolation between Finance and IT Security subnets. Implemented Router-on-a-Stick inter-VLAN routing and 802.1Q trunk encapsulation. Configured Layer 3 Access Control Lists (ACLs) to filter ICMP probing while guaranteeing HTTP/HTTPS and DNS service availability.',
            features: [
                'Configured Router-on-a-Stick with multi-VLAN segmentation',
                'Strict Layer 3 ACLs mitigating network reconnaissance and unauthorized ping sweeps',
                'Simulated enterprise core services: static IP routing, DNS, and internal web servers',
                'Tested defense resilience against rogue DHCP and internal sniffing'
            ]
        },
        id_lang: {
            title: 'Simulasi Arsitektur Jaringan & Segmentasi Keamanan',
            shortDesc: 'Segmentasi jaringan enterprise menerapkan Router-on-a-Stick, sub-interface 802.1Q, dan ACL Layer 3.',
            desc: 'Merancang dan mengonfigurasi topologi jaringan enterprise dengan isolasi keamanan ketat antar departemen (Keuangan dan IT Security). Mengimplementasikan Router-on-a-Stick dan enkapsulasi 802.1Q trunking. Menerapkan ACL Layer 3 untuk menyaring traffic ICMP pengintaian tanpa mengganggu layanan web dan DNS.',
            features: [
                'Konfigurasi Router-on-a-Stick dengan isolasi departemen multi-VLAN',
                'Penerapan Access Control List (ACL) L3 memitigasi reconnaissance ancaman internal',
                'Konfigurasi layanan jaringan: static IP, sub-interfaces 802.1Q, serta DNS internal',
                'Uji keandalan simulasi menghadapi serangan sniffing antar-subnet'
            ]
        }
    }
];

// i18n Translations
const i18n = {
    en: {
        'nav.about': 'About',
        'nav.skills': 'Proficiencies',
        'nav.projects': 'Projects',
        'nav.shoutbox': 'Shoutbox App',
        'nav.contact': 'Contact',
        'hero.tag': 'CYBERSECURITY & OFFENSIVE SECURITY SPECIALIST',
        'hero.bio': 'Undergraduate Informatics student at Telkom University specializing in offensive security, penetration testing, and digital investigations. Focused on defending modern digital infrastructures.',
        'hero.cta_projects': 'View Technical Assessments',
        'hero.cta_shoutbox': 'Open Live Shoutbox',
        'about.headline': 'Defensive Foundations Built on Offensive Insight',
        'about.bio': 'Possesses practical foundations in penetration testing, network security, and vulnerability assessment, reinforced by training from Merdeka Siber. Adept at system analysis, digital investigations, and hands-on simulation environments. Committed to advancing academic research and practical defense strategies through structured technical assessments.',
        'edu.title': 'Education & Certs',
        'edu.univ': 'Telkom University Bandung',
        'edu.degree': 'Bachelor of Informatics (S1)',
        'edu.school': 'SMA Negeri 3 Samarinda',
        'edu.cert1': 'Merdeka Siber - Cyber Security Bootcamp (2026)',
        'edu.cert2': 'TryHackMe - Pre Security Certificate (2026)',
        'stats.vulnerabilities': 'Vulnerabilities Disclosed',
        'stats.ctf': 'Flag Capture Rate',
        'stats.gpa': 'Cumulative GPA',
        'shoutbox.title': 'Distributed Shoutbox Application',
        'shoutbox.desc': 'Embedded live node connecting this personal page to the shared team application deployed at app/ (Node Route: m2).',
        'shoutbox.btn_full': 'Launch Full App',
        'contact.title': "Let's Connect & Secure",
        'contact.desc': 'Interested in collaborating on cybersecurity assessments, offensive research, or cloud computing architectures? Reach out through verified social channels.',
        'contact.safe_notice': 'Public directory policy: In compliance with assignment privacy standards, direct personal phone numbers and home addresses are intentionally omitted.'
    },
    id: {
        'nav.about': 'Tentang',
        'nav.skills': 'Keahlian',
        'nav.projects': 'Portofolio',
        'nav.shoutbox': 'Aplikasi Shoutbox',
        'nav.contact': 'Kontak',
        'hero.tag': 'SPESIALIS KEAMANAN SIBER & OFFENSIVE SECURITY',
        'hero.bio': 'Mahasiswa S1 Informatika Telkom University dengan fokus pada offensive security, uji penetrasi, dan investigasi digital. Berkomitmen melindungi ekosistem digital modern.',
        'hero.cta_projects': 'Lihat Asesmen Teknis',
        'hero.cta_shoutbox': 'Buka Shoutbox Bersama',
        'about.headline': 'Fondasi Pertahanan Berbasis Pemahaman Ofensif',
        'about.bio': 'Memiliki pemahaman praktis dalam penetration testing, keamanan jaringan, serta asesmen kerentanan yang diperkuat pelatihan Merdeka Siber. Menguasai analisis sistem, investigasi digital, dan lingkungan simulasi lab. Berkomitmen memajukan strategi pertahanan praktis melalui penilaian teknis terstruktur.',
        'edu.title': 'Pendidikan & Sertifikasi',
        'edu.univ': 'Telkom University Bandung',
        'edu.degree': 'S1 Informatika',
        'edu.school': 'SMA Negeri 3 Samarinda',
        'edu.cert1': 'Merdeka Siber - Cyber Security Bootcamp (2026)',
        'edu.cert2': 'TryHackMe - Pre Security Certificate (2026)',
        'stats.vulnerabilities': 'Kerentanan Terdokumentasi',
        'stats.ctf': 'Tingkat Flag Capture',
        'stats.gpa': 'Indeks Prestasi Kumulatif',
        'shoutbox.title': 'Aplikasi Bersama: Shoutbox',
        'shoutbox.desc': 'Widget node tersemat yang menghubungkan personal page ini dengan aplikasi kelompok di app/ (Node Route: m2).',
        'shoutbox.btn_full': 'Buka Aplikasi Penuh',
        'contact.title': 'Mari Terhubung',
        'contact.desc': 'Tertarik berdiskusi seputar asesmen keamanan siber, riset ancaman, atau arsitektur komputasi awan? Silakan hubungi saya melalui saluran resmi di bawah ini.',
        'contact.safe_notice': 'Kebijakan direktori publik: Sesuai pedoman tugas, nomor telepon pribadi dan alamat rumah sengaja tidak dicantumkan untuk menjaga privasi publik.'
    }
};

let currentLang = 'en';
let currentCategory = 'all';

// Typing Animation
const roleWords = {
    en: ['Offensive Security Specialist', 'Penetration Tester', 'Network Security Analyst', 'Informatics Student'],
    id: ['Spesialis Offensive Security', 'Penetration Tester', 'Analis Keamanan Jaringan', 'Mahasiswa Informatika']
};

let wordIndex = 0;
let charIndex = 0;
let isDeleting = false;
let typeTimer = null;

function typeRole() {
    const roleEl = document.getElementById('role-text');
    if (!roleEl) return;

    const list = roleWords[currentLang];
    const currentWord = list[wordIndex % list.length];

    if (isDeleting) {
        roleEl.textContent = currentWord.substring(0, charIndex - 1);
        charIndex--;
    } else {
        roleEl.textContent = currentWord.substring(0, charIndex + 1);
        charIndex++;
    }

    let speed = isDeleting ? 40 : 80;

    if (!isDeleting && charIndex === currentWord.length) {
        speed = 1800;
        isDeleting = true;
    } else if (isDeleting && charIndex === 0) {
        isDeleting = false;
        wordIndex++;
        speed = 400;
    }

    clearTimeout(typeTimer);
    typeTimer = setTimeout(typeRole, speed);
}

// Language Switcher
function setLanguage(lang) {
    currentLang = lang;
    const texts = i18n[lang];

    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (texts[key]) {
            el.textContent = texts[key];
        }
    });

    document.querySelectorAll('.lang-toggle').forEach(btn => {
        const spans = btn.querySelectorAll('span');
        if (spans.length >= 2) {
            spans[0].classList.toggle('active', lang === 'en');
            spans[1].classList.toggle('active', lang === 'id');
        }
    });

    // Reset typing
    charIndex = 0;
    isDeleting = false;
    typeRole();

    // Re-render projects
    renderProjects();
}

// Dark / Light Theme
function toggleTheme() {
    const body = document.body;
    body.classList.toggle('light-mode');
    const isLight = body.classList.contains('light-mode');
    localStorage.setItem('akbar_portfolio_theme', isLight ? 'light' : 'dark');
    updateThemeIcon(isLight);
}

function updateThemeIcon(isLight) {
    const iconSpan = document.getElementById('theme-icon');
    if (iconSpan) {
        iconSpan.textContent = isLight ? '☀️' : '🌙';
    }
}

// Render Projects Cards
function renderProjects() {
    const container = document.getElementById('projects-container');
    if (!container) return;
    container.innerHTML = '';

    const filtered = currentCategory === 'all'
        ? projectsData
        : projectsData.filter(p => p.category === currentCategory);

    filtered.forEach(project => {
        const pLang = currentLang === 'en' ? project.en : project.id_lang;
        const card = document.createElement('div');
        card.className = 'project-card reveal visible';
        card.onclick = () => openModal(project);

        card.innerHTML = `
            <div class="project-accent-strip" style="background: ${project.color}"></div>
            <div class="project-image-box">
                ${project.svg}
            </div>
            <div class="project-card-content">
                <div>
                    <div class="project-header">
                        <h3 class="project-name">${pLang.title}</h3>
                        <span class="project-badge">${project.badge}</span>
                    </div>
                    <p class="project-desc">${pLang.shortDesc}</p>
                </div>
                <div class="project-tech">
                    ${project.tech.map(t => `<span class="tech-tag">${t}</span>`).join('')}
                </div>
            </div>
        `;
        container.appendChild(card);
    });
}

// Modal Logic
const modal = document.getElementById('project-modal');
const modalBody = document.getElementById('modal-body');
const modalClose = document.getElementById('modal-close');

function openModal(project) {
    if (!modal || !modalBody) return;
    const pLang = currentLang === 'en' ? project.en : project.id_lang;

    modalBody.innerHTML = `
        <div class="modal-header">
            <span class="modal-badge">${project.badge} &middot; ${project.category.toUpperCase()}</span>
            <h2 class="modal-title">${pLang.title}</h2>
            <div class="modal-links">
                <a href="${project.githubUrl || 'https://github.com/superbar21'}" target="_blank" rel="noopener noreferrer" class="modal-link">GitHub Repository &nearr;</a>
                <a href="#shoutbox-preview" onclick="closeModal()" class="modal-link">Test Live Shoutbox &nearr;</a>
            </div>
        </div>
        <p class="modal-desc">${pLang.desc}</p>
        <h4 class="modal-features-title">${currentLang === 'en' ? 'Core Assessments & Highlights' : 'Sorotan Asesmen & Implementasi'}</h4>
        <ul class="modal-features">
            ${pLang.features.map(f => `<li>${f}</li>`).join('')}
        </ul>
        <div class="project-tech" style="margin-bottom: 1.5rem;">
            ${project.tech.map(t => `<span class="tech-tag">${t}</span>`).join('')}
        </div>
        <div class="modal-gallery">
            ${project.svg}
        </div>
    `;

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    if (!modal) return;
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

// Shoutbox Embed Live Polling & Submission
const shoutStream = document.getElementById('embed-shouts-stream');
const shoutForm = document.getElementById('embed-shout-form');
let pollInterval = null;

function escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

async function fetchLiveShouts() {
    if (!shoutStream) return;
    try {
        const res = await fetch('app/index.php?action=fetch&limit=15', { cache: 'no-store' });
        if (!res.ok) throw new Error('Network error');
        const data = await res.json();

        if (data.ok && Array.isArray(data.items)) {
            if (data.items.length === 0) {
                shoutStream.innerHTML = `<div style="text-align: center; color: var(--c-text-dim); padding: 2rem; font-family: var(--f-mono); font-size: 0.85rem;">Belum ada pesan. Jadilah yang pertama mengirim shout!</div>`;
                return;
            }

            shoutStream.innerHTML = data.items.map(item => `
                <div class="embed-shout-item">
                    <div class="embed-shout-header">
                        <span class="embed-shout-name">${escapeHtml(item.nama)}</span>
                        <span class="embed-shout-route">${escapeHtml(item.route_id || 'm2')}</span>
                    </div>
                    <div class="embed-shout-msg">${escapeHtml(item.pesan)}</div>
                    <div class="embed-shout-time">${escapeHtml(item.created_at || '')}</div>
                </div>
            `).join('');

            const liveRouteEl = document.getElementById('live-node-route');
            if (liveRouteEl && data.served_by && data.served_by.route_id) {
                liveRouteEl.textContent = `[Served: ${data.served_by.route_id} @ ${data.served_by.time}]`;
            }
        }
    } catch (err) {
        // Fallback display if database isn't imported yet
        shoutStream.innerHTML = `
            <div style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); padding: 1rem; border-radius: 6px; font-family: var(--f-mono); font-size: 0.8rem; color: var(--c-amber);">
                <strong>Status Database:</strong> Belum terhubung atau skema belum diimpor ke MySQL/MariaDB.<br>
                Silakan impor <code>app/sql/schema.sql</code> di phpMyAdmin.
            </div>
        `;
    }
}

// Form Submission with Client-Side Validation
if (shoutForm) {
    shoutForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const namaInput = document.getElementById('embed-nama');
        const pesanInput = document.getElementById('embed-pesan');
        const msgStatus = document.getElementById('embed-status-msg');

        const nama = namaInput ? namaInput.value.trim() : '';
        const pesan = pesanInput ? pesanInput.value.trim() : '';

        // Validation
        if (!nama || nama.length < 2 || nama.length > 100) {
            showFormStatus('Nama harus diisi (2 - 100 karakter).', 'error');
            return;
        }

        if (!pesan || pesan.length < 1 || pesan.length > 500) {
            showFormStatus('Pesan tidak boleh kosong (maks 500 karakter).', 'error');
            return;
        }

        try {
            showFormStatus('Mengirim shout...', 'loading');
            const res = await fetch('app/index.php?action=post', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ nama, pesan })
            });

            const result = await res.json();
            if (result.ok) {
                showFormStatus('Pesan berhasil terkirim!', 'success');
                if (pesanInput) pesanInput.value = '';
                fetchLiveShouts();
            } else {
                showFormStatus(result.error || 'Gagal mengirim pesan.', 'error');
            }
        } catch (err) {
            showFormStatus('Terjadi kesalahan koneksi atau database belum siap.', 'error');
        }
    });
}

function showFormStatus(text, type) {
    const el = document.getElementById('embed-status-msg');
    if (!el) return;
    el.textContent = text;
    el.style.display = 'block';
    el.style.color = type === 'success' ? '#10b981' : (type === 'loading' ? '#06b6d4' : '#f43f5e');
    setTimeout(() => {
        if (type !== 'loading') {
            el.style.display = 'none';
        }
    }, 4500);
}

// Initialization
document.addEventListener('DOMContentLoaded', () => {
    // Current year
    const yr = document.getElementById('current-year');
    if (yr) yr.textContent = new Date().getFullYear();

    // Theme check
    const savedTheme = localStorage.getItem('akbar_portfolio_theme');
    if (savedTheme === 'light') {
        document.body.classList.add('light-mode');
        updateThemeIcon(true);
    }

    // Theme toggle btn
    const themeBtn = document.getElementById('theme-toggle');
    if (themeBtn) themeBtn.addEventListener('click', toggleTheme);

    // Lang toggle btn
    const langBtn = document.getElementById('lang-toggle');
    if (langBtn) langBtn.addEventListener('click', () => setLanguage(currentLang === 'en' ? 'id' : 'en'));

    const mobileLangBtn = document.getElementById('mobile-lang-toggle');
    if (mobileLangBtn) mobileLangBtn.addEventListener('click', () => setLanguage(currentLang === 'en' ? 'id' : 'en'));

    // Category Filter Buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentCategory = btn.getAttribute('data-filter') || 'all';
            renderProjects();
        });
    });

    // Modal close listeners
    if (modalClose) modalClose.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal || e.target.classList.contains('modal-backdrop')) {
                closeModal();
            }
        });
    }

    // Mobile Hamburger
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobile-menu');
    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            mobileMenu.classList.toggle('open');
            document.body.style.overflow = mobileMenu.classList.contains('open') ? 'hidden' : '';
        });

        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                mobileMenu.classList.remove('open');
                document.body.style.overflow = '';
            });
        });
    }

    // Scroll Reveal Observer
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    // Initial render
    setLanguage('en');
    fetchLiveShouts();

    // Start Polling every 4 seconds
    pollInterval = setInterval(fetchLiveShouts, 4000);
});

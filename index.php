<?php
/**
 * index.php - Personal Page Akbar Fawwaz (NIM: 103012400032, Route: m2)
 * Tugas 1 Pra-UTS Cloud Computing
 * 
 * Ketentuan:
 * 1. Memuat identity.php dan partials/served_by.php
 * 2. HTML Semantik (header, nav, main, section, footer) & CSS terpisah responsif
 * 3. Minimal 2 interaksi JavaScript (Dark/Light mode, Bilingual EN/ID, Project modal, Live shoutbox polling)
 * 4. Konten minimum: Profil (nama, NIM, avatar, deskripsi), Pendidikan & Pengalaman, Keahlian, Portofolio (min 3 proyek), Kontak tanpa no telp pribadi
 * 5. Tautan ke app/ serta embed/ringkasan shoutbox di halaman utama
 */

declare(strict_types=1);

// 1. Muat Identitas Lokal
$identityCandidates = [
    __DIR__ . '/identity.php',
    dirname(__DIR__) . '/identity.php',
];
foreach ($identityCandidates as $file) {
    if (is_file($file)) {
        require_once $file;
        break;
    }
}

if (!defined('MEMBER_ROUTE')) define('MEMBER_ROUTE', 'm2');
if (!defined('MEMBER_NAMA'))  define('MEMBER_NAMA', 'Akbar Fawwaz');
if (!defined('MEMBER_NIM'))   define('MEMBER_NIM', '103012400032');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(MEMBER_NAMA, ENT_QUOTES, 'UTF-8') ?> | Cybersecurity & Offensive Security Portfolio</title>
    
    <!-- Google Fonts: Syne & JetBrains Mono for a distinctive Cyber Tactical Look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@700;800;900&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Tactical Grid Lines Overlay (Beda dari Paper Noise biasa) -->
    <div class="tactical-grid-bg"></div>

    <!-- Banner Wajib: "Anda dilayani oleh laman <nama> (<NIM>)" -->
    <?php
    $servedByCandidate = __DIR__ . '/app/partials/served_by.php';
    if (is_file($servedByCandidate)) {
        include_once $servedByCandidate;
    }
    ?>

    <!-- Header & Navigation -->
    <header class="navbar" id="navbar">
        <div class="nav-container">
            <a href="#" class="logo">
                <span>AF.</span>
                <span class="logo-badge"><?= htmlspecialchars(MEMBER_ROUTE, ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            
            <div class="nav-links">
                <nav class="nav-separators" aria-label="Main Navigation">
                    <a href="#about" data-i18n="nav.about">About</a>
                    <span class="sep"></span>
                    <a href="#skills" data-i18n="nav.skills">Proficiencies</a>
                    <span class="sep"></span>
                    <a href="#projects" data-i18n="nav.projects">Projects</a>
                    <span class="sep"></span>
                    <a href="#shoutbox-preview" data-i18n="nav.shoutbox">Shoutbox</a>
                    <span class="sep"></span>
                    <a href="#contact" data-i18n="nav.contact">Contact</a>
                    <span class="sep"></span>
                    <a href="app/index.php" class="nav-cta" title="Buka aplikasi bersama kelompok">App &rarr;</a>
                </nav>
                
                <div class="tool-buttons">
                    <button id="theme-toggle" class="icon-btn" aria-label="Toggle Dark/Light Mode" title="Ganti Mode Gelap / Terang">
                        <span id="theme-icon">🌙</span>
                    </button>
                    <button id="lang-toggle" class="lang-toggle" aria-label="Toggle Language">
                        <span class="active">EN</span> / <span>ID</span>
                    </button>
                </div>
            </div>

            <button class="hamburger" id="hamburger" aria-label="Menu Mobile">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Mobile Drawer Menu -->
    <div class="mobile-menu" id="mobile-menu">
        <a href="#about" data-i18n="nav.about">About</a>
        <a href="#skills" data-i18n="nav.skills">Proficiencies</a>
        <a href="#projects" data-i18n="nav.projects">Projects</a>
        <a href="#shoutbox-preview" data-i18n="nav.shoutbox">Shoutbox</a>
        <a href="#contact" data-i18n="nav.contact">Contact</a>
        <a href="app/index.php" style="color: var(--c-accent);">Buka App Bersama &rarr;</a>
        <button id="mobile-lang-toggle" class="lang-toggle" style="margin-top: 1rem;">
            <span class="active">EN</span> / <span>ID</span>
        </button>
    </div>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <div class="hero-grid">
                <div class="hero-content reveal">
                    <p class="hero-label">
                        <span class="status-marker"></span>
                        <span data-i18n="hero.tag">CYBERSECURITY & OFFENSIVE SECURITY SPECIALIST</span>
                    </p>
                    <h1 class="hero-title"><?= htmlspecialchars(MEMBER_NAMA, ENT_QUOTES, 'UTF-8') ?></h1>
                    
                    <div class="hero-role-container">
                        <span class="role-prefix">&mdash;</span>
                        <span id="role-text" class="role-text">Offensive Security Specialist</span><span class="cursor">|</span>
                    </div>

                    <p class="hero-bio" data-i18n="hero.bio">
                        Undergraduate Informatics student at Telkom University specializing in offensive security, penetration testing, and digital investigations. Focused on defending modern digital infrastructures.
                    </p>

                    <div class="hero-actions">
                        <a href="#projects" class="btn-primary" data-i18n="hero.cta_projects">View Technical Assessments</a>
                        <a href="#shoutbox-preview" class="btn-secondary" data-i18n="hero.cta_shoutbox">Open Live Shoutbox</a>
                    </div>
                </div>

                <div class="hero-avatar-side reveal">
                    <div class="hero-avatar-card">
                        <div class="avatar-wrapper">
                            <?php
                            $profileCandidates = [
                                'assets/img/profile.jpg',
                                'assets/img/profile.jpeg',
                                'assets/img/profile.png',
                                'assets/img/profile.webp',
                            ];
                            $avatarFound = null;
                            foreach ($profileCandidates as $candidate) {
                                if (is_file(__DIR__ . '/' . $candidate)) {
                                    $avatarFound = $candidate;
                                    break;
                                }
                            }
                            ?>
                            <?php if ($avatarFound): ?>
                                <img src="<?= htmlspecialchars($avatarFound, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars(MEMBER_NAMA, ENT_QUOTES, 'UTF-8') ?>" class="avatar-img">
                            <?php else: ?>
                                <div class="avatar-inner">AF</div>
                            <?php endif; ?>
                        </div>
                        <div class="avatar-meta">
                            <h2 class="avatar-name"><?= htmlspecialchars(MEMBER_NAMA, ENT_QUOTES, 'UTF-8') ?></h2>
                            <p class="avatar-nim">NIM: <?= htmlspecialchars(MEMBER_NIM, ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="status-pill">
                                <span class="status-dot"></span>
                                <span>Security Operative &middot; Node <?= htmlspecialchars(MEMBER_ROUTE, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <div class="system-specs-mini">
                                <div class="spec-row"><span>STATUS:</span><strong style="color:var(--c-accent)">ONLINE / ARMED</strong></div>
                                <div class="spec-row"><span>SYS_ID:</span><strong>AF-SEC-103012400032</strong></div>
                                <div class="spec-row"><span>CLEARANCE:</span><strong style="color:var(--c-secondary)">LEVEL 3 [OFFENSIVE]</strong></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="about section">
            <div class="section-divider"></div>
            <div class="section-header reveal">
                <span class="section-badge-code">SYS_SECT_01</span>
                <h2 class="section-label">OPERATIONAL BACKGROUND &middot; <span data-i18n="nav.about">ABOUT</span></h2>
            </div>

            <div class="about-grid reveal">
                <div class="about-main">
                    <h3 class="about-headline" data-i18n="about.headline">Defensive Foundations Built on Offensive Insight</h3>
                    <p class="about-bio" data-i18n="about.bio">
                        Possesses practical foundations in penetration testing, network security, and vulnerability assessment, reinforced by training from Merdeka Siber. Adept at system analysis, digital investigations, and hands-on simulation environments. Committed to advancing academic research and practical defense strategies through structured technical assessments.
                    </p>

                    <div class="about-highlights">
                        <div class="highlight-box">
                            <div class="highlight-title">Focus Domain</div>
                            <div class="highlight-val">Cyber Security & Artificial Intelligence</div>
                        </div>
                        <div class="highlight-box">
                            <div class="highlight-title">Methodologies</div>
                            <div class="highlight-val">OWASP Top 10, CWE Standards, CVSS 3.1</div>
                        </div>
                    </div>
                </div>

                <div class="about-sidebar">
                    <div class="sidebar-block">
                        <h4 class="sidebar-title" data-i18n="edu.title">Education & Certs</h4>
                        <ul class="sidebar-list">
                            <li>
                                <strong>Telkom University</strong> (2024 &mdash; Present)<br>
                                <span data-i18n="edu.degree">Bachelor of Informatics (S1)</span>
                            </li>
                            <li>
                                <strong>SMA Negeri 3 Samarinda</strong> (2021 &mdash; 2024)<br>
                                High School Diploma
                            </li>
                            <li style="margin-top: 0.75rem; border-top: 1px dashed var(--c-border); padding-top: 0.75rem;">
                                <span class="cert-dot"></span> <strong data-i18n="edu.cert1">Merdeka Siber - Cyber Security Bootcamp (2026)</strong>
                            </li>
                            <li>
                                <span class="cert-dot"></span> <strong data-i18n="edu.cert2">TryHackMe - Pre Security Certificate (2026)</strong>
                            </li>
                        </ul>
                    </div>

                    <div class="sidebar-block">
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-num">12+</div>
                                <div class="stat-desc" data-i18n="stats.vulnerabilities">Vulnerabilities Disclosed</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-num">100%</div>
                                <div class="stat-desc" data-i18n="stats.ctf">Flag Capture Rate</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-num">2024</div>
                                <div class="stat-desc" data-i18n="stats.cohort">Undergraduate Cohort</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Technical Proficiencies Section -->
        <section id="skills" class="skills section">
            <div class="section-divider"></div>
            <div class="section-header reveal">
                <span class="section-badge-code">SYS_SECT_02</span>
                <h2 class="section-label">TACTICAL CAPABILITIES &middot; <span data-i18n="nav.skills">PROFICIENCIES</span></h2>
            </div>

            <div class="skills-grid reveal">
                <!-- Card 1 -->
                <div class="skill-card">
                    <div class="skill-card-header">
                        <span class="skill-icon-badge">SEC</span>
                        <h3 class="skill-category-title">Security Assessment</h3>
                    </div>
                    <div class="skill-tags">
                        <span class="tag accent">Web App Pentesting</span>
                        <span class="tag accent">OWASP Top 10</span>
                        <span class="tag">IDOR</span>
                        <span class="tag">SQL Injection</span>
                        <span class="tag">Logic Flaws</span>
                        <span class="tag">CVSS 3.1 Scoring</span>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="skill-card">
                    <div class="skill-card-header">
                        <span class="skill-icon-badge">NET</span>
                        <h3 class="skill-category-title">Security & Network Tools</h3>
                    </div>
                    <div class="skill-tags">
                        <span class="tag accent">Burp Suite</span>
                        <span class="tag accent">Wireshark</span>
                        <span class="tag">Nmap</span>
                        <span class="tag">SQLMap</span>
                        <span class="tag">Cisco Packet Tracer</span>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="skill-card">
                    <div class="skill-card-header">
                        <span class="skill-icon-badge">DEV</span>
                        <h3 class="skill-category-title">Programming & Scripting</h3>
                    </div>
                    <div class="skill-tags">
                        <span class="tag accent">Python</span>
                        <span class="tag">C++</span>
                        <span class="tag">Java</span>
                        <span class="tag">PHP 8</span>
                        <span class="tag">JavaScript (ES6+)</span>
                        <span class="tag">SQL (MariaDB/MySQL)</span>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="skill-card">
                    <div class="skill-card-header">
                        <span class="skill-icon-badge">SYS</span>
                        <h3 class="skill-category-title">Systems & Languages</h3>
                    </div>
                    <div class="skill-tags">
                        <span class="tag accent">Linux (Kali/Debian)</span>
                        <span class="tag">Windows</span>
                        <span class="tag">Indonesian (Native)</span>
                        <span class="tag">English (Working Proficiency)</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Technical Projects Section -->
        <section id="projects" class="projects section">
            <div class="section-divider"></div>
            <div class="section-header reveal">
                <span class="section-badge-code">SYS_SECT_03</span>
                <h2 class="section-label">ASSESSMENT REPOSITORY &middot; <span data-i18n="nav.projects">PROJECTS</span></h2>
            </div>

            <!-- Category Filter Interaction -->
            <div class="projects-filter reveal">
                <button class="filter-btn active" data-filter="all">All Items</button>
                <button class="filter-btn" data-filter="software">Software & Algo</button>
                <button class="filter-btn" data-filter="security">Offensive Security</button>
                <button class="filter-btn" data-filter="network">Network Simulation</button>
            </div>

            <div class="projects-list" id="projects-container">
                <!-- Injected dynamically via script.js -->
            </div>
        </section>

        <!-- Embedded Shoutbox Section (Aplikasi Bersama Tersemat) -->
        <section id="shoutbox-preview" class="shoutbox-embed-section section">
            <div class="section-divider"></div>
            <div class="section-header reveal">
                <span class="section-badge-code">SYS_SECT_04</span>
                <h2 class="section-label">DISTRIBUTED CLOUD NODE &middot; <span data-i18n="nav.shoutbox">SHARED APP EMBED</span></h2>
            </div>

            <div class="shoutbox-header-row reveal">
                <div class="shoutbox-title-box">
                    <h3 data-i18n="shoutbox.title">Distributed Shoutbox Application</h3>
                    <p data-i18n="shoutbox.desc">Embedded live node connecting this personal page to the shared team application deployed at app/ (Node Route: m2).</p>
                </div>
                <a href="app/index.php" class="shoutbox-link-btn" data-i18n="shoutbox.btn_full">Launch Full App &rarr;</a>
            </div>

            <div class="shoutbox-widget-grid reveal">
                <!-- Widget Form Kirim Cepat -->
                <div class="widget-form-card">
                    <div class="widget-card-title">
                        <span>Tulis Pesan Cepat</span>
                        <span class="live-indicator"><span class="live-dot"></span> AJAX POST</span>
                    </div>
                    <form id="embed-shout-form" class="embed-form">
                        <div class="form-group">
                            <label for="embed-nama">Nama Anda:</label>
                            <input type="text" id="embed-nama" placeholder="Contoh: Budi Santoso" maxlength="100" required>
                        </div>
                        <div class="form-group">
                            <label for="embed-pesan">Pesan Shoutbox:</label>
                            <textarea id="embed-pesan" placeholder="Ketik pesan singkat ke seluruh server kelompok..." maxlength="500" required></textarea>
                        </div>
                        <button type="submit" class="embed-submit-btn">Kirim Shout via Node <?= htmlspecialchars(MEMBER_ROUTE, ENT_QUOTES, 'UTF-8') ?></button>
                        <div id="embed-status-msg" style="display: none; font-family: var(--f-mono); font-size: 0.75rem; margin-top: 0.75rem;"></div>
                    </form>
                </div>

                <!-- Widget Live Feed -->
                <div class="widget-list-card">
                    <div class="widget-card-title">
                        <span>Pesan Terbaru (Auto-Refresh 4s)</span>
                        <span id="live-node-route" class="live-indicator"><span class="live-dot"></span> [Sync Active]</span>
                    </div>
                    <div id="embed-shouts-stream" class="embed-shouts-stream">
                        <div style="text-align: center; color: var(--c-text-dim); padding: 2rem; font-family: var(--f-mono); font-size: 0.85rem;">
                            Memuat pesan terbaru dari database...
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact section">
            <div class="section-divider"></div>
            <div class="section-header reveal">
                <span class="section-badge-code">SYS_SECT_05</span>
                <h2 class="section-label">COMMUNICATION UPLINK &middot; <span data-i18n="nav.contact">CONTACT</span></h2>
            </div>

            <div class="contact-grid reveal">
                <div class="contact-left">
                    <h2 class="contact-title" data-i18n="contact.title">Let's Connect & Secure</h2>
                    <p class="contact-desc" data-i18n="contact.desc">
                        Interested in collaborating on cybersecurity assessments, offensive research, or cloud computing architectures? Reach out through verified social channels.
                    </p>
                    <div class="contact-notice" data-i18n="contact.safe_notice">
                        Public directory policy: In compliance with assignment privacy standards, direct personal phone numbers and home addresses are intentionally omitted.
                    </div>
                </div>

                <div class="contact-links">
                    <a href="mailto:akbarfawwazfz@gmail.com" class="contact-link" target="_blank" rel="noopener noreferrer">
                        <span class="link-label">EMAIL</span>
                        <span class="link-value">akbarfawwazfz@gmail.com</span>
                    </a>
                    <a href="https://github.com/superbar21" class="contact-link" target="_blank" rel="noopener noreferrer">
                        <span class="link-label">GITHUB</span>
                        <span class="link-value">github.com/superbar21</span>
                    </a>
                    <a href="https://linkedin.com/in/akbar-fawwaz" class="contact-link" target="_blank" rel="noopener noreferrer">
                        <span class="link-label">LINKEDIN</span>
                        <span class="link-value">linkedin.com/in/akbar-fawwaz</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-divider"></div>
        <div class="footer-content">
            <p>&copy; <span id="current-year"></span> <?= htmlspecialchars(MEMBER_NAMA, ENT_QUOTES, 'UTF-8') ?> &middot; Telkom University. All rights reserved.</p>
            <p class="footer-edition">DIGITAL EDITION &middot; ROUTE <?= htmlspecialchars(MEMBER_ROUTE, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </footer>

    <!-- Interactive Project Detail Modal -->
    <div id="project-modal" class="modal" role="dialog" aria-modal="true">
        <div class="modal-backdrop"></div>
        <div class="modal-content">
            <button class="modal-close" id="modal-close" aria-label="Tutup jendela">&times;</button>
            <div class="modal-body" id="modal-body">
                <!-- Modal content dynamically injected -->
            </div>
        </div>
    </div>

    <!-- Script -->
    <script src="assets/js/script.js"></script>
</body>
</html>

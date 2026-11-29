<?php
declare(strict_types=1);

require_once __DIR__ . '/identity.php';

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$memberRoute = (string) MEMBER_ROUTE;
$memberNama  = (string) MEMBER_NAMA;
$memberNim   = (string) MEMBER_NIM;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <script>
        try {
            const saved = localStorage.getItem('color-scheme');
            if (saved === 'light' || saved === 'dark') {
                document.querySelector('meta[name="color-scheme"]').content = saved;
                document.documentElement.setAttribute('data-theme', saved);
                document.documentElement.style.colorScheme = saved;
            }
        } catch (e) {}
    </script>
    <title><?= e($memberNama) ?> — Portfolio (Node <?= e(strtoupper($memberRoute)) ?>)</title>
    <meta name="description" content="Portfolio of <?= e($memberNama) ?> — Informatics student at Telkom University Bandung. Projects in Java, Go, Next.js, and AI.">
    <meta property="og:title" content="<?= e($memberNama) ?> — Portfolio">
    <meta property="og:description" content="Informatics Student at Telkom University Bandung | Full-Stack Developer">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;700&family=IBM+Plex+Sans:wght@400;500&display=swap" rel="stylesheet">
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= (int) @filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="logo notranslate" translate="no">
                <span class="logo-box">MFA</span>
            </a>
            <div class="nav-links">
                <a href="#about">About</a>
                <a href="#projects">Projects</a>
                <a href="#shoutbox">Shoutbox</a>
                <a href="app/index.php" data-app-link class="notranslate" translate="no">App ↗</a>
                <a href="#contact">Contact</a>
                <button id="themeToggle" class="theme-btn notranslate" translate="no" type="button" aria-label="Toggle Light/Dark Mode">DARK</button>
                <button id="langToggle" class="lang-btn notranslate" translate="no" type="button" aria-label="Switch Language">ID</button>
            </div>
            <button class="menu-toggle" aria-label="Toggle Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <div class="mobile-menu">
        <a href="#about">About</a>
        <a href="#projects">Projects</a>
        <a href="#shoutbox">Shoutbox</a>
        <a href="app/index.php" data-app-link class="notranslate" translate="no">App ↗</a>
        <a href="#contact">Contact</a>
        <div class="mobile-controls">
            <button id="mobileThemeToggle" class="theme-btn notranslate" translate="no" type="button" aria-label="Toggle Light/Dark Mode">DARK</button>
            <button id="mobileLangToggle" class="lang-btn notranslate" translate="no" type="button" aria-label="Switch Language">ID</button>
        </div>
    </div>

    <main>
        <?php if (is_file(__DIR__ . '/app/partials/served_by.php')) { include __DIR__ . '/app/partials/served_by.php'; } ?>

        <section id="hero" class="hero ruled-bg">
            <div class="container reveal">
                <div class="hero-layout">
                    <div class="hero-main">
                        <h1 class="hero-title notranslate" translate="no">Muhammad<br>Fazil<br>Ataurrahman</h1>
                        <div class="hero-role">
                            <span class="role-prefix">&gt; ROLE: </span><span id="typewriter" class="typewriter-text notranslate" translate="no"></span><span class="cursor">_</span>
                        </div>
                        <div class="hero-meta">
                            <div class="hero-edu">
                                <span class="edu-text">Telkom University Bandung / B.S. Informatics</span>
                            </div>
                        </div>
                    </div>
                    <aside class="hero-profile">
                        <div class="profile-card">
                            <div class="profile-header notranslate" translate="no">
                                <span>PROFILE</span>
                            </div>
                            <div class="profile-img-wrap">
                                <img src="assets/img/profile.jpg" alt="<?= e($memberNama) ?>" class="profile-img">
                            </div>
                            <div class="profile-footer notranslate" translate="no">
                                <span>NIM: <?= e($memberNim) ?></span>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section id="about" class="about section-padding alt-bg">
            <div class="container reveal">
                <div class="section-header">
                    <span class="section-line">── 01 · ABOUT ──────────────────────────────</span>
                </div>
                <div class="about-grid">
                    <div class="about-bio notebook-box">
                        <div class="box-header notranslate" translate="no">FIELD_NOTES.BIO</div>
                        <div class="box-content">
                            <p>I am an undergraduate Informatics student at Telkom University Bandung with a passion for building practical software solutions. I enjoy working across the stack — from enterprise Java backends to AI-powered Next.js applications and Go-based game servers. I love turning complex problems into clean, functional software.</p>
                            
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <span class="stat-val">6</span>
                                    <span class="stat-lbl">Projects</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-val">5+</span>
                                    <span class="stat-lbl">Languages</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-val">3</span>
                                    <span class="stat-lbl">Tech Stacks</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="about-skills">
                        <h3 class="skills-title">SKILLS</h3>
                        <div class="skills-category">
                            <div class="cat-label">Languages</div>
                            <div class="cat-items notranslate" translate="no">Java, Go, PHP, C++, HTML/CSS, JavaScript, TypeScript</div>
                        </div>
                        <div class="skills-category">
                            <div class="cat-label">Frameworks</div>
                            <div class="cat-items notranslate" translate="no">Spring Boot, Next.js, React, Thymeleaf</div>
                        </div>
                        <div class="skills-category">
                            <div class="cat-label">Databases &amp; Cloud</div>
                            <div class="cat-items notranslate" translate="no">MySQL, MariaDB, Redis, GCP Compute Engine, Azure Blob</div>
                        </div>
                        <div class="skills-category">
                            <div class="cat-label">Tools</div>
                            <div class="cat-items notranslate" translate="no">Maven, Git, Apache2, Gemini API, Figma</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="projects" class="projects section-padding">
            <div class="container reveal">
                <div class="section-header">
                    <span class="section-line">── 02 · PROJECTS ───────────────────────────</span>
                </div>
                
                <div class="projects-table" id="projectsContainer">
                    <div class="table-header">
                        <div class="th-col th-num">ID</div>
                        <div class="th-col th-name">PROJECT</div>
                        <div class="th-col th-tech">STACK</div>
                        <div class="th-col th-status">STATUS</div>
                        <div class="th-col th-links">REFS</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="shoutbox" class="shoutbox-section section-padding alt-bg">
            <div class="container reveal">
                <div class="section-header">
                    <span class="section-line">── 03 · SHOUTBOX ───────────────────────────</span>
                </div>
                <div class="shoutbox-box notebook-box">
                    <div class="box-header shoutbox-header-bar">
                        <div class="shoutbox-header-meta">
                            <span class="shoutbox-live-dot"></span>
                            <span>SERVED BY: <span class="notranslate" translate="no"><?= e(strtoupper($memberNama)) ?> (<?= e($memberNim) ?>) · NODE <?= e(strtoupper($memberRoute)) ?></span></span>
                        </div>
                        <div class="shoutbox-actions">
                            <button type="button" id="reloadShoutboxBtn" class="shoutbox-btn notranslate" translate="no">[REFRESH]</button>
                            <a id="openShoutboxLink" href="app/index.php" target="_blank" rel="noopener noreferrer" class="shoutbox-btn notranslate" translate="no">[OPEN FULL APP ↗]</a>
                        </div>
                    </div>
                    <div class="shoutbox-frame-wrap">
                        <iframe
                            id="shoutboxFrame"
                            src="app/index.php?v=<?= time() ?>"
                            class="shoutbox-iframe notranslate"
                            translate="no"
                            scrolling="no"
                            title="Shoutbox Cloud Computing App — Dilayani oleh <?= e($memberNama) ?> (<?= e($memberNim) ?>)"
                            loading="eager">
                        </iframe>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="contact section-padding">
            <div class="container reveal">
                <div class="section-header">
                    <span class="section-line">── 04 · CONTACT ───────────────────────────</span>
                </div>
                <div class="contact-content">
                    <div class="contact-box notebook-box">
                        <div class="box-header notranslate" translate="no">COMMUNICATION_CHANNELS</div>
                        <div class="box-content contact-links">
                            <div class="contact-row">
                                <span class="contact-lbl">EMAIL</span>
                                <a href="mailto:muhammadfazil2712@gmail.com" class="contact-val notranslate" translate="no">muhammadfazil2712@gmail.com</a>
                            </div>
                            <div class="contact-row">
                                <span class="contact-lbl">GITHUB</span>
                                <a href="https://github.com/fazil2712" target="_blank" rel="noopener noreferrer" class="contact-val notranslate" translate="no">github.com/fazil2712</a>
                            </div>
                            <div class="contact-row">
                                <span class="contact-lbl">LINKEDIN</span>
                                <a href="https://www.linkedin.com/in/fazil-ataurrahman-408083330/" target="_blank" rel="noopener noreferrer" class="contact-val notranslate" translate="no">linkedin.com/in/fazil-ataurrahman</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <span class="footer-logo notranslate" translate="no">MFA</span>
                <span class="footer-text">&copy; <span id="year" class="notranslate" translate="no">2026</span> <span class="notranslate" translate="no"><?= e($memberNama) ?></span>. All rights reserved.</span>
                <span class="footer-sys notranslate" translate="no">SYS.STATUS: ONLINE · NODE <?= e(strtoupper($memberRoute)) ?></span>
            </div>
        </div>
    </footer>

    <div id="google_translate_element" class="google-translate-slot" aria-hidden="true"></div>
    <script src="assets/js/script.js?v=<?= (int) @filemtime(__DIR__ . '/assets/js/script.js') ?>"></script>
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>
</body>
</html>

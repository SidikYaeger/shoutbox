<?php
require_once __DIR__ . '/identity.php';
require_once __DIR__ . '/app/lib/db.php';

if (isset($_GET['action']) || (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST')) {
    require __DIR__ . '/app/index.php';
    exit;
}

$namaLengkap = defined('MEMBER_NAMA') ? MEMBER_NAMA : 'Shahrul Putra Wiguna';
$nimMhs      = defined('MEMBER_NIM') ? MEMBER_NIM : '103012400188';

$parts = explode(' ', trim($namaLengkap));
$initials = '';
foreach ($parts as $p) {
    if (!empty($p)) {
        $initials .= mb_substr($p, 0, 1);
    }
}
$avatarInitial = mb_substr($initials, 0, 2);

$svgAvatar = '<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160" viewBox="0 0 160 160">
  <defs>
    <linearGradient id="avatarGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#667eea"/>
      <stop offset="100%" stop-color="#764ba2"/>
    </linearGradient>
  </defs>
  <circle cx="80" cy="80" r="80" fill="url(#avatarGrad)"/>
  <text x="80" y="80" text-anchor="middle" dominant-baseline="central"
        font-family=\'Inter,Segoe UI,sans-serif\' font-size="58" font-weight="700" fill="#fff">'
  . htmlspecialchars($avatarInitial, ENT_QUOTES, 'UTF-8') .
  '</text></svg>';
$svgAvatarDataUri = 'data:image/svg+xml;base64,' . base64_encode($svgAvatar);

$profilePhoto = 'assets/Profil.jpeg';

$cssPath = 'assets/css/style.css';
$cssVer  = @filemtime(__DIR__ . '/' . $cssPath) ?: time();
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - <?= htmlspecialchars($namaLengkap, ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($nimMhs, ENT_QUOTES, 'UTF-8') ?>)</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= htmlspecialchars($cssPath, ENT_QUOTES, 'UTF-8') ?>?v=<?= (int)$cssVer ?>">
</head>
<body>
    <?php include __DIR__ . '/app/partials/served_by.php'; ?>

    <header>
        <div class="scroll-progress-line" id="scroll-progress" aria-hidden="true"></div>
        <div class="wrap">
            <nav class="navbar" aria-label="Main Navigation">
                <a href="#profil" class="nav-brand">
                    <span class="nav-brand-dot"></span>
                    <?= htmlspecialchars("Shahrul", ENT_QUOTES, 'UTF-8') ?>
                </a>

                <ul class="nav-links">
                    <li><a href="#profil" class="active">Profile</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#portofolio">Portfolio</a></li>
                    <li><a href="#shoutbox">Shoutbox</a></li>
                    <li><a href="#kontak">Contact</a></li>
                </ul>

                <button id="theme-toggle" class="theme-toggle-btn" aria-label="Toggle Dark/Light Mode" onclick="toggleDarkMode()">
                    <span id="theme-icon" aria-hidden="true"></span>
                </button>
            </nav>
        </div>
    </header>

    <main>
        <section id="profil">
            <div class="wrap">
                <div class="hero-layout">
                    <div class="profile-photo-wrapper fade-in delay-1">
                        <div class="profile-photo-ring">
                            <?php if ($profilePhoto): ?>
                                <img src="<?= htmlspecialchars($profilePhoto, ENT_QUOTES, 'UTF-8') ?>"
                                     alt="Photo of <?= htmlspecialchars($namaLengkap, ENT_QUOTES, 'UTF-8') ?>"
                                     class="profile-photo"
                                     loading="eager">
                            <?php else: ?>
                                <img src="<?= $svgAvatarDataUri ?>"
                                     alt="Avatar <?= htmlspecialchars($namaLengkap, ENT_QUOTES, 'UTF-8') ?>"
                                     class="profile-photo">
                            <?php endif; ?>
                        </div>
                        <div class="profile-photo-status" title="Online"></div>
                    </div>

                    <div class="profile-info">
                        <h1 class="fade-in delay-1"><?= htmlspecialchars(MEMBER_NAMA, ENT_QUOTES, 'UTF-8') ?></h1>
                        <div class="profile-nim-badge fade-in delay-2">Student ID: <?= htmlspecialchars(MEMBER_NIM, ENT_QUOTES, 'UTF-8') ?></div>
                        <p class="profile-bio fade-in delay-2">

                        </p>
                        <div class="profile-cta">
                            <a href="#portofolio" class="btn-primary fade-in delay-3">View Portfolio</a>
                            <a href="#shoutbox" class="btn-secondary fade-in delay-3">Open Shoutbox</a>
                        </div>
                    </div>
                </div>
            </div>
            <a href="#about" class="hero-scroll-down" aria-label="Scroll to About">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </a>
        </section>

        <section id="about" class="who-i-am-section">
            <div class="wrap who-i-am-layout">
                <div class="who-content-left fade-in delay-1">
                    <h2 class="who-heading">Who I Am</h2>

                    <p class="who-paragraph">
                        I'm an undergraduate Informatics student at <strong>Telkom University Bandung</strong> with a passion for building practical software solutions. I enjoy working across the stack — from enterprise <strong>Java</strong> backends to <strong>AI-powered Next.js</strong> applications and <strong>Go</strong>-based game servers. I love turning complex problems into clean, functional software.
                    </p>
                </div>

                <div class="who-content-right">
                    <div class="tech-category-group fade-in delay-1">
                        <span class="tech-category-title">LANGUAGES</span>
                        <div class="tech-badge-list">
                            <span class="tech-badge">Java</span>
                            <span class="tech-badge">Go</span>
                            <span class="tech-badge">C++</span>
                            <span class="tech-badge">HTML / CSS</span>
                            <span class="tech-badge">JavaScript</span>
                            <span class="tech-badge">TypeScript</span>
                        </div>
                    </div>

                    <div class="tech-category-group fade-in delay-2">
                        <span class="tech-category-title">FRAMEWORKS</span>
                        <div class="tech-badge-list">
                            <span class="tech-badge">Spring Boot</span>
                            <span class="tech-badge">Next.js</span>
                            <span class="tech-badge">React</span>
                            <span class="tech-badge">Thymeleaf</span>
                        </div>
                    </div>

                    <div class="tech-category-group fade-in delay-3">
                        <span class="tech-category-title">DATABASES & CLOUD</span>
                        <div class="tech-badge-list">
                            <span class="tech-badge">MySQL</span>
                            <span class="tech-badge">MariaDB</span>
                            <span class="tech-badge">Redis</span>
                            <span class="tech-badge">Azure Blob</span>
                        </div>
                    </div>

                    <div class="tech-category-group fade-in delay-4">
                        <span class="tech-category-title">TOOLS</span>
                        <div class="tech-badge-list">
                            <span class="tech-badge">Maven</span>
                            <span class="tech-badge">Git</span>
                            <span class="tech-badge">Gemini API</span>
                            <span class="tech-badge">Figma</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="portofolio" class="block">
            <div class="wrap block-grid">
                <div class="section-header fade-in">
                    <h2 class="section-title">Featured Projects</h2>
                    <p class="section-desc">Web applications and algorithm implementations designed and developed.</p>
                </div>

                <div>
                    <div class="filter-controls fade-in delay-1">
                        <button class="filter-btn active" onclick="filterPortfolio('all', this)">All</button>
                        <button class="filter-btn" onclick="filterPortfolio('web', this)">Web Apps</button>
                        <button class="filter-btn" onclick="filterPortfolio('algo', this)">Algorithms</button>
                    </div>

                    <div class="portfolio-grid" id="portfolio-grid">
                        <article class="portfolio-card fade-in delay-1" data-category="web">
                            <div class="portfolio-thumb">
                                <img src="assets/projects/tataAI.png" alt="tataAI Platform Mockup" class="portfolio-image" loading="lazy">
                            </div>
                            <span class="category-badge">Web App & AI</span>
                            <div class="card-body">
                                <h3 class="card-title">tataAI Platform</h3>
                                <p class="card-desc">
                                    Social media management platform for MSMEs powered by Next.js App Router and Agentic AI. Integrated with Meta Graph API for automated content scheduling and marketing analytics.
                                </p>
                                <div class="tech-stack">
                                    <span class="tech-pill">Next.js</span>
                                    <span class="tech-pill">Agentic AI</span>
                                    <span class="tech-pill">Meta API</span>
                                </div>
                            </div>
                        </article>

                        <article class="portfolio-card fade-in delay-2" data-category="web">
                            <div class="portfolio-thumb">
                                <img src="assets/projects/Poultry.jpeg" alt="Poultry Derby Game Simulation" class="portfolio-image" loading="lazy">
                            </div>
                            <span class="category-badge">Game & Simulation</span>
                            <div class="card-body">
                                <h3 class="card-title">Poultry Derby Game</h3>
                                <p class="card-desc">
                                    Casual web-based simulation game implementing Object-Oriented Programming (OOP) principles using Model-View-Controller (MVC) architecture with Java Servlets and JSP.
                                </p>
                                <div class="tech-stack">
                                    <span class="tech-pill">Java</span>
                                    <span class="tech-pill">MVC</span>
                                    <span class="tech-pill">MySQL</span>
                                </div>
                            </div>
                        </article>

                        <article class="portfolio-card fade-in delay-3" data-category="algo">
                            <div class="portfolio-thumb">
                                <img src="assets/projects/movie-recommendation.svg" alt="Movie Recommendation Fuzzy Logic System" class="portfolio-image" loading="lazy">
                            </div>
                            <span class="category-badge">Algorithm & Data</span>
                            <div class="card-body">
                                <h3 class="card-title">Movie Recommendation (Fuzzy Logic)</h3>
                                <p class="card-desc">
                                    Interactive movie recommendation system utilizing Sugeno and Mamdani fuzzy logic inference models. Built with Pandas data analysis and a Streamlit interface.
                                </p>
                                <div class="tech-stack">
                                    <span class="tech-pill">Python</span>
                                    <span class="tech-pill">Pandas</span>
                                    <span class="tech-pill">Streamlit</span>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section id="shoutbox" class="block">
            <div class="wrap block-grid">
                <div class="section-header fade-in">
                    <h2 class="section-title">Aplikasi bersama: shoutbox</h2>
                    <p class="section-desc">
                        Papan pesan terpusat antarmahasiswa kelompok dengan sinkronisasi AJAX, perlindungan SQL Injection dan XSS, serta pelacakan node server.
                    </p>
                </div>

                <div class="shoutbox-wrapper fade-in delay-1">
                    <?php include __DIR__ . '/app/index.php'; ?>
                </div>
            </div>
        </section>

        <section id="kontak" class="block">
            <div class="wrap block-grid">
                <div class="section-header fade-in">
                    <h2 class="section-title">Contact</h2>
                    <p class="section-desc">Available for technical discussions, project collaborations, or academic inquiries.</p>
                </div>

                <div class="contact-grid">
                    <div class="contact-card fade-in delay-1">
                        <div class="contact-icon"></div>
                        <div class="contact-label">Email</div>
                        <div class="contact-value">
                            <a href="mailto:<?= htmlspecialchars(strtolower(str_replace(' ', '', $namaLengkap)), ENT_QUOTES, 'UTF-8') ?>@student.telkomuniversity.ac.id">
                                <?= htmlspecialchars(strtolower(str_replace(' ', '', $namaLengkap)), ENT_QUOTES, 'UTF-8') ?>@student.telkomuniversity.ac.id
                            </a>
                        </div>
                    </div>

                    <div class="contact-card fade-in delay-2">
                        <div class="contact-icon"></div>
                        <div class="contact-label">GitHub</div>
                        <div class="contact-value">
                            <a href="https://github.com/ShahrulPutra" target="_blank" rel="noopener noreferrer">
                                github.com/ShahrulPutra
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap">
            <div class="footer-inner">
                <div>
                    <p>
                     <strong><?= htmlspecialchars(MEMBER_NAMA, ENT_QUOTES, 'UTF-8') ?></strong> (Student ID: <?= htmlspecialchars(MEMBER_NIM, ENT_QUOTES, 'UTF-8') ?>)
                    </p>
                    <p class="footer-sub">
                        Cloud Computing Assignment, Undergraduate Informatics
                    </p>
                </div>
                <a href="#profil" class="footer-back-top">↑ Back to top</a>
            </div>
        </div>
    </footer>

    <script>
        var ANIM_SELECTOR = '.fade-in, .slideInDown, .reveal, .pop';

        function toggleDarkMode() {
            const htmlEl = document.documentElement;
            const currentTheme = htmlEl.getAttribute('data-theme') || 'light';
            const nextTheme = currentTheme === 'light' ? 'dark' : 'light';

            htmlEl.setAttribute('data-theme', nextTheme);
            try {
                localStorage.setItem('portfolio_theme', nextTheme);
                localStorage.setItem('portfolio_theme_explicit', 'true');
                localStorage.setItem('color-scheme', nextTheme);
            } catch (e) {}
            const metaScheme = document.querySelector('meta[name="color-scheme"]');
            if (metaScheme) metaScheme.setAttribute('content', nextTheme);
            updateThemeButtonUI(nextTheme);
        }

        function updateThemeButtonUI(theme) {
            const iconEl = document.getElementById('theme-icon');
            const labelEl = document.getElementById('theme-label');
            if (iconEl) iconEl.textContent = theme === 'dark' ? '☀️' : '🌙';
            if (labelEl) labelEl.textContent = theme === 'dark' ? 'Light mode' : 'Dark mode';
        }

        (function initTheme() {
            let savedTheme = null;
            let explicit = false;
            try {
                savedTheme = localStorage.getItem('portfolio_theme');
                explicit = localStorage.getItem('portfolio_theme_explicit') === 'true';
            } catch (e) {}

            const initialTheme = (explicit && savedTheme === 'dark') ? 'dark' : 'light';

            document.documentElement.setAttribute('data-theme', initialTheme);
            const metaScheme = document.querySelector('meta[name="color-scheme"]');
            if (metaScheme) metaScheme.setAttribute('content', initialTheme);
            updateThemeButtonUI(initialTheme);
        })();

        function filterPortfolio(category, clickedBtn) {
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            if (clickedBtn) clickedBtn.classList.add('active');

            document.querySelectorAll('.portfolio-card').forEach(card => {
                const match = category === 'all' || card.getAttribute('data-category') === category;
                card.classList.toggle('is-hidden', !match);
            });
        }

        (function initReveal() {
            const animEls = document.querySelectorAll(ANIM_SELECTOR);
            if (!animEls.length) return;

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.05,
                    rootMargin: '0px 0px -20px 0px'
                });

                setTimeout(() => {
                    animEls.forEach(el => {
                        const rect = el.getBoundingClientRect();
                        if (rect.top < window.innerHeight && rect.bottom > 0) {
                            el.classList.add('is-visible');
                        } else {
                            observer.observe(el);
                        }
                    });
                }, 100);
            } else {
                animEls.forEach(el => el.classList.add('is-visible'));
            }
        })();

        (function initSectionNavigation() {
            const navLinks = document.querySelectorAll('.nav-links a');
            const sections = document.querySelectorAll('main > section[id]');
            const progressBar = document.getElementById('scroll-progress');
            let isNavigating = false;
            let navTimeout = null;

            function ensureRevealed(sectionEl) {
                if (!sectionEl) return;
                sectionEl.querySelectorAll(ANIM_SELECTOR).forEach(function (el) {
                    el.classList.add('is-visible');
                });
            }

            function setActiveNavLink(targetId) {
                navLinks.forEach(function (link) {
                    if (link.getAttribute('href') === '#' + targetId) {
                        link.classList.add('active');
                    } else {
                        link.classList.remove('active');
                    }
                });
                sections.forEach(function (sec) {
                    if (sec.id === targetId) {
                        sec.classList.add('is-active-section');
                    } else {
                        sec.classList.remove('is-active-section');
                    }
                });
            }

            document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
                anchor.addEventListener('click', function (e) {
                    var targetId = this.getAttribute('href').slice(1);
                    if (!targetId) return;
                    var targetSection = document.getElementById(targetId);
                    if (!targetSection) return;

                    e.preventDefault();
                    isNavigating = true;
                    clearTimeout(navTimeout);
                    setActiveNavLink(targetId);

                    var hdr = document.querySelector('header');
                    var offset = hdr ? hdr.offsetHeight : 64;
                    var top = targetSection.getBoundingClientRect().top + window.pageYOffset - offset;

                    window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });

                    try { history.pushState(null, '', '#' + targetId); } catch (_) {}

                    ensureRevealed(targetSection);

                    navTimeout = setTimeout(function () { isNavigating = false; }, 700);
                });
            });

            var sectionObserver = new IntersectionObserver(function (entries) {
                if (isNavigating) return;
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        setActiveNavLink(entry.target.id);
                    }
                });
            }, { root: null, rootMargin: '-20% 0px -55% 0px', threshold: 0 });

            sections.forEach(function (sec) { sectionObserver.observe(sec); });

            window.addEventListener('scroll', function () {
                if (progressBar) {
                    var scrollTop = window.scrollY || document.documentElement.scrollTop;
                    var docH = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                    progressBar.style.width = (docH > 0 ? Math.min(100, (scrollTop / docH) * 100) : 0) + '%';
                }
                if (!isNavigating && (window.scrollY || document.documentElement.scrollTop) < 80) {
                    setActiveNavLink('profil');
                }
            }, { passive: true });

            var hash = window.location.hash.slice(1);
            if (hash) {
                var el = document.getElementById(hash);
                if (el) { setActiveNavLink(hash); ensureRevealed(el); }
            } else {
                setActiveNavLink('profil');
            }
        })();
    </script>
</body>
</html>

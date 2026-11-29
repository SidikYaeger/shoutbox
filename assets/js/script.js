const projectsData = [
    {
        id: 1,
        icon: 'PPIP',
        liveUrl: 'https://gdpp.me',
        githubUrl: 'https://github.com/fazil2712/cutidinas',
        tech: ['Java 21', 'Spring Boot 4', 'Thymeleaf', 'Spring Security', 'MySQL', 'MariaDB', 'Redis', 'Azure Blob', 'Apache POI', 'PDFBox'],
        screenshots: ['assets/img/screenshots/ppip.jpeg'],
        name: 'PPIP',
        desc: 'An enterprise web application built for a company that consolidates three key systems: ISO 31000-compliant risk management, a secure document catalog allowing staff to view, share, and download company files, and a comprehensive module for managing employee absences and business trips.',
        features: ['ISO 31000 Risk Management', 'Document Catalog (View / Share / Download)', 'Absence Management System', 'Business Trip Management', 'Role-Based Access Control', 'Azure Blob Storage Integration', 'Redis Caching Layer', 'PDF & Excel Export']
    },
    {
        id: 2,
        icon: 'DND',
        liveUrl: null,
        githubUrl: 'https://github.com/fazil2712/projectdnd',
        tech: ['Go', 'HTML', 'CSS', 'JavaScript', 'Gemini API'],
        screenshots: [],
        name: 'Project DnD',
        desc: 'A fully web-based Dungeons & Dragons experience powered by the Gemini AI acting as an intelligent Dungeon Master. Players can embark on campaigns, track spells from a complete spell database, build custom lore, and experience dynamically generated storytelling powered by a Go backend.',
        features: ['AI Dungeon Master (Gemini API)', 'Campaign Logging System', 'Full Spell Database & Tracker', 'Custom Lore & Rules Engine', 'Real-time Narrative Generation', 'Go Backend Server', 'Single-file Web Interface', 'Persistent Campaign Log']
    },
    {
        id: 3,
        icon: 'KOS',
        liveUrl: null,
        githubUrl: 'https://github.com/fazil2712/superkos',
        tech: ['Java', 'Spring Boot', 'MySQL', 'Apache Tomcat 9', 'JDBC', 'Maven', 'MVC'],
        screenshots: ['assets/img/screenshots/superkos.jpeg'],
        name: 'SuperKos',
        desc: 'A PropTech web application built for marketing rental properties (kos, kontrakan, apartments) with a unique niche: automatic roommate matching. Tenants complete a lifestyle survey and the system recommends compatible roommates. Property owners manage listings, while an admin oversees the platform.',
        features: ['Smart Property Search & Filter', 'Automatic Roommate Matching', 'Lifestyle & Preference Survey', 'Real-time Map View', 'Wishlist & Favorites', 'Review & Rating System', 'Property Management Dashboard', 'Admin Panel & Moderation']
    },
    {
        id: 4,
        icon: 'TATA',
        liveUrl: null,
        githubUrl: 'https://github.com/fazil2712/tata-ai',
        tech: ['Next.js 16', 'React 19', 'TypeScript', 'Gemini API', 'OpenAI', 'ElevenLabs', 'Fal.ai', 'Zustand', 'UploadThing', 'Tailwind CSS'],
        screenshots: ['assets/img/screenshots/tata.jpeg'],
        name: 'Tata AI',
        desc: 'An AI-powered social media manager that orchestrates multiple AI services to automate content creation. It generates written posts via Gemini/OpenAI, produces images through Fal.ai, synthesizes voices with ElevenLabs, and organises workflows on a React Flow canvas — all in a single Next.js application.',
        features: ['AI Post Generation (Gemini / OpenAI)', 'AI Image Generation (Fal.ai)', 'Voice Synthesis (ElevenLabs)', 'React Flow Workflow Canvas', 'Media Upload (UploadThing)', 'Content Scheduling', 'Multi-AI Orchestration', 'Zustand State Management']
    },
    {
        id: 5,
        icon: 'AKA',
        liveUrl: null,
        githubUrl: 'https://github.com/fazil2712/tubesaka',
        tech: ['HTML', 'CSS', 'JavaScript'],
        screenshots: ['assets/img/screenshots/tubesaka.jpeg'],
        name: 'TubesAKA',
        desc: 'A focused utility web application that takes a string of text as input, analyses it character by character, counts the frequency of each individual character, and displays the results in a clean, visual format. Built as a coursework project demonstrating fundamental algorithm and data structure concepts.',
        features: ['Character Frequency Analysis', 'Interactive Text Input', 'Results Persistence & Storage', 'Visual Frequency Display', 'Sorted Output View', 'Pure Frontend Implementation']
    }
];

document.getElementById('year').textContent = new Date().getFullYear();

const shoutboxFrame = document.getElementById('shoutboxFrame');
const openShoutboxLink = document.getElementById('openShoutboxLink');
const reloadShoutboxBtn = document.getElementById('reloadShoutboxBtn');
const themeToggleBtn = document.getElementById('themeToggle');
const mobileThemeToggleBtn = document.getElementById('mobileThemeToggle');
const colorSchemeMeta = document.querySelector('meta[name="color-scheme"]');

function getSystemScheme() {
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function getEffectiveTheme() {
    const content = colorSchemeMeta ? colorSchemeMeta.getAttribute('content') : 'light dark';
    if (content === 'dark' || content === 'light') return content;
    return getSystemScheme();
}

const boundShoutboxDocs = new WeakSet();
let shoutboxResizeObserver = null;

/** Returns the same-origin Shoutbox iframe document when accessible. */
function getShoutboxDocument() {
    if (!shoutboxFrame) return null;
    try {
        return shoutboxFrame.contentDocument || (shoutboxFrame.contentWindow && shoutboxFrame.contentWindow.document) || null;
    } catch (_) {
        return null;
    }
}

/** Pushes the resolved theme directly to the embedded Shoutbox document. */
function syncShoutboxTheme(doc = getShoutboxDocument()) {
    if (!doc || !doc.documentElement) return;
    const effective = getEffectiveTheme();
    doc.documentElement.style.colorScheme = effective;
    const iframeMeta = doc.querySelector('meta[name="color-scheme"]');
    if (iframeMeta) {
        iframeMeta.setAttribute('content', effective);
    }
}

/** Sizes the Shoutbox iframe to its rendered body height without inner scrollbars. */
function updateShoutboxHeight(doc = getShoutboxDocument()) {
    if (!shoutboxFrame || !doc || !doc.documentElement) return;
    const nextHeight = doc.body
        ? Math.max(doc.body.scrollHeight, doc.body.offsetHeight)
        : doc.documentElement.scrollHeight;
    if (nextHeight > 300) {
        shoutboxFrame.style.height = nextHeight + 'px';
    }
}

/** Synchronizes theme, auto-resize observer, and inner toggle handling for the Shoutbox iframe. */
function syncShoutboxFrame() {
    const doc = getShoutboxDocument();
    if (!doc || !doc.documentElement) return;

    doc.documentElement.style.overflowY = 'hidden';
    if (doc.body) {
        doc.body.style.overflowY = 'hidden';
        // Override body's min-height: 100dvh so iframe height can shrink when content filters down.
        doc.body.style.minHeight = '0';
    }
    syncShoutboxTheme(doc);
    updateShoutboxHeight(doc);

    if (boundShoutboxDocs.has(doc)) return;
    boundShoutboxDocs.add(doc);

    const iframeThemeBtn = doc.getElementById('themeToggleBtn');
    if (iframeThemeBtn) {
        // Intercept in capture phase so unmodified app/index.php cannot remove localStorage via Blink's inherited scheme.
        iframeThemeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopImmediatePropagation();
            applyTheme(getEffectiveTheme() === 'dark' ? 'light' : 'dark');
        }, true);
    }

    if (doc.defaultView) {
        doc.defaultView.addEventListener('storage', () => syncShoutboxTheme(doc));
    }

    if (typeof ResizeObserver === 'function') {
        if (shoutboxResizeObserver) shoutboxResizeObserver.disconnect();
        shoutboxResizeObserver = new ResizeObserver(() => updateShoutboxHeight(doc));
        shoutboxResizeObserver.observe(doc.documentElement);
        if (doc.body) shoutboxResizeObserver.observe(doc.body);
    }
}

function syncThemeUI() {
    const effective = getEffectiveTheme();
    document.documentElement.setAttribute('data-theme', effective);
    document.documentElement.style.colorScheme = effective;
    const label = effective === 'dark' ? 'LIGHT' : 'DARK';
    if (themeToggleBtn) themeToggleBtn.textContent = label;
    if (mobileThemeToggleBtn) mobileThemeToggleBtn.textContent = label;
    syncShoutboxTheme();
}

function applyTheme(theme, persist = true) {
    const target = theme === 'dark' ? 'dark' : 'light';
    const sys = getSystemScheme();
    if (colorSchemeMeta) {
        if (persist) {
            if (target === sys) {
                try { localStorage.removeItem('color-scheme'); } catch (_) {}
                colorSchemeMeta.setAttribute('content', 'light dark');
            } else {
                try { localStorage.setItem('color-scheme', target); } catch (_) {}
                colorSchemeMeta.setAttribute('content', target);
            }
        } else {
            colorSchemeMeta.setAttribute('content', target);
        }
    }
    syncThemeUI();
}

syncThemeUI();
if (window.matchMedia) {
    const schemeQuery = window.matchMedia('(prefers-color-scheme: dark)');
    if (typeof schemeQuery.addEventListener === 'function') {
        schemeQuery.addEventListener('change', () => syncThemeUI());
    }
}

window.addEventListener('storage', (e) => {
    if (e.key === 'color-scheme' && colorSchemeMeta) {
        colorSchemeMeta.setAttribute('content', e.newValue ?? 'light dark');
        syncThemeUI();
    }
});

[themeToggleBtn, mobileThemeToggleBtn].forEach((btn) => {
    if (btn) {
        btn.addEventListener('click', () => {
            applyTheme(getEffectiveTheme() === 'dark' ? 'light' : 'dark');
        });
    }
});

if (shoutboxFrame) {
    shoutboxFrame.addEventListener('load', syncShoutboxFrame);
    const initialDoc = getShoutboxDocument();
    if (initialDoc && initialDoc.readyState === 'complete' && initialDoc.getElementById('themeToggleBtn')) {
        syncShoutboxFrame();
    }
}

let pendingLang = null;

function getActiveLang() {
    const m = document.cookie.match(/(?:^|;\s*)googtrans=([^;]+)/);
    if (m && m[1] && m[1].endsWith('/id')) return 'id';
    return document.documentElement.classList.contains('translated-ltr') ? 'id' : 'en';
}

function syncLangButtonLabel(forceLang) {
    const active = forceLang || getActiveLang();
    const label = active === 'id' ? 'EN' : 'ID';
    ['langToggle', 'mobileLangToggle'].forEach(id => {
        const btn = document.getElementById(id);
        if (btn) {
            btn.textContent = label;
            btn.setAttribute('aria-pressed', active === 'id' ? 'true' : 'false');
        }
    });
}

function applyTranslateSelection(targetLang) {
    const combo = document.querySelector('.goog-te-combo');
    if (combo) {
        const hasOption = Array.from(combo.options).some(opt => opt.value === targetLang);
        if (hasOption) {
            combo.value = targetLang;
            combo.dispatchEvent(new Event('change'));
            syncLangButtonLabel(targetLang);
            return true;
        }
    }
    if (targetLang === 'en') {
        const banner = document.querySelector('iframe.VIpgJd-ZVi9od-ORHb-OEVmcd, iframe.goog-te-banner-frame');
        const restoreBtn = banner && banner.contentDocument && banner.contentDocument.querySelector('[id$=".restore"]');
        if (restoreBtn) {
            restoreBtn.click();
            syncLangButtonLabel('en');
            return true;
        }
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
        window.location.reload();
        return true;
    }
    return false;
}

function toggleLanguage() {
    const targetLang = getActiveLang() === 'id' ? 'en' : 'id';
    const cookieVal = targetLang === 'id' ? '/en/id' : '/en/en';
    document.cookie = `googtrans=${cookieVal}; path=/`;
    if (location.hostname && location.hostname.includes('.')) {
        document.cookie = `googtrans=${cookieVal}; path=/; domain=.${location.hostname}`;
    }
    pendingLang = targetLang;
    if (!applyTranslateSelection(targetLang)) {
        syncLangButtonLabel(targetLang);
    }
}

window.googleTranslateElementInit = function () {
    if (!window.google || !window.google.translate) return;
    new window.google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'en,id',
        autoDisplay: false
    }, 'google_translate_element');

    const slot = document.getElementById('google_translate_element');
    const tryApplyPending = () => {
        if (pendingLang && applyTranslateSelection(pendingLang)) {
            pendingLang = null;
            return true;
        }
        return false;
    };

    if (!tryApplyPending() && slot && typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver(() => {
            if (document.querySelector('.goog-te-combo')) {
                tryApplyPending();
                syncLangButtonLabel();
                observer.disconnect();
            }
        });
        observer.observe(slot, { childList: true, subtree: true });
    }
    syncLangButtonLabel();
};

const langToggleBtn = document.getElementById('langToggle');
const mobileLangToggleBtn = document.getElementById('mobileLangToggle');
if (langToggleBtn) langToggleBtn.addEventListener('click', toggleLanguage);
if (mobileLangToggleBtn) mobileLangToggleBtn.addEventListener('click', toggleLanguage);

const menuToggle = document.querySelector('.menu-toggle');
const mobileMenu = document.querySelector('.mobile-menu');

menuToggle.addEventListener('click', () => {
    mobileMenu.classList.toggle('active');
});

document.querySelectorAll('.mobile-menu a').forEach(link => {
    link.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
    });
});

window.addEventListener('scroll', () => {
    const nav = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        nav.classList.add('scrolled');
    } else {
        nav.classList.remove('scrolled');
    }
});

const revealElements = document.querySelectorAll('.reveal');
const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.1 });

revealElements.forEach(el => revealObserver.observe(el));

function renderProjects() {
    const container = document.getElementById('projectsContainer');
    if (!container) return;
    const header = container.querySelector('.table-header');
    container.innerHTML = '';
    if (header) container.appendChild(header);

    projectsData.forEach(proj => {
        const row = document.createElement('div');
        row.className = 'project-row';

        let techHTML = proj.tech.slice(0, 3).map(tech => `<span class="tech-pill notranslate" translate="no">${tech}</span>`).join('');
        if (proj.tech.length > 3) {
            techHTML += `<span class="tech-pill notranslate" translate="no">+${proj.tech.length - 3}</span>`;
        }

        let linksHTML = '';
        if (proj.liveUrl) linksHTML += `<a href="${proj.liveUrl}" target="_blank" rel="noopener noreferrer" class="link-icon notranslate" translate="no" onclick="event.stopPropagation()">[LIV]</a>`;
        if (proj.githubUrl) linksHTML += `<a href="${proj.githubUrl}" target="_blank" rel="noopener noreferrer" class="link-icon notranslate" translate="no" onclick="event.stopPropagation()">[SRC]</a>`;

        let featuresHTML = proj.features.map(f => `<li>${f}</li>`).join('');
        const hasImg = proj.screenshots && proj.screenshots.length > 0;
        let thumbHTML = hasImg
            ? `<div class="proj-thumb notranslate" translate="no"><img src="${proj.screenshots[0]}" alt="${proj.name}" class="proj-thumb-img"><span class="proj-thumb-badge">${proj.icon}</span></div>`
            : `<div class="proj-thumb proj-thumb-placeholder notranslate" translate="no"><span class="proj-icon-text">${proj.icon}</span></div>`;

        let imgHTML = hasImg
            ? `<div class="detail-media-card"><div class="detail-media-bar notranslate" translate="no"><span>${proj.icon} // ${proj.name}</span></div><img src="${proj.screenshots[0]}" alt="${proj.name}" class="detail-img"></div>`
            : `<div class="detail-media-card detail-media-placeholder"><div class="detail-media-bar notranslate" translate="no"><span>${proj.icon} // ${proj.name}</span></div><div class="placeholder-box ruled-bg"><span class="placeholder-icon notranslate" translate="no">${proj.icon}</span><span class="placeholder-title notranslate" translate="no">${proj.name}</span></div></div>`;

        row.innerHTML = `
            <div class="project-main">
                <div class="col-num notranslate" translate="no">0${proj.id}</div>
                <div class="col-name">
                    ${thumbHTML}
                    <div class="proj-title-wrap">
                        <span class="proj-title-text notranslate" translate="no">${proj.name}</span>
                        <span class="proj-code-tag notranslate" translate="no">[${proj.icon}]</span>
                    </div>
                </div>
                <div class="col-tech">${techHTML}</div>
                <div class="col-status"><span class="status-badge notranslate" translate="no">${proj.liveUrl ? 'LIVE' : 'LOCAL'}</span></div>
                <div class="col-links">${linksHTML}</div>
            </div>
            <div class="project-detail">
                <div class="detail-info">
                    <p class="detail-desc">${proj.desc}</p>
                    <ul class="detail-features">${featuresHTML}</ul>
                </div>
                <div class="detail-media">
                    ${imgHTML}
                </div>
            </div>
        `;

        const mainRow = row.querySelector('.project-main');
        const detailRow = row.querySelector('.project-detail');

        mainRow.addEventListener('click', () => {
            const isActive = detailRow.classList.contains('active');
            
            document.querySelectorAll('.project-detail').forEach(d => d.classList.remove('active'));
            document.querySelectorAll('.project-main').forEach(m => m.classList.remove('active'));

            if (!isActive) {
                detailRow.classList.add('active');
                mainRow.classList.add('active');
            }
        });

        container.appendChild(row);
    });
}

const roles = [
    "Full-Stack Developer",
    "AI Enthusiast",
    "Problem Solver",
    "Java Developer",
    "Go Developer"
];
let roleIndex = 0;
let charIndex = 0;
let isDeleting = false;
let typeSpeed = 100;
const typewriterEl = document.getElementById('typewriter');

function type() {
    if (!typewriterEl) return;
    const currentRole = roles[roleIndex];
    
    if (isDeleting) {
        typewriterEl.textContent = currentRole.substring(0, charIndex - 1);
        charIndex--;
        typeSpeed = 50;
    } else {
        typewriterEl.textContent = currentRole.substring(0, charIndex + 1);
        charIndex++;
        typeSpeed = 100;
    }

    if (!isDeleting && charIndex === currentRole.length) {
        isDeleting = true;
        typeSpeed = 2000;
    } else if (isDeleting && charIndex === 0) {
        isDeleting = false;
        roleIndex = (roleIndex + 1) % roles.length;
        typeSpeed = 500;
    }

    setTimeout(type, typeSpeed);
}

renderProjects();
syncLangButtonLabel();
setTimeout(type, 1000);

function initShoutboxControls() {
    const appUrl = 'app/index.php';
    if (openShoutboxLink) openShoutboxLink.href = appUrl;
    document.querySelectorAll('[data-app-link]').forEach((a) => {
        a.href = appUrl;
    });

    if (shoutboxFrame && !shoutboxFrame.getAttribute('src')) {
        shoutboxFrame.setAttribute('src', appUrl);
    }

    if (reloadShoutboxBtn && shoutboxFrame) {
        reloadShoutboxBtn.addEventListener('click', () => {
            try {
                shoutboxFrame.contentWindow.location.reload();
            } catch (_) {
                shoutboxFrame.setAttribute('src', `${appUrl}?v=${Date.now()}`);
            }
        });
    }
}

initShoutboxControls();

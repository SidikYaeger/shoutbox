<?php
/**
 * Personal Page (Individu)
 * Proyek: Manajemen Proyek (ManPro) - Semester 5 Telkom University
 * Desain: Retro Desktop Operating System (Inspirasi OliviaOS 96 / oliviaarents.com)
 * Tema Visual: Microsoft Windows XP (Bliss Default Wallpaper)
 * 
 * Pengembang: Muhammad Adirajasa Gumilar (103012400224) - Route: m4
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');

// 1. Memuat identitas mahasiswa (Wajib sesuai spesifikasi kelompok ManPro)
$identityPath = __DIR__ . '/identity.php';
if (file_exists($identityPath)) {
    require_once $identityPath;
}

// 2. Memuat dataset modular profil & portofolio
$profileDataFile = __DIR__ . '/profile_data.php';
$data = file_exists($profileDataFile) ? require $profileDataFile : [];

// Ekstraksi data
$profile     = $data['profile'] ?? [];
$highlights  = $data['highlights'] ?? [];
$education   = $data['education'] ?? [];
$experience  = $data['experience'] ?? [];
$skills      = $data['skills'] ?? ['technical' => [], 'non_technical' => []];
$portfolio   = $data['portfolio'] ?? [];
$sharedApp   = $data['shared_app'] ?? [];
$contact     = $data['contact'] ?? [];

// Helper pembersih output XSS
function e($val) {
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
}

$cssFile = __DIR__ . '/assets/css/style.css';
$cssVersion = file_exists($cssFile) ? filemtime($cssFile) : time();
$jsFile = __DIR__ . '/assets/js/main.js';
$jsVersion = file_exists($jsFile) ? filemtime($jsFile) : time();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Personal Page <?= e($profile['name'] ?? 'Muhammad Adirajasa Gumilar') ?> - Mahasiswa Informatika Telkom University (AdiraOS XP Edition).">
    <title><?= e($profile['name'] ?? 'Muhammad Adirajasa Gumilar') ?> | AdiraOS XP Personal Edition</title>

    <!-- Stylesheet External (cache-busted) -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= $cssVersion ?>">
</head>
<body>

    <!-- =========================================================================
         1. BANNER SERVED_BY (Spesifikasi Wajib Kelompok ManPro)
         ========================================================================= -->
    <?php
    $servedByPath = __DIR__ . '/app/partials/served_by.php';
    if (file_exists($servedByPath)) {
        include $servedByPath;
    } else {
        $displayName = defined('MEMBER_NAMA') ? MEMBER_NAMA : ($profile['name'] ?? 'Muhammad Adirajasa Gumilar');
        $displayNim  = defined('MEMBER_NIM')  ? MEMBER_NIM  : ($profile['nim'] ?? '103012400224');
        $displayRole = defined('MEMBER_ROUTE') ? MEMBER_ROUTE : ($profile['role'] ?? 'm4');
        ?>
        <aside class="served-by-banner" aria-label="Server Attribution Banner">
          <div class="served-by-container">
            <div class="served-by-content">
              <span class="served-by-indicator" aria-hidden="true">
                <span class="ping-dot"></span>
              </span>
              <span class="served-by-text">
                Anda dilayani oleh laman <strong><?= e($displayName) ?></strong> (<?= e($displayNim) ?>)
              </span>
              <span class="served-by-badge"><?= e(strtoupper($displayRole)) ?></span>
            </div>
            <div class="served-by-meta" style="font-size: 10px; color: #93c5fd;">
              <span>Node Route: <?= e($displayRole) ?> &bull; Cluster Active</span>
            </div>
          </div>
        </aside>
        <?php
    }
    ?>

    <!-- =========================================================================
         2. DESKTOP WORKSPACE (Windows XP Bliss Wallpaper & Desktop Icons)
         ========================================================================= -->
    <main id="xp-desktop" class="xp-desktop" style="background-image: url('assets/images/bliss.jpg');" role="main" aria-label="Desktop Workspace">

        <!-- Grid Icon Desktop -->
        <div class="xp-desktop-icons" role="region" aria-label="Desktop Icons">

            <!-- 1. My Computer -->
            <button type="button" class="xp-desktop-icon" data-window="win-system" title="Double click to open System Properties">
                <div class="xp-icon-graphic" aria-hidden="true">
                    <svg width="38" height="38" viewBox="0 0 48 48" fill="none">
                        <rect x="6" y="6" width="36" height="26" rx="2" fill="#D3D9E2" stroke="#4B5563" stroke-width="2"/>
                        <rect x="9" y="9" width="30" height="20" fill="#1E40AF"/>
                        <polygon points="12,24 22,14 36,26" fill="#3B82F6"/>
                        <rect x="20" y="32" width="8" height="6" fill="#9CA3AF" stroke="#4B5563" stroke-width="1.5"/>
                        <path d="M14 38H34" stroke="#4B5563" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="xp-icon-label">My Computer</span>
            </button>

            <!-- 2. About Me (Notepad) -->
            <button type="button" class="xp-desktop-icon" data-window="win-about" title="Double click to open About Adira">
                <div class="xp-icon-graphic" aria-hidden="true">
                    <svg width="38" height="38" viewBox="0 0 48 48" fill="none">
                        <path d="M10 6C10 4.89543 10.8954 4 12 4H30L40 14V42C40 43.1046 39.1046 44 38 44H12C10.8954 44 10 43.1046 10 42V6Z" fill="#F8FAFC" stroke="#64748B" stroke-width="2"/>
                        <path d="M30 4V14H40" fill="#CBD5E1" stroke="#64748B" stroke-width="1.5"/>
                        <line x1="16" y1="18" x2="34" y2="18" stroke="#0284C7" stroke-width="2" stroke-linecap="round"/>
                        <line x1="16" y1="24" x2="34" y2="24" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"/>
                        <line x1="16" y1="29" x2="34" y2="29" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"/>
                        <line x1="16" y1="34" x2="28" y2="34" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="xp-icon-label">About_Adira.txt</span>
            </button>

            <!-- 3. My Projects (Folder) -->
            <button type="button" class="xp-desktop-icon" data-window="win-projects" title="Double click to open Projects Folder">
                <div class="xp-icon-graphic" aria-hidden="true">
                    <svg width="38" height="38" viewBox="0 0 48 48" fill="none">
                        <path d="M6 14C6 12.8954 6.89543 12 8 12H18L22 16H40C41.1046 16 42 16.8954 42 18V38C42 39.1046 41.1046 40 40 40H8C6.89543 40 6 39.1046 6 38V14Z" fill="#FBBF24" stroke="#D97706" stroke-width="2"/>
                        <path d="M6 20H42V38C42 39.1046 41.1046 40 40 40H8C6.89543 40 6 39.1046 6 38V20Z" fill="#FDE68A" stroke="#D97706" stroke-width="1.5"/>
                        <circle cx="24" cy="30" r="4" fill="#2563EB"/>
                    </svg>
                </div>
                <span class="xp-icon-label">My Projects</span>
            </button>

            <!-- 4. Skills & Tech Stack -->
            <button type="button" class="xp-desktop-icon" data-window="win-skills" title="Double click to open Skills & Tech">
                <div class="xp-icon-graphic" aria-hidden="true">
                    <svg width="38" height="38" viewBox="0 0 48 48" fill="none">
                        <path d="M10 6C10 4.89543 10.8954 4 12 4H30L40 14V42C40 43.1046 39.1046 44 38 44H12C10.8954 44 10 43.1046 10 42V6Z" fill="#F8FAFC" stroke="#64748B" stroke-width="2"/>
                        <rect x="15" y="26" width="4" height="12" fill="#10B981"/>
                        <rect x="22" y="20" width="4" height="18" fill="#3B82F6"/>
                        <rect x="29" y="15" width="4" height="23" fill="#8B5CF6"/>
                    </svg>
                </div>
                <span class="xp-icon-label">Skills_&amp;_Tech.doc</span>
            </button>

            <!-- 5. Education & Experience -->
            <button type="button" class="xp-desktop-icon" data-window="win-education" title="Double click to open Education & Experience">
                <div class="xp-icon-graphic" aria-hidden="true">
                    <svg width="38" height="38" viewBox="0 0 48 48" fill="none">
                        <path d="M10 6C10 4.89543 10.8954 4 12 4H30L40 14V42C40 43.1046 39.1046 44 38 44H12C10.8954 44 10 43.1046 10 42V6Z" fill="#F8FAFC" stroke="#64748B" stroke-width="2"/>
                        <polygon points="24,14 36,20 24,26 12,20" fill="#1E3A8A"/>
                        <path d="M16 22.5V30C16 32 20 34 24 34C28 34 32 32 32 30V22.5" stroke="#1E3A8A" stroke-width="1.5" fill="none"/>
                        <line x1="36" y1="20" x2="36" y2="30" stroke="#F59E0B" stroke-width="1.5"/>
                    </svg>
                </div>
                <span class="xp-icon-label">Education_Exp.txt</span>
            </button>

            <!-- 6. Shared App (Shoutbox) -->
            <button type="button" class="xp-desktop-icon" data-window="win-shoutbox" title="Double click to launch Shoutbox App">
                <div class="xp-icon-graphic" aria-hidden="true">
                    <svg width="38" height="38" viewBox="0 0 48 48" fill="none">
                        <rect x="6" y="8" width="36" height="32" rx="3" fill="#0284C7" stroke="#0369A1" stroke-width="2"/>
                        <rect x="10" y="12" width="28" height="6" fill="#38BDF8"/>
                        <polygon points="18,22 30,30 18,38" fill="#FACC15"/>
                    </svg>
                </div>
                <span class="xp-icon-label">Shoutbox.exe</span>
            </button>

            <!-- 7. Contact Adira (Mail) -->
            <button type="button" class="xp-desktop-icon" data-window="win-contact" title="Double click to send mail or connect">
                <div class="xp-icon-graphic" aria-hidden="true">
                    <svg width="38" height="38" viewBox="0 0 48 48" fill="none">
                        <rect x="6" y="10" width="36" height="28" rx="2" fill="#F8FAFC" stroke="#0284C7" stroke-width="2"/>
                        <polyline points="6,12 24,26 42,12" stroke="#EF4444" stroke-width="2"/>
                        <polygon points="32,14 40,14 40,22" fill="#3B82F6"/>
                    </svg>
                </div>
                <span class="xp-icon-label">Contact_Adira.eml</span>
            </button>

            <!-- 8. Recycle Bin -->
            <button type="button" class="xp-desktop-icon" data-window="win-recycle" title="Double click to open Recycle Bin">
                <div class="xp-icon-graphic" aria-hidden="true">
                    <svg width="38" height="38" viewBox="0 0 48 48" fill="none">
                        <rect x="12" y="14" width="24" height="26" rx="2" fill="#93C5FD" stroke="#1D4ED8" stroke-width="2"/>
                        <ellipse cx="24" cy="14" rx="12" ry="4" fill="#BFDBFE" stroke="#1D4ED8" stroke-width="1.5"/>
                        <path d="M19 22L24 17L29 22" stroke="#10B981" stroke-width="2" stroke-linecap="round"/>
                        <path d="M24 18V30" stroke="#10B981" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="xp-icon-label">Recycle Bin</span>
            </button>

        </div>

        <!-- =====================================================================
             3. FLOATING WINDOWS (XP Window Manager)
             ===================================================================== -->

        <!-- -----------------------------------------------------------------
             WINDOW 1: About Adira (Notepad)
             ----------------------------------------------------------------- -->
        <article class="xp-window" id="win-about" style="width: 580px; height: 440px;" aria-labelledby="win-about-title">
            <header class="xp-window-titlebar">
                <div class="xp-window-title" id="win-about-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 2H16L20 6V22H4V2Z" fill="#fff"/><path d="M16 2V6H20" fill="#ccc"/><line x1="7" y1="10" x2="17" y2="10" stroke="#000" stroke-width="1.5"/><line x1="7" y1="14" x2="17" y2="14" stroke="#000" stroke-width="1.5"/></svg>
                    <span>About_Adira.txt - Notepad</span>
                </div>
                <div class="xp-window-controls">
                    <button type="button" class="xp-win-btn xp-win-btn-min" aria-label="Minimize" title="Minimize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="8" x2="9" y2="8" stroke="#fff" stroke-width="2"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-max" aria-label="Maximize" title="Maximize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><rect x="1" y="1" width="8" height="8" stroke="#fff" stroke-width="1.5" fill="none"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-close" aria-label="Close" title="Close">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="1" x2="9" y2="9" stroke="#fff" stroke-width="1.5"/><line x1="9" y1="1" x2="1" y2="9" stroke="#fff" stroke-width="1.5"/></svg>
                    </button>
                </div>
            </header>

            <nav class="xp-window-menubar">
                <span class="xp-menu-item"><u>F</u>ile</span>
                <span class="xp-menu-item"><u>E</u>dit</span>
                <span class="xp-menu-item">F<u>o</u>rmat</span>
                <span class="xp-menu-item"><u>V</u>iew</span>
                <span class="xp-menu-item"><u>H</u>elp</span>
            </nav>

            <div class="xp-window-content">
                <?php if (!empty($profile['avatar_path']) && file_exists(__DIR__ . '/' . $profile['avatar_path'])): ?>
                <div style="background: #eef2ff; border-bottom: 1px solid #cbd5e1; padding: 12px 16px; display: flex; align-items: center; gap: 14px;">
                    <div style="width: 76px; height: 76px; flex-shrink: 0; aspect-ratio: 1 / 1; border: 2px solid #3b82f6; border-radius: 4px; overflow: hidden; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.15);">
                        <img src="<?= e($profile['avatar_path']) ?>" alt="<?= e($profile['name'] ?? 'Foto Profil') ?>" style="width: 100%; height: 100%; object-fit: cover; aspect-ratio: 1 / 1; display: block;">
                    </div>
                    <div>
                        <div style="font-size: 13px; font-weight: bold; color: #1e3a8a;"><?= e($profile['name'] ?? '') ?></div>
                        <div style="font-size: 11px; color: #475569; margin-top: 2px;">NIM: <?= e($profile['nim'] ?? '') ?> &bull; <?= e($profile['status_badge'] ?? '') ?></div>
                        <div style="font-size: 10px; color: #64748b; margin-top: 2px; font-style: italic;">"<?= e($profile['hero_tagline'] ?? '') ?>"</div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="xp-notepad-paper">
======================================================================
ADIRAOS XP [Version 2026.SP3]
PERSONAL PROFILE &amp; SYSTEM SPECIFICATION
AUTHOR: <?= e($profile['name'] ?? 'Muhammad Adirajasa Gumilar') ?> (<?= e($profile['short_name'] ?? 'Adira') ?>)
NIM   : <?= e($profile['nim'] ?? '103012400224') ?> | ROUTE: <?= e($profile['role'] ?? 'm4') ?> | TELKOM UNIVERSITY
======================================================================

<span class="section-header">[ IDENTITAS UTAMA ]</span>
Nama Lengkap : <?= e($profile['name'] ?? 'Muhammad Adirajasa Gumilar') ?>

Nama Panggilan: <?= e($profile['short_name'] ?? 'Adira') ?>

Status       : <?= e($profile['status_badge'] ?? 'Semester 5 • Telkom University') ?>

Program Studi: S1 Informatika (Informatics Engineering)
Lokasi       : <?= e($profile['location'] ?? 'Bandung, Indonesia') ?>

Email Resmi  : <?= e($contact['email'] ?? 'adirajasag@gmail.com') ?>


<span class="section-header">[ TAGLINE PERSONAL ]</span>
"<?= e($profile['hero_tagline'] ?? 'Bridging basic statistics, applied mathematics for machine learning, and clean software engineering.') ?>"

<span class="section-header">[ BIOGRAFI SINGKAT ]</span>
<?php foreach (($profile['bio_paragraphs'] ?? []) as $para): ?>
<?= e($para) . "\n\n" ?>
<?php endforeach; ?>

<span class="section-header">[ SOROTAN KUNCI (HIGHLIGHTS) ]</span>
<?php foreach ($highlights as $hl): ?>
• <?= e($hl) . "\n" ?>
<?php endforeach; ?>

----------------------------------------------------------------------
Gunakan Desktop Shortcuts untuk membuka My Projects, Skills, atau Shoutbox.
                </div>
            </div>

            <footer class="xp-window-statusbar">
                <div class="xp-status-pane">Ln 32, Col 1</div>
                <div class="xp-status-pane">100%</div>
                <div class="xp-status-pane">Windows (CRLF)</div>
                <div class="xp-status-pane">UTF-8</div>
            </footer>
        </article>

        <!-- -----------------------------------------------------------------
             WINDOW 2: My Projects (Windows Explorer)
             ----------------------------------------------------------------- -->
        <article class="xp-window" id="win-projects" style="width: 660px; height: 480px; display: none;" aria-labelledby="win-proj-title">
            <header class="xp-window-titlebar">
                <div class="xp-window-title" id="win-proj-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M2 5C2 3.89543 2.89543 3 4 3H9L11 5H20C21.1046 5 22 5.89543 22 7V19C22 20.1046 21.1046 21 20 21H4C2.89543 21 2 20.1046 2 19V5Z" fill="#FBBF24"/><path d="M2 8H22V19C22 20.1046 21.1046 21 20 21H4C2.89543 21 2 20.1046 2 19V8Z" fill="#FDE68A"/></svg>
                    <span>C:\Users\Adira\Documents\My Projects</span>
                </div>
                <div class="xp-window-controls">
                    <button type="button" class="xp-win-btn xp-win-btn-min" aria-label="Minimize" title="Minimize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="8" x2="9" y2="8" stroke="#fff" stroke-width="2"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-max" aria-label="Maximize" title="Maximize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><rect x="1" y="1" width="8" height="8" stroke="#fff" stroke-width="1.5" fill="none"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-close" aria-label="Close" title="Close">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="1" x2="9" y2="9" stroke="#fff" stroke-width="1.5"/><line x1="9" y1="1" x2="1" y2="9" stroke="#fff" stroke-width="1.5"/></svg>
                    </button>
                </div>
            </header>

            <nav class="xp-window-menubar">
                <span class="xp-menu-item"><u>F</u>ile</span>
                <span class="xp-menu-item"><u>E</u>dit</span>
                <span class="xp-menu-item"><u>V</u>iew</span>
                <span class="xp-menu-item"><u>F</u>avorites</span>
                <span class="xp-menu-item"><u>T</u>ools</span>
                <span class="xp-menu-item"><u>H</u>elp</span>
            </nav>

            <div class="xp-window-toolbar">
                <button type="button" class="xp-tool-btn">⬅ Back</button>
                <button type="button" class="xp-tool-btn">➡ Forward</button>
                <button type="button" class="xp-tool-btn">⬆ Up</button>
                <div class="xp-address-bar">
                    <span class="xp-address-label">Address:</span>
                    <input type="text" class="xp-address-input" value="C:\Users\Adira\Documents\My Projects" readonly>
                </div>
            </div>

            <div class="xp-window-content">
                <div class="xp-explorer-layout">
                    <!-- Left Sidebar (XP Explorer Tasks) -->
                    <aside class="xp-explorer-sidebar">
                        <div class="xp-sidebar-box">
                            <div class="xp-sidebar-header">
                                <span>Project Tasks</span>
                            </div>
                            <ul class="xp-sidebar-links">
                                <li><button type="button" onclick="window.xpOpenWindow('win-about')">📄 View Profile</button></li>
                                <li><button type="button" onclick="window.xpOpenWindow('win-skills')">📊 View Skills</button></li>
                                <li><button type="button" onclick="window.xpOpenWindow('win-shoutbox')">🚀 Run Shoutbox</button></li>
                            </ul>
                        </div>
                        <div class="xp-sidebar-box">
                            <div class="xp-sidebar-header">
                                <span>Details</span>
                            </div>
                            <div style="padding: 8px; font-size: 11px; color: #333;">
                                <strong>My Projects</strong><br>
                                File Folder<br>
                                3 item(s) terpasang
                            </div>
                        </div>
                    </aside>

                    <!-- Right Explorer Items -->
                    <div class="xp-explorer-main">
                        <?php foreach ($portfolio as $proj): ?>
                        <div class="xp-file-item">
                            <div class="xp-file-item-icon">
                                <?php 
                                $iconType = $proj['icon_type'] ?? '';
                                if ($iconType === 'chicken'): ?>
                                    <!-- Poultry Derby Chicken Placeholder Icon -->
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                                        <rect x="2" y="2" width="32" height="32" rx="4" fill="#FEF3C7" stroke="#F59E0B" stroke-width="1.5"/>
                                        <!-- Comb -->
                                        <path d="M14 9C14 7.5 15.5 6.5 17 7.5C18 6 20 6 20.5 7.5C21.5 7 23 8 22.5 10" fill="#EF4444" stroke="#DC2626" stroke-width="1" stroke-linecap="round"/>
                                        <!-- Head & Body -->
                                        <circle cx="17" cy="14" r="5" fill="#FDE047" stroke="#CA8A04" stroke-width="1"/>
                                        <path d="M12 17C12 14.5 16 13 19 13C24 13 26 16 26 21C26 25 21 26 17 26C13.5 26 12 23 12 17Z" fill="#FACC15" stroke="#CA8A04" stroke-width="1"/>
                                        <!-- Eye -->
                                        <circle cx="15" cy="13" r="1" fill="#1F2937"/>
                                        <!-- Beak -->
                                        <polygon points="12,14 8,16 12,17" fill="#F97316"/>
                                        <!-- Wattle -->
                                        <path d="M13 17C13 18.5 12 19 11.5 18" stroke="#EF4444" stroke-width="1.5" stroke-linecap="round"/>
                                        <!-- Wing -->
                                        <path d="M17 18C20 18 22 20 21 23C20 24 17 24 16 21" fill="#EAB308" stroke="#CA8A04" stroke-width="1"/>
                                        <!-- Legs -->
                                        <line x1="16" y1="26" x2="15" y2="30" stroke="#EA580C" stroke-width="1.5" stroke-linecap="round"/>
                                        <line x1="19" y1="26" x2="20" y2="30" stroke="#EA580C" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                <?php elseif ($iconType === 'brain'): ?>
                                    <!-- Fuzzy Logic / AI Brain Placeholder Icon -->
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                                        <rect x="2" y="2" width="32" height="32" rx="4" fill="#F3E8FF" stroke="#A855F7" stroke-width="1.5"/>
                                        <!-- Brain hemispheres -->
                                        <path d="M17 10C14.5 10 12.5 12 12.5 14.5C10.5 15.5 10 18 11.5 20C10.5 22 12 24.5 14 25C15 25.5 16.5 25 17 24V10Z" fill="#D8B4FE" stroke="#9333EA" stroke-width="1.2"/>
                                        <path d="M19 10C21.5 10 23.5 12 23.5 14.5C25.5 15.5 26 18 24.5 20C25.5 22 24 24.5 22 25C21 25.5 19.5 25 19 24V10Z" fill="#C084FC" stroke="#9333EA" stroke-width="1.2"/>
                                        <!-- Neural pulses -->
                                        <circle cx="15" cy="15" r="1.5" fill="#7E22CE"/>
                                        <circle cx="21" cy="15" r="1.5" fill="#7E22CE"/>
                                        <line x1="15" y1="15" x2="19" y2="19" stroke="#7E22CE" stroke-width="1"/>
                                        <circle cx="19" cy="19" r="1.5" fill="#7E22CE"/>
                                    </svg>
                                <?php elseif ($iconType === 'research'): ?>
                                    <!-- Research / NLP Summary Placeholder Icon -->
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                                        <rect x="2" y="2" width="32" height="32" rx="4" fill="#E0F2FE" stroke="#0284C7" stroke-width="1.5"/>
                                        <!-- Document sheet -->
                                        <path d="M10 8C10 7 11 6 12 6H20L25 11V26C25 27 24 28 23 28H12C11 28 10 27 10 26V8Z" fill="#FFFFFF" stroke="#0284C7" stroke-width="1.2"/>
                                        <polyline points="20,6 20,11 25,11" fill="#BAE6FD" stroke="#0284C7" stroke-width="1"/>
                                        <!-- Text lines -->
                                        <line x1="13" y1="14" x2="21" y2="14" stroke="#38BDF8" stroke-width="1.5" stroke-linecap="round"/>
                                        <line x1="13" y1="18" x2="22" y2="18" stroke="#94A3B8" stroke-width="1.2" stroke-linecap="round"/>
                                        <line x1="13" y1="22" x2="18" y2="22" stroke="#94A3B8" stroke-width="1.2" stroke-linecap="round"/>
                                        <!-- Magnifier -->
                                        <circle cx="22" cy="22" r="3.5" fill="#FDE047" stroke="#EA580C" stroke-width="1.2"/>
                                        <line x1="24.5" y1="24.5" x2="28" y2="28" stroke="#EA580C" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                <?php else: ?>
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                                        <rect x="4" y="6" width="28" height="24" rx="2" fill="#E2E8F0" stroke="#475569" stroke-width="1.5"/>
                                        <rect x="7" y="9" width="22" height="14" fill="#0284C7"/>
                                        <polygon points="12,18 16,13 22,20" fill="#38BDF8"/>
                                    </svg>
                                <?php endif; ?>
                            </div>
                            <div class="xp-file-item-body">
                                <h4 class="xp-file-item-title">
                                    <?= e($proj['title']) ?>
                                    <span class="xp-badge xp-badge-category"><?= e($proj['category']) ?></span>
                                </h4>
                                <p class="xp-file-item-desc"><?= e($proj['description']) ?></p>

                                <div class="xp-file-item-tags">
                                    <?php foreach ($proj['tech_stack'] as $t): ?>
                                    <span class="xp-tag-pill"><?= e($t) ?></span>
                                    <?php endforeach; ?>
                                </div>

                                <?php if (!empty($proj['highlights'])): ?>
                                <ul class="xp-highlights-list">
                                    <?php foreach ($proj['highlights'] as $hl): ?>
                                    <li><?= e($hl) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <footer class="xp-window-statusbar">
                <div class="xp-status-pane">3 object(s)</div>
                <div class="xp-status-pane">Cluster Node: m4</div>
                <div class="xp-status-pane">My Computer</div>
            </footer>
        </article>

        <!-- -----------------------------------------------------------------
             WINDOW 3: Skills & Technologies (WordPad)
             ----------------------------------------------------------------- -->
        <article class="xp-window" id="win-skills" style="width: 600px; height: 460px; display: none;" aria-labelledby="win-skills-title">
            <header class="xp-window-titlebar">
                <div class="xp-window-title" id="win-skills-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 2H16L20 6V22H4V2Z" fill="#3B82F6"/><line x1="8" y1="12" x2="16" y2="12" stroke="#fff" stroke-width="2"/><line x1="8" y1="16" x2="16" y2="16" stroke="#fff" stroke-width="2"/></svg>
                    <span>Skills_and_Competencies.doc - WordPad</span>
                </div>
                <div class="xp-window-controls">
                    <button type="button" class="xp-win-btn xp-win-btn-min" aria-label="Minimize" title="Minimize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="8" x2="9" y2="8" stroke="#fff" stroke-width="2"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-max" aria-label="Maximize" title="Maximize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><rect x="1" y="1" width="8" height="8" stroke="#fff" stroke-width="1.5" fill="none"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-close" aria-label="Close" title="Close">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="1" x2="9" y2="9" stroke="#fff" stroke-width="1.5"/><line x1="9" y1="1" x2="1" y2="9" stroke="#fff" stroke-width="1.5"/></svg>
                    </button>
                </div>
            </header>

            <nav class="xp-window-menubar">
                <span class="xp-menu-item"><u>F</u>ile</span>
                <span class="xp-menu-item"><u>E</u>dit</span>
                <span class="xp-menu-item"><u>V</u>iew</span>
                <span class="xp-menu-item"><u>I</u>nsert</span>
                <span class="xp-menu-item">F<u>o</u>rmat</span>
                <span class="xp-menu-item"><u>H</u>elp</span>
            </nav>

            <div class="xp-window-content">
                <h3 style="color: #003399; font-size: 14px; margin-bottom: 8px; border-bottom: 1px solid #7f9db9; padding-bottom: 4px;">
                    1. Keahlian Teknis (Technical Competencies)
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 8px; margin-bottom: 16px;">
                    <?php foreach (($skills['technical'] ?? []) as $tSkill): ?>
                    <div style="background: #f8fafc; border: 1px solid #cbd5e1; padding: 8px; border-radius: 3px;">
                        <div style="font-weight: bold; font-size: 11px; color: #1e293b;"><?= e($tSkill['name']) ?></div>
                        <div style="display: flex; justify-content: space-between; font-size: 10px; color: #64748b; margin-top: 4px;">
                            <span>Kategori: <?= e($tSkill['category']) ?></span>
                            <span class="xp-badge"><?= e($tSkill['level']) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <h3 style="color: #003399; font-size: 14px; margin-bottom: 8px; border-bottom: 1px solid #7f9db9; padding-bottom: 4px;">
                    2. Keahlian Non-Teknis &amp; Analitis (Soft Skills)
                </h3>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <?php foreach (($skills['non_technical'] ?? []) as $ntSkill): ?>
                    <div style="background: #fafaf9; border-left: 3px solid #2563eb; padding: 6px 10px; border-radius: 1px;">
                        <strong style="color: #0f172a; font-size: 11px;"><?= e($ntSkill['name']) ?></strong>
                        <p style="font-size: 11px; color: #475569; margin-top: 2px;"><?= e($ntSkill['desc']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <footer class="xp-window-statusbar">
                <div class="xp-status-pane">For Help, press F1</div>
                <div class="xp-status-pane">Page 1 of 1</div>
            </footer>
        </article>

        <!-- -----------------------------------------------------------------
             WINDOW 4: Education & Experience (Notepad)
             ----------------------------------------------------------------- -->
        <article class="xp-window" id="win-education" style="width: 580px; height: 440px; display: none;" aria-labelledby="win-edu-title">
            <header class="xp-window-titlebar">
                <div class="xp-window-title" id="win-edu-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 2H16L20 6V22H4V2Z" fill="#fff"/><polygon points="12,7 18,10 12,13 6,10" fill="#1E3A8A"/></svg>
                    <span>Education_and_Experience.txt - Notepad</span>
                </div>
                <div class="xp-window-controls">
                    <button type="button" class="xp-win-btn xp-win-btn-min" aria-label="Minimize" title="Minimize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="8" x2="9" y2="8" stroke="#fff" stroke-width="2"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-max" aria-label="Maximize" title="Maximize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><rect x="1" y="1" width="8" height="8" stroke="#fff" stroke-width="1.5" fill="none"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-close" aria-label="Close" title="Close">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="1" x2="9" y2="9" stroke="#fff" stroke-width="1.5"/><line x1="9" y1="1" x2="1" y2="9" stroke="#fff" stroke-width="1.5"/></svg>
                    </button>
                </div>
            </header>

            <nav class="xp-window-menubar">
                <span class="xp-menu-item"><u>F</u>ile</span>
                <span class="xp-menu-item"><u>E</u>dit</span>
                <span class="xp-menu-item">F<u>o</u>rmat</span>
                <span class="xp-menu-item"><u>V</u>iew</span>
                <span class="xp-menu-item"><u>H</u>elp</span>
            </nav>

            <div class="xp-window-content">
                <div class="xp-notepad-paper">
======================================================================
REKAM JEJAK PENDIDIKAN &amp; PENGALAMAN AKADEMIK
MAHASISWA: <?= e($profile['name'] ?? 'Muhammad Adirajasa Gumilar') ?> (<?= e($profile['nim'] ?? '103012400224') ?>)
======================================================================

<span class="section-header">[ 1. RIWAYAT PENDIDIKAN ]</span>
<?php foreach ($education as $edu): ?>
INSTITUSI : <?= e($edu['institution']) . "\n" ?>
PROGRAM   : <?= e($edu['degree']) . "\n" ?>
PERIODE   : <?= e($edu['period']) ?> (Status: <?= e($edu['status']) ?>)
CATATAN   : <?= e($edu['notes']) . "\n\n" ?>
<?php endforeach; ?>

<span class="section-header">[ 2. PENGALAMAN AKADEMIK &amp; KEPANITIAAN ]</span>
<?php foreach ($experience as $exp): ?>
PERAN     : <?= e($exp['role']) . "\n" ?>
ORGANISASI: <?= e($exp['organization']) . "\n" ?>
TIPE      : <?= e($exp['type']) ?> | PERIODE: <?= e($exp['period']) . "\n" ?>
DESKRIPSI : <?= e($exp['description']) . "\n" ?>
TAGS      : <?= e(implode(', ', $exp['tags'] ?? [])) . "\n\n" ?>
<?php endforeach; ?>
----------------------------------------------------------------------
Dokumen terverifikasi oleh Sistem Akademik Informatics Telkom University.
                </div>
            </div>

            <footer class="xp-window-statusbar">
                <div class="xp-status-pane">Ln 28, Col 1</div>
                <div class="xp-status-pane">Windows (CRLF)</div>
                <div class="xp-status-pane">UTF-8</div>
            </footer>
        </article>

        <!-- -----------------------------------------------------------------
             WINDOW 5: Shoutbox Group Application (Live Embedded Window)
             ----------------------------------------------------------------- -->
        <article class="xp-window" id="win-shoutbox" style="width: 860px; height: 580px; display: none;" aria-labelledby="win-shoutbox-title">
            <header class="xp-window-titlebar">
                <div class="xp-window-title" id="win-shoutbox-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="2" fill="#0284C7"/><polygon points="8,8 16,12 8,16" fill="#FACC15"/></svg>
                    <span>Shoutbox - Aplikasi Bersama Kelompok [Node: <?= e($profile['role'] ?? 'm4') ?>]</span>
                </div>
                <div class="xp-window-controls">
                    <button type="button" class="xp-win-btn xp-win-btn-min" aria-label="Minimize" title="Minimize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="8" x2="9" y2="8" stroke="#fff" stroke-width="2"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-max" aria-label="Maximize" title="Maximize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><rect x="1" y="1" width="8" height="8" stroke="#fff" stroke-width="1.5" fill="none"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-close" aria-label="Close" title="Close">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="1" x2="9" y2="9" stroke="#fff" stroke-width="1.5"/><line x1="9" y1="1" x2="1" y2="9" stroke="#fff" stroke-width="1.5"/></svg>
                    </button>
                </div>
            </header>

            <nav class="xp-window-menubar">
                <span class="xp-menu-item"><u>F</u>ile</span>
                <span class="xp-menu-item"><u>E</u>dit</span>
                <span class="xp-menu-item"><u>V</u>iew</span>
                <span class="xp-menu-item"><u>F</u>avorites</span>
                <span class="xp-menu-item"><u>T</u>ools</span>
                <span class="xp-menu-item"><u>H</u>elp</span>
            </nav>

            <div class="xp-window-toolbar">
                <button type="button" class="xp-tool-btn" onclick="try{document.getElementById('shoutbox-iframe').contentWindow.history.back();}catch(e){}">⬅ Back</button>
                <button type="button" class="xp-tool-btn" onclick="try{document.getElementById('shoutbox-iframe').contentWindow.history.forward();}catch(e){}">➡ Forward</button>
                <button type="button" class="xp-tool-btn" onclick="try{document.getElementById('shoutbox-iframe').contentWindow.location.reload();}catch(e){document.getElementById('shoutbox-iframe').src='app/';}">🔄 Refresh</button>
                <button type="button" class="xp-tool-btn" onclick="document.getElementById('shoutbox-iframe').src='app/';">🏠 Home</button>
                <div class="xp-address-bar">
                    <span class="xp-address-label">Address:</span>
                    <input type="text" class="xp-address-input" value="http://localhost/personal/app/" readonly>
                </div>
                <a href="app/" target="_blank" rel="noopener noreferrer" class="xp-tool-btn" style="text-decoration: none;" title="Buka di tab eksternal jika diperlukan">↗ Pop-out</a>
            </div>

            <div class="xp-window-content xp-window-content-iframe">
                <iframe id="shoutbox-iframe" class="xp-shoutbox-iframe" src="app/" title="Shoutbox Kelompok" loading="lazy"></iframe>
            </div>

            <footer class="xp-window-statusbar">
                <div class="xp-status-pane">Status: Connected</div>
                <div class="xp-status-pane">Node Route: <?= e($profile['role'] ?? 'm4') ?></div>
                <div class="xp-status-pane">Local Intranet Zone</div>
            </footer>
        </article>

        <!-- -----------------------------------------------------------------
             WINDOW 6: Contact & Outlook Express Mail Client
             ----------------------------------------------------------------- -->
        <article class="xp-window" id="win-contact" style="width: 580px; height: 460px; display: none;" aria-labelledby="win-mail-title">
            <header class="xp-window-titlebar">
                <div class="xp-window-title" id="win-mail-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" fill="#fff" stroke="#000"/><polyline points="3,6 12,13 21,6" stroke="#EF4444" stroke-width="1.5"/></svg>
                    <span>New Message - Outlook Express / Contact Adira</span>
                </div>
                <div class="xp-window-controls">
                    <button type="button" class="xp-win-btn xp-win-btn-min" aria-label="Minimize" title="Minimize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="8" x2="9" y2="8" stroke="#fff" stroke-width="2"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-max" aria-label="Maximize" title="Maximize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><rect x="1" y="1" width="8" height="8" stroke="#fff" stroke-width="1.5" fill="none"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-close" aria-label="Close" title="Close">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="1" x2="9" y2="9" stroke="#fff" stroke-width="1.5"/><line x1="9" y1="1" x2="1" y2="9" stroke="#fff" stroke-width="1.5"/></svg>
                    </button>
                </div>
            </header>

            <nav class="xp-window-menubar">
                <span class="xp-menu-item"><u>F</u>ile</span>
                <span class="xp-menu-item"><u>E</u>dit</span>
                <span class="xp-menu-item"><u>V</u>iew</span>
                <span class="xp-menu-item"><u>I</u>nsert</span>
                <span class="xp-menu-item">F<u>o</u>rmat</span>
                <span class="xp-menu-item"><u>T</u>ools</span>
                <span class="xp-menu-item"><u>M</u>essage</span>
                <span class="xp-menu-item"><u>H</u>elp</span>
            </nav>

            <div class="xp-window-content bg-dialog">
                <form id="xp-mail-form" class="xp-mail-form">
                    <div class="xp-mail-row">
                        <span class="xp-mail-label">To:</span>
                        <input type="text" class="xp-mail-input" value="<?= e($contact['email'] ?? 'adirajasag@gmail.com') ?>" readonly>
                    </div>
                    <div class="xp-mail-row">
                        <span class="xp-mail-label">From:</span>
                        <input type="text" name="name" class="xp-mail-input" placeholder="Nama Anda atau Alamat Email..." required>
                    </div>
                    <div class="xp-mail-row">
                        <span class="xp-mail-label">Subject:</span>
                        <input type="text" name="subject" class="xp-mail-input" value="Halo Adira - Pesan dari Portfolio Windows XP">
                    </div>
                    <div>
                        <textarea name="message" class="xp-mail-textarea" placeholder="Tuliskan pesan, ajakan kolaborasi, atau pertanyaan Anda di sini..." required></textarea>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 4px;">
                        <button type="submit" class="xp-action-btn xp-action-btn-primary">
                            📨 Kirim Pesan (Send Mail)
                        </button>
                        <span style="font-size: 10px; color: #64748b;">Direct Mail Protocol (SSL/TLS)</span>
                    </div>
                </form>

                <div class="xp-social-buttons">
                    <span style="font-size: 11px; font-weight: bold; width: 100%; color: #334155; margin-bottom: 2px;">
                        Tautan Media Sosial &amp; Profil Pengembang:
                    </span>
                    <?php foreach (($contact['socials'] ?? []) as $soc): ?>
                    <a href="<?= e($soc['url']) ?>" target="_blank" rel="noopener noreferrer" class="xp-action-btn">
                        <?= e($soc['name']) ?>: <?= e($soc['handle']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <footer class="xp-window-statusbar">
                <div class="xp-status-pane">Mail Client: Ready</div>
                <div class="xp-status-pane">Port: 587 (SMTP)</div>
            </footer>
        </article>

        <!-- -----------------------------------------------------------------
             WINDOW 7: System Properties (My Computer)
             ----------------------------------------------------------------- -->
        <article class="xp-window" id="win-system" style="width: 480px; height: 460px; display: none;" aria-labelledby="win-sys-title">
            <header class="xp-window-titlebar">
                <div class="xp-window-title" id="win-sys-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="13" rx="1" fill="#D3D9E2" stroke="#000"/><rect x="5" y="5" width="14" height="9" fill="#1E40AF"/><line x1="8" y1="20" x2="16" y2="20" stroke="#000" stroke-width="2"/></svg>
                    <span>System Properties</span>
                </div>
                <div class="xp-window-controls">
                    <button type="button" class="xp-win-btn xp-win-btn-close" aria-label="Close" title="Close">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="1" x2="9" y2="9" stroke="#fff" stroke-width="1.5"/><line x1="9" y1="1" x2="1" y2="9" stroke="#fff" stroke-width="1.5"/></svg>
                    </button>
                </div>
            </header>

            <div class="xp-window-content bg-dialog" style="padding: 10px;">
                <div class="xp-tabs">
                    <div class="xp-tab active" data-tab="tab-general">General</div>
                    <div class="xp-tab" data-tab="tab-hardware">Computer Identity</div>
                    <div class="xp-tab" data-tab="tab-academic">Akademik</div>
                </div>

                <!-- Tab General -->
                <div class="xp-sys-content xp-tab-page" id="tab-general">
                    <div class="xp-sys-row">
                        <div class="xp-sys-icon">
                            <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                                <rect x="4" y="4" width="18" height="18" rx="2" fill="#EF4444"/>
                                <rect x="26" y="4" width="18" height="18" rx="2" fill="#22C55E"/>
                                <rect x="4" y="26" width="18" height="18" rx="2" fill="#3B82F6"/>
                                <rect x="26" y="26" width="18" height="18" rx="2" fill="#EAB308"/>
                            </svg>
                        </div>
                        <div class="xp-sys-text">
                            <h4>Microsoft Windows XP</h4>
                            <p style="font-size: 11px; color: #475569;">
                                AdiraOS Professional Edition<br>
                                Version 2026 Service Pack 3
                            </p>
                        </div>
                    </div>

                    <div class="xp-sys-fieldset">
                        <legend>Registered to:</legend>
                        <p style="font-size: 11px; line-height: 1.6; color: #1e293b;">
                            <strong><?= e($profile['name'] ?? 'Muhammad Adirajasa Gumilar') ?></strong><br>
                            NIM: <?= e($profile['nim'] ?? '103012400224') ?><br>
                            Telkom University - S1 Informatika
                        </p>
                    </div>

                    <div class="xp-sys-fieldset">
                        <legend>Computer &amp; Environment:</legend>
                        <p style="font-size: 11px; line-height: 1.6; color: #1e293b;">
                            Route Node: <strong><?= e($profile['role'] ?? 'm4') ?></strong><br>
                            Web Server: Apache / PHP <?= phpversion() ?><br>
                            RAM: 16.0 GB &bull; Architecture: x64
                        </p>
                    </div>
                </div>

                <!-- Tab Hardware / Identity -->
                <div class="xp-sys-content xp-tab-page" id="tab-hardware" style="display: none;">
                    <?php if (!empty($profile['avatar_path']) && file_exists(__DIR__ . '/' . $profile['avatar_path'])): ?>
                    <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 12px; padding: 10px; background: #fff; border: 1px solid #d4d0c8; border-radius: 4px;">
                        <div style="width: 68px; height: 68px; flex-shrink: 0; aspect-ratio: 1 / 1; border: 2px solid #0055ea; border-radius: 4px; overflow: hidden; background: #000;">
                            <img src="<?= e($profile['avatar_path']) ?>" alt="<?= e($profile['name'] ?? 'Identitas') ?>" style="width: 100%; height: 100%; object-fit: cover; aspect-ratio: 1 / 1; display: block;">
                        </div>
                        <div>
                            <div style="font-size: 13px; font-weight: bold; color: #003399;"><?= e($profile['name'] ?? '') ?></div>
                            <div style="font-size: 11px; color: #334155; margin-top: 2px;">NIM: <?= e($profile['nim'] ?? '') ?> &bull; Route: <strong><?= e(defined('MEMBER_ROUTE') ? MEMBER_ROUTE : 'm4') ?></strong></div>
                            <div style="font-size: 10px; color: #64748b; margin-top: 2px;"><?= e($profile['status_badge'] ?? 'Semester 5 • Telkom University') ?></div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="xp-sys-fieldset">
                        <legend>Spesifikasi Node Manajemen Proyek</legend>
                        <p style="font-size: 11px; line-height: 1.6; color: #1e293b;">
                            • Server Route Node: <strong><?= e(defined('MEMBER_ROUTE') ? MEMBER_ROUTE : 'm4') ?></strong><br>
                            • Anggota Pengembang: <strong><?= e(defined('MEMBER_NAMA') ? MEMBER_NAMA : 'Muhammad Adirajasa Gumilar') ?></strong><br>
                            • Basis Data Terpadu: <code>kelompok_db</code><br>
                            • Aplikasi Sentral: <code>/app</code> (Shoutbox Kelompok)
                        </p>
                    </div>
                </div>

                <!-- Tab Academic -->
                <div class="xp-sys-content xp-tab-page" id="tab-academic" style="display: none;">
                    <div class="xp-sys-fieldset">
                        <legend>Status Perkuliahan</legend>
                        <p style="font-size: 11px; line-height: 1.6; color: #1e293b;">
                            • Perguruan Tinggi: <strong>Telkom University</strong><br>
                            • Fakultas: <strong>Fakultas Informatika (FIF)</strong><br>
                            • Semester: <strong>Semester 5</strong><br>
                            • Mata Kuliah: <strong>Manajemen Proyek TI (ManPro)</strong>
                        </p>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 10px;">
                    <button type="button" class="xp-action-btn xp-action-btn-primary" onclick="window.xpCloseWindow('win-system')">OK</button>
                    <button type="button" class="xp-action-btn" onclick="window.xpCloseWindow('win-system')">Cancel</button>
                </div>
            </div>
        </article>

        <!-- -----------------------------------------------------------------
             WINDOW 8: Recycle Bin
             ----------------------------------------------------------------- -->
        <article class="xp-window" id="win-recycle" style="width: 520px; height: 360px; display: none;" aria-labelledby="win-recycle-title">
            <header class="xp-window-titlebar">
                <div class="xp-window-title" id="win-recycle-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="5" y="6" width="14" height="15" rx="1" fill="#93C5FD"/><path d="M10 11L12 9L14 11" stroke="#10B981" stroke-width="1.5"/></svg>
                    <span>Recycle Bin</span>
                </div>
                <div class="xp-window-controls">
                    <button type="button" class="xp-win-btn xp-win-btn-min" aria-label="Minimize" title="Minimize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="8" x2="9" y2="8" stroke="#fff" stroke-width="2"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-max" aria-label="Maximize" title="Maximize">
                        <svg width="10" height="10" viewBox="0 0 10 10"><rect x="1" y="1" width="8" height="8" stroke="#fff" stroke-width="1.5" fill="none"/></svg>
                    </button>
                    <button type="button" class="xp-win-btn xp-win-btn-close" aria-label="Close" title="Close">
                        <svg width="10" height="10" viewBox="0 0 10 10"><line x1="1" y1="1" x2="9" y2="9" stroke="#fff" stroke-width="1.5"/><line x1="9" y1="1" x2="1" y2="9" stroke="#fff" stroke-width="1.5"/></svg>
                    </button>
                </div>
            </header>

            <nav class="xp-window-menubar">
                <span class="xp-menu-item"><u>F</u>ile</span>
                <span class="xp-menu-item"><u>E</u>dit</span>
                <span class="xp-menu-item"><u>V</u>iew</span>
                <span class="xp-menu-item"><u>H</u>elp</span>
            </nav>

            <div class="xp-window-content">
                <div id="recycle-items-list" style="display: flex; flex-direction: column; gap: 6px;">
                    <div style="display: flex; justify-content: space-between; padding: 4px 6px; border-bottom: 1px solid #e2e8f0; font-size: 11px;">
                        <span>🗑️ old_draft_portfolio_v1.html</span>
                        <span style="color: #64748b;">12 KB</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 4px 6px; border-bottom: 1px solid #e2e8f0; font-size: 11px;">
                        <span>🗑️ obsolete_runtime_bug.log</span>
                        <span style="color: #64748b;">0 KB</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 4px 6px; border-bottom: 1px solid #e2e8f0; font-size: 11px;">
                        <span>🗑️ infinite_loop_experiment.cpp</span>
                        <span style="color: #64748b;">3 KB</span>
                    </div>
                </div>
                <div style="margin-top: 16px;">
                    <button type="button" class="xp-action-btn" onclick="document.getElementById('recycle-items-list').innerHTML = '<p style=\'padding: 12px; color: #64748b; text-align: center;\'>Recycle Bin is empty.</p>'; alert('Recycle Bin has been emptied.');">
                        Kosongkan Recycle Bin
                    </button>
                </div>
            </div>

            <footer class="xp-window-statusbar">
                <div class="xp-status-pane">3 object(s)</div>
                <div class="xp-status-pane">15 KB</div>
            </footer>
        </article>

        <!-- =====================================================================
             4. RIGHT-CLICK DESKTOP CONTEXT MENU
             ===================================================================== -->
        <div id="context-menu" class="xp-context-menu" role="menu">
            <div class="xp-context-item" id="ctx-refresh" role="menuitem">Refresh (F5)</div>
            <div class="xp-context-divider"></div>
            <div class="xp-context-item" onclick="window.xpOpenWindow('win-about')" role="menuitem">About Adira</div>
            <div class="xp-context-item" onclick="window.xpOpenWindow('win-projects')" role="menuitem">My Projects</div>
            <div class="xp-context-item" onclick="window.xpOpenWindow('win-shoutbox')" role="menuitem">Launch Shoutbox</div>
            <div class="xp-context-divider"></div>
            <div class="xp-context-item" id="ctx-properties" role="menuitem">Properties</div>
        </div>

    </main>

    <!-- =========================================================================
         5. WINDOWS XP START MENU
         ========================================================================= -->
    <div id="start-menu" class="xp-start-menu" role="menu" aria-label="Start Menu">
        <!-- Start Menu Header -->
        <div class="xp-start-header">
            <div class="xp-user-avatar" aria-hidden="true" style="padding: 0; overflow: hidden; background: #000;">
                <?php if (!empty($profile['avatar_path']) && file_exists(__DIR__ . '/' . $profile['avatar_path'])): ?>
                    <img src="<?= e($profile['avatar_path']) ?>" alt="<?= e($profile['name'] ?? 'Avatar') ?>" style="width: 100%; height: 100%; object-fit: cover; aspect-ratio: 1/1; display: block;">
                <?php else: ?>
                    <?= e(strtoupper(substr($profile['short_name'] ?? 'AG', 0, 2))) ?>
                <?php endif; ?>
            </div>
            <div class="xp-user-info">
                <span class="xp-user-name"><?= e($profile['name'] ?? 'Muhammad Adirajasa Gumilar') ?></span>
                <span class="xp-user-sub"><?= e($profile['nim'] ?? '103012400224') ?> &bull; Route: <?= e($profile['role'] ?? 'm4') ?></span>
            </div>
        </div>

        <!-- Start Menu Body (Two Columns) -->
        <div class="xp-start-body">
            <!-- Left Column: Programs -->
            <div class="xp-start-left">
                <button type="button" class="xp-start-item" data-open-window="win-shoutbox">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="2" fill="#0284C7"/><polygon points="8,8 16,12 8,16" fill="#FACC15"/></svg>
                    <div class="xp-item-text">
                        <span class="xp-item-title">Shoutbox Kelompok</span>
                        <span class="xp-item-sub">Aplikasi Bersama (app/)</span>
                    </div>
                </button>

                <button type="button" class="xp-start-item" data-open-window="win-contact">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" fill="#fff" stroke="#000"/><polyline points="3,6 12,13 21,6" stroke="#EF4444" stroke-width="1.5"/></svg>
                    <div class="xp-item-text">
                        <span class="xp-item-title">Outlook Express</span>
                        <span class="xp-item-sub">Hubungi Adira (Email/Sosmed)</span>
                    </div>
                </button>

                <div class="xp-start-divider"></div>

                <button type="button" class="xp-start-item" data-open-window="win-about">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 2H16L20 6V22H4V2Z" fill="#fff" stroke="#64748B"/><line x1="7" y1="10" x2="17" y2="10" stroke="#0284C7" stroke-width="1.5"/></svg>
                    <div class="xp-item-text">
                        <span class="xp-item-title">Notepad: About Adira</span>
                        <span class="xp-item-sub">Profil &amp; Biografi Lengkap</span>
                    </div>
                </button>

                <button type="button" class="xp-start-item" data-open-window="win-projects">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M2 5C2 3.89543 2.89543 3 4 3H9L11 5H20C21.1046 5 22 5.89543 22 7V19C22 20.1046 21.1046 21 20 21H4C2.89543 21 2 20.1046 2 19V5Z" fill="#FBBF24"/><path d="M2 8H22V19C22 20.1046 21.1046 21 20 21H4C2.89543 21 2 20.1046 2 19V8Z" fill="#FDE68A"/></svg>
                    <div class="xp-item-text">
                        <span class="xp-item-title">My Projects</span>
                        <span class="xp-item-sub">PoultryDerby, Fuzzy, NLP App</span>
                    </div>
                </button>

                <button type="button" class="xp-start-item" data-open-window="win-skills">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 2H16L20 6V22H4V2Z" fill="#3B82F6"/><line x1="8" y1="12" x2="16" y2="12" stroke="#fff" stroke-width="2"/></svg>
                    <div class="xp-item-text">
                        <span class="xp-item-title">WordPad: Keahlian</span>
                        <span class="xp-item-sub">Keahlian Teknis &amp; Non-Teknis</span>
                    </div>
                </button>

                <button type="button" class="xp-start-item" data-open-window="win-education">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 2H16L20 6V22H4V2Z" fill="#fff"/><polygon points="12,7 18,10 12,13 6,10" fill="#1E3A8A"/></svg>
                    <div class="xp-item-text">
                        <span class="xp-item-title">Pendidikan &amp; Pengalaman</span>
                        <span class="xp-item-sub">Tel-U &amp; Kepanitiaan PRADA</span>
                    </div>
                </button>
            </div>

            <!-- Right Column: System Places -->
            <div class="xp-start-right">
                <button type="button" class="xp-start-item" data-open-window="win-projects">
                    <div class="xp-item-text">
                        <span class="xp-item-title">My Documents</span>
                    </div>
                </button>
                <button type="button" class="xp-start-item" data-open-window="win-system">
                    <div class="xp-item-text">
                        <span class="xp-item-title">My Computer</span>
                    </div>
                </button>
                <button type="button" class="xp-start-item" data-open-window="win-system">
                    <div class="xp-item-text">
                        <span class="xp-item-title">Control Panel</span>
                    </div>
                </button>
                <button type="button" class="xp-start-item" data-open-window="win-recycle">
                    <div class="xp-item-text">
                        <span class="xp-item-title">Recycle Bin</span>
                    </div>
                </button>
            </div>
        </div>

        <!-- Start Menu Footer -->
        <div class="xp-start-footer">
            <button type="button" class="xp-footer-btn" onclick="window.location.reload();">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M16 17l5-5-5-5M21 12H9"/></svg>
                Log Off
            </button>
            <button type="button" class="xp-footer-btn" id="btn-turn-off">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ff4444" stroke-width="2.5"><circle cx="12" cy="12" r="8"/><path d="M12 4v8"/></svg>
                Turn Off Computer
            </button>
        </div>
    </div>

    <!-- =========================================================================
         6. BOTTOM TASKBAR (Windows XP Luna Blue)
         ========================================================================= -->
    <footer class="xp-taskbar" role="contentinfo" aria-label="Windows Taskbar">
        <!-- Start Button -->
        <button type="button" class="xp-start-btn" id="start-btn" aria-haspopup="true" aria-controls="start-menu" title="Click here to begin">
            <span class="xp-start-logo" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                    <rect x="2" y="2" width="9" height="9" rx="1" fill="#EF4444"/>
                    <rect x="13" y="2" width="9" height="9" rx="1" fill="#22C55E"/>
                    <rect x="2" y="13" width="9" height="9" rx="1" fill="#3B82F6"/>
                    <rect x="13" y="13" width="9" height="9" rx="1" fill="#EAB308"/>
                </svg>
            </span>
            <span class="xp-start-text">start</span>
        </button>

        <!-- Active Window Tasks on Taskbar -->
        <div class="xp-task-list" id="task-list">
            <!-- Populated dynamically by assets/js/main.js -->
        </div>

        <!-- System Tray -->
        <div class="xp-system-tray">
            <div class="xp-tray-icons">
                <span class="served-by-badge" style="font-size: 9px;"><?= e($profile['role'] ?? 'm4') ?></span>
                <span class="xp-tray-icon" title="Volume">
                    <svg width="14" height="14" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                </span>
                <span class="xp-tray-icon" title="Local Area Connection - 1 Gbps">
                    <svg width="14" height="14" viewBox="0 0 24 24"><path d="M4 6h16v10H4z" fill="none" stroke="#fff" stroke-width="2"/><line x1="12" y1="16" x2="12" y2="20" stroke="#fff" stroke-width="2"/><line x1="8" y1="20" x2="16" y2="20" stroke="#fff" stroke-width="2"/></svg>
                </span>
            </div>
            <div class="xp-tray-clock" id="tray-clock">12:00 PM</div>
        </div>
    </footer>

    <!-- =========================================================================
         7. TURN OFF COMPUTER SHUTDOWN DIALOG
         ========================================================================= -->
    <div id="shutdown-overlay" class="xp-shutdown-overlay">
        <div class="xp-shutdown-dialog">
            <div class="xp-shutdown-header">
                <span>Turn off computer</span>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <rect x="2" y="2" width="9" height="9" fill="#EF4444"/>
                    <rect x="13" y="2" width="9" height="9" fill="#22C55E"/>
                    <rect x="2" y="13" width="9" height="9" fill="#3B82F6"/>
                    <rect x="13" y="13" width="9" height="9" fill="#EAB308"/>
                </svg>
            </div>
            <div class="xp-shutdown-body">
                <button type="button" class="xp-shutdown-btn" id="shutdown-turnoff">
                    <div class="xp-shutdown-icon-wrap icon-turnoff">
                        <svg width="20" height="20" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" fill="none" stroke="#fff" stroke-width="2"/><path d="M12 4v8" stroke="#fff" stroke-width="2"/></svg>
                    </div>
                    <span>Turn Off</span>
                </button>
                <button type="button" class="xp-shutdown-btn" id="shutdown-restart">
                    <div class="xp-shutdown-icon-wrap icon-restart">
                        <svg width="20" height="20" viewBox="0 0 24 24"><path d="M4 12a8 8 0 0114.9-4M20 12a8 8 0 01-14.9 4" stroke="#fff" stroke-width="2" fill="none"/></svg>
                    </div>
                    <span>Restart</span>
                </button>
            </div>
            <div class="xp-shutdown-footer">
                <button type="button" class="xp-action-btn" id="shutdown-cancel">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Script JavaScript Windows Manager (Cache Busted) -->
    <script src="assets/js/main.js?v=<?= $jsVersion ?>"></script>
</body>
</html>

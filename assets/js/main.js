/**
 * Windows XP Desktop Environment & Window Manager
 * Inspired by OliviaOS 96 (oliviaarents.com) & Microsoft Windows XP
 * Author: Muhammad Adirajasa Gumilar (103012400224) - Route: m4
 * Telkom University - S1 Informatics Engineering
 */

(function () {
  'use strict';

  // Global Window Management State
  let highestZ = 100;
  const windows = {};


  document.addEventListener('DOMContentLoaded', () => {
    initClock();
    initWindows();
    initDesktopIcons();
    initStartMenu();
    initContextMenu();
    initShutdownDialog();
    initContactForm();
    initSystemTabs();

    // Default open window: About Adira or My Projects for immediate engagement
    setTimeout(() => {
      openWindow('win-about');
    }, 250);
  });

  /* --------------------------------------------------------------------------
     1. Clock & System Tray
     -------------------------------------------------------------------------- */
  function initClock() {
    const clockEl = document.getElementById('tray-clock');
    if (!clockEl) return;

    function update() {
      const now = new Date();
      let hours = now.getHours();
      const minutes = String(now.getMinutes()).padStart(2, '0');
      const ampm = hours >= 12 ? 'PM' : 'AM';
      hours = hours % 12;
      hours = hours ? hours : 12; // 12-hour format
      clockEl.textContent = `${hours}:${minutes} ${ampm}`;
      clockEl.title = now.toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      });
    }

    update();
    setInterval(update, 1000);
  }

  /* --------------------------------------------------------------------------
     2. Window Manager System (Draggable, Focus, Min/Max/Close, Taskbar)
     -------------------------------------------------------------------------- */
  function initWindows() {
    const winElements = document.querySelectorAll('.xp-window');
    const taskList = document.getElementById('task-list');

    winElements.forEach((win, index) => {
      const id = win.id;
      const titleText = win.querySelector('.xp-window-title span')?.textContent || 'Window';
      const iconSvg = win.querySelector('.xp-window-title svg')?.outerHTML || '';

      // Center or gracefully position window
      const winWidth = parseInt(win.style.width, 10) || 580;
      const winHeight = parseInt(win.style.height, 10) || 440;
      let defaultLeft = 140 + index * 24;
      let defaultTop = 40 + index * 20;

      if (window.innerWidth > 900) {
        defaultLeft = Math.max(120, Math.round((window.innerWidth - winWidth) / 2) + (index * 20 - 30));
        defaultTop = Math.max(25, Math.round((window.innerHeight - winHeight - 68) / 2) + (index * 15 - 20));
      }

      win.style.left = `${defaultLeft}px`;
      win.style.top = `${defaultTop}px`;

      // Create corresponding taskbar button
      const taskBtn = document.createElement('button');
      taskBtn.className = 'xp-task-item';
      taskBtn.id = `task-${id}`;
      taskBtn.setAttribute('type', 'button');
      taskBtn.innerHTML = `${iconSvg}<span>${titleText}</span>`;
      taskBtn.style.display = 'none';

      taskBtn.addEventListener('click', () => {
        if (win.classList.contains('minimized')) {
          restoreWindow(id);
        } else if (win.classList.contains('active')) {
          minimizeWindow(id);
        } else {
          bringToFront(win);
        }
      });

      if (taskList) {
        taskList.appendChild(taskBtn);
      }

      // Store window record
      windows[id] = {
        element: win,
        taskBtn: taskBtn,
        isMaximized: false,
        prevBounds: null
      };

      // Draggable logic via Titlebar
      makeDraggable(win);

      // Window controls (Min, Max, Close)
      const minBtn = win.querySelector('.xp-win-btn-min');
      const maxBtn = win.querySelector('.xp-win-btn-max');
      const closeBtn = win.querySelector('.xp-win-btn-close');

      if (minBtn) {
        minBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          minimizeWindow(id);
        });
      }

      if (maxBtn) {
        maxBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          toggleMaximizeWindow(id);
        });
      }

      if (closeBtn) {
        closeBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          closeWindow(id);
        });
      }

      // Clicking anywhere inside window focuses it
      win.addEventListener('mousedown', () => {
        bringToFront(win);
      });
      win.addEventListener('touchstart', () => {
        bringToFront(win);
      }, { passive: true });
    });
  }

  function bringToFront(win) {
    if (!win) return;
    highestZ += 2;
    win.style.zIndex = highestZ;

    // Remove active state from all windows & taskbar buttons
    document.querySelectorAll('.xp-window').forEach(w => {
      w.classList.add('inactive');
      w.classList.remove('active');
    });
    document.querySelectorAll('.xp-task-item').forEach(b => {
      b.classList.remove('active');
    });

    // Make this window active
    win.classList.remove('inactive');
    win.classList.add('active');

    const rec = windows[win.id];
    if (rec && rec.taskBtn) {
      rec.taskBtn.classList.add('active');
    }
  }

  function openWindow(id) {
    const rec = windows[id];
    if (!rec) return;

    rec.element.style.display = 'flex';
    rec.element.classList.remove('minimized');
    if (rec.taskBtn) {
      rec.taskBtn.style.display = 'flex';
    }

    bringToFront(rec.element);
  }

  function closeWindow(id) {
    const rec = windows[id];
    if (!rec) return;

    rec.element.style.display = 'none';
    rec.element.classList.remove('active');
    rec.element.classList.add('inactive');
    if (rec.taskBtn) {
      rec.taskBtn.style.display = 'none';
      rec.taskBtn.classList.remove('active');
    }
  }

  function minimizeWindow(id) {
    const rec = windows[id];
    if (!rec) return;

    rec.element.classList.add('minimized');
    rec.element.classList.remove('active');
    rec.element.classList.add('inactive');
    if (rec.taskBtn) {
      rec.taskBtn.classList.remove('active');
    }
  }

  function restoreWindow(id) {
    const rec = windows[id];
    if (!rec) return;

    rec.element.classList.remove('minimized');
    bringToFront(rec.element);
  }

  function toggleMaximizeWindow(id) {
    const rec = windows[id];
    if (!rec) return;

    const win = rec.element;
    const isMax = win.classList.contains('maximized');

    if (!isMax) {
      rec.prevBounds = {
        top: win.style.top,
        left: win.style.left,
        width: win.style.width,
        height: win.style.height
      };
      win.classList.add('maximized');
    } else {
      win.classList.remove('maximized');
      if (rec.prevBounds) {
        win.style.top = rec.prevBounds.top;
        win.style.left = rec.prevBounds.left;
        win.style.width = rec.prevBounds.width;
        win.style.height = rec.prevBounds.height;
      }
    }
    bringToFront(win);
  }

  /* --------------------------------------------------------------------------
     3. Draggable Implementation (Mouse & Touch)
     -------------------------------------------------------------------------- */
  function makeDraggable(win) {
    const titlebar = win.querySelector('.xp-window-titlebar');
    if (!titlebar) return;

    let isDragging = false;
    let startX = 0;
    let startY = 0;
    let initialLeft = 0;
    let initialTop = 0;

    // Mouse events
    titlebar.addEventListener('mousedown', (e) => {
      if (e.target.closest('.xp-window-controls')) return;
      if (win.classList.contains('maximized')) return;

      isDragging = true;
      startX = e.clientX;
      startY = e.clientY;
      initialLeft = win.offsetLeft;
      initialTop = win.offsetTop;
      bringToFront(win);
      document.body.style.userSelect = 'none';

      document.addEventListener('mousemove', onMouseMove);
      document.addEventListener('mouseup', onMouseUp);
    });

    function onMouseMove(e) {
      if (!isDragging) return;
      const dx = e.clientX - startX;
      const dy = e.clientY - startY;

      const newLeft = Math.max(0, Math.min(window.innerWidth - 80, initialLeft + dx));
      const newTop = Math.max(0, Math.min(window.innerHeight - 80, initialTop + dy));

      win.style.left = `${newLeft}px`;
      win.style.top = `${newTop}px`;
    }

    function onMouseUp() {
      isDragging = false;
      document.body.style.userSelect = '';
      document.removeEventListener('mousemove', onMouseMove);
      document.removeEventListener('mouseup', onMouseUp);
    }

    // Touch events for mobile/tablet
    titlebar.addEventListener('touchstart', (e) => {
      if (e.target.closest('.xp-window-controls')) return;
      if (win.classList.contains('maximized')) return;

      const touch = e.touches[0];
      isDragging = true;
      startX = touch.clientX;
      startY = touch.clientY;
      initialLeft = win.offsetLeft;
      initialTop = win.offsetTop;
      bringToFront(win);

      document.addEventListener('touchmove', onTouchMove, { passive: false });
      document.addEventListener('touchend', onTouchEnd);
    }, { passive: true });

    function onTouchMove(e) {
      if (!isDragging) return;
      e.preventDefault();
      const touch = e.touches[0];
      const dx = touch.clientX - startX;
      const dy = touch.clientY - startY;

      const newLeft = Math.max(0, Math.min(window.innerWidth - 80, initialLeft + dx));
      const newTop = Math.max(0, Math.min(window.innerHeight - 80, initialTop + dy));

      win.style.left = `${newLeft}px`;
      win.style.top = `${newTop}px`;
    }

    function onTouchEnd() {
      isDragging = false;
      document.removeEventListener('touchmove', onTouchMove);
      document.removeEventListener('touchend', onTouchEnd);
    }
  }

  /* --------------------------------------------------------------------------
     4. Desktop Icons Grid Interactivity
     -------------------------------------------------------------------------- */
  function initDesktopIcons() {
    const desktop = document.getElementById('xp-desktop');
    const icons = document.querySelectorAll('.xp-desktop-icon');

    icons.forEach(icon => {
      const windowTarget = icon.dataset.window;
      let lastTapTime = 0;

      // Select icon on click
      icon.addEventListener('click', (e) => {
        e.stopPropagation();
        closeStartMenu();
        closeContextMenu();

        icons.forEach(i => i.classList.remove('selected'));
        icon.classList.add('selected');

        // Handle double-tap on mobile/touch
        const now = Date.now();
        if (now - lastTapTime < 350) {
          if (windowTarget) {
            openWindow(windowTarget);
          }
        }
        lastTapTime = now;
      });

      // Double-click to open
      icon.addEventListener('dblclick', (e) => {
        e.stopPropagation();
        if (windowTarget) {
          openWindow(windowTarget);
        }
      });
    });

    // Clicking anywhere on desktop clears selections & menus
    if (desktop) {
      desktop.addEventListener('click', (e) => {
        if (!e.target.closest('.xp-desktop-icon')) {
          icons.forEach(i => i.classList.remove('selected'));
        }
        closeStartMenu();
        closeContextMenu();
      });
    }
  }

  /* --------------------------------------------------------------------------
     5. Windows XP Start Menu
     -------------------------------------------------------------------------- */
  function initStartMenu() {
    const startBtn = document.getElementById('start-btn');
    const startMenu = document.getElementById('start-menu');

    if (!startBtn || !startMenu) return;

    startBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      closeContextMenu();
      const isOpen = startMenu.classList.contains('open');
      if (isOpen) {
        closeStartMenu();
      } else {
        openStartMenu();
      }
    });

    // Start menu item triggers
    const menuItems = startMenu.querySelectorAll('[data-open-window]');
    menuItems.forEach(item => {
      item.addEventListener('click', (e) => {
        e.stopPropagation();
        const targetId = item.dataset.openWindow;
        if (targetId) {
          openWindow(targetId);
        }
        closeStartMenu();
      });
    });

    // Close when clicking outside
    document.addEventListener('click', (e) => {
      if (!startMenu.contains(e.target) && !startBtn.contains(e.target)) {
        closeStartMenu();
      }
    });
  }

  function openStartMenu() {
    const startMenu = document.getElementById('start-menu');
    const startBtn = document.getElementById('start-btn');
    if (startMenu) startMenu.classList.add('open');
    if (startBtn) startBtn.classList.add('pressed');
  }

  function closeStartMenu() {
    const startMenu = document.getElementById('start-menu');
    const startBtn = document.getElementById('start-btn');
    if (startMenu) startMenu.classList.remove('open');
    if (startBtn) startBtn.classList.remove('pressed');
  }

  /* --------------------------------------------------------------------------
     6. Desktop Right-Click Context Menu
     -------------------------------------------------------------------------- */
  function initContextMenu() {
    const contextMenu = document.getElementById('context-menu');
    const desktop = document.getElementById('xp-desktop');

    if (!contextMenu || !desktop) return;

    desktop.addEventListener('contextmenu', (e) => {
      // If clicking inside a window, let normal context menu work
      if (e.target.closest('.xp-window')) return;

      e.preventDefault();
      closeStartMenu();

      const x = Math.min(e.clientX, window.innerWidth - 180);
      const y = Math.min(e.clientY, window.innerHeight - 150);

      contextMenu.style.left = `${x}px`;
      contextMenu.style.top = `${y}px`;
      contextMenu.style.display = 'block';
    });

    document.addEventListener('click', (e) => {
      if (!contextMenu.contains(e.target)) {
        closeContextMenu();
      }
    });

    // Context menu actions
    const refreshBtn = document.getElementById('ctx-refresh');
    const propertiesBtn = document.getElementById('ctx-properties');

    if (refreshBtn) {
      refreshBtn.addEventListener('click', () => {
        closeContextMenu();
        desktop.style.opacity = '0.9';
        setTimeout(() => {
          desktop.style.opacity = '1';
        }, 120);
      });
    }

    if (propertiesBtn) {
      propertiesBtn.addEventListener('click', () => {
        closeContextMenu();
        openWindow('win-system');
      });
    }
  }

  function closeContextMenu() {
    const contextMenu = document.getElementById('context-menu');
    if (contextMenu) contextMenu.style.display = 'none';
  }

  /* --------------------------------------------------------------------------
     7. Windows XP Shutdown Dialog
     -------------------------------------------------------------------------- */
  function initShutdownDialog() {
    const shutdownOverlay = document.getElementById('shutdown-overlay');
    const triggerBtn = document.getElementById('btn-turn-off');
    const cancelBtn = document.getElementById('shutdown-cancel');
    const turnOffBtn = document.getElementById('shutdown-turnoff');
    const restartBtn = document.getElementById('shutdown-restart');

    if (!shutdownOverlay) return;

    if (triggerBtn) {
      triggerBtn.addEventListener('click', () => {
        closeStartMenu();
        shutdownOverlay.style.display = 'flex';
      });
    }

    if (cancelBtn) {
      cancelBtn.addEventListener('click', () => {
        shutdownOverlay.style.display = 'none';
      });
    }

    if (restartBtn) {
      restartBtn.addEventListener('click', () => {
        window.location.reload();
      });
    }

    if (turnOffBtn) {
      turnOffBtn.addEventListener('click', () => {
        shutdownOverlay.innerHTML = `
          <div style="text-align: center; color: #ff8800; font-family: 'Courier New', monospace; font-size: 20px; line-height: 1.8;">
            <p style="margin-bottom: 16px;">It is now safe to turn off your computer.</p>
            <button id="turn-on-btn" class="xp-action-btn xp-action-btn-primary" style="font-size: 13px; padding: 6px 16px;">
              Restart Windows XP (AdiraOS)
            </button>
          </div>
        `;
        shutdownOverlay.style.background = '#000000';
        document.getElementById('turn-on-btn')?.addEventListener('click', () => {
          window.location.reload();
        });
      });
    }
  }

  /* --------------------------------------------------------------------------
     8. Contact Form Interaction
     -------------------------------------------------------------------------- */
  function initContactForm() {
    const form = document.getElementById('xp-mail-form');
    if (!form) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = form.querySelector('[name="name"]')?.value || 'Tamu';
      const email = form.querySelector('[name="email"]')?.value || '';
      const message = form.querySelector('[name="message"]')?.value || '';

      if (!message.trim()) {
        alert('Windows Outlook Express: Harap isi pesan Anda sebelum mengirim.');
        return;
      }

      alert(`Pesan dari ${name} (${email}) berhasil disiapkan!\n\nEmail Anda akan diarahkan ke: adirajasag@gmail.com\n\nTerima kasih telah mengunjungi personal page Adira!`);
      const mailtoUri = `mailto:adirajasag@gmail.com?subject=${encodeURIComponent('Pesan dari ' + name)}&body=${encodeURIComponent(message + '\n\nDari: ' + email)}`;
      window.location.href = mailtoUri;
      form.reset();
    });
  }

  /* --------------------------------------------------------------------------
     9. System Properties Tabs
     -------------------------------------------------------------------------- */
  function initSystemTabs() {
    const tabs = document.querySelectorAll('.xp-tab');
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        const targetTab = tab.dataset.tab;
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        document.querySelectorAll('.xp-tab-page').forEach(page => {
          page.style.display = page.id === targetTab ? 'block' : 'none';
        });
      });
    });
  }

  // Make helper functions globally accessible for inline links
  window.xpOpenWindow = openWindow;
  window.xpCloseWindow = closeWindow;
  window.xpMinimizeWindow = minimizeWindow;
  window.xpToggleMaximizeWindow = toggleMaximizeWindow;

})();

document.addEventListener('DOMContentLoaded', () => {
    // 0. Floating Sidebar Collapse & Submenu Accordion
    const sidebar = document.getElementById('adminSidebar');
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    if (sidebar) {
        if (localStorage.getItem('evoting_sidebar_collapsed') === '1') {
            sidebar.classList.add('collapsed');
        }
        if (sidebarToggleBtn) {
            sidebarToggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('evoting_sidebar_collapsed', sidebar.classList.contains('collapsed') ? '1' : '0');
            });
        }
        sidebar.querySelectorAll('[data-submenu-toggle]').forEach(trigger => {
            trigger.addEventListener('click', e => {
                e.preventDefault();
                if (sidebar.classList.contains('collapsed')) {
                    sidebar.classList.remove('collapsed');
                    localStorage.setItem('evoting_sidebar_collapsed', '0');
                }
                const target = document.querySelector(trigger.getAttribute('href'));
                if (target) {
                    const isExpanded = target.classList.toggle('is-hidden') === false;
                    trigger.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
                    target.setAttribute('aria-hidden', isExpanded ? 'false' : 'true');
                }
            });
        });
    }

    // 1. Theme Switcher (Light / Dark)
    const savedTheme = localStorage.getItem('evoting_theme') || 'light';
    document.documentElement.setAttribute('data-bs-theme', savedTheme);
    updateThemeIcons(savedTheme);

    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('evoting_theme', next);
        updateThemeIcons(next);
    }

    document.querySelectorAll('[data-theme-toggle]').forEach(btn => {
        btn.addEventListener('click', toggleTheme);
    });

    function updateThemeIcons(theme) {
        document.querySelectorAll('[data-theme-icon]').forEach(icon => {
            icon.className = theme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
        });
    }

    // 2. Spotlight Hover Effect
    document.querySelectorAll('.spotlight-card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
            card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
        });
    });

    // 3. Animated Number Counters
    document.querySelectorAll('[data-count-to]').forEach(el => {
        const target = parseFloat(el.dataset.countTo);
        if (isNaN(target) || target === 0) return;
        const isFloat = String(el.dataset.countTo).includes('.');
        const duration = 650;
        const start = performance.now();

        const step = now => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const val = target * eased;
            el.textContent = isFloat ? val.toFixed(1) : Math.round(val);
            if (progress < 1) requestAnimationFrame(step);
            else el.textContent = el.dataset.countTo;
        };
        requestAnimationFrame(step);
    });

    // 4. Floating Toast Helper
    window.showToast = function (message, type = 'success') {
        let container = document.querySelector('.toast-float-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-float-container d-flex flex-column gap-2';
            document.body.appendChild(container);
        }
        const icon = type === 'success' ? 'bi-check-circle-fill text-success' : 'bi-info-circle-fill text-primary';
        const el = document.createElement('div');
        el.className = 'modern-card px-3 py-2 d-flex align-items-center gap-2 shadow-lg small fw-semibold';
        el.innerHTML = `<i class="bi ${icon} fs-6"></i><span>${message}</span>`;
        container.appendChild(el);
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transition = 'opacity 0.3s ease';
            setTimeout(() => el.remove(), 300);
        }, 2400);
    };

    // 5. Copy to Clipboard
    document.querySelectorAll('[data-copy]').forEach(el => {
        el.style.cursor = 'pointer';
        el.title = 'Klik untuk menyalin';
        el.addEventListener('click', () => {
            const val = el.dataset.copy;
            if (navigator.clipboard) {
                navigator.clipboard.writeText(val).then(() => window.showToast(`Disalin: ${val}`));
            }
        });
    });

    // 6. Command Palette (Ctrl+K) in Admin
    const cmdModalEl = document.getElementById('commandPaletteModal');
    if (cmdModalEl && window.bootstrap) {
        const cmdModal = new bootstrap.Modal(cmdModalEl);
        const cmdInput = document.getElementById('cmdPaletteInput');
        const cmdItems = cmdModalEl.querySelectorAll('[data-cmd-item]');

        document.addEventListener('keydown', e => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                cmdModal.toggle();
            }
        });

        cmdModalEl.addEventListener('shown.bs.modal', () => {
            if (cmdInput) {
                cmdInput.value = '';
                cmdItems.forEach(i => i.style.display = '');
                cmdInput.focus();
            }
        });

        if (cmdInput) {
            cmdInput.addEventListener('input', () => {
                const q = cmdInput.value.toLowerCase();
                cmdItems.forEach(item => {
                    item.style.display = item.textContent.toLowerCase().includes(q) ? '' : 'none';
                });
            });
        }

        const cmdThemeBtn = document.getElementById('cmdToggleTheme');
        if (cmdThemeBtn) {
            cmdThemeBtn.addEventListener('click', () => {
                toggleTheme();
                cmdModal.hide();
            });
        }
    }

    // 7. RFID Autofocus
    const rfidInputs = document.querySelectorAll('.rfid-autofocus');
    rfidInputs.forEach(input => {
        input.focus();
        document.addEventListener('click', (e) => {
            if (!['INPUT', 'TEXTAREA', 'SELECT', 'BUTTON', 'A', 'LABEL'].includes(e.target.tagName)) {
                input.focus();
            }
        });
    });

    // 8. Live Table Search & Filter
    const searchInput = document.getElementById('tableSearch');
    const filterKelas = document.getElementById('filterKelas');
    const filterStatus = document.getElementById('filterStatus');

    function applyTableFilters() {
        const rows = document.querySelectorAll('#dataTable tbody tr');
        const query = searchInput ? searchInput.value.toLowerCase() : '';
        const kelasVal = filterKelas ? filterKelas.value.toLowerCase() : '';
        const statusVal = filterStatus ? filterStatus.value : '';

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const rowKelas = (row.dataset.kelas || '').toLowerCase();
            const rowStatus = row.dataset.status || '';

            const matchSearch = !query || text.includes(query);
            const matchKelas = !kelasVal || rowKelas === kelasVal;
            const matchStatus = !statusVal || rowStatus === statusVal;

            row.style.display = (matchSearch && matchKelas && matchStatus) ? '' : 'none';
        });
    }

    if (searchInput) searchInput.addEventListener('input', applyTableFilters);
    if (filterKelas) filterKelas.addEventListener('change', applyTableFilters);
    if (filterStatus) filterStatus.addEventListener('change', applyTableFilters);

    // 9. Countdown Timer
    document.querySelectorAll('[data-countdown]').forEach(el => {
        const targetTime = new Date(el.dataset.countdown).getTime();
        if (isNaN(targetTime)) return;

        const tick = () => {
            const diff = targetTime - Date.now();
            if (diff <= 0) {
                el.textContent = 'Waktu Habis';
                return;
            }
            const d = Math.floor(diff / 86400000);
            const h = Math.floor((diff % 86400000) / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            const s = Math.floor((diff % 60000) / 1000);
            const pad = n => String(n).padStart(2, '0');
            el.textContent = (d > 0 ? `${d}h ` : '') + `${pad(h)}:${pad(m)}:${pad(s)}`;
        };
        tick();
        setInterval(tick, 1000);
    });
});

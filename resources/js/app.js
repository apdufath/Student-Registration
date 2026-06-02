import './bootstrap';
import { initChat } from './chat';
import { showToast } from './toast';

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initSidebar();
    initUserNavbar();
    initToasts();
    initModals();
    initImagePreviews();
    initStudentSearch();
    initFormLoading();
    initThemeToggle();
    initGlassSelects();
    initChat();
});

function initGlassSelects() {
    const closeAll = () => {
        document.querySelectorAll('[data-glass-select]').forEach((wrapper) => {
            wrapper.querySelector('[data-glass-select-menu]')?.classList.add('hidden');
            wrapper.querySelector('[data-glass-select-trigger]')?.setAttribute('aria-expanded', 'false');
        });
    };

    document.querySelectorAll('[data-glass-select]').forEach((wrapper) => {
        const select = wrapper.querySelector('.glass-select-native');
        const trigger = wrapper.querySelector('[data-glass-select-trigger]');
        const menu = wrapper.querySelector('[data-glass-select-menu]');
        const label = wrapper.querySelector('[data-glass-select-label');

        if (!select || !trigger || !menu || !label) {
            return;
        }

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = !menu.classList.contains('hidden');
            closeAll();
            if (!isOpen) {
                menu.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });

        wrapper.querySelectorAll('.glass-select-option').forEach((option) => {
            option.addEventListener('click', () => {
                select.value = option.dataset.value ?? '';
                label.textContent = option.textContent?.trim() ?? '';

                wrapper.querySelectorAll('.glass-select-option').forEach((item) => {
                    const selected = item === option;
                    item.classList.toggle('is-selected', selected);
                    item.setAttribute('aria-selected', selected ? 'true' : 'false');
                });

                menu.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            });
        });
    });

    document.addEventListener('click', closeAll);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAll();
        }
    });
}

function initTheme() {
    const html = document.documentElement;
    const serverTheme = document.body.dataset.userTheme;
    const stored = localStorage.getItem('theme');
    const theme = stored || serverTheme || 'light';
    applyTheme(theme);
}

function applyTheme(theme) {
    document.documentElement.classList.toggle('dark', theme === 'dark');
    localStorage.setItem('theme', theme);
    document.querySelectorAll('[data-theme-toggle]').forEach((el) => {
        el.setAttribute('aria-checked', theme === 'dark' ? 'true' : 'false');
    });
}

function initThemeToggle() {
    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', async () => {
            const isDark = document.documentElement.classList.contains('dark');
            const newTheme = isDark ? 'light' : 'dark';
            applyTheme(newTheme);

            const url = document.body.dataset.themeUrl;
            if (url) {
                try {
                    await fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                            Accept: 'application/json',
                        },
                        body: JSON.stringify({ theme: newTheme }),
                    });
                } catch {
                    /* preference saved locally */
                }
            }
        });
    });
}

function initSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const openBtn = document.getElementById('sidebar-open');
    const closeBtn = document.getElementById('sidebar-close');
    const collapseBtn = document.getElementById('sidebar-collapse');

    const open = () => {
        sidebar?.classList.remove('-translate-x-full');
        overlay?.classList.remove('hidden');
    };

    const close = () => {
        sidebar?.classList.add('-translate-x-full');
        overlay?.classList.add('hidden');
    };

    openBtn?.addEventListener('click', open);
    closeBtn?.addEventListener('click', close);
    overlay?.addEventListener('click', close);

    const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

    const setCollapsed = (collapsed) => {
        if (!isDesktop()) {
            document.documentElement.classList.remove('sidebar-collapsed');
            return;
        }

        document.documentElement.classList.toggle('sidebar-collapsed', collapsed);
        collapseBtn?.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        collapseBtn?.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
        collapseBtn?.setAttribute('title', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
        try {
            localStorage.setItem('sidebar-collapsed', collapsed ? 'true' : 'false');
        } catch {
            /* ignore */
        }
    };

    collapseBtn?.addEventListener('click', (event) => {
        event.preventDefault();
        setCollapsed(!document.documentElement.classList.contains('sidebar-collapsed'));
    });

    const restoreCollapsed = () => {
        if (isDesktop() && localStorage.getItem('sidebar-collapsed') === 'true') {
            setCollapsed(true);
        } else {
            setCollapsed(false);
        }
    };

    restoreCollapsed();
    window.addEventListener('resize', restoreCollapsed);
}

function initUserNavbar() {
    const toggle = document.getElementById('navbar-toggle');
    const menu = document.getElementById('navbar-mobile-menu');
    const overlay = document.getElementById('navbar-overlay');

    if (!toggle || !menu) {
        return;
    }

    document.documentElement.classList.remove('sidebar-collapsed');

    const open = () => {
        menu.classList.remove('hidden');
        menu.classList.add('open');
        menu.setAttribute('aria-hidden', 'false');
        overlay?.classList.remove('hidden');
        overlay?.classList.add('open');
        overlay?.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Close menu');
        document.body.classList.add('overflow-hidden');
    };

    const close = () => {
        menu.classList.add('hidden');
        menu.classList.remove('open');
        menu.setAttribute('aria-hidden', 'true');
        overlay?.classList.add('hidden');
        overlay?.classList.remove('open');
        overlay?.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Open menu');
        document.body.classList.remove('overflow-hidden');
    };

    toggle.addEventListener('click', () => {
        if (menu.classList.contains('hidden')) {
            open();
        } else {
            close();
        }
    });

    overlay?.addEventListener('click', close);

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', close);
    });

    window.addEventListener('resize', () => {
        if (window.matchMedia('(min-width: 1024px)').matches) {
            close();
        }
    });
}

function initToasts() {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const flash = container.dataset.flash;
    if (flash) {
        try {
            const data = JSON.parse(flash);
            showToast(data.type || 'success', data.message);
        } catch {
            /* ignore */
        }
    }

    document.querySelectorAll('[data-toast]').forEach((el) => {
        showToast(el.dataset.toastType || 'info', el.textContent.trim());
        el.remove();
    });
}

function initModals() {
    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.modalOpen;
            document.getElementById(id)?.classList.remove('hidden');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('[data-modal]');
            modal?.classList.add('hidden');
        });
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.add('hidden');
        });
    });
}

function initImagePreviews() {
    document.querySelectorAll('[data-image-preview]').forEach((input) => {
        const previewId = input.dataset.imagePreview;
        const preview = document.getElementById(previewId);
        if (!preview) return;

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target?.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    });
}

function initStudentSearch() {
    const input = document.getElementById('student-search');
    const tbody = document.getElementById('student-search-results');
    const url = input?.dataset.searchUrl;

    if (!input || !tbody || !url) return;

    let timeout;
    input.addEventListener('input', () => {
        clearTimeout(timeout);
        timeout = setTimeout(async () => {
            const q = input.value.trim();
            tbody.classList.add('opacity-50');

            try {
                const res = await fetch(`${url}?q=${encodeURIComponent(q)}`, {
                    headers: { Accept: 'application/json' },
                });
                const json = await res.json();
                renderSearchResults(tbody, json.data || [], input.dataset.canEdit === '1');
            } catch {
                /* keep existing rows */
            } finally {
                tbody.classList.remove('opacity-50');
            }
        }, 300);
    });
}

function renderSearchResults(tbody, students, canEdit) {
    if (!students.length) {
        tbody.innerHTML = `<tr><td colspan="7" class="px-4 py-12 text-center text-gray-500">No students found.</td></tr>`;
        return;
    }

    tbody.innerHTML = students
        .map(
            (s) => `
        <tr>
            <td><img src="${escapeHtml(s.photo_url)}" alt="" class="h-10 w-10 rounded-full object-cover" loading="lazy"></td>
            <td class="font-medium">${escapeHtml(s.name)}</td>
            <td class="hidden md:table-cell max-w-xs truncate">${escapeHtml(s.address)}</td>
            <td>${escapeHtml(s.phone)}</td>
            <td>${escapeHtml(s.email)}</td>
            <td class="hidden sm:table-cell">${escapeHtml(s.created_at)}</td>
            <td>
                <div class="flex gap-2">
                    ${
                        canEdit && s.edit_url
                            ? `<a href="${escapeHtml(s.edit_url)}" class="btn-ghost !px-2 !py-1 text-brand-primary">Edit</a>
                               <button type="button" data-modal-open="delete-modal-${s.id}" class="btn-ghost !px-2 !py-1 text-red-500">Delete</button>`
                            : '<span class="text-gray-400 text-xs">View only</span>'
                    }
                </div>
            </td>
        </tr>`
        )
        .join('');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function initFormLoading() {
    document.querySelectorAll('form[data-loading]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.dataset.originalText = btn.innerHTML;
                btn.innerHTML = '<span class="loading-spinner"></span> Processing...';
            }
        });
    });
}

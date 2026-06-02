function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function dismissToast(toast) {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(100%)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(() => toast.remove(), 300);
}

export function showToast(type, message) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const colors = {
        success: 'border-green-500/50 bg-green-500/10 text-green-800 dark:text-green-200',
        error: 'border-red-500/50 bg-red-500/10 text-red-800 dark:text-red-200',
        warning: 'border-yellow-500/50 bg-yellow-500/10 text-yellow-800 dark:text-yellow-200',
        info: 'border-blue-500/50 bg-blue-500/10 text-blue-800 dark:text-blue-200',
    };

    const toast = document.createElement('div');
    toast.className = `glass-panel pointer-events-auto flex items-center gap-3 border px-4 py-3 text-sm shadow-2xl animate-[slideIn_0.3s_ease] ${colors[type] || colors.info}`;
    toast.innerHTML = `
        <span class="flex-1">${escapeHtml(message)}</span>
        <button type="button" class="btn-ghost !p-1" aria-label="Dismiss">&times;</button>
    `;

    toast.querySelector('button')?.addEventListener('click', () => dismissToast(toast));
    container.appendChild(toast);

    setTimeout(() => dismissToast(toast), 5000);
}

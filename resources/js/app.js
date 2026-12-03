document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar drawer
    const drawer = document.getElementById('mobile-sidebar');
    const backdrop = document.getElementById('mobile-sidebar-backdrop');
    document.querySelectorAll('[data-drawer-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            drawer?.classList.remove('-translate-x-full');
            backdrop?.classList.remove('hidden');
        });
    });
    document.querySelectorAll('[data-drawer-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            drawer?.classList.add('-translate-x-full');
            backdrop?.classList.add('hidden');
        });
    });

    // Desktop sidebar collapse
    const desktopSidebar = document.getElementById('desktop-sidebar');
    const collapseBtn = document.querySelector('[data-sidebar-collapse]');
    if (desktopSidebar && collapseBtn) {
        collapseBtn.addEventListener('click', () => {
            desktopSidebar.classList.toggle('w-64');
            desktopSidebar.classList.toggle('w-20');
            desktopSidebar.querySelectorAll('[data-sidebar-text]').forEach((el) => {
                el.classList.toggle('hidden');
            });
        });
    }

    // Double submit prevention & loading indicator
    document.querySelectorAll('form[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.submitting === 'true') {
                e.preventDefault();
                return;
            }
            const confirmMsg = form.dataset.confirm;
            if (confirmMsg && !window.confirm(confirmMsg)) {
                e.preventDefault();
                return;
            }
            form.dataset.submitting = 'true';
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-70', 'cursor-not-allowed');
                const loadingLabel = submitBtn.dataset.loadingText || 'Memproses...';
                submitBtn.dataset.originalText = submitBtn.innerHTML;
                submitBtn.textContent = loadingLabel;
            }
        });
    });

    // Confirmation on regular forms with data-confirm
    document.querySelectorAll('form[data-confirm]:not([data-loading-form])').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // Image preview for file inputs
    document.querySelectorAll('input[type="file"][data-image-preview]').forEach((input) => {
        const targetId = input.dataset.imagePreview;
        const container = document.getElementById(targetId);
        if (!container) return;

        input.addEventListener('change', () => {
            container.innerHTML = '';
            const files = Array.from(input.files || []);
            if (files.length === 0) {
                container.classList.add('hidden');
                return;
            }
            container.classList.remove('hidden');
            files.forEach((file) => {
                if (!file.type.startsWith('image/')) {
                    const chip = document.createElement('div');
                    chip.className = 'rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700';
                    chip.textContent = file.name;
                    container.appendChild(chip);
                    return;
                }
                const reader = new FileReader();
                reader.onload = (ev) => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'relative overflow-hidden rounded-lg border border-slate-200 bg-slate-50';
                    const img = document.createElement('img');
                    img.src = ev.target?.result;
                    img.alt = file.name;
                    img.className = 'h-24 w-full object-cover';
                    wrapper.appendChild(img);
                    container.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        });
    });
});

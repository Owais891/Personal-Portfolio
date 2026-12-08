/* =====================================================================
   admin.js — lightweight admin dashboard helpers
   - Confirm deletes
   - Auto-dismiss alerts
   - Live image preview on file inputs
   ===================================================================== */
(function () {
    'use strict';

    // Confirm before any destructive action (forms/buttons with .confirm)
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form.classList.contains('confirm-delete')) return;
        const msg = form.getAttribute('data-confirm') || 'Are you sure you want to delete this item? This cannot be undone.';
        if (!confirm(msg)) { e.preventDefault(); }
    });

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('a.confirm-delete, button.confirm-delete');
        if (!btn) return;
        const msg = btn.getAttribute('data-confirm') || 'Are you sure you want to delete this item?';
        if (!confirm(msg)) { e.preventDefault(); }
    });

    // Auto-dismiss alerts after 5s
    Array.from(document.querySelectorAll('.alert')).forEach(a => {
        setTimeout(() => {
            a.style.transition = 'opacity .4s, transform .4s';
            a.style.opacity = '0';
            a.style.transform = 'translateY(-8px)';
            setTimeout(() => a.remove(), 420);
        }, 5000);
    });

    // Live image preview for file inputs with data-preview="img-selector"
    Array.from(document.querySelectorAll('input[type="file"][data-preview]')).forEach(input => {
        input.addEventListener('change', () => {
            const sel = input.getAttribute('data-preview');
            const img = document.querySelector(sel);
            if (!img || !input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = (e) => { img.src = e.target.result; };
            reader.readAsDataURL(input.files[0]);
        });
    });
})();

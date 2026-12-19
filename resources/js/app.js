document.addEventListener('DOMContentLoaded', () => {
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu-drawer');

    if (mobileToggle && mobileMenu) {
        const closeMenu = () => {
            mobileMenu.hidden = true;
            mobileToggle.setAttribute('aria-expanded', 'false');
        };

        mobileToggle.addEventListener('click', () => {
            const isOpen = mobileToggle.getAttribute('aria-expanded') === 'true';
            mobileMenu.hidden = isOpen;
            mobileToggle.setAttribute('aria-expanded', String(!isOpen));
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !mobileMenu.hidden) {
                closeMenu();
                mobileToggle.focus();
            }
        });
    }

    const adminDrawerToggle = document.getElementById('admin-drawer-toggle');
    const adminDrawer = document.getElementById('admin-mobile-drawer');
    const adminDrawerClose = document.getElementById('admin-drawer-close');
    const adminDrawerBackdrop = document.getElementById('admin-drawer-backdrop');

    if (adminDrawerToggle && adminDrawer) {
        const closeAdminDrawer = () => {
            adminDrawer.hidden = true;
            adminDrawerToggle.setAttribute('aria-expanded', 'false');
        };

        adminDrawerToggle.addEventListener('click', () => {
            const isOpen = adminDrawerToggle.getAttribute('aria-expanded') === 'true';
            adminDrawer.hidden = isOpen;
            adminDrawerToggle.setAttribute('aria-expanded', String(!isOpen));
        });

        adminDrawerClose?.addEventListener('click', closeAdminDrawer);
        adminDrawerBackdrop?.addEventListener('click', closeAdminDrawer);
        adminDrawer.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeAdminDrawer);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !adminDrawer.hidden) {
                closeAdminDrawer();
                adminDrawerToggle.focus();
            }
        });
    }

    const editDrawer = document.getElementById('edit-menu-drawer');
    const editForm = document.getElementById('edit-menu-form');

    if (editDrawer && editForm) {
        const editBackdrop = document.getElementById('edit-drawer-backdrop');
        const editClose = document.getElementById('edit-drawer-close');
        const editCancel = document.getElementById('edit-drawer-cancel');
        const editSubtitle = document.getElementById('edit-drawer-subtitle');
        const editNama = document.getElementById('edit-nama');
        const editKategori = document.getElementById('edit-kategori');
        const editHarga = document.getElementById('edit-harga');
        const editDeskripsi = document.getElementById('edit-deskripsi');
        const editBestSeller = document.getElementById('edit-best-seller');
        const editAvailable = document.getElementById('edit-available');
        const editPreview = document.getElementById('edit-gambar-preview');
        const editGambarInput = document.getElementById('edit-gambar-input');
        const editRemoveGambar = document.getElementById('edit-remove-gambar');
        let lastTriggerBtn = null;

        const closeEditDrawer = () => {
            editDrawer.hidden = true;
            if (editGambarInput) editGambarInput.value = '';
            if (editRemoveGambar) editRemoveGambar.checked = false;
            lastTriggerBtn?.focus();
        };

        document.querySelectorAll('[data-edit-menu-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                lastTriggerBtn = btn;
                editForm.action = btn.dataset.updateUrl || '';
                if (editSubtitle) editSubtitle.textContent = btn.dataset.nama || '';
                if (editNama) editNama.value = btn.dataset.nama || '';
                if (editKategori) editKategori.value = btn.dataset.kategori || 'Seblak';
                if (editHarga) editHarga.value = btn.dataset.harga || '';
                if (editDeskripsi) editDeskripsi.value = btn.dataset.deskripsi || '';
                if (editBestSeller) editBestSeller.checked = btn.dataset.bestSeller === '1';
                if (editAvailable) editAvailable.checked = btn.dataset.available === '1';
                if (editPreview) editPreview.src = btn.dataset.gambarUrl || '/images/menu-seblak.svg';
                if (editRemoveGambar) editRemoveGambar.checked = false;
                if (editGambarInput) editGambarInput.value = '';

                editDrawer.hidden = false;
                editNama?.focus();
            });
        });

        editGambarInput?.addEventListener('change', () => {
            const file = editGambarInput.files?.[0];
            if (file && editPreview) {
                editPreview.src = URL.createObjectURL(file);
                if (editRemoveGambar) editRemoveGambar.checked = false;
            }
        });

        editBackdrop?.addEventListener('click', closeEditDrawer);
        editClose?.addEventListener('click', closeEditDrawer);
        editCancel?.addEventListener('click', closeEditDrawer);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !editDrawer.hidden) {
                closeEditDrawer();
            }
        });
    }

    const heroFrame = document.querySelector('[data-hero-tilt]');
    const canTilt = heroFrame
        && window.matchMedia('(hover: hover) and (pointer: fine)').matches
        && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (canTilt) {
        let rafId = null;

        heroFrame.addEventListener('pointermove', (event) => {
            if (rafId) cancelAnimationFrame(rafId);
            rafId = requestAnimationFrame(() => {
                const rect = heroFrame.getBoundingClientRect();
                const x = (event.clientX - rect.left) / rect.width - 0.5;
                const y = (event.clientY - rect.top) / rect.height - 0.5;
                const rotateY = (x * 6).toFixed(2);
                const rotateX = (-y * 6).toFixed(2);
                heroFrame.style.transform = `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
            });
        });

        heroFrame.addEventListener('pointerleave', () => {
            if (rafId) cancelAnimationFrame(rafId);
            heroFrame.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg)';
        });
    }

    const showToast = (message, isError = false) => {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast-banner pointer-events-auto rounded-[14px] border-[1.5px] px-4 py-3 text-sm font-medium shadow-md ${
            isError
                ? 'bg-[#790D17] text-[#FFD900] border-[#FFD900]'
                : 'bg-[#FFD900] text-[#790D17] border-[#790D17]'
        }`;
        toast.setAttribute('role', 'status');
        toast.textContent = message;
        container.appendChild(toast);

        window.setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(8px)';
            window.setTimeout(() => toast.remove(), 220);
        }, 2800);
    };

    document.querySelectorAll('form[data-add-to-cart-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                const data = await response.json();
                if (!response.ok) {
                    showToast(data.message || 'Gagal menambahkan item.', true);
                    return;
                }

                document.querySelectorAll('[data-cart-badge]').forEach((badge) => {
                    badge.textContent = String(data.cart_count);
                    badge.hidden = data.cart_count <= 0;
                });

                showToast(data.message || 'Ditambahkan ke keranjang.');
                const noteInput = form.querySelector('input[name="catatan_item"]');
                if (noteInput) noteInput.value = '';
            } catch {
                form.submit();
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    });
});

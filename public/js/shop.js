(function () {
    const data = window.KOVUPET_SHOP_DATA;
    if (!data) return;

    const searchInput = document.getElementById('shopSearchInput');
    const searchClear = document.getElementById('shopSearchClear');
    const sortSelect = document.getElementById('shopSortSelect');
    const wishlistFilterBtn = document.getElementById('wishlistFilterBtn');
    const wishlistCountBadge = document.getElementById('wishlistCountBadge');
    const categoryPills = document.getElementById('categoryPills');
    const petPills = document.getElementById('petPills');
    const grid = document.getElementById('shopProductGrid');
    const visibleCountEl = document.getElementById('shopVisibleCount');
    const emptyState = document.getElementById('shopEmptyState');
    const resetFiltersBtn = document.getElementById('resetFiltersBtn');

    const backdrop = document.getElementById('shopBackdrop');
    const qvModal = document.getElementById('quickViewModal');
    const qvClose = document.getElementById('qvClose');
    const miniDrawer = document.getElementById('miniCartDrawer');
    const drawerClose = document.getElementById('drawerClose');
    const drawerBody = document.getElementById('drawerCartBody');
    const drawerCount = document.getElementById('drawerCartCount');
    const drawerSubtotal = document.getElementById('drawerSubtotal');
    const drawerCheckoutBtn = document.getElementById('drawerCheckoutBtn');
    const toast = document.getElementById('shopToast');

    let state = {
        search: (searchInput?.value || '').trim().toLowerCase(),
        category: categoryPills?.querySelector('.is-active')?.dataset.category || 'All',
        pet: petPills?.querySelector('.is-active')?.dataset.pet || 'All',
        sort: sortSelect?.value || 'featured',
        wishlistOnly: false,
    };

    let toastTimer = null;
    function showToast(msg) {
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 2800);
    }

    function updateHeaderCartBadges(count) {
        document.querySelectorAll('.js-cart-count').forEach((el) => {
            el.textContent = String(count);
        });
        if (drawerCount) drawerCount.textContent = String(count);
    }

    function formatMoney(n) {
        return '$' + Number(n || 0).toFixed(2);
    }

    function renderDrawer(cart) {
        if (!drawerBody) return;
        updateHeaderCartBadges(cart.count || 0);
        if (drawerSubtotal) drawerSubtotal.textContent = formatMoney(cart.subtotal || 0);

        if (!cart.items || cart.items.length === 0) {
            drawerBody.innerHTML =
                '<div style="text-align:center; padding:48px 16px; color:#6B7280;">' +
                '<p style="font-weight:700; color:#111827; margin:0 0 6px;">Your cart is empty</p>' +
                '<p style="margin:0; font-size:0.88rem;">Add a KovuPet collar or accessory to get started.</p>' +
                '</div>';
            if (drawerCheckoutBtn) drawerCheckoutBtn.style.opacity = '0.5';
            return;
        }

        if (drawerCheckoutBtn) drawerCheckoutBtn.style.opacity = '1';

        drawerBody.innerHTML = cart.items
            .map((item) => {
                return (
                    '<div class="bm-cart-row" style="grid-template-columns:64px minmax(0,1fr) auto; padding:12px 0;">' +
                    '<img src="' + item.image + '" alt="' + item.name + '" class="bm-cart-thumb" style="width:64px; height:64px;">' +
                    '<div>' +
                    '<div style="font-weight:700; font-size:0.9rem; color:#111827; margin-bottom:2px;">' + item.name + '</div>' +
                    '<div style="font-size:0.78rem; color:#6B7280; margin-bottom:8px;">' + item.variant + '</div>' +
                    '<div style="display:flex; align-items:center; gap:8px;">' +
                    '<div class="bm-qty-stepper" style="height:30px;">' +
                    '<button type="button" data-drawer-qty="' + encodeURIComponent(item.key) + '" data-next="' + (item.quantity - 1) + '" style="width:28px; height:28px;">&minus;</button>' +
                    '<input type="text" value="' + item.quantity + '" readonly style="width:28px; font-size:0.84rem;">' +
                    '<button type="button" data-drawer-qty="' + encodeURIComponent(item.key) + '" data-next="' + (item.quantity + 1) + '" style="width:28px; height:28px;">+</button>' +
                    '</div>' +
                    '<button type="button" data-drawer-remove="' + encodeURIComponent(item.key) + '" style="border:none; background:none; color:#9CA3AF; cursor:pointer; font-size:0.8rem;">Remove</button>' +
                    '</div>' +
                    '</div>' +
                    '<strong style="font-size:0.92rem; color:#111827;">' + formatMoney(item.line_total) + '</strong>' +
                    '</div>'
                );
            })
            .join('');
    }

    function openDrawer() {
        if (!miniDrawer || !backdrop) return;
        closeQuickView(false);
        backdrop.classList.add('is-open');
        miniDrawer.classList.add('is-open');
    }

    function closeDrawer() {
        if (!miniDrawer || !backdrop) return;
        miniDrawer.classList.remove('is-open');
        if (!qvModal?.classList.contains('is-open')) {
            backdrop.classList.remove('is-open');
        }
    }

    function openQuickView(productId) {
        const product = data.products.find((p) => p.id === Number(productId));
        if (!product || !qvModal || !backdrop) return;
        closeDrawer();

        const qvImg = document.getElementById('qvImage');
        qvImg.src = product.image;
        qvImg.alt = product.name;
        const qvWrap = qvImg.parentElement;
        if (qvWrap) {
            qvWrap.className = 'bm-media-stage ' + (product.view_style || 'bm-style-1');
            qvImg.className = 'bm-media-img';
        }
        document.getElementById('qvCategory').textContent = product.category + ' · ' + product.pet_type;
        document.getElementById('qvTitle').textContent = product.name;
        document.getElementById('qvRating').innerHTML =
            '<span style="color:#F59E0B;">&#9733;&#9733;&#9733;&#9733;&#9733;</span> <strong>(' +
            Number(product.rating).toFixed(1) +
            ')</strong> &middot; ' +
            product.reviews_count +
            ' reviews';
        document.getElementById('qvPrice').innerHTML =
            formatMoney(product.price) +
            (product.compare_price
                ? ' <span class="bm-card__compare" style="font-size:1rem;">' + formatMoney(product.compare_price) + '</span>'
                : '');
        document.getElementById('qvDesc').textContent = product.description;
        document.getElementById('qvProductId').value = product.id;
        document.getElementById('qvQty').value = 1;
        document.getElementById('qvFullLink').href = data.routes.productBase + '/' + product.slug;

        const varWrap = document.getElementById('qvVariantPills');
        const varInput = document.getElementById('qvVariantInput');
        varWrap.innerHTML = '';
        (product.variants || ['Standard']).forEach((v, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'bm-option-pill' + (idx === 0 ? ' is-selected' : '');
            btn.textContent = v;
            btn.addEventListener('click', () => {
                varWrap.querySelectorAll('.bm-option-pill').forEach((b) => b.classList.remove('is-selected'));
                btn.classList.add('is-selected');
                varInput.value = v;
            });
            varWrap.appendChild(btn);
        });
        varInput.value = (product.variants && product.variants[0]) || 'Standard';

        const colWrap = document.getElementById('qvColorPills');
        const colInput = document.getElementById('qvColorInput');
        colWrap.innerHTML = '';
        (product.colors || ['Matte Obsidian']).forEach((c, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'bm-option-pill' + (idx === 0 ? ' is-selected' : '');
            btn.textContent = c;
            btn.addEventListener('click', () => {
                colWrap.querySelectorAll('.bm-option-pill').forEach((b) => b.classList.remove('is-selected'));
                btn.classList.add('is-selected');
                colInput.value = c;
            });
            colWrap.appendChild(btn);
        });
        colInput.value = (product.colors && product.colors[0]) || 'Matte Obsidian';

        backdrop.classList.add('is-open');
        qvModal.classList.add('is-open');
    }

    function closeQuickView(hideBackdrop = true) {
        if (!qvModal) return;
        qvModal.classList.remove('is-open');
        if (hideBackdrop && backdrop && !miniDrawer?.classList.contains('is-open')) {
            backdrop.classList.remove('is-open');
        }
    }

    function applyFilters() {
        if (!grid) return;
        const cards = Array.from(grid.querySelectorAll('.bm-card'));
        let visible = [];

        cards.forEach((card) => {
            const name = card.dataset.name || '';
            const cat = card.dataset.category || '';
            const pet = card.dataset.pet || '';
            const saved = card.dataset.saved === '1';

            let ok = true;
            if (state.category !== 'All' && cat !== state.category) ok = false;
            if (state.pet === 'Dogs' && !pet.includes('Dogs')) ok = false;
            if (state.pet === 'Cats' && !pet.includes('Cats')) ok = false;
            if (state.search && !name.includes(state.search)) ok = false;
            if (state.wishlistOnly && !saved) ok = false;

            card.style.display = ok ? '' : 'none';
            if (ok) visible.push(card);
        });

        // Sort visible cards
        const sorted = [...cards].sort((a, b) => {
            if (state.sort === 'price_asc') return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            if (state.sort === 'price_desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            if (state.sort === 'rating') {
                return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating) ||
                    parseInt(b.dataset.reviews, 10) - parseInt(a.dataset.reviews, 10);
            }
            return parseInt(a.dataset.productId, 10) - parseInt(b.dataset.productId, 10);
        });
        sorted.forEach((c) => grid.appendChild(c));

        if (visibleCountEl) visibleCountEl.textContent = String(visible.length);
        if (emptyState) emptyState.style.display = visible.length === 0 ? 'block' : 'none';
        if (searchClear) searchClear.classList.toggle('is-visible', state.search.length > 0);
    }

    // Event bindings: Search, Categories, Pets, Sort, Wishlist filter
    searchInput?.addEventListener('input', () => {
        state.search = searchInput.value.trim().toLowerCase();
        applyFilters();
    });

    searchClear?.addEventListener('click', () => {
        searchInput.value = '';
        state.search = '';
        applyFilters();
        searchInput.focus();
    });

    sortSelect?.addEventListener('change', () => {
        state.sort = sortSelect.value;
        applyFilters();
    });

    categoryPills?.querySelectorAll('.bm-pill').forEach((btn) => {
        btn.addEventListener('click', () => {
            categoryPills.querySelectorAll('.bm-pill').forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            state.category = btn.dataset.category;
            applyFilters();
        });
    });

    petPills?.querySelectorAll('.bm-pill').forEach((btn) => {
        btn.addEventListener('click', () => {
            petPills.querySelectorAll('.bm-pill').forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            state.pet = btn.dataset.pet;
            applyFilters();
        });
    });

    wishlistFilterBtn?.addEventListener('click', () => {
        state.wishlistOnly = !state.wishlistOnly;
        wishlistFilterBtn.classList.toggle('is-active', state.wishlistOnly);
        wishlistFilterBtn.setAttribute('aria-pressed', state.wishlistOnly ? 'true' : 'false');
        applyFilters();
    });

    resetFiltersBtn?.addEventListener('click', () => {
        state = { search: '', category: 'All', pet: 'All', sort: 'featured', wishlistOnly: false };
        if (searchInput) searchInput.value = '';
        if (sortSelect) sortSelect.value = 'featured';
        wishlistFilterBtn?.classList.remove('is-active');
        categoryPills?.querySelectorAll('.bm-pill').forEach((b) => b.classList.toggle('is-active', b.dataset.category === 'All'));
        petPills?.querySelectorAll('.bm-pill').forEach((b) => b.classList.toggle('is-active', b.dataset.pet === 'All'));
        applyFilters();
    });

    // Quick View triggers & Quantity stepper inside Quick View
    document.querySelectorAll('[data-quickview]').forEach((btn) => {
        btn.addEventListener('click', () => openQuickView(btn.dataset.quickview));
    });

    qvModal?.querySelector('[data-qty-minus]')?.addEventListener('click', () => {
        const q = document.getElementById('qvQty');
        q.value = Math.max(1, parseInt(q.value || '1', 10) - 1);
    });
    qvModal?.querySelector('[data-qty-plus]')?.addEventListener('click', () => {
        const q = document.getElementById('qvQty');
        q.value = Math.min(20, parseInt(q.value || '1', 10) + 1);
    });

    qvClose?.addEventListener('click', () => closeQuickView(true));
    drawerClose?.addEventListener('click', closeDrawer);
    backdrop?.addEventListener('click', () => {
        closeQuickView(false);
        closeDrawer();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeQuickView(false);
            closeDrawer();
        }
    });

    // Header cart icon opens mini-cart drawer on the shop page
    document.querySelectorAll('.js-open-cart-drawer').forEach((el) => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            openDrawer();
        });
    });

    // AJAX Add to Cart
    document.querySelectorAll('.js-add-to-cart-form').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(form);
            try {
                const res = await fetch(data.routes.add, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': data.csrf,
                    },
                    body: fd,
                });
                if (!res.ok) throw new Error('Request failed');
                const json = await res.json();
                renderDrawer(json.cart);
                closeQuickView(false);
                openDrawer();
                showToast(json.message || 'Added to cart!');
            } catch {
                form.submit();
            }
        });
    });

    // AJAX Wishlist toggle
    document.querySelectorAll('[data-wish-toggle]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const productId = btn.dataset.wishToggle;
            const fd = new FormData();
            fd.append('product_id', productId);
            try {
                const res = await fetch(data.routes.wishlist, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': data.csrf,
                    },
                    body: fd,
                });
                if (!res.ok) return;
                const json = await res.json();
                btn.classList.toggle('is-saved', json.saved);
                const svg = btn.querySelector('svg');
                if (svg) svg.setAttribute('fill', json.saved ? 'currentColor' : 'none');
                const card = btn.closest('.bm-card');
                if (card) card.dataset.saved = json.saved ? '1' : '0';
                if (wishlistCountBadge) wishlistCountBadge.textContent = String(json.count);
                showToast(json.saved ? 'Saved to your wishlist' : 'Removed from wishlist');
                if (state.wishlistOnly) applyFilters();
            } catch {}
        });
    });

    // AJAX Mini-Cart Drawer quantity & remove
    drawerBody?.addEventListener('click', async (e) => {
        const qtyBtn = e.target.closest('[data-drawer-qty]');
        const remBtn = e.target.closest('[data-drawer-remove]');

        if (qtyBtn) {
            const fd = new FormData();
            fd.append('key', decodeURIComponent(qtyBtn.dataset.drawerQty));
            fd.append('quantity', qtyBtn.dataset.next);
            const res = await fetch(data.routes.update, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json', 'X-CSRF-TOKEN': data.csrf },
                body: fd,
            });
            if (res.ok) {
                const json = await res.json();
                renderDrawer(json.cart);
            }
        } else if (remBtn) {
            const fd = new FormData();
            fd.append('key', decodeURIComponent(remBtn.dataset.drawerRemove));
            const res = await fetch(data.routes.remove, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json', 'X-CSRF-TOKEN': data.csrf },
                body: fd,
            });
            if (res.ok) {
                const json = await res.json();
                renderDrawer(json.cart);
            }
        }
    });

    // Interactive 3D mouse-tracking parallax movement on product images
    document.querySelectorAll('.js-parallax-media').forEach((media) => {
        const img = media.querySelector('.bm-media-img');
        if (!img) return;
        const baseTransform = window.getComputedStyle(img).transform;

        media.addEventListener('mousemove', (e) => {
            const rect = media.getBoundingClientRect();
            const nx = (e.clientX - rect.left) / rect.width - 0.5;
            const ny = (e.clientY - rect.top) / rect.height - 0.5;
            const moveX = (-nx * 14).toFixed(2);
            const moveY = (-ny * 12).toFixed(2);
            const rotY = (nx * 8).toFixed(2);
            const rotX = (-ny * 7).toFixed(2);
            media.style.setProperty('--bm-tilt', `rotateX(${rotX}deg) rotateY(${rotY}deg)`);
            img.style.transition = 'transform 0.14s ease-out, filter 0.35s ease';
            img.style.transform = `${baseTransform !== 'none' ? baseTransform : ''} translate3d(${moveX}px, ${moveY}px, 0) scale(1.06)`;
        });

        media.addEventListener('mouseleave', () => {
            img.style.transition = 'transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), filter 0.45s ease';
            img.style.transform = '';
        });
    });

    // Initial mini-cart render
    renderDrawer(data.cart || { items: [], count: 0, subtotal: 0 });
})();


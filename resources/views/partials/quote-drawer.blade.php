<dialog id="quote-drawer" @if (request()->routeIs('quote')) open @endif aria-labelledby="quote-drawer-title" class="quote-drawer bg-bg text-ink">
    <div class="flex h-full w-full min-h-0 flex-col overflow-hidden bg-bg">
        <div class="flex items-start justify-between gap-md border-b border-border-soft bg-bg-paper p-lg">
            <div class="flex flex-col gap-2xs">
                <h2 id="quote-drawer-title" data-design-text-token="title" class="font-title text-title text-ink">Daftar Penawaran Anda</h2>
                <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Tinjau perangkat keras yang ingin Anda ajukan.</p>
            </div>
            <button type="button" data-close-quote-drawer aria-label="Tutup daftar penawaran" class="inline-flex h-xl w-xl shrink-0 items-center justify-center rounded-md border border-border-soft bg-bg text-ink transition-colors hover:bg-primary-tint focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <div class="flex min-h-0 flex-1 flex-col gap-md overflow-y-auto p-lg">
            <div id="quote-drawer-items" class="flex flex-col gap-sm"></div>

            <div id="quote-empty-state" hidden class="my-auto flex flex-col items-center gap-md rounded-xl border border-dashed border-border-dashed bg-bg-paper px-lg py-2xl text-center shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]">
                <span class="inline-flex h-3xl w-3xl items-center justify-center rounded-full bg-primary-tint text-primary">
                    <svg aria-hidden="true" focusable="false" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </span>
                <div class="flex flex-col gap-xs">
                    <h3 data-design-text-token="title" class="font-title text-title text-ink">Daftar Penawaran Anda Kosong.</h3>
                    <p data-design-text-token="body-small" class="font-body text-body-small text-text-muted text-pretty">Jelajahi koleksi perangkat keras kami dan tambahkan perangkat yang dibutuhkan bisnis Anda.</p>
                </div>
                <a href="{{ route('hardware') }}#katalog-perangkat" class="inline-flex h-2xl items-center justify-center rounded-full bg-primary px-lg font-button text-button text-bg transition-colors hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span data-design-text-token="button">Jelajahi Perangkat</span>
                </a>
            </div>
        </div>

        <div id="quote-drawer-footer" hidden class="flex flex-col gap-md border-t border-border-soft bg-bg-paper p-lg">
            <div class="flex flex-col gap-xs">
                <div class="flex items-center justify-between">
                    <span data-design-text-token="body-small" class="font-body text-body-small text-text-muted">Produk Dipilih</span>
                    <span id="quote-total-items" data-design-text-token="data" class="font-data text-data text-ink tabular-nums">0 item</span>
                </div>
                <div id="quote-total-row" class="flex items-baseline justify-between">
                    <span data-design-text-token="body" class="font-body text-body text-ink">Estimasi Total</span>
                    <span id="quote-estimated-total" data-design-text-token="title-stat" class="font-headline text-title-stat text-primary tabular-nums">Rp0</span>
                </div>
                <p data-design-text-token="caption" class="font-caption text-caption text-text-muted">Harga akhir dan ketersediaan akan dikonfirmasi oleh tim kami.</p>
            </div>

            <div class="flex flex-col gap-xs">
                <button type="button" id="open-quote-modal-btn" class="inline-flex h-2xl w-full items-center justify-center rounded-full bg-primary px-lg font-button text-button text-bg transition-colors hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span data-design-text-token="button">Ajukan Penawaran</span>
                </button>
                <button type="button" data-close-quote-drawer class="inline-flex h-2xl w-full items-center justify-center rounded-full border border-border-soft bg-transparent px-lg font-button text-button text-ink transition-colors hover:bg-primary-tint focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span data-design-text-token="button">Lanjut Jelajahi</span>
                </button>
            </div>
        </div>
    </div>
</dialog>

<dialog id="quote-request-modal" aria-labelledby="quote-modal-title" class="quote-request-modal bg-bg-paper text-ink">
    <div class="flex flex-col gap-lg p-lg sm:p-xl">
        <div class="flex items-start justify-between gap-md border-b border-border-soft pb-sm">
            <div class="flex flex-col gap-2xs">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-primary">PERMINTAAN PENAWARAN</span>
                <h2 id="quote-modal-title" data-design-text-token="title" class="font-title text-title text-ink">Lengkapi Data Bisnis Anda</h2>
            </div>
            <button type="button" id="close-quote-modal-btn" aria-label="Tutup formulir penawaran" class="inline-flex h-xl w-xl shrink-0 items-center justify-center rounded-md border border-border-soft bg-bg text-ink transition-colors hover:bg-primary-tint focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <form id="quote-request-form" method="post" action="mailto:codebasedigitalsolutions@gmail.com" enctype="text/plain" class="flex flex-col gap-md">
            <div class="grid grid-cols-1 gap-md sm:grid-cols-2">
                <div class="flex flex-col gap-2xs">
                    <label for="qr-fullname" data-design-text-token="body-small" class="font-body text-body-small text-ink">Nama Lengkap <span class="text-primary">*</span></label>
                    <input id="qr-fullname" name="fullName" type="text" required placeholder="Nama lengkap Anda" class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink placeholder:text-text-muted focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                </div>
                <div class="flex flex-col gap-2xs">
                    <label for="qr-business" data-design-text-token="body-small" class="font-body text-body-small text-ink">Nama Bisnis <span class="text-primary">*</span></label>
                    <input id="qr-business" name="businessName" type="text" required placeholder="Nama restoran atau kafe" class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink placeholder:text-text-muted focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                </div>
                <div class="flex flex-col gap-2xs">
                    <label for="qr-email" data-design-text-token="body-small" class="font-body text-body-small text-ink">Alamat Email <span class="text-primary">*</span></label>
                    <input id="qr-email" name="email" type="email" required placeholder="anda@restoran.com" class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink placeholder:text-text-muted focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                </div>
                <div class="flex flex-col gap-2xs">
                    <label for="qr-whatsapp" data-design-text-token="body-small" class="font-body text-body-small text-ink">Nomor WhatsApp <span class="text-primary">*</span></label>
                    <input id="qr-whatsapp" name="whatsapp" type="tel" required placeholder="+62 8xx xxxx xxxx" class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink placeholder:text-text-muted focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary tabular-nums">
                </div>
                <div class="flex flex-col gap-2xs">
                    <label for="qr-type" data-design-text-token="body-small" class="font-body text-body-small text-ink">Jenis Bisnis</label>
                    <select id="qr-type" name="businessType" class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <option value>Pilih jenis bisnis (opsional)</option>
                        <option value="Restoran">Restoran</option>
                        <option value="Kafe &amp; Kedai Kopi">Kafe &amp; Kedai Kopi</option>
                        <option value="Makanan Cepat Saji">Makanan Cepat Saji</option>
                        <option value="Bakery">Toko Roti &amp; Kue</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="flex flex-col gap-2xs">
                    <label for="qr-outlets" data-design-text-token="body-small" class="font-body text-body-small text-ink">Jumlah Outlet</label>
                    <select id="qr-outlets" name="outletCount" class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <option value>Pilih jumlah outlet (opsional)</option>
                        <option value="1 Outlet">1 Outlet</option>
                        <option value="2-3 Outlet">2–3 Outlet</option>
                        <option value="4-10 Outlet">4–10 Outlet</option>
                        <option value="Lebih dari 10 Outlet">Lebih dari 10 Outlet</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-2xs">
                <label for="qr-notes" data-design-text-token="body-small" class="font-body text-body-small text-ink">Catatan Tambahan</label>
                <textarea id="qr-notes" name="notes" rows="2" placeholder="Kebutuhan konfigurasi atau pertanyaan lainnya..." class="w-full rounded-md border border-border-soft bg-bg px-md py-sm font-body text-body text-ink placeholder:text-text-muted focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"></textarea>
            </div>

            <div class="flex flex-col gap-xs rounded-lg border border-dashed border-border-dashed bg-bg p-md">
                <span data-design-text-token="eyebrow" class="font-eyebrow text-eyebrow uppercase text-text-muted">RINGKASAN PERANGKAT DIPILIH</span>
                <div id="qr-summary-list" class="flex flex-col gap-2xs"></div>
            </div>

            <button type="submit" class="inline-flex h-2xl w-full items-center justify-center rounded-full bg-primary px-lg font-button text-button text-bg transition-colors hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span data-design-text-token="button">Kirim Permintaan Penawaran</span>
            </button>
        </form>

        <div id="quote-request-success" hidden class="flex flex-col items-center gap-md py-lg text-center">
            <span class="inline-flex h-3xl w-3xl items-center justify-center rounded-full bg-primary-tint text-primary">
                <svg aria-hidden="true" focusable="false" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16 9-5.5 5.5L8 12"/></svg>
            </span>
            <div class="flex max-w-md flex-col gap-xs">
                <h3 data-design-text-token="title" class="font-title text-title text-ink">Permintaan Siap Dikirim</h3>
                <p data-design-text-token="body" class="font-body text-body text-text-muted text-pretty">WhatsApp terbuka dengan detail perangkat pilihan Anda. Tekan Kirim di WhatsApp untuk menyelesaikan permintaan.</p>
            </div>
            <button type="button" id="close-success-modal-btn" class="inline-flex h-2xl items-center justify-center rounded-full bg-primary px-lg font-button text-button text-bg transition-colors hover:bg-primary-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span data-design-text-token="button">Kembali ke Katalog</span>
            </button>
        </div>
    </div>
</dialog>

<div id="quote-toast" role="status" aria-live="polite" hidden class="fixed bottom-lg right-lg z-50 flex items-center gap-xs rounded-full border border-border-soft bg-bg-paper px-lg py-sm">
    <svg aria-hidden="true" focusable="false" class="text-primary" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16 9-5.5 5.5L8 12"/></svg>
    <span id="quote-toast-text" data-design-text-token="body-small" class="font-body text-body-small text-ink">Ditambahkan ke Penawaran</span>
</div>

<script>
    var quoteCart = [];

    try {
        quoteCart = JSON.parse(window.localStorage.getItem('athena-quote-cart') || '[]');
    } catch (error) {
        quoteCart = [];
    }

    if (!Array.isArray(quoteCart)) {
        quoteCart = [];
    }

    quoteCart = quoteCart
        .filter(function (item) {
            return item && typeof item.name === 'string' && Number.isInteger(Number(item.qty)) && Number(item.qty) > 0;
        })
        .map(function (item) {
            return { ...item, qty: Number(item.qty) };
        });

    function saveCart(cart) {
        try {
            window.localStorage.setItem('athena-quote-cart', JSON.stringify(cart));
        } catch (error) {
            // Cart remains usable for the current page if browser storage is unavailable.
        }
    }

    function formatIDR(amount) {
        return 'Rp' + new Intl.NumberFormat('id-ID').format(amount);
    }

    function renderCart() {
        var totalQty = quoteCart.reduce(function (sum, item) {
            return sum + item.qty;
        }, 0);

        var badge = document.getElementById('quote-count');
        var mobileBadge = document.getElementById('mobile-quote-badge');
        var itemsContainer = document.getElementById('quote-drawer-items');
        var emptyState = document.getElementById('quote-empty-state');
        var footer = document.getElementById('quote-drawer-footer');
        var totalItemsEl = document.getElementById('quote-total-items');
        var estimatedTotalEl = document.getElementById('quote-estimated-total');
        var totalRow = document.getElementById('quote-total-row');
        var summaryList = document.getElementById('qr-summary-list');

        if (badge) badge.textContent = String(totalQty);
        if (mobileBadge) mobileBadge.textContent = String(totalQty);
        if (!itemsContainer) return;
        if (totalItemsEl) totalItemsEl.textContent = totalQty + ' item';
        if (summaryList) summaryList.replaceChildren();

        if (quoteCart.length === 0) {
            itemsContainer.replaceChildren();
            if (emptyState) emptyState.removeAttribute('hidden');
            if (footer) footer.setAttribute('hidden', '');
            if (totalRow) totalRow.removeAttribute('hidden');
            if (estimatedTotalEl) estimatedTotalEl.textContent = formatIDR(0);
            window.dispatchEvent(new CustomEvent('quote-cart-updated'));
            return;
        }

        if (emptyState) emptyState.setAttribute('hidden', '');
        if (footer) footer.removeAttribute('hidden');
        itemsContainer.replaceChildren();

        var allPriced = true;
        var grandTotal = 0;

        quoteCart.forEach(function (item, idx) {
            var hasPrice = typeof item.price === 'number' && Number.isFinite(item.price) && item.price > 0;
            var subtotal = hasPrice ? item.price * item.qty : 0;
            if (!hasPrice) allPriced = false;
            grandTotal += subtotal;

            var row = document.createElement('div');
            row.className = 'rounded-lg border border-border-soft bg-bg-paper p-sm flex gap-sm items-start shadow-[0_10px_24px_-4px_rgba(52,68,58,0.22)]';

            var image = document.createElement('img');
            image.src = item.image || '';
            image.alt = item.name || 'Gambar perangkat POS';
            image.className = 'w-[80px] h-[80px] rounded-md object-cover border border-border-soft shrink-0';
            image.onerror = function () {
                this.onerror = null;
                this.style.visibility = 'hidden';
            };

            var content = document.createElement('div');
            content.className = 'flex-1 min-w-0 flex flex-col gap-2xs';

            var header = document.createElement('div');
            header.className = 'flex items-start justify-between gap-xs';

            var productInfo = document.createElement('div');
            productInfo.className = 'min-w-0';

            var productName = document.createElement('h4');
            productName.className = 'font-body text-body text-ink';
            productName.textContent = item.name;

            var productModel = document.createElement('p');
            productModel.className = 'font-data text-data text-text-muted';
            productModel.textContent = item.model || '';
            productInfo.append(productName, productModel);

            var removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.textContent = 'Hapus';
            removeBtn.setAttribute('aria-label', 'Hapus ' + item.name);
            removeBtn.className = 'text-caption font-caption text-text-muted hover:text-ink underline shrink-0';
            removeBtn.addEventListener('click', function () {
                quoteCart.splice(idx, 1);
                saveCart(quoteCart);
                renderCart();
            });
            header.append(productInfo, removeBtn);

            var bottom = document.createElement('div');
            bottom.className = 'flex flex-wrap items-center justify-between gap-xs pt-2xs';

            var quantityControl = document.createElement('div');
            quantityControl.className = 'inline-flex items-center rounded-full border border-ink bg-bg';

            var minusBtn = document.createElement('button');
            minusBtn.type = 'button';
            minusBtn.textContent = '−';
            minusBtn.setAttribute('aria-label', 'Kurangi jumlah ' + item.name);
            minusBtn.className = 'px-md py-xs font-data text-data text-ink hover:bg-primary-tint rounded-l-full transition-colors duration-150';
            minusBtn.addEventListener('click', function () {
                if (quoteCart[idx].qty > 1) {
                    quoteCart[idx].qty -= 1;
                } else {
                    quoteCart.splice(idx, 1);
                }
                saveCart(quoteCart);
                renderCart();
            });

            var quantityText = document.createElement('span');
            quantityText.className = 'px-xs font-data text-data text-ink tabular-nums';
            quantityText.textContent = item.qty;

            var plusBtn = document.createElement('button');
            plusBtn.type = 'button';
            plusBtn.textContent = '+';
            plusBtn.setAttribute('aria-label', 'Tambah jumlah ' + item.name);
            plusBtn.className = 'px-md py-xs font-data text-data text-ink hover:bg-primary-tint rounded-r-full transition-colors duration-150';
            plusBtn.addEventListener('click', function () {
                quoteCart[idx].qty += 1;
                saveCart(quoteCart);
                renderCart();
            });

            quantityControl.append(minusBtn, quantityText, plusBtn);

            var priceText = document.createElement('span');
            priceText.className = 'font-data text-data text-primary tabular-nums';
            priceText.textContent = hasPrice ? formatIDR(subtotal) : 'Harga khusus';
            bottom.append(quantityControl, priceText);
            content.append(header, bottom);
            row.append(image, content);
            itemsContainer.append(row);

            if (summaryList) {
                var summaryItem = document.createElement('div');
                summaryItem.className = 'flex items-center justify-between gap-md font-body text-body-small text-ink';
                var summaryName = document.createElement('span');
                summaryName.textContent = item.qty + 'x ' + item.name;
                var summaryPrice = document.createElement('span');
                summaryPrice.className = 'font-data text-data tabular-nums shrink-0';
                summaryPrice.textContent = hasPrice ? formatIDR(subtotal) : 'Harga khusus';
                summaryItem.append(summaryName, summaryPrice);
                summaryList.append(summaryItem);
            }
        });

        if (totalRow && estimatedTotalEl) {
            if (allPriced) {
                totalRow.removeAttribute('hidden');
                estimatedTotalEl.textContent = formatIDR(grandTotal);
            } else {
                totalRow.setAttribute('hidden', '');
            }
        }

        window.dispatchEvent(new CustomEvent('quote-cart-updated'));
    }

    window.addQuoteItem = function (item) {
        var quantity = Number.isInteger(Number(item.qty)) && Number(item.qty) > 0 ? Number(item.qty) : 1;
        var existingItem = quoteCart.find(function (cartItem) {
            return cartItem.name === item.name;
        });

        if (existingItem) {
            existingItem.qty += quantity;
        } else {
            quoteCart.push({ ...item, qty: quantity });
        }

        saveCart(quoteCart);
        renderCart();

        var toast = document.getElementById('quote-toast');
        if (toast) {
            toast.removeAttribute('hidden');
            window.clearTimeout(window.quoteToastTimeout);
            window.quoteToastTimeout = window.setTimeout(function () {
                toast.setAttribute('hidden', '');
            }, 2200);
        }
    };

    window.quoteCart = quoteCart;
    window.saveCart = saveCart;
    window.formatIDR = formatIDR;
    window.renderCart = renderCart;
    renderCart();

    var quoteDrawer = document.getElementById('quote-drawer');
    var quoteRequestModal = document.getElementById('quote-request-modal');
    var quoteDrawerTrigger = null;

    document.querySelectorAll('[data-quote-drawer-trigger]').forEach(function (trigger) {
        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            quoteDrawerTrigger = trigger;
            var mobileNavigation = trigger.closest('details');
            if (mobileNavigation) mobileNavigation.open = false;
            if (!quoteDrawer.open) quoteDrawer.showModal();
        });
    });

    document.querySelectorAll('[data-close-quote-drawer]').forEach(function (button) {
        button.addEventListener('click', function () {
            quoteDrawer.close();
        });
    });

    quoteDrawer.addEventListener('click', function (event) {
        if (event.target === quoteDrawer) quoteDrawer.close();
    });
    quoteDrawer.addEventListener('close', function () {
        var mobileNavigation = quoteDrawerTrigger && quoteDrawerTrigger.closest('details');
        if (mobileNavigation) mobileNavigation.querySelector('summary')?.focus();
        quoteDrawerTrigger = null;
    });

    if (document.body.dataset.openQuoteDrawer === 'true') {
        if (quoteDrawer.open) quoteDrawer.close();
        quoteDrawer.showModal();
    }

    document.getElementById('open-quote-modal-btn').addEventListener('click', function () {
        quoteRequestModal.showModal();
    });
    document.getElementById('close-quote-modal-btn').addEventListener('click', function () {
        quoteRequestModal.close();
    });
    document.getElementById('close-success-modal-btn').addEventListener('click', function () {
        quoteRequestModal.close();
        quoteDrawer.close();
    });
    quoteRequestModal.addEventListener('click', function (event) {
        if (event.target === quoteRequestModal) quoteRequestModal.close();
    });
</script>

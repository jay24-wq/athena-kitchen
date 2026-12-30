const hardwareGrid = document.querySelector('#hardware-grid');

if (hardwareGrid) {
    const cards = Array.from(hardwareGrid.querySelectorAll('.hardware-card'));
    const categoryFilters = document.querySelector('#hardware-filters');
    const searchInput = document.querySelector('#hardware-search');
    const sortSelect = document.querySelector('#hardware-sort');
    const emptyState = document.querySelector('#hardware-empty');
    const nameCollator = new Intl.Collator('id', { sensitivity: 'base' });
    let activeCategory = 'all';

    const renderCatalog = () => {
        const searchTerm = searchInput.value.trim().toLocaleLowerCase('id');
        const sortOrder = sortSelect.value;
        const sortedCards = [...cards].sort((firstCard, secondCard) => {
            if (sortOrder === 'price-asc') {
                return Number(firstCard.dataset.price) - Number(secondCard.dataset.price);
            }

            if (sortOrder === 'price-desc') {
                return Number(secondCard.dataset.price) - Number(firstCard.dataset.price);
            }

            if (sortOrder === 'name-asc') {
                return nameCollator.compare(firstCard.dataset.name, secondCard.dataset.name);
            }

            return cards.indexOf(firstCard) - cards.indexOf(secondCard);
        });

        let visibleCount = 0;

        sortedCards.forEach((card) => {
            const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchesSearch = card.dataset.name.toLocaleLowerCase('id').includes(searchTerm);

            card.hidden = !matchesCategory || !matchesSearch;
            visibleCount += Number(!card.hidden);
            hardwareGrid.append(card);
        });

        emptyState.hidden = visibleCount > 0;
    };

    categoryFilters.addEventListener('click', (event) => {
        const selectedFilter = event.target.closest('button[data-category]');

        if (!selectedFilter) {
            return;
        }

        activeCategory = selectedFilter.dataset.category;

        categoryFilters.querySelectorAll('button[data-category]').forEach((filter) => {
            const isSelected = filter === selectedFilter;

            filter.setAttribute('aria-pressed', String(isSelected));
            filter.classList.toggle('bg-primary', isSelected);
            filter.classList.toggle('text-bg', isSelected);
            filter.classList.toggle('bg-bg-paper', !isSelected);
            filter.classList.toggle('text-ink', !isSelected);
            filter.classList.toggle('hover:bg-primary-tint', !isSelected);
        });

        renderCatalog();
    });

    searchInput.addEventListener('input', renderCatalog);
    sortSelect.addEventListener('change', renderCatalog);

    hardwareGrid.addEventListener('click', (event) => {
        const addButton = event.target.closest('button[data-add-quote]');

        if (!addButton) {
            return;
        }

        const productCard = addButton.closest('.hardware-card');
        const productTitle = productCard.querySelector('h3')?.textContent.trim() || productCard.dataset.name;
        const productModel = productCard.querySelector('header [data-design-text-token="data"]')?.textContent.trim() || '';
        const productImage = productCard.querySelector('img')?.src || '';

        window.addQuoteItem({
            name: productTitle,
            model: productModel,
            price: Number(productCard.dataset.price),
            image: productImage,
        });
        addButton.querySelector('[data-design-text-token="button"]').textContent = window.athenaTranslations.added;
        addButton.disabled = true;
        addButton.setAttribute('aria-pressed', 'true');
    });
}

const billingToggle = document.querySelector('[data-billing-toggle]');

if (billingToggle) {
    const billingButtons = Array.from(billingToggle.querySelectorAll('[data-billing]'));
    const planPrices = document.querySelectorAll('[data-plan-price]');
    const planIntervals = document.querySelectorAll('[data-plan-interval]');
    const planNotes = document.querySelectorAll('[data-plan-note]');
    const formatPrice = new Intl.NumberFormat('id-ID');

    const setBillingPeriod = (period) => {
        const isYearly = period === 'yearly';

        billingButtons.forEach((button) => {
            const isSelected = button.dataset.billing === period;

            button.setAttribute('aria-pressed', String(isSelected));
            button.classList.toggle('bg-ink', isSelected);
            button.classList.toggle('text-bg', isSelected);
            button.classList.toggle('bg-transparent', !isSelected);
            button.classList.toggle('text-ink', !isSelected);
            button.classList.toggle('hover:bg-primary-tint', !isSelected);
        });

        planPrices.forEach((price) => {
            const amount = Number(isYearly ? price.dataset.yearlyMonthlyPrice : price.dataset.monthlyPrice);

            price.textContent = `Rp${formatPrice.format(amount)}`;
        });

        planIntervals.forEach((interval) => {
            interval.textContent = isYearly ? window.athenaTranslations.yearlyInterval : window.athenaTranslations.monthlyInterval;
        });

        planNotes.forEach((note) => {
            if (isYearly) {
                const total = Number(note.closest('article').querySelector(`[data-plan-price="${note.dataset.planNote}"]`).dataset.yearlyTotal);

                note.textContent = window.athenaTranslations.yearlyBillingNote.replace(':total', formatPrice.format(total));
                return;
            }

            note.textContent = window.athenaTranslations.billedMonthly;
        });
    };

    billingButtons.forEach((button) => {
        button.addEventListener('click', () => setBillingPeriod(button.dataset.billing));
    });
}

const demoForm = document.querySelector('#demo-form');

if (demoForm) {
    const successMessage = document.querySelector('#demo-success');
    const whatsappLink = document.querySelector('#demo-whatsapp-link');

    demoForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const formData = new FormData(demoForm);
        const businessType = document.querySelector('#business-type').selectedOptions[0].textContent;
        const outletCount = document.querySelector('#outlet-count').selectedOptions[0].textContent;
        const additionalInfo = formData.get('additionalInfo') || window.athenaTranslations.noAdditionalInfo;
        const message = [
            window.athenaTranslations.demoWhatsappGreeting,
            '',
            `${window.athenaTranslations.formName}: ${formData.get('fullName')}`,
            `${window.athenaTranslations.formEmail}: ${formData.get('workEmail')}`,
            `${window.athenaTranslations.formWhatsapp}: ${formData.get('whatsappNumber')}`,
            `${window.athenaTranslations.formBusinessName}: ${formData.get('businessName')}`,
            `${window.athenaTranslations.formBusinessType}: ${businessType}`,
            `${window.athenaTranslations.formOutletCount}: ${outletCount}`,
            `${window.athenaTranslations.formAdditionalInfo}: ${additionalInfo}`,
        ].join('\n');
        const whatsappUrl = `https://wa.me/6283176959545?text=${encodeURIComponent(message)}`;

        whatsappLink.href = whatsappUrl;
        successMessage.hidden = false;
        window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
    });
}

const ecosystemFilters = document.querySelector('#ecosystem-filters');

if (ecosystemFilters) {
    const ecosystemCards = Array.from(document.querySelectorAll('.solution-card'));

    const setStatusFilter = (status) => {
        ecosystemCards.forEach((card) => {
            card.hidden = status !== 'all' && card.dataset.status !== status;
        });

        ecosystemFilters.querySelectorAll('button[data-filter]').forEach((button) => {
            const isSelected = button.dataset.filter === status;

            button.setAttribute('aria-pressed', String(isSelected));
            button.classList.toggle('bg-primary', isSelected);
            button.classList.toggle('text-bg', isSelected);
            button.classList.toggle('bg-transparent', !isSelected);
            button.classList.toggle('text-ink-soft', !isSelected);
        });
    };

    ecosystemFilters.addEventListener('click', (event) => {
        const selectedFilter = event.target.closest('button[data-filter]');

        if (!selectedFilter) {
            return;
        }

        setStatusFilter(selectedFilter.dataset.filter);
    });
}

(() => {
    // Mati otomatis untuk pengguna yang memilih "kurangi gerakan"
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (!('IntersectionObserver' in window) || !Element.prototype.animate) return;

    const EASE = 'cubic-bezier(.22, 1, .36, 1)';
    const CARD = 'article, details, aside, [class*="rounded-"][class*="border"]';

    // translate dan scale dipakai supaya class rotate Tailwind tidak tertimpa
    const FX = {
        up:    [{ opacity: 0, translate: '0 28px' }, { opacity: 1, translate: '0 0' }],
        left:  [{ opacity: 0, translate: '-32px 0' }, { opacity: 1, translate: '0 0' }],
        right: [{ opacity: 0, translate: '32px 0' }, { opacity: 1, translate: '0 0' }],
        pop:   [{ opacity: 0, scale: '.95' }, { opacity: 1, scale: '1' }],
        print: [{ clipPath: 'inset(-40px -40px 100% -40px)' }, { clipPath: 'inset(-40px -40px -40px -40px)' }],
        grow:  [{ scale: '1 0' }, { scale: '1 1' }],
    };

    // Telusuri struktur tiap section: kartu dan blok teks jadi target animasi
    const targets = [];
    const walk = (parent) => {
        [...parent.children].forEach((el) => {
            if (el.matches('[aria-hidden="true"], svg, script')) return;
            const isCard = el.matches(CARD);
            if (!isCard && (el.classList.contains('grid') || el.querySelector(CARD))) return walk(el);
            targets.push(el);
        });
    };
    document.querySelectorAll('main > section').forEach(walk);

    // Arah animasi ditentukan dari posisi dan jenis elemen
    const pickFx = (el) => {
        if (el.matches('aside')) return 'print';
        if (el.closest('[class*="col-span"]') && innerWidth >= 1024) {
            const r = el.getBoundingClientRect();
            const center = r.left + r.width / 2;
            if (center < innerWidth * 0.42) return 'left';
            if (center > innerWidth * 0.58) return 'right';
        }
        return el.matches('article') ? 'pop' : 'up';
    };

    const reveal = (elements, getFx, step, start = 0) => {
        const fxMap = new Map(elements.map((el) => [el, getFx(el)]));
        const io = new IntersectionObserver((entries) => {
            entries.filter((e) => e.isIntersecting).forEach((e, i) => {
                const el = e.target;
                const fx = fxMap.get(el);
                io.unobserve(el);
                el.animate(FX[fx], {
                    duration: fx === 'print' ? 900 : 700,
                    delay: start + Math.min(i * step, 600),
                    easing: EASE,
                    fill: 'backwards',
                });
                el.style.opacity = '';
            });
        }, { rootMargin: '0px 0px -8% 0px' });

        elements.forEach((el) => {
            el.style.opacity = '0';
            io.observe(el);
        });
    };

    reveal(targets, pickFx, 90);

    // Momen khusus: tiket Kasir, Dapur, Bar tercetak berurutan
    reveal([...document.querySelectorAll('#alur-dapur .bg-bg-cream > .grid > div')], () => 'print', 280, 300);

    // Momen khusus: batang grafik penjualan tumbuh dari bawah
    const bars = [...document.querySelectorAll('#fitur-laporan .grid-cols-7 > div > div')];
    bars.forEach((el) => { el.style.transformOrigin = 'bottom'; });
    reveal(bars, () => 'grow', 80, 400);

    // Parallax halus di hero
    const hero = document.querySelector('main > section');
    if (hero) {
        const img = [...hero.querySelectorAll('img')].find((i) => i.parentElement.classList.contains('overflow-hidden'));
        const [struk, tiket] = hero.querySelectorAll('aside');

        if (img || struk) {
            let ticking = false;
            const update = () => {
                const y = Math.min(window.scrollY, hero.offsetHeight);
                if (img) img.style.scale = 1 + Math.min(y / 8000, 0.08);
                if (struk) struk.style.translate = `0 ${y * -0.06}px`;
                if (tiket) tiket.style.translate = `0 ${y * 0.08}px`;
                ticking = false;
            };
            addEventListener('scroll', () => {
                if (!ticking) { ticking = true; requestAnimationFrame(update); }
            }, { passive: true });
            update();
        }
    }

    // Jawaban FAQ muncul lembut saat dibuka
    document.querySelectorAll('details').forEach((d) => {
        d.addEventListener('toggle', () => {
            if (d.open) d.lastElementChild.animate(FX.up, { duration: 350, easing: EASE });
        });
    });
})();

const ringkasan = document.querySelector('#ringkasan');

if (ringkasan) {
    const accordionItems = [...ringkasan.querySelectorAll('details[data-ringkasan-item]')];
    const previewPanels = [...ringkasan.querySelectorAll('[data-ringkasan-panel]')];
    const navButtons = [...ringkasan.querySelectorAll('button[data-ringkasan-nav]')];

    const setActivePanel = (activeIndex) => {
        previewPanels.forEach((panel) => {
            panel.hidden = panel.dataset.ringkasanPanel !== activeIndex;
        });

        navButtons.forEach((button) => {
            const isActive = button.dataset.ringkasanNav === activeIndex;

            button.setAttribute('aria-pressed', String(isActive));
            button.classList.toggle('bg-primary-tint', isActive);
            button.classList.toggle('text-primary', isActive);
            button.classList.toggle('text-text-muted', !isActive);
            button.classList.toggle('hover:text-ink', !isActive);
            button.classList.toggle('hover:bg-bg-subtle', !isActive);
        });
    };

    accordionItems.forEach((item) => {
        item.addEventListener('toggle', () => {
            if (!item.open) {
                return;
            }

            accordionItems.forEach((otherItem) => {
                if (otherItem !== item) {
                    otherItem.open = false;
                }
            });

            setActivePanel(item.dataset.ringkasanItem);
        });
    });

    navButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const activeIndex = button.dataset.ringkasanNav;
            const activeItem = accordionItems.find((item) => item.dataset.ringkasanItem === activeIndex);

            if (activeItem) {
                activeItem.open = true;
            }

            setActivePanel(activeIndex);
        });
    });
}

const deviceDetail = document.querySelector('[data-device-detail]');

if (deviceDetail) {
    const price = Number(deviceDetail.dataset.price);
    const quantityValue = deviceDetail.querySelector('[data-device-qty-value]');
    const subtotal = deviceDetail.querySelector('[data-device-subtotal]');
    const addToQuoteButton = deviceDetail.querySelector('[data-device-quote-add]');
    let quantity = 1;

    const updateDeviceQuantity = () => {
        quantityValue.textContent = String(quantity);
        subtotal.textContent = window.formatIDR(price * quantity);
    };

    deviceDetail.querySelector('[data-device-qty-dec]').addEventListener('click', () => {
        quantity = Math.max(1, quantity - 1);
        updateDeviceQuantity();
    });

    deviceDetail.querySelector('[data-device-qty-inc]').addEventListener('click', () => {
        quantity += 1;
        updateDeviceQuantity();
    });

    addToQuoteButton.addEventListener('click', () => {
        window.addQuoteItem({
            name: deviceDetail.dataset.name,
            model: deviceDetail.dataset.model,
            price,
            image: deviceDetail.dataset.image,
            qty: quantity,
        });
    });
}

import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- Service deep links ---------- */

const syncServiceHash = () => {
    const id = window.location.hash.slice(1);

    if (!id) return;

    const service = document.getElementById(id);

    if (!service || !service.classList.contains('service') || !window.Alpine) return;

    const root = service.closest('.services');

    if (!root) return;

    const index = [...root.querySelectorAll('.service')].indexOf(service);
    const data = window.Alpine.$data(root);

    if (index >= 0 && data) {
        data.active = index;
        window.setTimeout(() => {
            const navHeight = document.querySelector('.nav')?.offsetHeight ?? 76;
            const top = service.getBoundingClientRect().top + window.scrollY - navHeight - 24;
            const html = document.documentElement;
            const previous = html.style.scrollBehavior;

            html.style.scrollBehavior = 'auto';
            window.scrollTo(0, top);
            html.style.scrollBehavior = previous;
        }, 350);
    }
};

window.addEventListener('hashchange', syncServiceHash);
window.setTimeout(syncServiceHash, 120);

/* ---------- Number counters ---------- */

const counters = document.querySelectorAll('[data-count]');

const formatNumber = (value, decimals, locale) =>
    new Intl.NumberFormat(locale, {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(value);

const animateCounter = (element) => {
    const target = parseFloat(element.dataset.count ?? '0');
    const decimals = parseInt(element.dataset.decimals ?? '0', 10);
    const locale = document.documentElement.lang === 'en' ? 'en-US' : 'id-ID';
    const duration = 1200;
    const start = performance.now();

    const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        element.textContent = formatNumber(target * eased, decimals, locale);

        if (progress < 1) {
            requestAnimationFrame(tick);
        } else {
            element.textContent = formatNumber(target, decimals, locale);
        }
    };

    requestAnimationFrame(tick);
};

if (counters.length) {
    if (!reduceMotion && 'IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.4 },
        );

        counters.forEach((counter) => counterObserver.observe(counter));
    }
}

/* ---------- City clocks ---------- */

const clocks = document.querySelectorAll('[data-clock]');

const renderClocks = () => {
    const now = new Date();

    clocks.forEach((clock) => {
        const timezone = clock.dataset.clock;

        try {
            clock.textContent = new Intl.DateTimeFormat('en-GB', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false,
                timeZone: timezone,
            }).format(now);
        } catch {
            clock.textContent = '--:--';
        }
    });
};

if (clocks.length) {
    renderClocks();
    window.setInterval(renderClocks, 30000);
}

/* ---------- Navigation state ---------- */

const nav = document.querySelector('[data-nav]');

if (nav) {
    const setNavState = () => nav.classList.toggle('is-scrolled', window.scrollY > 24);
    setNavState();
    window.addEventListener('scroll', setNavState, { passive: true });
}

/* ---------- Cursor action label ---------- */

const cursorLabel = document.querySelector('[data-cursor]');
const finePointer = window.matchMedia('(pointer: fine)').matches;

if (cursorLabel && finePointer && !reduceMotion) {
    let activeTarget = null;

    const moveCursor = (event) => {
        cursorLabel.style.left = `${event.clientX}px`;
        cursorLabel.style.top = `${event.clientY}px`;
    };

    document.addEventListener('pointermove', moveCursor, { passive: true });

    document.addEventListener('pointerover', (event) => {
        const target = event.target.closest('[data-verb]');

        if (!target) return;

        activeTarget = target;
        cursorLabel.textContent = target.dataset.verb;
        cursorLabel.classList.add('is-on');
    });

    document.addEventListener('pointerout', (event) => {
        if (!activeTarget) return;

        const target = event.target.closest('[data-verb]');

        if (target === activeTarget) {
            cursorLabel.classList.remove('is-on');
            activeTarget = null;
        }
    });
}


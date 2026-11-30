import Alpine from 'alpinejs';
import Sortable from 'sortablejs';

window.Alpine = Alpine;

Alpine.directive('pin-animate', (el) => {
    el.addEventListener('click', () => {
        const pin = el.querySelector('[data-pin]');
        if (pin) {
            pin.classList.remove('scale-0');
            pin.classList.add('scale-100');
            setTimeout(() => pin.classList.add('pin-popped'), 240);
        }
    });
});

document.addEventListener('alpine:init', () => {
    // Theme store — terang/gelap
    Alpine.store('theme', {
        mode: localStorage.getItem('sim-theme')
            || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),

        toggle() {
            this.mode = this.mode === 'dark' ? 'light' : 'dark';
            this.apply();
            localStorage.setItem('sim-theme', this.mode);
        },

        apply() {
            document.documentElement.classList.toggle('dark', this.mode === 'dark');
        },

        init() {
            this.apply();
            matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (!localStorage.getItem('sim-theme')) {
                    this.mode = e.matches ? 'dark' : 'light';
                    this.apply();
                }
            });
        },
    });

    Alpine.store('toasts', {
        items: [],
        push(message, type = 'success') {
            const id = Date.now();
            this.items.push({ id, message, type });
            setTimeout(() => {
                this.items = this.items.filter((t) => t.id !== id);
            }, 4200);
        },
        remove(id) {
            this.items = this.items.filter((t) => t.id !== id);
        },
    });

    Alpine.store('lightbox', {
        open: false,
        src: '',
        alt: '',
        caption: '',
        trigger: null,

        show(src, alt = '', caption = '', trigger = null) {
            this.src = src;
            this.alt = alt;
            this.caption = caption;
            this.trigger = trigger;
            this.open = true;
            document.body.classList.add('overflow-hidden');
        },

        close() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
            this.trigger?.focus();
            this.trigger = null;
        },
    });

    Alpine.data('heroSlider', (count = 0) => ({
        active: 0,
        count,
        timer: null,
        reduced: false,

        init() {
            this.reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!this.reduced && this.count > 1) {
                this.play();
            }
        },

        play() {
            this.stop();
            if (this.count > 1) {
                this.timer = setInterval(() => this.next(), 6000);
            }
        },

        stop() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },

        pause() {
            this.stop();
        },

        resume() {
            if (!this.reduced) {
                this.play();
            }
        },

        next() {
            this.active = (this.active + 1) % this.count;
        },

        prev() {
            this.active = (this.active - 1 + this.count) % this.count;
        },

        go(index) {
            this.active = index;
            this.play();
        },

        destroy() {
            this.stop();
        },
    }));

    Alpine.data('sortableTable', (options = {}) => ({
        init() {
            const el = this.$root.querySelector('tbody');
            if (!el || this.$root.querySelector('[data-sortable-inited]')) {
                return;
            }
            this.$root.querySelector('[data-sortable-inited]')?.remove();
            el.setAttribute('data-sortable-inited', '1');

            Sortable.create(el, {
                handle: options.handle || '[data-drag-handle]',
                animation: 200,
                ghostClass: 'opacity-40',
                onEnd: () => {
                    const order = [...el.querySelectorAll('tr[data-id]')].map((tr) => tr.dataset.id);
                    this.$root.dispatchEvent(new CustomEvent('reorder', { detail: { order } }));
                },
            });
        },
    }));
});

Alpine.start();

function initPublicMotion() {
    const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const canObserve = 'IntersectionObserver' in window;

    if (reduceMotion || !canObserve) {
        document.querySelectorAll('[data-reveal], [data-reveal-group]')
            .forEach((el) => el.classList.add('is-inview'));

        return;
    }

    const observer = new IntersectionObserver((entries, instance) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-inview');
            entry.target.classList.remove('reveal-pending');
            instance.unobserve(entry.target);
        });
    }, {
        rootMargin: '0px 0px -8% 0px',
        threshold: 0.08,
    });

    const prepare = (el, { variant = 'up', delay = 0, tilt = 0 } = {}) => {
        if (el.dataset.revealPrepared === '1') {
            return;
        }

        el.dataset.revealPrepared = '1';

        if (!el.hasAttribute('data-reveal') || el.dataset.reveal === '') {
            el.setAttribute('data-reveal', variant);
        }

        if (el.getBoundingClientRect().top < window.innerHeight * 0.94) {
            el.classList.add('is-inview');

            return;
        }

        if (delay > 0) {
            el.style.setProperty('--reveal-delay', `${delay}ms`);
        }

        if (tilt !== 0) {
            el.style.setProperty('--reveal-tilt', `${tilt}deg`);
        }

        el.classList.add('reveal-pending');
        observer.observe(el);
    };

    document.querySelectorAll('[data-reveal-group]').forEach((group) => {
        const variant = group.getAttribute('data-reveal-group') || 'up';

        Array.from(group.children).forEach((item, index) => {
            prepare(item, {
                variant,
                delay: Math.min(index * 60, 300),
                tilt: variant === 'up' ? (index % 2 === 0 ? -0.35 : 0.35) : 0,
            });
        });
    });

    document.querySelectorAll('[data-reveal]').forEach((el) => prepare(el));

    document.querySelectorAll('main#konten section, main#konten article').forEach((el) => {
        if (!el.closest('[data-reveal-group]')) {
            prepare(el);
        }
    });
}

initPublicMotion();

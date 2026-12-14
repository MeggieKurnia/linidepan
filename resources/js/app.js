const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const all = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

function initCurtain() {
    const curtain = document.querySelector('[data-curtain]');

    if (!curtain) {
        return;
    }

    const html = document.documentElement;
    let started = false;

    const start = () => {
        if (started) {
            return;
        }

        started = true;
        html.classList.add('is-ready');
    };

    if (prefersReducedMotion) {
        start();
        return;
    }

    window.addEventListener('load', start);
    window.setTimeout(start, 6000);
}

function initReveals() {
    const items = all('[data-reveal]');

    if (prefersReducedMotion) {
        items.forEach((item) => item.classList.add('is-in'));
        return;
    }

    if (!('IntersectionObserver' in window)) {
        items.forEach((item) => item.classList.add('is-in'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -6% 0px' },
    );

    items.forEach((item) => observer.observe(item));
}

function initTilts() {
    const items = all('[data-tilt]');

    if (prefersReducedMotion || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        return;
    }

    const attach = (element) => {
        element.style.willChange = 'transform';

        element.addEventListener('mousemove', (event) => {
            const rect = element.getBoundingClientRect();
            const offsetX = (event.clientX - (rect.left + rect.width / 2)) / Math.max(rect.width / 2, 1);
            const offsetY = (event.clientY - (rect.top + rect.height / 2)) / Math.max(rect.height / 2, 1);

            element.style.setProperty('--tilt-x', `${(-offsetY * 6).toFixed(2)}deg`);
            element.style.setProperty('--tilt-y', `${(offsetX * 8).toFixed(2)}deg`);
            element.classList.add('is-tilting');
        });

        element.addEventListener('mouseleave', () => {
            element.style.setProperty('--tilt-x', '0deg');
            element.style.setProperty('--tilt-y', '0deg');
            element.classList.remove('is-tilting');
        });
    };

    items.forEach((element) => {
        if (element.classList.contains('is-in')) {
            attach(element);
            return;
        }

        const observer = new IntersectionObserver(
            (entries, observerInstance) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-in');
                        observerInstance.unobserve(entry.target);
                        attach(entry.target);
                    }
                });
            },
            { threshold: 0.2 },
        );

        observer.observe(element);
    });
}

function initNavigation() {
    const nav = document.querySelector('[data-nav]');
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');

    if (nav) {
        const toggleScrolled = () => nav.classList.toggle('is-scrolled', window.scrollY > 48);

        toggleScrolled();
        window.addEventListener('scroll', toggleScrolled, { passive: true });
    }

    if (toggle) {
        toggle.addEventListener('click', () => {
            const open = document.body.classList.toggle('menu-open');

            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    if (menu) {
        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => document.body.classList.remove('menu-open'));
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.body.classList.remove('menu-open');
        }
    });
}

function initCursor() {
    const cursor = document.querySelector('[data-cursor-element]');

    if (!cursor) {
        return;
    }

    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        return;
    }

    document.documentElement.classList.add('has-custom-cursor');
    cursor.style.pointerEvents = 'none';
    cursor.classList.add('is-hidden');

    const label = cursor.querySelector('.cursor__label');
    let visible = false;

    const move = (event) => {
        cursor.style.transform = `translate3d(${event.clientX}px, ${event.clientY}px, 0)`;
        visible = true;
        cursor.classList.remove('is-hidden');
    };

    const hide = () => {
        visible = false;
        cursor.classList.add('is-hidden');
    };

    document.addEventListener('mousemove', move, { passive: true });
    document.addEventListener('mouseleave', hide);

    document.addEventListener('mouseover', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        const item = target?.closest('[data-cursor]');

        if (!item) {
            return;
        }

        cursor.classList.add('is-hover');
        cursor.classList.add('is-label');
        if (label) {
            label.textContent = item.dataset.cursor ?? '';
        }
    });

    document.addEventListener('mouseout', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        const item = target?.closest('[data-cursor]');

        if (!item) {
            return;
        }

        if (event.relatedTarget instanceof Element && item.contains(event.relatedTarget)) {
            return;
        }

        cursor.classList.remove('is-hover', 'is-label');

        if (label) {
            label.textContent = '';
        }
    });
}

function initClock() {
    const clocks = document.querySelectorAll('[data-clock]');

    if (!clocks.length) {
        return;
    }

    const update = () => {
        const now = new Date();
        const minutes = (now.getUTCHours() * 60 + now.getUTCMinutes() + 7 * 60) % (24 * 60);
        const hours = Math.floor(minutes / 60);
        const mins = minutes % 60;
        const time = `${String(hours).padStart(2, '0')}:${String(mins).padStart(2, '0')}`;

        clocks.forEach((clock) => {
            clock.textContent = time;
        });
    };

    update();
    window.setInterval(update, 15000);
}

function initReadingProgress() {
    const progress = document.querySelector('[data-reading-progress]');

    if (!progress) {
        return;
    }

    const update = () => {
        const total = document.documentElement.scrollHeight - window.innerHeight;
        const ratio = total > 0 ? Math.min(window.scrollY / total, 1) : 0;

        progress.style.transformOrigin = 'left';
        progress.style.transform = `scaleX(${ratio})`;
    };

    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('load', update);
    update();
}

function initHeroCanvas(canvas) {
    const context = canvas.getContext('2d');

    if (!context) {
        return;
    }

    let frame = null;
    let startTime = null;

    const resize = () => {
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        const width = canvas.clientWidth;
        const height = canvas.clientHeight;

        canvas.width = Math.max(1, Math.round(width * ratio));
        canvas.height = Math.max(1, Math.round(height * ratio));
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
    };

    const draw = (timestamp) => {
        if (!startTime) {
            startTime = timestamp;
        }

        const elapsed = (timestamp - startTime) / 1000;
        const width = canvas.clientWidth;
        const height = canvas.clientHeight;
        context.clearRect(0, 0, width, height);

        const waves = [
            { amplitude: 18, frequency: 1.4, speed: 1.2, y: height * 0.72, color: 'rgba(111, 143, 122, 0.16)' },
            { amplitude: 12, frequency: 2.1, speed: 0.8, y: height * 0.86, color: 'rgba(207, 118, 86, 0.14)' },
        ];

        waves.forEach((wave) => {
            context.beginPath();
            context.moveTo(0, height);

            for (let x = 0; x <= width; x += 6) {
                const y = wave.y + Math.sin((x / width) * Math.PI * 2 * wave.frequency + elapsed * wave.speed) * wave.amplitude;
                context.lineTo(x, y);
            }

            context.lineTo(width, height);
            context.closePath();
            context.fillStyle = wave.color;
            context.fill();
        });

        frame = window.requestAnimationFrame(draw);
    };

    resize();
    window.addEventListener('resize', resize);
    frame = window.requestAnimationFrame(draw);

    return () => {
        window.cancelAnimationFrame(frame);
        window.removeEventListener('resize', resize);
    };
}

function initHero() {
    const hero = document.querySelector('[data-hero]');

    if (!hero) {
        return;
    }

    const canvas = hero.querySelector('canvas');

    if (canvas) {
        initHeroCanvas(canvas);
    }

    const items = all('[data-hero-item]', hero);

    if (prefersReducedMotion) {
        items.forEach((item) => {
            item.style.opacity = '1';
            item.style.transform = 'none';
        });
        return;
    }

    items.forEach((item) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(2rem)';
        item.style.transition = 'opacity 1s var(--ease), transform 1s var(--ease)';
    });

    const start = () => {
        items.forEach((item, index) => {
            item.style.transitionDelay = `${0.15 + index * 0.08}s`;
            item.style.opacity = '1';
            item.style.transform = 'none';
        });
    };

    window.addEventListener('load', start);
}

function initServicePreview() {
    const preview = document.querySelector('[data-service-preview]');
    const section = document.querySelector('[data-services]');

    if (!preview || !section) {
        return;
    }

    const images = all('[data-preview-img]', preview);
    const rows = all('[data-service-row]', section);

    const show = (index) => {
        images.forEach((image) => {
            const active = image.dataset.previewImg === String(index);

            image.classList.toggle('is-active', active);
            image.setAttribute('aria-hidden', String(!active));
        });

        preview.setAttribute('aria-hidden', 'false');
    };

    rows.forEach((row) => {
        row.addEventListener('mouseenter', () => show(row.dataset.serviceRow));
        row.addEventListener('focus', () => show(row.dataset.serviceRow));
    });

    if (rows.length > 0) {
        show(rows[0].dataset.serviceRow);
    }
}

function initWorkFilters() {
    const bar = document.querySelector('[data-filter-bar]');
    const grid = document.querySelector('[data-filter-grid]');
    const result = document.querySelector('[data-filter-result]');

    if (!bar || !grid) {
        return;
    }

    const buttons = all('.filter-bar__buttons button', bar);
    const items = all('[data-filter-item]', grid);

    const apply = (filter) => {
        const visible = items.filter((item) => filter === 'all' || item.dataset.category === filter);

        items.forEach((item) => {
            item.hidden = filter !== 'all' && item.dataset.category !== filter;
        });

        if (result) {
            result.textContent = `Menampilkan ${visible.length} skenario`;
        }
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            buttons.forEach((other) => {
                other.classList.toggle('is-active', other === button);
                other.setAttribute('aria-pressed', String(other === button));
            });

            apply(button.dataset.filter);
        });
    });

    apply('all');
}

function initJournalFilters() {
    const topics = document.querySelector('.journal-topics');
    const items = all('[data-journal-item]');
    const empty = document.querySelector('[data-journal-empty]');
    const buttons = all('[data-journal-filter]');

    if (!topics) {
        return;
    }

    const apply = (filter) => {
        items.forEach((item) => {
            const match = filter === 'all' || item.dataset.category === filter;

            item.hidden = !match;
        });

        if (empty) {
            empty.hidden = items.some((item) => !item.hidden);
        }
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            buttons.forEach((other) => other.classList.toggle('is-active', other === button));

            apply(button.dataset.journalFilter);
        });
    });

    apply('all');
}

function initFilters() {
    initWorkFilters();
    initJournalFilters();
}

function initCounts() {
    const items = all('[data-count]');

    if (items.length === 0) {
        return;
    }

    const run = (item) => {
        const target = Number(item.dataset.count || 0);
        const pad = Number(item.dataset.pad || 0);
        const suffix = item.parentElement?.querySelector('small')?.textContent?.trim() ?? '';
        const duration = 1400;
        const start = window.performance.now();

        const tick = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = Math.round(target * eased);

            item.textContent = `${String(value).padStart(pad, '0')}${suffix}`;

            if (progress < 1) {
                window.requestAnimationFrame(tick);
            }
        };

        window.requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    run(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.4 },
    );

    items.forEach((item) => observer.observe(item));
}

function initAccordions() {
    all('[data-accordion]').forEach((group) => {
        all('.accordion__item', group).forEach((item) => {
            const trigger = all('.accordion__trigger', item)[0];
            const panel = all('.accordion__panel', item)[0];
            const inner = all('.accordion__panel-inner', item)[0];

            if (!trigger || !panel) {
                return;
            }

            trigger.addEventListener('click', () => {
                const open = trigger.getAttribute('aria-expanded') === 'true';

                all('.accordion__trigger', group).forEach((other) => {
                    other.setAttribute('aria-expanded', 'false');
                });

                trigger.setAttribute('aria-expanded', String(!open));

                if (inner) {
                    panel.style.height = open ? '0px' : `${inner.scrollHeight}px`;
                }
            });
        });
    });
}

function initCopyLink() {
    const button = document.querySelector('[data-copy-link]');

    if (!button) {
        return;
    }

    button.addEventListener('click', async (event) => {
        event.preventDefault();

        const url = window.location.href;
        let copied = false;

        try {
            await navigator.clipboard.writeText(url);
            copied = true;
        } catch {
            const helper = document.createElement('textarea');
            helper.value = url;
            document.body.appendChild(helper);
            helper.select();
            copied = document.execCommand('copy');
            document.body.removeChild(helper);
        }

        if (copied) {
            const original = button.textContent;
            button.textContent = 'Tersalin';
            window.setTimeout(() => {
                button.textContent = original;
            }, 2000);
        }
    });
}

async function initContactForm() {
    const form = document.querySelector('[data-contact-form]');

    if (!form) {
        return;
    }

    const wrap = form.closest('.contact-form-wrap');
    const alerts = wrap ? all('[data-form-alert]', wrap) : [];
    const submitButton = form.querySelector('[data-submit-button]');
    const submitLabel = form.querySelector('[data-submit-label]');
    const controls = all('input, select, textarea, button', form);
    const defaultLabel = submitLabel ? submitLabel.textContent : '';

    const resetRecaptcha = () => {
        if (window.grecaptcha && typeof window.grecaptcha.reset === 'function') {
            window.grecaptcha.reset();
        }
    };

    const showAlert = (key) => {
        alerts.forEach((alert) => {
            alert.hidden = alert.dataset.formAlert !== key;
        });

        const alert = alerts.find((item) => item.dataset.formAlert === key) ?? null;

        if (alert) {
            alert.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'center' });
            alert.focus({ preventScroll: true });
        }

        return alert;
    };

    const clearErrors = () => {
        all('[data-field-error]', form).forEach((error) => {
            error.hidden = true;
            error.textContent = '';
            error.closest('.field')?.classList.remove('has-error');
        });

        all('[aria-invalid="true"]', form).forEach((field) => {
            field.removeAttribute('aria-invalid');
        });

        const list = wrap ? wrap.querySelector('[data-form-alert-list]') : null;

        if (list) {
            list.innerHTML = '';
            list.hidden = true;
        }
    };

    const showErrors = (errors) => {
        const alert = showAlert('error');
        const messages = Object.values(errors).flat().filter(Boolean);
        const messageEl = alert ? alert.querySelector('[data-form-alert-message]') : null;
        const list = alert ? alert.querySelector('[data-form-alert-list]') : null;

        if (messageEl) {
            messageEl.textContent = messages.length
                ? 'Silakan perbaiki kolom berikut sebelum mengirim ulang.'
                : 'Pesan belum dapat dikirim. Periksa koneksi Anda lalu coba lagi.';
        }

        if (list) {
            list.innerHTML = '';
            messages.forEach((message) => {
                const item = document.createElement('li');
                item.textContent = message;
                list.appendChild(item);
            });
            list.hidden = messages.length === 0;
        }

        let firstInvalid = null;

        Object.entries(errors).forEach(([field, fieldMessages]) => {
            const input = form.querySelector(`[name="${field}"]`);

            if (input) {
                input.setAttribute('aria-invalid', 'true');
                input.closest('.field')?.classList.add('has-error');
                firstInvalid = firstInvalid ?? input;
            }

            const errorEl = form.querySelector(`[data-field-error="${field}"]`);

            if (errorEl) {
                errorEl.textContent = Array.isArray(fieldMessages) ? fieldMessages[0] : fieldMessages;
                errorEl.hidden = false;
            }
        });

        firstInvalid?.focus({ preventScroll: true });
    };

    const setLoading = (loading) => {
        form.classList.toggle('is-loading', loading);
        form.setAttribute('aria-busy', loading ? 'true' : 'false');

        controls.forEach((control) => {
            control.disabled = loading;
        });

        if (submitButton) {
            submitButton.classList.toggle('is-loading', loading);
        }

        if (submitLabel) {
            submitLabel.textContent = loading ? 'Mengirim pesan…' : defaultLabel;
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (form.dataset.submitting === 'true') {
            return;
        }

        form.dataset.submitting = 'true';
        clearErrors();

        const body = new FormData(form);
        setLoading(true);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body,
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
            });

            if (response.ok) {
                form.reset();
                resetRecaptcha();
                const alert = showAlert('success');
                const messageEl = alert ? alert.querySelector('[data-form-alert-message]') : null;

                if (messageEl) {
                    messageEl.textContent = 'Pesan Anda sudah saya terima. Saya akan membalas dalam 1–2 hari kerja.';
                }
            } else {
                let errors = {};

                try {
                    const data = await response.json();
                    errors = data.errors ?? {};
                } catch {
                    errors = {};
                }

                resetRecaptcha();
                showErrors(errors);
            }
        } catch {
            resetRecaptcha();
            showErrors({});
        } finally {
            setLoading(false);
            form.dataset.submitting = 'false';
        }
    });
}

function initMagnetics() {
    const items = all('[data-magnetic]');

    if (prefersReducedMotion || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        return;
    }

    items.forEach((element) => {
        element.addEventListener('mousemove', (event) => {
            const rect = element.getBoundingClientRect();
            const offsetX = event.clientX - (rect.left + rect.width / 2);
            const offsetY = event.clientY - (rect.top + rect.height / 2);
            const strength = 0.18;

            element.style.transform = `translate(${offsetX * strength}px, ${offsetY * strength}px)`;
        });

        element.addEventListener('mouseleave', () => {
            element.style.transform = '';
        });
    });
}

function initFloats() {
    const items = all('[data-float]');

    if (prefersReducedMotion) {
        return;
    }

    items.forEach((item) => {
        let frame = null;
        let startTime = null;

        const draw = (now) => {
            if (!startTime) {
                startTime = now;
            }

            const elapsed = (now - startTime) / 1000;
            item.style.transform = `translateY(${Math.sin(elapsed * 0.9) * 0.6 - 0.3}rem)`;

            frame = window.requestAnimationFrame(draw);
        };

        frame = window.requestAnimationFrame(draw);
    });
}

function initHeroSlider() {
    const slider = document.querySelector('[data-slider]');

    if (!slider) {
        return;
    }

    const slides = Array.from(slider.querySelectorAll('[data-slide]'));
    const dots = Array.from(slider.querySelectorAll('[data-slide-dot]'));
    const counter = slider.querySelector('[data-slide-index]');

    if (slides.length < 2) {
        return;
    }

    const imageDelay = 5000;
    const videoDelay = 8000;
    let index = 0;
    let timer = null;
    let paused = false;

    const schedule = () => {
        window.clearTimeout(timer);

        if (prefersReducedMotion || paused) {
            return;
        }

        const video = slides[index].querySelector('[data-slide-video]');
        timer = window.setTimeout(() => go(index + 1), video ? videoDelay : imageDelay);
    };

    const go = (next) => {
        index = (next + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            const active = i === index;
            const video = slide.querySelector('[data-slide-video]');

            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');

            if (video) {
                if (active) {
                    const playing = video.play();

                    if (playing && playing.catch) {
                        playing.catch(() => {});
                    }
                } else {
                    video.pause();

                    try {
                        video.currentTime = 0;
                    } catch (error) {
                        /* ignore */
                    }
                }
            }
        });

        dots.forEach((dot, i) => {
            const active = i === index;

            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        if (counter) {
            counter.textContent = String(index + 1).padStart(2, '0');
        }

        schedule();
    };

    slider.querySelectorAll('[data-slide-next]').forEach((button) => {
        button.addEventListener('click', () => go(index + 1));
    });

    slider.querySelectorAll('[data-slide-prev]').forEach((button) => {
        button.addEventListener('click', () => go(index - 1));
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', () => go(Number(dot.dataset.slideDot)));
    });

    slider.addEventListener('mouseenter', () => {
        paused = true;
        schedule();
    });

    slider.addEventListener('mouseleave', () => {
        paused = false;
        schedule();
    });

    slider.addEventListener('focusin', () => {
        paused = true;
        schedule();
    });

    slider.addEventListener('focusout', (event) => {
        if (!slider.contains(event.relatedTarget)) {
            paused = false;
            schedule();
        }
    });

    document.addEventListener('visibilitychange', () => {
        paused = document.hidden;
        schedule();
    });

    go(0);
}

let recaptchaPromise = null;

function loadRecaptcha() {
    if (recaptchaPromise) {
        return recaptchaPromise;
    }

    recaptchaPromise = new Promise((resolve) => {
        const script = document.createElement('script');
        script.src = 'https://www.google.com/recaptcha/api.js';
        script.async = true;
        script.defer = true;
        script.onload = () => resolve(window.grecaptcha ?? null);
        script.onerror = () => resolve(null);
        document.head.appendChild(script);
    });

    return recaptchaPromise;
}

function initRecaptcha() {
    const forms = document.querySelectorAll('form.contact-form');

    forms.forEach((form) => {
        const siteKey = form.querySelector('.g-recaptcha')?.dataset?.sitekey ?? null;

        if (! siteKey) {
            return;
        }

        const load = () => {
            const promise = loadRecaptcha();

            promise?.then((grecaptcha) => {
                if (grecaptcha && typeof grecaptcha.ready === 'function') {
                    grecaptcha.ready();
                }
            });
        };

        if (window.requestIdleCallback) {
            window.requestIdleCallback(load, { timeout: 3000 });
        } else {
            window.setTimeout(load, 1500);
        }
    });
}

function initRecaptchaSizing() {
    const widgets = all('.g-recaptcha');

    if (! widgets.length) {
        return;
    }

    const fit = () => {
        widgets.forEach((widget) => {
            const available = widget.parentElement?.clientWidth ?? 0;

            if (! available) {
                return;
            }

            const scale = Math.min(1, available / 304);

            widget.style.maxWidth = 'none';
            widget.style.width = '304px';
            widget.style.transformOrigin = 'left top';
            widget.style.transform = scale < 1 ? `scale(${scale})` : '';
            widget.style.marginBottom = scale < 1 ? `${78 * (scale - 1)}px` : '';
        });
    };

    let frame = 0;
    const schedule = () => {
        window.cancelAnimationFrame(frame);
        frame = window.requestAnimationFrame(fit);
    };

    fit();
    window.addEventListener('resize', schedule, { passive: true });

    if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(schedule);

        widgets.forEach((widget) => {
            if (widget.parentElement) {
                observer.observe(widget.parentElement);
            }
        });
    }
}

function init() {
    initCurtain();
    initReveals();
    initTilts();
    initNavigation();
    initCursor();
    initClock();
    initReadingProgress();
    initHero();
    initHeroSlider();
    initServicePreview();
    initFilters();
    initCounts();
    initAccordions();
    initCopyLink();
    initContactForm();
    initMagnetics();
    initFloats();
    initRecaptcha();
    initRecaptchaSizing();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

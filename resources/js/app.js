import './bootstrap';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import {
    createIcons,
    ArrowRight,
    ArrowUp,
    ArrowUpRight,
    Award,
    BadgeCheck,
    BarChart3,
    Blocks,
    Brain,
    BriefcaseBusiness,
    Calculator,
    Check,
    CheckCircle2,
    ChevronRight,
    Clock,
    Cloud,
    Code,
    Code2,
    Compass,
    Database,
    Download,
    ExternalLink,
    FileText,
    Gauge,
    Globe,
    Headset,
    HeartHandshake,
    Layers,
    Layout,
    LayoutGrid,
    LifeBuoy,
    Lightbulb,
    Lock,
    Mail,
    Map,
    MapPin,
    Megaphone,
    MessageCircle,
    MessageSquare,
    Monitor,
    MousePointer2,
    Package,
    PenTool,
    Phone,
    Receipt,
    Rocket,
    Search,
    Server,
    Shapes,
    Share2,
    ShieldCheck,
    ShoppingBag,
    Smartphone,
    Sparkles,
    Stamp,
    Target,
    Terminal,
    TrendingUp,
    Users,
    UsersRound,
    Workflow,
    Wrench,
    Zap,
    AppWindow,
} from 'lucide';

const lucideIcons = {
    ArrowRight,
    ArrowUp,
    ArrowUpRight,
    Award,
    BadgeCheck,
    BarChart3,
    Blocks,
    Brain,
    BriefcaseBusiness,
    Calculator,
    Check,
    CheckCircle2,
    ChevronRight,
    Clock,
    Cloud,
    Code,
    Code2,
    Compass,
    Database,
    Download,
    ExternalLink,
    FileText,
    Gauge,
    Globe,
    Headset,
    HeartHandshake,
    Layers,
    Layout,
    LayoutGrid,
    LifeBuoy,
    Lightbulb,
    Lock,
    Mail,
    Map,
    MapPin,
    Megaphone,
    MessageCircle,
    MessageSquare,
    Monitor,
    MousePointer2,
    Package,
    PenTool,
    Phone,
    Receipt,
    Rocket,
    Search,
    Server,
    Shapes,
    Share2,
    ShieldCheck,
    ShoppingBag,
    Smartphone,
    Sparkles,
    Stamp,
    Target,
    Terminal,
    TrendingUp,
    Users,
    UsersRound,
    Workflow,
    Wrench,
    Zap,
    AppWindow,
};

function renderLucideIcons() {
    createIcons({ icons: lucideIcons });
}

document.addEventListener('DOMContentLoaded', () => {
    renderLucideIcons();

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Loading Screen Dismiss
    const loader = document.getElementById('busiacLoader');
    const dismissLoader = () => {
        if (loader && !loader.classList.contains('is-done')) {
            loader.classList.add('is-done');
        }
    };
    window.addEventListener('load', () => setTimeout(dismissLoader, 240));
    setTimeout(dismissLoader, 1600);

    // 2. Smooth Internal Page Transitions
    const curtain = document.getElementById('pageCurtain');
    if (curtain && !prefersReducedMotion) {
        document.querySelectorAll('a[href]').forEach((link) => {
            const href = link.getAttribute('href') || '';
            if (
                href.startsWith('#') ||
                href.startsWith('mailto:') ||
                href.startsWith('tel:') ||
                link.target === '_blank' ||
                link.hasAttribute('download')
            ) {
                return;
            }
            link.addEventListener('click', (e) => {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                const targetUrl = new URL(link.href, window.location.origin);
                if (targetUrl.origin !== window.location.origin) return;
                if (targetUrl.pathname === window.location.pathname && targetUrl.hash) return;
                e.preventDefault();
                curtain.classList.add('is-active');
                setTimeout(() => {
                    window.location.href = link.href;
                }, 190);
            });
        });
    }

    // 3. Sticky Header & Back-to-Top
    const header = document.getElementById('siteHeader');
    const backToTop = document.getElementById('backToTop');
    const syncScrollUI = () => {
        const y = window.scrollY || window.pageYOffset;
        if (header) header.classList.toggle('is-scrolled', y > 24);
        if (backToTop) backToTop.classList.toggle('is-visible', y > 420);
    };
    syncScrollUI();
    window.addEventListener('scroll', syncScrollUI, { passive: true });
    backToTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });

    // 4. Mobile Hamburger Drawer
    const menuToggle = document.getElementById('menuToggle');
    const mobileDrawer = document.getElementById('mobileDrawer');
    const setDrawerOpen = (open) => {
        if (!menuToggle || !mobileDrawer) return;
        menuToggle.classList.toggle('is-open', open);
        mobileDrawer.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
        document.body.style.overflow = open ? 'hidden' : '';
    };
    menuToggle?.addEventListener('click', () => {
        setDrawerOpen(!mobileDrawer?.classList.contains('is-open'));
    });
    mobileDrawer?.querySelectorAll('a').forEach((item) => {
        item.addEventListener('click', () => setDrawerOpen(false));
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && mobileDrawer?.classList.contains('is-open')) {
            setDrawerOpen(false);
        }
    });

    // 5. GSAP + ScrollTrigger Motion System
    if (!prefersReducedMotion) {
        gsap.registerPlugin(ScrollTrigger);

        const heroElements = document.querySelectorAll('[data-hero-stagger]');
        if (heroElements.length) {
            gsap.from(heroElements, {
                y: 26,
                opacity: 0,
                duration: 0.78,
                stagger: 0.1,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            });
        }

        const heroVisual = document.querySelector('[data-hero-visual]');
        if (heroVisual) {
            gsap.from(heroVisual, {
                y: 30,
                scale: 0.96,
                opacity: 0,
                duration: 0.95,
                delay: 0.2,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            });
        }

        const parallaxItems = document.querySelectorAll('[data-parallax]');
        parallaxItems.forEach((el) => {
            const speed = Number(el.dataset.parallax || 30);
            gsap.to(el, {
                y: speed,
                ease: 'none',
                scrollTrigger: {
                    trigger: el.closest('section') || el,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1,
                },
            });
        });

        document.querySelectorAll('[data-stagger-group]').forEach((group) => {
            const items = group.querySelectorAll('[data-stagger-item]');
            if (!items.length) return;
            gsap.from(items, {
                y: 26,
                opacity: 0,
                duration: 0.65,
                stagger: 0.08,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: group,
                    start: 'top 86%',
                    once: true,
                },
            });
        });

        document.querySelectorAll('[data-reveal]').forEach((el) => {
            gsap.from(el, {
                y: 24,
                opacity: 0,
                duration: 0.7,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    once: true,
                },
            });
        });
    }

    // 6. Portfolio & Software Category Filtering
    document.querySelectorAll('[data-filter-container]').forEach((container) => {
        const buttons = container.querySelectorAll('[data-filter-btn]');
        const cards = container.querySelectorAll('[data-filter-item]');
        const emptyState = container.querySelector('[data-filter-empty]');

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.dataset.filterBtn || 'All';
                buttons.forEach((b) => b.classList.toggle('is-active', b === btn));

                let visibleCount = 0;
                cards.forEach((card) => {
                    const cat = card.dataset.category || '';
                    const match = selected === 'All' || cat === selected;
                    card.classList.toggle('hidden', !match);
                    if (match) {
                        visibleCount++;
                        if (!prefersReducedMotion) {
                            gsap.fromTo(
                                card,
                                { opacity: 0, y: 12 },
                                { opacity: 1, y: 0, duration: 0.32, ease: 'power2.out', clearProps: 'transform,opacity' }
                            );
                        }
                    }
                });
                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            });
        });
    });

    // 7. Blog / Search Filter (compatibility for Insights page)
    const blogSearch = document.getElementById('blogSearch');
    if (blogSearch) {
        blogSearch.addEventListener('input', () => {
            const q = blogSearch.value.toLowerCase().trim();
            let shown = 0;
            document.querySelectorAll('.searchable-card').forEach((card) => {
                const match = (card.dataset.search || '').includes(q);
                card.classList.toggle('hidden', !match);
                if (match) shown++;
            });
            const empty = document.querySelector('.empty-search');
            if (empty) empty.classList.toggle('hidden', shown !== 0);
        });
    }

    // 8. Validated Contact Form & Multi-Step Start a Project Wizard
    const validateFields = (fields) => {
        let valid = true;
        let firstInvalid = null;

        fields.forEach((field) => {
            const wrapper = field.closest('[data-field]');
            const errorEl = wrapper?.querySelector('.field-error');
            const val = (field.value || '').trim();
            let message = '';

            if (field.hasAttribute('required') && !val) {
                message = field.dataset.requiredMsg || 'This field is required.';
            } else if (field.type === 'email' && val && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                message = 'Please enter a valid email address.';
            } else if (field.name === 'phone' && val && !/^[+\d\s\-()]{7,20}$/.test(val)) {
                message = 'Please enter a valid phone number.';
            } else if (field.minLength > 0 && val && val.length < field.minLength) {
                message = `Please provide at least ${field.minLength} characters.`;
            }

            if (message) {
                valid = false;
                field.classList.add('is-invalid');
                if (errorEl) {
                    errorEl.textContent = message;
                    errorEl.classList.add('is-visible');
                }
                if (!firstInvalid) firstInvalid = field;
            } else {
                field.classList.remove('is-invalid');
                if (errorEl) {
                    errorEl.textContent = '';
                    errorEl.classList.remove('is-visible');
                }
            }
        });

        if (firstInvalid) firstInvalid.focus();
        return valid;
    };

    document.querySelectorAll('[data-validated-form]').forEach((form) => {
        const inputs = [...form.querySelectorAll('input, select, textarea')];
        inputs.forEach((input) => {
            input.addEventListener('input', () => {
                if (input.classList.contains('is-invalid')) {
                    validateFields([input]);
                }
            });
        });

        const steps = [...form.querySelectorAll('[data-wizard-step]')];
        if (steps.length) {
            let currentStep = 0;
            const progressBar = form.querySelector('[data-wizard-progress]');
            const stepLabel = form.querySelector('[data-wizard-step-label]');
            const stepPills = [...form.querySelectorAll('[data-step-pill]')];
            const confirmation = form.querySelector('[data-wizard-confirmation]');
            const wizardBody = form.querySelector('[data-wizard-body]');

            const syncStep = (index) => {
                currentStep = index;
                steps.forEach((stepEl, i) => {
                    stepEl.classList.toggle('hidden', i !== currentStep);
                    if (i === currentStep && !prefersReducedMotion) {
                        gsap.fromTo(
                            stepEl,
                            { opacity: 0, y: 12 },
                            { opacity: 1, y: 0, duration: 0.35, ease: 'power2.out', clearProps: 'transform,opacity' }
                        );
                    }
                });
                if (progressBar) {
                    progressBar.style.width = `${((currentStep + 1) / steps.length) * 100}%`;
                }
                if (stepLabel) {
                    stepLabel.textContent = `Step 0${currentStep + 1} of 0${steps.length}`;
                }
                stepPills.forEach((pill, i) => {
                    pill.classList.toggle('bg-[var(--busiac-blue-solid)]', i <= currentStep);
                    pill.classList.toggle('text-white', i <= currentStep);
                    pill.classList.toggle('bg-[var(--busiac-gray-soft)]', i > currentStep);
                    pill.classList.toggle('text-[var(--busiac-muted)]', i > currentStep);
                });
            };

            form.querySelectorAll('[data-wizard-next]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const stepFields = [...steps[currentStep].querySelectorAll('input, select, textarea')];
                    if (!validateFields(stepFields)) return;
                    syncStep(Math.min(currentStep + 1, steps.length - 1));
                });
            });

            form.querySelectorAll('[data-wizard-prev]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    syncStep(Math.max(0, currentStep - 1));
                });
            });

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const stepFields = [...steps[currentStep].querySelectorAll('input, select, textarea')];
                if (!validateFields(stepFields)) return;

                const summaryList = form.querySelector('[data-summary-list]');
                if (summaryList) {
                    const fd = new FormData(form);
                    const entries = [
                        ['Contact', fd.get('name')],
                        ['Company', fd.get('company') || 'Not specified'],
                        ['Email', fd.get('email')],
                        ['Service', fd.get('service')],
                        ['Budget', fd.get('budget')],
                        ['Timeline', fd.get('timeline')],
                    ];
                    summaryList.innerHTML = entries
                        .map(
                            ([k, v]) =>
                                `<div class="flex justify-between gap-4 py-2 border-b border-[var(--busiac-gray)] text-sm"><span class="text-[var(--busiac-subtle)]">${k}</span><span class="font-semibold text-[var(--busiac-ink)] text-right">${String(v || '')
                                    .replace(/&/g, '&amp;')
                                    .replace(/</g, '&lt;')
                                    .replace(/>/g, '&gt;')}</span></div>`
                        )
                        .join('');
                }

                if (wizardBody) wizardBody.classList.add('hidden');
                if (confirmation) confirmation.classList.remove('hidden');
                renderLucideIcons();
            });

            form.querySelector('[data-wizard-reset]')?.addEventListener('click', () => {
                form.reset();
                if (confirmation) confirmation.classList.add('hidden');
                if (wizardBody) wizardBody.classList.remove('hidden');
                syncStep(0);
            });

            return;
        }

        // Standard Contact Form Submission
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const alertError = form.querySelector('[data-form-error]');
            const alertSuccess = form.querySelector('[data-form-success]');
            if (alertError) alertError.classList.add('hidden');
            if (alertSuccess) alertSuccess.classList.add('hidden');

            if (!validateFields(inputs)) {
                if (alertError) alertError.classList.remove('hidden');
                return;
            }

            if (alertSuccess) alertSuccess.classList.remove('hidden');
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-70', 'cursor-not-allowed');
            }
        });
    });

    // 9. Pending Social Links Notice (honest handling without invented profile URLs)
    const toast = document.getElementById('busiacToast');
    let toastTimer = null;
    document.querySelectorAll('[data-pending-social]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const channel = btn.dataset.pendingSocial || 'Social channel';
            if (!toast) return;
            toast.textContent = `${channel} link will be published once verified. Connect via WhatsApp or info@busiac.com.`;
            toast.classList.add('is-visible');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 3600);
        });
    });
});

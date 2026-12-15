document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initScrollSpy();
    initSkillBars();
    initProjectCarousel();
    initModals();
    initProjectDetailModal();
    initContactForm();
});

function initMobileMenu() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const menu = document.getElementById('mobile-menu');
    const openIcon = document.getElementById('mobile-menu-icon-open');
    const closeIcon = document.getElementById('mobile-menu-icon-close');

    if (!toggle || !menu) {
        return;
    }

    const setOpen = (isOpen) => {
        menu.classList.toggle('hidden', !isOpen);
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        openIcon?.classList.toggle('hidden', isOpen);
        closeIcon?.classList.toggle('hidden', !isOpen);
    };

    toggle.addEventListener('click', () => {
        setOpen(menu.classList.contains('hidden'));
    });

    menu.querySelectorAll('.mobile-nav-link').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });
}

function initScrollSpy() {
    const navLinks = Array.from(document.querySelectorAll('[data-nav-section]'));
    if (navLinks.length === 0) {
        return;
    }

    const sections = navLinks
        .map((link) => ({
            id: link.getAttribute('data-nav-section'),
            el: document.getElementById(link.getAttribute('data-nav-section') || ''),
            link,
        }))
        .filter((item) => item.el !== null);

    if (sections.length === 0) {
        return;
    }

    const setActive = (activeId) => {
        sections.forEach(({ id, link }) => {
            const isActive = id === activeId;
            link.classList.toggle('is-active', isActive);
            link.classList.toggle('text-white', isActive);
            link.classList.toggle('text-[#9CA3AF]', !isActive);
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            const visible = entries
                .filter((entry) => entry.isIntersecting)
                .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

            if (visible.length > 0 && visible[0].target.id) {
                setActive(visible[0].target.id);
            }
        },
        {
            rootMargin: '-25% 0px -55% 0px',
            threshold: [0.1, 0.35, 0.6],
        }
    );

    sections.forEach(({ el }) => {
        if (el) {
            observer.observe(el);
        }
    });
}

function initSkillBars() {
    const grid = document.getElementById('skills-grid');
    if (!grid || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const bars = Array.from(grid.querySelectorAll('[data-skill-bar]'));
    if (bars.length === 0) {
        return;
    }

    bars.forEach((bar) => {
        bar.style.width = '0%';
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    bars.forEach((bar, index) => {
                        const target = bar.getAttribute('data-target-width') || '0%';
                        setTimeout(() => {
                            bar.style.width = target;
                        }, index * 55);
                    });
                    observer.disconnect();
                }
            });
        },
        { threshold: 0.2 }
    );

    observer.observe(grid);
}

function initProjectCarousel() {
    const carousel = document.querySelector('[data-project-carousel]');
    if (!carousel) {
        return;
    }

    const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
    const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));

    if (slides.length <= 1) {
        return;
    }

    const activateSlide = (index) => {
        slides.forEach((slide, i) => {
            slide.classList.toggle('hidden', i !== index);
        });

        dots.forEach((dot, i) => {
            const isActive = i === index;
            dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
            dot.classList.toggle('w-6', isActive);
            dot.classList.toggle('bg-[#7C5CFF]', isActive);
            dot.classList.toggle('shadow-[0_0_12px_rgba(124,92,255,0.8)]', isActive);
            dot.classList.toggle('w-2.5', !isActive);
            dot.classList.toggle('bg-white/20', !isActive);
        });
    };

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            const index = Number(dot.getAttribute('data-carousel-dot') || 0);
            activateSlide(index);
        });
    });
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) {
        return;
    }
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) {
        return;
    }
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

function initModals() {
    document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const modalId = trigger.getAttribute('data-open-modal');
            if (modalId) {
                openModal(modalId);
            }
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const modalId = trigger.getAttribute('data-close-modal');
            if (modalId) {
                closeModal(modalId);
            }
        });
    });

    ['contact-modal', 'about-modal', 'project-modal'].forEach((modalId) => {
        const modal = document.getElementById(modalId);
        if (!modal) {
            return;
        }
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal(modalId);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            ['contact-modal', 'about-modal', 'project-modal'].forEach((modalId) => {
                closeModal(modalId);
            });
        }
    });
}

function initProjectDetailModal() {
    const triggers = document.querySelectorAll('[data-project-trigger]');
    if (triggers.length === 0) {
        return;
    }

    const imageEl = document.getElementById('project-modal-image');
    const numberEl = document.getElementById('project-modal-number');
    const categoryEl = document.getElementById('project-modal-category');
    const titleEl = document.getElementById('project-modal-title');
    const descEl = document.getElementById('project-modal-description');
    const highlightsEl = document.getElementById('project-modal-highlights');
    const stackEl = document.getElementById('project-modal-stack');
    const liveEl = document.getElementById('project-modal-live');
    const repoEl = document.getElementById('project-modal-repo');

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const raw = trigger.getAttribute('data-project');
            if (!raw) {
                return;
            }

            let project;
            try {
                project = JSON.parse(raw);
            } catch {
                return;
            }

            if (imageEl) {
                imageEl.src = project.image || '';
                imageEl.alt = project.title || '';
            }
            if (numberEl) {
                numberEl.textContent = project.number || '';
            }
            if (categoryEl) {
                categoryEl.textContent = project.category || '';
            }
            if (titleEl) {
                titleEl.textContent = project.title || '';
            }
            if (descEl) {
                descEl.textContent = project.longDescription || project.shortDescription || '';
            }

            if (highlightsEl) {
                highlightsEl.innerHTML = '';
                (project.highlights || []).forEach((item) => {
                    const li = document.createElement('li');
                    li.className = 'flex items-start gap-2.5';
                    li.innerHTML = `<span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#7C5CFF]"></span><span></span>`;
                    li.querySelector('span:last-child').textContent = item;
                    highlightsEl.appendChild(li);
                });
            }

            if (stackEl) {
                stackEl.innerHTML = '';
                (project.stack || []).forEach((tech) => {
                    const badge = document.createElement('span');
                    badge.className = 'rounded-md border border-white/10 bg-[#060918] px-2.5 py-1 font-mono text-xs text-slate-300';
                    badge.textContent = tech;
                    stackEl.appendChild(badge);
                });
            }

            if (liveEl) {
                liveEl.href = project.liveUrl || '#';
            }
            if (repoEl) {
                repoEl.href = project.repoUrl || '#';
            }

            openModal('project-modal');
        });
    });
}

function initContactForm() {
    const form = document.getElementById('contact-form');
    const feedback = document.getElementById('contact-feedback');
    const submitBtn = document.getElementById('contact-submit-btn');

    if (!form || !feedback || !submitBtn) {
        return;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const formData = new FormData(form);

        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-70');
        feedback.className = 'hidden rounded-lg px-3.5 py-2.5 text-sm';
        feedback.textContent = '';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: formData,
            });

            const data = await response.json();

            if (!response.ok) {
                const firstError = data?.errors
                    ? Object.values(data.errors).flat()[0]
                    : data?.message || 'Please check your input and try again.';

                feedback.textContent = String(firstError);
                feedback.className = 'rounded-lg border border-rose-500/30 bg-rose-500/10 px-3.5 py-2.5 text-sm text-rose-300';
                return;
            }

            feedback.textContent = data.message || 'Your message has been sent!';
            feedback.className = 'rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2.5 text-sm text-emerald-300';
            form.reset();
        } catch {
            feedback.textContent = 'Something went wrong while sending your message. Please try again.';
            feedback.className = 'rounded-lg border border-rose-500/30 bg-rose-500/10 px-3.5 py-2.5 text-sm text-rose-300';
        } finally {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-70');
        }
    });
}

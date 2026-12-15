document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Navigation Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('menu-icon-open');
    const iconClose = document.getElementById('menu-icon-close');

    const closeMobileMenu = () => {
        if (!mobileMenu) return;
        mobileMenu.classList.add('hidden');
        mobileMenuBtn?.setAttribute('aria-expanded', 'false');
        iconOpen?.classList.remove('hidden');
        iconClose?.classList.add('hidden');
    };

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            iconOpen?.classList.toggle('hidden', isHidden);
            iconClose?.classList.toggle('hidden', !isHidden);
        });

        mobileMenu.querySelectorAll('a[href^="#"]').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    // 2. Scroll-Spy for Sticky Navigation
    const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
    const sections = Array.from(document.querySelectorAll('main section[id]'));

    const setActiveNav = (id) => {
        navLinks.forEach((link) => {
            const isActive = link.getAttribute('data-nav-link') === id;
            link.classList.toggle('nav-link-active', isActive);
            if (isActive) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    if ('IntersectionObserver' in window && sections.length > 0) {
        const observer = new IntersectionObserver(
            (entries) => {
                const visible = entries
                    .filter((e) => e.isIntersecting)
                    .sort((a, b) => b.intersectionRatio - a.intersectionRatio);
                if (visible.length > 0) {
                    setActiveNav(visible[0].target.id);
                }
            },
            {
                rootMargin: '-20% 0px -65% 0px',
                threshold: [0.05, 0.25, 0.5],
            }
        );

        sections.forEach((sec) => observer.observe(sec));
    }

    // Helper: Body Scroll Lock
    const syncBodyScroll = () => {
        const assignmentOpen = assignmentModal && !assignmentModal.classList.contains('hidden');
        const lightboxOpen = lightboxModal && !lightboxModal.classList.contains('hidden');
        const presentationOpen = presentationModal && !presentationModal.classList.contains('hidden');
        const reportOpen = reportModal && !reportModal.classList.contains('hidden');
        document.body.classList.toggle('overflow-hidden', Boolean(assignmentOpen || lightboxOpen || presentationOpen || reportOpen));
    };

    // 3. Learning Materials Assignment Modal
    const modulesDataEl = document.getElementById('learning-modules-data');
    const modulesData = modulesDataEl ? JSON.parse(modulesDataEl.textContent || '[]') : [];
    const assignmentModal = document.getElementById('assignment-modal');
    const assignmentBackdrop = document.getElementById('assignment-modal-backdrop');
    const assignmentCloseBtns = document.querySelectorAll('[data-close-assignment]');
    const assignmentPrevBtn = document.getElementById('assignment-prev-btn');
    const assignmentNextBtn = document.getElementById('assignment-next-btn');

    let currentModuleIndex = 0;

    const renderAssignmentModal = (index) => {
        const mod = modulesData[index];
        if (!mod || !assignmentModal) return;

        currentModuleIndex = index;

        document.getElementById('modal-module-heading').textContent = mod.module_heading;
        document.getElementById('modal-module-tag').textContent = mod.tag;
        document.getElementById('modal-module-title').textContent = mod.title;
        document.getElementById('modal-module-subtitle').textContent = mod.subtitle;
        document.getElementById('modal-assignment-title').textContent = mod.assignment_title;
        document.getElementById('modal-assignment-meta').textContent = `${mod.assignment_type} · ${mod.author}`;
        document.getElementById('modal-description').textContent = mod.description;
        document.getElementById('modal-lessons').textContent = mod.lessons_learned;

        const highlightsEl = document.getElementById('modal-highlights');
        if (highlightsEl) {
            highlightsEl.innerHTML = '';
            (mod.highlights || []).forEach((item) => {
                const span = document.createElement('span');
                span.className = 'inline-flex items-center rounded-full bg-sage-50 border border-sage-200 px-3 py-1 text-xs font-medium text-sage-700';
                span.textContent = item;
                highlightsEl.appendChild(span);
            });
        }

        const counterEl = document.getElementById('modal-module-counter');
        if (counterEl) {
            counterEl.textContent = `${index + 1} / ${modulesData.length}`;
        }

        if (assignmentPrevBtn) {
            assignmentPrevBtn.disabled = index <= 0;
            assignmentPrevBtn.classList.toggle('opacity-40', index <= 0);
            assignmentPrevBtn.classList.toggle('cursor-not-allowed', index <= 0);
        }
        if (assignmentNextBtn) {
            assignmentNextBtn.disabled = index >= modulesData.length - 1;
            assignmentNextBtn.classList.toggle('opacity-40', index >= modulesData.length - 1);
            assignmentNextBtn.classList.toggle('cursor-not-allowed', index >= modulesData.length - 1);
        }
    };

    const openAssignmentModal = (index) => {
        if (!assignmentModal) return;
        renderAssignmentModal(index);
        assignmentModal.classList.remove('hidden');
        assignmentModal.setAttribute('aria-hidden', 'false');
        syncBodyScroll();
        const modalScrollBody = document.getElementById('assignment-modal-scroll');
        if (modalScrollBody) modalScrollBody.scrollTop = 0;
    };

    const closeAssignmentModal = () => {
        if (!assignmentModal) return;
        assignmentModal.classList.add('hidden');
        assignmentModal.setAttribute('aria-hidden', 'true');
        syncBodyScroll();
    };

    document.querySelectorAll('[data-open-module]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const idx = Number(btn.getAttribute('data-open-module'));
            if (!Number.isNaN(idx)) {
                openAssignmentModal(idx);
            }
        });
    });

    assignmentCloseBtns.forEach((btn) => btn.addEventListener('click', closeAssignmentModal));
    assignmentBackdrop?.addEventListener('click', closeAssignmentModal);

    assignmentPrevBtn?.addEventListener('click', () => {
        if (currentModuleIndex > 0) renderAssignmentModal(currentModuleIndex - 1);
    });
    assignmentNextBtn?.addEventListener('click', () => {
        if (currentModuleIndex < modulesData.length - 1) renderAssignmentModal(currentModuleIndex + 1);
    });

    // 4. Documentation Lightbox Preview
    const lightboxModal = document.getElementById('lightbox-modal');
    const lightboxBackdrop = document.getElementById('lightbox-backdrop');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCategory = document.getElementById('lightbox-category');
    const lightboxDate = document.getElementById('lightbox-date');
    const lightboxTitle = document.getElementById('lightbox-title');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const lightboxPrevBtn = document.getElementById('lightbox-prev-btn');
    const lightboxNextBtn = document.getElementById('lightbox-next-btn');
    const lightboxCloseBtns = document.querySelectorAll('[data-close-lightbox]');

    let lightboxItems = [];
    let currentLightboxIndex = 0;

    const renderLightbox = (index) => {
        const item = lightboxItems[index];
        if (!item || !lightboxModal) return;

        currentLightboxIndex = index;
        if (lightboxImg) {
            lightboxImg.src = item.src;
            lightboxImg.alt = item.title;
        }
        if (lightboxCategory) lightboxCategory.textContent = item.category || 'Dokumentasi';
        if (lightboxDate) lightboxDate.textContent = item.date || '';
        if (lightboxTitle) lightboxTitle.textContent = item.title || '';
        if (lightboxCaption) lightboxCaption.textContent = item.caption || '';

        const hasMultiple = lightboxItems.length > 1;
        lightboxPrevBtn?.classList.toggle('hidden', !hasMultiple);
        lightboxNextBtn?.classList.toggle('hidden', !hasMultiple);
    };

    const openLightbox = (items, index) => {
        if (!lightboxModal || !items.length) return;
        lightboxItems = items;
        renderLightbox(index);
        lightboxModal.classList.remove('hidden');
        lightboxModal.setAttribute('aria-hidden', 'false');
        syncBodyScroll();
    };

    const closeLightbox = () => {
        if (!lightboxModal) return;
        lightboxModal.classList.add('hidden');
        lightboxModal.setAttribute('aria-hidden', 'true');
        syncBodyScroll();
    };

    document.querySelectorAll('[data-lightbox-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const group = trigger.getAttribute('data-lightbox-group') || 'default';
            const groupTriggers = Array.from(
                document.querySelectorAll(`[data-lightbox-trigger][data-lightbox-group="${group}"]`)
            ).filter((el) => !el.closest('.hidden'));

            const items = groupTriggers.map((el) => ({
                src: el.getAttribute('data-lightbox-src') || '',
                title: el.getAttribute('data-lightbox-title') || '',
                category: el.getAttribute('data-lightbox-category') || '',
                date: el.getAttribute('data-lightbox-date') || '',
                caption: el.getAttribute('data-lightbox-caption') || '',
            }));

            const startIndex = Math.max(0, groupTriggers.indexOf(trigger));
            openLightbox(items, startIndex);
        });
    });

    lightboxCloseBtns.forEach((btn) => btn.addEventListener('click', closeLightbox));
    lightboxBackdrop?.addEventListener('click', closeLightbox);

    lightboxPrevBtn?.addEventListener('click', () => {
        if (lightboxItems.length < 2) return;
        const nextIdx = (currentLightboxIndex - 1 + lightboxItems.length) % lightboxItems.length;
        renderLightbox(nextIdx);
    });

    lightboxNextBtn?.addEventListener('click', () => {
        if (lightboxItems.length < 2) return;
        const nextIdx = (currentLightboxIndex + 1) % lightboxItems.length;
        renderLightbox(nextIdx);
    });

    // 5. Draft Presentation Preview Modal
    const presentationModal = document.getElementById('presentation-modal');
    const presentationBackdrop = document.getElementById('presentation-modal-backdrop');
    const presentationOpenBtns = document.querySelectorAll('[data-open-presentation]');
    const presentationCloseBtns = document.querySelectorAll('[data-close-presentation]');

    const openPresentationModal = () => {
        if (!presentationModal) return;
        presentationModal.classList.remove('hidden');
        presentationModal.setAttribute('aria-hidden', 'false');
        syncBodyScroll();
    };

    const closePresentationModal = () => {
        if (!presentationModal) return;
        presentationModal.classList.add('hidden');
        presentationModal.setAttribute('aria-hidden', 'true');
        syncBodyScroll();
    };

    presentationOpenBtns.forEach((btn) => btn.addEventListener('click', openPresentationModal));
    presentationCloseBtns.forEach((btn) => btn.addEventListener('click', closePresentationModal));
    presentationBackdrop?.addEventListener('click', closePresentationModal);

    // 6. Research Report Preview Modal
    const reportModal = document.getElementById('report-modal');
    const reportBackdrop = document.getElementById('report-modal-backdrop');
    const reportOpenBtns = document.querySelectorAll('[data-open-report]');
    const reportCloseBtns = document.querySelectorAll('[data-close-report]');

    const openReportModal = () => {
        if (!reportModal) return;
        reportModal.classList.remove('hidden');
        reportModal.setAttribute('aria-hidden', 'false');
        syncBodyScroll();
    };

    const closeReportModal = () => {
        if (!reportModal) return;
        reportModal.classList.add('hidden');
        reportModal.setAttribute('aria-hidden', 'true');
        syncBodyScroll();
    };

    reportOpenBtns.forEach((btn) => btn.addEventListener('click', openReportModal));
    reportCloseBtns.forEach((btn) => btn.addEventListener('click', closeReportModal));
    reportBackdrop?.addEventListener('click', closeReportModal);

    // Global Keyboard Shortcuts
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeMobileMenu();
            closeAssignmentModal();
            closeLightbox();
            closePresentationModal();
            closeReportModal();
        } else if (lightboxModal && !lightboxModal.classList.contains('hidden')) {
            if (e.key === 'ArrowLeft') lightboxPrevBtn?.click();
            if (e.key === 'ArrowRight') lightboxNextBtn?.click();
        } else if (assignmentModal && !assignmentModal.classList.contains('hidden')) {
            if (e.key === 'ArrowLeft' && currentModuleIndex > 0) renderAssignmentModal(currentModuleIndex - 1);
            if (e.key === 'ArrowRight' && currentModuleIndex < modulesData.length - 1) renderAssignmentModal(currentModuleIndex + 1);
        }
    });
});

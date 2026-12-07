/* =========================================
   GLOBAL ELEMENTS
========================================= */

// Passive scroll listeners for better scrolling performance
const passiveSupported = (() => {
    let supported = false;
    try {
        const opts = Object.defineProperty({}, 'passive', { get() { supported = true; } });
        window.addEventListener('test', null, opts);
        window.removeEventListener('test', null, opts);
    } catch (e) {}
    return supported;
})();
const passiveOpt = passiveSupported ? { passive: true } : false;

const navbar = document.getElementById('navbar');
const navToggle = document.getElementById('navToggle');
const navMenu = document.getElementById('navMenu');
const navOverlay = document.getElementById('navOverlay');
const navLinks = document.querySelectorAll('.nav-link');
const backToTop = document.getElementById('backToTop');

/* =========================================
   NAVBAR SCROLL EFFECT
========================================= */

// Use requestAnimationFrame to throttle scroll handler
let scrollTicking = false;
window.addEventListener('scroll', () => {
    if (!scrollTicking) {
        requestAnimationFrame(() => {
            const y = window.scrollY;
            navbar?.classList.toggle('scrolled', y > 80);
            backToTop?.classList.toggle('visible', y > 400);
            scrollTicking = false;
        });
        scrollTicking = true;
    }
}, passiveOpt);

/* =========================================
   MOBILE MENU
========================================= */

/* Mobile drawer is built from each page's own #navMenu, so every page
   gets the same layout without duplicating markup across HTML files. */
const MOBILE_NAV_MAX = 992;
const DEFAULT_PHONE = '+919900491382';
const SOCIAL = {
    instagram: 'https://www.instagram.com/storiesby35frames/',
    facebook: 'https://www.facebook.com/p/35-Frames-Photography-61566864526921/'
};
let mobileNav = null;
let lastFocus = null;

const ICONS = {
    close: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>',
    arrow: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>',
    chevron: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>',
    phone: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>',
    instagram: '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.6" class="mnav-dot"/></svg>',
    facebook: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 3h-2.5A4.5 4.5 0 0 0 8 7.5V10H5.5v3.5H8V21h3.5v-7.5H14l.5-3.5h-3V7.5a1 1 0 0 1 1-1H15z"/></svg>',
    whatsapp: '<svg viewBox="0 0 24 24" aria-hidden="true" class="mnav-fill"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.4zM12 21.8c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.8 9.8 0 1 1 12 21.8zm8.4-18.2A11.8 11.8 0 0 0 1.7 17.8L0 24l6.3-1.7A11.8 11.8 0 0 0 23.8 12c0-3.2-1.2-6.1-3.4-8.4z"/></svg>'
};

function normalizePath(path) {
    return path.replace(/\/index\.html$/, '/').replace(/\.html$/, '').replace(/\/+$/, '') || '/';
}

function isCurrentPage(a) {
    const href = a.getAttribute('href') || '';
    if (!href || href.startsWith('#')) return false;
    try {
        return normalizePath(new URL(a.href).pathname) === normalizePath(location.pathname);
    } catch (e) {
        return false;
    }
}

function buildMobileNav() {
    if (!navMenu) return null;

    const logo = document.querySelector('.nav-logo a');
    const callHref = document.querySelector('.floating-btn-call')?.getAttribute('href') || 'tel:' + DEFAULT_PHONE;
    const waHref = document.querySelector('.floating-btn-whatsapp')?.getAttribute('href') || 'https://wa.me/' + DEFAULT_PHONE.replace('+', '');

    const nav = document.createElement('div');
    nav.className = 'mnav';
    nav.id = 'mobileNav';
    nav.setAttribute('role', 'dialog');
    nav.setAttribute('aria-modal', 'true');
    nav.setAttribute('aria-label', 'Site menu');
    nav.setAttribute('aria-hidden', 'true');
    nav.innerHTML = `
        <div class="mnav-backdrop" data-mnav-close></div>
        <div class="mnav-panel">
            <span class="mnav-watermark" aria-hidden="true">35</span>
            <div class="mnav-head">
                <div class="mnav-logo"></div>
                <button type="button" class="mnav-close" data-mnav-close aria-label="Close menu">${ICONS.close}</button>
            </div>
            <div class="mnav-body">
                <p class="mnav-eyebrow">Explore</p>
                <ul class="mnav-list"></ul>
            </div>
            <div class="mnav-foot">
                <a class="mnav-cta" href="contact.html"><span>Book a Shoot</span>${ICONS.arrow}</a>
                <div class="mnav-quick">
                    <a class="mnav-quick-btn" href="${callHref}">${ICONS.phone}<span>Call</span></a>
                    <a class="mnav-quick-btn mnav-quick-wa" href="${waHref}" target="_blank" rel="noopener">${ICONS.whatsapp}<span>WhatsApp</span></a>
                </div>
                <div class="mnav-social">
                    <span>Follow our stories</span>
                    <div>
                        <a href="${SOCIAL.instagram}" target="_blank" rel="noopener" aria-label="Instagram">${ICONS.instagram}</a>
                        <a href="${SOCIAL.facebook}" target="_blank" rel="noopener" aria-label="Facebook">${ICONS.facebook}</a>
                    </div>
                </div>
            </div>
        </div>`;

    if (logo) {
        const logoClone = logo.cloneNode(true);
        logoClone.removeAttribute('id');
        nav.querySelector('.mnav-logo').appendChild(logoClone);
    }

    const list = nav.querySelector('.mnav-list');
    const cta = nav.querySelector('.mnav-cta');
    // Flatten #navMenu into rows: plain links, plus one group per dropdown.
    // "About" isn't a service, so it leaves the group and becomes its own row.
    const rows = [];
    navMenu.querySelectorAll(':scope > li').forEach(li => {
        const link = li.querySelector(':scope > a');
        const dropdown = li.querySelector(':scope > .nav-dropdown');
        if (!link) return;

        if (link.classList.contains('nav-link-cta')) {
            cta.setAttribute('href', link.getAttribute('href'));
        } else if (dropdown) {
            const subs = Array.from(dropdown.querySelectorAll('a'));
            const isAbout = a => /about/i.test(a.getAttribute('href') || '');
            rows.push({ link, subs: subs.filter(a => !isAbout(a)) });
            subs.filter(isAbout).forEach(a => rows.push({ link: a }));
        } else {
            rows.push({ link });
        }
    });

    rows.forEach(({ link, subs }, index) => {
        const item = document.createElement('li');
        const num = `<span class="mnav-num">${String(index + 1).padStart(2, '0')}</span>`;
        item.style.setProperty('--i', index);

        if (subs) {
            const panelId = 'mnavGroup' + index;
            const label = link.textContent.replace('▾', '').trim();
            const hasCurrent = subs.some(isCurrentPage);

            item.className = 'mnav-group' + (hasCurrent ? ' is-open' : '');
            item.innerHTML = `
                <button type="button" class="mnav-link mnav-acc" aria-expanded="${hasCurrent}" aria-controls="${panelId}">
                    ${num}<span class="mnav-text">${label === 'More' ? 'More Services' : label}<sup class="mnav-count">${subs.length}</sup></span>${ICONS.chevron}
                </button>
                <div class="mnav-acc-panel" id="${panelId}"><ul class="mnav-chips"></ul></div>`;

            const chips = item.querySelector('.mnav-chips');
            subs.forEach((a, j) => {
                const chipLi = document.createElement('li');
                const chip = document.createElement('a');
                chip.className = 'mnav-chip' + (isCurrentPage(a) ? ' is-current' : '');
                chip.href = a.getAttribute('href');
                chip.innerHTML = `<span></span>${ICONS.arrow}`;
                chip.querySelector('span').textContent = a.textContent.replace(/ Photography$/, '').trim();
                if (chip.classList.contains('is-current')) chip.setAttribute('aria-current', 'page');
                chipLi.style.setProperty('--j', j);
                chipLi.appendChild(chip);
                chips.appendChild(chipLi);
            });
        } else {
            const a = document.createElement('a');
            a.className = 'mnav-link' + (isCurrentPage(link) ? ' is-current' : '');
            a.href = link.getAttribute('href');
            a.innerHTML = `${num}<span class="mnav-text"></span>${ICONS.arrow}`;
            a.querySelector('.mnav-text').textContent = link.textContent.trim() === 'About Us' ? 'About' : link.textContent.trim();
            if (a.classList.contains('is-current')) a.setAttribute('aria-current', 'page');
            item.appendChild(a);
        }

        list.appendChild(item);
    });

    nav.addEventListener('click', e => {
        if (e.target.closest('[data-mnav-close]')) {
            closeMenu();
            return;
        }

        const acc = e.target.closest('.mnav-acc');
        if (acc) {
            const open = acc.getAttribute('aria-expanded') !== 'true';
            acc.setAttribute('aria-expanded', open);
            acc.parentElement.classList.toggle('is-open', open);
            if (open) {
                setTimeout(() => acc.scrollIntoView({ behavior: 'smooth', block: 'start' }), 320);
            }
            return;
        }

        // Let in-page anchors scroll after the drawer closes
        if (e.target.closest('a')) closeMenu();
    });

    // Keep keyboard focus inside the open drawer
    nav.addEventListener('keydown', e => {
        if (e.key !== 'Tab') return;
        const focusable = nav.querySelectorAll('.mnav-panel a, .mnav-panel button');
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    });

    document.body.appendChild(nav);
    return nav;
}

function openMenu() {
    if (!mobileNav) mobileNav = buildMobileNav();
    if (!mobileNav) return;

    // Reveal circle grows out of the hamburger button
    const r = navToggle?.getBoundingClientRect();
    if (r) {
        mobileNav.style.setProperty('--ox', `${r.left + r.width / 2}px`);
        mobileNav.style.setProperty('--oy', `${r.top + r.height / 2}px`);
    }
    void mobileNav.offsetWidth; // first open: commit closed state so the transition runs

    lastFocus = document.activeElement;
    mobileNav.classList.add('is-open');
    mobileNav.setAttribute('aria-hidden', 'false');
    navToggle?.setAttribute('aria-expanded', 'true');
    document.documentElement.classList.add('mnav-locked');
    requestAnimationFrame(() => mobileNav.querySelector('.mnav-close')?.focus({ preventScroll: true }));
}

function closeMenu() {
    // Legacy classes, in case the old slide-in menu is still referenced anywhere
    navToggle?.classList.remove('active');
    navMenu?.classList.remove('active');
    navOverlay?.classList.remove('active');

    if (!mobileNav || !mobileNav.classList.contains('is-open')) return;
    mobileNav.classList.remove('is-open');
    mobileNav.setAttribute('aria-hidden', 'true');
    navToggle?.setAttribute('aria-expanded', 'false');
    document.documentElement.classList.remove('mnav-locked');
    if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus({ preventScroll: true });
}

if (navToggle) {
    navToggle.setAttribute('role', 'button');
    navToggle.setAttribute('tabindex', '0');
    navToggle.setAttribute('aria-expanded', 'false');
    navToggle.setAttribute('aria-controls', 'mobileNav');
    navToggle.setAttribute('aria-label', 'Open menu');

    navToggle.addEventListener('click', openMenu);
    navToggle.addEventListener('keydown', e => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            openMenu();
        }
    });
}

window.addEventListener('resize', () => {
    if (window.innerWidth > MOBILE_NAV_MAX) closeMenu();
}, passiveOpt);

// Tablet widths still show the desktop bar: tap "More" to open its dropdown
document.querySelectorAll('.nav-item > .nav-link').forEach(link => {
    link.addEventListener('click', function(e) {
        if (window.innerWidth <= 1024) {
            const dropdown = this.parentElement.querySelector('.nav-dropdown');
            if (dropdown) {
                e.preventDefault();
                dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
            }
        }
    });
});

navLinks.forEach(link => {
    link.addEventListener('click', () => {
        navLinks.forEach(l => l.classList.remove('active'));
        link.classList.add('active');
    });
});

/* =========================================
   SMOOTH SCROLL
========================================= */

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
        const target = document.querySelector(anchor.getAttribute('href'));
        if (!target) return;

        e.preventDefault();
        const offset = target.getBoundingClientRect().top + window.pageYOffset - 90;

        window.scrollTo({
            top: offset,
            behavior: 'smooth'
        });
    });
});

/* =========================================
   HERO SLIDER
========================================= */

document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.hero-slide');
    const prevBtn = document.getElementById('heroPrev');
    const nextBtn = document.getElementById('heroNext');
    let current = 0;
    let sliderInterval;

    if (!slides.length) return;

    function showSlide(index) {
        if (index < 0) index = slides.length - 1;
        if (index >= slides.length) index = 0;
        current = index;

        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === current);
        });
    }

    function nextSlide() {
        showSlide(current + 1);
    }

    function prevSlide() {
        showSlide(current - 1);
    }

    function startSlider() {
        sliderInterval = setInterval(nextSlide, 5000);
    }

    function stopSlider() {
        clearInterval(sliderInterval);
    }

    nextBtn?.addEventListener('click', () => {
        stopSlider();
        nextSlide();
        startSlider();
    });

    prevBtn?.addEventListener('click', () => {
        stopSlider();
        prevSlide();
        startSlider();
    });

    /* Swipe support */
    let startX = 0;
    document.querySelector('.hero')?.addEventListener('touchstart', e => {
        startX = e.touches[0].clientX;
    });

    document.querySelector('.hero')?.addEventListener('touchend', e => {
        const endX = e.changedTouches[0].clientX;
        if (endX < startX - 50) nextSlide();
        if (endX > startX + 50) prevSlide();
    });

    showSlide(0);
    // Start auto-advancing only after the page has fully loaded, so a slide
    // change doesn't happen while the page is still loading
    if (document.readyState === 'complete') startSlider();
    else window.addEventListener('load', startSlider, { once: true });
});

/* =========================================
   FAQs ACCORDION
========================================= */

document.querySelectorAll('.faq-item').forEach(item => {
    const question = item.querySelector('.faq-question');

    question.addEventListener('click', () => {
        const isOpen = item.classList.contains('active');

        document.querySelectorAll('.faq-item')
            .forEach(i => i.classList.remove('active'));

        if (!isOpen) {
            item.classList.add('active');
        }
    });
});

/* =========================================
   BACK TO TOP
========================================= */

backToTop?.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

/* =========================================
   ESC KEY CLOSE MENU
========================================= */

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeMenu();
    }
});

/* =========================================
   SCROLL REVEAL ANIMATIONS (all pages)
========================================= */

if ('IntersectionObserver' in window) {
    const revealEls = document.querySelectorAll(
        '.section-header, .portfolio-item, .gallery-item, ' +
        '.about-image, .about-text, .faq-item, ' +
        '.contact-info, .contact-form-wrapper, ' +
        '.achievement-item, .location-gallery-item, ' +
        '.work-item, .service-feature'
    );

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    revealEls.forEach(el => {
        el.classList.add('reveal-on-scroll');
        revealObserver.observe(el);
    });
}

// ============================================
// GALLERY PAGE - JAVASCRIPT
// 35 FRAMES PHOTOGRAPHY
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    
    // ============================================
    // CATEGORY FILTERING
    // ============================================
    
    const categoryBtns = document.querySelectorAll('.category-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    function filterGallery(category) {
        const items = document.querySelectorAll('.gallery-item');
        items.forEach(item => {
            const cat = item.getAttribute('data-category') || '';
            if (category === 'all' || cat === category) {
                item.classList.remove('hide');
            } else {
                item.classList.add('hide');
            }
        });
    }

    categoryBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const category = btn.getAttribute('data-category');
            categoryBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterGallery(category);
        });
    });
    
    // ============================================
    // VIEW TOGGLE (Grid vs Masonry)
    // ============================================
    
    const viewBtns = document.querySelectorAll('.view-btn');
    const galleryGrid = document.getElementById('galleryGrid');
    
    viewBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const view = btn.getAttribute('data-view');
            
            // Update active button
            viewBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            // Switch view
            if (view === 'masonry') {
                galleryGrid.classList.add('masonry-view');
            } else {
                galleryGrid.classList.remove('masonry-view');
            }
        });
    });
    
    // ============================================
    // LIGHTBOX FUNCTIONALITY
    // ============================================
    
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    const lightboxClose = document.getElementById('lightboxClose');
    const lightboxPrev = document.getElementById('lightboxPrev');
    const lightboxNext = document.getElementById('lightboxNext');
    const expandBtns = document.querySelectorAll('.gallery-expand-btn');
    
    let currentIndex = 0;
    let currentImages = [];
    
    // Get all visible images
    function updateCurrentImages() {
        currentImages = [];
        const visibleItems = document.querySelectorAll('.gallery-item:not(.hide)');
        visibleItems.forEach((item) => {
            const img = item.querySelector('.gallery-image img') || item.querySelector('img');
            if (!img) return;
            currentImages.push({
                src: img.src,
                alt: img.alt || '',
                category: (item.querySelector('.gallery-category') || {}).textContent || '',
                title: (item.querySelector('.gallery-title') || {}).textContent || ''
            });
        });
    }

    // Open lightbox
    expandBtns.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            updateCurrentImages();

            const item = btn.closest('.gallery-item');
            const visibleItems = Array.from(document.querySelectorAll('.gallery-item:not(.hide)'));
            currentIndex = visibleItems.indexOf(item);

            showLightboxImage(currentIndex);
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });
    
    // Show image in lightbox
    function showLightboxImage(index) {
        if (currentImages[index]) {
            lightboxImage.src = currentImages[index].src;
            lightboxImage.alt = currentImages[index].alt;
            
            const lightboxCategory = document.querySelector('.lightbox-category');
            const lightboxTitle = document.querySelector('.lightbox-title');
            
            if (lightboxCategory) lightboxCategory.textContent = currentImages[index].category;
            if (lightboxTitle) lightboxTitle.textContent = currentImages[index].title;
        }
    }
    
    // Close lightbox
    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    if (lightboxClose) {
        lightboxClose.addEventListener('click', closeLightbox);
    }
    
    // Close on overlay click
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });
    
    // Previous image
    if (lightboxPrev) {
        lightboxPrev.addEventListener('click', (e) => {
            e.stopPropagation();
            currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
            showLightboxImage(currentIndex);
        });
    }
    
    // Next image
    if (lightboxNext) {
        lightboxNext.addEventListener('click', (e) => {
            e.stopPropagation();
            currentIndex = (currentIndex + 1) % currentImages.length;
            showLightboxImage(currentIndex);
        });
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (!lightbox.classList.contains('active')) return;
        
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft') {
            currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
            showLightboxImage(currentIndex);
        } else if (e.key === 'ArrowRight') {
            currentIndex = (currentIndex + 1) % currentImages.length;
            showLightboxImage(currentIndex);
        }
    });
    
    // ============================================
    // LOAD MORE FUNCTIONALITY
    // ============================================
    
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    let itemsToShow = 16;
    
    function updateVisibleItems() {
        const activeCatBtn = document.querySelector('.category-btn.active');
        if (!activeCatBtn) return;
        const activeCategory = activeCatBtn.getAttribute('data-category');
        const allItems = document.querySelectorAll('.gallery-item');
        let visibleCount = 0;

        allItems.forEach(item => {
            const cat = item.getAttribute('data-category') || '';
            const matches = activeCategory === 'all' || cat === activeCategory;
            if (matches) {
                if (visibleCount < itemsToShow) {
                    item.classList.remove('hide');
                    visibleCount++;
                } else {
                    item.classList.add('hide');
                }
            }
        });

        if (!loadMoreBtn) return;
        const total = Array.from(allItems).filter(i => {
            const cat = i.getAttribute('data-category') || '';
            return activeCategory === 'all' || cat === activeCategory;
        }).length;
        loadMoreBtn.style.display = visibleCount >= total ? 'none' : 'inline-flex';
    }

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', () => {
            itemsToShow += 9;
            updateVisibleItems();
            if (loadMoreBtn.querySelector('.btn-text')) {
                loadMoreBtn.querySelector('.btn-text').textContent = 'Loading...';
                setTimeout(() => { loadMoreBtn.querySelector('.btn-text').textContent = 'Load More Photos'; }, 500);
            }
        });
    }

    // Initial load
    updateVisibleItems();
    window.updateVisibleItems = updateVisibleItems;
    
    // Update on category change
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            itemsToShow = 50;
            updateVisibleItems();
        });
    });
    
    // ============================================
    // ANIMATION ON SCROLL
    // ============================================
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe gallery items for scroll animation
    galleryItems.forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(30px)';
        item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(item);
    });
    
    // ============================================
    // TOUCH/SWIPE SUPPORT FOR LIGHTBOX
    // ============================================
    
    let touchStartX = 0;
    let touchEndX = 0;
    
    lightbox.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    });
    
    lightbox.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });
    
    function handleSwipe() {
        if (touchEndX < touchStartX - 50) {
            // Swipe left - next image
            currentIndex = (currentIndex + 1) % currentImages.length;
            showLightboxImage(currentIndex);
        }
        if (touchEndX > touchStartX + 50) {
            // Swipe right - previous image
            currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
            showLightboxImage(currentIndex);
        }
    }
    
    console.log('Gallery page initialized successfully');
});

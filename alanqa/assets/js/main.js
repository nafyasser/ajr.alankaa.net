/* ==========================================================================
   Al-Anqa Foundation — public site interactions
   - Sticky nav state on scroll
   - Slide-in mobile menu
   - Scroll progress bar
   - Fade-up on viewport (IntersectionObserver)
   - Story / project category filtering (progressive enhancement)
   - Booking wizard
   ========================================================================== */
(function () {
    'use strict';

    /* ---- Sticky nav ---- */
    var nav = document.getElementById('nav');
    function onScroll() {
        if (nav) nav.classList.toggle('is-scrolled', window.scrollY > 30);
        var prog = document.getElementById('scrollProgress');
        if (prog) {
            var h = document.documentElement;
            var scrolled = (h.scrollTop || document.body.scrollTop);
            var height = h.scrollHeight - h.clientHeight;
            prog.style.width = (height > 0 ? (scrolled / height) * 100 : 0) + '%';
        }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* ---- Mobile menu ---- */
    var burger = document.getElementById('navBurger');
    var menu = document.getElementById('mobileMenu');
    var overlay = document.getElementById('mobileOverlay');
    var closeBtn = document.getElementById('mobileClose');
    function openMenu() {
        if (!menu) return;
        menu.classList.add('is-open');
        if (overlay) overlay.classList.add('is-open');
        menu.setAttribute('aria-hidden', 'false');
        if (burger) burger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }
    function closeMenu() {
        if (!menu) return;
        menu.classList.remove('is-open');
        if (overlay) overlay.classList.remove('is-open');
        menu.setAttribute('aria-hidden', 'true');
        if (burger) burger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }
    if (burger) burger.addEventListener('click', openMenu);
    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (overlay) overlay.addEventListener('click', closeMenu);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenu(); });

    /* ---- Fade-up on scroll ---- */
    var fadeEls = document.querySelectorAll('.fade-up');
    if ('IntersectionObserver' in window && fadeEls.length) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        fadeEls.forEach(function (el) { io.observe(el); });
    } else {
        fadeEls.forEach(function (el) { el.classList.add('is-visible'); });
    }

    /* ---- Booking wizard ---- */
    var wizard = document.getElementById('bookingWizard');
    if (wizard) initWizard(wizard);

    function initWizard(root) {
        var steps = root.querySelectorAll('.booking-step');
        var progressItems = root.querySelectorAll('.booking-progress__item');
        var current = 0;

        function show(idx) {
            steps.forEach(function (s, i) { s.classList.toggle('is-active', i === idx); });
            progressItems.forEach(function (p, i) {
                p.classList.toggle('is-active', i === idx);
                p.classList.toggle('is-done', i < idx);
            });
            current = idx;
            window.scrollTo({ top: root.offsetTop - 120, behavior: 'smooth' });
        }

        function validateStep(idx) {
            var step = steps[idx];
            if (!step) return true;
            // service selection
            if (idx === 0) {
                var svc = root.querySelector('input[name="service"]:checked');
                if (!svc) { alert(root.getAttribute('data-msg-service') || 'Please choose a service.'); return false; }
            }
            if (idx === 2) {
                var required = step.querySelectorAll('[required]');
                for (var i = 0; i < required.length; i++) {
                    if (!required[i].value.trim()) { required[i].focus(); required[i].reportValidity && required[i].reportValidity(); return false; }
                }
            }
            return true;
        }

        root.querySelectorAll('[data-next]').forEach(function (btn) {
            btn.addEventListener('click', function () { if (validateStep(current)) show(Math.min(current + 1, steps.length - 1)); });
        });
        root.querySelectorAll('[data-prev]').forEach(function (btn) {
            btn.addEventListener('click', function () { show(Math.max(current - 1, 0)); });
        });

        // Service option selection
        root.querySelectorAll('.service-option').forEach(function (opt) {
            opt.addEventListener('click', function () {
                root.querySelectorAll('.service-option').forEach(function (o) { o.classList.remove('is-selected'); });
                opt.classList.add('is-selected');
                var input = opt.querySelector('input');
                if (input) input.checked = true;
            });
        });

        // Time slot selection
        root.querySelectorAll('.time-slot:not(.disabled)').forEach(function (slot) {
            slot.addEventListener('click', function () {
                root.querySelectorAll('.time-slot').forEach(function (s) { s.classList.remove('is-selected'); });
                slot.classList.add('is-selected');
                var hidden = root.querySelector('#bookingTime');
                if (hidden) hidden.value = slot.getAttribute('data-time');
            });
        });
    }

    /* ---- Donation amount quick-pick ---- */
    document.querySelectorAll('[data-amount]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById('donationAmount');
            if (input) input.value = btn.getAttribute('data-amount');
            document.querySelectorAll('[data-amount]').forEach(function (b) { b.classList.remove('is-selected'); });
            btn.classList.add('is-selected');
        });
    });

    /* ---- Smooth-scroll for in-page anchors ---- */
    document.querySelectorAll('a[href^="#"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var id = a.getAttribute('href');
            if (id.length > 1) {
                var target = document.querySelector(id);
                if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
            }
        });
    });
})();

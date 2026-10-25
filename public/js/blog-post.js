/* Arman Tech — blog article: table of contents and related-products row (vanilla JS) */
(function () {
    'use strict';

    function $(selector, root) { return (root || document).querySelector(selector); }
    function $$(selector, root) { return Array.prototype.slice.call((root || document).querySelectorAll(selector)); }

    var mobileQuery = window.matchMedia('(max-width: 767.98px)');
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function scrollToSection(id) {
        var target = document.getElementById(id);
        if (!target) return;
        target.scrollIntoView({ behavior: reduceMotion.matches ? 'auto' : 'smooth', block: 'start' });
        if (history.replaceState) history.replaceState(null, '', '#' + id);
    }

    /* ------------------------------------------------------------------
     * Floating table of contents (tablet & mobile)
     * ------------------------------------------------------------------ */
    function initTocButton() {
        var fab = $('[data-toc]');
        if (!fab) return;

        var toggle = $('[data-toc-toggle]', fab);
        var panel = $('[data-toc-panel]', fab);
        var backdrop = $('[data-toc-backdrop]', fab);
        var isOpen = false;

        function setOpen(open, returnFocus) {
            isOpen = open;
            fab.classList.toggle('is-open', open);
            panel.hidden = !open;
            backdrop.hidden = !open;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.classList.toggle('has-overlay', open);
            document.body.classList.toggle('is-locked', open && mobileQuery.matches);

            if (open) {
                var first = mobileQuery.matches ? $('[data-toc-close]', panel) : ($('.toc-list__link.is-current', panel) || $('.toc-list__link', panel));
                if (first) first.focus({ preventScroll: true });
            } else if (returnFocus) {
                toggle.focus({ preventScroll: true });
            }
        }

        toggle.addEventListener('click', function () { setOpen(!isOpen, true); });
        backdrop.addEventListener('click', function () { setOpen(false, true); });
        $('[data-toc-close]', panel).addEventListener('click', function () { setOpen(false, true); });

        panel.addEventListener('click', function (e) {
            var link = e.target.closest('[data-toc-link]');
            if (!link) return;
            e.preventDefault();
            setOpen(false, false);
            scrollToSection(link.getAttribute('href').slice(1));
        });

        fab.addEventListener('keydown', function (e) {
            if (!isOpen) return;
            if (e.key === 'Escape') {
                e.preventDefault();
                setOpen(false, true);
                return;
            }
            // Keep Tab inside the open list
            if (e.key === 'Tab') {
                var items = $$('button, a', panel).concat(mobileQuery.matches ? [] : [toggle]);
                var i = items.indexOf(document.activeElement);
                if (e.shiftKey && i <= 0) { e.preventDefault(); items[items.length - 1].focus(); }
                else if (!e.shiftKey && i === items.length - 1) { e.preventDefault(); items[0].focus(); }
            }
        });

        // The button only exists below 1024px; close it when the layout changes.
        window.matchMedia('(min-width: 1024px)').addEventListener('change', function (e) {
            if (e.matches && isOpen) setOpen(false, false);
        });
        mobileQuery.addEventListener('change', function () {
            document.body.classList.toggle('is-locked', isOpen && mobileQuery.matches);
        });
    }

    /* ------------------------------------------------------------------
     * Desktop list: smooth scrolling + highlight the section being read
     * ------------------------------------------------------------------ */
    function initTocSpy() {
        var sections = $$('.post__section');
        var links = $$('[data-toc-link]');
        if (!sections.length || !links.length) return;

        $$('.post-toc [data-toc-link]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                scrollToSection(link.getAttribute('href').slice(1));
            });
        });

        if (!('IntersectionObserver' in window)) return;

        var visible = {};
        function update() {
            var current = null;
            sections.some(function (section) {
                if (visible[section.id]) { current = section.id; return true; }
                return false;
            });
            if (!current) return;
            links.forEach(function (link) {
                var on = link.getAttribute('href') === '#' + current;
                link.classList.toggle('is-current', on);
                if (on) link.setAttribute('aria-current', 'location');
                else link.removeAttribute('aria-current');
            });
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) { visible[entry.target.id] = entry.isIntersecting; });
            update();
        }, { rootMargin: '-15% 0px -55% 0px' });

        sections.forEach(function (section) { observer.observe(section); });
    }

    /* ------------------------------------------------------------------
     * Related products: arrows and dots for the swipeable row (tablet)
     * ------------------------------------------------------------------ */
    function initCarousel() {
        var root = $('[data-carousel]');
        if (!root) return;

        var track = $('[data-carousel-track]', root);
        var nav = $('[data-carousel-nav]', root);
        var dotsWrap = $('[data-carousel-dots]', root);
        var items = $$(':scope > li', track);
        if (!track || !nav || items.length < 2) return;

        var dots = [];

        // RTL: scrollLeft runs from 0 (start) to a negative maximum
        function maxScroll() { return Math.max(0, track.scrollWidth - track.clientWidth); }
        function step() { return items[0].offsetWidth + 16; }
        function pageCount() { return maxScroll() > 2 ? Math.ceil(maxScroll() / step()) + 1 : 1; }
        function currentPage() {
            var max = maxScroll();
            return max ? Math.round(Math.abs(track.scrollLeft) / max * (dots.length - 1)) : 0;
        }

        function go(page) {
            page = Math.max(0, Math.min(dots.length - 1, page));
            var target = dots.length > 1 ? -maxScroll() * page / (dots.length - 1) : 0;
            track.scrollTo({ left: target, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
        }

        function buildDots() {
            var count = pageCount();
            if (count === dots.length) return;
            dotsWrap.textContent = '';
            dots = [];
            for (var i = 0; i < count; i++) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'customers__dot';
                dot.setAttribute('aria-label', 'بخش ' + (i + 1));
                (function (page) { dot.addEventListener('click', function () { go(page); }); })(i);
                dotsWrap.appendChild(dot);
                dots.push(dot);
            }
        }

        function sync() {
            buildDots();
            nav.hidden = dots.length < 2;
            var active = currentPage();
            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === active);
                dot.setAttribute('aria-current', i === active ? 'true' : 'false');
            });
        }

        $('[data-carousel-next]', root).addEventListener('click', function () { go(currentPage() + 1); });
        $('[data-carousel-prev]', root).addEventListener('click', function () { go(currentPage() - 1); });

        var frame = null;
        track.addEventListener('scroll', function () {
            if (frame) return;
            frame = requestAnimationFrame(function () { frame = null; sync(); });
        }, { passive: true });
        window.addEventListener('resize', sync);
        sync();
    }

    initTocButton();
    initTocSpy();
    initCarousel();
})();

/* Arman Tech — UI interactions (vanilla JS, no dependencies) */
(function () {
    'use strict';

    var desktopQuery = window.matchMedia('(min-width: 1024px)');
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');

    function $(selector, root) { return (root || document).querySelector(selector); }
    function $$(selector, root) { return Array.prototype.slice.call((root || document).querySelectorAll(selector)); }

    /* ------------------------------------------------------------------
     * Mega menus (desktop header)
     * ------------------------------------------------------------------ */
    function initMegaMenus() {
        var header = $('[data-header]');
        if (!header) return;

        var backdrop = $('[data-mega-backdrop]');
        var toggles = $$('[data-mega-toggle]', header);
        var current = null;
        var closeTimer = null;
        var openTimer = null;

        function panelFor(key) { return $('[data-mega="' + key + '"]', header); }

        function open(key) {
            clearTimeout(closeTimer);
            if (current === key) return;
            close(true);
            var panel = panelFor(key);
            var toggle = $('[data-mega-toggle="' + key + '"]', header);
            if (!panel || !toggle) return;
            panel.hidden = false;
            toggle.setAttribute('aria-expanded', 'true');
            if (backdrop) backdrop.hidden = false;
            header.classList.add('is-mega-open');
            current = key;
        }

        function close(keepBackdrop) {
            if (!current) return;
            var panel = panelFor(current);
            var toggle = $('[data-mega-toggle="' + current + '"]', header);
            if (panel) panel.hidden = true;
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
            if (backdrop && !keepBackdrop) backdrop.hidden = true;
            header.classList.remove('is-mega-open');
            current = null;
        }

        toggles.forEach(function (toggle) {
            var key = toggle.getAttribute('data-mega-toggle');

            toggle.addEventListener('click', function () {
                if (current === key) { close(); } else { open(key); }
            });

            toggle.addEventListener('mouseenter', function () {
                if (!finePointer.matches || !desktopQuery.matches) return;
                clearTimeout(openTimer);
                openTimer = setTimeout(function () { open(key); }, current ? 0 : 90);
            });

            toggle.addEventListener('mouseleave', function () { clearTimeout(openTimer); });

            toggle.addEventListener('keydown', function (event) {
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    open(key);
                    var first = $('a', panelFor(key));
                    if (first) first.focus();
                }
            });
        });

        // Hovering non-dropdown links closes an open panel.
        $$('.main-nav__link:not([data-mega-toggle])', header).forEach(function (link) {
            link.addEventListener('mouseenter', function () {
                if (finePointer.matches) close();
            });
        });

        header.addEventListener('mouseleave', function () {
            if (!finePointer.matches || !current) return;
            closeTimer = setTimeout(close, 220);
        });
        header.addEventListener('mouseenter', function () { clearTimeout(closeTimer); });

        if (backdrop) backdrop.addEventListener('click', function () { close(); });

        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape' || !current) return;
            var toggle = $('[data-mega-toggle="' + current + '"]', header);
            close();
            if (toggle) toggle.focus();
        });

        document.addEventListener('click', function (event) {
            if (current && !header.contains(event.target)) close();
        });

        // Close when focus leaves the header (keyboard navigation).
        header.addEventListener('focusout', function (event) {
            if (current && event.relatedTarget && !header.contains(event.relatedTarget)) close();
        });

        desktopQuery.addEventListener('change', function () { close(); });
    }

    /* ------------------------------------------------------------------
     * Simple dropdowns (language selector)
     * ------------------------------------------------------------------ */
    function initDropdowns() {
        $$('[data-dropdown]').forEach(function (dropdown) {
            var toggle = $('[data-dropdown-toggle]', dropdown);
            var menu = $('[data-dropdown-menu]', dropdown);
            if (!toggle || !menu) return;

            function set(open) {
                menu.hidden = !open;
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                dropdown.classList.toggle('is-open', open);
            }

            toggle.addEventListener('click', function (event) {
                event.stopPropagation();
                set(menu.hidden);
            });

            document.addEventListener('click', function (event) {
                if (!dropdown.contains(event.target)) set(false);
            });

            dropdown.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !menu.hidden) {
                    set(false);
                    toggle.focus();
                }
            });
        });
    }

    /* ------------------------------------------------------------------
     * Drawer (tablet & mobile navigation)
     * ------------------------------------------------------------------ */
    function initDrawer() {
        var drawer = $('[data-drawer]');
        if (!drawer) return;

        var openers = $$('[data-drawer-open]');
        var panel = $('.drawer__panel', drawer);
        var lastFocus = null;

        function setOpen(open) {
            drawer.classList.toggle('is-open', open);
            drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            document.body.classList.toggle('is-locked', open);
            openers.forEach(function (btn) { btn.setAttribute('aria-expanded', open ? 'true' : 'false'); });

            if (open) {
                lastFocus = document.activeElement;
                var close = $('.drawer__close', drawer);
                setTimeout(function () { if (close) close.focus(); }, 50);
            } else if (lastFocus) {
                lastFocus.focus();
            }
        }

        openers.forEach(function (btn) {
            btn.addEventListener('click', function () { setOpen(true); });
        });

        $$('[data-drawer-close]', drawer).forEach(function (btn) {
            btn.addEventListener('click', function () { setOpen(false); });
        });

        $$('[data-drawer-close-link]', drawer).forEach(function (link) {
            link.addEventListener('click', function () { setOpen(false); });
        });

        document.addEventListener('keydown', function (event) {
            if (!drawer.classList.contains('is-open')) return;

            if (event.key === 'Escape') {
                setOpen(false);
                return;
            }

            // Keep keyboard focus inside the drawer.
            if (event.key === 'Tab' && panel) {
                var focusable = $$('a[href], button:not([disabled])', panel).filter(function (el) {
                    return el.offsetParent !== null;
                });
                if (!focusable.length) return;
                var first = focusable[0];
                var last = focusable[focusable.length - 1];
                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });

        desktopQuery.addEventListener('change', function (event) {
            if (event.matches) setOpen(false);
        });

        // Products: category drill-down
        $$('[data-subnav]', drawer).forEach(function (subnav) {
            var root = $('[data-subnav-root]', subnav);

            $$('[data-subnav-open]', subnav).forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var view = $('[data-subnav-view="' + btn.getAttribute('data-subnav-open') + '"]', subnav);
                    if (!view) return;
                    root.hidden = true;
                    view.hidden = false;
                    var back = $('[data-subnav-back]', view);
                    if (back) back.focus();
                });
            });

            $$('[data-subnav-back]', subnav).forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var view = btn.closest('[data-subnav-view]');
                    view.hidden = true;
                    root.hidden = false;
                    var opener = $('[data-subnav-open="' + view.getAttribute('data-subnav-view') + '"]', subnav);
                    if (opener) opener.focus();
                });
            });
        });
    }

    /* ------------------------------------------------------------------
     * Accordions (drawer menus, footer link groups on small screens)
     * ------------------------------------------------------------------ */
    function initAccordions() {
        var items = $$('[data-accordion]');

        function setState(item, open) {
            var toggle = $('[data-accordion-toggle]', item);
            var panel = $('[data-accordion-panel]', item);
            item.classList.toggle('is-open', open);
            if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            // Footer panels are only collapsed with CSS on small screens, drawer panels use [hidden].
            if (panel && !item.hasAttribute('data-accordion-max')) panel.hidden = !open;

            if (!open) {
                // Reset drill-down menus when their accordion closes.
                $$('[data-subnav-view]', item).forEach(function (view) { view.hidden = true; });
                $$('[data-subnav-root]', item).forEach(function (root) { root.hidden = false; });
            }
        }

        items.forEach(function (item) {
            var toggle = $('[data-accordion-toggle]', item);
            if (!toggle) return;

            toggle.addEventListener('click', function () {
                var max = parseInt(item.getAttribute('data-accordion-max'), 10);
                if (max && window.innerWidth > max) return;

                var willOpen = !item.classList.contains('is-open');
                var group = item.getAttribute('data-accordion-group');

                if (willOpen && group) {
                    items.forEach(function (other) {
                        if (other !== item && other.getAttribute('data-accordion-group') === group) setState(other, false);
                    });
                }

                setState(item, willOpen);
            });
        });
    }

    /* ------------------------------------------------------------------
     * Customers logo slider (infinite, RTL)
     * ------------------------------------------------------------------ */
    function initSliders() {
        $$('[data-slider]').forEach(function (slider) {
            var viewport = $('[data-slider-viewport]', slider);
            var track = $('[data-slider-track]', slider);
            var dotsWrap = $('[data-slider-dots]', slider);
            var originals = $$('[data-slider-item]', track);
            var count = originals.length;
            if (!viewport || !track || count < 2) return;

            // The track is LTR; logos read right-to-left, so the order is reversed and the set is
            // repeated three times. The view always stays inside the middle copy, so it never runs out.
            originals.reverse().forEach(function (item) { track.appendChild(item); });
            var base = $$('[data-slider-item]', track);
            function makeClone(item) {
                var clone = item.cloneNode(true);
                clone.setAttribute('aria-hidden', 'true');
                var img = clone.querySelector('img');
                if (img) img.setAttribute('alt', '');
                return clone;
            }
            var first = base[0];
            base.forEach(function (item) { track.insertBefore(makeClone(item), first); }); // copy before
            base.forEach(function (item) { track.appendChild(makeClone(item)); });          // copy after
            // All copies must be ready when they slide in
            $$('img', track).forEach(function (img) { img.loading = 'eager'; });

            var visible = 1;      // logos shown at once (CSS --visible)
            var slot = 0;         // width of one logo slot in px
            var index = 0;        // leftmost visible slot in the track
            var timer = null;
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var dots = [];

            // Logical position: 0 = first logo at the right edge, increasing with "next".
            function logical() {
                var right = index + visible - 1;
                return (((2 * count - 1 - right) % count) + count) % count;
            }

            function indexFor(pos) {
                // Middle copy: the slot holding logo "pos" at the right edge
                return 2 * count - 1 - pos - (visible - 1);
            }

            function pageCount() { return Math.ceil(count / visible); }

            function buildDots() {
                var pages = pageCount();
                if (dots.length === pages) return;
                dotsWrap.textContent = '';
                dots = [];
                for (var p = 0; p < pages; p++) {
                    var dot = document.createElement('button');
                    dot.type = 'button';
                    dot.className = 'customers__dot';
                    dot.setAttribute('role', 'tab');
                    dot.setAttribute('aria-label', 'صفحه ' + (p + 1));
                    (function (page) {
                        dot.addEventListener('click', function () { goTo(Math.min(page * visible, count - 1)); restart(); });
                    })(p);
                    dotsWrap.appendChild(dot);
                    dots.push(dot);
                }
            }

            function updateDots() {
                var active = Math.min(dots.length - 1, Math.floor(logical() / visible));
                dots.forEach(function (dot, i) {
                    dot.classList.toggle('is-active', i === active);
                    dot.setAttribute('aria-selected', i === active ? 'true' : 'false');
                });
            }

            function apply(animate) {
                track.classList.toggle('is-animating', !!animate && !reduceMotion);
                track.style.transform = 'translateX(' + (-index * slot) + 'px)';
                updateDots();
            }

            // Jump (without animation) to the same logos in the middle copy
            function recenter() {
                var target = indexFor(logical());
                if (target === index) return;
                index = target;
                apply(false);
                void track.offsetWidth; // flush before the next animated move
            }

            function move(delta) {
                recenter();
                index += delta;
                apply(true);
            }

            function goTo(pos) {
                recenter();
                // shortest way round the loop
                var diff = ((pos - logical()) % count + count) % count;
                if (diff > count / 2) diff -= count;
                index -= diff;
                apply(true);
            }

            function next() { move(-1); }
            function prev() { move(1); }

            function measure() {
                var v = parseInt(getComputedStyle(viewport).getPropertyValue('--visible'), 10) || 1;
                visible = Math.max(1, Math.min(v, count));
                slot = viewport.clientWidth / visible;
                viewport.style.setProperty('--slot', slot + 'px');
                var pos = dots.length ? logical() : 0;
                buildDots();
                index = indexFor(pos);
                apply(false);
            }

            track.addEventListener('transitionend', function (e) {
                if (e.target === track) { track.classList.remove('is-animating'); recenter(); }
            });

            function restart() {
                clearInterval(timer);
                if (!reduceMotion) timer = setInterval(next, 3000);
            }

            $('[data-slider-next]', slider).addEventListener('click', function () { next(); restart(); });
            $('[data-slider-prev]', slider).addEventListener('click', function () { prev(); restart(); });

            slider.addEventListener('mouseenter', function () { clearInterval(timer); });
            slider.addEventListener('mouseleave', restart);
            slider.addEventListener('focusin', function () { clearInterval(timer); });
            slider.addEventListener('focusout', function (e) { if (!slider.contains(e.relatedTarget)) restart(); });
            document.addEventListener('visibilitychange', function () { if (document.hidden) clearInterval(timer); else restart(); });

            // Swipe: dragging right shows the next logos (RTL)
            var startX = null;
            viewport.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; clearInterval(timer); }, { passive: true });
            viewport.addEventListener('touchend', function (e) {
                if (startX === null) return;
                var dx = e.changedTouches[0].clientX - startX;
                if (Math.abs(dx) > 30) { if (dx > 0) { next(); } else { prev(); } }
                startX = null;
                restart();
            });

            var resizeFrame = null;
            window.addEventListener('resize', function () {
                cancelAnimationFrame(resizeFrame);
                resizeFrame = requestAnimationFrame(measure);
            });

            measure();
            restart();
        });
    }

    function init() {
        initMegaMenus();
        initDropdowns();
        initDrawer();
        initAccordions();
        initSliders();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

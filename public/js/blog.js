/* Arman Tech — blog archive: live search, category chips and "load more" (vanilla JS) */
(function () {
    'use strict';

    function $(selector, root) { return (root || document).querySelector(selector); }
    function $$(selector, root) { return Array.prototype.slice.call((root || document).querySelectorAll(selector)); }

    var mobileQuery = window.matchMedia('(max-width: 767.98px)');

    // Same rules as App\Support\Blog::normalize()
    function normalize(text) {
        return String(text)
            .replace(/[يى]/g, 'ی')
            .replace(/ك/g, 'ک')
            .replace(/ة/g, 'ه')
            .replace(/[أإ]/g, 'ا')
            .replace(/ؤ/g, 'و')
            .replace(/‌/g, ' ')
            .replace(/[‎‏]/g, '')
            .replace(/[ً-ٰٟ]/g, '')
            .replace(/[^\p{L}\p{N}]+/gu, ' ')
            .trim()
            .toLowerCase();
    }

    function faDigits(n) {
        return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; });
    }

    /* ------------------------------------------------------------------
     * Live search
     * ------------------------------------------------------------------ */
    function initSearch() {
        var root = $('[data-blog-search]');
        if (!root) return;

        var input = $('[data-blog-search-input]', root);
        var closeBtn = $('[data-blog-search-close]', root);
        var panel = $('[data-blog-search-panel]', root);
        var list = $('[data-blog-search-results]', root);
        var empty = $('[data-blog-search-empty]', root);
        var status = $('[data-blog-search-status]', root);
        var backdrop = $('[data-blog-search-backdrop]');

        var index = [];
        try { index = JSON.parse($('[data-blog-search-index]', root).textContent); } catch (e) { return; }
        index.forEach(function (item) { item.key = normalize(item.title + ' ' + item.excerpt + ' ' + item.category); });

        var isOpen = false;
        var timer = null;
        var lastQuery = null;
        var quietFocus = false; // focus moved back by script: don't reopen

        function setOpen(open) {
            isOpen = open;
            root.classList.toggle('is-open', open);
            panel.hidden = !open;
            closeBtn.hidden = !open;
            if (backdrop) backdrop.hidden = !open;
            document.body.classList.toggle('has-overlay', open);
            syncLock();
            if (!open) {
                lastQuery = null;
                status.textContent = '';
            }
        }

        function syncLock() {
            document.body.classList.toggle('is-locked', isOpen && mobileQuery.matches);
        }

        function hitElement(item) {
            var li = document.createElement('li');
            var link = document.createElement('a');
            link.className = 'search-hit';
            link.href = item.href;

            var img = document.createElement('img');
            img.className = 'search-hit__image';
            img.src = item.image;
            img.width = 100;
            img.height = 56;
            img.alt = '';

            var body = document.createElement('span');
            body.className = 'search-hit__body';
            var title = document.createElement('span');
            title.className = 'search-hit__title';
            title.textContent = item.title;
            var excerpt = document.createElement('span');
            excerpt.className = 'search-hit__excerpt';
            excerpt.textContent = item.excerpt;
            body.appendChild(title);
            body.appendChild(excerpt);

            var svgNS = 'http://www.w3.org/2000/svg';
            var arrow = document.createElementNS(svgNS, 'svg');
            arrow.setAttribute('class', 'icon search-hit__arrow');
            arrow.setAttribute('width', '16');
            arrow.setAttribute('height', '16');
            arrow.setAttribute('viewBox', '0 0 24 24');
            arrow.setAttribute('fill', 'currentColor');
            arrow.setAttribute('aria-hidden', 'true');
            var use = document.createElementNS(svgNS, 'use');
            use.setAttribute('href', '#icon-arrow-left');
            arrow.appendChild(use);

            link.appendChild(img);
            link.appendChild(body);
            link.appendChild(arrow);
            li.appendChild(link);
            return li;
        }

        function render() {
            var query = normalize(input.value);
            if (!query) {
                if (isOpen) setOpen(false);
                return;
            }
            if (query === lastQuery && isOpen) return;
            lastQuery = query;

            var terms = query.split(' ');
            var hits = index.filter(function (item) {
                return terms.every(function (term) { return item.key.indexOf(term) !== -1; });
            });

            list.textContent = '';
            hits.forEach(function (item) { list.appendChild(hitElement(item)); });
            list.hidden = hits.length === 0;
            empty.hidden = hits.length > 0;
            status.textContent = hits.length ? faDigits(hits.length) + ' مقاله پیدا شد' : 'برای عبارت موردنظر شما مطلبی پیدا نشد.';
            if (!isOpen) setOpen(true);
            panel.scrollTop = 0;
        }

        function close(focusInput) {
            clearTimeout(timer);
            setOpen(false);
            if (focusInput) {
                quietFocus = true;
                input.focus();
                quietFocus = false;
            }
        }

        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(render, 120);
        });

        input.addEventListener('focus', function () {
            if (!quietFocus && input.value.trim()) render();
        });

        // Clicking back into the field reopens the results
        input.addEventListener('click', function () {
            if (!isOpen && input.value.trim()) render();
        });

        closeBtn.addEventListener('click', function () {
            input.value = '';
            close(true);
        });

        if (backdrop) backdrop.addEventListener('click', function () { close(false); });

        // Arrow keys move between the field and the results; Escape closes.
        root.addEventListener('keydown', function (e) {
            if (!isOpen) return;
            var links = $$('.search-hit', list);
            var current = links.indexOf(document.activeElement);

            if (e.key === 'Escape') {
                e.preventDefault();
                close(true);
            } else if (e.key === 'ArrowDown' && links.length) {
                e.preventDefault();
                links[Math.min(links.length - 1, current + 1)].focus();
            } else if (e.key === 'ArrowUp' && links.length) {
                e.preventDefault();
                if (current <= 0) { quietFocus = true; input.focus(); quietFocus = false; }
                else links[current - 1].focus();
            }
        });

        // Leaving the search with Tab (or clicking elsewhere) closes it on desktop/tablet.
        document.addEventListener('focusin', function (e) {
            if (isOpen && !root.contains(e.target) && !mobileQuery.matches) close(false);
        });

        mobileQuery.addEventListener('change', syncLock);
    }

    /* ------------------------------------------------------------------
     * Category chips and "load more" without full page reloads
     * ------------------------------------------------------------------ */
    function initArchive() {
        var results = $('[data-blog-results]');
        if (!results || !window.fetch || !window.DOMParser) return;

        function fetchDocument(url) {
            return fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
                .then(function (html) { return new DOMParser().parseFromString(html, 'text/html'); });
        }

        function load(url, push) {
            results.classList.add('is-loading');
            var chips = $('.blog-chips', results);
            var chipScroll = chips ? chips.scrollLeft : 0;

            fetchDocument(url)
                .then(function (doc) {
                    var fresh = $('[data-blog-results]', doc);
                    if (!fresh) throw new Error('missing results');
                    results.innerHTML = fresh.innerHTML;
                    results.classList.remove('is-loading');

                    var newChips = $('.blog-chips', results);
                    if (newChips) newChips.scrollLeft = chipScroll;

                    var input = $('[data-blog-search-input]');
                    if (input) input.value = new URL(url, window.location.href).searchParams.get('q') || '';

                    if (push) history.pushState({ blog: true }, '', url);
                    document.title = doc.title;

                    var active = $('.blog-chip.is-active', results);
                    if (active) active.focus({ preventScroll: true });
                    if (results.getBoundingClientRect().top < 0) results.scrollIntoView({ block: 'start' });
                })
                .catch(function () { window.location.href = url; });
        }

        function loadMore(more) {
            more.classList.add('is-loading');
            fetchDocument(more.href)
                .then(function (doc) {
                    var list = $('[data-blog-list]', results);
                    if (!list) throw new Error('missing list');
                    var items = $$('[data-blog-list] > li', doc);
                    var first = null;
                    items.slice(list.children.length).forEach(function (li) {
                        li.classList.add('is-new');
                        list.appendChild(li);
                        if (!first) first = li;
                    });

                    var next = $('[data-blog-more]', doc);
                    if (next) {
                        more.href = next.getAttribute('href');
                        more.classList.remove('is-loading');
                    } else {
                        more.remove();
                    }

                    var link = first && $('a', first);
                    if (link) link.focus({ preventScroll: true });
                })
                .catch(function () { window.location.href = more.href; });
        }

        results.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

            var chip = e.target.closest('[data-blog-chip]');
            if (chip) {
                e.preventDefault();
                if (!chip.classList.contains('is-active')) load(chip.href, true);
                return;
            }

            var more = e.target.closest('[data-blog-more]');
            if (more) {
                e.preventDefault();
                loadMore(more);
            }
        });

        history.replaceState({ blog: true }, '');
        window.addEventListener('popstate', function (e) {
            if (e.state && e.state.blog) load(window.location.href, false);
        });
    }

    initSearch();
    initArchive();
})();

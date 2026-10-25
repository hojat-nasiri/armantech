/**
 * Product category page: description expander, filters (sidebar / full-screen panel),
 * "all brands" logic, filtering without a full reload, and "load more".
 * Works without JS as plain links and a GET form.
 */
(function () {
    'use strict';

    document.documentElement.classList.add('js');

    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
    var desktop = window.matchMedia('(min-width: 1024px)');

    /* Description expander (tablet & mobile) ------------------------------- */
    $$('[data-expandable]').forEach(function (box) {
        var toggle = $('[data-expandable-toggle]', box);
        var body = $('#' + (toggle && toggle.getAttribute('aria-controls')), box);
        if (!toggle || !body) return;

        function measure() {
            if (box.classList.contains('is-expanded')) return;
            box.classList.remove('is-fit');
            box.classList.toggle('is-fit', body.scrollHeight <= body.clientHeight + 1);
        }

        measure();
        window.addEventListener('resize', measure);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(measure);

        toggle.addEventListener('click', function () {
            var open = !box.classList.contains('is-expanded');
            box.classList.toggle('is-expanded', open);
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'بستن توضیحات' : 'نمایش کامل توضیحات');
        });
    });

    var panel = $('[data-filters]');
    var form = $('[data-filters-form]');
    var results = $('[data-catalog-results]');
    if (!panel || !form || !results) return;

    /* "All" option: locks the individual options of its group ------------- */
    $$('[data-filter-group]', form).forEach(function (group) {
        var all = $('[data-filter-all]', group);
        var options = $$('.check__input:not([data-filter-all])', group);

        function sync() {
            options.forEach(function (o) {
                o.disabled = all.checked;
                if (all.checked) o.checked = false;
            });
        }

        all.addEventListener('change', sync);
        options.forEach(function (o) {
            o.addEventListener('change', function () {
                // Nothing picked any more → back to "all".
                if (!options.some(function (x) { return x.checked; })) {
                    all.checked = true;
                    sync();
                }
            });
        });
    });

    /* Fetch a results URL and swap the product list in place --------------- */
    var pending = null;

    function swapResults(url, push) {
        if (pending) pending.abort();
        pending = 'AbortController' in window ? new AbortController() : null;
        results.classList.add('is-loading');

        return fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: pending && pending.signal })
            .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
            .then(function (html) {
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var fresh = $('[data-catalog-results]', doc);
                if (!fresh) throw new Error('no results');
                // Keep the filter toggle (and its state); replace everything after it.
                var toggle = $('[data-filters-open]', results);
                $$(':scope > :not([data-filters-open])', results).forEach(function (n) { n.remove(); });
                $$(':scope > :not([data-filters-open])', fresh).forEach(function (n) { results.appendChild(n); });
                if (toggle) results.insertBefore(toggle, results.firstChild);
                bindLoadMore();
                if (push) {
                    if (!history.state) history.replaceState({ catalog: true }, '');
                    history.pushState({ catalog: true }, '', url);
                }
            })
            .catch(function (e) {
                if (e && e.name === 'AbortError') return;
                window.location.href = url;
            })
            .finally(function () { results.classList.remove('is-loading'); });
    }

    function formUrl() {
        var params = new URLSearchParams(new FormData(form));
        return form.action.split('?')[0] + '?' + params.toString();
    }

    // Desktop: apply as soon as a box changes.
    form.addEventListener('change', function () {
        if (desktop.matches) swapResults(formUrl(), true);
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        swapResults(formUrl(), true).then(function () {
            closePanel();
            results.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Back/forward through filter states: reload so the form and the list agree.
    window.addEventListener('popstate', function (e) {
        if (e.state && e.state.catalog) window.location.reload();
    });

    /* Load more ------------------------------------------------------------ */
    // Page 1 arrives "collapsed": CSS shows only the rows the design draws for the current
    // breakpoint. The first click reveals the rest of the page; later clicks fetch the next page.
    function hiddenItems(list) {
        return $$(':scope > li', list).filter(function (li) { return li.offsetParent === null; });
    }

    function syncMore() {
        var more = $('[data-load-more]', results);
        var list = $('[data-product-list]', results);
        if (!more || !list) return;
        var canReveal = list.hasAttribute('data-collapsed') && hiddenItems(list).length > 0;
        more.hidden = !canReveal && !more.dataset.next;
    }

    function bindLoadMore() {
        var more = $('[data-load-more]', results);
        syncMore();
        if (!more || more.dataset.bound) return;
        more.dataset.bound = '1';

        more.addEventListener('click', function (e) {
            e.preventDefault();
            var list = $('[data-product-list]', results);
            if (!list) return;

            if (list.hasAttribute('data-collapsed')) {
                var revealed = hiddenItems(list);
                list.removeAttribute('data-collapsed');
                revealed.forEach(function (li) { li.classList.add('is-new'); });
                if (!more.dataset.next) more.remove();
                var firstLink = revealed[0] && $('a', revealed[0]);
                if (firstLink) firstLink.focus({ preventScroll: true });
                return;
            }

            if (!more.dataset.next) { more.remove(); return; }
            more.classList.add('is-loading');

            fetch(more.dataset.next, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
                .then(function (html) {
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var items = $$('[data-product-list] > li', doc);
                    var have = list.children.length;
                    var first = null;
                    items.slice(have).forEach(function (li) {
                        li.classList.add('is-new');
                        list.appendChild(li);
                        if (!first) first = li;
                    });
                    var next = $('[data-load-more]', doc);
                    if (next && next.dataset.next) {
                        more.dataset.next = next.dataset.next;
                        more.href = next.getAttribute('href');
                        more.classList.remove('is-loading');
                    } else {
                        more.remove();
                    }
                    var link = first && $('a', first);
                    if (link) link.focus({ preventScroll: true });
                })
                .catch(function () { window.location.href = more.href; });
        });
    }

    bindLoadMore();
    window.addEventListener('resize', syncMore);

    /* Filter panel (tablet & mobile) --------------------------------------- */
    var openBtn = $('[data-filters-open]');
    var lastFocus = null;

    function openPanel() {
        lastFocus = document.activeElement;
        panel.classList.add('is-open');
        panel.setAttribute('role', 'dialog');
        panel.setAttribute('aria-modal', 'true');
        document.body.classList.add('is-locked', 'filters-open');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
        var back = $('[data-filters-close]', panel);
        if (back) back.focus();
    }

    function closePanel() {
        if (!panel.classList.contains('is-open')) return;
        panel.classList.remove('is-open');
        panel.removeAttribute('role');
        panel.removeAttribute('aria-modal');
        document.body.classList.remove('is-locked', 'filters-open');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-filters-open]')) { openPanel(); }
        else if (e.target.closest('[data-filters-close]')) { closePanel(); }
    });

    document.addEventListener('keydown', function (e) {
        if (!panel.classList.contains('is-open')) return;
        if (e.key === 'Escape') { closePanel(); return; }
        if (e.key !== 'Tab') return;
        var focusables = $$('button, input:not(:disabled), a[href]', panel).filter(function (el) { return el.offsetParent !== null; });
        if (!focusables.length) return;
        var first = focusables[0];
        var last = focusables[focusables.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });

    // Leaving the tablet/mobile layout closes the panel.
    var onChange = function () { if (desktop.matches) closePanel(); };
    if (desktop.addEventListener) desktop.addEventListener('change', onChange); else desktop.addListener(onChange);
})();

/**
 * Consultation request page: product listbox (built from the native <select>),
 * clearing error states while typing, and a double-submit guard.
 */
(function () {
    'use strict';

    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    /* Product listbox ---------------------------------------------------------- */
    $$('[data-select]').forEach(function (field, n) {
        var select = $('select', field);
        var label = $('.field__label', field);
        if (!select) return;

        var uid = 'req-select-' + n;
        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'field__trigger';
        trigger.id = uid + '-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-controls', uid + '-listbox');
        trigger.setAttribute('aria-labelledby', label.id + ' ' + uid + '-value');
        if (select.getAttribute('aria-describedby')) trigger.setAttribute('aria-describedby', select.getAttribute('aria-describedby'));
        if (select.getAttribute('aria-invalid')) trigger.setAttribute('aria-invalid', 'true');

        var valueEl = document.createElement('span');
        valueEl.className = 'field__value';
        valueEl.id = uid + '-value';
        trigger.appendChild(valueEl);

        var panel = document.createElement('div');
        panel.className = 'field__panel';
        panel.id = uid + '-listbox';
        panel.setAttribute('role', 'listbox');
        panel.setAttribute('aria-labelledby', label.id);
        panel.tabIndex = -1;
        panel.hidden = true;

        var iconTpl = $('template[data-option-icon]', field);
        var checkSvg = iconTpl ? iconTpl.innerHTML.trim() : '';

        var options = [];
        $$('optgroup', select).forEach(function (group, g) {
            var box = document.createElement('div');
            box.className = 'field__group';
            box.setAttribute('role', 'group');
            var title = document.createElement('p');
            title.className = 'field__group-title';
            title.id = uid + '-g' + g;
            title.textContent = group.label;
            box.setAttribute('aria-labelledby', title.id);
            box.appendChild(title);

            $$('option', group).forEach(function (opt, i) {
                var el = document.createElement('div');
                el.className = 'field__option';
                el.id = uid + '-o' + g + '-' + i;
                el.setAttribute('role', 'option');
                el.dataset.value = opt.value;
                el.innerHTML = '<span></span>' + checkSvg;
                el.firstChild.textContent = opt.textContent;
                box.appendChild(el);
                options.push(el);
            });
            panel.appendChild(box);
        });

        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');
        label.htmlFor = trigger.id;
        field.insertBefore(trigger, select.nextSibling);
        field.appendChild(panel);

        var active = -1;

        var sync = function () {
            var opt = select.options[select.selectedIndex];
            var has = !!select.value;
            valueEl.textContent = has ? opt.textContent : '';
            field.classList.toggle('is-filled', has);
            options.forEach(function (o) { o.setAttribute('aria-selected', String(o.dataset.value === select.value)); });
        };

        var setActive = function (i) {
            options.forEach(function (o) { o.classList.remove('is-active'); });
            active = Math.max(0, Math.min(options.length - 1, i));
            var o = options[active];
            if (!o) return;
            o.classList.add('is-active');
            panel.setAttribute('aria-activedescendant', o.id);
            var top = o.offsetTop, bottom = top + o.offsetHeight;
            if (top < panel.scrollTop + 16) panel.scrollTop = top - 40;
            else if (bottom > panel.scrollTop + panel.clientHeight - 16) panel.scrollTop = bottom - panel.clientHeight + 16;
        };

        var open = function () {
            if (!panel.hidden) return;
            delete panel.dataset.kbd;
            panel.hidden = false;
            field.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            var current = options.findIndex(function (o) { return o.dataset.value === select.value; });
            setActive(current >= 0 ? current : 0);
            panel.focus({ preventScroll: true });
        };

        var close = function (focusTrigger) {
            if (panel.hidden) return;
            panel.hidden = true;
            field.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            panel.removeAttribute('aria-activedescendant');
            if (focusTrigger) trigger.focus({ preventScroll: true });
        };

        var choose = function (o) {
            select.value = o.dataset.value;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            sync();
            close(true);
        };

        trigger.addEventListener('click', function () { if (panel.hidden) open(); else close(true); });
        trigger.addEventListener('keydown', function (e) {
            if (['ArrowDown', 'ArrowUp', 'Enter', ' '].indexOf(e.key) !== -1) { e.preventDefault(); open(); panel.dataset.kbd = '1'; }
        });

        panel.addEventListener('keydown', function (e) {
            panel.dataset.kbd = '1';
            switch (e.key) {
                case 'ArrowDown': e.preventDefault(); setActive(active + 1); break;
                case 'ArrowUp': e.preventDefault(); setActive(active - 1); break;
                case 'Home': e.preventDefault(); setActive(0); break;
                case 'End': e.preventDefault(); setActive(options.length - 1); break;
                case 'Enter':
                case ' ': e.preventDefault(); if (options[active]) choose(options[active]); break;
                case 'Escape': e.preventDefault(); close(true); break;
                case 'Tab': close(false); break;
                default:
                    // Type-ahead on the first letter
                    if (e.key.length === 1) {
                        var k = e.key.toLowerCase();
                        var start = active + 1;
                        for (var j = 0; j < options.length; j++) {
                            var idx = (start + j) % options.length;
                            if (options[idx].textContent.trim().toLowerCase().indexOf(k) === 0) { setActive(idx); break; }
                        }
                    }
            }
        });

        panel.addEventListener('mousemove', function (e) {
            delete panel.dataset.kbd;
            var o = e.target.closest('.field__option');
            if (o) setActive(options.indexOf(o));
        });
        panel.addEventListener('click', function (e) {
            var o = e.target.closest('.field__option');
            if (o) choose(o);
        });

        document.addEventListener('pointerdown', function (e) {
            if (!field.contains(e.target)) close(false);
        });
        panel.addEventListener('focusout', function (e) {
            if (!field.contains(e.relatedTarget)) close(false);
        });

        sync();
    });

    /* Form: clear errors while editing, guard against double submit ------------ */
    var form = $('[data-request-form]');
    if (form) {
        var clear = function (e) {
            var wrap = e.target.closest('.req-field');
            if (!wrap) return;
            $$('.is-invalid', wrap).forEach(function (el) { el.classList.remove('is-invalid'); });
            $$('[aria-invalid]', wrap).forEach(function (el) { el.removeAttribute('aria-invalid'); });
            var msg = $('.field__error', wrap);
            if (msg) msg.remove();
            // All fixed: drop the summary message too.
            if (!$('.field__error', form)) {
                var summary = $('.req-alert--error');
                if (summary) summary.remove();
            }
        };
        form.addEventListener('input', clear);
        form.addEventListener('change', clear);

        form.addEventListener('submit', function () {
            var btn = $('[type="submit"]', form);
            if (btn) window.setTimeout(function () { btn.disabled = true; }, 0);
        });

        // After a failed submit, focus the first invalid control.
        var firstInvalid = $('[aria-invalid="true"]:not([aria-hidden="true"])', form) || $('.req-type.is-invalid input', form);
        if (firstInvalid) firstInvalid.focus({ preventScroll: false });
    }
})();

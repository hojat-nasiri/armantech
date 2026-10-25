/**
 * Product detail page: image gallery, thumbnail carousel, sticky section tabs (scroll spy)
 * and the quick selection guide.
 */
(function () {
    'use strict';

    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Gallery ---------------------------------------------------------------- */
    var gallery = $('[data-gallery]');
    if (gallery) {
        var main = $('[data-gallery-main]', gallery);
        var play = $('[data-gallery-play]', gallery);
        var items = $$('[data-gallery-item]', gallery);
        var figure = main.parentNode;

        var select = function (btn) {
            items.forEach(function (b) {
                var on = b === btn;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', String(on));
            });

            var oldVideo = $('video', figure);
            if (oldVideo) oldVideo.remove();

            if (main.getAttribute('src') !== btn.dataset.src) {
                main.classList.add('is-swapping');
                var img = new Image();
                img.onload = img.onerror = function () {
                    main.src = btn.dataset.src;
                    main.alt = btn.dataset.alt || '';
                    main.classList.remove('is-swapping');
                };
                img.src = btn.dataset.src;
            }

            var isVideo = btn.hasAttribute('data-video');
            var src = btn.getAttribute('data-video');
            play.hidden = !isVideo;

            // When a video URL is provided the main view plays it inline.
            if (isVideo && src) {
                play.style.pointerEvents = 'auto';
                play.style.cursor = 'pointer';
                play.onclick = function () {
                    var video = document.createElement('video');
                    video.src = src;
                    video.controls = true;
                    video.autoplay = true;
                    video.playsInline = true;
                    figure.appendChild(video);
                    play.hidden = true;
                };
            } else {
                play.onclick = null;
                play.style.pointerEvents = '';
            }

            btn.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: reduceMotion ? 'auto' : 'smooth' });
        };

        items.forEach(function (btn) {
            btn.addEventListener('click', function () { select(btn); });
        });

        // Thumbnail carousel arrows (tablet & mobile)
        var track = $('[data-thumbs-track]', gallery);
        var prev = $('[data-thumbs-prev]', gallery);
        var next = $('[data-thumbs-next]', gallery);
        var step = function () {
            var li = track.querySelector('li');
            return li ? li.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 16) : 100;
        };
        var updateArrows = function () {
            // RTL: scrollLeft is 0 at the start (right) and negative towards the end (left).
            var max = track.scrollWidth - track.clientWidth;
            var pos = Math.abs(track.scrollLeft);
            prev.disabled = pos >= max - 2;
            next.disabled = pos <= 2;
        };
        // As drawn in the design: the right-hand arrow (›, first in RTL) moves along the strip,
        // the left-hand arrow (‹) moves back towards the first image.
        prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: reduceMotion ? 'auto' : 'smooth' }); });
        next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: reduceMotion ? 'auto' : 'smooth' }); });
        track.addEventListener('scroll', function () { window.requestAnimationFrame(updateArrows); }, { passive: true });
        window.addEventListener('resize', updateArrows);

        // Start with the selected thumbnail visible at the left edge of the strip (as in the design).
        var active = $('.pd-thumb.is-active', gallery);
        if (active && track.scrollWidth > track.clientWidth) {
            var a = active.getBoundingClientRect();
            var t = track.getBoundingClientRect();
            track.style.scrollBehavior = 'auto';
            track.scrollLeft += Math.round(a.left - t.left);
            track.style.scrollBehavior = '';
        }
        updateArrows();
    }

    /* Section tabs + scroll spy ------------------------------------------------ */
    var tabs = $('[data-tabs]');
    if (tabs) {
        var links = $$('[data-tab]', tabs);
        var sections = links.map(function (a) { return document.getElementById(a.dataset.tab); }).filter(Boolean);
        var current = null;

        var activate = function (id) {
            if (id === current) return;
            current = id;
            links.forEach(function (a) {
                var on = a.dataset.tab === id;
                a.classList.toggle('is-active', on);
                if (on) {
                    a.setAttribute('aria-current', 'true');
                    // keep the active tab visible when the bar scrolls sideways (mobile)
                    var list = a.closest('ul');
                    if (list && list.scrollWidth > list.clientWidth) {
                        list.scrollTo({ left: a.parentNode.offsetLeft - list.clientWidth / 2 + a.parentNode.offsetWidth / 2, behavior: reduceMotion ? 'auto' : 'smooth' });
                    }
                } else {
                    a.removeAttribute('aria-current');
                }
            });
        };

        var spy = function () {
            var offset = tabs.getBoundingClientRect().bottom + 24;
            var id = sections[0] && sections[0].id;
            sections.forEach(function (s) {
                if (s.getBoundingClientRect().top - offset <= 0) id = s.id;
            });
            // At the very bottom, the last section wins.
            if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) {
                var last = sections[sections.length - 1];
                if (last && last.getBoundingClientRect().top < window.innerHeight) id = last.id;
            }
            activate(id);
        };

        var ticking = false;
        window.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(function () { spy(); ticking = false; });
        }, { passive: true });
        window.addEventListener('resize', spy);

        links.forEach(function (a) {
            a.addEventListener('click', function (e) {
                var target = document.getElementById(a.dataset.tab);
                if (!target) return;
                e.preventDefault();
                activate(a.dataset.tab);
                target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
                history.replaceState(null, '', '#' + a.dataset.tab);
            });
        });

        spy();
    }

    /* Quick selection guide ---------------------------------------------------- */
    var guide = $('[data-guide]');
    if (guide) {
        var selectEl = $('[data-guide-select]', guide);
        var valueEl = $('[data-guide-value]', guide);
        var result = $('[data-guide-result]', guide);

        var slug = function (model) { return 'model-' + model.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); };

        var update = function () {
            var option = selectEl.options[selectEl.selectedIndex];
            valueEl.textContent = option.textContent;
            result.href = '#' + slug(option.value);
            result.querySelector('bdi').textContent = option.value;
        };

        var output = $('[data-guide-output]', guide);
        selectEl.addEventListener('change', function () {
            update();
            output.hidden = false; // the suggestion appears once a need is picked
        });

        result.addEventListener('click', function (e) {
            var card = document.getElementById(result.getAttribute('href').slice(1));
            if (!card) return;
            e.preventDefault();
            card.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
            $$('.pd-model.is-highlighted').forEach(function (c) { c.classList.remove('is-highlighted'); });
            card.classList.add('is-highlighted');
            window.setTimeout(function () { card.classList.remove('is-highlighted'); }, 2600);
        });

        update();
    }
})();

(function () {
    'use strict';
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

    // Mobile menu
    var burger = $('.gv-burger'), nav = $('#gv-nav');
    if (burger && nav) burger.addEventListener('click', function () {
        var open = nav.classList.toggle('is-open');
        burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    // Hero slider
    var slides = $$('.gv-hero__slide'), dots = $('.gv-hero__dots'), cur = 0, timer;
    function show(i) {
        if (!slides.length) return;
        cur = (i + slides.length) % slides.length;
        slides.forEach(function (s, k) { s.classList.toggle('is-on', k === cur); });
        $$('button', dots).forEach(function (d, k) { d.classList.toggle('is-on', k === cur); });
    }
    function auto() { clearInterval(timer); timer = setInterval(function () { show(cur + 1); }, 6000); }
    if (slides.length > 1 && dots) {
        slides.forEach(function (_, k) {
            var b = document.createElement('button');
            b.type = 'button';
            b.setAttribute('aria-label', 'Slide ' + (k + 1));
            b.addEventListener('click', function () { show(k); auto(); });
            dots.appendChild(b);
        });
        show(0); auto();
    }

    // Home tabs
    $$('.gv-tabs button').forEach(function (b) {
        b.addEventListener('click', function () {
            $$('.gv-tabs button').forEach(function (x) { x.classList.toggle('is-on', x === b); });
            $$('.gv-tabpane').forEach(function (p) { p.hidden = p.getAttribute('data-pane') !== b.getAttribute('data-tab'); });
        });
    });

    // Projects filter
    var filter = $('.gv-filter');
    if (filter) {
        var hp = new URLSearchParams(location.hash.slice(1));
        var state = { status: filter.dataset.status || '', ptype: filter.dataset.cat || hp.get('ptype') || '', city: hp.get('city') || '' };
        var titles = { ongoing: 'Ongoing projects', completed: 'Completed projects', upcoming: 'Upcoming projects' };
        var cats = { residential: 'Residential', commercial: 'Commercial', land: 'Plots & Land', estate: 'Estate & Resort' };
        var apply = function () {
            var n = 0;
            $$('.gv-grid--all .gv-card').forEach(function (c) {
                var ok = (!state.status || c.dataset.status === state.status) && (!state.ptype || c.dataset.cat === state.ptype) && (!state.city || c.dataset.city === state.city);
                c.hidden = !ok;
                if (ok) n++;
            });
            $$('.gv-filter__chips button').forEach(function (b) { b.classList.toggle('is-on', b.dataset.v === state.status); });
            $$('.gv-filter select').forEach(function (s) { s.value = state[s.dataset.group] || ''; });
            var c = $('.js-count'); if (c) c.textContent = n;
            var e = $('.gv-empty'); if (e) e.hidden = n > 0;
            var t = $('.js-ptitle'); if (t) t.textContent = titles[state.status] || cats[state.ptype] || 'All projects';
            // Links use /projects/ongoing/#city=... – the server blocks any link with a ?
            var q = new URLSearchParams();
            if (state.ptype) q.set('ptype', state.ptype);
            if (state.city) q.set('city', state.city);
            history.replaceState(null, '', filter.dataset.base + (state.status ? state.status + '/' : '') + (q.toString() ? '#' + q : ''));
        };
        $$('.gv-filter__chips button').forEach(function (b) {
            b.addEventListener('click', function () { state.status = b.dataset.v; apply(); });
        });
        $$('.gv-filter select').forEach(function (s) {
            s.addEventListener('change', function () { state[s.dataset.group] = s.value; apply(); });
        });
        apply();
    }

    // Gallery
    var gmain = $('.js-gmain');
    $$('.gv-gallery__thumbs button').forEach(function (b) {
        b.addEventListener('click', function () {
            if (gmain) gmain.src = b.dataset.full;
            $$('.gv-gallery__thumbs button').forEach(function (x) { x.classList.toggle('is-on', x === b); });
        });
    });

    // Enquiry popup
    var modal = $('#gv-modal');
    function openModal(project) {
        if (!modal) return;
        var sel = $('select[name=gv_project]', modal);
        if (sel && typeof project === 'string') {
            sel.value = project;
            if (sel.value !== project) sel.value = '';
        }
        modal.hidden = false;
        document.body.classList.add('gv-noscroll');
        var f = $('input[name=gv_name]', modal); if (f) setTimeout(function () { f.focus(); }, 50);
    }
    function closeModal() { if (modal) { modal.hidden = true; document.body.classList.remove('gv-noscroll'); } }
    $$('.js-enquire').forEach(function (a) {
        a.addEventListener('click', function (e) {
            // On a project page the form is already on screen: scroll to it.
            var inline = $('#enquire');
            if (inline && !a.hasAttribute('data-project') && a.closest('.gv-sticky, .gv-header') && document.querySelector('.gv-pside')) {
                e.preventDefault(); inline.scrollIntoView({ behavior: 'smooth' }); return;
            }
            e.preventDefault();
            openModal(a.getAttribute('data-project'));
        });
    });
    if (modal) {
        modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
        $('.gv-modal__x', modal).addEventListener('click', closeModal);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
    }
    // After sending: if this page has no inline form, show the result in the popup.
    var res = /^#enquiry-(sent|error)$/.exec(location.hash);
    if (res) {
        var box = $('#enquire') || (modal && $('.gv-form', modal));
        if (!$('#enquire')) openModal();
        if (box) {
            var m = $(res[1] === 'sent' ? '.gv-form__ok' : '.gv-form__err', box);
            if (m) m.hidden = false;
            box.scrollIntoView({ block: 'center' });
        }
        history.replaceState(null, '', location.pathname);
    }

    // Home search: go to /projects/<status>/#ptype=..&city=..
    var search = $('.js-search');
    if (search) search.addEventListener('submit', function (e) {
        e.preventDefault();
        var f = new FormData(search), q = new URLSearchParams();
        if (f.get('ptype')) q.set('ptype', f.get('ptype'));
        if (f.get('city')) q.set('city', f.get('city'));
        location.href = search.dataset.base + (f.get('status') ? f.get('status') + '/' : '') + (q.toString() ? '#' + q : '');
    });

    // Stop double submits
    $$('.gv-form').forEach(function (f) {
        f.addEventListener('submit', function () {
            var b = $('button[type=submit]', f);
            if (b) { b.disabled = true; b.textContent = 'Sending...'; }
        });
    });
})();

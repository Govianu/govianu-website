(function () {
    'use strict';
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
    var on = function (el, ev, fn) { if (el) el.addEventListener(ev, fn); };
    var body = document.body;

    /* Header shrinks on scroll */
    var header = $('.gv-header');
    var onScroll = function () { if (header) header.classList.toggle('is-small', window.scrollY > 40); };
    window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

    /* Call-us dropdown */
    var call = $('.gv-callus');
    on($('.gv-callus__toggle'), 'click', function (e) {
        e.stopPropagation();
        var open = call.classList.toggle('is-open');
        this.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) { if (call && !call.contains(e.target)) call.classList.remove('is-open'); });

    /* Drawer menu */
    var drawer = $('#gv-drawer');
    function drawerOpen(v) { if (!drawer) return; drawer.hidden = !v; body.classList.toggle('gv-noscroll', v); }
    $$('.js-drawer-open').forEach(function (b) { on(b, 'click', function () { drawerOpen(true); }); });
    $$('.js-drawer-close').forEach(function (b) { on(b, 'click', function () { drawerOpen(false); }); });
    on(drawer, 'click', function (e) { if (e.target === drawer) drawerOpen(false); });
    $$('#gv-drawer a').forEach(function (a) { on(a, 'click', function () { if (a.getAttribute('href').charAt(0) === '#') drawerOpen(false); }); });

    /* Search overlay */
    var search = $('#gv-search'), sInput = $('.js-search-input'), sRes = $('.js-search-results'), sIdx = -1;
    var esc = function (t) { var d = document.createElement('div'); d.textContent = t; return d.innerHTML; };
    function searchOpen(v) {
        if (!search) return;
        search.hidden = !v; body.classList.toggle('gv-noscroll', v);
        if (v) { sInput.value = ''; renderSearch(''); setTimeout(function () { sInput.focus(); }, 30); }
    }
    function renderSearch(q) {
        var list = window.GV_PROJECTS || [];
        q = q.trim().toLowerCase();
        var words = q.split(/\s+/).filter(Boolean);
        var hits = list.filter(function (p) {
            var hay = (p.n + ' ' + p.a + ' ' + p.s).toLowerCase();
            return words.every(function (w) { return hay.indexOf(w) > -1; });
        }).slice(0, q ? 12 : 6);
        sIdx = -1;
        sRes.innerHTML = hits.length ? hits.map(function (p) {
            return '<a href="' + esc(p.u) + '">' + (p.i ? '<img src="' + esc(p.i) + '" alt="">' : '<span class="ph"></span>') +
                '<span><b>' + esc(p.n) + '</b><small>' + esc(p.a) + '</small></span><em>' + esc(p.s) + '</em></a>';
        }).join('') : '<p class="gv-search__empty">No project found. Try an area like "Yelahanka" or call us.</p>';
    }
    $$('.js-search-open').forEach(function (b) { on(b, 'click', function () { searchOpen(true); }); });
    // Voice search (Chrome / Edge / Android): speak a project or area name.
    var SR = window.SpeechRecognition || window.webkitSpeechRecognition, voice = $('.js-voice');
    if (SR && voice) {
        voice.hidden = false;
        on(voice, 'click', function () {
            var r = new SR();
            r.lang = 'en-IN'; r.interimResults = false; r.maxAlternatives = 1;
            voice.classList.add('is-listening');
            r.onresult = function (e) { var t = e.results[0][0].transcript; searchOpen(true); sInput.value = t; renderSearch(t); };
            r.onend = r.onerror = function () { voice.classList.remove('is-listening'); };
            r.start();
        });
    }
    on($('.js-search-close'), 'click', function () { searchOpen(false); });
    on(search, 'click', function (e) { if (e.target === search) searchOpen(false); });
    on(sInput, 'input', function () { renderSearch(sInput.value); });
    on(sInput, 'keydown', function (e) {
        var items = $$('a', sRes);
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            sIdx = Math.max(0, Math.min(items.length - 1, sIdx + (e.key === 'ArrowDown' ? 1 : -1)));
            items.forEach(function (a, i) { a.classList.toggle('is-on', i === sIdx); });
        } else if (e.key === 'Enter' && items.length) {
            location.href = items[Math.max(0, sIdx)].href;
        }
    });

    /* Hero slider: slides right-to-left forever, like a carousel that never stops */
    var heroEl = $('.gv-hero'), track = $('.gv-hero__track'), slides = $$('.gv-hero__slide'), n = slides.length, cur = 0, timer, dots = $('.gv-hero__nav'), HERO_MS = 6000;
    if (heroEl && track && n > 1) {
        var clone = slides[0].cloneNode(true);
        clone.classList.remove('is-on'); clone.setAttribute('aria-hidden', 'true');
        $$('a,button', clone).forEach(function (a) { a.tabIndex = -1; });
        track.appendChild(clone);
        var all = $$('.gv-hero__slide', track);
        var setOn = function (i) {
            all.forEach(function (s, k) { s.classList.toggle('is-on', k === i); });
            $$('button', dots).forEach(function (d, k) { d.classList.toggle('is-on', k === i % n); });
        };
        var move = function (i) { cur = i; track.style.transform = 'translateX(' + (-100 * i) + '%)'; setOn(i); };
        var jump = function (i) { heroEl.classList.add('no-anim'); move(i); void heroEl.offsetWidth; heroEl.classList.remove('no-anim'); };
        var go = function (i) {
            if (cur >= n) jump(0);
            if (i < 0) { jump(n); void track.offsetWidth; i = n - 1; }
            move(i);
        };
        var next = function () { go(cur >= n ? 1 : cur + 1); };
        var auto = function () { clearInterval(timer); timer = setInterval(next, HERO_MS); };
        on(track, 'transitionend', function (e) { if (e.target === track && cur === n) jump(0); });
        slides.forEach(function (_, k) {
            var b = document.createElement('button');
            b.type = 'button'; b.setAttribute('aria-label', 'Slide ' + (k + 1));
            on(b, 'click', function () { go(k); auto(); });
            if (dots) dots.appendChild(b);
        });
        on($('.js-hero-prev'), 'click', function () { go((cur >= n ? 0 : cur) - 1); auto(); });
        on($('.js-hero-next'), 'click', function () { next(); auto(); });
        on(document, 'visibilitychange', function () { if (document.hidden) clearInterval(timer); else { if (cur >= n) jump(0); auto(); } });
        var sx = null;
        on(heroEl, 'touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
        on(heroEl, 'touchend', function (e) {
            if (sx === null) return;
            var dx = e.changedTouches[0].clientX - sx; sx = null;
            if (Math.abs(dx) > 50) { if (dx < 0) next(); else go((cur >= n ? 0 : cur) - 1); auto(); }
        });
        setOn(0); auto();
    }

    /* Project finder: city tabs + filters + load more */
    var finder = $('.gv-finder');
    if (finder) {
        var PAGE = 9, shown = PAGE;
        var hp = new URLSearchParams(location.hash.replace(/^#/, ''));
        var st = {
            city: hp.get('city') || finder.dataset.city || '',
            cat: hp.get('ptype') || finder.dataset.cat || '',
            status: hp.get('status') || finder.dataset.status || '',
            hand: hp.get('hand') || '', bhk: hp.get('bhk') || '', price: hp.get('price') || '', avail: hp.get('avail') === '1',
            q: hp.get('q') || ''
        };
        var fq = $('.js-fq', finder);
        if (fq) fq.value = st.q;
        var cards = $$('.js-fgrid .gv-card', finder);
        var match = function (c) {
            if (st.city && c.dataset.city !== st.city) return false;
            if (st.cat && c.dataset.cat !== st.cat) return false;
            if (st.status && c.dataset.status !== st.status) return false;
            if (st.hand && c.dataset.hand !== st.hand) return false;
            if (st.bhk && c.dataset.bhk.split('|').indexOf(st.bhk) < 0) return false;
            if (st.avail && c.dataset.avail !== '1') return false;
            if (st.q) {
                var hay = c.dataset.q || '', words = st.q.toLowerCase().replace(/bhk/g, ' bhk').split(/\s+/).filter(Boolean);
                for (var w = 0; w < words.length; w++) if (hay.replace(/\s+/g, ' ').indexOf(words[w]) < 0 && hay.replace(/\s+/g, '').indexOf(words[w]) < 0) return false;
            }
            if (st.price) {
                var r = st.price.split('-'), lo = +r[0], hi = +r[1], a = +c.dataset.pmin, b = +c.dataset.pmax || a;
                if (!a || b < lo || a > hi) return false;
            }
            return true;
        };
        var apply = function (keepPage) {
            if (!keepPage) shown = PAGE;
            var n = 0;
            cards.forEach(function (c) {
                var ok = match(c);
                if (ok) n++;
                var showIt = ok && n <= shown;
                if (c.hidden === showIt) { c.hidden = !showIt; if (showIt) { c.style.animation = 'none'; void c.offsetWidth; c.style.animation = ''; } }
            });
            $$('.gv-citytabs button', finder).forEach(function (b) { b.classList.toggle('is-on', b.dataset.city === st.city); });
            $$('.gv-filters select', finder).forEach(function (s) { s.value = st[s.dataset.f] || ''; });
            var av = $('.js-favail', finder); if (av) av.checked = st.avail;
            var fc = $('.js-fcount', finder); if (fc) fc.textContent = n;
            var fw = $('.js-fwhere', finder); if (fw) fw.textContent = st.city ? 'in ' + st.city : '';
            $('.gv-empty', finder).hidden = n > 0;
            var more = $('.js-fmore', finder); if (more) more.parentNode.hidden = n <= shown;
            if (fq && fq.value !== st.q && document.activeElement !== fq) fq.value = st.q;
            $$('.gv-chips button', finder).forEach(function (b) {
                b.classList.toggle('is-on', b.dataset.status === st.status);
                var keep = st.status, k = 0; st.status = b.dataset.status;
                cards.forEach(function (c) { if (match(c)) k++; });
                st.status = keep;
                var sp = $('.js-chipn', b); if (sp) sp.textContent = k;
                b.disabled = !k && b.dataset.status !== st.status;
            });
            var any = st.hand || st.bhk || st.price || st.avail || st.q || st.cat !== (finder.dataset.cat || '') || st.status !== (finder.dataset.status || '') || st.city !== (finder.dataset.city || '');
            $$('.js-freset', finder).forEach(function (b) { if (b.closest('.gv-finder__bar')) b.hidden = !any; });
            // Keep the choice in the link after "#" (the server blocks links with "?").
            var q = new URLSearchParams();
            if (st.city) q.set('city', st.city);
            if (st.cat) q.set('ptype', st.cat);
            if (st.status) q.set('status', st.status);
            if (st.hand) q.set('hand', st.hand);
            if (st.bhk) q.set('bhk', st.bhk);
            if (st.price) q.set('price', st.price);
            if (st.avail) q.set('avail', '1');
            if (st.q) q.set('q', st.q);
            var h = q.toString();
            if (h || /city=|ptype=|status=|hand=|bhk=|price=|avail=|q=/.test(location.hash)) {
                history.replaceState(null, '', location.pathname + (h ? '#' + h : ''));
            }
        };
        $$('.gv-citytabs button', finder).forEach(function (b) { on(b, 'click', function () { st.city = b.dataset.city; apply(); }); });
        $$('.gv-filters select', finder).forEach(function (s) { on(s, 'change', function () { st[s.dataset.f] = s.value; apply(); }); });
        $$('.gv-chips button', finder).forEach(function (b) { on(b, 'click', function () { st.status = b.dataset.status; apply(); }); });
        var qt;
        on(fq, 'input', function () { clearTimeout(qt); qt = setTimeout(function () { st.q = fq.value.trim(); apply(); }, 150); });
        on($('.gv-fsearch', finder), 'submit', function () {
            if (fq) st.q = fq.value.trim();
            apply();
            var g = $('.gv-finder__bar', finder); if (g) g.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
        on($('.js-favail', finder), 'change', function () { st.avail = this.checked; apply(); });
        $$('.js-freset', finder).forEach(function (b) {
            on(b, 'click', function () { st = { city: finder.dataset.city || '', cat: finder.dataset.cat || '', status: finder.dataset.status || '', hand: '', bhk: '', price: '', avail: false, q: '' }; if (fq) fq.value = ''; apply(); });
        });
        on($('.js-fmore', finder), 'click', function () { shown += PAGE; apply(true); });
        apply();
    }

    /* Showcase slides: fade every 6 s, arrows, dots, swipe */
    $$('.gv-show').forEach(function (sh) {
        var sl = $$('.gv-show__slide', sh), dt = $$('.gv-show__dots button', sh), i = 0, t;
        if (sl.length < 2) return;
        var show = function (k) {
            i = (k + sl.length) % sl.length;
            sl.forEach(function (s, j) { s.classList.toggle('is-on', j === i); s.setAttribute('aria-hidden', j === i ? 'false' : 'true'); });
            dt.forEach(function (d, j) { d.classList.toggle('is-on', j === i); });
        };
        var run = function () { clearInterval(t); t = setInterval(function () { if (!document.hidden) show(i + 1); }, 6000); };
        on($('.gv-show__arrow--prev', sh), 'click', function () { show(i - 1); run(); });
        on($('.gv-show__arrow--next', sh), 'click', function () { show(i + 1); run(); });
        dt.forEach(function (d, j) { on(d, 'click', function () { show(j); run(); }); });
        var x0 = null;
        on(sh, 'touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
        on(sh, 'touchend', function (e) { if (x0 === null) return; var dx = e.changedTouches[0].clientX - x0; x0 = null; if (Math.abs(dx) > 50) { show(i + (dx < 0 ? 1 : -1)); run(); } });
        run();
    });

    /* Computers can't place a normal phone call: show the number instead of
       letting the browser hand tel: links to WhatsApp Desktop or another app. */
    if (window.matchMedia && matchMedia('(hover: hover) and (pointer: fine)').matches) {
        var pop = null;
        var popClose = function () { if (pop) pop.hidden = true; };
        on(document, 'click', function (e) {
            var a = e.target.closest ? e.target.closest('a[href^="tel:"]') : null;
            if (!a) return;
            e.preventDefault();
            var num = a.getAttribute('href').replace(/^tel:/, '');
            if (!pop) {
                pop = document.createElement('div');
                pop.className = 'gv-callpop';
                pop.innerHTML = '<div class="gv-callpop__box" role="dialog" aria-modal="true" aria-label="Call Govianu">' +
                    '<button type="button" class="gv-callpop__x" aria-label="Close">&times;</button>' +
                    '<p class="gv-eyebrow">Call us</p><a class="gv-callpop__num"></a>' +
                    '<p class="gv-callpop__sub">Dial this number from your phone, or let us call you back.</p>' +
                    '<div class="gv-callpop__btns"><button type="button" class="gv-btn gv-btn--dark js-copy">Copy number</button>' +
                    '<button type="button" class="gv-btn gv-btn--gold js-cb">Get a call back</button></div></div>';
                document.body.appendChild(pop);
                on(pop, 'click', function (ev) { if (ev.target === pop || ev.target.classList.contains('gv-callpop__x')) popClose(); });
                on($('.js-copy', pop), 'click', function () {
                    var b = this, n = $('.gv-callpop__num', pop).textContent;
                    (navigator.clipboard ? navigator.clipboard.writeText(n) : Promise.reject()).then(function () { b.textContent = 'Copied'; }, function () { b.textContent = n; });
                    setTimeout(function () { b.textContent = 'Copy number'; }, 2500);
                });
                on($('.js-cb', pop), 'click', function () { popClose(); openModal(''); });
                on(document, 'keydown', function (ev) { if (ev.key === 'Escape') popClose(); });
            }
            var txt = a.textContent.match(/\+?[0-9][0-9 ]{9,}/);
            var el = $('.gv-callpop__num', pop);
            el.textContent = txt ? txt[0].trim() : num;
            el.href = 'tel:' + num;
            pop.hidden = false;
        });
    }

    /* Count-up numbers + reveal on scroll */
    var countUp = function (el) {
        var to = +el.dataset.count, plain = el.dataset.plain, start = plain ? to - 30 : 0, t0 = null;
        var step = function (t) {
            if (!t0) t0 = t;
            var k = Math.min(1, (t - t0) / 1400), v = Math.round(start + (to - start) * (1 - Math.pow(1 - k, 3)));
            el.textContent = v;
            if (k < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (es) {
            es.forEach(function (e) {
                if (!e.isIntersecting) return;
                e.target.classList.add('is-in');
                $$('[data-count]', e.target).forEach(countUp);
                io.unobserve(e.target);
            });
        }, { threshold: .15 });
        $$('.gv-reveal').forEach(function (el) { io.observe(el); });
    } else {
        $$('.gv-reveal').forEach(function (el) { el.classList.add('is-in'); });
    }

    /* Project page: section tabs follow the scroll */
    var tabs = $$('.gv-ptabs a[href^="#"]').filter(function (a) { return !a.classList.contains('js-enquire'); });
    if (tabs.length && 'IntersectionObserver' in window) {
        var spy = new IntersectionObserver(function (es) {
            es.forEach(function (e) {
                if (e.isIntersecting) tabs.forEach(function (a) { a.classList.toggle('is-on', a.getAttribute('href') === '#' + e.target.id); });
            });
        }, { rootMargin: '-40% 0px -55% 0px' });
        tabs.forEach(function (a) { var s = $(a.getAttribute('href')); if (s) spy.observe(s); });
    }

    /* Gallery lightbox */
    var lb = $('.gv-lightbox'), gItems = $$('.gv-gallery__item'), gi = 0;
    function lbShow(i) { gi = (i + gItems.length) % gItems.length; $('img', lb).src = gItems[gi].dataset.full; }
    function lbClose() { if (lb) { lb.hidden = true; body.classList.remove('gv-noscroll'); } }
    if (lb) {
        gItems.forEach(function (b, i) { on(b, 'click', function () { lbShow(i); lb.hidden = false; body.classList.add('gv-noscroll'); }); });
        on($('.gv-lightbox__x', lb), 'click', lbClose);
        on($('.gv-lightbox__prev', lb), 'click', function () { lbShow(gi - 1); });
        on($('.gv-lightbox__next', lb), 'click', function () { lbShow(gi + 1); });
        on(lb, 'click', function (e) { if (e.target === lb) lbClose(); });
        document.addEventListener('keydown', function (e) {
            if (lb.hidden) return;
            if (e.key === 'ArrowLeft') lbShow(gi - 1);
            if (e.key === 'ArrowRight') lbShow(gi + 1);
        });
    }

    /* Enquiry popup */
    var modal = $('#gv-modal');
    function openModal(project) {
        if (!modal) return;
        var sel = $('select[name=gv_project]', modal);
        if (sel && typeof project === 'string') { sel.value = project; if (sel.value !== project) sel.value = ''; }
        modal.hidden = false; body.classList.add('gv-noscroll');
        var f = $('input[name=gv_name]', modal); if (f) setTimeout(function () { f.focus(); }, 50);
    }
    function closeModal() { if (modal) { modal.hidden = true; body.classList.remove('gv-noscroll'); } }
    $$('.js-enquire').forEach(function (a) {
        on(a, 'click', function (e) {
            e.preventDefault();
            // On a project page the form sits beside the content on big screens: scroll to it.
            var inline = $('#enquire');
            if (inline && $('.gv-pside') && window.innerWidth > 1024) {
                inline.scrollIntoView({ behavior: 'smooth', block: 'center' });
                var f = $('input[name=gv_name]', inline); if (f) setTimeout(function () { f.focus(); }, 500);
                return;
            }
            openModal(a.getAttribute('data-project'));
        });
    });
    if (modal) {
        on(modal, 'click', function (e) { if (e.target === modal) closeModal(); });
        on($('.gv-modal__x', modal), 'click', closeModal);
    }
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        closeModal(); lbClose(); searchOpen(false); drawerOpen(false);
    });

    /* "Download brochure" fills the page's enquiry form in brochure mode */
    $$('.js-bro-go').forEach(function (btn) {
        on(btn, 'click', function () {
            var f = document.getElementById('enquire');
            if (!f) return;
            var h = $('input[name=gv_brochure]', f);
            if (!h) { h = document.createElement('input'); h.type = 'hidden'; h.name = 'gv_brochure'; f.appendChild(h); }
            h.value = btn.dataset.slug;
            if (btn.dataset.fileid) {
                var hf = $('input[name=gv_brochure_file]', f);
                if (!hf) { hf = document.createElement('input'); hf.type = 'hidden'; hf.name = 'gv_brochure_file'; f.appendChild(hf); }
                hf.value = btn.dataset.fileid;
            }
            var em = $('input[name=gv_email]', f); if (em) em.required = true;
            var ms = $('textarea[name=gv_msg]', f); if (ms && !ms.value) ms.value = 'Please send me the brochure.';
            var tt = $('.gv-form__title', f); if (tt) tt.textContent = 'Get the full brochure';
            var sb = $('button[type=submit]', f); if (sb) sb.textContent = btn.dataset.file === '1' ? 'Download brochure' : 'Send me the brochure';
            if (btn.dataset.file === '1') {
                f.target = '_blank';
                if (!f.dataset.broBound) {
                    f.dataset.broBound = '1';
                    on(f, 'submit', function () {
                        setTimeout(function () {
                            var b = $('button[type=submit]', f); if (b) { b.disabled = false; b.textContent = 'Download brochure'; }
                            var ok = $('.gv-form__ok', f); if (ok) { ok.textContent = 'Thank you – the brochure is opening in a new tab.'; ok.hidden = false; }
                        }, 600);
                    });
                }
            }
            f.classList.add('is-flash');
            setTimeout(function () { f.classList.remove('is-flash'); }, 1600);
            f.scrollIntoView({ behavior: 'smooth', block: 'center' });
            var nm = $('input[name=gv_name]', f); if (nm) setTimeout(function () { nm.focus({ preventScroll: true }); }, 500);
        });
    });

    /* Brochure form: the PDF opens in a new tab; this tab says thank you */
    $$('.js-bro').forEach(function (f) {
        on(f, 'submit', function () {
            var ok = $('.gv-form__ok', f), err = $('.gv-form__err', f);
            if (err) err.hidden = true;
            if (f.dataset.file === '1' && ok) setTimeout(function () { ok.hidden = false; }, 300);
        });
    });
    var bres = /^#brochure-(sent|error)$/.exec(location.hash);
    if (bres) {
        var bf = $('.js-bro');
        if (bf) {
            var bm = $(bres[1] === 'sent' ? '.gv-form__ok' : '.gv-form__err', bf);
            if (bm) bm.hidden = false;
            var bs = $('#brochure'); if (bs) bs.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        history.replaceState(null, '', location.pathname);
    }

    /* After sending an enquiry the page comes back with #enquiry-sent / #enquiry-error */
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

    /* Stop double submits */
    $$('.gv-form').forEach(function (f) {
        on(f, 'submit', function () { var b = $('button[type=submit]', f); if (b) { b.disabled = true; b.textContent = 'Sending...'; } });
    });

})();

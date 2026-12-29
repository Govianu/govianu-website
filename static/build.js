#!/usr/bin/env node
// govianu.com without WordPress: builds every page as a plain HTML file.
//
//   node static/build.js [outDir]        (default: ./site)
//
// The pages use the same CSS, JavaScript, images, contact details (functions.php) and project data (inc/projects.json)
// as the WordPress theme, so the site looks the same. Nothing runs on the web server: no admin login, no database, no
// plugins. Enquiry, brochure and JV forms post to the Govianu Hub (FORM_URL), which emails the team and sends the
// visitor back to the page.
'use strict';
const fs = require('fs');
const path = require('path');

const ROOT = path.resolve(__dirname, '..');
const OUT = path.resolve(process.argv[2] || path.join(ROOT, 'site'));
const SITE = 'https://govianu.com';
const FORM_URL = process.env.GV_FORM_URL || 'https://hub.govianu.com/site/enquiry';
const CAPTCHA_URL = FORM_URL.replace(/\/enquiry$/, '/captcha');
// the security check on every form: a small sum from the hub (signed, works once); the page's script fills it in
const CAPTCHA = `<div class="gv-form__full js-rc" hidden></div><label class="gv-form__full gv-cap"><span>Security check: what is <b class="js-capq">…</b>? *</span><input type="text" name="cap_a" inputmode="numeric" pattern="[0-9]{1,3}" maxlength="3" required autocomplete="off" placeholder="Type the answer in numbers"></label><input type="hidden" name="cap_k" value="" class="js-capk">`;
// Careers: the 3 application forms are on the Govianu Hub (answers go straight to HR's Interviews list)
const APPLY_URL = process.env.GV_APPLY_URL || 'https://hub.govianu.com/crm/careers/apply';

// contact details, version and icons come from functions.php so the two versions of the site never drift apart
const fn = fs.readFileSync(path.join(ROOT, 'functions.php'), 'utf8');
const C = {};
for (const m of fn.matchAll(/define\('GV_(\w+)', '([^']*)'\)/g)) C[m[1]] = m[2];
for (const k of ['VER', 'PHONE', 'PHONE_TXT', 'WA', 'WA_TXT', 'EMAIL', 'ADDRESS', 'MAP', 'INSTAGRAM', 'FACEBOOK']) if (!C[k]) throw new Error('functions.php is missing GV_' + k);
const VER = C.VER;
const ICONS = {};
for (const m of fn.matchAll(/^\s*'(\w+)' => '(<path[^']*)',$/gm)) ICONS[m[1]] = m[2];
if (!ICONS.phone || !ICONS.check) throw new Error('could not read the icons from functions.php');

/* ---------- data + helpers (same rules as functions.php) ---------- */
const D = JSON.parse(fs.readFileSync(path.join(ROOT, 'inc/projects.json'), 'utf8'));
D.projects ||= []; D.hero ||= []; D.moved ||= {};
const esc = (s) => String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
const CATS = ['residential', 'commercial', 'land', 'estate'];
const STATUSES = ['ongoing', 'completed', 'upcoming'];
const CITIES = { Bengaluru: 'bengaluru', Mysuru: 'mysuru', Chikmagalur: 'chikmagalur', Tumakuru: 'tumakuru' };
const projects = (f = '') => !f ? D.projects : D.projects.filter((p) => (CATS.includes(f) ? p.cat : p.status) === f);
const project = (slug) => D.projects.find((p) => p.slug === slug) || null;
const imgs = (p) => p.images || [];
const img = (p, i = 0, thumb = false) => (imgs(p)[i] ? `/assets/img/projects/${p.slug}/${thumb ? 't' : ''}${imgs(p)[i]}` : '');
const url = (slug = '') => `/projects/${slug ? slug + '/' : ''}`;
const statusLabel = (s) => ({ ongoing: 'Ongoing', completed: 'Completed', upcoming: 'Upcoming' }[s] || (s ? s[0].toUpperCase() + s.slice(1) : ''));
const catLabel = (c) => ({ residential: 'Residential', commercial: 'Commercial', land: 'Plots & Land', estate: 'Estate & Resort' }[c] || c);
const where = (p) => (String(p.area).toLowerCase().includes(String(p.city).toLowerCase()) ? p.area : `${p.area}, ${p.city}`);
const wa = (t = '') => `https://wa.me/${C.WA}${t ? '?text=' + encodeURIComponent(t) : ''}`;
const mapEmbed = (q) => `https://maps.google.com/maps?q=${encodeURIComponent(q)}&z=15&output=embed`;
// prices are not shown on the site any more: every project says "Price on request" and the sales team shares the price
const POR = 'Price on request';
const NO_PRICE = /₹|\brs\.?\s*\d|lakh|crore|\d\s*cr\b|per sq|\/\s*sq\s*ft/i;
function priceShort(p) { return p.price ? POR : ''; }
const VENTURES = [
  { name: 'JV Properties', url: 'https://jvprop.com/', tag: 'Joint development', text: 'Own land in Bengaluru? Partner with us in a joint venture – we design, approve, build and sell, and you share in the value.' },
  { name: 'RentMySite.ai', url: 'https://rentmysite.ai/', tag: 'Earn from idle space', text: 'List a vacant site, terrace, godown or shed for free. We plan, build and run it as a multi-use site – you keep the title and earn every month.' },
  { name: 'PartnerMyBusiness.ai', url: 'https://partnermybusiness.ai/', tag: 'Business partnerships', text: 'Restaurants, cafés, salons, hotels and other businesses earn new revenue from their space and customers through vetted partners.' },
];
const icon = (n) => `<svg class="gv-ic" viewBox="0 0 24 24" aria-hidden="true" fill="currentColor">${ICONS[n] || ''}</svg>`;

/* ---------- pieces ---------- */
function menu(cur) {
  const li = (u, t, ext) => `<li><a href="${esc(u)}"${ext ? ' target="_blank" rel="noopener"' : ''}>${esc(t)}</a></li>`;
  const top = (k, cls = '') => { const c = (cls + (k === cur ? ' is-current' : '')).trim(); return `<li${c ? ` class="${c}"` : ''}>`; };
  const aria = (k) => (k === cur ? ' aria-current="page"' : '');
  return `<ul class="gv-nav__list">${top('home')}<a href="/"${aria('home')}>Home</a></li>`
    + `${top('residential', 'has-sub')}<a href="${url('residential')}"${aria('residential')}>Residential</a><ul class="sub-menu">${li(url('ongoing'), 'Ongoing projects')}${li(url('upcoming'), 'Upcoming projects')}${li(url('completed'), 'Completed projects')}${Object.entries(CITIES).map(([c, s]) => li(url(s), 'Projects in ' + c)).join('')}</ul></li>`
    + `${top('commercial')}<a href="${url('commercial')}"${aria('commercial')}>Commercial</a></li>`
    + `${top('land')}<a href="${url('land')}"${aria('land')}>Plots &amp; Land</a></li>`
    + `<li class="has-sub"><a href="/#ventures">Our Ventures</a><ul class="sub-menu">${VENTURES.map((v) => li(v.url, v.name, true)).join('')}</ul></li>`
    + `${top('investors', 'has-sub')}<a href="/investment-partnership-opportunities/"${aria('investors')}>Investors</a><ul class="sub-menu">${li('/investment-partnership-opportunities/', 'Investment partnership')}${li(url('svaasa'), 'Coffee estate, Chikmagalur')}${li('/jv-property/', 'Joint venture with land owners')}</ul></li>`
    + `${top('about', 'gv-nav__more')}<a href="/about-us/"${aria('about')}>About</a></li>`
    + `${top('careers', 'gv-nav__more')}<a href="/careers/"${aria('careers')}>Careers</a></li>`
    + `${top('contact', 'gv-nav__more')}<a href="/contact-us/"${aria('contact')}>Contact</a></li></ul>`;
}

const hidden = (back, extra = '') => `<input type="hidden" name="back" value="${esc(SITE + back)}"><input type="hidden" name="t" value="" class="js-t">${extra}<div class="gv-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>`;
function enquiryForm(back, slug = '', id = 'enquire', title = 'Enquire now') {
  return `<form class="gv-form" id="${esc(id)}" method="post" action="${esc(FORM_URL)}">
        <h3 class="gv-form__title">${esc(title)}</h3>
        <p class="gv-form__ok" hidden>Thank you! Our team will call you shortly.</p>
        <p class="gv-form__err" hidden>Please enter your name and a valid 10-digit mobile number.</p>
        ${hidden(back)}
        <label><span>Name *</span><input type="text" name="gv_name" required maxlength="80" autocomplete="name"></label>
        <label><span>Mobile number *</span><input type="tel" name="gv_phone" required pattern="[0-9+ ]{10,15}" maxlength="15" autocomplete="tel"></label>
        <label><span>Email</span><input type="email" name="gv_email" maxlength="120" autocomplete="email"></label>
        <label><span>Project</span>
            <select name="gv_project">
                <option value="">Any project</option>
                ${D.projects.map((p) => `<option value="${esc(p.name)}"${p.slug === slug ? ' selected' : ''}>${esc(p.name + ' – ' + p.area)}</option>`).join('')}
            </select>
        </label>
        <label class="gv-form__full"><span>Message</span><textarea name="gv_msg" rows="3" maxlength="1000" placeholder="2 BHK / 3 BHK, budget, site visit date..."></textarea></label>
        ${CAPTCHA}
        <button type="submit" class="gv-btn gv-btn--gold">Send enquiry</button>
        <p class="gv-form__note">By submitting, you agree to be contacted by Govianu. <a href="/privacy-policy/">Privacy policy</a></p>
    </form>`;
}

function card(p) {
  const im = img(p, 0, true), u = url(p.slug), price = priceShort(p);
  const q = [p.name, p.area, p.address, p.city, p.config, (p.bhk || []).join(' '), p.type, catLabel(p.cat), statusLabel(p.status), p.handover].filter(Boolean).join(' ').toLowerCase();
  return `<article class="gv-card" data-q="${esc(q)}" data-status="${esc(p.status)}" data-cat="${esc(p.cat)}" data-city="${esc(p.city)}" data-hand="${esc(p.handover)}" data-bhk="${esc((p.bhk || []).join('|'))}" data-avail="${p.available ? 1 : 0}">
        <a class="gv-card__img" href="${u}" tabindex="-1">
            ${im ? `<img src="${esc(im)}" alt="${esc(p.name)}" loading="lazy">` : `<span class="gv-card__ph"><img src="/assets/img/logo.png" alt="" loading="lazy"><b>${esc(p.area)}</b><i>${p.status === 'upcoming' ? 'Launching soon' : 'Photos coming soon'}</i></span>`}
            ${p.ai ? '<span class="gv-card__ai">Representative image</span>' : ''}
            <span class="gv-ribbon gv-ribbon--${esc(p.status)}">${esc(statusLabel(p.status))}</span>
            ${p.handover && p.handover !== 'Delivered' ? `<span class="gv-card__hand">${esc(p.handover)}</span>` : ''}
        </a>
        <div class="gv-card__body">
            <h3 class="gv-card__name"><a href="${u}">${esc(p.name)}</a></h3>
            <p class="gv-card__price">${esc(price || (p.handover === 'Delivered' ? 'Delivered & handed over' : 'Price on request'))}</p>
            <ul class="gv-card__meta">
                <li>${icon('pin')} ${esc(where(p))}</li>
                <li>${icon('home')} ${esc(p.config || ((p.bhk || []).length ? p.bhk.join(', ') : p.type))}</li>
            </ul>
            <div class="gv-card__actions">
                <a class="gv-btn gv-btn--dark" href="${u}">View details</a>
                <a class="gv-btn gv-btn--gold js-enquire" href="#enquire" data-project="${esc(p.name)}">Enquire</a>
            </div>
        </div>
    </article>`;
}

function finder(init = '', title = '') {
  const all = [...D.projects];
  const has = (p) => (imgs(p).length > 0 ? 1 : 0);
  const order = { ongoing: 0, upcoming: 1, completed: 2 };
  all.sort((a, b) => (+!!b.available - +!!a.available) || (has(b) - has(a)) || ((order[a.status] ?? 3) - (order[b.status] ?? 3)));
  const initCity = Object.keys(CITIES).find((c) => CITIES[c] === init) || '';
  const initStatus = STATUSES.includes(init) ? init : '', initCat = CATS.includes(init) ? init : '';
  if (init && !initStatus) { const first = { completed: 0, ongoing: 1, upcoming: 2 }; all.sort((a, b) => ((first[a.status] ?? 3) - (first[b.status] ?? 3)) || (has(b) - has(a))); }
  const ht = init ? 'h1' : 'h2';
  return `<section class="gv-finder" id="projects" data-base="${url()}" data-city="${esc(initCity)}" data-status="${esc(initStatus)}" data-cat="${esc(initCat)}">
        <div class="gv-wrap">
            ${title ? `<${ht} class="gv-finder__title gv-reveal">${esc(title)}</${ht}>` : ''}
            <div class="gv-grid js-fgrid">
                ${all.map(card).join('\n')}
            </div>
            <p class="gv-empty" hidden>No projects match your search. <button type="button" class="gv-link js-freset">Show all projects</button></p>
            <p class="gv-center"><button type="button" class="gv-btn gv-btn--outline js-fmore">Load more projects</button></p>
        </div>
    </section>`;
}

const heroIdx = () => Object.fromEntries(D.hero.map((h) => { const [s, n = '1'] = h.split(':'); return [s, Math.max(0, parseInt(n, 10) - 1)]; }));
function homeSlides() {
  return D.hero.map((h) => { const [s, n = '1'] = h.split(':'); const p = project(s); const im = p ? img(p, Math.max(0, parseInt(n, 10) - 1)) : ''; return im ? [p, im] : null; }).filter(Boolean);
}
function filterSlides(f, max = 6) {
  const city = Object.keys(CITIES).find((c) => CITIES[c] === f) || '', hi = heroIdx();
  const list = D.projects.filter((p) => {
    if (!imgs(p).length || p.lowres) return false;
    if (!f) return true;
    if (city) return p.city === city;
    if (CATS.includes(f)) return p.cat === f;
    return p.status === f;
  });
  const rank = (p) => (p.ai ? 100 : 0) + (p.slug in hi ? 0 : 10) + ({ ongoing: 0, completed: 1, upcoming: 2 }[p.status] ?? 3) + (p.available ? 0 : 5);
  list.sort((a, b) => rank(a) - rank(b));
  const out = list.slice(0, max).map((p) => { const im = img(p, hi[p.slug] ?? 0) || img(p, 0); return im ? [p, im] : null; }).filter(Boolean);
  return out.length ? out : homeSlides();
}
function projectSlides(p) {
  const out = [];
  for (let i = 0; i < Math.min(3, imgs(p).length); i++) out.push([p, img(p, i), true]);
  const others = D.projects.filter((x) => x.slug !== p.slug && imgs(x).length && !x.ai && !x.lowres && x.available);
  const sc = (x) => (x.city === p.city ? 0 : 2) + (x.cat === p.cat ? 0 : 1);
  others.sort((a, b) => sc(a) - sc(b));
  for (const x of others.slice(0, 5)) out.push([x, img(x, 0), false]);
  return out;
}
function hero(slides) {
  let h1 = false;
  const s = slides.map(([p, im, self], i) => {
    const tag = self && !h1 ? 'h1' : 'h2'; if (tag === 'h1') h1 = true;
    const kick = statusLabel(p.status) + (self && p.handover && p.handover !== statusLabel(p.status) ? ' · ' + p.handover : '') + ' · ' + where(p);
    const pr = priceShort(p);
    return `<div class="gv-hero__slide${i === 0 ? ' is-on' : ''}">
            <div class="gv-hero__bg" style="background-image:url('${esc(im)}')"></div>
            <a class="gv-hero__link" href="${self ? '#gallery' : url(p.slug)}" aria-label="${esc(p.name)}" tabindex="-1"></a>
            <div class="gv-wrap gv-hero__text">
                <span class="gv-hero__kicker">${esc(kick)}</span>
                <${tag} class="gv-hero__title">${esc(p.name)}</${tag}>
                <p>${esc(p.tagline)}</p>
                ${pr ? `<p class="gv-hero__price">${esc(pr)}</p>` : ''}
                <div class="gv-hero__btns">${self
      ? `<a class="gv-btn gv-btn--gold gv-btn--lg js-enquire" href="#enquire" data-project="${esc(p.name)}">Book a site visit</a>
                    <a class="gv-btn gv-btn--glass gv-btn--lg" href="${esc(wa(`Hi Govianu, I am interested in ${p.name} (${p.area}). Please share details.`))}" target="_blank" rel="noopener">${icon('wa')} WhatsApp</a>
                    <a class="gv-btn gv-btn--glass gv-btn--lg" href="tel:${C.PHONE}">${icon('phone')} Call ${esc(C.PHONE_TXT)}</a>`
      : `<a class="gv-btn gv-btn--gold gv-btn--lg" href="${url(p.slug)}">Explore project ${icon('arrow')}</a>
                    <a class="gv-btn gv-btn--glass gv-btn--lg js-enquire" href="#enquire" data-project="${esc(p.name)}">Book a site visit</a>`}
                </div>
            </div>
            ${p.ai ? '<span class="gv-hero__ai">Representative image</span>' : ''}
        </div>`;
  }).join('\n');
  return `<section class="gv-hero" aria-label="Featured projects" aria-roledescription="carousel">
    <div class="gv-hero__track">${s}</div>
    ${slides.length > 1 ? `<button type="button" class="gv-hero__arrow js-hero-prev" aria-label="Previous">${icon('left')}</button>
    <button type="button" class="gv-hero__arrow js-hero-next" aria-label="Next">${icon('right')}</button>
    <div class="gv-hero__nav"></div>` : ''}
</section>`;
}
const showcaseItems = (x, max = 8) => (Array.isArray(x) ? x.map((s) => { const p = project(s); const im = p ? img(p, 0) : ''; return im ? [p, im] : null; }).filter(Boolean) : filterSlides(x, max));
function showcase(items, eyebrow = '', id = '') {
  if (!items.length) return '';
  items = items.slice(0, 8);
  return `<section class="gv-show"${id ? ` id="${id}"` : ''} aria-roledescription="carousel" aria-label="${esc(eyebrow || 'Projects')}">
    ${items.map(([p, im], i) => { const pr = priceShort(p); return `<div class="gv-show__slide${i ? '' : ' is-on'}" style="background-image:url('${esc(im)}')"${i ? ' aria-hidden="true"' : ''}>
        <div class="gv-wrap gv-show__in">
            <p class="gv-eyebrow">${esc(eyebrow || statusLabel(p.status))}</p>
            <h2>${esc(p.name)}</h2>
            <p class="gv-show__where">${icon('pin')} ${esc(where(p))} · ${esc(statusLabel(p.status))}</p>
            <p>${esc(p.tagline)}${pr ? ' – ' + esc(pr) : ''}</p>
            <div class="gv-hero__btns">
                <a class="gv-btn gv-btn--gold gv-btn--lg" href="${url(p.slug)}">Explore ${esc(p.name.replace(/^Govianu\s+/, ''))}</a>
                <a class="gv-btn gv-btn--glass gv-btn--lg js-enquire" href="#enquire" data-project="${esc(p.name)}">Book a site visit</a>
            </div>
        </div>
        ${p.ai ? '<span class="gv-hero__ai">Representative image</span>' : ''}
    </div>`; }).join('\n')}
    ${items.length > 1 ? `<button type="button" class="gv-show__arrow gv-show__arrow--prev" aria-label="Previous">${icon('left')}</button>
    <button type="button" class="gv-show__arrow gv-show__arrow--next" aria-label="Next">${icon('right')}</button>
    <div class="gv-show__dots">${items.map(([p], i) => `<button type="button" aria-label="${esc(p.name)}"${i ? '' : ' class="is-on"'}></button>`).join('')}</div>` : ''}
</section>`;
}
const nCompleted = () => projects('completed').length;
const nActive = () => projects('ongoing').length + projects('upcoming').length;
function aboutBlock() {
  const p = project('grace-garden'), im = p ? img(p, 0) : '';
  return `<section class="gv-about gv-about--home" id="about">
    <div class="gv-wrap gv-about__in">
        <div class="gv-about__img gv-reveal">${im ? `<img src="${im}" alt="${esc(p.name)}" loading="lazy">` : ''}<span class="gv-about__badge"><b>Since</b>2010</span></div>
        <div class="gv-about__text gv-reveal">
            <p class="gv-eyebrow">About Govianu</p>
            <h2>Boutique homes in the city's best addresses</h2>
            <p>Govianu Group has delivered over 1 million sq ft of homes and commercial space across Bengaluru and Mysuru. Our buildings are small by design – few homes per floor and open space on three sides – so every family gets light, air and privacy.</p>
            <p>Alongside homes we offer ready commercial floors, approved plots and land, and coffee estate investments in Chikmagalur.</p>
            <ul class="gv-ticks">
                <li>${icon('check')} ${nCompleted()} completed projects</li>
                <li>${icon('check')} OC and CC approved buildings</li>
                <li>${icon('check')} Documents shared before you book</li>
            </ul>
            <div class="gv-hero__btns">
                <a class="gv-btn gv-btn--gold" href="/about-us/">More about us</a>
                <a class="gv-btn gv-btn--outline" href="${url('completed')}">See completed projects</a>
            </div>
        </div>
    </div>
</section>`;
}
const contactList = () => `<ul class="gv-contactlist">
                <li><a href="tel:${C.PHONE}">${icon('phone')} ${esc(C.PHONE_TXT)}</a></li>
                <li><a href="${esc(wa())}" target="_blank" rel="noopener">${icon('wa')} WhatsApp ${esc(C.WA_TXT)}</a></li>
                <li><a href="mailto:${esc(C.EMAIL)}">${icon('mail')} ${esc(C.EMAIL)}</a></li>
                <li><a href="${esc(C.MAP)}" target="_blank" rel="noopener">${icon('pin')} ${esc(C.ADDRESS)}</a></li>
            </ul>`;
const contactSection = (back, eyebrow, h, p, list = false, slug = '', title) => `<section class="gv-sec gv-contact" id="contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info gv-reveal">
            <p class="gv-eyebrow">${esc(eyebrow)}</p>
            <h2>${esc(h)}</h2>
            <p>${esc(p)}</p>
            ${list ? contactList() : ''}
        </div>
        ${enquiryForm(back, slug, 'enquire', title)}
    </div>
</section>`;
const pagehead = (crumb, h1, p = '') => `<section class="gv-pagehead">
    <div class="gv-wrap">
        <p class="gv-crumbs"><a href="/">Home</a> / ${esc(crumb)}</p>
        <h1>${esc(h1)}</h1>
        ${p ? `<p>${esc(p)}</p>` : ''}
    </div>
</section>`;
const pillars = (list, asList) => list.map((c) => `<div class="gv-ipillar gv-reveal"><span class="gv-why__ic">${icon(c[0])}</span><h3>${esc(c[1])}</h3>${asList ? `<ul>${c[2].map((x) => `<li>${esc(x)}</li>`).join('')}</ul>` : `<p>${esc(c[2])}</p>`}</div>`).join('\n');

/* ---------- layout ---------- */
const SEARCH_LIST = JSON.stringify(D.projects.map((p) => ({ n: p.name, a: where(p), s: statusLabel(p.status), u: url(p.slug), i: img(p, 0, true) }))).replace(/</g, '\\u003c');
function layout({ path: pth, title, desc, body, cur = '', cls = '', slug = '', image = '', noindex = false }) {
  const canon = SITE + pth, ogImg = SITE + (image || '/assets/img/site/govianu-ace-grand-004.jpg');
  const waHi = wa('Hi Govianu, I would like to know about your projects.');
  return `<!doctype html>
<html lang="en-US">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#ffffff">
<title>${esc(title)}</title>
<meta name="description" content="${esc(desc)}">
${noindex ? '<meta name="robots" content="noindex">' : `<link rel="canonical" href="${esc(canon)}">`}
<meta property="og:type" content="website"><meta property="og:site_name" content="Govianu"><meta property="og:title" content="${esc(title)}"><meta property="og:description" content="${esc(desc)}"><meta property="og:url" content="${esc(canon)}"><meta property="og:image" content="${esc(ogImg)}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/assets/img/site/favicon.png" sizes="512x512"><link rel="apple-touch-icon" href="/assets/img/site/favicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&amp;display=swap">
<link rel="stylesheet" href="/assets/${VER}/main.css">
</head>
<body class="${esc(cls)}">
<header class="gv-header" id="top">
    <div class="gv-wrap gv-header__in">
        <a class="gv-logo" href="/" aria-label="Govianu home">
            <img src="/assets/img/logo.png" alt="Govianu" width="200" height="42">
            <span>Building trust since 2010</span>
        </a>
        <nav class="gv-nav" id="gv-nav" aria-label="Main">${menu(cur)}</nav>
        <div class="gv-header__tools">
            <div class="gv-callus">
                <a class="gv-callus__main" href="tel:${C.PHONE}">CALL US<small>${esc(C.PHONE_TXT)}</small></a>
                <button type="button" class="gv-callus__toggle" aria-label="More contact options" aria-expanded="false">${icon('chev')}</button>
                <div class="gv-callus__menu">
                    <a href="tel:${C.PHONE}">${icon('phone')}<span><small>Sales enquiries</small>${esc(C.PHONE_TXT)}</span></a>
                    <a href="${esc(waHi)}" target="_blank" rel="noopener">${icon('wa')}<span><small>WhatsApp chat</small>${esc(C.WA_TXT)}</span></a>
                    <a href="mailto:${esc(C.EMAIL)}">${icon('mail')}<span><small>Email</small>${esc(C.EMAIL)}</span></a>
                </div>
            </div>
            <button type="button" class="gv-iconbtn js-voice" aria-label="Search by voice" hidden><svg class="gv-ic" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 15a3 3 0 0 0 3-3V5a3 3 0 0 0-6 0v7a3 3 0 0 0 3 3zm5-3a5 5 0 0 1-10 0H5a7 7 0 0 0 6 6.9V22h2v-3.1A7 7 0 0 0 19 12z"/></svg></button>
            <button type="button" class="gv-searchbtn js-search-open" aria-label="Search projects">${icon('search')}<span>Search</span></button>
            <button type="button" class="gv-burger js-drawer-open" aria-label="Menu" aria-controls="gv-drawer" aria-expanded="false"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
<div class="gv-drawer" id="gv-drawer" hidden>
    <div class="gv-drawer__panel">
        <button type="button" class="gv-drawer__x js-drawer-close" aria-label="Close menu">${icon('close')}</button>
        <img class="gv-drawer__logo" src="/assets/img/logo.png" alt="Govianu" width="160" height="34">
        ${menu(cur)}
        <div class="gv-drawer__contact">
            <a class="gv-btn gv-btn--gold" href="tel:${C.PHONE}">${icon('phone')} ${esc(C.PHONE_TXT)}</a>
            <a class="gv-btn gv-btn--wa" href="${esc(wa())}" target="_blank" rel="noopener">${icon('wa')} WhatsApp</a>
        </div>
    </div>
</div>
<div class="gv-search" id="gv-search" hidden>
    <div class="gv-search__box" role="dialog" aria-modal="true" aria-label="Search projects">
        <div class="gv-search__field">${icon('search')}<input type="search" class="js-search-input" placeholder="Search by project, area or city – e.g. Sahakar Nagar, Mysuru, 3 BHK" autocomplete="off"><button type="button" class="js-search-close" aria-label="Close search">${icon('close')}</button></div>
        <div class="gv-search__results js-search-results"></div>
    </div>
</div>
<main id="main">
${body}
</main>
<section class="gv-cta">
    <div class="gv-wrap gv-cta__in">
        <div>
            <h2>Ready to see your new home?</h2>
            <p>Book a free site visit – our team will pick a time that suits you.</p>
        </div>
        <div class="gv-cta__btns">
            <a class="gv-btn gv-btn--black js-enquire" href="#enquire">Book a site visit</a>
            <a class="gv-btn gv-btn--white" href="tel:${C.PHONE}">${icon('phone')} ${esc(C.PHONE_TXT)}</a>
        </div>
    </div>
</section>
<footer class="gv-footer">
    <div class="gv-wrap gv-footer__grid">
        <div>
            <img class="gv-footer__logo" src="/assets/img/logo.png" alt="Govianu" width="190" height="40" loading="lazy">
            <p>Boutique homes, commercial spaces, plots and estate investments across Bengaluru, Mysuru, Chikmagalur and Tumakuru – built with care since 2010.</p>
            <div class="gv-social">
                <a href="${esc(C.INSTAGRAM)}" target="_blank" rel="noopener" aria-label="Instagram">${icon('ig')}</a>
                <a href="${esc(C.FACEBOOK)}" target="_blank" rel="noopener" aria-label="Facebook">${icon('fb')}</a>
                <a href="${esc(waHi)}" target="_blank" rel="noopener" aria-label="WhatsApp">${icon('wa')}</a>
            </div>
        </div>
        <div>
            <h4>Projects</h4>
            <ul>
                <li><a href="${url('ongoing')}">Ongoing projects</a></li>
                <li><a href="${url('upcoming')}">Upcoming projects</a></li>
                <li><a href="${url('completed')}">Completed projects</a></li>
                <li><a href="${url('commercial')}">Commercial spaces</a></li>
                <li><a href="${url('land')}">Plots &amp; land</a></li>
            </ul>
        </div>
        <div>
            <h4>Cities</h4>
            <ul>${Object.entries(CITIES).map(([c, s]) => `<li><a href="${url(s)}">Projects in ${esc(c)}</a></li>`).join('')}</ul>
            <h4 class="gv-footer__h2">Our ventures</h4>
            <ul>${VENTURES.map((v) => `<li><a href="${esc(v.url)}" target="_blank" rel="noopener">${esc(v.name)}</a></li>`).join('')}</ul>
        </div>
        <div>
            <h4>Company</h4>
            <ul>
                <li><a href="/about-us/">About us</a></li>
                <li><a href="/careers/">Careers</a></li>
                <li><a href="/investment-partnership-opportunities/">Investors</a></li>
                <li><a href="/jv-property/">Joint venture</a></li>
                <li><a href="/contact-us/">Contact us</a></li>
                <li><a href="/privacy-policy/">Privacy policy</a></li>
            </ul>
        </div>
        <div>
            <h4>Get in touch</h4>
            ${contactList()}
        </div>
    </div>
    <div class="gv-footer__bottom">
        <div class="gv-wrap">© <span class="js-year">${new Date().getFullYear()}</span> Govianu. All rights reserved. · Images are for illustration. Prices and availability are subject to change; our sales team confirms the details.</div>
    </div>
</footer>
<div class="gv-float" aria-label="Quick contact">
    <a class="js-enquire" href="#enquire" aria-label="Enquire">${icon('form')}<span>Enquire</span></a>
    <a href="tel:${C.PHONE}" aria-label="Call">${icon('phone')}<span>Call</span></a>
    <a href="${esc(waHi)}" target="_blank" rel="noopener" aria-label="WhatsApp">${icon('wa')}<span>WhatsApp</span></a>
</div>
<div class="gv-modal" id="gv-modal" hidden>
    <div class="gv-modal__box" role="dialog" aria-modal="true" aria-label="Enquire now">
        <button class="gv-modal__x" type="button" aria-label="Close">${icon('close')}</button>
        ${enquiryForm(pth, slug, 'gv-modal-form', 'Get a call back')}
    </div>
</div>
<script>window.GV_PROJECTS=${SEARCH_LIST};
document.querySelectorAll('.js-t').forEach(function(i){i.value=Math.floor(Date.now()/1000)});
(function(){var forms=document.querySelectorAll('.gv-form');if(!forms.length)return;
if(location.hash==='#enquiry-check'){document.querySelectorAll('.gv-form__err').forEach(function(e){e.textContent='Please complete the security check (I am not a robot) and send again.'});history.replaceState(null,'',location.pathname+'#enquiry-error')}
var each=function(fn){Array.prototype.forEach.call(forms,fn)},at=0;
function sum(c){each(function(f){var q=f.querySelector('.js-capq'),k=f.querySelector('.js-capk'),a=f.querySelector('[name=cap_a]');if(q)q.textContent=c.q;if(k)k.value=c.k;if(a)a.value=''})}
function robot(key){each(function(f){var l=f.querySelector('.gv-cap'),a=f.querySelector('[name=cap_a]');if(l)l.remove();var box=f.querySelector('.js-rc');if(box)box.hidden=false;f.addEventListener('submit',function(e){if(!f.querySelector('[name=g-recaptcha-response]')||!f.querySelector('[name=g-recaptcha-response]').value){e.preventDefault();e.stopImmediatePropagation();var b=f.querySelector('button[type=submit]');if(b){b.disabled=false;b.textContent=b.dataset.t||b.textContent}alert('Please tick "I am not a robot" first.')}},true)});
window.gvRc=function(){each(function(f){var box=f.querySelector('.js-rc');if(box&&!box.dataset.done){box.dataset.done=1;grecaptcha.render(box,{sitekey:key})}})};
var s=document.createElement('script');s.src='https://www.google.com/recaptcha/api.js?onload=gvRc&render=explicit';s.async=true;document.head.appendChild(s)}
function load(){at=Date.now();fetch(${JSON.stringify(CAPTCHA_URL)},{cache:'no-store'}).then(function(r){return r.json()}).then(function(c){if(c.recaptcha)robot(c.recaptcha);else sum(c)}).catch(function(){each(function(f){var q=f.querySelector('.js-capq');if(q)q.textContent='(could not load – please reload the page)'})})}
load();each(function(f){f.addEventListener('focusin',function(){if(!f.querySelector('.js-rc:not([hidden])')&&Date.now()-at>90*60000)load()})})})();</script>
<script src="/assets/${VER}/main.js"></script>
</body>
</html>
`;
}

/* ---------- pages ---------- */
const pages = []; // { path, html }
const add = (pth, o) => pages.push({ path: pth, html: layout({ path: pth, ...o }) });

// home
{
  const sp = project('earthis');
  const body = `${hero(homeSlides())}
${finder('', '')}
<section class="gv-stats">
    <div class="gv-wrap gv-stats__grid">
        <div class="gv-reveal"><strong data-count="2010" data-plain="1">2010</strong><span>Building since</span></div>
        <div class="gv-reveal"><strong><b data-count="1">1</b>M+</strong><span>Sq ft delivered</span></div>
        <div class="gv-reveal"><strong data-count="${nCompleted()}">${nCompleted()}</strong><span>Completed projects</span></div>
        <div class="gv-reveal"><strong data-count="${nActive()}">${nActive()}</strong><span>Ongoing &amp; upcoming</span></div>
        <div class="gv-reveal"><strong data-count="4">4</strong><span>Cities</span></div>
    </div>
</section>
${aboutBlock()}
${sp && img(sp, 0) ? `<section class="gv-spot">
    <div class="gv-wrap gv-spot__in">
        <div class="gv-spot__img gv-reveal"><img src="${img(sp, 0)}" alt="${esc(sp.name)}" loading="lazy"><span class="gv-ribbon gv-ribbon--ongoing">Ready to move</span></div>
        <div class="gv-spot__text gv-reveal">
            <p class="gv-eyebrow">Project spotlight</p>
            <h2>${esc(sp.name)}</h2>
            <p class="gv-spot__loc">${icon('pin')} ${esc(sp.address)}</p>
            <div class="gv-spot__facts">
                <div><b>66</b><span>Homes</span></div>
                <div><b>1,900</b><span>Sq ft 3 BHK</span></div>
                <div><b>P + 11</b><span>Floors</span></div>
                <div><b>40 ft</b><span>Open space all round</span></div>
            </div>
            <p>${POR} · OC and CC · Gym, jogging track, kids' play area and garden.</p>
            <div class="gv-hero__btns">
                <a class="gv-btn gv-btn--gold" href="${url(sp.slug)}">View project</a>
                <a class="gv-btn gv-btn--outline js-enquire" href="#enquire" data-project="${esc(sp.name)}">Enquire now</a>
            </div>
        </div>
    </div>
</section>` : ''}
<section class="gv-ventures" id="ventures">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Our ventures</p><h2>More ways to grow with Govianu</h2></div>
        <div class="gv-ventures__grid">
            ${VENTURES.map((v, i) => `<a class="gv-venture gv-venture--${i} gv-reveal" href="${esc(v.url)}" target="_blank" rel="noopener">
                    <span class="gv-venture__tag">${esc(v.tag)}</span>
                    <h3>${esc(v.name)}</h3>
                    <p>${esc(v.text)}</p>
                    <span class="gv-venture__go">Visit website ${icon('arrow')}</span>
                </a>`).join('\n')}
        </div>
    </div>
</section>
${showcase(showcaseItems(['svaasa', 'earthis', 'gd21', 'gurikar-luxuria', 'grace-garden', 'gokulam', 'ace-grand', 'sangam']), '', 'featured')}
<section class="gv-why">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Why Govianu</p><h2>Boutique buildings. Fewer neighbours. More light.</h2></div>
        <div class="gv-why__grid">
            ${[['check', 'OC & CC approved', 'Clear approvals and documents shared before you book.'],
    ['home', 'Few homes per floor', 'Low-density buildings – most with 2 to 4 homes per floor.'],
    ['arrow', '75% open space', 'No common walls on three sides for light, air and privacy.'],
    ['pin', 'Prime locations', 'Sahakar Nagar, Sanjaynagar, Dollars Colony, Seshadripuram and more.'],
    ['phone', '100% power backup', 'Lifts, CCTV, 24/7 security and Cauvery + borewell water.'],
    ['form', 'Premium finishes', 'Teak main doors, Grohe / Jaguar fittings and 100% Vaastu layouts.']].map((w) => `<div class="gv-why__item gv-reveal"><span class="gv-why__ic">${icon(w[0])}</span><h3>${esc(w[1])}</h3><p>${esc(w[2])}</p></div>`).join('\n')}
        </div>
    </div>
</section>
${contactSection('/', 'Talk to us', 'Plan a site visit', 'Tell us what you are looking for – our team will call you back with options, prices and a convenient visit time.', true)}`;
  add('/', { title: `Govianu – Homes, Commercial Spaces, Plots & Estates in Bengaluru | ${C.PHONE.slice(3)}`, desc: `Govianu builds boutique homes, commercial spaces, approved plots and coffee estates across Bengaluru, Mysuru, Chikmagalur and Tumakuru – since 2010. Call ${C.PHONE_TXT}.`, body, cur: 'home', cls: 'home' });
}

// listings: /projects/ and /projects/<filter>/
{
  const names = { ongoing: 'Ongoing projects', completed: 'Completed projects', upcoming: 'Upcoming projects', residential: 'Residential projects', commercial: 'Commercial spaces', land: 'Plots & land', estate: 'Estate & resort' };
  for (const [c, s] of Object.entries(CITIES)) names[s] = 'Projects in ' + c;
  for (const f of ['', ...STATUSES, ...CATS, ...Object.values(CITIES)]) {
    const t = names[f] || 'All projects';
    const cur = ['commercial', 'land'].includes(f) ? f : f === 'estate' ? 'investors' : 'residential';
    const body = `<h1 class="gv-sr">${esc(t)}</h1>
${finder(f, '')}
${showcase(showcaseItems(f, 8), '', 'featured')}
<section class="gv-sec gv-contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info">
            <p class="gv-eyebrow">Need help choosing?</p>
            <h2>Tell us what you need</h2>
            <p>Share your preferred area, home size and budget – we will suggest the projects that fit and arrange a site visit.</p>
            <p><a class="gv-btn gv-btn--outline" href="tel:${C.PHONE}">${icon('phone')} Call ${esc(C.PHONE_TXT)}</a></p>
        </div>
        ${enquiryForm(url(f))}
    </div>
</section>`;
    add(url(f), { title: `${t} – Govianu`, desc: `${t} by Govianu – prices, photos, brochures and site visits. Call ${C.PHONE_TXT}.`, body, cur, cls: 'gv-is-projects' });
  }
}

// project pages
for (const p of D.projects) {
  const n = imgs(p).length, waLink = wa(`Hi Govianu, I am interested in ${p.name} (${p.area}). Please share details.`), price = priceShort(p);
  const similar = D.projects.filter((x) => x.slug !== p.slug && x.available && (x.city === p.city || x.cat === p.cat)).sort((a, b) => (imgs(b).length > 0) - (imgs(a).length > 0));
  const tabs = { overview: 'Overview' }; if (n) tabs.gallery = 'Gallery'; if ((p.highlights || []).length) tabs.amenities = 'Amenities'; tabs.location = 'Location'; tabs.brochure = 'Brochure';
  const b = p.brochure || null, hasB = Boolean(b && b.id);
  const intro = b && b.intro ? b.intro : `The brochure has the plans, specifications and location details of ${p.name}.`;
  const points = (b && b.points && b.points.length ? b.points : [...(p.highlights || []), ...(p.facts || [])].slice(0, 5)).filter((t) => !NO_PRICE.test(t));
  const th = img(p, 0, true);
  const cur = ['commercial', 'land'].includes(p.cat) ? p.cat : p.cat === 'estate' ? 'investors' : 'residential';
  const body = `${n ? hero(projectSlides(p)) : `<section class="gv-phero gv-phero--plain">
    <div class="gv-wrap gv-phero__in">
        <span class="gv-ribbon gv-ribbon--${esc(p.status)}">${esc(statusLabel(p.status) + (p.handover ? ' · ' + p.handover : ''))}</span>
        <h1>${esc(p.name)}</h1>
        <p class="gv-phero__tag">${esc(p.tagline)}</p>
        <p class="gv-phero__loc">${icon('pin')} ${esc(p.address)}</p>
        ${price ? `<p class="gv-phero__price">${esc(price)}</p>` : ''}
        <div class="gv-hero__btns">
            <a class="gv-btn gv-btn--gold gv-btn--lg js-enquire" href="#enquire" data-project="${esc(p.name)}">Book a site visit</a>
            <a class="gv-btn gv-btn--glass gv-btn--lg" href="${esc(waLink)}" target="_blank" rel="noopener">${icon('wa')} WhatsApp</a>
            <a class="gv-btn gv-btn--glass gv-btn--lg" href="tel:${C.PHONE}">${icon('phone')} Call ${esc(C.PHONE_TXT)}</a>
        </div>
    </div>
</section>`}
<section class="gv-keybar">
    <div class="gv-wrap gv-keybar__grid">
        <div><span>Property type</span><strong>${esc(p.type)}</strong></div>
        ${p.config ? `<div><span>Configuration</span><strong>${esc(p.config)}</strong></div>` : ''}
        <div><span>Location</span><strong>${esc(where(p))}</strong></div>
        ${p.price ? `<div><span>Price</span><strong>${POR}</strong></div>` : ''}
        ${p.handover ? `<div><span>Status</span><strong>${esc(p.handover)}</strong></div>` : ''}
    </div>
</section>
<nav class="gv-ptabs" aria-label="Project sections">
    <div class="gv-wrap gv-ptabs__in">
        ${Object.entries(tabs).map(([k, v]) => `<a href="#${k}">${esc(v)}</a>`).join('')}
        <a class="gv-ptabs__cta js-enquire" href="#enquire" data-project="${esc(p.name)}">Enquire now</a>
    </div>
</nav>
<div class="gv-wrap gv-pbody">
    <div class="gv-pmain">
        <section class="gv-block" id="overview">
            <p class="gv-eyebrow">Overview</p>
            <h2>${esc(p.name)}</h2>
            <p class="gv-lead">${esc(`${p.tagline}. ${p.type} in ${where(p)}.`)}</p>
            ${(p.facts || []).length ? `<div class="gv-facts">${p.facts.map((f) => `<div class="gv-fact">${icon('check')}<span>${esc(f)}</span></div>`).join('')}</div>` : ''}
        </section>
        ${n ? `<section class="gv-block" id="gallery">
            <p class="gv-eyebrow">Gallery</p>
            <h2>Take a look</h2>
            <div class="gv-gallery">
                ${imgs(p).map((_, i) => `<button type="button" class="gv-gallery__item${i === 0 ? ' is-big' : ''}" data-full="${esc(img(p, i))}" data-i="${i}"><img src="${esc(img(p, i, i !== 0))}" alt="${esc(`${p.name} – image ${i + 1}`)}" loading="lazy"><span class="gv-gallery__zoom">${icon('search')}</span></button>`).join('\n')}
            </div>
            <p class="gv-note">${p.ai ? 'Representative image only – actual project photos coming soon.' : 'Images are artist\'s impressions or actual photos, for illustration.'}</p>
        </section>` : ''}
        ${(p.highlights || []).length ? `<section class="gv-block" id="amenities">
            <p class="gv-eyebrow">Amenities</p>
            <h2>Highlights &amp; amenities</h2>
            <ul class="gv-amen">${p.highlights.map((h) => `<li>${icon('check')}<span>${esc(h)}</span></li>`).join('')}</ul>
        </section>` : ''}
        <section class="gv-block" id="location">
            <p class="gv-eyebrow">Location</p>
            <h2>Where it is</h2>
            ${(p.nearby || []).length ? `<ul class="gv-near">${p.nearby.map((h) => `<li>${icon('pin')} ${esc(h)}</li>`).join('')}</ul>` : ''}
            <div class="gv-map"><iframe src="${esc(mapEmbed(p.address))}" loading="lazy" title="Map – ${esc(p.name)}" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
            ${p.map ? `<p><a class="gv-btn gv-btn--outline" href="${esc(p.map)}" target="_blank" rel="noopener">${icon('pin')} Open in Google Maps</a></p>` : ''}
        </section>
        <section class="gv-block" id="brochure">
            <p class="gv-eyebrow">Brochure</p>
            <h2>Project brochure</h2>
            <div class="gv-bro">
                <div class="gv-bro__sum">
                    <div class="gv-bro__head">
                        <div class="gv-bro__cover"${th ? ` style="background-image:url('${esc(th)}')"` : ''}>
                            <span class="gv-bro__badge">PDF${hasB && b.pages ? ` · ${parseInt(b.pages, 10)} pages` : ''}</span>
                        </div>
                        <p>${esc(intro)}</p>
                    </div>
                    ${points.length ? `<ul class="gv-bro__list">${points.map((pt) => `<li>${icon('check')}<span>${esc(pt)}</span></li>`).join('')}</ul>` : ''}
                </div>
                <div class="gv-bro__cta">
                    <span class="gv-bro__ic">${icon('form')}</span>
                    <h3>Get the full brochure</h3>
                    <p>${hasB ? 'Fill in the enquiry form with your name, mobile and email – the brochure opens straight away.' : 'Fill in the enquiry form with your name, mobile and email – our team will send you the brochure.'}</p>
                    <button type="button" class="gv-btn gv-btn--gold gv-btn--lg js-bro-go" data-slug="${esc(p.slug)}" data-file="${hasB ? 1 : 0}"${hasB ? ` data-fileid="${esc(b.id)}"` : ''}>${icon('arrow')} ${hasB ? 'Download brochure' : 'Request the brochure'}</button>
                </div>
            </div>
        </section>
    </div>
    <aside class="gv-pside">
        <div class="gv-pside__sticky">
            ${enquiryForm(url(p.slug), p.slug, 'enquire', `Interested in ${p.name}?`)}
            <div class="gv-pside__quick">
                <a class="gv-btn gv-btn--dark" href="tel:${C.PHONE}">${icon('phone')} Call ${esc(C.PHONE_TXT)}</a>
                <a class="gv-btn gv-btn--wa" href="${esc(waLink)}" target="_blank" rel="noopener">${icon('wa')} WhatsApp</a>
            </div>
        </div>
    </aside>
</div>
${n ? `<div class="gv-lightbox" hidden>
    <button type="button" class="gv-lightbox__x" aria-label="Close">${icon('close')}</button>
    <button type="button" class="gv-lightbox__nav gv-lightbox__prev" aria-label="Previous">${icon('left')}</button>
    <img src="" alt="${esc(p.name)}">
    <button type="button" class="gv-lightbox__nav gv-lightbox__next" aria-label="Next">${icon('right')}</button>
</div>` : ''}
${similar.length ? `<section class="gv-sec gv-sec--alt">
    <div class="gv-wrap">
        <div class="gv-sec__head"><p class="gv-eyebrow">You may also like</p><h2>More projects</h2></div>
        <div class="gv-grid">${similar.slice(0, 3).map(card).join('\n')}</div>
    </div>
</section>` : ''}`;
  add(url(p.slug), { title: `${p.name} – ${p.area} | Govianu`, desc: `${p.name}: ${p.tagline}. ${p.type} in ${where(p)}. Photos, amenities, location and brochure.`, body, cur, cls: 'gv-is-project', slug: p.slug, image: img(p, 0) });
}

// about
{
  const p = project('grace-garden');
  const body = `${pagehead('About', 'About Govianu', 'Building boutique homes and commercial spaces in Bengaluru since 2010.')}
<section class="gv-about">
    <div class="gv-wrap gv-about__in">
        <div class="gv-about__text">
            <p class="gv-eyebrow">Who we are</p>
            <h2>Thoughtful buildings in the city's best addresses</h2>
            <p>Govianu Wealth Management Pvt Ltd is a diversified enterprise with a strong legacy in real estate development, property management and hospitality. Established in 2010, the Govianu Group has grown into a respected name across residential, commercial and hospitality segments, delivering projects defined by quality construction, thoughtful design and timely execution.</p>
            <p>The Group has developed and managed projects across Bengaluru, Mysuru, Chikkamagaluru and Tumakuru – over one million square feet completed, and another million square feet under various stages of construction. Our buildings are small by design – few homes per floor and open space on three sides – so every family gets light, air and privacy.</p>
            <ul class="gv-ticks">
                <li>${icon('check')} ${nCompleted()} completed projects</li>
                <li>${icon('check')} OC and CC approved buildings</li>
                <li>${icon('check')} Transparent pricing, documents shared before booking</li>
            </ul>
            <p><a class="gv-btn gv-btn--gold" href="${url()}">See our projects</a></p>
        </div>
        <div class="gv-about__img">${p && img(p, 0) ? `<img src="${img(p, 0)}" alt="${esc(p.name)}" loading="lazy">` : ''}</div>
    </div>
</section>
<section class="gv-ipillars">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">What drives us</p><h2>Vision, mission and philosophy</h2></div>
        <div class="gv-ipillars__grid">
            ${pillars([['home', 'Our vision', 'To be a trusted and future-ready real estate development group that creates enduring spaces through quality construction, thoughtful design and ethical practices – shaping sustainable communities that enhance lifestyles and generate long-term value.'],
    ['check', 'Our mission', 'To deliver high-quality developments that create enduring value and positive impact – using global best practices, advanced construction methods and deep market understanding, efficiently and responsibly.'],
    ['form', 'Our philosophy', 'Success is measured by the trust and satisfaction of those we serve. Long-term relationships are built through integrity, clarity and respect, and customer success is central to every decision we make.']])}
        </div>
    </div>
</section>
${contactSection('/about-us/', 'Talk to us', 'Visit a Govianu project', 'Our team will call you back and plan a site visit at your convenience.')}`;
  add('/about-us/', { title: 'About us | Govianu Wealth Management', desc: 'Govianu Wealth Management – real estate development, property management and hospitality since 2010, with over one million sq ft delivered across Bengaluru, Mysuru, Chikmagalur and Tumakuru.', body, cur: 'about', cls: 'page' });
}

// contact
add('/contact-us/', {
  title: 'Contact us | Govianu', desc: `Call ${C.PHONE_TXT}, WhatsApp or visit the Govianu office in Sadashivnagar, Bengaluru.`, cur: 'contact', cls: 'page',
  body: `${pagehead('Contact', 'Contact us', 'Call, WhatsApp or send us your enquiry – we usually call back within a few hours.')}
<section class="gv-sec gv-contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info">
            <h2>Govianu office</h2>
            ${contactList()}
            <div class="gv-map"><iframe src="${esc(mapEmbed('Govianu, ' + C.ADDRESS))}" loading="lazy" title="Govianu office map"></iframe></div>
        </div>
        ${enquiryForm('/contact-us/')}
    </div>
</section>`,
});

// investors
{
  const body = `<section class="gv-ihero" style="background-image:url('/assets/img/site/govianu-ace-grand-004.jpg')">
    <div class="gv-wrap gv-ihero__in">
        <p class="gv-eyebrow">Investment partnership</p>
        <h1>Investing in tomorrow's homes, today</h1>
        <p>Govianu Wealth Management Private Limited offers partnership opportunities in carefully selected real estate, hospitality and estate projects – built for asset-backed growth, transparency and long-term value.</p>
        <div class="gv-hero__btns">
            <a class="gv-btn gv-btn--gold gv-btn--lg js-enquire" href="#enquire" data-project="Investment partnership">Talk to our team</a>
            <a class="gv-btn gv-btn--glass gv-btn--lg" href="#opportunities">See opportunities</a>
        </div>
    </div>
</section>
<section class="gv-stats gv-stats--tight">
    <div class="gv-wrap gv-stats__grid">
        <div><strong>2010</strong><span>Building since</span></div>
        <div><strong>1M+</strong><span>Sq ft delivered</span></div>
        <div><strong>${nCompleted()}</strong><span>Completed projects</span></div>
        <div><strong>${nActive()}</strong><span>Ongoing &amp; upcoming</span></div>
        <div><strong>4</strong><span>Cities</span></div>
    </div>
</section>
<section class="gv-ipillars">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Partnership overview</p><h2>Why partner with Govianu</h2></div>
        <div class="gv-ipillars__grid">
            ${pillars([['check', 'Why invest with Govianu', ['Asset-backed real estate and hospitality projects', 'Structured partnership and joint venture models', 'Transparent agreements and clear exit strategies', 'Experienced project planning and execution', 'Quality construction and timely delivery']],
    ['home', 'What we bring', ['Project feasibility and concept development', 'Architectural planning and approvals', 'Construction and project management', 'Marketing, sales and handover support']],
    ['form', 'Transparency & compliance', ['Clearly defined partnership structures', 'Milestone-based development approach', 'Documented agreements and disclosures', 'Ethical and professional execution']]], true)}
        </div>
    </div>
</section>
<section class="gv-igallery">
    <div class="gv-wrap gv-igallery__grid">
        ${['investment-opportunity_govianu', 'best-investment-plans_govianu', 'investment-overview_govianu'].map((f) => `<img class="gv-reveal" src="/assets/img/site/${f}.jpg" alt="Govianu investment partnership" loading="lazy">`).join('\n')}
    </div>
</section>
<div id="opportunities"></div>
${showcase(showcaseItems(['svaasa', 'jaganathapura-land', 'antharasanahalli-plots', 'belagumba-plots', 'gm-govianu', 'design-pro']))}
<section class="gv-ibook">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Partnership details</p><h2>Read the investment brochure</h2></div>
        <p class="gv-center"><a class="gv-btn gv-btn--gold gv-btn--lg" href="/assets/docs/govianu-investment-partnership.pdf" target="_blank" rel="noopener">${icon('form')} Open the brochure (PDF)</a></p>
        <p class="gv-inote"><b>Note:</b> Govianu does not provide financial or banking services, loans or financial advice. All opportunities are linked to real assets and project-based development.</p>
    </div>
</section>
<section class="gv-sec gv-contact">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info">
            <p class="gv-eyebrow">Talk to us</p>
            <h2>Discuss a partnership</h2>
            <p>Share your interest and our team will call you with the current opportunities, documents and site visits.</p>
            ${contactList()}
        </div>
        ${enquiryForm('/investment-partnership-opportunities/', '', 'enquire', 'Investment enquiry')}
    </div>
</section>`;
  add('/investment-partnership-opportunities/', { title: 'Investment Partnership Opportunities | Govianu', desc: 'Asset-backed investment partnerships in real estate, hospitality and coffee estate projects with Govianu Wealth Management.', body, cur: 'investors', cls: 'page', image: '/assets/img/site/govianu-ace-grand-004.jpg' });
}

// joint venture
{
  const f = (name, label, req = true, type = 'text', ph = '') => `<label><span>${esc(label)}${req ? ' *' : ''}</span><input type="${type}" name="${name}"${req ? ' required' : ''} maxlength="300"${ph ? ` placeholder="${esc(ph)}"` : ''}></label>`;
  const sv = project('svaasa');
  const body = `<section class="gv-ihero" style="background-image:url('${sv && img(sv, 0) ? img(sv, 0) : '/assets/img/site/govianu-ace-grand-004.jpg'}')">
    <div class="gv-wrap gv-ihero__in">
        <p class="gv-eyebrow">Joint venture</p>
        <h1>Partner with Govianu on your land</h1>
        <p>We believe in collaborative growth through joint ventures – bringing together landowners, investors and development expertise to create high-value real estate and hospitality projects with transparent structures and shared success.</p>
        <div class="gv-hero__btns">
            <a class="gv-btn gv-btn--gold gv-btn--lg" href="#jv-form">Submit your property</a>
            <a class="gv-btn gv-btn--glass gv-btn--lg" href="tel:${C.PHONE}">${icon('phone')} Call ${esc(C.PHONE_TXT)}</a>
        </div>
    </div>
</section>
<section class="gv-stats gv-stats--tight">
    <div class="gv-wrap gv-stats__grid" style="grid-template-columns:repeat(3,1fr)">
        <div><strong>50 ft+</strong><span>Road width preferred for high-rise access</span></div>
        <div><strong>Fair</strong><span>Standard sharing model, fully transparent</span></div>
        <div><strong>48 hrs</strong><span>LOI prepared after a successful property briefing</span></div>
    </div>
</section>
<section class="gv-ipillars">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Our joint venture models</p><h2>How we work with you</h2>
            <p>A joint venture with Govianu is a partnership where each party contributes its strength – land, capital, project execution or domain expertise – to develop profitable, lasting real estate.</p></div>
        <div class="gv-ipillars__grid">
            ${pillars([['home', 'Landowner – developer', 'Unlock the full value of your land without selling it. Govianu manages planning, approvals, construction, marketing and execution; returns are shared as per the agreed JV structure.'],
    ['check', 'Investor – developer', 'Investors take part in selected projects by contributing capital or resources and share in the project\'s growth, value appreciation and defined returns.'],
    ['pin', 'Hospitality & estates', 'JV opportunities in resort and coffee estate developments, such as Svaasa Resort Villas – real estate development with long-term hospitality value.']])}
        </div>
        <div class="gv-ipillars__grid">
            ${pillars([['arrow', 'Why partner with Govianu?', ['Proven development and execution capability', 'Transparent JV agreements and milestone-based planning', 'Quality construction and timely delivery', 'Asset-backed projects with long-term value creation', 'A collaborative approach aligned with partner interests']],
    ['form', 'What we handle', ['Project feasibility and concept planning', 'Design coordination and approvals', 'Construction and project management', 'Marketing, sales and handover support']],
    ['check', 'Important', ['Govianu Wealth Management does not provide financial or banking services', 'We do not offer loans or funding', 'We work only on real estate development and joint venture partnerships']]], true)}
        </div>
    </div>
</section>
<section class="gv-sec gv-contact" id="jv-form">
    <div class="gv-wrap gv-contact__in">
        <div class="gv-contact__info">
            <p class="gv-eyebrow">Start a proposal</p>
            <h2>Joint venture proposal – property details</h2>
            <p>If you own land, represent an investment group or want to take part in a structured joint venture, share the details and our team will get back to you. You can send documents on WhatsApp or email after submitting.</p>
            ${contactList()}
        </div>
        <form class="gv-form gv-form--jv" id="enquire" method="post" action="${esc(FORM_URL)}">
            <h3 class="gv-form__title">Property details</h3>
            <p class="gv-form__ok" hidden>Thank you! Our team will review your proposal and call you.</p>
            <p class="gv-form__err" hidden>Please fill in the required fields with a valid 10-digit mobile number.</p>
            ${hidden('/jv-property/', '<input type="hidden" name="kind" value="jv"><input type="hidden" name="gv_project" value="Joint venture proposal">')}
            ${f('x_property_type', 'Property type', true, 'text', 'Land, building, estate…')}
            ${f('x_land_area', 'Land area', true, 'text', 'e.g. 1 acre / 12,000 sq ft')}
            ${f('x_road_width', 'Connecting road width', true, 'text', 'e.g. 60 ft')}
            ${f('x_sharing_ratio', 'Sharing ratio', true, 'text', 'e.g. 60:40')}
            ${f('x_expected_advance', 'Expected advance', true)}
            ${f('x_goodwill', 'Goodwill component', false)}
            ${f('x_site_location', 'Site location', true)}
            ${f('x_maps_pin', 'Google Maps pin', false, 'url', 'https://maps.app.goo.gl/…')}
            <label><span>Name *</span><input type="text" name="gv_name" required maxlength="80" autocomplete="name"></label>
            <label><span>Mobile number *</span><input type="tel" name="gv_phone" required pattern="[0-9+ ]{10,15}" maxlength="15" autocomplete="tel"></label>
            <label><span>Email *</span><input type="email" name="gv_email" required maxlength="120" autocomplete="email"></label>
            <label><span>LOI requirement *</span><select name="x_loi" required><option value="">Choose</option><option>Need to prepare</option><option>Already available</option><option>Not required at this stage</option></select></label>
            <label class="gv-form__full"><span>Strategic briefing *</span><textarea name="gv_msg" rows="4" maxlength="1000" required placeholder="Anything we should know – approvals, current use, timelines…"></textarea></label>
            ${CAPTCHA}
            <button type="submit" class="gv-btn gv-btn--gold">Submit proposal</button>
            <p class="gv-form__note">By submitting, you confirm the details are accurate and agree to be contacted about this proposal. <a href="/privacy-policy/">Privacy policy</a></p>
        </form>
    </div>
</section>`;
  add('/jv-property/', { title: 'Joint Venture with Govianu | Landowner & Investor JV', desc: 'Partner with Govianu on your land: landowner, investor and hospitality joint ventures with transparent sharing and LOIs within 48 hours.', body, cur: 'investors', cls: 'page' });
}

// careers: the teams we hire for → the 3 application forms on the Hub
{
  const TEAMS = [
    ['sales', 'Sales', 'Call and meet home buyers and investors, take them on site visits and close bookings.'],
    ['architecture', 'Architecture', 'Plan and draw residential and commercial buildings, from concept to working drawings and approvals.'],
    ['siteeng', 'Site Engineering', 'Run our construction sites – drawings, quantities, quality, labour and contractors.'],
    ['hrop', 'HR & Operations', 'Find and look after our people, and keep the office and operations running smoothly.'],
    ['legal', 'Legal', 'Title checks, agreements, RERA, registrations, approvals and court matters.'],
    ['digital', 'Digital Marketing', 'Social media, ads, content and video that bring in real leads.'],
    ['webdev', 'Web Development', 'Build and run our websites and the tools our team uses every day.'],
    ['accounts', 'Accounts', 'Books, GST, TDS, payments and the numbers behind every project.'],
  ];
  const apply = (k) => `${APPLY_URL}?dept=${k}`;
  const body = `${pagehead('Careers', 'Build your career with Govianu', 'Join the Bengaluru team that designs, builds and sells homes and commercial spaces – since 2010.')}
<style>
.gv-teams{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}.gv-team{background:#fff;border:1px solid var(--line);border-radius:16px;padding:24px 22px;display:flex;flex-direction:column;gap:10px;box-shadow:0 10px 30px rgba(0,0,0,.05);transition:transform .15s,box-shadow .15s}
.gv-team:hover{transform:translateY(-3px);box-shadow:0 18px 40px rgba(0,0,0,.1)}.gv-team h3{margin:0;font-size:20px}.gv-team p{margin:0;color:var(--muted);flex:1}.gv-team .gv-btn{align-self:flex-start}
.gv-hsteps{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;counter-reset:s}.gv-hstep{background:var(--navy);color:#fff;border-radius:16px;padding:24px 22px;position:relative}.gv-hstep:before{counter-increment:s;content:counter(s);display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:var(--gold);color:var(--navy);font-weight:800;margin-bottom:14px}
.gv-hstep h3{color:#fff;font-size:18px;margin:0 0 6px}.gv-hstep p{margin:0;opacity:.8;font-size:15px}
@media(max-width:1000px){.gv-teams,.gv-hsteps{grid-template-columns:repeat(2,1fr)}}@media(max-width:600px){.gv-teams,.gv-hsteps{grid-template-columns:1fr}}
</style>
<section class="gv-ipillars">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Why work with us</p><h2>Real projects, real responsibility</h2></div>
        <div class="gv-ipillars__grid">
            ${pillars([['home', 'Work on real buildings', 'From buying the land to handing over the keys – you see every stage of a project across Bengaluru, Mysuru, Chikmagalur and Tumakuru.'],
    ['check', 'Learn on the job', 'Training for the skills you want to grow, and senior people who take time to teach.'],
    ['form', 'Grow with us', 'A growing group with new projects every year – good work is noticed and rewarded.']])}
        </div>
    </div>
</section>
<section class="gv-sec gv-sec--alt" id="teams">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">Teams we hire for</p><h2>Choose your team and apply</h2><p>Applying takes about 10 minutes on your phone.</p></div>
        <div class="gv-teams">
${TEAMS.map(([k, n, t]) => `            <div class="gv-team gv-reveal"><h3>${esc(n)}</h3><p>${esc(t)}</p><a class="gv-btn gv-btn--gold" href="${esc(apply(k))}">Apply now</a></div>`).join('\n')}
        </div>
    </div>
</section>
<section class="gv-sec">
    <div class="gv-wrap">
        <div class="gv-sec__head gv-reveal"><p class="gv-eyebrow">How it works</p><h2>From application to offer</h2></div>
        <div class="gv-hsteps">
            <div class="gv-hstep gv-reveal"><h3>Interview &amp; background form</h3><p>Tell us about yourself, your education, your work and what you know about our field.</p></div>
            <div class="gv-hstep gv-reveal"><h3>Self-assessment</h3><p>Rate your own skills for the team you chose – it helps us plan your training.</p></div>
            <div class="gv-hstep gv-reveal"><h3>Networking form</h3><p>Who you know in the industry and how you would use your network.</p></div>
            <div class="gv-hstep gv-reveal"><h3>Interview</h3><p>Our HR team calls you to fix an interview with the team lead.</p></div>
        </div>
    </div>
</section>
<section class="gv-cta">
    <div class="gv-wrap gv-cta__in">
        <div><h2>Not sure which team fits you?</h2><p>Apply anyway – we will find the right place for you.</p></div>
        <div class="gv-cta__btns"><a class="gv-btn gv-btn--dark" href="${esc(APPLY_URL)}?dept=other">Apply now</a></div>
    </div>
</section>`;
  add('/careers/', { title: 'Careers at Govianu | Jobs in real estate, Bengaluru', desc: 'Join Govianu: jobs in sales, architecture, site engineering, HR, legal, digital marketing, web development and accounts in Bengaluru. Apply online in 10 minutes.', body, cur: 'careers', cls: 'page' });
}

// privacy
add('/privacy-policy/', {
  title: 'Privacy policy | Govianu', desc: 'How Govianu Wealth Management handles information on govianu.com.', cls: 'page',
  body: `${pagehead('Privacy policy', 'Website privacy policy')}
<section class="gv-sec"><div class="gv-wrap gv-content">
<p>The website of Govianu Wealth Management Pvt. Ltd. (GOVIANU) is govianu.com. We respect your privacy and consider it an important element of our business. We do not collect personal information about you when you visit our website unless you volunteer to provide that information to us.</p>
<h3>Information collected and stored automatically</h3>
<p>If you visit our website just to browse, read pages or download information, we gather and store certain information about your visit automatically. This may include the type of browser and operating system you use, the domain name of your Internet service provider, the date and time of your visit and the pages you visit. We use this non-personally identifiable information to improve our website and give you a better browsing experience.</p>
<h3>Personal information collected</h3>
<p>We collect personal information only if you provide it voluntarily, for example through an enquiry or brochure form. It may include your name, phone number, e-mail address and your interest in our properties or services. The information you provide is not given or sold to any private organization or private persons. It is collected and stored to respond to your request, which is primarily property related. No information will be shared with any third party.</p>
<h3>Arbitration</h3>
<p>All disputes and differences between the parties, including the interpretation of any provision of this Agreement, shall be referred to the sole arbitration of a person nominated by GOVIANU, and the provisions of the Arbitration and Conciliation Act, 1996 will apply to such arbitral proceedings.</p>
<h3>Terms of use – copyright</h3>
<p>Unless otherwise specifically noted, the copyright in all images, text and material on the site belongs to and vests with GOVIANU. Unauthorised reproduction of any text, image or other material without the prior written permission of GOVIANU in any form, printed or electronic, is strictly prohibited.</p>
<h3>Applicable law and jurisdiction</h3>
<p>This Agreement shall be governed by and construed in accordance with the applicable laws in India. It shall be deemed to have been entered into in Bengaluru, India, and the courts in Bengaluru alone will have exclusive jurisdiction over any proceedings relating to it.</p>
</div></section>`,
});

// 404
add('/404.html', {
  title: 'Page not found | Govianu', desc: 'This page has moved.', cls: 'page error404', noindex: true,
  body: `${pagehead('Not found', 'Page not found', 'The page you are looking for has moved.')}
<section class="gv-sec"><div class="gv-wrap gv-center"><a class="gv-btn gv-btn--gold" href="${url()}">See all projects</a> <a class="gv-btn gv-btn--outline" href="/">Go to home page</a></div></section>`,
});

// old WordPress links → new pages (a tiny page that forwards at once; works on any web server)
const redirects = {
  '/our-projects/': url(), '/upcoming-projects/': url('upcoming'), '/createstatues/completed-project/': url('completed'), '/createstatues/ongoing-projects/': url('ongoing'),
  '/properties/': url(), '/home/': '/', '/about/': '/about-us/', '/contact/': '/contact-us/',
};
for (const [from, to] of Object.entries(D.moved)) redirects[url(from)] = url(to);
for (const p of D.projects) { if (p.old) redirects[`/properties/${p.old}/`] = url(p.slug); redirects[`/properties/${p.slug}/`] = url(p.slug); }
const redirectPage = (to) => `<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Moved – Govianu</title><link rel="canonical" href="${SITE}${to}"><meta name="robots" content="noindex"><meta http-equiv="refresh" content="0; url=${to}"><script>location.replace(${JSON.stringify(to)}+location.hash)</script></head><body><p>This page has moved: <a href="${to}">${SITE}${to}</a></p></body></html>\n`;

/* ---------- write ---------- */
function copyDir(a, b) { fs.mkdirSync(b, { recursive: true }); for (const e of fs.readdirSync(a, { withFileTypes: true })) { if (e.name.startsWith('.')) continue; const s = path.join(a, e.name), d = path.join(b, e.name); if (e.isDirectory()) copyDir(s, d); else fs.copyFileSync(s, d); } }
function write(pth, html) { const f = pth.endsWith('.html') ? path.join(OUT, pth) : path.join(OUT, pth, 'index.html'); fs.mkdirSync(path.dirname(f), { recursive: true }); fs.writeFileSync(f, html); }

if (fs.existsSync(OUT)) fs.rmSync(OUT, { recursive: true, force: true });
fs.mkdirSync(OUT, { recursive: true });
for (const pg of pages) write(pg.path, pg.html);
let nRedirects = 0;
for (const [from, to] of Object.entries(redirects)) if (!pages.some((p) => p.path === from)) { write(from, redirectPage(to)); nRedirects++; }
copyDir(path.join(ROOT, 'assets/img'), path.join(OUT, 'assets/img'));
copyDir(path.join(ROOT, 'assets/docs'), path.join(OUT, 'assets/docs'));
fs.mkdirSync(path.join(OUT, 'assets', VER), { recursive: true });
fs.copyFileSync(path.join(ROOT, 'assets/css/main.css'), path.join(OUT, 'assets', VER, 'main.css'));
fs.copyFileSync(path.join(ROOT, 'assets/js/main.js'), path.join(OUT, 'assets', VER, 'main.js'));
const today = new Date().toISOString().slice(0, 10);
fs.writeFileSync(path.join(OUT, 'sitemap.xml'), `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${pages.filter((p) => !p.path.endsWith('.html')).map((p) => `<url><loc>${SITE}${p.path}</loc><lastmod>${today}</lastmod></url>`).join('\n')}\n</urlset>\n`);
fs.writeFileSync(path.join(OUT, 'robots.txt'), `User-agent: *\nAllow: /\nSitemap: ${SITE}/sitemap.xml\n`);
fs.copyFileSync(path.join(__dirname, 'htaccess'), path.join(OUT, '.htaccess'));
fs.writeFileSync(path.join(OUT, 'build.txt'), `govianu.com static build ${new Date().toISOString()} · assets ${VER} · ${pages.length} pages\n`);
console.log(`built ${pages.length} pages + ${nRedirects} old links -> ${OUT} (assets ${VER})`);

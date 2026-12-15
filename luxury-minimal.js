/* 35 Frames Photography - Luxury Minimal homepage behaviour */
(function () {
  'use strict';

  var PREVIEW = !!window.SF_PREVIEW;
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Tracking ---------- */
  function track(name, params) {
    if (PREVIEW) return;
    try { if (typeof window.gtag === 'function') window.gtag('event', name, params || {}); } catch (e) {}
  }
  function saveClick(type) {
    if (PREVIEW) return;
    try {
      fetch('/api/enquiries.php?action=save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ type: type, name: 'Unknown', source: 'homepage', page: location.pathname }),
        keepalive: true
      }).catch(function () {});
    } catch (e) {}
  }

  function where(a) {
    var box = a.closest('section, footer, header, .mobile-bar, .wa-pill, .mobile-menu');
    if (!box) return 'page';
    return box.id || (box.className || '').split(' ')[0] || box.tagName.toLowerCase();
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a');
    if (!a) return;
    var href = a.getAttribute('href') || '';
    if (href.indexOf('tel:') === 0) {
      track('generate_lead', { method: 'call' });   // existing lead event, kept for Google Ads
      track('call_click', { location: where(a) });
      saveClick('call');
    } else if (href.indexOf('wa.me') !== -1) {
      track('generate_lead', { method: 'whatsapp' });
      track('whatsapp_click', { location: where(a) });
      saveClick('whatsapp');
    }
    if (a.hasAttribute('data-cta')) track('cta_click', { location: a.getAttribute('data-cta') });
  });

  /* ---------- Header ---------- */
  var header = document.getElementById('siteHeader');
  function onScroll() {
    if (!header) return;
    header.classList.toggle('is-solid', window.scrollY > 80);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* More dropdown */
  var moreBtn = document.querySelector('.nav-more');
  var moreItem = moreBtn && moreBtn.closest('.nav-item-more');
  if (moreBtn && moreItem) {
    moreBtn.addEventListener('click', function () {
      var open = !moreItem.classList.contains('is-open');
      moreItem.classList.toggle('is-open', open);
      moreBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) {
      if (!moreItem.contains(e.target)) { moreItem.classList.remove('is-open'); moreBtn.setAttribute('aria-expanded', 'false'); }
    });
    moreItem.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { moreItem.classList.remove('is-open'); moreBtn.setAttribute('aria-expanded', 'false'); moreBtn.focus(); }
    });
  }

  /* Mobile menu */
  var menu = document.getElementById('mobileMenu');
  var openBtn = document.getElementById('menuOpen');
  var closeBtn = document.getElementById('menuClose');
  function focusables() { return menu.querySelectorAll('a[href], button:not([disabled])'); }
  function openMenu() {
    menu.hidden = false;
    document.body.classList.add('menu-open');
    openBtn.setAttribute('aria-expanded', 'true');
    requestAnimationFrame(function () {
      menu.classList.add('is-open');
      closeBtn.focus();
    });
  }
  function menuIsOpen() { return menu && menu.classList.contains('is-open'); }
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && menuIsOpen()) closeMenu();
  });
  function closeMenu() {
    menu.classList.remove('is-open');
    document.body.classList.remove('menu-open');
    openBtn.setAttribute('aria-expanded', 'false');
    setTimeout(function () { menu.hidden = true; }, reduceMotion ? 0 : 200);
    openBtn.focus();
  }
  if (menu && openBtn && closeBtn) {
    openBtn.addEventListener('click', openMenu);
    closeBtn.addEventListener('click', closeMenu);
    menu.addEventListener('click', function (e) { if (e.target.closest('a[href^="#"]')) closeMenu(); });
    menu.addEventListener('keydown', function (e) {
      if (e.key !== 'Tab') return;
      var f = focusables(); if (!f.length) return;
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });
  }

  /* ---------- Package buttons pre-select the form ---------- */
  var pkgSelect = document.getElementById('f-package');
  document.querySelectorAll('[data-package]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (pkgSelect) pkgSelect.value = btn.getAttribute('data-package');
    });
  });

  /* ---------- Enquiry form ---------- */
  var form = document.getElementById('enquiryForm');
  if (form) {
    var startedAt = Date.now();
    var dateInput = document.getElementById('f-date');
    var dateOpen = document.getElementById('f-date-open');
    var statusEl = document.getElementById('formStatus');
    var submitBtn = document.getElementById('enquirySubmit');
    var success = document.getElementById('formSuccess');

    if (dateOpen && dateInput) {
      dateOpen.addEventListener('change', function () {
        dateInput.required = !dateOpen.checked;
        dateInput.disabled = dateOpen.checked;
        if (dateOpen.checked) setError('date', false);
      });
    }

    function fieldOf(name) { var el = form.elements.namedItem(name); return el && el.closest ? el.closest('.field') : null; }
    function setError(name, on) {
      var f = fieldOf(name); if (!f) return;
      f.classList.toggle('has-error', !!on);
      var input = form.elements.namedItem(name);
      if (input && input.setAttribute) input.setAttribute('aria-invalid', on ? 'true' : 'false');
    }
    function phoneDigits() {
      var d = (form.elements.namedItem('phone').value || '').replace(/\D/g, '');
      if (d.length === 12 && d.indexOf('91') === 0) d = d.slice(2);
      if (d.length === 11 && d.charAt(0) === '0') d = d.slice(1);
      return d;
    }
    var checks = {
      name: function () { var v = form.elements.namedItem('name').value.trim(); return v.length >= 2 && v.length <= 100; },
      phone: function () { return /^[6-9]\d{9}$/.test(phoneDigits()); },
      email: function () { var v = form.elements.namedItem('email').value.trim(); return v === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); },
      date: function () { return (dateOpen && dateOpen.checked) || !!dateInput.value; },
      venue: function () { return form.elements.namedItem('venue').value.trim().length >= 2; },
      tradition: function () { return !!form.elements.namedItem('tradition').value; }
    };
    Object.keys(checks).forEach(function (name) {
      var el = form.elements.namedItem(name);
      if (el && el.addEventListener) el.addEventListener('blur', function () { if (el.value !== '') setError(name, !checks[name]()); });
    });

    function utm() {
      var p = new URLSearchParams(location.search), out = [];
      ['utm_source', 'utm_medium', 'utm_campaign', 'gclid'].forEach(function (k) { if (p.get(k)) out.push(k + '=' + p.get(k)); });
      return out.join('&');
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      statusEl.textContent = '';
      var firstBad = null;
      Object.keys(checks).forEach(function (name) {
        var ok = checks[name]();
        setError(name, !ok);
        if (!ok && !firstBad) firstBad = form.elements.namedItem(name);
      });
      if (firstBad) { firstBad.focus(); return; }

      var name = form.elements.namedItem('name').value.trim();

      // Bots fill the hidden field or submit instantly: show success, send nothing.
      if (form.elements.namedItem('website').value !== '' || Date.now() - startedAt < 3000) { showSuccess(name); return; }

      var events = Array.prototype.slice.call(form.querySelectorAll('input[name="events"]:checked')).map(function (c) { return c.value; });
      var pkg = form.elements.namedItem('package').value;
      var tradition = form.elements.namedItem('tradition').value;
      var lines = [
        'Wedding tradition: ' + tradition,
        'Events: ' + (events.length ? events.join(', ') : 'Not specified'),
        'Package: ' + (pkg || 'Not sure yet')
      ];
      var msg = form.elements.namedItem('message').value.trim();
      if (msg) lines.push('', msg);
      var dateValue = dateOpen && dateOpen.checked ? 'Not fixed yet' : dateInput.value;
      var source = (document.referrer || 'Direct') + (utm() ? ' | ' + utm() : '');

      var payload = {
        type: 'form',
        name: name,
        phone: '+91 ' + phoneDigits(),
        email: form.elements.namedItem('email').value.trim(),
        date: dateValue,
        venue: form.elements.namedItem('venue').value.trim(),
        service: 'Wedding - ' + tradition + (pkg ? ' - ' + pkg : ''),
        message: lines.join('\n'),
        source: source,
        page: location.pathname,
        website: ''
      };

      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending…';

      fetch('/api/enquiries.php?action=save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      }).then(function (r) {
        return r.json().catch(function () { return { success: r.ok }; }).then(function (j) { return { ok: r.ok, body: j }; });
      }).then(function (res) {
        if (res.ok && res.body && res.body.success !== false) {
          track('generate_lead', { method: 'form' });
          showSuccess(name);
        } else {
          fail(res.body && (res.body.error || (res.body.errors && Object.values(res.body.errors)[0])));
        }
      }).catch(function () { fail(); });
    });

    function fail(msg) {
      submitBtn.disabled = false;
      submitBtn.textContent = 'Send enquiry';
      statusEl.innerHTML = (msg ? msg + ' ' : 'Something went wrong. ') +
        'Please WhatsApp us on <a href="https://wa.me/919900491382" target="_blank" rel="noopener">+91 99004 91382</a>.';
    }
    function showSuccess(name) {
      form.hidden = true;
      var t = document.getElementById('successTitle');
      if (t) t.textContent = 'Thank you, ' + name.split(' ')[0] + '.';
      success.classList.add('is-visible');
      success.focus();
    }
  }

  /* ---------- Featured film: YouTube loads only after a click ---------- */
  var player = document.getElementById('filmPlayer');
  if (player) {
    var vid = player.getAttribute('data-video');
    var poster = player.querySelector('.film-poster');
    if (poster) poster.addEventListener('error', function () {
      if (poster.src.indexOf('maxresdefault') !== -1) poster.src = 'https://i.ytimg.com/vi/' + vid + '/hqdefault.jpg';
    });
    var playBtn = player.querySelector('.film-play');
    if (playBtn) playBtn.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + vid + '?autoplay=1&rel=0&modestbranding=1';
      f.title = (document.getElementById('filmTitle') || {}).textContent || 'Wedding film';
      f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      f.allowFullscreen = true;
      player.innerHTML = '';
      player.appendChild(f);
      track('film_play', { video: vid });
    });
  }

  /* ---------- Gentle reveal, once ---------- */
  var items = document.querySelectorAll('.reveal');
  if (reduceMotion || !('IntersectionObserver' in window)) {
    items.forEach(function (el) { el.classList.add('is-visible'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    items.forEach(function (el) { io.observe(el); });
  }
})();

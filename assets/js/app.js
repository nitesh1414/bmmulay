/* ==========================================================================
   B M Mulay & Co. — front-end behaviour
   Mobile menu sheet, sticky header, reveals, PWA install prompt,
   offline banner, lazy form guards.
   ========================================================================== */
(function () {
  'use strict';

  var doc = document;
  var root = doc.documentElement;

  /* ---------------------------- Mobile menu ---------------------------- */
  var menu = doc.querySelector('[data-mobile-menu]');
  var openBtn = doc.querySelector('[data-menu-open]');
  var closeBtn = doc.querySelector('[data-menu-close]');

  function openMenu() {
    if (!menu) return;
    menu.classList.add('is-open');
    menu.setAttribute('aria-hidden', 'false');
    doc.body.style.overflow = 'hidden';
    var first = menu.querySelector('a, button');
    if (first) first.focus({ preventScroll: true });
  }
  function closeMenu() {
    if (!menu) return;
    menu.classList.remove('is-open');
    menu.setAttribute('aria-hidden', 'true');
    doc.body.style.overflow = '';
  }
  if (openBtn) openBtn.addEventListener('click', openMenu);
  if (closeBtn) closeBtn.addEventListener('click', closeMenu);
  if (menu) {
    menu.addEventListener('click', function (e) {
      if (e.target === menu) closeMenu();
    });
  }
  doc.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeMenu();
  });

  /* --------------------------- Offline banner -------------------------- */
  // Defined early and called immediately: the banner markup ships hidden, so
  // without this a browser already offline would keep showing it.
  var offlineBanner = doc.querySelector('[data-offline-banner]');
  function onlineState() {
    if (!offlineBanner) return;
    offlineBanner.hidden = navigator.onLine;
    doc.documentElement.classList.toggle('is-offline', !navigator.onLine);
  }
  onlineState();
  window.addEventListener('online', function () { onlineState(); toast('Back online.'); });
  window.addEventListener('offline', onlineState);

  /* --------------------------- Sticky header --------------------------- */
  var header = doc.querySelector('[data-header]');
  if (header) {
    var lastY = window.scrollY;
    var ticking = false;
    var onScroll = function () {
      var y = window.scrollY;
      header.classList.toggle('is-stuck', y > 8);
      lastY = y;
      ticking = false;
    };
    window.addEventListener('scroll', function () {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(onScroll);
      }
    }, { passive: true });
    onScroll();
  }

  /* ------------------------------ Reveals ------------------------------ */
  var revealEls = Array.prototype.slice.call(doc.querySelectorAll('[data-reveal]'));
  if (revealEls.length) {
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var el = entry.target;
            var delay = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);
            setTimeout(function () { el.classList.add('is-visible'); }, delay);
            io.unobserve(el);
          }
        });
      }, { rootMargin: '0px 0px -6% 0px', threshold: 0 });

      // Tall sections never reach a higher threshold, so reveal as soon as any
      // part enters the viewport. The sweep below is the safety net for fast
      // scrolling (or a browser that reports intersections late).
      var revealInView = function () {
        revealEls.forEach(function (el) {
          if (el.classList.contains('is-visible')) return;
          var rect = el.getBoundingClientRect();
          if (rect.top < window.innerHeight && rect.bottom > 0) {
            el.classList.add('is-visible');
            io.unobserve(el);
          }
        });
      };

      revealEls.forEach(function (el) { io.observe(el); });
      window.addEventListener('scroll', revealInView, { passive: true });
      window.addEventListener('load', revealInView);
      setTimeout(revealInView, 700);
      window.addEventListener('pageshow', revealInView);
    } else {
      revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }
  }

  /* --------------------------- Form niceties --------------------------- */
  Array.prototype.forEach.call(doc.querySelectorAll('form[data-guard]'), function (form) {
    form.addEventListener('submit', function (event) {
      var btn = form.querySelector('button[type="submit"]');
      if (btn && !btn.dataset.busy) {
        btn.dataset.busy = '1';
        btn.dataset.label = btn.textContent;
        btn.textContent = 'Sending…';
        btn.disabled = true;
        // Re-enable if the request is blocked client side
        setTimeout(function () {
          if (btn.disabled) {
            btn.disabled = false;
            btn.textContent = btn.dataset.label;
            delete btn.dataset.busy;
          }
        }, 12000);
      }
      // Record submission time for the bot trap (only if empty)
      var stamp = form.querySelector('input[name="form_started_at"]');
      if (stamp && !stamp.value) stamp.value = Math.floor(Date.now() / 1000);
    });
  });

  // Stamp forms on first interaction for the timing trap
  Array.prototype.forEach.call(doc.querySelectorAll('input[name="form_started_at"]'), function (el) {
    if (!el.value) el.value = Math.floor(Date.now() / 1000);
  });

  /* ---------------------------- FAQ accordion -------------------------- */
  // Keep a single answer open per group on small screens for tidiness
  var faqGroups = doc.querySelectorAll('[data-faq-group]');
  Array.prototype.forEach.call(faqGroups, function (group) {
    group.addEventListener('toggle', function (e) {
      if (!e.target.open) return;
      Array.prototype.forEach.call(group.querySelectorAll('details'), function (d) {
        if (d !== e.target && d.open) d.open = false;
      });
    }, true);
  });

  /* ------------------------------ PWA ---------------------------------- */
  var installEl = doc.querySelector('[data-install-prompt]');
  var deferredPrompt = null;
  var DISMISS_KEY = 'bmm_install_dismissed_at';

  function isStandalone() {
    return window.matchMedia('(display-mode: standalone)').matches ||
      window.navigator.standalone === true;
  }
  function recentlyDismissed() {
    var at = parseInt(localStorage.getItem(DISMISS_KEY) || '0', 10);
    return at && (Date.now() - at) < 1000 * 60 * 60 * 24 * 14;
  }
  function showPrompt() {
    if (!installEl || isStandalone() || recentlyDismissed()) return;
    installEl.classList.add('is-visible');
  }
  function hidePrompt() {
    if (installEl) installEl.classList.remove('is-visible');
  }

  window.addEventListener('beforeinstallprompt', function (e) {
    e.preventDefault();
    deferredPrompt = e;
    showPrompt();
  });

  if (installEl) {
    var installBtn = installEl.querySelector('[data-install-action]');
    var dismissBtn = installEl.querySelector('[data-install-dismiss]');
    if (installBtn) {
      installBtn.addEventListener('click', function () {
        hidePrompt();
        if (deferredPrompt) {
          deferredPrompt.prompt();
          deferredPrompt.userChoice.then(function () { deferredPrompt = null; });
        } else {
          toast('Tap the browser menu and choose “Add to Home screen”.');
        }
      });
    }
    if (dismissBtn) {
      dismissBtn.addEventListener('click', function () {
        localStorage.setItem(DISMISS_KEY, String(Date.now()));
        hidePrompt();
      });
    }
    // iOS Safari has no beforeinstallprompt — offer instructions after a while
    var isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
    if (isIos && !isStandalone()) {
      setTimeout(showPrompt, 6000);
    }
  }

  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
      // The app may be served from a subdirectory (…/LIVEpro/bmmulay); the
      // worker must be scoped to that folder, not to the document root.
      var base = typeof window.BMM_BASE === 'string' ? window.BMM_BASE : '';
      navigator.serviceWorker.register(base + '/sw.js', { scope: base + '/' }).catch(function () {
        /* registration failures are non-fatal */
      });
    });
  }

  window.addEventListener('appinstalled', function () {
    hidePrompt();
    toast('App installed. Open it from your home screen any time.');
  });

  /* ------------------------------ Toast -------------------------------- */
  function toast(message) {
    var host = doc.querySelector('[data-toast-host]');
    if (!host) {
      host = doc.createElement('div');
      host.className = 'toast-host';
      host.setAttribute('data-toast-host', '');
      doc.body.appendChild(host);
    }
    var el = doc.createElement('div');
    el.className = 'toast';
    el.textContent = message;
    host.appendChild(el);
    setTimeout(function () {
      el.style.opacity = '0';
      el.style.transform = 'translateY(6px)';
      el.style.transition = 'opacity .3s, transform .3s';
      setTimeout(function () { el.remove(); }, 320);
    }, 2800);
  }
  window.bmmToast = toast;

  /* -------------------- Copy / share utilities ------------------------- */
  Array.prototype.forEach.call(doc.querySelectorAll('[data-copy]'), function (btn) {
    btn.addEventListener('click', function () {
      var value = btn.getAttribute('data-copy');
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(value).then(function () { toast('Copied'); });
      }
    });
  });

  Array.prototype.forEach.call(doc.querySelectorAll('[data-share]'), function (btn) {
    btn.addEventListener('click', function () {
      var payload = {
        title: doc.title,
        text: btn.getAttribute('data-share-text') || doc.title,
        url: window.location.href
      };
      if (navigator.share) {
        navigator.share(payload).catch(function () {});
      } else if (navigator.clipboard) {
        navigator.clipboard.writeText(payload.url).then(function () { toast('Link copied'); });
      }
    });
  });

  /* --------------- Keep the tab bar in sync with the path -------------- */
  var path = window.location.pathname.replace(/\/+$/, '') || '/';
  Array.prototype.forEach.call(doc.querySelectorAll('.tabbar a[href]'), function (link) {
    try {
      var linkPath = new URL(link.href, window.location.origin).pathname.replace(/\/+$/, '') || '/';
      if (linkPath === path) link.classList.add('is-active');
    } catch (err) { /* ignore malformed URLs */ }
  });

  // Double-tap the tab bar home icon to scroll to top (app-like behaviour)
  var homeTab = doc.querySelector('.tabbar a[data-home-tab]');
  if (homeTab) {
    var lastTap = 0;
    homeTab.addEventListener('click', function (e) {
      var now = Date.now();
      if (now - lastTap < 400 && path === '/') {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
      lastTap = now;
    });
  }

  /* ------------------------- Year in footer ---------------------------- */
  Array.prototype.forEach.call(doc.querySelectorAll('[data-year]'), function (el) {
    el.textContent = String(new Date().getFullYear());
  });
})();

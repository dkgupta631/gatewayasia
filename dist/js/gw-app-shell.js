/* Gateway app shell behaviour (pairs with dist/css/gw-app-shell.css).
 * - remembers the desktop sidebar collapsed state and its scroll position
 * - phone drawer: backdrop, swipe open/close, Esc, header shortcuts inside
 * - top loading bar when a page opens, touch ripples, wide-table scrolling
 * Loaded in <head>; everything that needs the page waits for DOMContentLoaded. */
(function () {
    var html = document.documentElement;
    var DESKTOP = 768;
    var store = {
        get: function (s, k) { try { return window[s].getItem(k); } catch (e) { return null; } },
        set: function (s, k, v) { try { window[s].setItem(k, v); } catch (e) {} }
    };
    function isDesktop() { return window.innerWidth >= DESKTOP; }

    // Apply the remembered collapsed state before the page is drawn (no jump).
    if (isDesktop() && store.get('localStorage', 'gwSideCollapsed') === '1') html.classList.add('gw-side-collapsed');

    function ready(fn) { if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn); else fn(); }

    ready(function () {
        var body = document.body;
        var sidebar = document.querySelector('.main-sidebar');
        if (!sidebar) return;

        /* ---- desktop collapsed state ---- */
        if (html.classList.contains('gw-side-collapsed')) body.classList.add('sidebar-collapse');
        html.classList.remove('gw-side-collapsed');
        new MutationObserver(function () {
            if (isDesktop()) store.set('localStorage', 'gwSideCollapsed', body.classList.contains('sidebar-collapse') ? '1' : '0');
        }).observe(body, { attributes: true, attributeFilter: ['class'] });

        /* ---- shared elements ---- */
        var progress = document.createElement('div');
        progress.id = 'gw-progress';
        var backdrop = document.createElement('div');
        backdrop.id = 'gw-backdrop';
        body.appendChild(progress);
        body.appendChild(backdrop);
        function closeDrawer() { body.classList.remove('sidebar-open'); }
        function openDrawer() { body.classList.remove('sidebar-collapse'); body.classList.add('sidebar-open'); }
        backdrop.addEventListener('click', closeDrawer);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && body.classList.contains('sidebar-open')) closeDrawer(); });
        window.addEventListener('resize', function () { if (isDesktop()) closeDrawer(); });

        /* ---- app bar brand + header shortcuts inside the drawer (phones) ---- */
        var logoImg = document.querySelector('.main-header .logo img');
        var toggle = document.querySelector('.main-header .sidebar-toggle');
        if (logoImg && toggle && toggle.parentNode) {
            var brand = document.createElement('img');
            brand.className = 'gw-mobile-brand';
            brand.src = logoImg.src;
            brand.alt = '';
            toggle.parentNode.insertBefore(brand, toggle.nextSibling);
        }
        var logoLink = document.querySelector('.main-header a.logo');
        if (logoImg && logoLink) {
            var drawerBrand = document.createElement('div');
            drawerBrand.className = 'gw-drawer-brand';
            drawerBrand.innerHTML = '<a><img alt=""></a>';
            drawerBrand.firstChild.href = logoLink.href;
            drawerBrand.querySelector('img').src = logoImg.src;
            sidebar.insertBefore(drawerBrand, sidebar.firstChild);
        }
        var shortcuts = document.querySelectorAll('.main-header .navbar-custom-menu a.header-btn[href]');
        var menuHost = sidebar.querySelector('.sidebar') || sidebar;
        if (shortcuts.length) {
            var quick = document.createElement('div');
            quick.className = 'gw-drawer-quick';
            for (var i = 0; i < shortcuts.length; i++) {
                var a = document.createElement('a');
                a.href = shortcuts[i].href;
                a.textContent = shortcuts[i].textContent.trim();
                if (shortcuts[i].target) { a.target = shortcuts[i].target; a.rel = 'noopener'; }
                quick.appendChild(a);
            }
            menuHost.insertBefore(quick, menuHost.firstChild);
        }

        /* ---- swipe: from the left edge to open, swipe left to close ---- */
        var touch = null;
        document.addEventListener('touchstart', function (e) {
            if (isDesktop() || e.touches.length !== 1) return;
            var t = e.touches[0], open = body.classList.contains('sidebar-open');
            if ((!open && t.clientX < 24) || (open && (sidebar.contains(e.target) || e.target === backdrop))) touch = { x: t.clientX, y: t.clientY, open: open };
        }, { passive: true });
        document.addEventListener('touchend', function (e) {
            if (!touch) return;
            var t = e.changedTouches[0], dx = t.clientX - touch.x, dy = Math.abs(t.clientY - touch.y);
            if (dy < 60) {
                if (!touch.open && dx > 60) openDrawer();
                else if (touch.open && dx < -60) closeDrawer();
            }
            touch = null;
        }, { passive: true });

        /* ---- sidebar keeps its scroll position between pages ---- */
        var saved = parseInt(store.get('sessionStorage', 'gwSideScroll'), 10);
        if (saved > 0) sidebar.scrollTop = saved;
        window.addEventListener('pagehide', function () { store.set('sessionStorage', 'gwSideScroll', String(sidebar.scrollTop)); });
        window.addEventListener('load', function () {
            setTimeout(function () {
                var links = sidebar.querySelectorAll('li.active > a');
                var active = links.length ? links[links.length - 1] : null;
                if (!active || !active.offsetParent) return;
                var s = sidebar.getBoundingClientRect(), r = active.getBoundingClientRect();
                if (r.top < s.top + 8 || r.bottom > s.bottom - 8) sidebar.scrollTop += r.top - s.top - s.height / 2 + r.height / 2;
            }, 60);
        });

        /* ---- loading bar while the next page opens ---- */
        var progressTimer;
        function startProgress() {
            progress.classList.remove('is-active');
            void progress.offsetWidth;
            progress.classList.add('is-active');
            clearTimeout(progressTimer);
            progressTimer = setTimeout(stopProgress, 10000); // e.g. a file download keeps the page
        }
        function stopProgress() { progress.classList.remove('is-active'); }
        window.addEventListener('pageshow', stopProgress);
        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            var a = e.target.closest ? e.target.closest('a[href]') : null;
            if (!a || a.target === '_blank' || a.hasAttribute('download') || a.getAttribute('data-toggle')) return;
            var href = a.getAttribute('href');
            if (!href || href.charAt(0) === '#' || /^(javascript|mailto|tel):/i.test(href)) return;
            if (a.origin !== location.origin) return;
            if (a.pathname === location.pathname && a.search === location.search && a.hash) return;
            startProgress();
            if (!isDesktop()) closeDrawer();
        });
        document.addEventListener('submit', function (e) {
            var f = e.target;
            if (!e.defaultPrevented && f && f.target !== '_blank') startProgress();
        });

        /* ---- touch ripple (Android-style) ---- */
        var RIPPLE = '.btn, .header-btn, .dt-button, .sidebar-menu a, .gw-drawer-quick a, .sidebar-toggle, .gw-lang-btn';
        document.addEventListener('pointerdown', function (e) {
            var el = e.target.closest ? e.target.closest(RIPPLE) : null;
            if (!el || el.disabled) return;
            var r = el.getBoundingClientRect(), size = Math.max(r.width, r.height) * 2;
            var dot = document.createElement('span');
            dot.className = 'gw-ripple';
            dot.style.width = dot.style.height = size + 'px';
            dot.style.left = (e.clientX - r.left - size / 2) + 'px';
            dot.style.top = (e.clientY - r.top - size / 2) + 'px';
            if (window.getComputedStyle(el).position === 'static') el.classList.add('gw-ripple-pos');
            el.classList.add('gw-rippling');
            el.appendChild(dot);
            setTimeout(function () {
                if (dot.parentNode) dot.parentNode.removeChild(dot);
                if (!el.querySelector('.gw-ripple')) el.classList.remove('gw-rippling', 'gw-ripple-pos');
            }, 600);
        });

        /* ---- phones: wide plain tables scroll sideways instead of breaking the page ---- */
        window.addEventListener('load', function () {
            if (isDesktop()) return;
            var tables = document.querySelectorAll('.content-wrapper table');
            for (var i = 0; i < tables.length; i++) {
                var t = tables[i], p = t.parentNode;
                if (!p || t.closest('.dataTables_wrapper, .table-responsive, .gw-table-scroll, .table-over, .modal')) continue;
                if (t.offsetWidth <= p.clientWidth + 2) continue;
                var wrap = document.createElement('div');
                wrap.className = 'gw-table-scroll';
                p.insertBefore(wrap, t);
                wrap.appendChild(t);
            }
        });
    });
})();

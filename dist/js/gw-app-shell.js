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

    // Page loader: CSS only shows it if the page is still building after ~0.45s,
    // so fast pages never flash it. Cleared once the HTML is complete.
    if (document.readyState === 'loading') {
        html.classList.add('gw-loading');
        var clearLoading = function () { html.classList.remove('gw-loading'); };
        document.addEventListener('DOMContentLoaded', clearLoading);
        setTimeout(clearLoading, 20000); // never trap the user behind it
    }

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

        /* ---- Android-style bottom navigation (shown on phones by CSS) ---- */
        (function buildBottomNav() {
            var homeHref = logoLink ? logoLink.href : '';
            var bell = document.querySelector('.main-header .widthadjeserfornotif a[href*="notification"]:not([href*="smart_invoice"])');
            var stay = document.querySelector('.main-header a.header-btn[href*="stay-view"]');
            var userToggle = document.querySelector('.main-header .navbar-nav > li.user-menu > a.dropdown-toggle');
            var items = [];
            function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
            function item(tag, icon, label, attrs, active, badge) {
                return '<' + tag + ' ' + attrs + (active ? ' class="is-active" aria-current="page"' : '') + '>' +
                    '<span class="gw-bn-icon"><i class="fa ' + icon + '"></i>' + (badge ? '<span class="gw-bn-badge">' + esc(badge) + '</span>' : '') + '</span>' +
                    '<span class="gw-bn-label">' + label + '</span></' + tag + '>';
            }
            var onHome = homeHref && (location.pathname === new URL(homeHref, location.href).pathname);
            // Main CRM shortcuts, taken from the sidebar so they follow the user's permissions.
            function findLink(path, key, val) {
                var links = sidebar.querySelectorAll('a[href*="' + path + '"]');
                for (var i = 0; i < links.length; i++) {
                    var u = new URL(links[i].href, location.href);
                    if (u.pathname.slice(-path.length) !== path) continue;
                    if (key ? u.searchParams.get(key) === val : !u.search) return u;
                }
                return null;
            }
            function here(u, key) {
                return location.pathname === u.pathname && (!key || new URLSearchParams(location.search).get(key) === u.searchParams.get(key));
            }
            var crm = [
                { u: findLink('building/addbuildinglist.php'), icon: 'fa-building', label: 'Complex List' },
                { u: findLink('booking/checklist.php'), icon: 'fa-users', label: 'Leads', main: true,
                  act: function (u) { return here(u) && !/srh_show_type=Deal/i.test(location.search); } },
                { u: findLink('contract/contract_list.php', 'type', 'deal'), icon: 'fa-pencil-square-o', label: 'Contracts', key: 'type' },
                { u: findLink('invoice/all_invoice.php', 'dealtype', 'deal'), icon: 'fa-file-text-o', label: 'Invoices', key: 'dealtype' }
            ].filter(function (c) { return c.u; });

            if (homeHref) items.push(item('a', 'fa-home', 'Home', 'href="' + esc(homeHref) + '"', onHome));
            if (crm.length) {
                body.classList.add('gw-bn-crm');
                crm.forEach(function (c) {
                    var active = c.act ? c.act(c.u) : here(c.u, c.key);
                    var cls = (c.main ? 'gw-bn-main' : '') + (active ? ' is-active' : '');
                    items.push('<a href="' + esc(c.u.href) + '"' + (cls ? ' class="' + cls.trim() + '"' : '') + (active ? ' aria-current="page"' : '') + '>' +
                        '<span class="gw-bn-icon"><i class="fa ' + c.icon + '"></i></span><span class="gw-bn-label">' + c.label + '</span></a>');
                });
            } else {
                items.push(item('button', 'fa-th-large', 'Menu', 'type="button" data-gw-act="menu"', false));
                if (stay) items.push(item('a', 'fa-calendar', 'Stay View', 'href="' + esc(stay.href) + '"' + (stay.target ? ' target="' + esc(stay.target) + '" rel="noopener"' : ''), false));
                if (bell) {
                    var count = (bell.textContent.match(/\((\d+)\)/) || [])[1];
                    items.push(item('a', 'fa-bell', 'Alerts', 'href="' + esc(bell.href) + '"' + (bell.target ? ' target="' + esc(bell.target) + '" rel="noopener"' : ''), /notification/.test(location.pathname), count && count !== '0' ? count : ''));
                }
                if (userToggle) items.push(item('button', 'fa-user', 'Account', 'type="button" data-gw-act="account"', false));
            }
            var nav = document.createElement('nav');
            nav.id = 'gw-bottom-nav';
            nav.setAttribute('aria-label', 'Quick navigation');
            nav.innerHTML = items.join('');
            body.appendChild(nav);

            nav.addEventListener('click', function (e) {
                var btn = e.target.closest ? e.target.closest('[data-gw-act]') : null;
                if (!btn) return;
                e.preventDefault();
                e.stopPropagation(); // keep Bootstrap from closing the menu we open
                if (btn.getAttribute('data-gw-act') === 'menu') {
                    if (body.classList.contains('sidebar-open')) closeDrawer(); else openDrawer();
                } else if (window.jQuery && userToggle) {
                    window.jQuery(userToggle).dropdown('toggle');
                }
            });

            // Hide while scrolling down, show again when scrolling up (like Android apps).
            var lastY = window.pageYOffset, ticking = false;
            window.addEventListener('scroll', function () {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(function () {
                    var y = window.pageYOffset;
                    if (Math.abs(y - lastY) > 8) {
                        nav.classList.toggle('is-hidden', y > lastY && y > 120);
                        lastY = y;
                    }
                    ticking = false;
                });
            }, { passive: true });
        })();

        /* ---- DataTables search box: placeholder instead of the "Search:" label ---- */
        function dtPlaceholders() {
            var inputs = document.querySelectorAll('.dataTables_filter input');
            for (var i = 0; i < inputs.length; i++) if (!inputs[i].placeholder) inputs[i].placeholder = 'Search…';
        }
        dtPlaceholders();
        window.addEventListener('load', dtPlaceholders);
        if (window.jQuery) window.jQuery(document).on('init.dt', function () { setTimeout(dtPlaceholders, 0); });

        // Android colours the browser bar with the app colour.
        if (!document.querySelector('meta[name="theme-color"]')) {
            var meta = document.createElement('meta');
            meta.name = 'theme-color';
            meta.content = '#0a2540';
            document.head.appendChild(meta);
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

        /* ---- loader card (slow page change / slow request) ---- */
        var loader = document.createElement('div');
        loader.id = 'gw-loader';
        loader.setAttribute('role', 'status');
        loader.setAttribute('aria-live', 'polite');
        var logoImg = document.querySelector('.main-header .logo img');
        loader.innerHTML = '<div class="gw-loader-card"><div class="gw-loader-spin"><span class="gw-loader-ring"></span>' +
            (logoImg ? '<img alt="" src="' + logoImg.getAttribute('src') + '">' : '') +
            '</div><div class="gw-loader-text">Loading<span class="gw-loader-dots"><i></i><i></i><i></i></span></div>' +
            '<div class="gw-loader-sub">Please wait a moment</div></div>';
        body.appendChild(loader);
        var toast = document.createElement('div');
        toast.id = 'gw-busy-toast';
        toast.innerHTML = '<span class="gw-loader-ring"></span>Loading…';
        body.appendChild(toast);

        /* ---- loading bar + delayed loader while the next page opens ---- */
        var progressTimer, loaderTimer;
        // Links/forms that usually return a file (the page stays): no blocking loader.
        var FILE_RE = /(export|excel|xls|csv|pdf|download|print)/i;
        function startProgress(blocking) {
            progress.classList.remove('is-active');
            void progress.offsetWidth;
            progress.classList.add('is-active');
            clearTimeout(progressTimer);
            clearTimeout(loaderTimer);
            progressTimer = setTimeout(stopProgress, blocking ? 25000 : 8000);
            if (blocking) loaderTimer = setTimeout(function () { body.classList.add('gw-busy'); }, 350);
        }
        function stopProgress() {
            clearTimeout(loaderTimer);
            clearTimeout(progressTimer);
            progress.classList.remove('is-active');
            body.classList.remove('gw-busy');
        }
        window.addEventListener('pageshow', stopProgress); // also when coming "Back" from cache
        document.addEventListener('click', function (e) {
            if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            var a = e.target.closest ? e.target.closest('a[href]') : null;
            if (!a || a.target === '_blank' || a.hasAttribute('download') || a.getAttribute('data-toggle')) return;
            var href = a.getAttribute('href');
            if (!href || href.charAt(0) === '#' || /^(javascript|mailto|tel):/i.test(href)) return;
            if (a.origin !== location.origin) return;
            if (a.pathname === location.pathname && a.search === location.search && a.hash) return;
            // Wait until every handler has run: a confirm()/popup may cancel the click.
            setTimeout(function () {
                if (e.defaultPrevented) return;
                startProgress(!FILE_RE.test(a.pathname + a.search));
                if (!isDesktop()) closeDrawer();
            }, 0);
        });
        document.addEventListener('submit', function (e) {
            var f = e.target;
            if (!f || f.target === '_blank') return;
            setTimeout(function () {
                if (e.defaultPrevented) return;
                var submitter = document.activeElement;
                var what = (f.getAttribute('action') || '') + ' ' + (submitter && submitter.name ? submitter.name + ' ' + (submitter.value || '') : '');
                startProgress(!FILE_RE.test(what));
            }, 0);
        });

        /* ---- background requests (AJAX): top bar at once, small toast if slow ---- */
        if (window.jQuery) {
            var pending = 0, toastTimer;
            jQuery(document).on('ajaxSend', function () {
                if (pending++ === 0) {
                    if (!body.classList.contains('gw-busy')) {
                        progress.classList.remove('is-active');
                        void progress.offsetWidth;
                        progress.classList.add('is-active');
                    }
                    toastTimer = setTimeout(function () { toast.classList.add('is-on'); }, 600);
                }
            }).on('ajaxComplete', function () {
                if (pending > 0 && --pending === 0) {
                    clearTimeout(toastTimer);
                    toast.classList.remove('is-on');
                    if (!body.classList.contains('gw-busy')) progress.classList.remove('is-active');
                }
            });
        }

        /* ---- page title row: breadcrumb flush right, beside any header buttons ----
           custom.css pins it 140px from the right for a back button many pages don't have. */
        function placeBreadcrumbs() {
            var headers = document.querySelectorAll('.content-header');
            for (var i = 0; i < headers.length; i++) {
                var head = headers[i], crumb = head.querySelector(':scope > .breadcrumb');
                if (!crumb) continue;
                if (window.innerWidth < 992) { crumb.style.right = ''; continue; }
                crumb.style.right = '';
                var hr = head.getBoundingClientRect(), edge = hr.right - (parseFloat(getComputedStyle(head).paddingRight) || 15);
                var cr = crumb.getBoundingClientRect();
                var minLeft = edge;
                for (var c = 0; c < head.children.length; c++) {
                    var el = head.children[c];
                    if (el === crumb || /^H[1-6]$/.test(el.tagName)) continue;
                    var cs = getComputedStyle(el);
                    if ((cs.position !== 'absolute' && cs.cssFloat !== 'right') || cs.display === 'none' || el.offsetWidth === 0) continue;
                    var r = el.getBoundingClientRect();
                    // only buttons on the breadcrumb's own line push it left (not ones placed below it)
                    if (r.right > hr.left + hr.width / 2 && r.top < cr.bottom && r.bottom > cr.top) minLeft = Math.min(minLeft, r.left - 12);
                }
                crumb.style.right = Math.max(0, Math.round(hr.right - minLeft)) + 'px';
            }
        }
        placeBreadcrumbs();
        window.addEventListener('load', placeBreadcrumbs);
        window.addEventListener('resize', placeBreadcrumbs);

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

        /* ---- popups: clicking outside never closes them ---- */
        var $ = window.jQuery;
        if ($ && $.fn && $.fn.modal && $.fn.modal.Constructor) {
            // Bootstrap 3 reads options.backdrop when the backdrop is clicked, so
            // forcing "static" as each popup opens covers every page, including
            // popups opened with data-backdrop="true" or from page scripts.
            $.fn.modal.Constructor.DEFAULTS.backdrop = 'static';
            $(document).on('show.bs.modal', '.modal', function (e) {
                if (e.target !== this) return;
                var m = $(this).data('bs.modal');
                if (m && m.options) m.options.backdrop = 'static';
            });
            $(document).on('mousedown', '.modal.in, .modal.show', function (e) {
                if (e.target !== this) return; // only the empty area around the popup
                var el = this;
                el.classList.remove('gw-modal-pulse');
                void el.offsetWidth;
                el.classList.add('gw-modal-pulse');
                setTimeout(function () { el.classList.remove('gw-modal-pulse'); }, 320);
            });
        }
        if (window.jconfirm && window.jconfirm.defaults) window.jconfirm.defaults.backgroundDismiss = false;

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

/* Styled confirmation dialog, replacing the browser's plain confirm().
 * Usage: <form data-gw-confirm="Message" data-gw-confirm-title="Delete lead?" data-gw-confirm-ok="Delete Lead"
 *          [data-gw-confirm-subject="LD2026/1132 · Mr DILIP"] [data-gw-confirm-list="A|B|C"] [data-gw-confirm-note="..."]>
 * Also callable from code: window.gwConfirm({title, message, ok, ...}, onConfirm). */
(function () {
    var open = null;
    function el(tag, cls, text) { var e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; }
    function close(result) {
        if (!open) return;
        var o = open; open = null;
        o.overlay.classList.remove('gw-open');
        document.removeEventListener('keydown', o.onKey, true);
        setTimeout(function () { if (o.overlay.parentNode) o.overlay.parentNode.removeChild(o.overlay); }, 180);
        document.documentElement.classList.remove('gw-confirm-open');
        if (o.returnFocus && o.returnFocus.focus) { try { o.returnFocus.focus(); } catch (e) {} }
        if (result && o.onConfirm) o.onConfirm();
    }
    window.gwConfirm = function (opts, onConfirm) {
        if (open) close(false);
        opts = opts || {};
        var overlay = el('div', 'gw-confirm-overlay'), box = el('div', 'gw-confirm');
        box.setAttribute('role', 'alertdialog'); box.setAttribute('aria-modal', 'true');
        box.setAttribute('aria-labelledby', 'gwConfirmTitle'); box.setAttribute('aria-describedby', 'gwConfirmBody');
        var icon = el('div', 'gw-confirm-icon');
        icon.innerHTML = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v6M14 11v6"/></svg>';
        var title = el('h3', 'gw-confirm-title', opts.title || 'Are you sure?'); title.id = 'gwConfirmTitle';
        var body = el('div', 'gw-confirm-body'); body.id = 'gwConfirmBody';
        if (opts.subject) body.appendChild(el('div', 'gw-confirm-subject', opts.subject));
        if (opts.message) body.appendChild(el('p', null, opts.message));
        if (opts.list && opts.list.length) { var ul = el('ul'); opts.list.forEach(function (i) { ul.appendChild(el('li', null, i)); }); body.appendChild(ul); }
        if (opts.note) body.appendChild(el('p', 'gw-confirm-note', opts.note));
        var actions = el('div', 'gw-confirm-actions');
        var cancel = el('button', 'gw-confirm-cancel', opts.cancel || 'Cancel'); cancel.type = 'button';
        var ok = el('button', 'gw-confirm-ok' + (opts.danger === false ? '' : ' danger'), opts.ok || 'Confirm'); ok.type = 'button';
        actions.appendChild(cancel); actions.appendChild(ok);
        box.appendChild(icon); box.appendChild(title); box.appendChild(body); box.appendChild(actions);
        overlay.appendChild(box); document.body.appendChild(overlay);
        document.documentElement.classList.add('gw-confirm-open');
        cancel.addEventListener('click', function () { close(false); });
        ok.addEventListener('click', function () { ok.disabled = cancel.disabled = true; ok.textContent = opts.busy || 'Please wait…'; close(true); });
        overlay.addEventListener('mousedown', function (e) { if (e.target === overlay) close(false); });
        var onKey = function (e) {
            if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); close(false); } // keep a Bootstrap modal underneath open
            else if (e.key === 'Tab') { // keep focus inside the dialog
                var f = [cancel, ok], i = f.indexOf(document.activeElement);
                e.preventDefault(); f[(i + (e.shiftKey ? f.length - 1 : 1)) % f.length].focus();
            }
        };
        overlay.addEventListener('focusin', function (e) { e.stopPropagation(); }); // a Bootstrap modal underneath must not pull focus back
        document.addEventListener('keydown', onKey, true);
        open = { overlay: overlay, onKey: onKey, onConfirm: onConfirm, returnFocus: document.activeElement };
        requestAnimationFrame(function () { overlay.classList.add('gw-open'); cancel.focus(); }); // safe default for destructive actions
    };
    // Capture phase: runs before (and stops) the inline confirm() fallback on the form.
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || !form.getAttribute || form.getAttribute('data-gw-confirm') === null) return;
        if (form.getAttribute('data-gw-confirmed') === '1') return;
        e.preventDefault(); e.stopPropagation();
        var btn = form.querySelector('[type=submit]');
        window.gwConfirm({
            title: form.getAttribute('data-gw-confirm-title'),
            subject: form.getAttribute('data-gw-confirm-subject'),
            message: form.getAttribute('data-gw-confirm'),
            list: (form.getAttribute('data-gw-confirm-list') || '').split('|').filter(Boolean),
            note: form.getAttribute('data-gw-confirm-note'),
            ok: form.getAttribute('data-gw-confirm-ok'),
            busy: 'Deleting…'
        }, function () {
            form.setAttribute('data-gw-confirmed', '1');
            if (btn) { btn.disabled = true; btn.textContent = 'Deleting…'; }
            HTMLFormElement.prototype.submit.call(form); // native submit: no second confirm
        });
    }, true);
})();

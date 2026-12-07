/*
 * Highlights the sidebar menu item for the page that is currently open, and
 * expands its parent menus. Works on every page without a per-page
 * $page_name entry in the header.
 *
 * Matching order:
 *   1. A sidebar link that points to exactly this page.
 *   2. A link in the same folder whose page name has the same root
 *      (invoice/view_invoice.php -> invoice/all_invoice.php).
 *   3. The sidebar link the user last opened, if it is in the same folder.
 *   4. The first sidebar link in the same folder.
 */
(function () {
    var STORAGE_KEY = 'gwSidebarLastLink';
    var scriptTag = document.currentScript;
    var appRoot = '/';
    if (scriptTag && scriptTag.getAttribute('data-web-url')) {
        var rootLink = document.createElement('a');
        rootLink.href = scriptTag.getAttribute('data-web-url');
        appRoot = dirOf(normPath(rootLink.pathname || '/'));
    }

    // "/advertisement", "/advertisement/" and "/advertisement/index.php" are
    // the same page, so all of them become "/advertisement/index.php".
    function normPath(path) {
        path = (path || '/').toLowerCase();
        try { path = decodeURIComponent(path); } catch (e) {}
        path = path.replace(/\\/g, '/').replace(/\/{2,}/g, '/');
        if (path.charAt(0) !== '/') path = '/' + path;
        var last = path.substring(path.lastIndexOf('/') + 1);
        if (last !== '' && last.indexOf('.') === -1) path += '/';
        if (path.charAt(path.length - 1) === '/') path += 'index.php';
        return path;
    }

    function dirOf(path) {
        return path.substring(0, path.lastIndexOf('/') + 1);
    }

    function pageKey(path) {
        var name = path.substring(path.lastIndexOf('/') + 1).replace(/\.php$/, '');
        var prev;
        do {
            prev = name;
            name = name
                .replace(/^(view|add|edit|update|new|create|manage|all|print|delete|detail|details|show|my)[_-]/, '')
                .replace(/[_-](list|lists|view|detail|details|edit|add|update|print|report|history|page|new)$/, '');
        } while (name !== prev);
        name = name.replace(/[_-]/g, '');
        return name.replace(/(es|s)$/, '');
    }

    function isUsable(link, sidebar) {
        var href = link.getAttribute('href') || '';
        if (href === '' || href.charAt(0) === '#' || /^javascript:/i.test(href)) return false;
        if (link.hostname && link.hostname !== window.location.hostname) return false;
        for (var el = link; el && el !== sidebar; el = el.parentNode) {
            if (el.style && el.style.display === 'none') return false;
        }
        return true;
    }

    function queryScore(link) {
        var current = window.location.search.replace(/^\?/, '').split('&');
        var params = link.search.replace(/^\?/, '').split('&');
        var score = 0;
        for (var i = 0; i < params.length; i++) {
            if (params[i] === '') continue;
            score += current.indexOf(params[i]) !== -1 ? 1 : -1;
        }
        return score;
    }

    function pickBest(links) {
        var best = null, bestScore = -Infinity;
        for (var i = 0; i < links.length; i++) {
            var s = queryScore(links[i]);
            if (s > bestScore) { best = links[i]; bestScore = s; }
        }
        return best;
    }

    function activate(link, sidebar, clearExisting) {
        if (clearExisting) {
            var actives = sidebar.querySelectorAll('li.active');
            for (var i = 0; i < actives.length; i++) actives[i].classList.remove('active');
        }
        for (var el = link.parentNode; el && el !== sidebar; el = el.parentNode) {
            if (el.tagName === 'LI') el.classList.add('active');
            if (el.tagName === 'UL' && el.classList.contains('treeview-menu')) {
                el.classList.add('menu-open');
                el.style.display = 'block';
            }
        }
        scrollIntoSidebarView(link);
    }

    function scrollIntoSidebarView(link) {
        for (var el = link.parentNode; el && el !== document.body; el = el.parentNode) {
            var oy = window.getComputedStyle(el).overflowY;
            if ((oy === 'auto' || oy === 'scroll') && el.scrollHeight > el.clientHeight) {
                var linkTop = link.getBoundingClientRect().top - el.getBoundingClientRect().top;
                if (linkTop < 0 || linkTop > el.clientHeight - 40) {
                    el.scrollTop += linkTop - el.clientHeight / 2;
                }
                return;
            }
        }
    }

    function hasActiveLeaf(sidebar) {
        var actives = sidebar.querySelectorAll('li.active');
        for (var i = 0; i < actives.length; i++) {
            var link = actives[i].querySelector(':scope > a');
            if (link && !actives[i].classList.contains('treeview') && isUsable(link, sidebar)) return true;
        }
        return false;
    }

    function run() {
        var sidebar = document.querySelector('.main-sidebar');
        if (!sidebar) return;

        var all = sidebar.querySelectorAll('a[href]');
        var links = [];
        for (var i = 0; i < all.length; i++) {
            if (isUsable(all[i], sidebar)) links.push(all[i]);
        }

        // Remember which sidebar link the user clicked.
        sidebar.addEventListener('click', function (e) {
            var a = e.target.closest ? e.target.closest('a[href]') : null;
            if (a && isUsable(a, sidebar)) {
                try { sessionStorage.setItem(STORAGE_KEY, normPath(a.pathname)); } catch (err) {}
            }
        });

        var current = normPath(window.location.pathname);
        var headerLinks = getHeaderLinks();

        // 1. A sidebar link to exactly this page.
        var exact = findExact(links, current);
        if (exact) {
            activate(exact, sidebar, true);
            try { sessionStorage.setItem(STORAGE_KEY, current); } catch (err) {}
            return;
        }

        // A header link (Masters / Reports / Stay View) to exactly this page.
        var headerExact = findExact(headerLinks, current);
        if (headerExact) {
            activateHeader(headerExact);
            return;
        }

        // The page has no menu link of its own. Keep a highlight the server
        // already set; otherwise find the closest related menu item.
        if (hasActiveLeaf(sidebar)) return;

        var related = findRelated(links, current, true);
        if (related) {
            activate(related, sidebar, true);
            return;
        }
        var headerRelated = findRelated(headerLinks, current, false);
        if (headerRelated) activateHeader(headerRelated);
    }

    function findExact(links, current) {
        var exact = [];
        for (var i = 0; i < links.length; i++) {
            if (normPath(links[i].pathname) === current) exact.push(links[i]);
        }
        return exact.length ? pickBest(exact) : null;
    }

    function findRelated(links, current, useLastClicked) {
        var currentDir = dirOf(current);
        var currentKey = pageKey(current);
        var sameDir = [], keyEqual = [], keyContains = [], i;
        for (i = 0; i < links.length; i++) {
            var p = normPath(links[i].pathname);
            if (dirOf(p) !== currentDir) continue;
            sameDir.push(links[i]);
            var k = pageKey(p);
            if (!k || !currentKey) continue;
            if (k === currentKey) keyEqual.push(links[i]);
            else if (k.indexOf(currentKey) !== -1 || currentKey.indexOf(k) !== -1) keyContains.push(links[i]);
        }

        // 2. Same folder, related page name.
        var match = keyEqual[0] || keyContains[0];

        // 3. Last sidebar link the user opened, if in this folder.
        if (!match && useLastClicked) {
            var last = null;
            try { last = sessionStorage.getItem(STORAGE_KEY); } catch (err) {}
            if (last && dirOf(last) === currentDir) {
                for (i = 0; i < sameDir.length; i++) {
                    if (normPath(sameDir[i].pathname) === last) { match = sameDir[i]; break; }
                }
            }
        }

        // 4. First menu item in the same folder (not for the site root,
        //    which holds many unrelated pages).
        if (!match && sameDir.length && currentDir !== appRoot) {
            match = sameDir[0];
        }
        return match || null;
    }

    function getHeaderLinks() {
        var header = document.querySelector('.main-header');
        if (!header) return [];
        var all = header.querySelectorAll('a.header-btn[href], .header-hover-dropdown a[href]');
        var links = [];
        for (var i = 0; i < all.length; i++) {
            if (isUsable(all[i], header)) links.push(all[i]);
        }
        return links;
    }

    function activateHeader(link) {
        link.classList.add('gw-nav-active');
        var menu = link.closest ? link.closest('li') : null;
        var button = menu ? menu.querySelector(':scope > a.header-btn') : null;
        if (button) button.classList.add('gw-nav-active');
        addHeaderStyles();
    }

    function addHeaderStyles() {
        if (document.getElementById('gw-nav-active-style')) return;
        var style = document.createElement('style');
        style.id = 'gw-nav-active-style';
        style.textContent =
            '.main-header a.header-btn.gw-nav-active{box-shadow:0 0 0 2px #fff,0 0 0 4px #1c2f5e;}' +
            '.main-header .header-hover-dropdown a.gw-nav-active{background:#dbe5f7;color:#152f61;font-weight:700;border-left:3px solid #385389;}';
        document.head.appendChild(style);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
})();

/* Header language switcher with flags.
 * Uses Google Translate's own "googtrans" cookie, so the chosen language
 * stays active on every page; the hidden #gj_gtrans widget (footer.php)
 * does the actual translating. */
(function () {
    var script = document.currentScript;
    var flagBase = (script && script.getAttribute('data-flag-base')) || '/dist/img/flags/';
    var LANGS = [
        { code: 'en', flag: 'gb', name: 'English', en: 'English' },
        { code: 'km', flag: 'kh', name: 'ភាសាខ្មែរ', en: 'Khmer' },
        { code: 'zh-CN', flag: 'cn', name: '中文 (简体)', en: 'Chinese' },
        { code: 'th', flag: 'th', name: 'ภาษาไทย', en: 'Thai' },
        { code: 'vi', flag: 'vn', name: 'Tiếng Việt', en: 'Vietnamese' },
        { code: 'ar', flag: 'sa', name: 'العربية', en: 'Arabic' }
    ];

    function currentCode() {
        var m = document.cookie.match(/(?:^|;\s*)googtrans=([^;]*)/);
        var code = m ? decodeURIComponent(m[1]).split('/').pop() : 'en';
        for (var i = 0; i < LANGS.length; i++) if (LANGS[i].code === code) return code;
        return 'en';
    }

    /* Google Translate runs in the browser after the page has loaded, so the
     * English page would flash first. When a language other than English is
     * chosen, hide the page (this script runs in <head>, before anything is
     * drawn) and show it once Google marks <html> as translated. A safety
     * timeout always shows the page, e.g. if Google can't be reached. */
    (function hideUntilTranslated() {
        var html = document.documentElement;
        if (currentCode() === 'en') return;
        html.classList.add('gw-translating');
        var done = false;
        function reveal() {
            if (done) return;
            done = true;
            html.classList.remove('gw-translating');
            if (observer) observer.disconnect();
        }
        function isTranslated() { return /\btranslated-(ltr|rtl)\b/.test(html.className); }
        // Google marks <html> a little before the words change; the translated
        // words arrive wrapped in <font> tags. Show the page when they arrive,
        // or shortly after the mark if none show up (e.g. nothing to translate).
        var marked = false;
        var observer = window.MutationObserver ? new MutationObserver(function (records) {
            if (!marked && isTranslated()) { marked = true; setTimeout(reveal, 1200); }
            for (var i = 0; i < records.length; i++) {
                var added = records[i].addedNodes;
                for (var j = 0; j < added.length; j++) {
                    if (added[j].nodeName === 'FONT') { setTimeout(reveal, 150); return; }
                }
            }
        }) : null;
        if (observer) observer.observe(html, { attributes: true, attributeFilter: ['class'], childList: true, subtree: true });
        setTimeout(reveal, 5000);

        // Google only translates from the cookie after the window "load" event
        // (all images etc.). Start it as soon as its hidden widget is ready instead.
        var code = currentCode(), tries = 0;
        (function kick() {
            var combo = document.querySelector('#gj_gtrans select.goog-te-combo');
            if (combo && combo.options.length > 1) {
                if (!isTranslated() && combo.value !== code) {
                    combo.value = code;
                    var ev = document.createEvent('HTMLEvents');
                    ev.initEvent('change', true, true);
                    combo.dispatchEvent(ev);
                }
                return;
            }
            if (!done && ++tries < 100) setTimeout(kick, 50);
        })();
        window.addEventListener('load', function () {
            // Pages without the Google widget never translate: show them right away.
            if (!document.getElementById('gj_gtrans') || !document.querySelector('script[src*="translate_a/element.js"]')) reveal();
            else if (isTranslated()) reveal();
        });
    })();

    function setCookie(value, domain) {
        var c = 'googtrans=' + value + '; path=/' + (domain ? '; domain=' + domain : '');
        document.cookie = value ? c : c + '; expires=Thu, 01 Jan 1970 00:00:00 GMT';
    }

    function choose(code) {
        var host = location.hostname;
        var domains = ['', host];
        if (!/^[\d.]+$/.test(host) && host.indexOf('.') > 0) domains.push('.' + host.split('.').slice(-2).join('.'));
        for (var i = 0; i < domains.length; i++) setCookie('', domains[i]); // clear old values everywhere
        if (code !== 'en') setCookie('/en/' + code, '');
        var url = location.href.replace(/#googtrans\([^)]*\)/, '');
        if (url.slice(-1) === '#') url = url.slice(0, -1);
        location.replace(url);
    }

    function flagImg(lang) {
        return '<img class="gw-lang-flag" src="' + flagBase + lang.flag + '.svg" alt="" width="22" height="15">';
    }

    function build(mount) {
        var cur = currentCode(), active = LANGS[0], i;
        for (i = 0; i < LANGS.length; i++) if (LANGS[i].code === cur) active = LANGS[i];
        var html = '<div class="gw-lang notranslate" translate="no">' +
            '<button type="button" class="gw-lang-btn" aria-haspopup="true" aria-expanded="false" title="Language">' +
            flagImg(active) + '<span class="gw-lang-label">' + active.name + '</span>' +
            '<svg class="gw-lang-caret" viewBox="0 0 10 10" aria-hidden="true"><path d="M1.5 3.5 5 7l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>' +
            '</button><ul class="gw-lang-menu" role="menu">';
        for (i = 0; i < LANGS.length; i++) {
            var l = LANGS[i];
            html += '<li role="none"><button type="button" class="gw-lang-option" role="menuitemradio" data-code="' + l.code + '" aria-checked="' + (l.code === cur) + '">' +
                flagImg(l) + '<span class="gw-lang-names">' + l.name + (l.name !== l.en ? '<small>' + l.en + '</small>' : '') + '</span>' +
                '<svg class="gw-lang-check" viewBox="0 0 14 14" aria-hidden="true"><path d="M2.5 7.5 5.5 10.5 11.5 3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>' +
                '</button></li>';
        }
        mount.innerHTML = html + '</ul></div>';

        var root = mount.firstChild, btn = root.querySelector('.gw-lang-btn');
        function open(state) {
            root.classList.toggle('is-open', state);
            btn.setAttribute('aria-expanded', state ? 'true' : 'false');
            if (state) { var sel = root.querySelector('[aria-checked="true"]'); if (sel) sel.focus(); }
        }
        // no stopPropagation: the click must reach Bootstrap so other open dropdowns close
        btn.addEventListener('click', function () { open(!root.classList.contains('is-open')); });
        if (window.jQuery) jQuery(document).on('show.bs.dropdown', function () { open(false); });
        root.querySelector('.gw-lang-menu').addEventListener('click', function (e) {
            var opt = e.target.closest ? e.target.closest('.gw-lang-option') : null;
            if (!opt) return;
            open(false);
            if (opt.getAttribute('data-code') !== cur) choose(opt.getAttribute('data-code'));
        });
        root.addEventListener('keydown', function (e) {
            var opts = Array.prototype.slice.call(root.querySelectorAll('.gw-lang-option'));
            var idx = opts.indexOf(document.activeElement);
            if (e.key === 'Escape') { open(false); btn.focus(); }
            else if (e.key === 'ArrowDown') { e.preventDefault(); if (!root.classList.contains('is-open')) open(true); else opts[(idx + 1) % opts.length].focus(); }
            else if (e.key === 'ArrowUp' && idx >= 0) { e.preventDefault(); opts[(idx - 1 + opts.length) % opts.length].focus(); }
        });
        document.addEventListener('click', function (e) { if (!root.contains(e.target)) open(false); });
    }

    function init() {
        var mounts = document.querySelectorAll('[data-gw-lang]');
        for (var i = 0; i < mounts.length; i++) build(mounts[i]);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();

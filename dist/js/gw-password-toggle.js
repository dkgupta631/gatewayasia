/* Show / hide button for every password field in the project.
 * - Adds an eye button inside each <input type="password">, including fields that
 *   appear later (popups, AJAX forms).
 * - Self-contained (own CSS + SVG icons), so it also works on the login pages.
 * - Opt out for a field with data-no-toggle.
 * Loaded by header.php / header_emp / header_owner / header_ten / header_saas and the login pages. */
(function () {
    if (window.gwPasswordToggle) return;
    window.gwPasswordToggle = true;

    var EYE = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M1.5 12S5.5 4.5 12 4.5 22.5 12 22.5 12 18.5 19.5 12 19.5 1.5 12 1.5 12z"/><circle cx="12" cy="12" r="3.2" fill="none" stroke="currentColor" stroke-width="2"/></svg>';
    var EYE_OFF = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M10.6 5.1A10.4 10.4 0 0 1 12 4.5C18.5 4.5 22.5 12 22.5 12a18 18 0 0 1-3.1 4.1M6.6 6.6C3.4 8.6 1.5 12 1.5 12S5.5 19.5 12 19.5c1.9 0 3.6-.6 5-1.5M9.9 9.9a3 3 0 0 0 4.2 4.2M2 2l20 20"/></svg>';

    var css = '' +
        '.gw-pw-wrap{position:relative;display:block}' +
        '.gw-pw-wrap.gw-pw-inline{display:inline-block;vertical-align:middle}' +
        '.input-group>.gw-pw-wrap{display:table-cell;width:100%;vertical-align:middle}' +
        '.input-group>.gw-pw-wrap>.form-control{border-radius:inherit}' +
        '.gw-pw-btn{position:absolute;top:50%;right:6px;transform:translateY(-50%);z-index:5;' +
            'display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;' +
            'margin:0;padding:0;border:0;border-radius:8px;background:transparent;color:#64748b;cursor:pointer;' +
            'transition:background-color .15s,color .15s;-webkit-tap-highlight-color:transparent}' +
        '.gw-pw-wrap .gw-pw-btn:hover{background:rgba(30,58,138,.08)!important;border:0!important;color:#1e3a8a}' +
        '.gw-pw-btn:focus{outline:none}' +
        '.gw-pw-btn:focus-visible{box-shadow:0 0 0 2px rgba(96,165,250,.7)}' +
        '.gw-pw-btn[aria-pressed="true"]{color:#1e3a8a}' +
        '.gw-pw-btn svg{display:block;pointer-events:none}' +
        /* Edge/IE draw their own reveal eye: keep just one */
        'input.gw-pw-input::-ms-reveal,input.gw-pw-input::-ms-clear{display:none}' +
        '@media print{.gw-pw-btn{display:none!important}}';

    function addStyle() {
        if (document.getElementById('gw-pw-style')) return;
        var s = document.createElement('style');
        s.id = 'gw-pw-style';
        s.appendChild(document.createTextNode(css));
        (document.head || document.documentElement).appendChild(s);
    }

    function setVisible(input, btn, show) {
        // keep the caret where it was
        var start = null, end = null;
        try { start = input.selectionStart; end = input.selectionEnd; } catch (e) {}
        input.type = show ? 'text' : 'password';
        btn.innerHTML = show ? EYE_OFF : EYE;
        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        btn.title = show ? 'Hide password' : 'Show password';
        if (start !== null) { try { input.setSelectionRange(start, end); } catch (e) {} }
    }

    function enhance(input) {
        if (input.getAttribute('data-gw-pw') || input.hasAttribute('data-no-toggle')) return;
        if (!input.parentNode) return;
        input.setAttribute('data-gw-pw', '1');
        input.classList.add('gw-pw-input');

        var wrap = document.createElement('span');
        wrap.className = 'gw-pw-wrap';
        var display = window.getComputedStyle(input).display;
        if (display === 'inline' || display === 'inline-block') wrap.className += ' gw-pw-inline';
        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(input);

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'gw-pw-btn';
        btn.tabIndex = 0;
        wrap.appendChild(btn);
        setVisible(input, btn, false);

        // room for the button so typed text never runs under it
        var pad = parseFloat(window.getComputedStyle(input).paddingRight) || 0;
        if (pad < 40) input.style.setProperty('padding-right', '42px', 'important');

        btn.addEventListener('mousedown', function (e) { e.preventDefault(); }); // keep focus in the field
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            setVisible(input, btn, input.type === 'password');
            input.focus();
        });
        // submit as a password field again (password managers, no plain text left on screen)
        if (input.form && !input.form.getAttribute('data-gw-pw-form')) {
            input.form.setAttribute('data-gw-pw-form', '1');
            input.form.addEventListener('submit', function () {
                var fields = this.querySelectorAll('input.gw-pw-input');
                for (var i = 0; i < fields.length; i++) {
                    var b = fields[i].parentNode.querySelector('.gw-pw-btn');
                    if (b && fields[i].type !== 'password') setVisible(fields[i], b, false);
                }
            });
        }
    }

    function scan(root) {
        if (!root || !root.querySelectorAll) return;
        if (root.matches && root.matches('input[type="password"]')) enhance(root);
        var list = root.querySelectorAll('input[type="password"]');
        for (var i = 0; i < list.length; i++) enhance(list[i]);
    }

    function start() {
        addStyle();
        scan(document);
        if (window.MutationObserver) {
            new MutationObserver(function (records) {
                for (var i = 0; i < records.length; i++) {
                    var added = records[i].addedNodes;
                    for (var j = 0; j < added.length; j++) if (added[j].nodeType === 1) scan(added[j]);
                }
            }).observe(document.documentElement, { childList: true, subtree: true });
        }
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
    else start();
})();

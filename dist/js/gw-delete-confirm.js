/* Every Delete / Void / Remove button asks for confirmation first (loaded by all page headers).
 *
 * - A button whose own code already calls confirm() keeps its message, shown in the styled popup.
 * - A button with no confirmation gets a standard "Are you sure?" popup.
 * Uses window.gwConfirm (gw-app-shell.js); pages without it fall back to the browser's confirm().
 *
 * Markup options:
 *   data-gw-own-confirm  the click handler asks by itself (confirm() or gwConfirm()): never ask on top of it
 *   data-gw-no-confirm   never ask for this button
 */
(function () {
    'use strict';
    var CLICKABLE = 'a, button, input, label, select, textarea, [onclick]';
    var ICON = '.fa-trash, .fa-trash-o, .fa-trash-alt';
    // Menus, dialogs that are already a confirmation, and rich text editors.
    var SKIP = '.main-sidebar, .main-header, .gw-confirm, .jconfirm, .cke, .note-editor, .note-popover, .note-modal, [data-gw-no-confirm]';
    var CALL = /(?:^|[^.\w])((?:delete|void|remove|trash)\w+|delete|remove)\s*\(/i;
    var CLASS = /(?:^|[\s_-])(?:delete|remove|del|trash)(?:[\s_-]|$)|RemoveRow/i;
    var LABEL = /^(?:delete|void|remove)\b/i;
    var replaying = false;

    function attr(el, name) { return el.getAttribute(name) || ''; }
    function labels(el) {
        return [el.tagName === 'INPUT' ? el.value : el.textContent, attr(el, 'data-original-title'), attr(el, 'title'), attr(el, 'aria-label')]
            .map(function (t) { return (t || '').replace(/\s+/g, ' ').trim(); });
    }

    function findDelete(target) {
        if (!target || !target.closest || target.closest(SKIP)) return null;
        var icon = target.closest(ICON), el = target.closest(CLICKABLE);
        if (!el) return icon; // bare trash icon used as a button
        if (/^(LABEL|SELECT|TEXTAREA)$/.test(el.tagName)) return null;
        if (el.tagName === 'INPUT' && !/^(button|submit|image)$/i.test(el.type)) return null;
        if (el.disabled || el.hasAttribute('disabled') || el.classList.contains('disabled')) return null;
        if (/^modal$/i.test(attr(el, 'data-toggle') || attr(el, 'data-bs-toggle'))) return null; // opens its own dialog
        if (el.form && el.type === 'submit' && el.form.hasAttribute('data-gw-confirm')) return null; // handled in gw-app-shell.js
        if (icon || el.querySelector(ICON) || CALL.test(attr(el, 'onclick'))) return el;
        // A normal link that only mentions "delete" / "void" just opens a page.
        var href = attr(el, 'href');
        if (el.tagName === 'A' && href && !/^(#|javascript:)/i.test(href) && !/[?&](?:del|delete|delid|delete_id)=/i.test(href)) return null;
        if (!/^(A|BUTTON|INPUT)$/.test(el.tagName)) return null;
        if (CLASS.test(attr(el, 'class'))) return el;
        return labels(el).some(function (t) { return t.length < 40 && LABEL.test(t); }) ? el : null;
    }

    // Does the button's own code call confirm()?
    function asksItself(el) {
        if (el.hasAttribute('data-gw-own-confirm')) return true;
        var code = attr(el, 'onclick');
        if (el.form && el.type === 'submit') code += ';' + attr(el.form, 'onsubmit');
        if (/\bconfirm\s*\(/i.test(code)) return true;
        return (code.match(/[\w$]+(?=\s*\()/g) || []).some(function (name) {
            var fn = window[name];
            return typeof fn === 'function' && /\bconfirm\s*\(/i.test(Function.prototype.toString.call(fn));
        });
    }

    function popup(el, message, onOk) {
        var isVoid = labels(el).some(function (t) { return /^void\b/i.test(t); }) || /\bvoid\w+\s*\(/i.test(attr(el, 'onclick'));
        var word = isVoid ? 'Void' : 'Delete';
        message = message ? String(message).replace(/\s+\?/g, '?').trim() : 'Are you sure you want to ' + word.toLowerCase() + ' this?';
        if (window.gwConfirm) window.gwConfirm({ title: 'Confirm ' + word, message: message, ok: word }, onOk);
        else if (window.confirm(message)) onOk();
    }

    // Repeat the click with confirm() answered "yes" for the first `granted` questions.
    // The next question is shown in the popup, and "yes" there repeats the click once more.
    function run(target, el, granted) {
        var nativeConfirm = window.confirm, asked = 0, question = null;
        window.confirm = function (message) {
            if (question === null && asked++ < granted) return true;
            if (question === null) question = message || '';
            return false;
        };
        replaying = true;
        try { target.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, view: window })); }
        finally { replaying = false; window.confirm = nativeConfirm; }
        if (question !== null) popup(el, question, function () { run(target, el, granted + 1); });
    }

    // Window + capture: runs before every other click handler on the page.
    window.addEventListener('click', function (e) {
        if (replaying || !e.isTrusted || e.button !== 0) return; // only real user clicks
        var target = e.target, el = findDelete(target);
        if (!el) return;
        var own = asksItself(el);
        if (own && !window.gwConfirm) return; // the browser's confirm() already works there
        e.preventDefault();
        e.stopImmediatePropagation();
        if (own) run(target, el, 0);
        else popup(el, '', function () { run(target, el, Infinity); });
    }, true);
})();

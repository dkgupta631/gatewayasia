/* Back buttons (2026-12-16): every page-header back button (the fa-reply arrow) returns to the page the
 * user came from. When there is no previous page in this site (opened in a new tab, direct link), the
 * button's own link is used as before. */
(function () {
  function sameSitePrevious() {
    if (!document.referrer || window.history.length < 2) return false;
    try {
      var ref = new URL(document.referrer);
      if (ref.origin !== window.location.origin) return false;
      // After a form post that redirects to the same page, "previous" would be this page again.
      return ref.pathname + ref.search !== window.location.pathname + window.location.search;
    } catch (e) { return false; }
  }

  document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest && e.target.closest('a');
    if (!a || a.target === '_blank' || a.hasAttribute('data-gw-no-back')) return;
    var icon = a.querySelector('.fa-reply');
    if (!icon || a.textContent.trim().length > 20) return; // only the icon-style back buttons
    if (!sameSitePrevious()) return; // keep the button's own link
    e.preventDefault();
    window.history.back();
  }, true);
})();

/* Contract PDF export: turns each A4 page (.tf-page) of a contract document into one PDF page.
 * Needs dist/js/vendor/html-to-image-1.11.13.js and jsPDF (header.php loads dist/js/jspdf/jspdf.debug.js).
 * Usage: gwContractPdf(documentElement, 'Tenancy-Form.pdf').then(...)
 * The pages are cloned off-screen at their real size (794px = A4 width at 96 dpi), so a
 * zoomed preview does not change the PDF. Text (including Chinese) is drawn by the browser
 * with system fonts, so no PDF font setup is needed. */
(function () {
    /* Keep every A4 page (.tf-page, fixed 1123px tall) to one sheet: when the content is
     * taller, the page's font size (all spacing is in em) is reduced step by step until it
     * fits. The page must be visible (laid out) when this runs. */
    window.gwFitPages = function (root, base, min) {
        // a document may set its own starting size: <div class="tfdoc" data-fit-base="14">
        var own = root && root.getAttribute ? parseFloat(root.getAttribute('data-fit-base')) : 0;
        base = base || own || 12.5; min = min || 8.5;
        Array.prototype.forEach.call((root || document).querySelectorAll('.tf-page'), function (page) {
            var fs = base;
            page.style.fontSize = fs + 'px';
            if (!page.clientHeight) return;
            while (page.scrollHeight > page.clientHeight + 1 && fs > min) {
                fs = Math.round((fs - 0.25) * 100) / 100;
                page.style.fontSize = fs + 'px';
            }
        });
    };
    function waitImages(root) {
        return Promise.all(Array.prototype.map.call(root.querySelectorAll('img'), function (img) {
            if (!img.getAttribute('src') || img.style.display === 'none') return null;
            if (img.complete) return null;
            return new Promise(function (res) { img.onload = img.onerror = res; });
        }));
    }

    function makePdf() {
        if (window.jsPDF) return new window.jsPDF('p', 'mm', 'a4');
        if (window.jspdf && window.jspdf.jsPDF) return new window.jspdf.jsPDF({ unit: 'mm', format: 'a4' });
        return null;
    }

    window.gwContractPdf = function (docEl, filename, opts) {
        opts = opts || {};
        var pdf = makePdf();
        if (!window.htmlToImage || !pdf) {
            return Promise.reject(new Error('The PDF tool did not load. Please refresh the page and try again.'));
        }
        var host = document.createElement('div');
        host.setAttribute('aria-hidden', 'true');
        host.style.cssText = 'position:absolute;left:-12000px;top:0;width:794px;background:#fff;';
        var clone = docEl.cloneNode(true);
        clone.classList.add('tf-final', 'tf-pdf');
        clone.style.zoom = '1';
        clone.style.transform = 'none';
        host.appendChild(clone);
        document.body.appendChild(host);

        // empty or hidden images would make the renderer fail
        Array.prototype.forEach.call(clone.querySelectorAll('img'), function (img) {
            if (!img.getAttribute('src') || img.style.display === 'none') img.parentNode.removeChild(img);
        });
        var pages = clone.querySelectorAll('.tf-page');
        Array.prototype.forEach.call(pages, function (p) { p.style.boxShadow = 'none'; p.style.margin = '0'; });
        var W = 210, H = 297;

        var chain = waitImages(clone).then(function () { window.gwFitPages(clone, opts.fontSize); });
        Array.prototype.forEach.call(pages, function (page, idx) {
            chain = chain.then(function () {
                return window.htmlToImage.toCanvas(page, {
                    pixelRatio: opts.scale || 2, backgroundColor: '#ffffff', skipFonts: true,
                    width: page.offsetWidth, height: page.offsetHeight
                });
            }).then(function (canvas) {
                if (idx > 0) pdf.addPage();
                var w = W, h = canvas.height * W / canvas.width;
                if (h > H) { w = W * H / h; h = H; } // an over-long page is shrunk to fit one sheet
                pdf.addImage(canvas.toDataURL('image/jpeg', 0.92), 'JPEG', (W - w) / 2, 0, w, h);
            });
        });
        function cleanup() { if (host.parentNode) host.parentNode.removeChild(host); }
        return chain.then(function () {
            cleanup();
            pdf.save(filename || 'contract.pdf');
        }, function (err) {
            cleanup();
            throw (err instanceof Error) ? err : new Error('Could not draw the document (an attached image may not have loaded). Please try again.');
        });
    };
})();

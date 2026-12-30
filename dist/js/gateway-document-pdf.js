(function () {
    var margin = 10;
    var pageWidth = 190;
    var pageHeight = 277;
    var pixelsPerMillimetre = 350 / 25.4;
    var fontPromise;

    function readDataUrl(response) {
        if (!response.ok) throw new Error('Unable to load PDF font');
        return response.blob().then(function (blob) {
            return new Promise(function (resolve, reject) {
                var reader = new FileReader();
                reader.onload = function () { resolve(reader.result); };
                reader.onerror = reject;
                reader.readAsDataURL(blob);
            });
        });
    }

    function documentFonts() {
        if (fontPromise) return fontPromise;
        var styles = document.querySelector('link[data-gateway-document-fonts]');
        if (!styles || !styles.sheet) return Promise.reject(new Error('PDF font stylesheet unavailable'));
        var rules = Array.prototype.map.call(styles.sheet.cssRules, function (rule) {
            var css = rule.cssText;
            var asset = /url\(["']?([^"')]+)["']?\)/.exec(css);
            if (!asset) return Promise.resolve(css);
            return fetch(new URL(asset[1], styles.href)).then(readDataUrl).then(function (font) {
                return css.replace(asset[0], 'url("' + font + '")');
            });
        });
        fontPromise = Promise.all(rules).then(function (fontRules) { return fontRules.join('\n'); });
        fontPromise.catch(function () { fontPromise = null; });
        return fontPromise;
    }

    function loadPageImage(svg) {
        return new Promise(function (resolve, reject) {
            var page = new Image();
            page.onload = function () { resolve(page); };
            page.onerror = function () { reject(new Error('Unable to render PDF page')); };
            page.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(new XMLSerializer().serializeToString(svg));
        });
    }

    function needsPrintForImages(root) {
        var images = Array.prototype.map.call(root.querySelectorAll('img'), function (img) {
            var ready = typeof img.decode === 'function' ? img.decode() : Promise.resolve();
            return ready.then(function () {
                if (!img.naturalWidth) throw new Error('Image not loaded');
                var url = new URL(img.currentSrc || img.src, document.baseURI);
                if (!/^https?:$/.test(url.protocol) || url.origin === window.location.origin) return false;
                return fetch(url).then(function (response) { return !response.ok; }, function () { return true; });
            }).catch(function () {
                var error = new Error('A contract image could not load. Check the image in the contract template.');
                error.missingTemplateImage = true;
                throw error;
            });
        });
        return Promise.all(images).then(function (results) { return results.some(Boolean); });
    }

    window.gatewayBindDocumentPdf = function (settings) {
        var documentElement = document.getElementById(settings.documentId);
        var button = document.getElementById(settings.buttonId);
        var status = document.getElementById(settings.buttonId + '-status');
        if (!documentElement || !button || !status) return;

        function download() {
            if (button.disabled) return;
            button.disabled = true;
            status.textContent = 'Preparing PDF...';
            // pageSelector: elements inside the document that each start on a new PDF page.
            var pages = settings.pageSelector ? Array.prototype.slice.call(documentElement.querySelectorAll(settings.pageSelector)) : [];
            [documentElement].concat(pages).forEach(function (element) { element.classList.add(settings.layoutClass); });
            var finished = false;
            var timer;
            function restartTimer() {
                clearTimeout(timer);
                timer = setTimeout(function () { finish(false); }, 60000);
            }
            restartTimer();

            function finish(success, message) {
                if (finished) return;
                finished = true;
                clearTimeout(timer);
                [documentElement].concat(pages).forEach(function (element) { element.classList.remove(settings.layoutClass); });
                button.disabled = false;
                status.textContent = message || (success ? 'PDF download ready.' : 'Unable to download the PDF. Please use Print or try again.');
            }

            function exportPages() {
                if (finished) return;
                var bounds = documentElement.getBoundingClientRect();
                var width = Math.ceil(bounds.width);
                var height = Math.ceil(bounds.height);
                if (!width || !height) throw new Error('Empty document');
                var blocks = Array.prototype.map.call(documentElement.querySelectorAll(settings.keepTogether), function (element) {
                    var box = element.getBoundingClientRect();
                    return { top: Math.floor(box.top - bounds.top), bottom: Math.ceil(box.bottom - bounds.top) };
                });
                var pageTops = pages.map(function (element) {
                    return Math.floor(element.getBoundingClientRect().top - bounds.top);
                });
                return documentFonts().then(function (fontEmbedCSS) {
                    if (finished) return;
                    return window.htmlToImage.toSvg(documentElement, {
                        width: width,
                        height: height,
                        backgroundColor: '#ffffff',
                        fontEmbedCSS: fontEmbedCSS,
                        style: { margin: '0', transform: 'none' }
                    });
                }).then(function (snapshot) {
                    if (!finished) return createPdf(snapshot, width, height, blocks, pageTops);
                });
            }

            function createPdf(snapshot, width, height, blocks, pageTops) {
                var svg = new DOMParser().parseFromString(decodeURIComponent(snapshot.slice(snapshot.indexOf(',') + 1)), 'image/svg+xml').documentElement;
                var documentBox = svg.querySelector('foreignObject');
                if (!documentBox) throw new Error('PDF layout snapshot unavailable');
                documentBox.setAttribute('width', width);
                documentBox.setAttribute('height', height);

                var pdf = new window.jsPDF('p', 'mm', 'a4');
                var scale = pageWidth * pixelsPerMillimetre / width;
                var rowsPerPage = Math.floor(width * pageHeight / pageWidth);
                // singlePage: put the whole document on one A4 page, scaled
                // down only when it is taller than the printable area.
                if (settings.singlePage) {
                    rowsPerPage = height;
                    var fit = Math.min(1, pageHeight / (height * pageWidth / width));
                    scale *= fit;
                }
                var canvas = document.createElement('canvas');
                var context = canvas.getContext('2d', { alpha: false });
                var top = 0;
                var page = 0;

                function renderPage() {
                    if (finished) return;
                    restartTimer();
                    var end = Math.min(top + rowsPerPage, height);
                    pageTops.forEach(function (pageTop) {
                        if (pageTop > top && pageTop < end) end = pageTop;
                    });
                    blocks.forEach(function (block) {
                        if (block.top > top && block.top < end && block.bottom > end && block.bottom - block.top <= rowsPerPage) {
                            end = block.top;
                        }
                    });
                    var sliceHeight = end - top;
                    canvas.width = Math.ceil(width * scale);
                    canvas.height = Math.ceil(sliceHeight * scale);
                    svg.setAttribute('width', canvas.width);
                    svg.setAttribute('height', canvas.height);
                    svg.setAttribute('viewBox', '0 ' + top + ' ' + width + ' ' + sliceHeight);

                    return loadPageImage(svg).then(function (image) {
                        if (finished) return;
                        context.fillStyle = '#fff';
                        context.fillRect(0, 0, canvas.width, canvas.height);
                        context.drawImage(image, 0, 0);
                        if (page > 0) pdf.addPage();
                        var drawWidth = pageWidth, drawHeight = sliceHeight * pageWidth / width;
                        if (drawHeight > pageHeight) {
                            drawWidth = pageWidth * pageHeight / drawHeight;
                            drawHeight = pageHeight;
                        }
                        pdf.addImage(canvas.toDataURL('image/png'), 'PNG', margin + (pageWidth - drawWidth) / 2, margin,
                            drawWidth, drawHeight, 'page-' + page, 'FAST');
                        page++;
                        top = end;
                        if (top < height) return renderPage();
                        pdf.save(settings.filename);
                        finish(true);
                        if (settings.onGenerated) settings.onGenerated();
                    });
                }

                return renderPage();
            }

            Promise.resolve(document.fonts && document.fonts.ready).then(function () {
                return settings.printOnRemoteImage && needsPrintForImages(documentElement);
            }).then(function (usePrint) {
                if (finished) return;
                if (usePrint) {
                    finish(false, 'Choose Save as PDF in the print dialog to include the contract images.');
                    window.print();
                    return;
                }
                return exportPages();
            }).catch(function (error) {
                finish(false, error && error.missingTemplateImage ? error.message : '');
            });
        }

        button.addEventListener('click', download);
        if (settings.autoDownload) {
            if (document.readyState === 'complete') download();
            else window.addEventListener('load', download);
        }
    };
}());

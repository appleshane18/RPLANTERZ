(function () {
    function escapeFilePart(value) {
        return String(value || 'barcode')
            .replace(/[^\w.-]+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '')
            .slice(0, 80) || 'barcode';
    }

    function downloadSvgAsPng(svg, options) {
        const opts = options || {};
        if (!svg) return Promise.reject(new Error('Barcode SVG not found.'));

        const clone = svg.cloneNode(true);
        const bbox = svg.getBBox ? svg.getBBox() : null;
        const width = Math.ceil((bbox && bbox.width ? bbox.width : svg.clientWidth) || 420);
        const height = Math.ceil((bbox && bbox.height ? bbox.height : svg.clientHeight) || 140);
        const padX = 40;
        const padY = 28;
        const label = String(opts.label || opts.code || '').trim();
        const title = String(opts.title || '').trim();
        const canvasW = Math.max(480, width + padX * 2);
        const canvasH = height + padY * 2 + (title ? 36 : 0) + (label ? 34 : 0);

        clone.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
        clone.setAttribute('width', String(width));
        clone.setAttribute('height', String(height));

        const serializer = new XMLSerializer();
        const svgText = serializer.serializeToString(clone);
        const blob = new Blob([svgText], { type: 'image/svg+xml;charset=utf-8' });
        const url = URL.createObjectURL(blob);

        return new Promise(function (resolve, reject) {
            const image = new Image();
            image.onload = function () {
                try {
                    const canvas = document.createElement('canvas');
                    canvas.width = canvasW;
                    canvas.height = canvasH;
                    const ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, canvasW, canvasH);

                    let y = padY;
                    if (title) {
                        ctx.fillStyle = '#0f172a';
                        ctx.font = '700 18px Arial, Helvetica, sans-serif';
                        ctx.textAlign = 'center';
                        ctx.fillText(title, canvasW / 2, y + 18);
                        y += 36;
                    }

                    const drawX = Math.round((canvasW - width) / 2);
                    ctx.drawImage(image, drawX, y, width, height);
                    y += height + 18;

                    if (label) {
                        ctx.fillStyle = '#0f172a';
                        ctx.font = '700 20px ui-monospace, Consolas, monospace';
                        ctx.textAlign = 'center';
                        ctx.fillText(label, canvasW / 2, y + 8);
                    }

                    const filename = escapeFilePart(opts.filename || ('Barcode-' + label)) + '.png';
                    canvas.toBlob(function (pngBlob) {
                        URL.revokeObjectURL(url);
                        if (!pngBlob) {
                            reject(new Error('Could not create PNG.'));
                            return;
                        }
                        const link = document.createElement('a');
                        link.href = URL.createObjectURL(pngBlob);
                        link.download = filename;
                        document.body.appendChild(link);
                        link.click();
                        link.remove();
                        setTimeout(function () { URL.revokeObjectURL(link.href); }, 1000);
                        resolve(true);
                    }, 'image/png');
                } catch (error) {
                    URL.revokeObjectURL(url);
                    reject(error);
                }
            };
            image.onerror = function () {
                URL.revokeObjectURL(url);
                reject(new Error('Could not render barcode image.'));
            };
            image.src = url;
        });
    }

    window.RplanterzBarcodeDownload = {
        downloadSvgAsPng: downloadSvgAsPng,
    };
})();

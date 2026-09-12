<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تصدير {{ $certificates->count() }} شهادة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    @include('certificates.partials.styles')
    <style>
        body { direction: rtl; }
        .bar {
            position: sticky; top: 0; z-index: 10; width: 100%;
            background: #0e2a4a; color: #fff; padding: 14px 20px;
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
            font-family: Cairo, sans-serif; margin: -24px -12px 20px;
        }
        .bar button {
            background: #b08d3e; color: #fff; border: 0; padding: 10px 22px;
            border-radius: 8px; font-family: Cairo, sans-serif; font-size: 15px; cursor: pointer;
        }
        .bar button.ghost { background: transparent; border: 1px solid rgba(255,255,255,.4); }
        .bar button:disabled { opacity: .55; cursor: wait; }
        .bar .count { font-weight: 700; }
        .progress { flex: 1; min-width: 160px; height: 6px; background: rgba(255,255,255,.2); border-radius: 4px; overflow: hidden; }
        .progress i { display: block; height: 100%; width: 0; background: #b08d3e; transition: width .2s; }
        .cert { margin-bottom: 26px; }
        .stage { width: 1123px; max-width: 100%; }
    </style>
</head>
<body>

<div class="bar no-print">
    <span class="count">{{ $certificates->count() }} شهادة جاهزة للتصدير</span>
    <button id="btnZip">🖼️ تحميل الكل PNG (ZIP)</button>
    <button id="btnPdf">📄 تحميل الكل PDF (ZIP)</button>
    <button class="ghost" onclick="window.close()">إغلاق</button>
    <div class="progress"><i id="bar"></i></div>
    <span id="status"></span>
</div>

<div class="stage">
    @foreach ($certificates as $certificate)
        @include('certificates._card', ['certificate' => $certificate, 'cardId' => 'cert-' . $certificate->id])
    @endforeach
</div>

<script src="https://cdn.jsdelivr.net/npm/html-to-image@1.11.13/dist/html-to-image.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
@include('certificates.partials.render-js')
<script>
    const cards = Array.from(document.querySelectorAll('.cert'));
    const bar = document.getElementById('bar');
    const statusEl = document.getElementById('status');
    const buttons = [document.getElementById('btnZip'), document.getElementById('btnPdf')];

    function setBusy(on) {
        buttons.forEach(b => b.disabled = on);
        if (!on) { bar.style.width = '0'; statusEl.textContent = ''; }
    }

    function progress(done, total) {
        bar.style.width = Math.round(done / total * 100) + '%';
        statusEl.textContent = done + ' / ' + total;
    }

    const folder = 'certificates-{{ now()->format('Y-m-d') }}';

    // Both exports produce a ZIP holding one file per certificate inside a
    // single folder — never a merged document.
    async function exportAll(extension, buildFile) {
        setBusy(true);
        try {
            const zip = new JSZip();
            const dir = zip.folder(folder);
            for (let i = 0; i < cards.length; i++) {
                const png = await certToPng(cards[i]);
                const name = cards[i].dataset.fileName + '.' + extension;
                dir.file(name, buildFile(png), { base64: true });
                progress(i + 1, cards.length);
            }
            statusEl.textContent = 'جاري ضغط الملفات…';
            const blob = await zip.generateAsync({ type: 'blob' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = folder + '-' + extension + '.zip';
            a.click();
            URL.revokeObjectURL(a.href);
        } catch (e) {
            alert('تعذّر التصدير: ' + e.message);
        }
        setBusy(false);
    }

    document.getElementById('btnZip').addEventListener('click', function () {
        exportAll('png', png => png.split(',')[1]);
    });

    document.getElementById('btnPdf').addEventListener('click', function () {
        const { jsPDF } = window.jspdf;
        exportAll('pdf', function (png) {
            const pdf = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
            pdf.addImage(png, 'PNG', 0, 0, 297, 210);
            return pdf.output('datauristring').split(',')[1];
        });
    });
</script>

</body>
</html>

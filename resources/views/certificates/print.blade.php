<!DOCTYPE html>
@php
    // ?qr=1 / ?qr=0 previews the other variant without changing the stored record
    $forcedQr = request()->has('qr') ? request()->boolean('qr') : null;
@endphp
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $certificate->certificate_number }} — {{ $certificate->student_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    @include('certificates.partials.styles')
</head>
<body>

<div class="stage">
    @include('certificates._card', ['certificate' => $certificate, 'showQr' => $forcedQr])
</div>

<div class="btns no-print">
    <button onclick="window.print()">🖨️ طباعة</button>
    <button id="btnPng" class="gold">🖼️ تحميل PNG</button>
    <button id="btnPdf" class="gold">📄 تحميل PDF</button>
    <a href="{{ route('verify.show', $certificate->certificate_number) }}">🔎 صفحة التحقق</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/html-to-image@1.11.13/dist/html-to-image.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
@include('certificates.partials.render-js')
<script>
    const certNumber = document.getElementById('cert-page').dataset.fileName;

    function busy(btn, on, label) {
        btn.disabled = on;
        btn.textContent = on ? '⏳ جاري التجهيز…' : label;
    }

    document.getElementById('btnPng').addEventListener('click', async function () {
        const label = this.textContent;
        busy(this, true, label);
        try {
            const url = await certToPng(document.getElementById('cert-page'));
            const a = document.createElement('a');
            a.href = url;
            a.download = certNumber + '.png';
            a.click();
        } catch (e) {
            alert('تعذّر إنشاء الصورة: ' + e.message);
        }
        busy(this, false, label);
    });

    document.getElementById('btnPdf').addEventListener('click', async function () {
        const label = this.textContent;
        busy(this, true, label);
        try {
            const url = await certToPng(document.getElementById('cert-page'));
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
            pdf.addImage(url, 'PNG', 0, 0, 297, 210);
            pdf.save(certNumber + '.pdf');
        } catch (e) {
            alert('تعذّر إنشاء ملف PDF: ' + e.message);
        }
        busy(this, false, label);
    });

    // Scale the fixed A4 canvas down on small screens
    function fitCert() {
        const stage = document.querySelector('.stage');
        const cert = document.getElementById('cert-page');
        const scale = Math.min(1, stage.clientWidth / 1123);
        cert.style.transform = 'scale(' + scale + ')';
        stage.style.height = (794 * scale) + 'px';
    }
    window.addEventListener('resize', fitCert);
    window.addEventListener('load', fitCert);
    fitCert();
</script>

</body>
</html>

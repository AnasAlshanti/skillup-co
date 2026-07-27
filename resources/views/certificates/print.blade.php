<!DOCTYPE html>
@php
    use App\Models\Setting;

    $companyAr = Setting::get('cert_company_ar', 'SkillUp Co');
    $companyEn = Setting::get('cert_company_en', 'SkillUp Co');
    $companyTagline = Setting::get('cert_tagline_en', 'SkillUp Co — Training & Development');
    $ceoName = Setting::get('cert_ceo_name', 'م. إبراهيم بدر');
    $ceoTitleAr = Setting::get('cert_ceo_title_ar', 'المدير التنفيذي');
    $ceoTitleEn = Setting::get('cert_ceo_title_en', 'Chief Executive Officer');

    $studentEn = $certificate->student_name_en ?: $certificate->student_name;
    $courseEn = $certificate->course_name_en ?: $certificate->course_name;
    $trainer = $certificate->instructor_name ?: '—';

    $monthsAr = [1 => 'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    $fmtAr = fn ($d) => $d ? $d->day . ' ' . $monthsAr[$d->month] . ' ' . $d->year : null;
    $fmtEn = fn ($d) => $d ? $d->format('d M Y') : null;

    // Two layouts of the same design: with the QR block, or ID-only.
    // ?qr=1 / ?qr=0 previews the other variant without changing the record.
    $showQr = request()->has('qr')
        ? request()->boolean('qr')
        : (bool) $certificate->show_qr;
    $showQr = $showQr && $certificate->qr_path;

    $hasPeriod = $certificate->start_date && $certificate->end_date;
    $periodEn = $hasPeriod ? $fmtEn($certificate->start_date) . ' — ' . $fmtEn($certificate->end_date) : $fmtEn($certificate->issue_date);
    $periodAr = $hasPeriod ? 'من ' . $fmtAr($certificate->start_date) . ' إلى ' . $fmtAr($certificate->end_date) : $fmtAr($certificate->issue_date);
@endphp
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $certificate->certificate_number }} — {{ $certificate->student_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #e9ebee;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 24px 12px;
        }

        /* A4 landscape @96dpi = 1123 x 794 */
        .stage { width: 1123px; max-width: 100%; }
        .cert {
            position: relative;
            width: 1123px;
            height: 794px;
            background: #fdfdfb;
            font-family: Poppins, sans-serif;
            color: #0e2a4a;
            overflow: hidden;
            transform-origin: top center;
            box-shadow: 0 10px 40px rgba(14, 42, 74, .18);
        }
        .corner { position: absolute; pointer-events: none; }

        .btns { margin-top: 20px; display: flex; gap: 10px; }
        .btns button, .btns a {
            background: #0e2a4a; color: #fff; border: 0; padding: 11px 26px;
            border-radius: 8px; font-family: Cairo, sans-serif; font-size: 15px;
            cursor: pointer; text-decoration: none; direction: rtl;
        }
        .btns .gold { background: #b08d3e; }

        @media print {
            body { background: #fff; padding: 0; display: block; }
            .no-print { display: none !important; }
            .cert { box-shadow: none; transform: none !important; }
            .stage { width: auto; }
            @page { size: A4 landscape; margin: 0; }
        }
    </style>
</head>
<body>

<div class="stage">
<section class="cert" id="cert-page">

    {{-- frame --}}
    <div style="position:absolute; inset:16px; border:2px solid #0e2a4a; pointer-events:none;"></div>
    <div style="position:absolute; inset:23px; border:1px solid #b08d3e; pointer-events:none;"></div>

    {{-- gold corner ornaments --}}
    @php
        $ornament = '<svg width="86" height="86" viewBox="0 0 86 86" fill="none"><path d="M4 84 V20 Q4 4 20 4 H84" stroke="#b08d3e" stroke-width="2.5"></path><path d="M12 84 V26 Q12 12 26 12 H84" stroke="#c9ad6e" stroke-width="1"></path><rect x="14" y="14" width="9" height="9" transform="rotate(45 18.5 18.5)" fill="#b08d3e"></rect><circle cx="4" cy="84" r="2.5" fill="#b08d3e"></circle><circle cx="84" cy="4" r="2.5" fill="#b08d3e"></circle></svg>';
    @endphp
    <div class="corner" style="top:8px; left:8px;">{!! $ornament !!}</div>
    <div class="corner" style="top:8px; right:8px; transform:rotate(90deg);">{!! $ornament !!}</div>
    <div class="corner" style="bottom:8px; right:8px; transform:rotate(180deg);">{!! $ornament !!}</div>
    <div class="corner" style="bottom:8px; left:8px; transform:rotate(270deg);">{!! $ornament !!}</div>

    {{-- watermark seal --}}
    <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; pointer-events:none;">
        <img src="{{ asset('images/cert/header-logo.jpeg') }}" alt="" style="width:480px; height:auto; opacity:0.05; filter:grayscale(35%);">
    </div>

    {{-- content --}}
    <div style="position:relative; height:100%; box-sizing:border-box; padding:32px 64px 30px; display:flex; flex-direction:column;">

        <header style="display:flex; flex-direction:column; align-items:center; gap:5px;">
            <div style="font-family:Cairo,sans-serif; font-weight:700; font-size:16px; letter-spacing:0.02em;">{{ $companyAr }}</div>
            <div style="display:flex; align-items:center; gap:16px;">
                <div style="width:120px; height:1px; background:linear-gradient(to left, #b08d3e, transparent);"></div>
                <img src="{{ asset('images/cert/header-logo.jpeg') }}" alt="{{ $companyEn }}" style="height:120px; width:auto; display:block;">
                <div style="width:120px; height:1px; background:linear-gradient(to right, #b08d3e, transparent);"></div>
            </div>
            <div style="font-size:10px; font-weight:500; letter-spacing:0.32em; text-transform:uppercase; color:#5a6b80;">{{ $companyTagline }}</div>

            <div style="display:flex; flex-direction:column; align-items:center; gap:6px; margin-top:8px;">
                <div style="font-family:'Playfair Display',serif; font-weight:600; font-size:36px; line-height:1; letter-spacing:0.22em; color:#0e2a4a;">CERTIFICATE</div>
                <div style="display:flex; align-items:center; gap:12px; align-self:stretch;">
                    <div style="flex:1; height:1px; background:linear-gradient(to left, #b08d3e, transparent);"></div>
                    <div dir="rtl" style="font-family:Cairo,sans-serif; font-weight:900; font-size:28px; line-height:1; color:#0e2a4a;">شهادة</div>
                    <div style="flex:1; height:1px; background:linear-gradient(to right, #b08d3e, transparent);"></div>
                </div>
            </div>
            <div style="display:flex; align-items:center; gap:14px; margin-top:2px;">
                <div style="font-size:11px; font-weight:500; letter-spacing:0.24em; text-transform:uppercase; color:#8a6d2b;">of Course Completion</div>
                <div style="width:4px; height:4px; background:#b08d3e; transform:rotate(45deg);"></div>
                <div dir="rtl" style="font-family:Cairo,sans-serif; font-size:13px; font-weight:600; color:#8a6d2b;">إتمام دورة تدريبية</div>
            </div>
        </header>

        <div style="flex:1; display:grid; grid-template-columns:1fr 1px 1fr; gap:0 36px; align-items:stretch; margin-top:18px;">

            {{-- English (left) --}}
            <div dir="ltr" style="display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; gap:7px;">
                <div style="font-size:10.5px; font-weight:300; color:#3d4f66;">It is hereby certified by</div>
                <div style="font-family:'Playfair Display',serif; font-size:15px; font-weight:600;">{{ $companyEn }}</div>
                <div style="font-size:10.5px; font-weight:300; color:#3d4f66;">that Mr./Ms.</div>
                <div style="font-family:'Playfair Display',serif; font-style:italic; font-size:29px; font-weight:500; color:#0e2a4a; line-height:1.15;">{{ $studentEn }}</div>
                <div style="display:flex; align-items:center; gap:8px;">
                    <div style="width:70px; height:1px; background:#c9ad6e;"></div>
                    <div style="width:4px; height:4px; background:#b08d3e; transform:rotate(45deg);"></div>
                    <div style="width:70px; height:1px; background:#c9ad6e;"></div>
                </div>
                <div style="font-size:10.5px; font-weight:300; color:#3d4f66; white-space:nowrap;">has successfully completed the training program</div>
                <div style="font-family:'Playfair Display',serif; font-size:17px; font-weight:700; color:#8a6d2b;">{{ $courseEn }}</div>
                <div style="font-size:9.5px; font-weight:300; color:#5a6b80; max-width:330px;">after fulfilling all the approved training requirements.</div>
                <div style="display:flex; gap:26px; margin-top:6px;">
                    @if ($certificate->training_hours)
                        <div style="display:flex; flex-direction:column; gap:2px;">
                            <div style="font-size:8px; font-weight:600; letter-spacing:0.18em; text-transform:uppercase; color:#8a6d2b;">Training Hours</div>
                            <div style="font-size:12px; font-weight:500;">{{ $certificate->training_hours }} Hours</div>
                        </div>
                        <div style="width:1px; background:#dcd3bd;"></div>
                    @endif
                    <div style="display:flex; flex-direction:column; gap:2px;">
                        <div style="font-size:8px; font-weight:600; letter-spacing:0.18em; text-transform:uppercase; color:#8a6d2b;">Duration</div>
                        <div style="font-size:12px; font-weight:500;">{{ $periodEn }}</div>
                    </div>
                </div>
            </div>

            <div style="background:linear-gradient(to bottom, transparent, #b08d3e 20%, #b08d3e 80%, transparent);"></div>

            {{-- Arabic (right) --}}
            <div dir="rtl" lang="ar" style="display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; gap:7px; font-family:Cairo,sans-serif;">
                <div style="font-size:11px; font-weight:400; color:#3d4f66;">تشهد</div>
                <div style="font-size:15px; font-weight:700;"><span style="font-family:'Playfair Display',serif;">{{ $companyEn }}</span></div>
                <div style="font-size:11px; font-weight:400; color:#3d4f66;">بأن السيد/ة</div>
                <div style="font-size:27px; font-weight:900; color:#0e2a4a; line-height:1.25;">{{ $certificate->student_name }}</div>
                <div style="display:flex; align-items:center; gap:8px;">
                    <div style="width:70px; height:1px; background:#c9ad6e;"></div>
                    <div style="width:4px; height:4px; background:#b08d3e; transform:rotate(45deg);"></div>
                    <div style="width:70px; height:1px; background:#c9ad6e;"></div>
                </div>
                <div style="font-size:11px; font-weight:400; color:#3d4f66;">قد أتم بنجاح البرنامج التدريبي</div>
                <div style="font-size:17px; font-weight:700; color:#8a6d2b;">{{ $certificate->course_name }}</div>
                <div style="font-size:10px; font-weight:400; color:#5a6b80; max-width:330px;">وذلك بعد استيفائه جميع متطلبات البرنامج التدريبي المعتمد.</div>
                <div style="display:flex; gap:26px; margin-top:6px;">
                    @if ($certificate->training_hours)
                        <div style="display:flex; flex-direction:column; gap:2px;">
                            <div style="font-size:9px; font-weight:700; color:#8a6d2b;">عدد الساعات</div>
                            <div style="font-size:12px; font-weight:600;">{{ $certificate->training_hours }} ساعة تدريبية</div>
                        </div>
                        <div style="width:1px; background:#dcd3bd;"></div>
                    @endif
                    <div style="display:flex; flex-direction:column; gap:2px;">
                        <div style="font-size:9px; font-weight:700; color:#8a6d2b;">الفترة</div>
                        <div style="font-size:12px; font-weight:600;">{{ $periodAr }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- signatures / stamp / QR --}}
        <div style="display:flex; justify-content:space-between; align-items:flex-end; gap:18px; margin-top:10px;">

            <div style="display:flex; flex-direction:column; align-items:center; gap:3px; min-width:180px;">
                <div dir="rtl" style="font-family:Cairo,sans-serif; font-size:16px; font-weight:700; color:#12355b; line-height:1.4; white-space:nowrap;">{{ $ceoName }}</div>
                <div style="width:170px; height:1px; background:#0e2a4a;"></div>
                <div dir="rtl" style="font-family:Cairo,sans-serif; font-size:10.5px; font-weight:700; white-space:nowrap;">{{ $ceoTitleAr }}</div>
                <div style="font-size:8px; letter-spacing:0.18em; text-transform:uppercase; color:#8a6d2b; white-space:nowrap;">{{ $ceoTitleEn }}</div>
            </div>

            <div style="display:flex; flex-direction:column; align-items:center; justify-content:flex-end; gap:3px;">
                <img src="{{ asset('images/cert/stamp.png') }}" alt="SkillUp Co. stamp" style="width:74px; height:61px; object-fit:contain; display:block; mix-blend-mode:multiply;">
                <div style="font-size:8.5px; letter-spacing:0.18em; text-transform:uppercase; color:#8a6d2b; white-space:nowrap;">Official Stamp · <span dir="rtl" style="font-family:Cairo,sans-serif; letter-spacing:0;">الختم الرسمي</span></div>
            </div>

            <div style="display:flex; flex-direction:column; align-items:center; gap:3px; min-width:180px;">
                <div dir="rtl" style="font-family:Cairo,sans-serif; font-size:16px; font-weight:700; color:#12355b; line-height:1.4; white-space:nowrap;">{{ $trainer }}</div>
                <div style="width:170px; height:1px; background:#0e2a4a;"></div>
                <div dir="rtl" style="font-family:Cairo,sans-serif; font-size:10.5px; font-weight:700; white-space:nowrap;">المدرّب</div>
                <div style="font-size:8px; letter-spacing:0.18em; text-transform:uppercase; color:#8a6d2b; white-space:nowrap;">Trainer</div>
            </div>

            @if ($showQr)
                {{-- Variant A — with QR code --}}
                <div style="display:flex; flex-direction:column; align-items:center; gap:5px; min-width:160px;">
                    <div style="width:78px; height:78px; padding:5px; border:1px solid #dcd3bd; background:#ffffff; display:flex; align-items:center; justify-content:center;">
                        <img src="{{ asset($certificate->qr_path) }}" alt="QR" style="width:68px; height:68px; display:block;">
                    </div>
                    <div style="font-size:9px; font-weight:500; color:#0e2a4a;">
                        Certificate ID · <span dir="rtl" style="font-family:Cairo,sans-serif;">رقم الشهادة</span>: {{ $certificate->certificate_number }}
                    </div>
                    <div style="font-size:9px; font-weight:400; color:#5a6b80;">
                        Issue Date · <span dir="rtl" style="font-family:Cairo,sans-serif;">تاريخ الإصدار</span>: {{ $certificate->issue_date->format('d / m / Y') }}
                    </div>
                </div>
            @else
                {{-- Variant B — certificate ID only, no QR --}}
                <div style="display:flex; flex-direction:column; align-items:center; justify-content:flex-end; gap:6px; min-width:180px;">
                    <div style="display:flex; align-items:center; gap:8px; align-self:stretch;">
                        <div style="flex:1; height:1px; background:linear-gradient(to left, #b08d3e, transparent);"></div>
                        <div style="width:4px; height:4px; background:#b08d3e; transform:rotate(45deg);"></div>
                        <div style="flex:1; height:1px; background:linear-gradient(to right, #b08d3e, transparent);"></div>
                    </div>
                    <div style="font-size:8px; font-weight:600; letter-spacing:0.2em; text-transform:uppercase; color:#8a6d2b;">
                        Certificate ID · <span dir="rtl" style="font-family:Cairo,sans-serif; letter-spacing:0; font-weight:700;">رقم الشهادة</span>
                    </div>
                    <div style="font-family:'Playfair Display',serif; font-size:14px; font-weight:700; letter-spacing:0.04em; color:#0e2a4a; line-height:1;">
                        {{ $certificate->certificate_number }}
                    </div>
                    <div style="font-size:9px; font-weight:400; color:#5a6b80;">
                        Issue Date · <span dir="rtl" style="font-family:Cairo,sans-serif;">تاريخ الإصدار</span>: {{ $certificate->issue_date->format('d / m / Y') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
</div>

<div class="btns no-print">
    <button onclick="window.print()">🖨️ طباعة / حفظ PDF</button>
    <a class="gold" href="{{ route('verify.show', $certificate->certificate_number) }}">🔎 صفحة التحقق</a>
</div>

<script>
    // Scale the fixed A4 canvas down on small screens
    function fitCert() {
        var stage = document.querySelector('.stage');
        var cert = document.getElementById('cert-page');
        var scale = Math.min(1, stage.clientWidth / 1123);
        cert.style.transform = 'scale(' + scale + ')';
        stage.style.height = (794 * scale) + 'px';
    }
    window.addEventListener('resize', fitCert);
    window.addEventListener('load', fitCert);
    fitCert();
</script>

</body>
</html>

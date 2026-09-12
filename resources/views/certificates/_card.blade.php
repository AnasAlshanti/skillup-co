@php
    use App\Models\Setting;

    $companyBrand = Setting::get('cert_brand', 'SkillUp');
    $companyAr = Setting::get('cert_company_ar', 'SkillUp للتدريب والتطوير');
    $companyEn = Setting::get('cert_company_en', 'SkillUp Training & Development');
    $companyTagline = Setting::get('cert_tagline_en', 'Training & Skills Development');
    $ceoName = Setting::get('cert_ceo_name', 'م. إبراهيم بدر');
    $ceoTitleAr = Setting::get('cert_ceo_title_ar', 'المدير التنفيذي');
    $ceoTitleEn = Setting::get('cert_ceo_title_en', 'Chief Executive Officer');

    $studentEn = $certificate->student_name_en ?: $certificate->student_name;
    $courseEn = $certificate->course_name_en ?: $certificate->course_name;
    $trainer = $certificate->instructor_name ?: '—';

    $monthsAr = [1 => 'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    $fmtAr = fn ($d) => $d ? $d->day . ' ' . $monthsAr[$d->month] . ' ' . $d->year : null;
    $fmtEn = fn ($d) => $d ? $d->format('d M Y') : null;

    // Callers may force a variant; otherwise fall back to the stored choice
    $showQr = $showQr ?? (bool) $certificate->show_qr;
    $showQr = $showQr && $certificate->qr_path;

    $hasPeriod = $certificate->start_date && $certificate->end_date;
    $periodEn = $hasPeriod ? $fmtEn($certificate->start_date) . ' — ' . $fmtEn($certificate->end_date) : $fmtEn($certificate->issue_date);
    $periodAr = $hasPeriod ? 'من ' . $fmtAr($certificate->start_date) . ' إلى ' . $fmtAr($certificate->end_date) : $fmtAr($certificate->issue_date);

    // Download filename: "student name - certificate number", stripped of the
    // characters Windows/macOS reject in a file name.
    $fileName = trim(preg_replace(
        '/\s+/u',
        ' ',
        preg_replace('/[\/\\\\:\*\?"<>\|]/u', '', $certificate->student_name . ' - ' . $certificate->certificate_number)
    ));

    $ornament = '<svg width="86" height="86" viewBox="0 0 86 86" fill="none"><path d="M4 84 V20 Q4 4 20 4 H84" stroke="#b08d3e" stroke-width="2.5"></path><path d="M12 84 V26 Q12 12 26 12 H84" stroke="#c9ad6e" stroke-width="1"></path><rect x="14" y="14" width="9" height="9" transform="rotate(45 18.5 18.5)" fill="#b08d3e"></rect><circle cx="4" cy="84" r="2.5" fill="#b08d3e"></circle><circle cx="84" cy="4" r="2.5" fill="#b08d3e"></circle></svg>';
@endphp

<section class="cert" id="{{ $cardId ?? 'cert-page' }}"
         data-cert-number="{{ $certificate->certificate_number }}"
         data-file-name="{{ $fileName }}">

    {{-- frame --}}
    <div style="position:absolute; inset:16px; border:2px solid #0e2a4a; pointer-events:none;"></div>
    <div style="position:absolute; inset:23px; border:1px solid #b08d3e; pointer-events:none;"></div>

    {{-- gold corner ornaments --}}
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
            <div style="display:flex; align-items:center; gap:16px;">
                <div style="width:120px; height:1px; background:linear-gradient(to left, #b08d3e, transparent);"></div>
                <img src="{{ asset('images/cert/header-logo.jpeg') }}" alt="{{ $companyEn }}" style="height:168px; width:auto; display:block;">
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
                <div style="font-size:15px; font-weight:700;">{{ $companyAr }}</div>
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

            <div style="display:flex; align-items:center; justify-content:center; margin-bottom:5px;">
                <img src="{{ asset('images/cert/stamp.png') }}" alt="{{ $companyEn }}" style="width:86px; height:71px; object-fit:contain; display:block; mix-blend-mode:multiply;">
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

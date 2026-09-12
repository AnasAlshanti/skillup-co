<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $certificates = Certificate::with(['user', 'course'])
            ->when($request->q, function ($query, $term) {
                $query->where(fn ($w) => $w->where('certificate_number', 'like', "%$term%")
                    ->orWhere('student_name', 'like', "%$term%"));
            })
            ->latest()->paginate(15)->withQueryString();

        return view('admin.certificates.index', compact('certificates'));
    }

    public function create()
    {
        return view('admin.certificates.form', [
            'certificate' => null,
            'students' => User::where('role', 'student')->get(),
            'courses' => Course::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['certificate_number'] = Certificate::generateNumber();

        $certificate = Certificate::create($data);
        $certificate->update([
            'qr_path' => QrCodeService::generateForCertificate($certificate->certificate_number),
        ]);

        return redirect()->route('admin.certificates.index')->with('success', __('ui.saved_successfully'));
    }

    public function edit(Certificate $certificate)
    {
        return view('admin.certificates.form', [
            'certificate' => $certificate,
            'students' => User::where('role', 'student')->get(),
            'courses' => Course::all(),
        ]);
    }

    public function update(Request $request, Certificate $certificate)
    {
        $certificate->update($this->validated($request));

        if (! $certificate->qr_path) {
            $certificate->update([
                'qr_path' => QrCodeService::generateForCertificate($certificate->certificate_number),
            ]);
        }

        return redirect()->route('admin.certificates.index')->with('success', __('ui.saved_successfully'));
    }

    public function export(Request $request)
    {
        $ids = collect(explode(',', (string) $request->query('ids')))
            ->map(fn ($id) => (int) trim($id))
            ->filter()
            ->take(200);

        abort_if($ids->isEmpty(), 404);

        $certificates = Certificate::whereIn('id', $ids)
            ->orderBy('student_name')
            ->get();

        abort_if($certificates->isEmpty(), 404);

        return view('certificates.export', compact('certificates'));
    }

    public function regenerateQr(Certificate $certificate)
    {
        $certificate->update([
            'qr_path' => QrCodeService::generateForCertificate($certificate->certificate_number),
        ]);

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'student_name' => ['required', 'string', 'max:150'],
            'student_name_en' => ['nullable', 'string', 'max:150'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'course_name' => ['required', 'string', 'max:200'],
            'course_name_en' => ['nullable', 'string', 'max:200'],
            'instructor_name' => ['nullable', 'string', 'max:150'],
            'training_hours' => ['nullable', 'integer', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'issue_date' => ['required', 'date'],
            'status' => ['required', 'in:valid,revoked'],
        ]);

        $data['show_qr'] = $request->boolean('show_qr');

        if ($request->hasFile('file')) {
            $request->validate(['file' => ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240']]);
            $file = $request->file('file');
            $name = uniqid('certificate_') . '.' . strtolower($file->getClientOriginalExtension());
            $file->move(public_path('uploads/certificates'), $name);
            $data['file_path'] = 'uploads/certificates/' . $name;
        }

        return $data;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\PreRegistration;
use App\Models\PreRegistrationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Validator;

class PreRegistrationController extends Controller
{
    /**
     * Show the pre-registration form.
     */
    public function create()
    {
        return view('pre-registration.create');
    }

    /**
     * Store a new pre-registration request.
     */
    public function store(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'father_name' => ['required', 'string', 'max:100'],
            'national_id' => ['required', 'string', 'size:10', 'unique:pre_registrations,national_id'],
            'father_phone' => ['required', 'string', 'max:20'],
            'mother_phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'grade_level' => ['required', 'in:7,10'],
            'field_of_study' => ['required_if:grade_level,10', 'nullable', 'in:math_physics,experimental_sciences,humanities'],
            'documents' => ['nullable', 'array', 'max:10'],
            'documents.*.title' => ['required_with:documents.*.file', 'string', 'max:255'],
            'documents.*.file' => ['required_with:documents.*.title', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png'],
        ]);

        if ($validation->fails()) {
            return redirect()->back()->withErrors($validation)->withInput();
        }

        if (!$this->isValidNationalCode($request->get('national_id'))) {
            return redirect()->back()->withErrors([
                'national_id' => 'کد ملی وارد شده معتبر نمی‌باشد.',
            ])->withInput();
        }

        $plainPassword = Str::random(10);

        $preRegistration = PreRegistration::create([
            'first_name' => $request->get('first_name'),
            'last_name' => $request->get('last_name'),
            'father_name' => $request->get('father_name'),
            'national_id' => $request->get('national_id'),
            'father_phone' => $request->get('father_phone'),
            'mother_phone' => $request->get('mother_phone'),
            'address' => $request->get('address'),
            'grade_level' => $request->get('grade_level'),
            'field_of_study' => $request->get('grade_level') === '10' ? $request->get('field_of_study') : null,
            'status' => 'pending',
            'password' => Hash::make($plainPassword),
        ]);

        $documents = $request->file('documents');
        if ($documents) {
            $titles = $request->input('documents', []);
            foreach ($documents as $index => $document) {
                // In real requests each entry is an UploadedFile; in tests the
                // uploaded file may arrive nested under the 'file' key.
                $file = is_array($document) ? ($document['file'] ?? null) : $document;
                if (! $file instanceof \Symfony\Component\HttpFoundation\File\UploadedFile) {
                    continue;
                }
                $path = $file->store('pre_registrations/documents', 'public');
                $preRegistration->documents()->create([
                    'title' => $titles[$index]['title'] ?? '',
                    'file_path' => $path,
                ]);
            }
        }

        return redirect()->route('pre_registration_login')
            ->with('status', "پیش‌ثبت‌نام با موفقیت ثبت شد. نام کاربری شما کد ملی است و رمزعبور موقت شما: <strong>{$plainPassword}</strong>. با این اطلاعات وارد سیستم شده و وضعیت درخواست خود را بررسی کنید.");
    }

    /**
     * Show the pre-registered student login form.
     */
    public function loginForm()
    {
        return view('pre-registration.login');
    }

    /**
     * Authenticate a pre-registered student using national ID and generated password.
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'national_id' => ['required', 'string', 'size:10'],
            'password' => ['required', 'string'],
        ]);

        $preRegistration = PreRegistration::where('national_id', $request->get('national_id'))->first();

        if (!$preRegistration || !Hash::check($request->get('password'), $preRegistration->password)) {
            return redirect()->back()->withErrors([
                'national_id' => 'کد ملی یا رمزعبور نادرست است.',
            ])->withInput($request->only('national_id'));
        }

        session([
            'pre_registration_id' => $preRegistration->id,
            'pre_registration_name' => $preRegistration->fullName(),
        ]);

        return redirect()->route('pre_registration_status');
    }

    /**
     * Show the pre-registration status for the authenticated pre-registered student.
     */
    public function status()
    {
        $preRegistration = PreRegistration::with('documents')->find(session('pre_registration_id'));

        if (!$preRegistration) {
            return redirect()->route('pre_registration_login');
        }

        return view('pre-registration.status', compact('preRegistration'));
    }

    /**
     * Log out the pre-registered student.
     */
    public function logout()
    {
        session()->forget(['pre_registration_id', 'pre_registration_name']);

        return redirect('/');
    }

    /**
     * Download an uploaded document (only by the owner of the pre-registration).
     */
    public function downloadDocument(Request $request, $document)
    {
        $document = PreRegistrationDocument::findOrFail($document);

        if (!session('pre_registration_id') || $document->pre_registration_id !== (int) session('pre_registration_id')) {
            abort(403);
        }

        return Storage::disk('public')->download($document->file_path, $document->title);
    }

    /**
     * Admin: list all pre-registrations.
     */
    public function adminIndex()
    {
        $preRegistrations = PreRegistration::orderByDesc('created_at')->paginate(20);

        return view('admin.pre-registrations.index', compact('preRegistrations'));
    }

    /**
     * Admin: show a single pre-registration with its documents.
     */
    public function adminShow($id)
    {
        $preRegistration = PreRegistration::with('documents')->findOrFail($id);
        $fieldsOfStudy = PreRegistration::fieldsOfStudy();
        $gradeLevels = PreRegistration::gradeLevels();
        $statuses = PreRegistration::statuses();

        return view('admin.pre-registrations.show', compact(
            'preRegistration',
            'fieldsOfStudy',
            'gradeLevels',
            'statuses'
        ));
    }

    /**
     * Admin: approve a pre-registration.
     */
    public function approve($id)
    {
        $preRegistration = PreRegistration::findOrFail($id);
        $preRegistration->status = 'approved';
        $preRegistration->rejection_reason = null;
        $preRegistration->save();

        return redirect()->back()->with('status', 'پیش‌ثبت‌نام تایید شد.');
    }

    /**
     * Admin: reject a pre-registration with a reason.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $preRegistration = PreRegistration::findOrFail($id);
        $preRegistration->status = 'rejected';
        $preRegistration->rejection_reason = $request->get('rejection_reason');
        $preRegistration->save();

        return redirect()->back()->with('status', 'پیش‌ثبت‌نام رد شد.');
    }

    /**
     * Validate Iranian national code check digit.
     */
    private function isValidNationalCode(string $code): bool
    {
        if (!preg_match('/^\d{10}$/', $code)) {
            return false;
        }

        $digits = str_split($code);
        $checkDigit = (int) $digits[9];
        $sum = 0;

        for ($i = 0; $i < 9; $i++) {
            $sum += (int) $digits[$i] * (10 - $i);
        }

        $remainder = $sum % 11;

        if ($remainder < 2) {
            return $checkDigit === $remainder;
        }

        return $checkDigit === 11 - $remainder;
    }
}

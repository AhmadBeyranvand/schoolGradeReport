<?php

use App\Models\PreRegistration;
use App\Models\PreRegistrationDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

it('shows the pre-registration form to guests', function () {
    $response = $this->get('/pre-register');

    $response->assertStatus(200);
    $response->assertSee('پیش‌ثبت‌نام');
    $response->assertSee('کد ملی');
    $response->assertSee('تلفن پدر');
    $response->assertSee('تلفن مادر');
    $response->assertSee('آدرس سکونت');
    $response->assertSee('پایه تحصیلی');
    $response->assertSee('رشته تحصیلی');
});

it('allows a student to pre-register with all required information', function () {
    $response = $this->post('/pre-register', [
        'first_name' => 'احمد',
        'last_name' => 'احمدی',
        'father_name' => 'علیرضا',
        'national_id' => '0031784364',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'تهران، خیابان انقلاب، پلاک 12',
        'grade_level' => '10',
        'field_of_study' => 'math_physics',
        'documents' => [
            [
                'title' => 'شناسنامه',
                'file' => UploadedFile::fake()->create('shenasname.pdf', 100),
            ],
            [
                'title' => 'نمرات قبلی',
                'file' => UploadedFile::fake()->create('grades.jpg', 50),
            ],
        ],
    ]);

    $registration = PreRegistration::where('national_id', '0031784364')->first();
    expect($registration)->not->toBeNull();

    $response->assertRedirect('/pre-register/login')
        ->assertSessionHas('status', function ($status) {
            return is_string($status) && str_contains($status, 'رمزعبور موقت شما');
        });
    expect($registration->status)->toBe('pending');
    expect($registration->field_of_study)->toBe('math_physics');
    expect($registration->documents)->toHaveCount(2);
});

it('does not require a field of study for 7th grade', function () {
    $this->post('/pre-register', [
        'first_name' => 'سارا',
        'last_name' => 'محمدی',
        'father_name' => 'اصغر',
        'national_id' => '0028374657',
        'father_phone' => '09121111111',
        'mother_phone' => '09122222222',
        'address' => 'اصفهان، خیابان چہارباغ',
        'grade_level' => '7',
    ])->assertSessionHas('status');

    expect(PreRegistration::where('national_id', '0028374657')->value('field_of_study'))->toBeNull();
});

it('requires a unique national id', function () {
    PreRegistration::create([
        'first_name' => 'قبلی',
        'last_name' => 'دانش‌آموز',
        'father_name' => 'پدر',
        'national_id' => '1122334451',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'تهران',
        'grade_level' => '10',
        'field_of_study' => 'humanities',
        'status' => 'pending',
        'password' => Hash::make('password'),
    ]);

    $this->post('/pre-register', [
        'first_name' => 'علی',
        'last_name' => 'اکبر',
        'father_name' => 'حسن',
        'national_id' => '1122334451',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'شیراز',
        'grade_level' => '10',
        'field_of_study' => 'humanities',
    ])->assertSessionHasErrors('national_id');
});

it('requires a valid national id check digit', function () {
    $this->post('/pre-register', [
        'first_name' => 'علی',
        'last_name' => 'اکبر',
        'father_name' => 'حسن',
        'national_id' => '1234567890',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'شیراز',
        'grade_level' => '10',
        'field_of_study' => 'humanities',
    ])->assertSessionHasErrors('national_id');
});

it('requires field of study for 10th grade', function () {
    $this->post('/pre-register', [
        'first_name' => 'ali',
        'last_name' => 'akbar',
        'father_name' => 'hasan',
        'national_id' => '0045678911',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'شیراز',
        'grade_level' => '10',
    ])->assertSessionHasErrors('field_of_study');
});

it('requires document titles when files are uploaded', function () {
    $this->post('/pre-register', [
        'first_name' => 'ali',
        'last_name' => 'akbar',
        'father_name' => 'hasan',
        'national_id' => '0056789017',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'شیراز',
        'grade_level' => '7',
        'documents' => [
            [
                'title' => '',
                'file' => UploadedFile::fake()->create('file.pdf', 100),
            ],
        ],
    ])->assertSessionHasErrors('documents.0.title');
});

it('allows a pre-registered student to login and check their status', function () {
    $password = 'TempPass123';
    $registration = PreRegistration::create([
        'first_name' => 'maryam',
        'last_name' => 'noroozi',
        'father_name' => 'ali',
        'national_id' => '0098765442',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'تهران',
        'grade_level' => '10',
        'field_of_study' => 'experimental_sciences',
        'status' => 'pending',
        'password' => Hash::make($password),
    ]);

    $response = $this->post('/pre-register/login', [
        'national_id' => '0098765442',
        'password' => $password,
    ]);

    $response->assertRedirect('/pre-register/status')
        ->assertSessionHas('pre_registration_id', $registration->id);

    $this->get('/pre-register/status')
        ->assertStatus(200)
        ->assertSee('maryam noroozi')
        ->assertSee('0098765442')
        ->assertSee('در انتظار بررسی');
});

it('rejects login with wrong credentials', function () {
    PreRegistration::create([
        'first_name' => 'ali',
        'last_name' => 'rezaei',
        'father_name' => 'hasan',
        'national_id' => '0098765433',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'تهران',
        'grade_level' => '7',
        'status' => 'pending',
        'password' => Hash::make('correct-password'),
    ]);

    $this->post('/pre-register/login', [
        'national_id' => '0098765433',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('national_id');

    $this->get('/pre-register/status')->assertRedirect('/pre-register/login');
});

it('allows the student to logout', function () {
    $registration = PreRegistration::create([
        'first_name' => 'ali',
        'last_name' => 'rezaei',
        'father_name' => 'hasan',
        'national_id' => '0011223340',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'تهران',
        'grade_level' => '7',
        'status' => 'pending',
        'password' => Hash::make('pass'),
    ]);

    $this->withSession([
        'pre_registration_id' => $registration->id,
        'pre_registration_name' => $registration->fullName(),
    ]);

    $this->post('/pre-register/logout')->assertRedirect('/');

    // After logout, the status page should no longer be accessible.
    $this->get('/pre-register/status')->assertRedirect('/pre-register/login');
});

it('displays all pre-registrations to the admin in the dashboard area', function () {
    $admin = User::create([
        'name' => 'مدیر تست',
        'username' => 'admin'.fake()->unique()->numberBetween(1000, 9999),
        'password' => Hash::make('password'),
    ]);
    $admin->isAdmin = true;
    $admin->save();

    foreach (range(1, 3) as $i) {
        PreRegistration::create([
            'first_name' => "دانش‌آموز {$i}",
            'last_name' => 'تست',
            'father_name' => 'پدر',
            'national_id' => $i . str_pad('0', 8, '0') . $i,
            'father_phone' => '09121234567',
            'mother_phone' => '09127654321',
            'address' => 'تهران',
            'grade_level' => '10',
            'field_of_study' => 'math_physics',
            'status' => 'pending',
            'password' => Hash::make('password'),
        ]);
    }

    $this->actingAs($admin)
        ->get('/admin/pre-registrations')
        ->assertStatus(200)
        ->assertSee('مدیریت درخواست‌های پیش‌ثبت‌نام');
});

it('allows the admin to review details and documents of a pre-registration', function () {
    $admin = User::create([
        'name' => 'مدیر تست',
        'username' => 'admin'.fake()->unique()->numberBetween(1000, 9999),
        'password' => Hash::make('password'),
    ]);
    $admin->isAdmin = true;
    $admin->save();
    $registration = PreRegistration::create([
        'first_name' => 'test',
        'last_name' => 'user',
        'father_name' => 'father',
        'national_id' => '0044332211',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'تهران',
        'grade_level' => '10',
        'field_of_study' => 'experimental_sciences',
        'status' => 'pending',
        'password' => Hash::make('password'),
    ]);
    PreRegistrationDocument::create([
        'pre_registration_id' => $registration->id,
        'title' => 'شناسنامه',
        'file_path' => 'pre_registrations/documents/file.pdf',
    ]);

    $this->actingAs($admin)
        ->get("/admin/pre-registrations/{$registration->id}")
        ->assertStatus(200)
        ->assertSee($registration->fullName())
        ->assertSee('تجربیات')
        ->assertSee('شناسنامه');
});

it('allows the admin to approve a pre-registration', function () {
    $admin = User::create([
        'name' => 'مدیر تست',
        'username' => 'admin'.fake()->unique()->numberBetween(1000, 9999),
        'password' => Hash::make('password'),
    ]);
    $admin->isAdmin = true;
    $admin->save();
    $registration = PreRegistration::create([
        'first_name' => 'pending',
        'last_name' => 'user',
        'father_name' => 'father',
        'national_id' => '0066778891',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'تهران',
        'grade_level' => '7',
        'status' => 'pending',
        'password' => Hash::make('password'),
    ]);

    $this->actingAs($admin)
        ->post("/admin/pre-registrations/{$registration->id}/approve")
        ->assertRedirect();

    expect($registration->fresh()->status)->toBe('approved');
    expect($registration->fresh()->rejection_reason)->toBeNull();
});

it('allows the admin to reject a pre-registration with a reason', function () {
    $admin = User::create([
        'name' => 'مدیر تست',
        'username' => 'admin'.fake()->unique()->numberBetween(1000, 9999),
        'password' => Hash::make('password'),
    ]);
    $admin->isAdmin = true;
    $admin->save();
    $registration = PreRegistration::create([
        'first_name' => 'to',
        'last_name' => 'reject',
        'father_name' => 'father',
        'national_id' => '0077889903',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'تهران',
        'grade_level' => '7',
        'status' => 'pending',
        'password' => Hash::make('password'),
    ]);

    $this->actingAs($admin)
        ->post("/admin/pre-registrations/{$registration->id}/reject", [
            'rejection_reason' => 'مدارک ناکامل است.',
        ])
        ->assertRedirect();

    $fresh = $registration->fresh();
    expect($fresh->status)->toBe('rejected');
    expect($fresh->rejection_reason)->toBe('مدارک ناکامل است.');
});

it('requires a reason when the admin rejects a pre-registration', function () {
    $admin = User::create([
        'name' => 'مدیر تست',
        'username' => 'admin'.fake()->unique()->numberBetween(1000, 9999),
        'password' => Hash::make('password'),
    ]);
    $admin->isAdmin = true;
    $admin->save();
    $registration = PreRegistration::create([
        'first_name' => 'no',
        'last_name' => 'reason',
        'father_name' => 'father',
        'national_id' => '0088990011',
        'father_phone' => '09121234567',
        'mother_phone' => '09127654321',
        'address' => 'تهران',
        'grade_level' => '7',
        'status' => 'pending',
        'password' => Hash::make('password'),
    ]);

    $this->actingAs($admin)
        ->post("/admin/pre-registrations/{$registration->id}/reject", [])
        ->assertSessionHasErrors('rejection_reason');

    expect($registration->fresh()->status)->toBe('pending');
});

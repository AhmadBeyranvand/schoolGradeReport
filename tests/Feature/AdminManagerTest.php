<?php

use App\Models\Classroom;
use App\Models\Course;
use App\Models\Field;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    Field::create(['title' => 'تجربی']);
    Field::create(['title' => 'ریاضی']);
    Classroom::create(['title' => 'دهم تجربی', 'level' => 10, 'field_id' => 1]);
});

function makeAdmin(): User
{
    $admin = User::create([
        'name' => 'مدیر تست',
        'username' => 'admin' . fake()->unique()->numberBetween(1000, 9999),
        'password' => Hash::make('password'),
    ]);
    $admin->isAdmin = true;
    $admin->save();
    return $admin;
}

it('shows the add student form to the admin', function () {
    $admin = makeAdmin();

    $this->actingAs($admin)
        ->get(route('show_student_create'))
        ->assertStatus(200)
        ->assertSee('افزودن دانش‌آموز')
        ->assertSee('کدملی')
        ->assertSee('Username');
});

it('allows the admin to manually add a new student', function () {
    $admin = makeAdmin();

    $this->actingAs($admin)
        ->post(route('store_student'), [
            'first_name' => 'علی',
            'last_name' => 'aledari',
            'father_name' => 'حسین',
            'national_code' => '0011223344',
            'username' => '0011223344',
            'phone' => '09121111111',
            'password' => 'Password123',
            'classroom_id' => 1,
        ])
        ->assertRedirect(route('show_student_manager'))
        ->assertSessionHas('status');

    expect(User::where('username', '0011223344')->where('isAdmin', false)->first())->not->toBeNull();
});

it('requires unique national code and username when adding a student', function () {
    $admin = makeAdmin();
    $existing = User::create([
        'name' => 'كرر',
        'username' => 'dupuser',
        'password' => Hash::make('password'),
    ]);
    $existing->national_code = '0099887766';
    $existing->phone = '09129999999';
    $existing->save();

    $this->actingAs($admin)
        ->post(route('store_student'), [
            'first_name' => 'علی',
            'last_name' => 'aledari',
            'father_name' => 'حسین',
            'national_code' => '0099887766',
            'username' => 'dupuser',
            'phone' => '09121111111',
            'password' => 'Password123',
            'classroom_id' => 1,
        ])
        ->assertSessionHasErrors(['national_code', 'username']);
});

it('shows the course manager list to the admin', function () {
    $admin = makeAdmin();
    Course::create(['title' => 'ریاضی 1', 'unit' => 4, 'level' => 10, 'field_id' => 1]);

    $this->actingAs($admin)
        ->get(route('show_course_manager'))
        ->assertStatus(200)
        ->assertSee('مدیریت دروس')
        ->assertSee('ریاضی 1');
});

it('allows the admin to manually add a new course', function () {
    $admin = makeAdmin();

    $this->actingAs($admin)
        ->post(route('store_course'), [
            'title' => 'فیزیک 1',
            'unit' => 3,
            'level' => 10,
            'field_id' => 1,
        ])
        ->assertRedirect(route('show_course_manager'))
        ->assertSessionHas('status');

    expect(Course::where('title', 'فیزیک 1')->where('field_id', 1)->first())->not->toBeNull();
});

it('allows the admin to edit and update a course', function () {
    $admin = makeAdmin();
    $course = Course::create(['title' => 'شیمی 1', 'unit' => 3, 'level' => 10, 'field_id' => 1]);

    $this->actingAs($admin)
        ->post(route('update_course', ['id' => $course->id]), [
            'title' => 'شیمی پیشرفته',
            'unit' => 4,
            'level' => 10,
            'field_id' => 1,
        ])
        ->assertRedirect(route('show_course_manager'));

    expect($course->fresh()->title)->toBe('شیمی پیشرفته');
    expect($course->fresh()->unit)->toBe(4);
});

it('allows the admin to delete a course', function () {
    $admin = makeAdmin();
    $course = Course::create(['title' => 'Biology 1', 'unit' => 3, 'level' => 10, 'field_id' => 1]);

    $this->actingAs($admin)
        ->delete(route('destroy_course', ['id' => $course->id]))
        ->assertRedirect(route('show_course_manager'));

    expect(Course::find($course->id))->toBeNull();
});

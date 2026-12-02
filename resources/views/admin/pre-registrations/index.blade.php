<x-app-layout>
    <main class="flex flex-col xl:w-3/4 lg:w-3/5 w-full border-l md:p-10 p-3">
        @include('layouts.navigation')

        <section class="pt-10">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">مدیریت درخواست‌های پیش‌ثبت‌نام</h2>
                <a href="{{ route('admin_pre_registrations') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">تازه‌سازی</a>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <th class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">#</th>
                            <th class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">نام و نام خانوادگی</th>
                            <th class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">نام پدر</th>
                            <th class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">کد ملی</th>
                            <th class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">پایه</th>
                            <th class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">رشته تحصیلی</th>
                            <th class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">وضعیت</th>
                            <th class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">تاریخ ثبت</th>
                            <th class="py-3 px-4 text-sm text-gray-600 dark:text-gray-400">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($preRegistrations->count())
                            @foreach ($preRegistrations as $registration)
                                <tr class="border-b border-gray-100 dark:border-gray-700">
                                    <td class="py-3 px-4 text-gray-700 dark:text-gray-300">{{ $registration->id }}</td>
                                    <td class="py-3 px-4 text-gray-700 dark:text-gray-300 font-medium">{{ $registration->fullName() }}</td>
                                    <td class="py-3 px-4 text-gray-700 dark:text-gray-300">{{ $registration->father_name }}</td>
                                    <td class="py-3 px-4 text-gray-700 dark:text-gray-300">{{ $registration->national_id }}</td>
                                    <td class="py-3 px-4 text-gray-700 dark:text-gray-300">پایه {{ \App\Models\PreRegistration::gradeLevels()[$registration->grade_level] ?? $registration->grade_level }}</td>
                                    <td class="py-3 px-4 text-gray-700 dark:text-gray-300">
                                        {{ $registration->field_of_study ? (\App\Models\PreRegistration::fieldsOfStudy()[$registration->field_of_study] ?? $registration->field_of_study) : '—' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium
                                            @switch($registration->status)
                                                @case('pending') bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 @break
                                                @case('approved') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 @break
                                                @case('rejected') bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 @break
                                            @endswitch
                                        ">
                                            {{ \App\Models\PreRegistration::statuses()[$registration->status] ?? $registration->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-gray-700 dark:text-gray-300 text-sm">{{ \Carbon\Carbon::parse($registration->created_at)->format('Y/m/d H:i') }}</td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('admin_pre_registration_show', $registration->id) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline text-sm">مشاهده جزئیات</a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" class="py-8 text-center text-gray-600 dark:text-gray-400">درخواستی برای پیش‌ثبت‌نام ثبت نشده است.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            @if ($preRegistrations->hasPages())
                <div class="flex justify-center mt-6">
                    {{ $preRegistrations->links() }}
                </div>
            @endif
        </section>
    </main>
</x-app-layout>

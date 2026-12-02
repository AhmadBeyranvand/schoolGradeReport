<x-app-layout>
    <div class="max-w-3xl mx-auto">
        @include('layouts.navigation')

        <section class="py-8">
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-8 shadow-xl">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-2xl font-bold">وضعیت درخواست پیش‌ثبت‌نام</h2>
                        <p class="text-gray-600 dark:text-gray-400">دانش‌آwärts عزیز، لطفاً اطلاعات زیر را بررسی کنید.</p>
                    </div>
                    <a href="{{ route('pre_registration_logout') }}" class="text-sm text-red-600 dark:text-red-400 hover:underline">
                        خروج
                    </a>
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-2xl">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">نام و نام خانوادگی</p>
                        <p class="text-lg font-bold">{{ $preRegistration->fullName() }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-2xl">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">نام پدر</p>
                        <p class="text-lg font-bold">{{ $preRegistration->father_name }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-2xl">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">کد ملی</p>
                        <p class="text-lg font-bold">{{ $preRegistration->national_id }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-2xl">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">پایه تحصیلی</p>
                        <p class="text-lg font-bold">پایه {{ \App\Models\PreRegistration::gradeLevels()[$preRegistration->grade_level] ?? $preRegistration->grade_level }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-2xl">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">رشته تحصیلی</p>
                        <p class="text-lg font-bold">{{ $preRegistration->field_of_study ? \App\Models\PreRegistration::fieldsOfStudy()[$preRegistration->field_of_study] ?? $preRegistration->field_of_study : 'مشخص نشده است' }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-2xl col-span-2">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">آدرس سکونت</p>
                        <p class="text-lg font-bold">{{ $preRegistration->address }}</p>
                    </div>
                </div>

                <div class="mb-8">
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">وضعیت درخواست</p>
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full font-medium text-sm
                        @switch($preRegistration->status)
                            @case('pending') bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 @break
                            @case('approved') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 @break
                            @case('rejected') bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 @break
                        @endswitch
                    ">
                        {{ \App\Models\PreRegistration::statuses()[$preRegistration->status] ?? $preRegistration->status }}
                    </span>

                    @if ($preRegistration->status === 'rejected')
                        <div class="mt-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl text-red-800 dark:text-red-200 text-sm">
                            <strong>دلیل رد:</strong> {{ $preRegistration->rejection_reason }}
                        </div>
                    @endif

                    @if ($preRegistration->status === 'approved')
                        <div class="mt-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-2xl text-green-800 dark:text-green-200 text-sm">
                            درخواست شما تایید شده است. عملیات پذیرش نهایی از طریق آموزشگاه دنبال شود.
                        </div>
                    @endif
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">مدارک بارگذاری‌شده</p>
                    @if ($preRegistration->documents->count())
                        <table class="w-full text-left border-collapse mb-6">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <th class="pb-2 text-sm text-gray-600 dark:text-gray-400">عنوان سند</th>
                                    <th class="pb-2 text-sm text-gray-600 dark:text-gray-400">عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($preRegistration->documents as $document)
                                    <tr class="border-b border-gray-100 dark:border-gray-700">
                                        <td class="py-3 text-gray-700 dark:text-gray-300">{{ $document->title }}</td>
                                        <td class="py-3">
                                            <a href="{{ route('pre_registration_document_download', $document->id) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline text-sm">بارگیری</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-600 dark:text-gray-400 text-sm">هیچ سندی بارگذاری نشده است.</p>
                    @endif
                </div>
            </div>
        </section>
    </div>
</x-app-layout>

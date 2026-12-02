<x-app-layout>
    <main class="flex flex-col xl:w-3/4 lg:w-3/5 w-full border-l md:p-10 p-3">
        @include('layouts.navigation')

        <section class="pt-10">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-2xl font-bold">جزئیات درخواست پیش‌ثبت‌نام</h2>
                    <a href="{{ route('admin_pre_registrations') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">بازگشت به لیست</a>
                </div>
            </div>

            @if(session('status'))
                <div class="mb-6 bg-blue-100 rounded-lg p-4 text-blue-800 flex">
                    {{ session('status') }}
                    <span class="px-3 py-1 cursor-pointer text-sm mr-auto bg-blue-800 text-blue-100 rounded">بستن</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden mb-8">
                <table class="w-full text-left border-collapse">
                    <tbody>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-8 w-1/3 text-gray-600 dark:text-gray-400">نام و نام خانوادگی</th>
                            <td class="py-4 px-8 text-gray-700 dark:text-gray-300 font-medium">{{ $preRegistration->fullName() }}</td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-8 text-gray-600 dark:text-gray-400">نام پدر</th>
                            <td class="py-4 px-8 text-gray-700 dark:text-gray-300">{{ $preRegistration->father_name }}</td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-8 text-gray-600 dark:text-gray-400">کد ملی</th>
                            <td class="py-4 px-8 text-gray-700 dark:text-gray-300 font-mono">{{ $preRegistration->national_id }}</td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-8 text-gray-600 dark:text-gray-400">تلفن پدر</th>
                            <td class="py-4 px-8 text-gray-700 dark:text-gray-300">{{ $preRegistration->father_phone }}</td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-8 text-gray-600 dark:text-gray-400">تلفن مادر</th>
                            <td class="py-4 px-8 text-gray-700 dark:text-gray-300">{{ $preRegistration->mother_phone }}</td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-8 text-gray-600 dark:text-gray-400">آدرس سکونت</th>
                            <td class="py-4 px-8 text-gray-700 dark:text-gray-300">{{ $preRegistration->address }}</td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-8 text-gray-600 dark:text-gray-400">پایه تحصیلی</th>
                            <td class="py-4 px-8 text-gray-700 dark:text-gray-300">پایه {{ \App\Models\PreRegistration::gradeLevels()[$preRegistration->grade_level] ?? $preRegistration->grade_level }}</td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-8 text-gray-600 dark:text-gray-400">رشته تحصیلی</th>
                            <td class="py-4 px-8 text-gray-700 dark:text-gray-300">
                                {{ $preRegistration->field_of_study ? (\App\Models\PreRegistration::fieldsOfStudy()[$preRegistration->field_of_study] ?? $preRegistration->field_of_study) : 'تعین نشده است' }}
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-8 text-gray-600 dark:text-gray-400">وضعیت درخواست</th>
                            <td class="py-4 px-8">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium
                                    @switch($preRegistration->status)
                                        @case('pending') bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 @break
                                        @case('approved') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 @break
                                        @case('rejected') bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 @break
                                    @endswitch
                                ">
                                    {{ \App\Models\PreRegistration::statuses()[$preRegistration->status] ?? $preRegistration->status }}
                                </span>
                                @if ($preRegistration->status === 'rejected' && $preRegistration->rejection_reason)
                                    <div class="mt-2 text-sm text-red-700 dark:text-red-300 bg-red-50 dark:bg-red-900/20 p-3 rounded-lg">
                                        <strong>دلیل رد:</strong> {{ $preRegistration->rejection_reason }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-8 text-gray-600 dark:text-gray-400">تاریخ ثبت</th>
                            <td class="py-4 px-8 text-gray-700 dark:text-gray-300 text-sm">{{ \Carbon\Carbon::parse($preRegistration->created_at)->format('Y/m/d H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden">
                <div class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                    <h3 class="px-8 py-4 text-lg font-bold">مدارک بارگذاری شده</h3>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <th class="py-3 px-8 text-sm text-gray-600 dark:text-gray-400">عنوان سند</th>
                            <th class="py-3 px-8 text-sm text-gray-600 dark:text-gray-400">فایل</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($preRegistration->documents->count())
                            @foreach ($preRegistration->documents as $document)
                                <tr class="border-b border-gray-100 dark:border-gray-700">
                                    <td class="py-3 px-8 text-gray-700 dark:text-gray-300">{{ $document->title }}</td>
                                    <td class="py-3 px-8 text-gray-700 dark:text-gray-300">
                                        <a href="/storage/{{ $document->file_path }}" class="text-indigo-600 dark:text-indigo-400 hover:underline text-sm" target="_blank">نمایش/بارگیری</a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="2" class="py-8 text-center text-gray-600 dark:text-gray-400">هیچ سندی بارگذاری نشده است.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            @if ($preRegistration->status === 'pending')
                <div class="mt-6 grid md:grid-cols-2 gap-4">
                    <form action="{{ route('admin_pre_registration_approve', $preRegistration->id) }}" method="POST">
                        @csrf
                        <button class="w-full py-3 bg-green-100 dark:bg-green-900/20 hover:bg-green-200 dark:hover:bg-green-800 text-green-700 dark:text-green-300 rounded-2xl font-semibold transition">
                            تایید درخواست
                        </button>
                    </form>
                    <form action="{{ route('admin_pre_registration_reject', $preRegistration->id) }}" method="POST">
                        @csrf
                        <textarea name="rejection_reason" placeholder="دلیل رد را وارد کنید..." required class="w-full py-3 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-xl p-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        <button type="submit" class="mt-3 w-full py-3 bg-red-100 dark:bg-red-900/20 hover:bg-red-200 dark:hover:bg-red-800 text-red-700 dark:text-red-300 rounded-2xl font-semibold transition">
                            رد درخواست
                        </button>
                    </form>
                </div>
            @endif
        </section>
    </main>
</x-app-layout>

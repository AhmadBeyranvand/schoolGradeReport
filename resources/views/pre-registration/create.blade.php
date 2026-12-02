<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <section class="max-w-3xl mx-auto">
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-8 shadow-xl">
            <h2 class="text-2xl font-bold mb-1">پیش‌ثبت‌نام دانش‌آموز جدید</h2>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                برای درخواست پذیرش در پایه‌های هفتم و دهم، لطفاً تمام فیلدها را پر کنید و هرگونه مدارک را با عنوان مشخص بارگذاری کنید.
            </p>

            @if($errors->any())
                <div class="bg-red-100 border border-red-200 p-4 rounded-lg text-red-800 mb-6">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pre_registration_store') }}" enctype="multipart/form-data">
                @csrf

                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div class="flex flex-col">
                        <x-input-label for="first_name" value="نام" />
                        <x-text-input id="first_name" name="first_name" :value="old('first_name')" required autofocus />
                        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                    </div>

                    <div class="flex flex-col">
                        <x-input-label for="last_name" value="نام خانوادگی" />
                        <x-text-input id="last_name" name="last_name" :value="old('last_name')" required />
                        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                    </div>

                    <div class="flex flex-col">
                        <x-input-label for="father_name" value="نام پدر" />
                        <x-text-input id="father_name" name="father_name" :value="old('father_name')" required />
                        <x-input-error :messages="$errors->get('father_name')" class="mt-2" />
                    </div>

                    <div class="flex flex-col">
                        <x-input-label for="national_id" value="کد ملی" />
                        <x-text-input id="national_id" name="national_id" :value="old('national_id')" required maxlength="10" />
                        <x-input-error :messages="$errors->get('national_id')" class="mt-2" />
                    </div>

                    <div class="flex flex-col">
                        <x-input-label for="father_phone" value="تلفن پدر" />
                        <x-text-input id="father_phone" name="father_phone" :value="old('father_phone')" required />
                        <x-input-error :messages="$errors->get('father_phone')" class="mt-2" />
                    </div>

                    <div class="flex flex-col">
                        <x-input-label for="mother_phone" value="تلفن مادر" />
                        <x-text-input id="mother_phone" name="mother_phone" :value="old('mother_phone')" required />
                        <x-input-error :messages="$errors->get('mother_phone')" class="mt-2" />
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">آدرس سکونت</label>
                    <textarea name="address" id="address" rows="4" class="block w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm p-2" required>{{ old('address') }}</textarea>
                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div class="flex flex-col">
                        <x-input-label for="grade_level" value="پایه تحصیلی" />
                        <select id="grade_level" name="grade_level" class="block w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm p-2" required>
                            <option value="">انتخاب کنید</option>
                            <option value="7" {{ old('grade_level') === '7' ? 'selected' : '' }}>پایه هفتم</option>
                            <option value="10" {{ old('grade_level') === '10' ? 'selected' : '' }}>پایه دهم</option>
                        </select>
                        <x-input-error :messages="$errors->get('grade_level')" class="mt-2" />
                    </div>

                    <div id="field_of_study_group" class="flex flex-col">
                        <x-input-label for="field_of_study" value="رشته تحصیلی (فقط پایه دهم)" />
                        <select id="field_of_study" name="field_of_study" class="block w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm p-2">
                            <option value="">انتخاب کنید</option>
                            <option value="math_physics" {{ old('field_of_study') === 'math_physics' ? 'selected' : '' }}>ریاضی-فیزیک</option>
                            <option value="experimental_sciences" {{ old('field_of_study') === 'experimental_sciences' ? 'selected' : '' }}>تجربیات</option>
                            <option value="humanities" {{ old('field_of_study') === 'humanities' ? 'selected' : '' }}>انسانی</option>
                        </select>
                        <x-input-error :messages="$errors->get('field_of_study')" class="mt-2" />
                    </div>
                </div>

                <div class="mb-6 border-t border-gray-200 dark:border-gray-700 pt-6">
                    <h3 class="text-lg font-bold mb-4">بارگذاری مدارک</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                        هر فایل را با یک عنوان مشخص بارگذاری کنید (مثلاً: شناسنامه، Paper نمرات قبلی و غیره).
                    </p>

                    <div id="documents-container">
                        @for ($i = 0; $i < 3; $i++)
                            <div class="document-row flex flex-col md:flex-row gap-4 items-end mb-4 p-4 bg-gray-50 dark:bg-gray-800/50 rounded-2xl border border-gray-100 dark:border-gray-700">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عنوان سند {{ $i + 1 }}</label>
                                    <input type="text" name="documents[{{ $i }}][title]" :value="old('documents.'.$i.'.title')" placeholder="مثلاً شناسنامه" class="block w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm p-2">
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">فایل سند {{ $i + 1 }}</label>
                                    <input type="file" name="documents[{{ $i }}][file]" class="block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900 dark:file:text-indigo-200">
                                </div>
                                <button type="button" class="remove-document p-2 text-red-600 hover:bg-red-50 rounded-lg" onclick="this.closest('.document-row').remove()">
                                    ×
                                </button>
                            </div>
                        @endfor
                    </div>

                    <button type="button" id="add-document" class="w-full py-2 border border-dashed border-gray-400 dark:border-gray-500 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        <img src="/static/icons/add.svg" class="w-5 h-5 inline mr-2" alt=""> افزودن سند دیگر
                    </button>
                </div>

                <div class="pt-6">
                    <x-primary-button class="w-full">
                        ثبت درخواست پیش‌ثبت‌نام
                    </x-primary-button>
                </div>
            </form>
        </div>
    </section>

    <script>
        document.getElementById('add-document').addEventListener('click', function () {
            const container = document.getElementById('documents-container');
            const index = container.querySelectorAll('.document-row').length;
            const row = document.createElement('div');
            row.className = 'document-row flex flex-col md:flex-row gap-4 items-end mb-4 p-4 bg-gray-50 dark:bg-gray-800/50 rounded-2xl border border-gray-100 dark:border-gray-700';
            row.innerHTML = `
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عنوان سند</label>
                    <input type="text" name="documents[${index}][title]" placeholder="مثلاً شناسانه" class="block w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm p-2">
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">فایل سند</label>
                    <input type="file" name="documents[${index}][file]" class="block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900 dark:file:text-indigo-200">
                </div>
                <button type="button" class="remove-document p-2 text-red-600 hover:bg-red-50 rounded-lg" onclick="this.closest('.document-row').remove()">×</button>
            `;
            container.appendChild(row);
        });

        const gradeSelect = document.getElementById('grade_level');
        const fieldGroup = document.getElementById('field_of_study_group');
        function toggleField() {
            fieldGroup.style.display = gradeSelect.value === '10' ? 'flex' : 'none';
        }
        gradeSelect.addEventListener('change', toggleField);
        toggleField();
    </script>
</x-guest-layout>

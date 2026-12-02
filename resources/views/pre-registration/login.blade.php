<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <section class="max-w-md mx-auto">
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-8 shadow-xl text-center">
            <h2 class="text-2xl font-bold mb-1">ورود به سامانه پیش‌ثبت‌نام</h2>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                با کد ملی و رمزعبور موقت دریافت شده در زمان پیش‌ثبت‌نام وارد شده و وضعیت درخواست خود را مشاهده کنید.
            </p>

            <form method="POST" action="{{ route('pre_registration_authenticate') }}">
                @csrf

                <div class="mb-6">
                    <x-input-label for="national_id" value="کد ملی" />
                    <x-text-input id="national_id" name="national_id" :value="old('national_id')" required autofocus maxlength="10" />
                    <x-input-error :messages="$errors->get('national_id')" class="mt-2" />
                </div>

                <div class="mb-6">
                    <x-input-label for="password" value="رمزعبور" />
                    <x-text-input id="password" name="password" type="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <x-primary-button class="w-full">
                    ورود
                </x-primary-button>
            </form>

            <p class="mt-6 text-sm text-gray-600 dark:text-gray-400">
                هنوز پیش‌ثبت‌نام نکرده‌اید؟
                <a href="{{ route('pre_registration_create') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline font-medium">
                    درخواست پیش‌ثبت‌نام جدید
                </a>
            </p>
        </div>
    </section>
</x-guest-layout>

<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- username Address -->
        <div>
            <x-input-label for="username" :value="__('username')" />
            <x-text-input id="username" class="block mt-1 w-full" name="username" :value="old('username')" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                    name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Pre-registration link -->
    <div class="mt-10 text-center">
        <p class="text-gray-600 dark:text-gray-400 mb-3">
            دانش‌آموز جدید برای پذیرش در مدرسه؟
            <a href="{{ route('pre_registration_create') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline font-medium">
                درخواست پیش‌ثبت‌نام جدید
            </a>
        </p>
    </div>

    <!-- Registration tracking section -->
    <div class="mt-10 max-w-md mx-auto">
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-8 shadow-xl">
            <h3 class="text-lg font-bold mb-4">ردیابی وضعیت ثبت‌نام</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                با کد ملی و رمزعبور موقت دریافت شده در زمان پیش‌ثبت‌نام، وضعیت درخواست خود را بررسی کنید.
            </p>
            @if ($errors->has('national_id'))
                <div class="bg-red-100 border border-red-200 p-4 rounded-lg text-red-800 mb-6">
                    {{ $errors->first('national_id') }}
                </div>
            @endif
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
                    بررسی وضعیت
                </x-primary-button>
            </form>

            <p class="mt-6 text-sm text-gray-600 dark:text-gray-400 text-center">
                هنوز پیش‌ثبت‌نام نکرده‌اید؟
                <a href="{{ route('pre_registration_create') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline font-medium">
                    درخواست پیش‌ثبت‌نام جدید
                </a>
            </p>
        </div>
    </div>

</x-guest-layout>
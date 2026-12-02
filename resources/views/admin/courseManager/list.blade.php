<x-app-layout>
    <main class="flex flex-col w-full md:p-10 p-3">
        @include('layouts.navigation')
        @include('components.return', ['custom_route'=>route('admin_dashboard')])
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="flex justify-between items-end mb-6">
                    <h2 class="text-xl font-semibold">مدیریت دروس (رشته‌های تحصیلی)</h2>
                    <a href="{{ route('show_course_create') }}"
                        class="bg-[#cbcdda] text-gray-800 hover:bg-zinc-500 hover:text-white rounded px-4 py-2 text-sm font-medium">افزودن درس جدید</a>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100 w-full">
                    @if (session('status'))
                        <div class="mb-4 p-3 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 rounded">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-4 p-3 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 rounded">
                            {{ session('error') }}
                        </div>
                    @endif
                    <div class="min-h-[60vh] w-full">
                        <table id="dtTable" class="w-full text-center">
                            <thead>
                                <tr>
                                    <th>عنوان درس</th>
                                    <th>واحد</th>
                                    <th>پایه</th>
                                    <th>رشته تحصیلی</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($courses as $course)
                                    <tr>
                                        <td>{{$course->title}}</td>
                                        <td>{{$course->unit}}</td>
                                        <td>{{$course->level}}</td>
                                        <td>
                                            @foreach ($fields as $f)
                                                @if ($course->field_id == $f->id)
                                                    {{$f->title}}
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            <a href={{route("show_course_edit", ['id' => $course->id])}}
                                                class="bg-[#cbcdda] text-gray-800 hover:bg-zinc-500 hover:text-white rounded m-1 p-1 text-xs">ویرایش</a>
                                            <form action="{{ route('destroy_course', ['id' => $course->id]) }}" method="POST"
                                                style="display:inline;" onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این درس را حذف کنید؟');">
                                                {{ csrf_field() }}
                                                {{ method_field('DELETE') }}
                                                <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 rounded m-1 p-1 text-xs text-white">حذف</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if (count($courses) === 0)
                        <div class="mt-6 text-center text-gray-500">هیچ درسی ثبت نشده است.</div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</x-app-layout>

<x-app-layout>
    <main class="flex flex-col xl:w-3/4 lg:w-3/5 w-full border-l md:p-10 p-3">
        @include('layouts.navigation')
        @include('components.return', ['custom_route'=>route('show_course_manager')])
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <form method="post" action="{{ route('update_course', ['id' => $course->id]) }}" class="max-w-xl">
                        {{csrf_field()}}
                        <div class="my-8">
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                :value="old('title', $course->title)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('title')" />
                        </div>
                        <div class="my-8">
                            <x-input-label for="unit" :value="__('Unit')" />
                            <x-text-input id="unit" name="unit" type="number" class="mt-1 block w-full"
                                :value="old('unit', $course->unit)" required min="1" max="10" />
                            <x-input-error class="mt-2" :messages="$errors->get('unit')" />
                        </div>
                        <div class="my-8">
                            <x-input-label for="level" :value="__('Level')" />
                            <x-text-input id="level" name="level" type="number" class="mt-1 block w-full"
                                :value="old('level', $course->level)" required min="1" max="12" />
                            <x-input-error class="mt-2" :messages="$errors->get('level')" />
                        </div>
                        <div class="my-8">
                            <x-input-label for="field_id" :value="__('Field')" />
                            <select name="field_id" id="field_id" class="border-gray-300 w-full rounded-md">
                                @foreach ($fields as $f)
                                    @if ($course->field_id == $f->id)
                                        <option selected value="{{$f->id}}">{{$f->title}}</option>
                                    @else
                                        <option value="{{$f->id}}">{{$f->title}}</option>
                                    @endif
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('field_id')" />
                        </div>
                        <x-primary-button class="w-full justify-center py-3 text-lg">ثبت تغییرات</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</x-app-layout>

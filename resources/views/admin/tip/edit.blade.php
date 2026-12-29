
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-6 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-3xl">

        {{-- عنوان صفحه --}}
        <div class="mb-6">
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0d101c]">
                ویرایش مدل خودرو
            </h1>
            <p class="mt-2 text-sm text-[#9295a3]">
                اطلاعات مدل خودرو را ویرایش و ذخیره کنید.
            </p>
        </div>

        {{-- فرم --}}
        <div class="overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

            <div class="border-b border-[#e7e7eb] px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#fff0f3] text-[#e4063c]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-[#0d101c]">
                            اطلاعات مدل
                        </h2>
                        <p class="mt-1 text-xs text-[#9295a3]">
                            فیلدهای زیر را تکمیل کنید.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('modell.update') }}"
                  method="post"
                  enctype="multipart/form-data"
                  class="space-y-6 p-5 sm:p-7">

                @csrf

                <input type="hidden" name="id" value="{{ $modell->id }}">

                {{-- اسم مدل --}}
                <div>
                    <label for="title" class="mb-2 block text-sm font-bold text-[#263746]">
                        اسم مدل
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $modell->title) }}"
                        placeholder="مثلاً پژو ۲۰۷"
                        class="h-12 w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:ring-4 focus:ring-[#e4063c]/10"
                    >

                    @error('title')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- اسم برند --}}
                <div>
                    <label for="brand_id" class="mb-2 block text-sm font-bold text-[#263746]">
                        اسم برند
                    </label>

                    <select
                        name="brand_id"
                        id="brand_id"
                        class="h-12 w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:ring-4 focus:ring-[#e4063c]/10">

                        <option value="{{ $modell->brand->id }}">
                            {{ $modell->brand->title }}
                        </option>

                        @foreach($brands as $brand)
                            @if($brand->id != $modell->brand->id)
                                <option
                                    value="{{ $brand->id }}"
                                    {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->title }}
                                </option>
                            @endif
                        @endforeach

                    </select>

                    @error('brand_id')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- فعال بودن --}}
                <div>
                    <label for="is_active" class="mb-2 block text-sm font-bold text-[#263746]">
                        وضعیت مدل
                    </label>

                    <select
                        name="is_active"
                        id="is_active"
                        class="h-12 w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:ring-4 focus:ring-[#e4063c]/10">

                        <option value="1" {{ old('is_active', $modell->is_active) == "1" ? 'selected' : '' }}>
                            فعال باشد
                        </option>

                        <option value="0" {{ old('is_active', $modell->is_active) == "0" ? 'selected' : '' }}>
                            غیرفعال باشد
                        </option>

                    </select>

                    @error('is_active')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- نمایش در صفحه اول --}}
                <div>
                    <label for="show_in_home" class="mb-2 block text-sm font-bold text-[#263746]">
                        نمایش در صفحه اول
                    </label>

                    <select
                        name="show_in_home"
                        id="show_in_home"
                        class="h-12 w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:ring-4 focus:ring-[#e4063c]/10">

                        <option value="1" {{ old('show_in_home', $modell->show_in_home) == "1" ? 'selected' : '' }}>
                            نمایش داده شود
                        </option>

                        <option value="0" {{ old('show_in_home', $modell->show_in_home) == "0" ? 'selected' : '' }}>
                            نمایش داده نشود
                        </option>

                    </select>

                    @error('show_in_home')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- دکمه ها --}}
                <div class="flex flex-col-reverse gap-3 border-t border-[#e7e7eb] pt-5 sm:flex-row sm:justify-end">

                    <a href="{{ url()->previous() }}"
                       class="flex h-12 items-center justify-center rounded-xl border border-[#e7e7eb] bg-white px-7 text-sm font-bold text-[#263746] transition hover:bg-[#f7f8fc]">
                        انصراف
                    </a>

                    <button
                        type="submit"
                        class="flex h-12 items-center justify-center rounded-xl bg-[#e4063c] px-8 text-sm font-bold text-white transition hover:bg-[#c90034]">
                        ذخیره تغییرات
                    </button>

                </div>

            </form>
        </div>

    </div>
</div>

@endsection


@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-6 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-3xl">

        {{-- عنوان صفحه --}}
        <div class="mb-6">
            <h1 class="text-xl font-extrabold text-[#0d101c] sm:text-2xl">
                ویرایش سال ساخت
            </h1>

            <p class="mt-2 text-sm text-[#9295a3]">
                سال ساخت خودرو را ویرایش کنید.
            </p>
        </div>

        {{-- کارت فرم --}}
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
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-[#0d101c]">
                            اطلاعات سال ساخت
                        </h2>

                        <p class="mt-1 text-xs text-[#9295a3]">
                            سال موردنظر را وارد کنید.
                        </p>
                    </div>

                </div>
            </div>

            <form action="{{ route('year_of_manufacture.update') }}"
                  method="post"
                  enctype="multipart/form-data"
                  class="space-y-6 p-5 sm:p-7">

                @csrf

                {{-- سال --}}
                <div>
                    <label for="year" class="mb-2 block text-sm font-bold text-[#263746]">
                        سال ساخت
                    </label>

                    <input
                        type="text"
                        name="year"
                        id="year"
                        required
                        value="{{ old('year', $year_of_manufacture->year) }}"
                        placeholder="مثلاً 1402"
                        class="h-12 w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:ring-4 focus:ring-[#e4063c]/10"
                    >

                    @error('year')
                        <p class="mt-2 text-xs text-red-500">
                            {{ $message }}
                        </p>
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

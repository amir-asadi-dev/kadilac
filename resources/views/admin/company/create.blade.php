
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6f8] px-4 py-8 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-3xl">

        {{-- عنوان صفحه --}}
        <div class="mb-7">
            <h1 class="text-2xl font-bold text-[#0b0d1a]">
                افزودن شرکت جدید
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                اطلاعات شرکت را وارد کنید تا در سایت نمایش داده شود.
            </p>
        </div>

        {{-- فرم --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-8">

            <form action="{{ route('company.store') }}"
                  method="post"
                  enctype="multipart/form-data"
                  class="flex flex-col gap-6">

                @csrf

                {{-- اسم شرکت --}}
                <div class="flex flex-col gap-2">
                    <label for="title" class="text-sm font-semibold text-[#0b0d1a]">
                        اسم شرکت
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        required
                        placeholder="نام شرکت را وارد کنید"
                        class="w-full rounded-xl border border-gray-200 bg-[#f8f9fa] px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#e4063c] focus:bg-white focus:ring-2 focus:ring-[#e4063c]/10"
                    >
                </div>

                {{-- توضیحات --}}
                <div class="flex flex-col gap-2">
                    <label for="description" class="text-sm font-semibold text-[#0b0d1a]">
                        توضیحات
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        placeholder="توضیحاتی درباره شرکت بنویسید..."
                        class="w-full resize-y rounded-xl border border-gray-200 bg-[#f8f9fa] px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#e4063c] focus:bg-white focus:ring-2 focus:ring-[#e4063c]/10"
                    ></textarea>
                </div>

                {{-- عکس --}}
                <div class="flex flex-col gap-2">
                    <label for="file" class="text-sm font-semibold text-[#0b0d1a]">
                        تصویر شرکت
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <input
                        type="file"
                        name="file"
                        id="file"
                        required
                        accept="image/*"
                        class="w-full cursor-pointer rounded-xl border border-gray-200 bg-[#f8f9fa] text-sm text-gray-600 file:ml-4 file:cursor-pointer file:border-0 file:bg-[#e4063c] file:px-5 file:py-3 file:text-white hover:file:bg-[#c90032]"
                    >
                    <p class="text-xs text-gray-400">
                        تصویر موردنظر شرکت را انتخاب کنید.
                    </p>
                </div>

                <div class="border-t border-gray-100"></div>

                {{-- وضعیت فعال بودن --}}
                <div class="flex flex-col gap-2">
                    <label for="is_active" class="text-sm font-semibold text-[#0b0d1a]">
                        وضعیت شرکت
                    </label>

                    <select
                        name="is_active"
                        id="is_active"
                        class="w-full rounded-xl border border-gray-200 bg-[#f8f9fa] px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#e4063c] focus:bg-white focus:ring-2 focus:ring-[#e4063c]/10"
                    >
                        <option value="0">انتخاب کنید</option>
                        <option value="1">فعال شود</option>
                        <option value="0">فعال نشود</option>
                    </select>
                </div>

                {{-- نمایش در صفحه اول --}}
                <div class="flex flex-col gap-2">
                    <label for="show_in_home" class="text-sm font-semibold text-[#0b0d1a]">
                        نمایش در صفحه اول
                    </label>

                    <select
                        name="show_in_home"
                        id="show_in_home"
                        class="w-full rounded-xl border border-gray-200 bg-[#f8f9fa] px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#e4063c] focus:bg-white focus:ring-2 focus:ring-[#e4063c]/10"
                    >
                        <option value="0">انتخاب کنید</option>
                        <option value="1">دیده شود</option>
                        <option value="0">دیده نشود</option>
                    </select>
                </div>

                {{-- دکمه ثبت --}}
                <div class="flex flex-col-reverse gap-3 pt-3 sm:flex-row sm:justify-end">

                    <button
                        type="reset"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-7 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-100 sm:w-auto"
                    >
                        پاک کردن فرم
                    </button>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#e4063c] px-8 py-3 text-sm font-bold text-white transition hover:bg-[#c90032] active:scale-[0.98] sm:w-auto"
                    >
                        ثبت شرکت
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@endsection
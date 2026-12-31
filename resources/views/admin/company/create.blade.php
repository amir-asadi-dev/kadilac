
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6f8] px-4 py-8 sm:px-6 lg:px-8">


{{-- استایل پیام --}}
<style>
    @keyframes toastEnter {
        from {
            opacity: 0;
            transform: translate(-50%, -20px);
        }
        to {
            opacity: 1;
            transform: translate(-50%, 0);
        }
    }

    @keyframes toastLeave {
        from {
            opacity: 1;
            transform: translate(-50%, 0);
        }
        to {
            opacity: 0;
            transform: translate(-50%, -20px);
        }
    }

    .toast-enter {
        animation: toastEnter .4s ease forwards;
    }

    .toast-leave {
        animation: toastLeave .4s ease forwards;
        pointer-events: none;
    }
</style>

{{-- نمایش پیام --}}
@if(session("message"))

    <div id="toastMessage"
         class="fixed top-3 sm:top-5
                left-1/2 lg:left-[calc(50%+144px)]
                z-[999999]
                w-[calc(100%-24px)]
                sm:w-[calc(100%-40px)]
                max-w-[420px]
                -translate-x-1/2
                overflow-hidden
                rounded-xl sm:rounded-2xl
                border border-emerald-100
                bg-white
                shadow-lg shadow-gray-900/10
                toast-enter">

        <div class="flex items-center gap-2.5 sm:gap-3 p-3 sm:p-4">

            {{-- آیکون --}}
            <div class="flex h-9 w-9 sm:h-11 sm:w-11 shrink-0
                        items-center justify-center
                        rounded-lg sm:rounded-xl
                        bg-emerald-50 text-emerald-600">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 sm:w-6 sm:h-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 13l4 4L19 7" />
                </svg>

            </div>

            {{-- متن پیام --}}
            <div class="min-w-0 flex-1">

                <p class="text-xs sm:text-sm font-bold
                          leading-6 sm:leading-7
                          break-words text-gray-800">

                    {{ session("message") }}

                </p>

            </div>

            {{-- دکمه بستن --}}
            <button type="button"
                    onclick="closeToast()"
                    aria-label="بستن پیام"
                    class="flex h-8 w-8 sm:h-9 sm:w-9 shrink-0
                           items-center justify-center
                           rounded-lg text-gray-400
                           transition hover:bg-gray-100
                           hover:text-gray-700
                           active:scale-95">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4 sm:w-5 sm:h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M6 18L18 6M6 6l12 12" />

                </svg>

            </button>

        </div>

        {{-- نوار پیشرفت --}}
        <div class="h-1 sm:h-1.5 w-full bg-emerald-100">

            <div id="toastProgress"
                 class="h-full w-full bg-emerald-500
                        transition-all duration-[4000ms]
                        ease-linear">
            </div>

        </div>

    </div>

@endif


{{-- جاوااسکریپت پیام --}}
<script>

    document.addEventListener("DOMContentLoaded", function () {

        const toast = document.getElementById("toastMessage");

        if (!toast) return;

        const progress = document.getElementById("toastProgress");

        // شروع نوار پیشرفت
        setTimeout(function () {

            if (progress) {
                progress.style.width = "0%";
            }

        }, 50);

        // بستن خودکار بعد از 4 ثانیه
        setTimeout(function () {

            closeToast();

        }, 4000);

    });


    // بستن پیام
    function closeToast() {

        const toast = document.getElementById("toastMessage");

        if (!toast || toast.classList.contains("toast-leave")) return;

        toast.classList.remove("toast-enter");

        toast.classList.add("toast-leave");

        setTimeout(function () {

            toast.remove();

        }, 400);

    }

</script>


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
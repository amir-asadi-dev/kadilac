
@extends("dashbord")

@section("content2")

<main dir="rtl" class="min-h-screen bg-slate-50 px-4 py-8 md:px-8">

    <div class="max-w-4xl mx-auto">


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


        {{-- عنوان صفحه --}}
        <div class="mb-8 flex items-center gap-4">

            <div class="w-14 h-14 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center shrink-0">

                <svg class="w-7 h-7 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        d="M4 17h16M6 17l1-8h10l1 8M9 9V6h6v3M9 13h.01M15 13h.01M10 17v2m4-2v2" />
                </svg>

            </div>

            <div>
                <h1 class="text-xl md:text-2xl font-black text-[#0b0d1a]">
                    ثبت حجم موتور
                </h1>

                <p class="text-sm text-slate-500 mt-2">
                    اطلاعات حجم موتور جدید را در فرم زیر وارد کنید.
                </p>
            </div>

        </div>


        {{-- فرم اصلی --}}
        <form action="{{ route('engine_displacement.store') }}"
            method="post"
            enctype="multipart/form-data"
            class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            @csrf

            {{-- سربرگ فرم --}}
            <div class="px-5 py-5 md:px-7 border-b border-slate-100">

                <h2 class="text-base font-black text-[#0b0d1a]">
                    اطلاعات اصلی حجم موتور
                </h2>

                <p class="text-xs text-slate-400 mt-2">
                    مشخصات حجم موتور خودرو را وارد کنید.
                </p>

            </div>


            <div class="p-5 md:p-7 space-y-6">

                {{-- حجم موتور --}}
                <div>

                    <label for="title" class="block text-sm font-bold text-slate-700 mb-2">
                        حجم موتور
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <div class="relative">

                        <input
                            type="text"
                            name="title"
                            id="title"
                            placeholder="مثلاً ۲۰۰۰ سی‌سی"
                            required
                            class="w-full h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 pr-11 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-red-50">

                        <svg class="w-5 h-5 absolute right-4 top-3.5 text-slate-400"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                d="M4 17h16M6 17l1-8h10l1 8M9 9V6h6v3" />
                        </svg>

                    </div>

                    <p class="text-xs text-slate-400 mt-2">
                        حجم موتور را بر اساس سی‌سی وارد کنید.
                    </p>

                </div>


                {{-- خلاصه توضیحات --}}
                <div>

                    <label for="summry" class="block text-sm font-bold text-slate-700 mb-2">
                        خلاصه توضیحات
                        <span class="text-xs font-normal text-slate-400">(اختیاری)</span>
                    </label>

                    <textarea
                        name="summry"
                        id="summry"
                        rows="5"
                        placeholder="توضیحات کوتاهی درباره حجم موتور وارد کنید..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-red-50 resize-y"></textarea>

                    <p class="text-xs text-slate-400 mt-2">
                        در صورت نیاز، توضیحات تکمیلی درباره این حجم موتور را بنویسید.
                    </p>

                </div>


                {{-- دکمه ثبت --}}
                <div class="pt-2">

                    <button
                        type="submit"
                        class="w-full h-12 rounded-xl bg-[#e4063c] hover:bg-[#c90034] text-white text-sm font-bold flex items-center justify-center gap-2 transition duration-200 shadow-sm shadow-red-100">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="m5 12 4 4L19 6" />
                        </svg>

                        ثبت حجم موتور

                    </button>

                </div>

            </div>

        </form>

    </div>

</main>

@endsection

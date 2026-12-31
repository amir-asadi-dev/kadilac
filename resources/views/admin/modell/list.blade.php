
@extends("dashbord")

@section("content2")

<main dir="rtl" class="min-h-screen bg-slate-50 px-4 py-8 md:px-8 mb-30 lg:mb-0">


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


    <div class="max-w-6xl mx-auto">

        {{-- عنوان صفحه --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center shrink-0">

                    <svg class="w-7 h-7 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            d="M5 17h14l-1.5-6a2 2 0 0 0-2-1.5h-7A2 2 0 0 0 6.5 11L5 17Zm0 0v2m14-2v2M7 17h10" />
                    </svg>

                </div>

                <div>
                    <h1 class="text-xl md:text-2xl font-black text-[#0b0d1a]">
                        لیست مدل‌های خودرو
                    </h1>

                    <p class="text-sm text-slate-500 mt-2">
                        مشاهده تمام مدل‌های ثبت شده در سیستم
                    </p>
                </div>

            </div>

            {{-- دکمه افزودن مدل --}}
            <a href="{{ route('modell.create') }}"
                class="h-11 px-5 rounded-xl bg-[#e4063c] hover:bg-[#c90034] text-white text-sm font-bold flex items-center justify-center gap-2 transition shadow-sm shadow-red-100">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        d="M12 4v16m8-8H4" />
                </svg>

                افزودن مدل جدید

            </a>

        </div>


        {{-- آمار مدل‌ها --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 mb-6 flex items-center justify-between">

            <div>
                <p class="text-sm text-slate-500">
                    تعداد کل مدل‌های ثبت شده
                </p>

                <p class="text-2xl font-black text-[#0b0d1a] mt-2">
                    {{ $modells->count() }}
                </p>
            </div>

            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        d="M5 17h14l-1.5-6a2 2 0 0 0-2-1.5h-7A2 2 0 0 0 6.5 11L5 17Z" />
                </svg>
            </div>

        </div>


        {{-- لیست مدل‌ها --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

            <div class="px-5 py-5 md:px-6 border-b border-slate-100">

                <h2 class="font-black text-[#0b0d1a]">
                    مدل‌های ثبت شده
                </h2>

                <p class="text-xs text-slate-400 mt-2">
                    اطلاعات مدل و برند مربوط به آن
                </p>

            </div>


            @forelse($modells as $modell)

                <div class="px-5 py-5 md:px-6 border-b border-slate-100 last:border-0 hover:bg-slate-50/70 transition">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        {{-- اطلاعات مدل --}}
                        <div class="flex items-center gap-4">

                            <div class="w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center shrink-0">

                                <svg class="w-5 h-5 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        d="M5 17h14l-1.5-6a2 2 0 0 0-2-1.5h-7A2 2 0 0 0 6.5 11L5 17Z" />
                                </svg>

                            </div>

                            <div>

                                <h3 class="text-sm font-black text-[#0b0d1a]">
                                    {{ $modell->title }}
                                </h3>

                                <div class="flex items-center gap-2 mt-2">

                                    <span class="text-xs text-slate-400">
                                        برند:
                                    </span>

                                    <span class="text-xs font-bold text-slate-600">
                                        {{ $modell->brand->title ?? 'بدون برند' }}
                                    </span>

                                </div>

                            </div>

                        </div>


                        {{-- شماره و وضعیت --}}
                        <div class="flex items-center gap-3 sm:mr-auto">

                            <span class="text-xs text-slate-400">
                                مدل خودرو
                            </span>

                            <span class="w-8 h-8 rounded-lg bg-red-50 text-[#e4063c] flex items-center justify-center text-xs font-black">
                                {{ $loop->iteration }}
                            </span>

                        </div>

                    </div>

                </div>

            @empty

                {{-- حالت خالی --}}
                <div class="py-16 px-5 text-center">

                    <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">

                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                d="M5 17h14l-1.5-6a2 2 0 0 0-2-1.5h-7A2 2 0 0 0 6.5 11L5 17Z" />
                        </svg>

                    </div>

                    <h3 class="text-base font-black text-[#0b0d1a]">
                        هنوز مدلی ثبت نشده است
                    </h3>

                    <p class="text-sm text-slate-400 mt-2 mb-5">
                        برای شروع، اولین مدل خودرو را ثبت کنید.
                    </p>

                    <a href="{{ route('modell.create') }}"
                        class="inline-flex items-center justify-center gap-2 h-11 px-5 rounded-xl bg-[#e4063c] hover:bg-[#c90034] text-white text-sm font-bold transition">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4v16m8-8H4" />
                        </svg>

                        ثبت مدل جدید

                    </a>

                </div>

            @endforelse

        </div>

    </div>

</main>

@endsection

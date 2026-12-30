
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-6 sm:px-6 lg:px-8">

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

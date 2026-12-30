
@extends("dashbord")

@section("content2")

<div class="min-h-screen bg-[#f5f6fb] py-8 px-4" dir="rtl">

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


    <div class="max-w-2xl mx-auto">

        {{-- Header --}}
        <div class="mb-7">
            <div class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-2xl bg-[#e4063c]/10
                            flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#e4063c]" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-[#0d101c]">
                        ویرایش وضعیت بدنه
                    </h1>
                    <p class="text-sm text-[#9295a3] mt-1">
                        اطلاعات وضعیت بدنه را ویرایش کنید.
                    </p>
                </div>

            </div>
        </div>

        {{-- Form Card --}}
        <form action="{{ route('body_status.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm overflow-hidden">

            @csrf

            <input type="hidden" name="id" value="{{ $body_status->id }}">

            {{-- Form Header --}}
            <div class="px-5 md:px-7 py-5 border-b border-[#eeeeF2]">
                <h2 class="font-bold text-[#0d101c]">
                    اطلاعات وضعیت
                </h2>
                <p class="text-xs text-[#9295a3] mt-1">
                    مقادیر موردنظر را وارد کنید.
                </p>
            </div>

            {{-- Inputs --}}
            <div class="p-5 md:p-7 space-y-5">

                {{-- Title --}}
                <div>
                    <label for="title"
                           class="block text-sm font-semibold text-[#263746] mb-2">
                        وضعیت
                    </label>

                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title', $body_status->title) }}"
                           placeholder="مثلاً: سالم"
                           required
                           class="w-full px-4 py-3 rounded-xl border border-[#e7e7eb]
                                  bg-[#f7f8fc] text-[#0d101c] text-sm
                                  placeholder:text-[#b2b4bf]
                                  outline-none focus:bg-white focus:border-[#e4063c]
                                  focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                    @error('title')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Summary --}}
                <div>
                    <label for="summry"
                           class="block text-sm font-semibold text-[#263746] mb-2">
                        خلاصه
                    </label>

                    <input type="text"
                           name="summry"
                           id="summry"
                           value="{{ old('summry', $body_status->summry) }}"
                           placeholder="توضیحات کوتاه درباره وضعیت"
                           class="w-full px-4 py-3 rounded-xl border border-[#e7e7eb]
                                  bg-[#f7f8fc] text-[#0d101c] text-sm
                                  placeholder:text-[#b2b4bf]
                                  outline-none focus:bg-white focus:border-[#e4063c]
                                  focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                    @error('summry')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Buttons --}}
            <div class="px-5 md:px-7 py-5 bg-[#fafafd]
                        border-t border-[#eeeeF2]
                        flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                <a href="{{ url()->previous() }}"
                   class="w-full sm:w-auto px-7 py-3 rounded-xl
                          border border-[#e7e7eb] bg-white
                          text-[#263746] text-sm font-semibold text-center
                          hover:bg-[#f5f6fb] transition-all">
                    انصراف
                </a>

                <button type="submit"
                        class="w-full sm:w-auto px-9 py-3 rounded-xl
                               bg-[#e4063c] text-white text-sm font-bold
                               hover:bg-[#c90034]
                               shadow-lg shadow-[#e4063c]/20
                               transition-all active:scale-[0.98]">
                    ذخیره تغییرات
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

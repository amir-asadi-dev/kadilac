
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

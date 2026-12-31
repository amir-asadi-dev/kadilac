
@extends("dashbord")

@section("content2")

<div class="min-h-screen bg-[#f7f8fc] px-3 py-7 text-slate-800 sm:px-6 lg:px-8 mb-30 lg:mb-0" dir="rtl">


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


    <main class="mx-auto max-w-4xl">

        {{-- عنوان صفحه --}}
        <div class="mb-7">

            <div class="mb-4 flex size-14 items-center justify-center rounded-2xl bg-rose-50 text-[#e4063c]">

                <svg class="size-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        d="M3 17h18l-2-7a2 2 0 0 0-2-1.5H7A2 2 0 0 0 5 10l-2 7Zm0 0v2m18-2v2M6 17h12M7 13h.01M17 13h.01" />
                </svg>

            </div>

            <h1 class="text-xl font-black text-[#0d101c] sm:text-2xl">
                ثبت اطلاعات نوع اتاق خودرو
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                اطلاعات نوع اتاق جدید را وارد کنید تا به فهرست خودروها اضافه شود.
            </p>

        </div>


        {{-- فرم اصلی --}}
        <form action="{{ route('car_body_type.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

            @csrf

            {{-- سربرگ فرم --}}
            <div class="border-b border-slate-100 px-5 py-5 sm:px-7">

                <h2 class="text-base font-black text-[#0d101c] sm:text-lg">
                    اطلاعات نوع اتاق
                </h2>

                <p class="mt-1.5 text-xs text-slate-400 sm:text-sm">
                    مشخصات موردنیاز را در قسمت‌های زیر تکمیل کنید.
                </p>

            </div>


            <div class="space-y-7 p-5 sm:p-7">

                {{-- نام اتاق --}}
                <div>

                    <label for="title" class="mb-2.5 block text-sm font-bold text-slate-700">
                        نام اتاق
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <div class="relative">

                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title') }}"
                            placeholder="مثلاً سدان، هاچ‌بک، شاسی‌بلند"
                            required
                            class="h-12 w-full rounded-xl border border-slate-200 bg-[#f8f8fb] pr-11 pl-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-rose-50">

                        <svg class="absolute right-4 top-3.5 size-5 text-slate-400"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                d="M7 7h10M7 12h10M7 17h6" />

                        </svg>

                    </div>

                    @error('title')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                </div>


                {{-- تصویر --}}
                <div>

                    <label class="mb-2.5 block text-sm font-bold text-slate-700">
                        تصویر نوع اتاق
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <label for="file"
                        class="group relative flex min-h-48 w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-[#fafafd] px-4 py-6 transition hover:border-[#e4063c] hover:bg-rose-50/30">

                        {{-- محتوای اولیه --}}
                        <div id="upload_content" class="flex flex-col items-center text-center">

                            <div class="mb-4 flex size-14 items-center justify-center rounded-2xl bg-rose-50 text-[#e4063c] transition group-hover:scale-105">

                                <svg class="size-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" />
                                </svg>

                            </div>

                            <p class="text-sm font-bold text-slate-700">
                                برای انتخاب تصویر کلیک کنید
                            </p>

                            <p class="mt-2 text-xs text-slate-400">
                                تصویر خود را انتخاب کنید.
                            </p>

                        </div>


                        {{-- پیش نمایش تصویر --}}
                        <img id="image_preview"
                            class="my-3 hidden max-h-40 max-w-full rounded-xl object-contain"
                            alt="پیش نمایش تصویر">

                        <span id="image_name"
                            class="mb-2 hidden max-w-full truncate text-xs text-slate-500">
                        </span>


                        <input type="file"
                            name="file"
                            id="file"
                            accept="image/*"
                            class="hidden"
                            required>

                    </label>

                    @error('file')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                    <p class="mt-2 text-xs text-slate-400">
                        لطفاً یک تصویر معتبر انتخاب کنید.
                    </p>

                </div>


                {{-- تنظیمات وضعیت --}}
                <div class="rounded-2xl border border-slate-100 bg-[#fafafd] p-4 sm:p-5">

                    <div class="mb-5">
                        <h3 class="text-sm font-black text-[#0d101c]">
                            تنظیمات نمایش
                        </h3>

                        <p class="mt-1 text-xs text-slate-400">
                            وضعیت فعال بودن و نمایش نوع اتاق را مشخص کنید.
                        </p>
                    </div>


                    {{-- فعال بودن --}}
                    <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-5">

                        <div class="min-w-0">

                            <label class="block text-sm font-bold text-slate-700">
                                فعال بودن نوع اتاق
                            </label>

                            <p class="mt-1.5 text-xs leading-6 text-slate-400">
                                در صورت فعال بودن، این نوع اتاق در سایت قابل استفاده خواهد بود.
                            </p>

                        </div>

                        <input type="hidden" name="is_active" id="is_active" value="0">

                        <button type="button"
                            data-switch="is_active"
                            aria-pressed="false"
                            aria-label="تغییر وضعیت فعال بودن"
                            class="relative h-7 w-12 shrink-0 rounded-full bg-slate-300 transition-all duration-300">

                            <span class="absolute right-1 top-1 size-5 rounded-full bg-white shadow-sm transition-all duration-300"></span>

                        </button>

                    </div>


                    {{-- نمایش در صفحه اصلی --}}
                    <div class="flex items-center justify-between gap-4 pt-5">

                        <div class="min-w-0">

                            <label class="block text-sm font-bold text-slate-700">
                                نمایش در صفحه اصلی
                            </label>

                            <p class="mt-1.5 text-xs leading-6 text-slate-400">
                                در صورت فعال بودن، این نوع اتاق در صفحه اصلی سایت نمایش داده می‌شود.
                            </p>

                        </div>

                        <input type="hidden" name="show_in_home" id="show_in_home" value="0">

                        <button type="button"
                            data-switch="show_in_home"
                            aria-pressed="false"
                            aria-label="تغییر وضعیت نمایش در صفحه اصلی"
                            class="relative h-7 w-12 shrink-0 rounded-full bg-slate-300 transition-all duration-300">

                            <span class="absolute right-1 top-1 size-5 rounded-full bg-white shadow-sm transition-all duration-300"></span>

                        </button>

                    </div>

                </div>

            </div>


            {{-- دکمه ثبت --}}
            <div class="border-t border-slate-100 bg-[#fafafd] p-5 sm:px-7 sm:py-6">

                <button type="submit"
                    class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-5 text-sm font-bold text-white shadow-md shadow-red-200 transition hover:-translate-y-0.5 hover:bg-[#c90032] active:scale-[0.99] sm:h-13">

                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            d="m5 12 4 4L19 6" />
                    </svg>

                    ثبت نوع اتاق خودرو

                </button>

            </div>

        </form>

    </main>

</div>


{{-- JavaScript --}}

<script>

    // =========================
    // عملکرد سوییچ ها
    // =========================

    const switches = document.querySelectorAll('[data-switch]');

    switches.forEach((switchBtn) => {

        switchBtn.addEventListener('click', () => {

            const inputId = switchBtn.dataset.switch;

            const input = document.getElementById(inputId);

            const isActive = input.value === '1';

            input.value = isActive ? '0' : '1';

            const circle = switchBtn.querySelector('span');

            if (input.value === '1') {

                switchBtn.classList.remove('bg-slate-300');
                switchBtn.classList.add('bg-[#e4063c]');

                circle.classList.remove('right-1');
                circle.classList.add('right-6');

                switchBtn.setAttribute('aria-pressed', 'true');

            } else {

                switchBtn.classList.remove('bg-[#e4063c]');
                switchBtn.classList.add('bg-slate-300');

                circle.classList.remove('right-6');
                circle.classList.add('right-1');

                switchBtn.setAttribute('aria-pressed', 'false');

            }

        });

    });


    // =========================
    // پیش نمایش عکس
    // =========================

    const fileInput = document.getElementById('file');

    const imagePreview = document.getElementById('image_preview');

    const imageName = document.getElementById('image_name');

    const uploadContent = document.getElementById('upload_content');


    fileInput.addEventListener('change', () => {

        const file = fileInput.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {

            alert('لطفاً یک فایل تصویری انتخاب کنید.');

            fileInput.value = '';

            imagePreview.src = '';

            imagePreview.classList.add('hidden');

            imageName.classList.add('hidden');

            uploadContent.classList.remove('hidden');

            return;

        }

        const reader = new FileReader();

        reader.onload = (event) => {

            imagePreview.src = event.target.result;

            imagePreview.classList.remove('hidden');

            imageName.textContent = file.name;

            imageName.classList.remove('hidden');

            uploadContent.classList.add('hidden');

        };

        reader.readAsDataURL(file);

    });

</script>

@endsection

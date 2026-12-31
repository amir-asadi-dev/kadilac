
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-8 mb-25 lg:mb-6 sm:px-6 lg:px-8">

    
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


    <main class="mx-auto max-w-3xl">

        {{-- عنوان صفحه --}}
        <div class="mb-7">
            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#fff0f3] text-[#e4063c]">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z"/>
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="m9 12 2 2 4-4"/>
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl font-extrabold text-[#0d101c] sm:text-2xl">
                        ثبت برند خودرو
                    </h1>
                    <p class="mt-2 text-sm text-[#9295a3]">
                        اطلاعات برند جدید خودرو را وارد کنید.
                    </p>
                </div>

            </div>
        </div>

        {{-- فرم اصلی --}}
        <form action="{{ route('brand.store') }}"
              method="post"
              enctype="multipart/form-data"
              class="overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

            @csrf

            <div class="space-y-7 p-5 sm:p-7">

                {{-- عنوان فرم --}}
                <div class="border-b border-[#e7e7eb] pb-5">
                    <h2 class="text-lg font-bold text-[#0d101c]">
                        اطلاعات برند
                    </h2>
                    <p class="mt-2 text-xs text-[#9295a3]">
                        موارد ستاره‌دار را حتماً تکمیل کنید.
                    </p>
                </div>

                {{-- نام برند --}}
                <div>
                    <label for="title" class="mb-2 block text-sm font-bold text-[#263746]">
                        نام برند
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <div class="relative">
                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title') }}"
                            placeholder="نام برند خودرو را وارد کنید"
                            required
                            class="h-12 w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-12 text-sm text-[#0d101c] outline-none transition placeholder:text-[#a5a7b1] focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-[#e4063c]/10">

                        <svg class="absolute right-4 top-3.5 h-5 w-5 text-[#9295a3]"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 7h10M7 12h10M7 17h6"/>
                        </svg>
                    </div>

                    @error('title')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- توضیحات --}}
                <div>
                    <label for="description" class="mb-2 block text-sm font-bold text-[#263746]">
                        توضیحات برند
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        placeholder="توضیحات مربوط به برند خودرو را وارد کنید"
                        class="min-h-[130px] w-full resize-y rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] p-4 text-sm text-[#0d101c] outline-none transition placeholder:text-[#a5a7b1] focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-[#e4063c]/10">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- آپلود تصویر --}}
                <div>
                    <label class="mb-2 block text-sm font-bold text-[#263746]">
                        تصویر برند
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <label for="file"
                           class="relative flex min-h-[190px] w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-[#e7e7eb] bg-[#f7f8fc] transition hover:border-[#e4063c] hover:bg-[#fff8fa]">

                        <div id="upload_content" class="flex flex-col items-center px-4 py-7 text-center">

                            <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-white shadow-sm">
                                <svg class="h-7 w-7 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>
                                </svg>
                            </div>

                            <p class="text-sm font-bold text-[#263746]">
                                برای انتخاب تصویر کلیک کنید
                            </p>

                            <p class="mt-2 text-xs text-[#9295a3]">
                                یا تصویر را اینجا رها کنید
                            </p>

                            <p class="mt-2 text-[11px] text-[#a5a7b1]">
                                فرمت‌های مجاز: JPG ، PNG ، WEBP
                            </p>

                        </div>

                        <img id="image_preview"
                             class="my-4 hidden h-32 w-32 rounded-xl object-contain"
                             alt="پیش نمایش تصویر برند">

                        <span id="image_name"
                              class="mb-4 hidden text-xs text-[#9295a3]"></span>

                        <input
                            type="file"
                            name="file"
                            id="file"
                            accept="image/*"
                            class="hidden"
                            required>
                    </label>

                    @error('file')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- تنظیمات برند --}}
                <div class="rounded-xl border border-[#e7e7eb] bg-[#fafafd] p-4 sm:p-5">

                    <h3 class="mb-5 text-sm font-bold text-[#0d101c]">
                        تنظیمات نمایش برند
                    </h3>

                    <div class="space-y-5">

                        {{-- فعال بودن --}}
                        <div class="flex items-center justify-between gap-4 border-b border-[#e7e7eb] pb-5">

                            <div>
                                <p class="text-sm font-bold text-[#263746]">
                                    فعال بودن برند
                                </p>
                                <p class="mt-2 text-xs text-[#9295a3]">
                                    برند در سایت فعال باشد.
                                </p>
                            </div>

                            <input type="hidden" name="is_active" id="is_active" value="0">

                            <button type="button"
                                    data-switch="is_active"
                                    aria-pressed="false"
                                    class="relative h-7 w-12 shrink-0 rounded-full bg-slate-300 transition-all duration-300">

                                <span class="absolute right-1 top-1 h-5 w-5 rounded-full bg-white shadow-sm transition-all duration-300"></span>

                            </button>
                        </div>

                        {{-- نمایش صفحه اول --}}
                        <div class="flex items-center justify-between gap-4">

                            <div>
                                <p class="text-sm font-bold text-[#263746]">
                                    نمایش در صفحه اول
                                </p>
                                <p class="mt-2 text-xs text-[#9295a3]">
                                    برند در صفحه اصلی سایت نمایش داده شود.
                                </p>
                            </div>

                            <input type="hidden" name="show_in_home" id="show_in_home" value="0">

                            <button type="button"
                                    data-switch="show_in_home"
                                    aria-pressed="false"
                                    class="relative h-7 w-12 shrink-0 rounded-full bg-slate-300 transition-all duration-300">

                                <span class="absolute right-1 top-1 h-5 w-5 rounded-full bg-white shadow-sm transition-all duration-300"></span>

                            </button>
                        </div>

                    </div>
                </div>

            </div>

            {{-- دکمه ثبت --}}
            <div class="border-t border-[#e7e7eb] bg-[#fafafd] p-5 sm:px-7">

                <button type="submit"
                        class="flex h-12 w-full items-center justify-center gap-3 rounded-xl bg-[#e4063c] text-sm font-bold text-white shadow-sm shadow-red-100 transition hover:-translate-y-0.5 hover:bg-[#c90034] active:scale-[0.99]">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="m5 12 4 4L19 6"/>
                    </svg>

                    ثبت برند خودرو

                </button>

            </div>

        </form>

    </main>

</div>

{{-- JavaScript --}}
<script>
    // عملکرد سوییچ ها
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


    // پیش نمایش تصویر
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

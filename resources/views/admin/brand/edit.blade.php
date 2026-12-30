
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


    <main class="mx-auto max-w-3xl">

        {{-- عنوان صفحه --}}
        <div class="mb-7 flex items-center gap-4">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#fff0f3] text-[#e4063c]">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
            </div>

            <div>
                <h1 class="text-xl font-extrabold text-[#0d101c] sm:text-2xl">
                    ویرایش برند خودرو
                </h1>

                <p class="mt-2 text-sm text-[#9295a3]">
                    اطلاعات برند موردنظر را ویرایش کنید.
                </p>
            </div>

        </div>

        {{-- فرم اصلی --}}
        <form action="{{ route('brand.update') }}"
              method="post"
              enctype="multipart/form-data"
              class="overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

            @csrf

            <input type="hidden" name="id" value="{{ $brand->id }}">

            <div class="space-y-7 p-5 sm:p-7">

                {{-- عنوان فرم --}}
                <div class="border-b border-[#e7e7eb] pb-5">
                    <h2 class="text-lg font-bold text-[#0d101c]">
                        اطلاعات برند
                    </h2>

                    <p class="mt-2 text-xs text-[#9295a3]">
                        اطلاعات موردنظر را بررسی و اصلاح کنید.
                    </p>
                </div>

                {{-- نام برند --}}
                <div>
                    <label for="title" class="mb-2 block text-sm font-bold text-[#263746]">
                        نام برند
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $brand->title) }}"
                        placeholder="نام برند را وارد کنید"
                        required
                        class="h-12 w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 text-sm text-[#0d101c] outline-none transition placeholder:text-[#a5a7b1] focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-[#e4063c]/10">

                    @error('title')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- توضیحات --}}
                <div>
                    <label for="description" class="mb-2 block text-sm font-bold text-[#263746]">
                        توضیحات برند
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="5"
                        placeholder="توضیحات برند را وارد کنید"
                        class="min-h-[130px] w-full resize-y rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] p-4 text-sm leading-7 text-[#0d101c] outline-none transition placeholder:text-[#a5a7b1] focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-[#e4063c]/10">{{ old('description', $brand->description) }}</textarea>

                    @error('description')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- تصویر برند --}}
                <div>
                    <label class="mb-3 block text-sm font-bold text-[#263746]">
                        تصویر برند
                    </label>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        {{-- تصویر فعلی --}}
                        <div class="rounded-xl border border-[#e7e7eb] bg-[#fafafd] p-4">

                            <p class="mb-3 text-xs font-bold text-[#9295a3]">
                                تصویر فعلی
                            </p>

                            <div class="flex h-40 items-center justify-center overflow-hidden rounded-xl border border-[#e7e7eb] bg-white">

                                @if(!empty($brand->img_path))
                                    <img
                                        id="current_image"
                                        src="{{ asset('/storage/brands/' . $brand->img_path) }}"
                                        alt="{{ $brand->title }}"
                                        class="h-full w-full object-contain p-3">
                                @else
                                    <div class="text-center">
                                        <svg class="mx-auto h-10 w-10 text-[#c5c6ce]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                  d="M3 16l5-5 4 4 4-6 5 7M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="mt-2 text-xs text-[#9295a3]">
                                            تصویری ثبت نشده است
                                        </p>
                                    </div>
                                @endif

                            </div>

                        </div>

                        {{-- تصویر جدید --}}
                        <div class="rounded-xl border border-[#e7e7eb] bg-[#fafafd] p-4">

                            <p class="mb-3 text-xs font-bold text-[#9295a3]">
                                تصویر جدید
                            </p>

                            <label for="file"
                                   class="flex h-40 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-[#e7e7eb] bg-white transition hover:border-[#e4063c] hover:bg-[#fff8fa]">

                                <div id="upload_content" class="flex flex-col items-center px-3 text-center">

                                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#fff0f3] text-[#e4063c]">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/>
                                        </svg>
                                    </div>

                                    <p class="text-xs font-bold text-[#263746]">
                                        انتخاب تصویر جدید
                                    </p>

                                    <p class="mt-2 text-[10px] text-[#9295a3]">
                                        انتخاب تصویر اختیاری است
                                    </p>

                                </div>

                                <img id="image_preview"
                                     class="hidden h-full w-full object-contain p-2"
                                     alt="پیش‌نمایش تصویر جدید">

                            </label>

                            <input
                                type="file"
                                name="file"
                                id="file"
                                accept="image/*"
                                class="hidden">

                            <p id="image_name" class="mt-2 hidden break-all text-center text-[11px] text-[#9295a3]"></p>

                            @error('file')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>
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

                            <input
                                type="hidden"
                                name="is_active"
                                id="is_active"
                                value="{{ old('is_active', $brand->is_active) }}">

                            <button
                                type="button"
                                data-switch="is_active"
                                aria-pressed="{{ old('is_active', $brand->is_active) == '1' ? 'true' : 'false' }}"
                                class="relative h-7 w-12 shrink-0 rounded-full transition-all duration-300 {{ old('is_active', $brand->is_active) == '1' ? 'bg-[#e4063c]' : 'bg-slate-300' }}">

                                <span class="absolute top-1 h-5 w-5 rounded-full bg-white shadow-sm transition-all duration-300 {{ old('is_active', $brand->is_active) == '1' ? 'right-6' : 'right-1' }}"></span>

                            </button>

                        </div>

                        {{-- نمایش در صفحه اول --}}
                        <div class="flex items-center justify-between gap-4">

                            <div>
                                <p class="text-sm font-bold text-[#263746]">
                                    نمایش در صفحه اول
                                </p>

                                <p class="mt-2 text-xs text-[#9295a3]">
                                    برند در صفحه اصلی سایت نمایش داده شود.
                                </p>
                            </div>

                            <input
                                type="hidden"
                                name="show_in_home"
                                id="show_in_home"
                                value="{{ old('show_in_home', $brand->show_in_home) }}">

                            <button
                                type="button"
                                data-switch="show_in_home"
                                aria-pressed="{{ old('show_in_home', $brand->show_in_home) == '1' ? 'true' : 'false' }}"
                                class="relative h-7 w-12 shrink-0 rounded-full transition-all duration-300 {{ old('show_in_home', $brand->show_in_home) == '1' ? 'bg-[#e4063c]' : 'bg-slate-300' }}">

                                <span class="absolute top-1 h-5 w-5 rounded-full bg-white shadow-sm transition-all duration-300 {{ old('show_in_home', $brand->show_in_home) == '1' ? 'right-6' : 'right-1' }}"></span>

                            </button>

                        </div>

                    </div>

                </div>

            </div>

            {{-- دکمه ها --}}
            <div class="flex flex-col-reverse gap-3 border-t border-[#e7e7eb] bg-[#fafafd] p-5 sm:flex-row sm:justify-end sm:px-7">

                <a href="{{ url()->previous() }}"
                   class="flex h-12 items-center justify-center rounded-xl border border-[#e7e7eb] bg-white px-7 text-sm font-bold text-[#263746] transition hover:bg-[#f5f6fb]">
                    انصراف
                </a>

                <button
                    type="submit"
                    class="flex h-12 items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-8 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-[#c90034] active:scale-[0.99]">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="m5 12 4 4L19 6"/>
                    </svg>

                    ذخیره تغییرات

                </button>

            </div>

        </form>

    </main>

</div>

{{-- JavaScript --}}
<script>
    // سوییچ ها
    document.querySelectorAll('[data-switch]').forEach((switchBtn) => {

        switchBtn.addEventListener('click', () => {

            const input = document.getElementById(switchBtn.dataset.switch);

            if (!input) return;

            const circle = switchBtn.querySelector('span');

            input.value = input.value === '1' ? '0' : '1';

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


    // پیش نمایش تصویر جدید
    const fileInput = document.getElementById('file');
    const imagePreview = document.getElementById('image_preview');
    const imageName = document.getElementById('image_name');
    const uploadContent = document.getElementById('upload_content');

    fileInput.addEventListener('change', () => {

        const file = fileInput.files[0];

        if (!file) {
            imagePreview.src = '';
            imagePreview.classList.add('hidden');
            imageName.classList.add('hidden');
            uploadContent.classList.remove('hidden');
            return;
        }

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

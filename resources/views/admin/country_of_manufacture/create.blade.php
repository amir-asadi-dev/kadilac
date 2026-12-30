
@extends("dashbord")

@section("content2")

<div class="min-h-screen bg-[#f7f8fc] px-3 py-7 sm:px-6 lg:px-8" dir="rtl">

    <div class="mx-auto max-w-4xl">

        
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
        <div class="mb-6">
            <h1 class="text-xl font-black text-[#0d101c] sm:text-2xl">
                افزودن کشور سازنده
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                اطلاعات کشور سازنده خودرو را در فرم زیر وارد کنید.
            </p>
        </div>


        {{-- فرم --}}
        <form action="{{ route('country_of_manufacture.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

            @csrf

            {{-- هدر فرم --}}
            <div class="border-b border-slate-100 px-5 py-5 sm:px-7">

                <div class="flex items-center gap-3">

                    <div class="flex size-11 items-center justify-center rounded-xl bg-rose-50 text-[#e4063c]">

                        <svg class="size-6" fill="none" stroke="currentColor"
                            stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>

                    </div>

                    <div>
                        <h2 class="font-black text-[#0d101c]">
                            اطلاعات کشور
                        </h2>

                        <p class="mt-1 text-xs text-slate-400">
                            فیلدهای ستاره‌دار الزامی هستند.
                        </p>
                    </div>

                </div>

            </div>


            <div class="space-y-6 p-5 sm:p-7">

                {{-- نام و توضیحات --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <label for="title"
                            class="mb-2 block text-sm font-bold text-slate-700">
                            اسم کشور
                            <span class="text-[#e4063c]">*</span>
                        </label>

                        <input type="text"
                            name="title"
                            id="title"
                            required
                            placeholder="مثلاً آلمان"
                            value="{{ old('title') }}"
                            class="h-12 w-full rounded-xl border border-slate-200 bg-[#f8f8fb] px-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-rose-50">
                    </div>


                    <div>
                        <label for="description"
                            class="mb-2 block text-sm font-bold text-slate-700">
                            توضیحات
                            <span class="text-xs font-normal text-slate-400">(اختیاری)</span>
                        </label>

                        <input type="text"
                            name="description"
                            id="description"
                            value="{{ old('description') }}"
                            placeholder="توضیحات کشور..."
                            class="h-12 w-full rounded-xl border border-slate-200 bg-[#f8f8fb] px-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-rose-50">
                    </div>

                </div>


                {{-- تصویر --}}
                <div>

                    <label class="mb-3 block text-sm font-bold text-slate-700">
                        تصویر کشور
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <label for="file"
                        id="uploadArea"
                        class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-[#fafafd] px-4 py-8 transition hover:border-[#e4063c] hover:bg-rose-50/30">

                        <div id="uploadIcon"
                            class="mb-3 flex size-14 items-center justify-center rounded-2xl bg-rose-50 text-[#e4063c]">

                            <svg class="size-7" fill="none" stroke="currentColor"
                                stroke-width="1.8" viewBox="0 0 24 24">
                                <path d="M12 16V4m-5 5 5-5 5 5"/>
                                <path d="M4 16v4h16v-4"/>
                            </svg>

                        </div>

                        <span id="uploadText"
                            class="text-sm font-bold text-slate-700">
                            برای انتخاب عکس کلیک کنید
                        </span>

                        <span class="mt-2 text-xs text-slate-400">
                            فرمت‌های تصویری مجاز
                        </span>

                        <input type="file"
                            name="file"
                            id="file"
                            accept="image/*"
                            required
                            class="hidden">

                    </label>


                    {{-- پیش نمایش --}}
                    <div id="previewBox"
                        class="mt-4 hidden items-center gap-4 rounded-xl border border-slate-100 bg-white p-3">

                        <img id="previewImage"
                            src=""
                            alt="پیش نمایش عکس"
                            class="size-20 rounded-xl border border-slate-100 bg-slate-50 object-contain p-1">

                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-slate-700">
                                تصویر انتخاب شد
                            </p>

                            <p id="fileName"
                                class="mt-2 truncate text-xs text-slate-400">
                            </p>
                        </div>

                        <button type="button"
                            id="removeImage"
                            class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-bold text-[#e4063c] hover:bg-rose-100">
                            حذف عکس
                        </button>

                    </div>

                </div>


                {{-- وضعیت ها --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <label for="is_active"
                            class="mb-2 block text-sm font-bold text-slate-700">
                            وضعیت فعالیت
                        </label>

                        <div class="relative">

                            <select name="is_active"
                                id="is_active"
                                class="h-12 w-full appearance-none rounded-xl border border-slate-200 bg-[#f8f8fb] px-4 pl-10 text-sm text-slate-700 outline-none transition focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-rose-50">

                                <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>
                                    فعال شود
                                </option>

                                <option value="0" {{ old('is_active', '0') == '0' ? 'selected' : '' }}>
                                    فعال نشود
                                </option>

                            </select>

                            <span class="pointer-events-none absolute left-4 top-4 text-slate-400">
                                ▼
                            </span>

                        </div>
                    </div>


                    <div>
                        <label for="show_in_home"
                            class="mb-2 block text-sm font-bold text-slate-700">
                            نمایش در صفحه اصلی
                        </label>

                        <div class="relative">

                            <select name="show_in_home"
                                id="show_in_home"
                                class="h-12 w-full appearance-none rounded-xl border border-slate-200 bg-[#f8f8fb] px-4 pl-10 text-sm text-slate-700 outline-none transition focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-rose-50">

                                <option value="1" {{ old('show_in_home') == '1' ? 'selected' : '' }}>
                                    نمایش داده شود
                                </option>

                                <option value="0" {{ old('show_in_home', '0') == '0' ? 'selected' : '' }}>
                                    نمایش داده نشود
                                </option>

                            </select>

                            <span class="pointer-events-none absolute left-4 top-4 text-slate-400">
                                ▼
                            </span>

                        </div>
                    </div>

                </div>

            </div>


            {{-- دکمه ها --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-[#fafafd] p-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">

                <a href="javascript:history.back()"
                    class="flex h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-6 text-sm font-bold text-slate-600 transition hover:bg-slate-100">
                    بازگشت
                </a>

                <button type="submit"
                    class="flex h-11 items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-8 text-sm font-bold text-white shadow-md shadow-red-200 transition hover:-translate-y-0.5 hover:bg-[#c90032]">

                    <svg class="size-5" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>

                    ثبت کشور

                </button>

            </div>

        </form>

    </div>

</div>


{{-- پیش نمایش تصویر --}}
<script>

    const fileInput = document.getElementById('file');
    const previewBox = document.getElementById('previewBox');
    const previewImage = document.getElementById('previewImage');
    const fileName = document.getElementById('fileName');
    const uploadText = document.getElementById('uploadText');
    const removeImage = document.getElementById('removeImage');

    let imageUrl = null;

    fileInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('لطفاً یک فایل تصویری انتخاب کنید.');
            this.value = '';
            return;
        }

        if (imageUrl) {
            URL.revokeObjectURL(imageUrl);
        }

        imageUrl = URL.createObjectURL(file);

        previewImage.src = imageUrl;
        fileName.textContent = file.name;

        previewBox.classList.remove('hidden');
        previewBox.classList.add('flex');

        uploadText.textContent = 'تصویر جدید انتخاب کنید';

    });


    removeImage.addEventListener('click', function () {

        fileInput.value = '';

        previewBox.classList.add('hidden');
        previewBox.classList.remove('flex');

        previewImage.src = '';

        uploadText.textContent = 'برای انتخاب عکس کلیک کنید';

        if (imageUrl) {
            URL.revokeObjectURL(imageUrl);
            imageUrl = null;
        }

    });

</script>

@endsection

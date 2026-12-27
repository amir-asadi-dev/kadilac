
@extends("dashbord")

@section("content2")

<div class="min-h-screen bg-[#f7f8fc] px-3 py-7 sm:px-6 lg:px-8" dir="rtl">

    <div class="mx-auto max-w-4xl">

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

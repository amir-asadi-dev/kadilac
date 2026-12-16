
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>

    <title>ثبت نوع اتاق خودرو</title>
</head>

<body class="bg-[#f5f6fb] text-slate-800 min-h-screen">

    <main class="max-w-6xl mx-auto px-4 py-10">

        <!-- عنوان صفحه -->
        <div class="mb-8 text-center">

            <div class="w-20 h-20 rounded-full border-2 border-dashed border-slate-300 bg-white flex items-center justify-center mx-auto mb-4">

                <svg class="w-10 h-10 text-[#d20b40]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        d="M3 17h18l-2-7a2 2 0 0 0-2-1.5H7A2 2 0 0 0 5 10l-2 7Zm0 0v2m18-2v2M6 17h12M7 13h.01M17 13h.01" />
                </svg>

            </div>

            <h1 class="text-2xl font-black text-slate-900">
                ثبت اطلاعات نوع اتاق خودرو
            </h1>

            <p class="text-sm text-slate-500 mt-3">
                لطفاً اطلاعات نوع اتاق جدید را وارد کنید
            </p>

        </div>


        <!-- فرم اصلی -->
        <form action="{{route('car_body_type.store')}}"
            class="bg-white rounded-[25px] border border-slate-100 shadow-sm p-5 md:p-8 flex flex-col gap-6"
            method="post" enctype="multipart/form-data">

            @csrf


            <!-- عنوان فرم -->
            <div class="border-b border-slate-100 pb-5">

                <h2 class="text-xl font-black text-slate-900">
                    اطلاعات نوع اتاق
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    مشخصات نوع اتاق خودرو را در فرم زیر وارد کنید.
                </p>

            </div>


            <!-- نام اتاق -->
            <div>

                <label for="title" class="block text-sm font-bold mb-3">
                    نام اتاق <span class="text-[#d20b40]">*</span>
                </label>

                <div class="relative">

                    <input
                        class="w-full h-14 rounded-xl border border-slate-200 bg-[#f7f8fc] px-12 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#d20b40] focus:bg-white focus:ring-4 focus:ring-red-100"
                        type="text"
                        name="title"
                        id="title"
                        placeholder="نام اتاق خودرو را وارد کنید"
                        required>

                    <svg class="w-5 h-5 absolute right-4 top-4 text-slate-500"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            d="M7 7h10M7 12h10M7 17h6" />

                    </svg>

                </div>

            </div>


            <!-- آپلود عکس -->
            <div>

                <label class="block text-sm font-bold mb-3">
                    تصویر نوع اتاق <span class="text-[#d20b40]">*</span>
                </label>

                <label for="file"
                    class="relative flex flex-col items-center justify-center w-full min-h-[180px] rounded-xl border-2 border-dashed border-slate-200 bg-[#f7f8fc] hover:border-[#d20b40] hover:bg-red-50/30 transition duration-300 cursor-pointer overflow-hidden">

                    <!-- محتوای اولیه -->
                    <div id="upload_content" class="flex flex-col items-center py-7">

                        <div class="w-14 h-14 rounded-full bg-white shadow-sm flex items-center justify-center mb-4">

                            <svg class="w-7 h-7 text-[#d20b40]" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" />

                            </svg>

                        </div>

                        <p class="text-sm font-bold text-slate-700">
                            برای انتخاب عکس کلیک کنید
                        </p>

                        <p class="text-xs text-slate-400 mt-2">
                            یا تصویر خود را اینجا رها کنید
                        </p>

                    </div>


                    <!-- پیش نمایش -->
                    <img id="image_preview"
                        class="hidden w-32 h-32 object-contain rounded-xl my-4"
                        alt="پیش نمایش تصویر">

                    <span id="image_name" class="hidden text-sm text-slate-500 mb-4"></span>

                    <input
                        type="file"
                        name="file"
                        id="file"
                        accept="image/*"
                        class="hidden"
                        required>

                </label>

            </div>


            <!-- وضعیت ها -->
            <div class="space-y-5">


                <!-- فعال بودن -->
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-5">

                    <div>

                        <label class="block text-sm font-bold">
                            فعال شود <span class="text-[#d20b40]">*</span>
                        </label>

                        <p class="text-xs text-slate-400 mt-2">
                            نوع اتاق در سایت فعال باشد.
                        </p>

                    </div>

                    <input type="hidden" name="is_active" id="is_active" value="0">

                    <button type="button"
                        data-switch="is_active"
                        aria-pressed="false"
                        class="relative w-12 h-7 rounded-full bg-slate-300 transition-all duration-300 shrink-0">

                        <span class="absolute right-1 top-1 w-5 h-5 rounded-full bg-white shadow-sm transition-all duration-300"></span>

                    </button>

                </div>


                <!-- نمایش در صفحه اول -->
                <div class="flex items-center justify-between gap-4 pb-2">

                    <div>

                        <label class="block text-sm font-bold">
                            در صفحه اول دیده شود <span class="text-[#d20b40]">*</span>
                        </label>

                        <p class="text-xs text-slate-400 mt-2">
                            این نوع اتاق در صفحه اصلی سایت نمایش داده شود.
                        </p>

                    </div>

                    <input type="hidden" name="show_in_home" id="show_in_home" value="0">

                    <button type="button"
                        data-switch="show_in_home"
                        aria-pressed="false"
                        class="relative w-12 h-7 rounded-full bg-slate-300 transition-all duration-300 shrink-0">

                        <span class="absolute right-1 top-1 w-5 h-5 rounded-full bg-white shadow-sm transition-all duration-300"></span>

                    </button>

                </div>

            </div>


            <!-- دکمه ثبت -->
            <button type="submit"
                class="w-full h-14 rounded-xl bg-gradient-to-l from-[#d9003b] to-[#ed174f] text-white font-bold text-base shadow-lg shadow-red-100 transition duration-300 hover:shadow-red-200 hover:-translate-y-1 active:scale-[0.99] flex items-center justify-center gap-3">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        d="m5 12 4 4L19 6" />

                </svg>

                ثبت نوع اتاق خودرو

            </button>


        </form>

    </main>


    <!-- JavaScript -->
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
                    switchBtn.classList.add('bg-[#d20b40]');

                    circle.classList.remove('right-1');
                    circle.classList.add('right-6');

                    switchBtn.setAttribute('aria-pressed', 'true');

                } else {

                    switchBtn.classList.remove('bg-[#d20b40]');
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

</body>
</html>

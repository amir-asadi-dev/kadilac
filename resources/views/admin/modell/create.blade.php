
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>

    <title>ثبت مدل خودرو</title>
</head>

<body class="bg-[#f5f6fb] text-slate-800 min-h-screen">

    <main class="max-w-6xl mx-auto px-4 py-10">

        <!-- عنوان صفحه -->
        <div class="mb-8 text-center">

            <div class="w-20 h-20 rounded-full border-2 border-dashed border-slate-300 bg-white flex items-center justify-center mx-auto mb-4">

                <svg class="w-10 h-10 text-[#d20b40]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        d="M5 17h14l-1.5-6a2 2 0 0 0-2-1.5h-7A2 2 0 0 0 6.5 11L5 17Zm0 0v2m14-2v2M7 17h10" />
                </svg>

            </div>

            <h1 class="text-2xl font-black text-slate-900">
                ثبت اطلاعات مدل خودرو
            </h1>

            <p class="text-sm text-slate-500 mt-3">
                لطفاً اطلاعات مدل جدید خودرو را وارد کنید
            </p>

        </div>


        <!-- فرم ثبت مدل -->
        <form action="{{route('modell.store')}}"
            class="bg-white rounded-[25px] border border-slate-100 shadow-sm p-5 md:p-8 flex flex-col gap-6"
            method="post" enctype="multipart/form-data">

            @csrf


            <!-- عنوان فرم -->
            <div class="border-b border-slate-100 pb-5">

                <h2 class="text-xl font-black text-slate-900">
                    اطلاعات مدل خودرو
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    مشخصات مدل جدید را در فرم زیر وارد کنید.
                </p>

            </div>


            <!-- نام مدل -->
            <div>

                <label for="title" class="block text-sm font-bold mb-3">
                    نام مدل <span class="text-[#d20b40]">*</span>
                </label>

                <div class="relative">

                    <input
                        class="w-full h-14 rounded-xl border border-slate-200 bg-[#f7f8fc] px-12 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#d20b40] focus:bg-white focus:ring-4 focus:ring-red-100"
                        type="text"
                        name="title"
                        id="title"
                        placeholder="نام مدل خودرو را وارد کنید"
                        required>

                    <svg class="w-5 h-5 absolute right-4 top-4 text-slate-500"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            d="M7 7h10M7 12h10M7 17h6" />

                    </svg>

                </div>

            </div>


            <!-- انتخاب برند -->
            <div>

                <label class="block text-sm font-bold mb-3">
                    برند خودرو <span class="text-[#d20b40]">*</span>
                </label>

                <div class="relative">

                    <select name="brand_id"
                        class="w-full h-14 rounded-xl border border-slate-200 bg-[#f7f8fc] px-4 pl-10 text-sm outline-none transition focus:border-[#d20b40] focus:bg-white focus:ring-4 focus:ring-red-100 appearance-none cursor-pointer">

                        <option value="0">انتخاب برند خودرو</option>

                        @foreach($brands as $brand)

                            <option value="{{$brand->id}}">
                                {{$brand->title}}
                            </option>

                        @endforeach

                    </select>

                    <svg class="w-4 h-4 absolute left-4 top-5 text-slate-500 pointer-events-none"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            d="m19 9-7 7-7-7" />

                    </svg>

                </div>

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
                            مدل خودرو در سایت فعال باشد.
                        </p>

                    </div>

                    <!-- مقدار ارسالی به بک اند -->
                    <input type="hidden" name="is_active" id="is_active" value="0">

                    <!-- دکمه سوییچ -->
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
                            این مدل در صفحه اصلی سایت نمایش داده شود.
                        </p>

                    </div>

                    <!-- مقدار ارسالی به بک اند -->
                    <input type="hidden" name="show_in_home" id="show_in_home" value="0">

                    <!-- دکمه سوییچ -->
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

                ثبت مدل خودرو

            </button>


        </form>

    </main>


    <!-- JavaScript -->
    <script>

        // دریافت تمام سوییچ ها
        const switches = document.querySelectorAll('[data-switch]');


        // بررسی کلیک روی سوییچ ها
        switches.forEach((switchBtn) => {

            switchBtn.addEventListener('click', () => {

                // دریافت آیدی input مربوط به سوییچ
                const inputId = switchBtn.dataset.switch;

                const input = document.getElementById(inputId);

                // تغییر مقدار 0 به 1 و برعکس
                const isActive = input.value === '1';

                input.value = isActive ? '0' : '1';


                // تغییر ظاهر سوییچ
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

    </script>

</body>
</html>

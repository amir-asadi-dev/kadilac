
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>

    <title>ثبت حجم موتور</title>
</head>

<body class="bg-[#f5f6fb] text-slate-800 min-h-screen">

    <main class="max-w-6xl mx-auto px-4 py-10">

        <!-- عنوان صفحه -->
        <div class="mb-8 text-center">

            <div class="w-20 h-20 rounded-full border-2 border-dashed border-slate-300 bg-white flex items-center justify-center mx-auto mb-4">

                <svg class="w-10 h-10 text-[#d20b40]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        d="M4 17h16M6 17l1-8h10l1 8M9 9V6h6v3M9 13h.01M15 13h.01M10 17v2m4-2v2" />
                </svg>

            </div>

            <h1 class="text-2xl font-black text-slate-900">
                ثبت اطلاعات حجم موتور
            </h1>

            <p class="text-sm text-slate-500 mt-3">
                لطفاً اطلاعات حجم موتور جدید را وارد کنید
            </p>

        </div>


        <!-- فرم اصلی -->
        <form action="{{route('engine_displacement.store')}}"
            class="bg-white rounded-[25px] border border-slate-100 shadow-sm p-5 md:p-8 flex flex-col gap-6"
            method="post" enctype="multipart/form-data">

            @csrf


            <!-- عنوان فرم -->
            <div class="border-b border-slate-100 pb-5">

                <h2 class="text-xl font-black text-slate-900">
                    اطلاعات حجم موتور
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    مشخصات حجم موتور خودرو را در فرم زیر وارد کنید.
                </p>

            </div>


            <!-- حجم موتور -->
            <div>

                <label for="title" class="block text-sm font-bold mb-3">
                    حجم موتور <span class="text-[#d20b40]">*</span>
                </label>

                <div class="relative">

                    <input
                        class="w-full h-14 rounded-xl border border-slate-200 bg-[#f7f8fc] px-12 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#d20b40] focus:bg-white focus:ring-4 focus:ring-red-100"
                        type="text"
                        name="title"
                        id="title"
                        placeholder="مثلاً ۲۰۰۰ سی‌سی"
                        required>

                    <svg class="w-5 h-5 absolute right-4 top-4 text-slate-500"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            d="M4 17h16M6 17l1-8h10l1 8M9 9V6h6v3" />

                    </svg>

                </div>

                <p class="text-xs text-slate-400 mt-2">
                    حجم موتور خودرو را وارد کنید.
                </p>

            </div>


            <!-- خلاصه -->
            <div>

                <label for="summry" class="block text-sm font-bold mb-3">
                    خلاصه توضیحات
                </label>

                <div class="relative">

                    <textarea
                        class="w-full min-h-[130px] rounded-xl border border-slate-200 bg-[#f7f8fc] p-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#d20b40] focus:bg-white focus:ring-4 focus:ring-red-100 resize-y"
                        name="summry"
                        id="summry"
                        placeholder="توضیحات کوتاهی درباره حجم موتور وارد کنید..."></textarea>

                </div>

                <p class="text-xs text-slate-400 mt-2">
                    این قسمت اختیاری است.
                </p>

            </div>


            <!-- دکمه ثبت -->
            <button type="submit"
                class="w-full h-14 rounded-xl bg-gradient-to-l from-[#d9003b] to-[#ed174f] text-white font-bold text-base shadow-lg shadow-red-100 transition duration-300 hover:shadow-red-200 hover:-translate-y-1 active:scale-[0.99] flex items-center justify-center gap-3">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        d="m5 12 4 4L19 6" />

                </svg>

                ثبت حجم موتور

            </button>


        </form>

    </main>

</body>
</html>

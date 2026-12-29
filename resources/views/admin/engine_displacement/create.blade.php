
@extends("dashbord")

@section("content2")

<main dir="rtl" class="min-h-screen bg-slate-50 px-4 py-8 md:px-8">

    <div class="max-w-4xl mx-auto">

        {{-- عنوان صفحه --}}
        <div class="mb-8 flex items-center gap-4">

            <div class="w-14 h-14 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center shrink-0">

                <svg class="w-7 h-7 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        d="M4 17h16M6 17l1-8h10l1 8M9 9V6h6v3M9 13h.01M15 13h.01M10 17v2m4-2v2" />
                </svg>

            </div>

            <div>
                <h1 class="text-xl md:text-2xl font-black text-[#0b0d1a]">
                    ثبت حجم موتور
                </h1>

                <p class="text-sm text-slate-500 mt-2">
                    اطلاعات حجم موتور جدید را در فرم زیر وارد کنید.
                </p>
            </div>

        </div>


        {{-- فرم اصلی --}}
        <form action="{{ route('engine_displacement.store') }}"
            method="post"
            enctype="multipart/form-data"
            class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            @csrf

            {{-- سربرگ فرم --}}
            <div class="px-5 py-5 md:px-7 border-b border-slate-100">

                <h2 class="text-base font-black text-[#0b0d1a]">
                    اطلاعات اصلی حجم موتور
                </h2>

                <p class="text-xs text-slate-400 mt-2">
                    مشخصات حجم موتور خودرو را وارد کنید.
                </p>

            </div>


            <div class="p-5 md:p-7 space-y-6">

                {{-- حجم موتور --}}
                <div>

                    <label for="title" class="block text-sm font-bold text-slate-700 mb-2">
                        حجم موتور
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <div class="relative">

                        <input
                            type="text"
                            name="title"
                            id="title"
                            placeholder="مثلاً ۲۰۰۰ سی‌سی"
                            required
                            class="w-full h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 pr-11 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-red-50">

                        <svg class="w-5 h-5 absolute right-4 top-3.5 text-slate-400"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                d="M4 17h16M6 17l1-8h10l1 8M9 9V6h6v3" />
                        </svg>

                    </div>

                    <p class="text-xs text-slate-400 mt-2">
                        حجم موتور را بر اساس سی‌سی وارد کنید.
                    </p>

                </div>


                {{-- خلاصه توضیحات --}}
                <div>

                    <label for="summry" class="block text-sm font-bold text-slate-700 mb-2">
                        خلاصه توضیحات
                        <span class="text-xs font-normal text-slate-400">(اختیاری)</span>
                    </label>

                    <textarea
                        name="summry"
                        id="summry"
                        rows="5"
                        placeholder="توضیحات کوتاهی درباره حجم موتور وارد کنید..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-red-50 resize-y"></textarea>

                    <p class="text-xs text-slate-400 mt-2">
                        در صورت نیاز، توضیحات تکمیلی درباره این حجم موتور را بنویسید.
                    </p>

                </div>


                {{-- دکمه ثبت --}}
                <div class="pt-2">

                    <button
                        type="submit"
                        class="w-full h-12 rounded-xl bg-[#e4063c] hover:bg-[#c90034] text-white text-sm font-bold flex items-center justify-center gap-2 transition duration-200 shadow-sm shadow-red-100">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="m5 12 4 4L19 6" />
                        </svg>

                        ثبت حجم موتور

                    </button>

                </div>

            </div>

        </form>

    </div>

</main>

@endsection

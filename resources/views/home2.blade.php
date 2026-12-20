@extends("home")
@section("content")
    <div class="max-w-[1240px] mx-auto px-4 pt-4 pb-10">
        <!-- Hero -->
        <section class="grid lg:grid-cols-[1fr_195px] gap-5 mt-5">
            <div
                class="relative rounded-3xl overflow-hidden min-h-[300px] bg-gradient-to-l from-[#16203f] to-[#0a1126] text-white">
                <img id="heroImg" src="{{ asset('assets/img/hero.jpg') }}"
                    class="absolute inset-y-0 right-0 h-full w-[68%] object-cover [mask-image:linear-gradient(to_right,transparent,#000_30%)]"
                    alt="">
                <div class="absolute top-4 right-4 hidden"></div>
                <div
                    class="relative z-10 p-8 md:p-10 max-w-[360px] mr-auto flex flex-col justify-center h-full min-h-[300px]">
                    <h2 id="heroTitle" class="text-[28px] font-extrabold leading-snug"></h2>
                    <p id="heroSub" class="text-lg font-bold text-sky-300 mt-2"></p>
                    <button
                        class="mt-8 self-start bg-brand rounded-full px-6 h-11 font-bold text-sm shadow-lg shadow-brand/40">+
                        مشاهده خودروها</button>
                </div>
                <div id="heroDots" class="absolute bottom-4 left-5 flex gap-1.5 z-10"></div>
            </div>

            <aside class="rounded-3xl bg-gradient-to-b from-rose-100 via-rose-50 to-white p-3 shadow-sm flex flex-col">
                <div class="flex justify-between items-start">
                    <span class="bg-brand text-white text-[11px] font-bold rounded-full px-3 py-1">جدیدترین آگهی</span>
                    <div class="flex flex-col gap-1.5"><button id="sidePrev"
                            class="w-6 h-6 rounded-full bg-white shadow text-xs">›</button><button id="sideNext"
                            class="w-6 h-6 rounded-full bg-white shadow text-xs">‹</button></div>
                </div>
                <img src="{{ asset('assets/img/side.jpg') }}" class="mt-1 rounded-xl mix-blend-multiply" alt="">
                <h3 id="sideName" class="font-extrabold text-sm text-center mt-3"></h3>
                <p id="sideMeta" class="text-[11px] text-slate-500 text-center mt-1"></p>
                <p id="sidePrice" class="text-brand font-extrabold text-xs text-center mt-3"></p>
                <button class="mt-3 mx-auto bg-brand text-white rounded-full text-[11px] font-bold px-4 py-2 mb-2">مشاهده
                    جزئیات ←</button>
                <div class="flex justify-center gap-1 mt-auto"><i class="w-5 h-1 rounded bg-slate-300"></i><i
                        class="w-5 h-1 rounded bg-brand"></i><i class="w-1.5 h-1 rounded bg-slate-300"></i><i
                        class="w-1.5 h-1 rounded bg-slate-300"></i></div>
            </aside>
        </section>

        <!-- Categories -->
        <section class="relative mt-6">
            <button id="catNext"
                class="absolute -right-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white shadow text-lg">›</button>
            <button id="catPrev"
                class="absolute -left-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white shadow text-lg">‹</button>
            <div id="cats" class="flex gap-3.5 overflow-x-auto no-scrollbar scroll-smooth px-1 py-1"></div>
        </section>

        <!-- Latest cars -->
        <section class="mt-9">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-extrabold">جدیدترین آگهی‌های خودرو</h2>
                <a href="#" class="text-brand text-xs font-bold">← مشاهده همه</a>
            </div>
            <div id="cars" class="grid grid-cols-2 lg:grid-cols-4 gap-4"></div>
        </section>

        <!-- Parts -->
        <section class="mt-9">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-extrabold">محصولات پرفروش قطعات</h2>
                <a href="#" class="text-brand text-xs font-bold">← مشاهده همه</a>
            </div>
            <div id="parts" class="grid grid-cols-3 lg:grid-cols-6 gap-3.5"></div>
        </section>

        <!-- Banner -->
        <section
            class="relative mt-9 rounded-3xl overflow-hidden bg-gradient-to-l from-[#1b2750] to-[#070b1b] text-white min-h-[210px]">
            <img src="{{ asset('assets/img/banner.jpg') }}"
                class="absolute inset-y-0 right-0 h-full w-[78%] object-cover [mask-image:linear-gradient(to_right,transparent,#000_20%)]"
                alt="">
            <div class="relative z-10 p-7 md:p-9 flex flex-col h-full min-h-[210px] max-w-[300px] mr-auto">
                <h2 class="text-2xl font-extrabold">انواع خودرو در یک نگاه</h2>
                <p class="font-bold text-sm mt-2">از هاچبک تا سنگین برای هر سلیقه‌ای</p>
                <button class="mt-auto self-start bg-brand rounded-full px-5 h-10 text-sm font-bold">+ مشاهده
                    مدل‌ها</button>
            </div>
            <div id="tabs" class="absolute top-4 right-6 z-10 flex bg-[#0b1230]/80 rounded-full p-1 text-xs"></div>
        </section>
    </div>
@endsection
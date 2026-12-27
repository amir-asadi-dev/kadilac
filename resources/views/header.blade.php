<!-- <title>@yield('title')</title>

<div>
    <header dir="rtl" class="sticky top-0 z-[1000] w-full bg-white/95 backdrop-blur-xl border-b border-slate-100">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="w-full min-h-[78px] flex items-center justify-between md:gap-4">
                {{-- سمت راست: لوگو و منو --}}
                <div class="max-md:w-2/3 flex items-center gap-3 lg:gap-9 shrink-0 ">
                    {{-- همبرگر موبایل --}}
                    <div class="max-md:w-1/2 lg:hidden">
                        <button type="button" id="menuBtn" aria-expanded="false" aria-label="باز کردن منو" class="size-10 rounded-xl flex flex-col
                               items-center justify-center gap-[5px]
                               border border-slate-200 bg-white
                               hover:border-[#FF9018] hover:bg-orange-50
                               transition-all duration-200">
                            <span class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                     transition-all duration-300"></span>
                            <span class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                     transition-all duration-300"></span>
                            <span class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                     transition-all duration-300"></span>
                        </button>
                    </div>

                    <a href="" class="flex items-center shrink-0 max-md:w-1/2 max-md:justify-center">
                        <img src="{{ asset('assets/img/kadilack3.jpg') }}" alt=""
                            class="w-[105px] sm:w-[120px] max-h-[55px] object-contain">
                    </a>

                    {{-- منوی دسکتاپ --}}
                    <nav class="hidden lg:flex items-center gap-7">

                        <a href="{{ route('home') }}" class="relative py-3 text-sm font-bold transition-colors
                        {{ Route::is('home') ? 'text-[#FF9018]' : 'text-[#142033] hover:text-[#FF9018]' }}">

                            خانه

                            @if (Route::is('home'))
                                <span class="absolute -bottom-[2px] right-0
                                            w-5 h-[3px] rounded-full bg-[#FF9018]"></span>
                            @endif
                        </a>

                        <a href=""
                            class="py-3 text-sm font-medium transition-colors
                        {{ Route::is('aboutUs.clientList') ? 'text-[#FF9018]' : 'text-slate-600 hover:text-[#FF9018]' }}">
                            درباره ما
                        </a>

                        <a href=""
                            class="py-3 text-sm font-medium transition-colors
                        {{ Route::is('contactUs.create') ? 'text-[#FF9018]' : 'text-slate-600 hover:text-[#FF9018]' }}">
                            ارتباط با ما
                        </a>

                    </nav>

                </div>


                {{-- وسط: جستجوی دسکتاپ --}}
                <form action="" method="GET" dir="rtl" class="hidden md:flex flex-1 max-w-[420px] mx-4">

                    <div class="group w-full h-10 flex items-center gap-3
                    px-4 rounded-2xl bg-slate-50
                    border border-slate-100
                    hover:border-slate-200
                    focus-within:bg-white
                    focus-within:border-[#FF9018]
                    focus-within:shadow-[0_0_0_4px_rgba(255,144,24,0.08)]
                    transition-all duration-200">

                        <svg viewBox="0 0 24 24"
                            class="size-5 shrink-0 text-slate-400 group-focus-within:text-[#FF9018]" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m16 16 4 4" />
                        </svg>

                        <input type="text" name="search" dir="rtl" value="{{ $searchTitle ?? '' }}"
                            placeholder="دنبال چه چیزی می‌گردی؟" class="w-full min-w-0 bg-transparent outline-none
                            text-sm text-[#142033]
                            placeholder:text-slate-400">

                        <button type="submit" class="text-xs font-bold text-[#FF9018]
                            hover:text-[#142033] transition-colors shrink-0">
                            جستجو
                        </button>

                    </div>
                </form>


                {{-- سمت چپ: حساب کاربری و جستجوی موبایل --}}
                <div class="flex items-center gap-2 shrink-0 max-md:w-1/3 max-md:justify-end">

                    {{-- جستجوی موبایل --}}
                    <button type="button" onclick="searchPopup('open')" aria-label="جستجو" class="md:hidden size-10 rounded-xl flex items-center
                        justify-center bg-slate-50 border border-slate-100
                        hover:border-orange-200 hover:bg-orange-50
                        transition-all duration-200">

                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8"
                            stroke-linecap="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m16 16 4 4" />
                        </svg>

                    </button>


                    @if (Auth::check())
                        {{-- پروفایل کاربر --}}
                        <div class="relative group">
                            <button type="button" class="flex items-center gap-2 p-1.5
                                        rounded-xl border border-transparent
                                        hover:border-slate-200 hover:bg-slate-50
                                        transition-all duration-200">
                                @if (!Auth::user()->img)
                                    <img src="{{ asset('assets/img/user.jpg') }}" class="size-9 rounded-xl object-cover"
                                        alt="پروفایل">
                                @else
                                    <img src="{{ asset('storage/' . Auth::user()->img) }}"
                                        class="size-9 rounded-xl object-cover" alt="پروفایل">
                                @endif
                                <div class="hidden sm:block text-right">
                                    <span class="block text-xs font-bold text-[#142033]">
                                        {{ Auth::user()->name }}
                                        {{ Auth::user()?->family }}
                                    </span>
                                    <span class="block text-[10px] text-slate-400 mt-1">
                                        حساب کاربری من
                                    </span>
                                </div>
                                <svg viewBox="0 0 24 24" class="hidden sm:block size-4 text-slate-400
                                                transition-transform duration-200
                                                group-hover:rotate-180" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="m7 10 5 5 5-5" />
                                </svg>
                            </button>
                            {{-- منوی کشویی پروفایل --}}
                            <div class="invisible opacity-0 translate-y-2
                                            pointer-events-none
                                            group-hover:visible group-hover:opacity-100
                                            group-hover:translate-y-0 group-hover:pointer-events-auto
                                            group-focus-within:visible
                                            group-focus-within:opacity-100
                                            group-focus-within:translate-y-0
                                            group-focus-within:pointer-events-auto
                                            transition-all duration-200
                                            absolute left-0 top-full pt-3
                                            w-[250px] z-50">
                                <div class="bg-white rounded-2xl
                                                border border-slate-100
                                                shadow-[0_15px_45px_rgba(20,32,51,0.12)]
                                                p-3">
                                    <div class="px-3 py-3 border-b border-slate-100">
                                        <p class="text-sm font-bold text-[#142033]">
                                            {{ Auth::user()->name || Auth::user()->family ? Auth::user()?->name . ' ' . Auth::user()?->family : Auth::user()->phoneNumber }}
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            خوش آمدی!
                                        </p>
                                    </div>
                                    <a href="{{ route("User.profile") }}" class="flex items-center gap-3 p-3 mt-2
                                                @if (Route::is('user.profile')) bg-orange-50 text-[#FF9018] @else text-slate-600 @endif
                                                    rounded-xl text-sm
                                                    hover:bg-orange-50 hover:text-[#FF9018]
                                                    transition-colors">
                                        پروفایل من
                                    </a>
                                    <a href="" class="flex items-center gap-3 p-3 mt-2
                                                @if (Route::is('dashboard')) bg-orange-50 text-[#FF9018] @else text-slate-600 @endif
                                                    rounded-xl text-sm
                                                    hover:bg-orange-50 hover:text-[#FF9018]
                                                    transition-colors">
                                        داشبورد
                                    </a>
                                    <div class="border-t border-slate-100 mt-2 pt-2">
                                        <a href="{{ route("User.logOut", ["id" => Auth::user()->id]) }}" class="block p-3 rounded-xl text-sm
                                                    text-rose-500 hover:bg-rose-50
                                                    transition-colors">
                                            خروج از حساب کاربری
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- ورود و ثبت نام --}}
                        <a href="{{ route("User.loginPage") }}"
                            class="size-10 bg-slate-50 focus:bg-slate-300 rounded-lg flex justify-center items-center gap-2 transition-colors">
                            <svg class="lg:size-8 size-7 text-[#94A3B8]" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- پاپ آپ جستجوی موبایل؛ شناسه‌ها و توابع حفظ شده‌اند --}}
        <div id="searchP" dir="rtl" onclick="if(event.target === this) searchPopup('close')" class="fixed inset-0 z-[99999] invisible opacity-0
            bg-[#142033]/40 backdrop-blur-sm
            transition-all duration-300">
            <div id="searchSection" class="w-full bg-white rounded-b-[28px]
                shadow-[0_15px_50px_rgba(20,32,51,0.15)]
                -translate-y-full
                transition-transform duration-300">
                <div class="max-w-2xl mx-auto p-5 sm:p-7">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-[#142033]">
                                جستجو در
                            </h3>
                        </div>
                        <button type="button" onclick="searchPopup('close')" aria-label="بستن جستجو" class="size-9 rounded-xl bg-slate-50
                            flex items-center justify-center
                            hover:bg-orange-50 transition-colors">
                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8">
                                <path d="m18 6-12 12M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <form action="" method="GET" dir="rtl">
                        <div class="flex items-center gap-3 p-2
                        rounded-2xl border border-slate-200
                        focus-within:border-[#FF9018]
                        focus-within:shadow-[0_0_0_4px_rgba(255,144,24,0.08)]
                        transition-all">
                            <input type="text" name="search" dir="rtl" value="{{ $searchTitle ?? '' }}"
                                placeholder="عبارت مورد نظرت رو بنویس..." class="w-full min-w-0 p-2 bg-transparent
                                outline-none text-sm text-[#142033]
                                placeholder:text-slate-400">
                            <button type="submit"
                                class="shrink-0 p-2 lg:p-3 bg-[#FF9018] rounded-full hover:bg-[#142033] transition-colors cursor-pointer">
                                <svg class="size-5  text-white
                                text-sm font-bold
                                " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- پس‌زمینه منو --}}
    <div id="menuBlock" dir="rtl" class="fixed inset-0 z-[9998] invisible opacity-0
           bg-[#142033]/40 backdrop-blur-sm
           transition-all duration-300">
        {{-- پنل منو --}}
        <aside id="menuList" class="absolute top-0 right-0 h-full w-[85%] max-w-[340px]
               bg-white shadow-2xl
               translate-x-full
               transition-transform duration-300 ease-out
               flex flex-col">
            {{-- سربرگ --}}
            <div class="flex items-center justify-between px-5 py-5
                    border-b border-slate-100">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('assets/img/kadilack3.jpg') }}" alt="" class="w-[105px] h-11 object-contain">
                </a>
                <button type="button" onclick="hamburgerMenu('close')" class="size-10 rounded-xl flex items-center justify-center
                       bg-slate-50 hover:bg-orange-50
                       transition-colors" aria-label="بستن منو">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8"
                        stroke-linecap="round">
                        <path d="m18 6-12 12M6 6l12 12" />
                    </svg>
                </button>
            </div>
            {{-- محتوای منو --}}
            <div class="flex-1 overflow-y-auto px-5 py-6">
                <nav class="flex flex-col gap-2">

                    <a href="{{ route('home') }}"
                        class="flex items-center gap-3 px-4 py-3.5
                    rounded-2xl transition-all
                    {{ Route::is('home') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z" />
                        </svg>

                        <span class="text-sm">خانه</span>

                        @if(Route::is('home'))
                            <span class="mr-auto size-2 rounded-full bg-[#FF9018]"></span>
                        @endif
                    </a>

                    @if(Auth::check())
                        <a href="{{ route("User.profile") }}"
                            class="flex items-center gap-3 px-4 py-3.5
                                    rounded-2xl transition-all
                                    {{ Route::is('User.profile') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">
                            <svg class="size-6 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M15 9h3m-3 3h3m-3 3h3m-6 1c-.306-.613-.933-1-1.618-1H7.618c-.685 0-1.312.387-1.618 1M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Zm7 5a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z" />
                            </svg>
                            <span class="text-sm">پروفایل</span>
                            @if(Route::is('User.profile'))
                                <span class="mr-auto size-2 rounded-full bg-[#FF9018]"></span>
                            @endif
                        </a>
                    @endif

                    <a href=""
                        class="flex items-center gap-3 px-4 py-3.5
                    rounded-2xl transition-all
                    {{ Route::is('aboutUs.clientList') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 11v5m0-8h.01" />
                        </svg>

                        <span class="text-sm">درباره ما</span>

                        @if(Route::is('aboutUs.clientList'))
                            <span class="mr-auto size-2 rounded-full bg-[#FF9018]"></span>
                        @endif
                    </a>

                    <a href=""
                        class="flex items-center gap-3 px-4 py-3.5
                    rounded-2xl transition-all
                    {{ Route::is('contactUs.create') ? 'bg-orange-50 text-[#FF9018] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">
                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="3" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                        <span class="text-sm">ارتباط با ما</span>

                        @if(Route::is('contactUs.create'))
                            <span class="mr-auto size-2 rounded-full bg-[#FF9018]"></span>
                        @endif
                    </a>
                </nav>
                {{-- بخش حساب کاربری --}}
                <div class="mt-9">
                    @if(Auth::check())
                        <div class="px-4 py-2 lg:p-4 rounded-2xl bg-[#F5F7FA]">
                            <div class="flex flex-col gap-1">
                                <a href="{{ route('User.logOut', ["id" => Auth::user()->id]) }}" class="px-3 py-2.5 rounded-xl text-sm text-rose-500
                                                hover:bg-white transition-colors">
                                    خروج از حساب کاربری
                                </a>
                            </div>
                        </div>
                    @else
                        <a href="{{ route("User.loginPage") }}" class="flex items-center justify-center gap-2
                                        w-full py-3.5 rounded-2xl
                                        bg-[#142033] text-white
                                        hover:bg-[#FF9018] transition-all">
                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                            </svg>
                            <span class="text-sm font-bold">
                                ورود | ثبت نام
                            </span>
                        </a>
                    @endif
                </div>
            </div>
        </aside>
    </div>
</div> -->









<div>
    <header dir="rtl"
        class="sticky top-0 z-[1000] w-full bg-white/95 backdrop-blur-xl border-b border-slate-100 shadow-sm">

        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10">

            <div class="min-h-[78px] flex items-center justify-between gap-3 lg:gap-6">

                {{-- سمت راست: منو و لوگو --}}
                <div class="flex items-center gap-3 lg:gap-8 shrink-0">

                    {{-- دکمه منوی موبایل --}}
                    <button type="button" id="menuBtn" aria-expanded="false" aria-label="باز کردن منو"
                        onclick="hamburgerMenu('open')" class="lg:hidden size-10 rounded-xl flex flex-col items-center justify-center gap-[5px]
                        border border-slate-200 bg-white hover:border-[#e4063c]
                        hover:bg-rose-50 transition-all duration-200">

                        <span class="w-[19px] h-[2px] rounded-full bg-[#142033]"></span>
                        <span class="w-[19px] h-[2px] rounded-full bg-[#142033]"></span>
                        <span class="w-[19px] h-[2px] rounded-full bg-[#142033]"></span>

                    </button>

                    {{-- لوگو --}}
                    <a href="{{ route('home') }}" class="flex items-center shrink-0">

                        <img src="{{ asset('assets/img/kadilack3.jpg') }}" alt="کادیلاک"
                            class="w-[105px] sm:w-[120px] max-h-[55px] object-contain">

                    </a>

                    {{-- منوی دسکتاپ --}}
                    <nav class="hidden lg:flex items-center gap-7">

                        <a href="{{ route('home') }}" class="relative py-3 text-sm font-bold transition-colors
                            {{ Route::is('home') ? 'text-[#e4063c]' : 'text-[#142033] hover:text-[#e4063c]' }}">

                            خانه

                            @if(Route::is('home'))
                                <span class="absolute -bottom-[2px] right-0 w-5 h-[3px] rounded-full bg-[#e4063c]"></span>
                            @endif

                        </a>

                        <a href=""
                            class="relative py-3 text-sm font-medium transition-colors
                            {{ Route::is('aboutUs.clientList') ? 'text-[#e4063c]' : 'text-slate-600 hover:text-[#e4063c]' }}">

                            درباره ما

                            @if(Route::is('aboutUs.clientList'))
                                <span class="absolute -bottom-[2px] right-0 w-5 h-[3px] rounded-full bg-[#e4063c]"></span>
                            @endif

                        </a>

                        <a href=""
                            class="relative py-3 text-sm font-medium transition-colors
                            {{ Route::is('contactUs.create') ? 'text-[#e4063c]' : 'text-slate-600 hover:text-[#e4063c]' }}">

                            ارتباط با ما

                            @if(Route::is('contactUs.create'))
                                <span class="absolute -bottom-[2px] right-0 w-5 h-[3px] rounded-full bg-[#e4063c]"></span>
                            @endif

                        </a>

                        <a href="{{route("Notice.create")}}"
                            class="relative py-3 text-sm font-medium transition-colors
                            {{ Route::is('Notice.create') ? 'text-[#e4063c]' : 'text-slate-600 hover:text-[#e4063c]' }}">

                            ثبت آگهی

                            @if(Route::is('Notice.create'))
                                <span class="absolute -bottom-[2px] right-0 w-5 h-[3px] rounded-full bg-[#e4063c]"></span>
                            @endif

                        </a>
                        <a href="" class="relative py-3 text-sm font-medium transition-colors
                            {{ Route::is("") ? 'text-[#e4063c]' : 'text-slate-600 hover:text-[#e4063c]' }}">

                            ثبت تبلیغات

                            @if(Route::is(""))
                                <span class="absolute -bottom-[2px] right-0 w-5 h-[3px] rounded-full bg-[#e4063c]"></span>
                            @endif

                        </a>
                        <a href="" class="relative py-3 text-sm font-medium transition-colors
                            {{ Route::is("") ? 'text-[#e4063c]' : 'text-slate-600 hover:text-[#e4063c]' }}">

                            وبلاگ

                            @if(Route::is(""))
                                <span class="absolute -bottom-[2px] right-0 w-5 h-[3px] rounded-full bg-[#e4063c]"></span>
                            @endif
                        </a>
                    </nav>
                </div>


                {{-- جستجوی دسکتاپ --}}
                <form action="" method="GET" dir="rtl" class="hidden md:flex flex-1 max-w-[420px] mx-2 lg:mx-4">

                    <div class="group w-full h-11 flex items-center gap-3 px-4 rounded-2xl
                    bg-slate-50 border border-slate-100
                    hover:border-slate-200
                    focus-within:bg-white
                    focus-within:border-[#e4063c]
                    focus-within:shadow-[0_0_0_4px_rgba(228,6,60,0.07)]
                    transition-all duration-200">

                        <svg viewBox="0 0 24 24"
                            class="size-5 shrink-0 text-slate-400 group-focus-within:text-[#e4063c]" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round">

                            <circle cx="11" cy="11" r="7" />
                            <path d="m16 16 4 4" />

                        </svg>

                        <input type="text" name="search" dir="rtl" value="{{ $searchTitle ?? '' }}"
                            placeholder="دنبال چه چیزی می‌گردی؟" class="w-full min-w-0 bg-transparent outline-none text-sm text-[#142033]
                            placeholder:text-slate-400">

                        <button type="submit" class="text-xs font-bold text-[#e4063c] hover:text-[#142033]
                            transition-colors shrink-0">

                            جستجو

                        </button>

                    </div>

                </form>


                {{-- سمت چپ: حساب کاربری --}}
                <div class="flex items-center gap-2 shrink-0">

                    {{-- جستجوی موبایل --}}
                    <button type="button" onclick="searchPopup('open')" aria-label="جستجو" class="md:hidden size-10 rounded-xl flex items-center justify-center
                        bg-slate-50 border border-slate-100
                        hover:border-rose-200 hover:bg-rose-50 transition-all">

                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8"
                            stroke-linecap="round">

                            <circle cx="11" cy="11" r="7" />
                            <path d="m16 16 4 4" />

                        </svg>

                    </button>


                    @if(Auth::check())

                        {{-- پروفایل کاربر --}}
                        <div class="relative group">

                            <button type="button" class="flex items-center gap-2 p-1.5 rounded-xl
                                            border border-transparent hover:border-slate-200
                                            hover:bg-slate-50 transition-all duration-200">

                                @if(!Auth::user()->img)

                                    <img src="{{ asset('assets/img/user.jpg') }}" class="size-9 rounded-xl object-cover"
                                        alt="پروفایل">

                                @else

                                    <img src="{{ asset('storage/' . Auth::user()->img) }}"
                                        class="size-9 rounded-xl object-cover" alt="پروفایل">

                                @endif

                                <div class="hidden sm:block text-right">

                                    <span class="block text-xs font-bold text-[#142033]">

                                        {{ Auth::user()->name }}
                                        {{ Auth::user()->family }}

                                    </span>

                                    <span class="block text-[10px] text-slate-400 mt-1">
                                        حساب کاربری من
                                    </span>

                                </div>

                                <svg viewBox="0 0 24 24"
                                    class="hidden sm:block size-4 text-slate-400 transition-transform duration-200 group-hover:rotate-180"
                                    fill="none" stroke="currentColor" stroke-width="1.8">

                                    <path d="m7 10 5 5 5-5" />

                                </svg>

                            </button>


                            {{-- منوی کشویی پروفایل --}}
                            <div class="invisible opacity-0 translate-y-2 pointer-events-none
                                        group-hover:visible group-hover:opacity-100
                                        group-hover:translate-y-0 group-hover:pointer-events-auto
                                        group-focus-within:visible group-focus-within:opacity-100
                                        group-focus-within:translate-y-0 group-focus-within:pointer-events-auto
                                        transition-all duration-200 absolute left-0 top-full pt-3 w-[250px] z-50">

                                <div class="bg-white rounded-2xl border border-slate-100
                                            shadow-[0_15px_45px_rgba(20,32,51,0.12)] p-3">

                                    <div class="px-3 py-3 border-b border-slate-100">

                                        <p class="text-sm font-bold text-[#142033]">

                                            {{ trim((Auth::user()->name ?? '') . ' ' . (Auth::user()->family ?? '')) ?: (Auth::user()->phoneNumber ?? '') }}

                                        </p>

                                        <p class="text-xs text-slate-400 mt-1">
                                            خوش آمدی!
                                        </p>

                                    </div>


                                    <a href="{{ route('User.profile') }}"
                                        class="flex items-center gap-3 p-3 mt-2 rounded-xl text-sm transition-colors
                                                    {{ Route::is('User.profile') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-slate-600 hover:bg-rose-50 hover:text-[#e4063c]' }}">

                                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor"
                                            stroke-width="1.8">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                                        </svg>

                                        پروفایل من

                                    </a>


                                    <a href=""
                                        class="flex items-center gap-3 p-3 mt-1 rounded-xl text-sm transition-colors
                                                    {{ Route::is('dashboard') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-slate-600 hover:bg-rose-50 hover:text-[#e4063c]' }}">

                                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor"
                                            stroke-width="1.8">
                                            <rect x="3" y="3" width="7" height="7" rx="1" />
                                            <rect x="14" y="3" width="7" height="7" rx="1" />
                                            <rect x="14" y="14" width="7" height="7" rx="1" />
                                            <rect x="3" y="14" width="7" height="7" rx="1" />
                                        </svg>

                                        داشبورد

                                    </a>


                                    <div class="border-t border-slate-100 mt-2 pt-2">

                                        <a href="{{ route('User.logOut', ['id' => Auth::user()->id]) }}" class="flex items-center gap-3 p-3 rounded-xl text-sm
                                                        text-rose-500 hover:bg-rose-50 transition-colors">

                                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
                                                <path d="M10 17l5-5-5-5" />
                                                <path d="M15 12H3" />
                                                <path d="M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6" />
                                            </svg>

                                            خروج از حساب کاربری

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @else

                        {{-- ورود کاربر --}}
                        <a href="{{ route('User.loginPage') }}" aria-label="ورود به حساب کاربری" class="size-10 rounded-xl bg-slate-50 border border-slate-100
                                        flex justify-center items-center
                                        hover:bg-rose-50 hover:border-rose-200 transition-all">

                            <svg class="size-6 text-[#64748b]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">

                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />

                            </svg>

                        </a>

                    @endif

                </div>

            </div>

        </div>


        {{-- پاپ آپ جستجوی موبایل --}}
        <div id="searchP" dir="rtl" onclick="if(event.target === this) searchPopup('close')" class="fixed inset-0 z-[99999] invisible opacity-0
            bg-[#142033]/40 backdrop-blur-sm transition-all duration-300">

            <div id="searchSection" class="w-full bg-white rounded-b-[28px]
                shadow-[0_15px_50px_rgba(20,32,51,0.15)]
                -translate-y-full transition-transform duration-300">

                <div class="max-w-2xl mx-auto p-5 sm:p-7">

                    <div class="flex items-center justify-between mb-6">

                        <div>
                            <h3 class="text-lg font-bold text-[#142033]">
                                جستجو در کادیلاک
                            </h3>

                            <p class="text-xs text-slate-400 mt-1">
                                عبارت مورد نظرت رو جستجو کن
                            </p>
                        </div>

                        <button type="button" onclick="searchPopup('close')" aria-label="بستن جستجو" class="size-9 rounded-xl bg-slate-50 flex items-center justify-center
                            hover:bg-rose-50 transition-colors">

                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8">
                                <path d="m18 6-12 12M6 6l12 12" />
                            </svg>

                        </button>

                    </div>


                    <form action="" method="GET" dir="rtl">

                        <div class="flex items-center gap-3 p-2 rounded-2xl border border-slate-200
                        focus-within:border-[#e4063c]
                        focus-within:shadow-[0_0_0_4px_rgba(228,6,60,0.07)]
                        transition-all">

                            <input type="text" name="search" dir="rtl" value="{{ $searchTitle ?? '' }}"
                                placeholder="عبارت مورد نظرت رو بنویس..." class="w-full min-w-0 p-2 bg-transparent outline-none
                                text-sm text-[#142033] placeholder:text-slate-400">

                            <button type="submit" class="shrink-0 size-11 flex items-center justify-center
                                bg-[#e4063c] rounded-xl hover:bg-[#c90034]
                                transition-colors cursor-pointer">

                                <svg class="size-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24">

                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />

                                </svg>

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </header>


    {{-- پس زمینه منوی موبایل --}}
    <div id="menuBlock" dir="rtl" onclick="if(event.target === this) hamburgerMenu('close')" class="fixed inset-0 z-[9998] invisible opacity-0
        bg-[#142033]/40 backdrop-blur-sm transition-all duration-300">

        {{-- پنل منو --}}
        <aside id="menuList" class="absolute top-0 right-0 h-full w-[85%] max-w-[340px]
            bg-white shadow-2xl translate-x-full
            transition-transform duration-300 ease-out flex flex-col">

            {{-- سربرگ منو --}}
            <div class="flex items-center justify-between px-5 py-5 border-b border-slate-100">

                <a href="{{ route('home') }}">

                    <img src="{{ asset('assets/img/kadilack3.jpg') }}" alt="کادیلاک"
                        class="w-[105px] h-11 object-contain">

                </a>

                <button type="button" onclick="hamburgerMenu('close')" aria-label="بستن منو" class="size-10 rounded-xl flex items-center justify-center
                    bg-slate-50 hover:bg-rose-50 transition-colors">

                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8">
                        <path d="m18 6-12 12M6 6l12 12" />
                    </svg>

                </button>

            </div>


            <!-- {{-- محتوای منو --}}
            <div class="flex-1 overflow-y-auto px-5 py-6">

                <nav class="flex flex-col gap-2">

                    {{-- خانه --}}
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
                        {{ Route::is('home') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z" />
                        </svg>

                        <span class="text-sm">خانه</span>

                        @if(Route::is('home'))
                            <span class="mr-auto size-2 rounded-full bg-[#e4063c]"></span>
                        @endif

                    </a>

                    <a href="{{route("Notice.create")}}"
                            class="relative py-3 text-sm font-medium transition-colors
                            {{ Route::is('Notice.create') ? 'text-[#e4063c]' : 'text-slate-600 hover:text-[#e4063c]' }}">

                            ثبت آگهی

                            @if(Route::is('Notice.create'))
                                <span class="absolute -bottom-[2px] right-0 w-5 h-[3px] rounded-full bg-[#e4063c]"></span>
                            @endif

                        </a>
                        <a href=""
                            class="relative py-3 text-sm font-medium transition-colors
                            {{ Route::is("") ? 'text-[#e4063c]' : 'text-slate-600 hover:text-[#e4063c]' }}">

                            ثبت تبلیغات

                            @if(Route::is(""))
                                <span class="absolute -bottom-[2px] right-0 w-5 h-[3px] rounded-full bg-[#e4063c]"></span>
                            @endif

                        </a>
                        <a href=""
                            class="relative py-3 text-sm font-medium transition-colors
                            {{ Route::is("") ? 'text-[#e4063c]' : 'text-slate-600 hover:text-[#e4063c]' }}">

                            وبلاگ

                            @if(Route::is(""))
                                <span class="absolute -bottom-[2px] right-0 w-5 h-[3px] rounded-full bg-[#e4063c]"></span>
                            @endif

                        </a>


                    {{-- پروفایل --}}
                    @if(Auth::check())

                        <a href="{{ route('User.profile') }}"
                            class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
                                    {{ Route::is('User.profile') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                            <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                            </svg>

                            <span class="text-sm">پروفایل</span>

                            @if(Route::is('User.profile'))
                                <span class="mr-auto size-2 rounded-full bg-[#e4063c]"></span>
                            @endif

                        </a>

                    @endif


                    {{-- درباره ما --}}
                    <a href=""
                        class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
                        {{ Route::is('aboutUs.clientList') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 11v5m0-8h.01" />
                        </svg>

                        <span class="text-sm">درباره ما</span>

                        @if(Route::is('aboutUs.clientList'))
                            <span class="mr-auto size-2 rounded-full bg-[#e4063c]"></span>
                        @endif

                    </a>


                    {{-- ارتباط با ما --}}
                    <a href=""
                        class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
                        {{ Route::is('contactUs.create') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="3" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>

                        <span class="text-sm">ارتباط با ما</span>

                        @if(Route::is('contactUs.create'))
                            <span class="mr-auto size-2 rounded-full bg-[#e4063c]"></span>
                        @endif

                    </a>

                </nav>


                {{-- بخش حساب کاربری --}}
                <div class="mt-9">

                    @if(Auth::check())

                        <div class="p-4 rounded-2xl bg-[#f5f6fb]">

                            <div class="flex items-center gap-3 mb-3">

                                @if(!Auth::user()->img)

                                    <img src="{{ asset('assets/img/user.jpg') }}" class="size-10 rounded-xl object-cover"
                                        alt="پروفایل">

                                @else

                                    <img src="{{ asset('storage/' . Auth::user()->img) }}"
                                        class="size-10 rounded-xl object-cover" alt="پروفایل">

                                @endif

                                <div class="min-w-0">

                                    <p class="text-sm font-bold text-[#142033] truncate">

                                        {{ trim((Auth::user()->name ?? '') . ' ' . (Auth::user()->family ?? '')) ?: (Auth::user()->phoneNumber ?? '') }}

                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">
                                        حساب کاربری شما
                                    </p>

                                </div>

                            </div>


                            <a href="{{ route('User.logOut', ['id' => Auth::user()->id]) }}" class="flex items-center gap-2 px-3 py-3 rounded-xl
                                        text-sm text-rose-500 hover:bg-white transition-colors">

                                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M10 17l5-5-5-5" />
                                    <path d="M15 12H3" />
                                    <path d="M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6" />
                                </svg>

                                خروج از حساب کاربری

                            </a>

                        </div>

                    @else

                        <a href="{{ route('User.loginPage') }}" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-2xl
                                    bg-[#e4063c] text-white hover:bg-[#c90034] transition-all">

                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                            </svg>

                            <span class="text-sm font-bold">
                                ورود | ثبت نام
                            </span>

                        </a>

                    @endif

                </div>

            </div> -->


            {{-- محتوای منو --}}
            <div class="flex-1 overflow-y-auto px-5 py-6">

                <nav class="flex flex-col gap-2">

                    {{-- خانه --}}
                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
            {{ Route::is('home') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z" />
                        </svg>

                        <span class="text-sm">خانه</span>

                        @if(Route::is('home'))
                            <span class="mr-auto size-2 rounded-full bg-[#e4063c]"></span>
                        @endif
                    </a>


                    {{-- ثبت آگهی --}}
                    <a href="{{ route('Notice.create') }}"
                        class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
            {{ Route::is('Notice.create') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path d="M12 5v14M5 12h14" />
                            <rect x="3" y="3" width="18" height="18" rx="4" />
                        </svg>

                        <span class="text-sm">ثبت آگهی</span>

                        @if(Route::is('Notice.create'))
                            <span class="mr-auto size-2 rounded-full bg-[#e4063c]"></span>
                        @endif
                    </a>


                    {{-- ثبت تبلیغات --}}
                    <a href="#"
                        class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
            {{ Route::is('advertisement.*') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path d="m3 11 18-5v12L3 13z" />
                            <path d="M7 14l2 6h4l-2-5" />
                            <path d="M21 9v6" />
                        </svg>

                        <span class="text-sm">ثبت تبلیغات</span>
                    </a>


                    {{-- وبلاگ --}}
                    <a href="#" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
            {{ Route::is('blog.*') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path d="M4 4h16v16H4z" />
                            <path d="M8 8h8M8 12h8M8 16h5" />
                        </svg>

                        <span class="text-sm">وبلاگ</span>
                    </a>


                    {{-- جداکننده --}}
                    <div class="my-3 border-t border-slate-100"></div>


                    {{-- پروفایل --}}
                    @if(Auth::check())

                            <a href="{{ route('User.profile') }}"
                                class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
                        {{ Route::is('User.profile') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                                <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                                </svg>

                                <span class="text-sm">پروفایل</span>

                                @if(Route::is('User.profile'))
                                    <span class="mr-auto size-2 rounded-full bg-[#e4063c]"></span>
                                @endif
                            </a>

                    @endif


                    {{-- درباره ما --}}
                    <a href="" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
            {{ Route::is('aboutUs.*') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 11v5m0-8h.01" />
                        </svg>

                        <span class="text-sm">درباره ما</span>

                        @if(Route::is('aboutUs.*'))
                            <span class="mr-auto size-2 rounded-full bg-[#e4063c]"></span>
                        @endif
                    </a>


                    {{-- ارتباط با ما --}}
                    <a href=""
                        class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
            {{ Route::is('contactUs.*') ? 'bg-rose-50 text-[#e4063c] font-bold' : 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="3" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>

                        <span class="text-sm">ارتباط با ما</span>

                        @if(Route::is('contactUs.*'))
                            <span class="mr-auto size-2 rounded-full bg-[#e4063c]"></span>
                        @endif
                    </a>

                </nav>


                {{-- بخش حساب کاربری --}}
                <div class="mt-9">

                    @if(Auth::check())

                        <div class="p-4 rounded-2xl bg-[#f5f6fb]">

                            <div class="flex items-center gap-3 mb-3">

                                @if(!Auth::user()->img)

                                    <img src="{{ asset('assets/img/user.jpg') }}" class="size-10 rounded-xl object-cover"
                                        alt="پروفایل">

                                @else

                                    <img src="{{ asset('storage/' . Auth::user()->img) }}"
                                        class="size-10 rounded-xl object-cover" alt="پروفایل">

                                @endif

                                <div class="min-w-0">

                                    <p class="text-sm font-bold text-[#142033] truncate">
                                        {{ trim((Auth::user()->name ?? '') . ' ' . (Auth::user()->family ?? '')) ?: (Auth::user()->phoneNumber ?? '') }}
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">
                                        حساب کاربری شما
                                    </p>

                                </div>

                            </div>

                            <a href="{{ route('User.logOut', ['id' => Auth::user()->id]) }}" class="flex items-center gap-2 px-3 py-3 rounded-xl
                        text-sm text-rose-500 hover:bg-white transition-colors">

                                <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M10 17l5-5-5-5" />
                                    <path d="M15 12H3" />
                                    <path d="M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6" />
                                </svg>

                                خروج از حساب کاربری

                            </a>

                        </div>

                    @else

                            <a href="{{ route('User.loginPage') }}" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-2xl
                        bg-[#e4063c] text-white hover:bg-[#c90034] transition-all">

                                <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                                </svg>

                                <span class="text-sm font-bold">
                                    ورود | ثبت نام
                                </span>

                            </a>

                    @endif

                </div>

            </div>



        </aside>

    </div>

</div>
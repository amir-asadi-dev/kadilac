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

                        <img src="{{ asset('assets/img/kadilac.png') }}" alt="کادیلاک"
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
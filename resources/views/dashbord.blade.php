<!-- <!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'داشبورد مدیریت')</title>
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
        }

        /* اسکرول‌بار سفارشی */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .dark-scroll::-webkit-scrollbar-thumb {
            background: #475569;
        }
    </style>
</head>

<body class="bg-slate-50">
    <div class="flex w-full min-h-screen">

        {{-- ===== Sidebar ===== --}}
        <aside class="w-72 bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 
                      text-white flex flex-col shadow-2xl sticky top-0 h-screen dark-scroll">

            {{-- Logo / Brand --}}
            <div class="p-6 border-b border-slate-700/50">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 
                                flex items-center justify-center shadow-lg shadow-indigo-500/30
                                group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold">پنل مدیریت</h2>
                        <p class="text-xs text-slate-400">Dashboard</p>
                    </div>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto dark-scroll">

                {{-- ===== بخش مدیریت کاربران ===== --}}
                <p class="px-3 py-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    مدیریت کاربران
                </p>

                @can("checkPermission", "لیست کاربران")
                            <a href="{{ route('User.list') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                                          {{ request()->routeIs('User.list')
                    ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg shadow-indigo-500/30'
                    : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('User.list') ? 'text-white' : 'text-slate-400 group-hover:text-indigo-400' }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span class="font-medium text-sm">لیست کاربران</span>
                            </a>
                @endcan

                @can("checkPermission", "افزودن کاربر")
                            <a href="{{ route('User.userCreate') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                                          {{ request()->routeIs('User.userCreate')
                    ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg shadow-indigo-500/30'
                    : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('User.userCreate') ? 'text-white' : 'text-slate-400 group-hover:text-indigo-400' }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                </svg>
                                <span class="font-medium text-sm">افزودن کاربر</span>
                            </a>
                @endcan

                @can("checkPermission", "افزودن نقش")
                            <a href="{{ route('User.role') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                                          {{ request()->routeIs('User.role')
                    ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg shadow-indigo-500/30'
                    : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('User.role') ? 'text-white' : 'text-slate-400 group-hover:text-indigo-400' }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <span class="font-medium text-sm">افزودن نقش</span>
                            </a>
                @endcan

                {{-- ===== بخش حساب کاربری ===== --}}
                <p class="px-3 py-2 mt-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    حساب کاربری
                </p>

                <a href="{{ route('User.profile') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                          {{ request()->routeIs('User.profile')
    ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg shadow-indigo-500/30'
    : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('User.profile') ? 'text-white' : 'text-slate-400 group-hover:text-indigo-400' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="font-medium text-sm">پروفایل</span>
                </a>

                {{-- ===== بخش اطلاعات ===== --}}
                <p class="px-3 py-2 mt-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    اطلاعات
                </p>

                <a href="#"
                    class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                          {{ request()->routeIs('User.about') ? 'bg-slate-700/50 text-white' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-indigo-400 transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium text-sm">درباره ما</span>
                </a>

                <a href="#" class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                          text-slate-300 hover:bg-slate-700/50 hover:text-white">
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-indigo-400 transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span class="font-medium text-sm">ارتباط با ما</span>
                </a>

                <a href="#" class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                          text-slate-300 hover:bg-slate-700/50 hover:text-white">
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-indigo-400 transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium text-sm">kadilac چیه؟</span>
                </a>
            </nav>

            {{-- Footer: User Info --}}
            <div class="p-4 border-t border-slate-700/50 space-y-2">

                @auth
                    {{-- User Info --}}
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-800/50">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 
                                        flex items-center justify-center text-white font-bold text-sm shrink-0">
                            {{ mb_substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold truncate">
                                {{ auth()->user()->name ?? 'کاربر' }}
                                {{ auth()->user()->family ?? '' }}
                            </p>
                            <p class="text-xs text-slate-400 truncate">
                                {{ auth()->user()->email ?? '—' }}
                            </p>
                        </div>
                    </div>

                    {{-- Logout --}}
                    <form action="{{ route('User.logOut', ['id' => auth()->user()->id]) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl
                                           bg-red-500/10 text-red-400 font-semibold text-sm
                                           border border-red-500/20
                                           hover:bg-red-500/20 hover:text-red-300
                                           active:scale-95 transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            خروج از حساب
                        </button>
                    </form>
                @else
                    {{-- Guest: Login --}}
                    <a href="{{ route('User.loginPage') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl
                                  bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold text-sm
                                  shadow-lg shadow-indigo-500/30
                                  hover:from-indigo-700 hover:to-purple-700
                                  hover:-translate-y-0.5 active:translate-y-0
                                  transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        ورود به حساب
                    </a>
                @endauth
            </div>
        </aside>

        {{-- ===== Main Content ===== --}}
        <main class="flex-1 w-full overflow-x-hidden overflow-y-auto">
            <div>
                include("header")
            </div>
            <div>
                yield("content")
            </div>
            <div>
                include("footer")
            </div>
        </main>
    </div>
</body>

</html> -->



<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <link rel="stylesheet" href="{{ url('assets/css/style.css') }}" type="text/css">
    <link rel="shortcut icon" href="{{ asset('logo/faveIcon.png') }}" type="image/png">
    <script src="{{ asset('assets/js/html5-qrcode.min.js') }}"></script>
    <title>@yield('title')</title>

</head>

<body>

    <!--
        php
            $ids = Auth::check() ? Auth::user()->role->pluck('id')->toArray() : [];
            $isAdmin = in_array(1, $ids);
            $canManageUsers = $isAdmin || in_array(4, $ids);
        endphp
    -->

    <div class="min-h-screen">

        {{-- سایدبار دسکتاپ --}}
        <aside class="hidden lg:flex fixed right-0 top-0 z-50 w-[280px] h-dvh flex-col bg-[#101827] text-white">

            {{-- لوگو --}}
            <div class="px-5 pt-6 pb-5">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3">

                    <div
                        class="size-11 rounded-2xl bg-[#FB9413] flex items-center justify-center shadow-lg shadow-[#FB9413]/20">
                        <span class="text-white text-2xl font-black">R</span>
                    </div>

                    <div class="flex flex-col">
                        <span class="text-xl font-black tracking-wide">RINSO</span>
                        <span class="text-[10px] text-slate-400 tracking-widest">PANEL MANAGEMENT</span>
                    </div>
                </a>
            </div>

            <div class="mx-5 border-t border-white/10"></div>

            {{-- لینک صفحه اصلی --}}
            <div class="px-4 pt-5 flex-1 overflow-y-auto py-5 space-y-2" style="scrollbar-width:none;">
                <a href="{{ route('home') }}" target="_blank"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all">
                    <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5L12 3L21 10.5" />
                        <path d="M5 9.5V20C5 20.55 5.45 21 6 21H18C18.55 21 19 20.55 19 20V9.5" />
                        <path d="M9 21V14H15V21" />
                    </svg>
                    <span class="text-sm font-medium">خانه</span>
                </a>
            </div>

            {{-- پایین سایدبار --}}
            <div class="p-4 border-t border-white/10">
                <div class="rounded-xl bg-white/5 p-3 flex items-center gap-3">
                    <div class="size-9 rounded-xl bg-blue-500/20 text-[#FB9413] flex items-center justify-center">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v2M12 19v2M3 12h2M19 12h2" />
                            <circle cx="12" cy="12" r="7" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs font-bold text-white">پنل مدیریت kadilac</p>
                        <p class="text-[10px] text-slate-500 mt-1">مدیریت هوشمند صفحه ها</p>
                    </div>
                </div>
            </div>

        </aside>

        {{-- محتوای اصلی --}}
        <div class="w-full lg:mr-[280px] lg:w-[calc(100%-280px)]">
            {{-- هدر فعلی؛ بدون تغییر --}}
            <header class="w-full fixed top-0 right-0 z-40">
                @include('header')
            </header>
            {{-- بدنه --}}
            <main class="w-full min-h-dvh pt-20 pb-24 px-3 lg:px-6 bg-[#F5F7FB]">
                @yield('content2')
                @include('footer')
            </main>
        </div>
        <script src="{{ asset('assets/js/jsWork.js') }}"></script>
</body>

</html>
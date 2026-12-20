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
    <div class="min-h-screen">
        {{-- سایدبار دسکتاپ --}}
        <aside class="hidden lg:flex fixed right-0 top-0 z-50 w-[280px] h-dvh flex-col bg-[#101827] text-white">
            {{-- لوگو --}}
            <div class="px-5 pt-6 pb-5">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3">
                    <div
                        class="size-11 rounded-2xl bg-[#FB9413] flex items-center justify-center shadow-lg shadow-[#FB9413]/20">
                        <span class="text-white text-2xl font-black">K</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-black tracking-wide">Kadilac</span>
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

            @can("checkPermission")
                <details class="group rounded-xl overflow-hidden" @if (Route::is('')) open @endif>
                    <summary
                        class="flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer list-none transition-all
                            {{ Route::is('') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="8" height="8" rx="2" />
                            <rect x="13" y="3" width="8" height="5" rx="2" />
                            <rect x="13" y="10" width="8" height="11" rx="2" />
                            <rect x="3" y="13" width="8" height="8" rx="2" />
                        </svg>
                        <span class="text-sm font-medium">کاربران</span>
                        <svg viewBox="0 0 24 24" class="size-4 mr-auto transition-transform group-open:rotate-180"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>

                    <div class="pr-5 pt-1 pb-2 space-y-1">
                        @can("checkPermission_title", "افزودن نقش")
                            <a href="{{ route('User.role') }}"
                                class="block px-4 py-2.5 rounded-lg text-xs transition-all
                                {{ Route::is('User.role') ? 'text-[#FB9413] bg-[#FB9413]/10' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                                افزودن نقش
                            </a>
                        @endcan
                        @can("checkPermission_title", "افزودن کاربر")
                        <a href="{{ route('User.userCreate') }}"
                            class="block px-4 py-2.5 rounded-lg text-xs transition-all
                               {{ Route::is('User.userCreate') ? 'text-[#FB9413] bg-[#FB9413]/10' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                            افزودن کاربر
                        </a>
                        @endcan

                        @can("checkPermission_title", "لیست کاربران")
                        <a href="{{ route('User.list') }}"
                            class="block px-4 py-2.5 rounded-lg text-xs transition-all
                               {{ Route::is("User.list") ? 'text-[#FB9413] bg-[#FB9413]/10' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                            لیست کاربران
                        </a>
                        @endcan
                    </div>
                </details>
            @endcan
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
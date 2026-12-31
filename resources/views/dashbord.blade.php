<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>داشبورد | kadilac</title>

    <link rel="icon" href="{{ asset('assets/img/favicon.svg') }}" type="image/svg+xml">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">

    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        #dashboardSidebar {
            flex-shrink: 0;
            overflow-x: hidden;
        }

        .dropdown-trigger {
            cursor: pointer;
            border: none;
            text-align: right;
        }

        .dropdown-content {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            visibility: hidden;
            transition:
                grid-template-rows 300ms ease,
                opacity 250ms ease,
                visibility 300ms ease;
        }

        .dropdown-content>ul {
            min-height: 0;
            overflow: hidden;
        }

        .dropdown-content.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            visibility: visible;
        }

        .dropdown-trigger[aria-expanded="true"] .dropdown-arrow {
            transform: rotate(180deg);
        }
    </style>
</head>

<body data-page="roles">
    <div id="dashboardOverlay" class="fixed inset-0 z-[2000] bg-navy/60 backdrop-blur-[2px] hidden lg:hidden">
    </div>
    <aside id="dashboardSidebar" class="fixed inset-y-0 right-0 z-[2001] w-72 max-w-[85vw]
    flex flex-col bg-navy text-white
    translate-x-full lg:translate-x-0
    transition-transform duration-300 shrink-0" aria-label="منوی اصلی">

        <!-- لوگو -->
        <div class="flex items-center justify-between h-[72px] px-6 flex-none">
            <a href="{{ route('home') }}" class="w-35 flex justify-center items-center" aria-label="kadilac">
                <img src="{{ asset('assets/img/kadilac3.png') }}" alt="kadilac">
            </a>
            <button id="dashboardCloseBtn" type="button"
                class="lg:hidden grid place-items-center w-10 h-10 rounded-xl hover:bg-white/10" aria-label="بستن منو">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>


        <!-- منوها -->
        <nav class="flex-1 overflow-y-auto overflow-x-hidden nice-scroll px-4 pt-3 pb-2">
            <ul class="space-y-1.5">
                <!-- پروفایل -->
                <li>

                    <a href="{{ route('User.profile') }}" class="flex items-center gap-3 h-12 px-4 rounded-xl text-sm font-semibold
                            transition-colors hover:bg-[#e5173f] text-white
                            {{ Route::is('User.profile') ? 'bg-brand' : '' }}">

                        <svg class="w-5 h-5 flex-none" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">

                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>

                        </svg>

                        <span>پروفایل</span>

                    </a>

                </li>

                <!-- ================================= -->
                <!-- نقش -->
                <!-- ================================= -->

                @php $showRoleMenu = false; @endphp

                @can('checkPermission_title', 'افزودن نقش')
                    @php $showRoleMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست نقش')
                    @php $showRoleMenu = true; @endphp
                @endcan

                @php
                    $roleActive = Route::is('Role.role') ||
                        Route::is('Role.list');
                @endphp

                @if($showRoleMenu)
                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                    text-slate-200 hover:bg-white/10 transition-colors
                                    {{ $roleActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $roleActive ? 'true' : 'false' }}">

                            <span class="flex-1 text-right font-medium">نقش</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                                <path d="m6 9 6 6 6-6" />

                            </svg>

                        </button>

                        <div class="dropdown-content {{ $roleActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'افزودن نقش')

                                    <li>

                                        <a href="{{ route('Role.role') }}" class="block rounded-lg px-3 py-2 transition-colors
                                                                    hover:bg-[#e5173f] hover:text-white
                                                                    {{ Route::is('Role.role') ? 'bg-brand text-white' : '' }}">

                                            افزودن نقش

                                        </a>

                                    </li>

                                @endcan


                                @can('checkPermission_title', 'لیست نقش')

                                    <li>

                                        <a href="{{ route('Role.list') }}" class="block rounded-lg px-3 py-2 transition-colors
                                                                    hover:bg-[#e5173f] hover:text-white
                                                                    {{ Route::is('Role.list') ? 'bg-brand text-white' : '' }}">

                                            لیست نقش

                                        </a>

                                    </li>

                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif


                <!-- ================================= -->
                <!-- کاربران -->
                <!-- ================================= -->

                @php $showUsersMenu = false; @endphp

                @can('checkPermission_title', 'افزودن کاربران')
                    @php $showUsersMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست کاربران')
                    @php $showUsersMenu = true; @endphp
                @endcan

                @php
                    $usersActive = Route::is('User.role') ||
                        Route::is('User.userCreate') ||
                        Route::is('User.list');
                @endphp

                @if($showUsersMenu)

                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                                            text-slate-200 hover:bg-white/10 transition-colors
                                                            {{ $usersActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $usersActive ? 'true' : 'false' }}">



                            <span class="flex-1 text-right font-medium">کاربران</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <div class="dropdown-content {{ $usersActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'افزودن کاربران')
                                    <li>
                                        <a href="{{ route('User.userCreate') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('User.userCreate') ? 'bg-brand text-white' : '' }}">
                                            افزودن کاربر
                                        </a>
                                    </li>
                                @endcan

                                @can('checkPermission_title', 'لیست کاربران')
                                    <li>
                                        <a href="{{ route('User.list') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('User.list') ? 'bg-brand text-white' : '' }}">
                                            لیست کاربران
                                        </a>
                                    </li>
                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif


                <!-- ================================= -->
                <!-- برند -->
                <!-- ================================= -->

                @php $showBrandMenu = false; @endphp

                @can('checkPermission_title', 'افزودن برند')
                    @php $showBrandMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست برند')
                    @php $showBrandMenu = true; @endphp
                @endcan

                @php
                    $brandActive = Route::is('brand.create') ||
                        Route::is('brand.index');
                @endphp

                @if($showBrandMenu)

                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                                            text-slate-200 hover:bg-white/10 transition-colors
                                                            {{ $brandActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $brandActive ? 'true' : 'false' }}">



                            <span class="flex-1 text-right font-medium">برند</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <div class="dropdown-content {{ $brandActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'افزودن برند')
                                    <li>
                                        <a href="{{ route('brand.create') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('brand.create') ? 'bg-brand text-white' : '' }}">
                                            افزودن برند
                                        </a>
                                    </li>
                                @endcan

                                @can('checkPermission_title', 'لیست برند')
                                    <li>
                                        <a href="{{ route('brand.index') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('brand.index') ? 'bg-brand text-white' : '' }}">
                                            لیست برند
                                        </a>
                                    </li>
                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif


                <!-- ================================= -->
                <!-- مدل -->
                <!-- ================================= -->

                @php $showModelMenu = false; @endphp

                @can('checkPermission_title', 'افزودن مدل')
                    @php $showModelMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست مدل')
                    @php $showModelMenu = true; @endphp
                @endcan

                @php
                    $modelActive = Route::is('modell.create') ||
                        Route::is('modell.index');
                @endphp

                @if($showModelMenu)

                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                                            text-slate-200 hover:bg-white/10 transition-colors
                                                            {{ $modelActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $modelActive ? 'true' : 'false' }}">



                            <span class="flex-1 text-right font-medium">مدل</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <div class="dropdown-content {{ $modelActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'افزودن مدل')
                                    <li>
                                        <a href="{{ route('modell.create') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('modell.create') ? 'bg-brand text-white' : '' }}">
                                            افزودن مدل
                                        </a>
                                    </li>
                                @endcan

                                @can('checkPermission_title', 'لیست مدل')
                                    <li>
                                        <a href="{{ route('modell.index') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('modell.index') ? 'bg-brand text-white' : '' }}">
                                            لیست مدل
                                        </a>
                                    </li>
                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif


                <!-- ================================= -->
                <!-- تیپ -->
                <!-- ================================= -->

                @php $showTipMenu = false; @endphp

                @can('checkPermission_title', 'افزودن تیپ')
                    @php $showTipMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست تیپ')
                    @php $showTipMenu = true; @endphp
                @endcan

                @php
                    $tipActive = Route::is('tip.create') ||
                        Route::is('tip.index');
                @endphp

                @if($showTipMenu)

                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                                            text-slate-200 hover:bg-white/10 transition-colors
                                                            {{ $tipActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $tipActive ? 'true' : 'false' }}">



                            <span class="flex-1 text-right font-medium">تیپ</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <div class="dropdown-content {{ $tipActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'افزودن تیپ')
                                    <li>
                                        <a href="{{ route('tip.create') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('tip.create') ? 'bg-brand text-white' : '' }}">
                                            افزودن تیپ
                                        </a>
                                    </li>
                                @endcan

                                @can('checkPermission_title', 'لیست تیپ')
                                    <li>
                                        <a href="{{ route('tip.index') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('tip.index') ? 'bg-brand text-white' : '' }}">
                                            لیست تیپ
                                        </a>
                                    </li>
                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif


                <!-- ================================= -->
                <!-- مدل بدنه -->
                <!-- ================================= -->

                @php $showBodyTypeMenu = false; @endphp

                @can('checkPermission_title', 'مدل بدنه')
                    @php $showBodyTypeMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست بدنه')
                    @php $showBodyTypeMenu = true; @endphp
                @endcan

                @php
                    $bodyTypeActive = Route::is('car_body_type.create') ||
                        Route::is('car_body_type.index');
                @endphp

                @if($showBodyTypeMenu)

                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                                            text-slate-200 hover:bg-white/10 transition-colors
                                                            {{ $bodyTypeActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $bodyTypeActive ? 'true' : 'false' }}">



                            <span class="flex-1 text-right font-medium">مدل بدنه</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <div class="dropdown-content {{ $bodyTypeActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'مدل بدنه')
                                    <li>
                                        <a href="{{ route('car_body_type.create') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('car_body_type.create') ? 'bg-brand text-white' : '' }}">
                                            افزودن بدنه
                                        </a>
                                    </li>
                                @endcan

                                @can('checkPermission_title', 'لیست بدنه')
                                    <li>
                                        <a href="{{ route('car_body_type.index') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('car_body_type.index') ? 'bg-brand text-white' : '' }}">
                                            لیست بدنه
                                        </a>
                                    </li>
                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif


                <!-- ================================= -->
                <!-- کشور سازنده -->
                <!-- ================================= -->

                @php $showCountryMenu = false; @endphp

                @can('checkPermission_title', 'افزودن کشور تولید کننده')
                    @php $showCountryMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست کشور تولید کننده')
                    @php $showCountryMenu = true; @endphp
                @endcan

                @php
                    $countryActive = Route::is('country_of_manufacture.create') ||
                        Route::is('country_of_manufacture.index');
                @endphp

                @if($showCountryMenu)

                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                                            text-slate-200 hover:bg-white/10 transition-colors
                                                            {{ $countryActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $countryActive ? 'true' : 'false' }}">



                            <span class="flex-1 text-right font-medium">کشور سازنده</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <div class="dropdown-content {{ $countryActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'افزودن کشور تولید کننده')
                                    <li>
                                        <a href="{{ route('country_of_manufacture.create') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('country_of_manufacture.create') ? 'bg-brand text-white' : '' }}">
                                            افزودن کشور
                                        </a>
                                    </li>
                                @endcan

                                @can('checkPermission_title', 'لیست کشور تولید کننده')
                                    <li>
                                        <a href="{{ route('country_of_manufacture.index') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('country_of_manufacture.index') ? 'bg-brand text-white' : '' }}">
                                            لیست کشورها
                                        </a>
                                    </li>
                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif


                <!-- ================================= -->
                <!-- وضعیت بدنه -->
                <!-- ================================= -->

                @php $showBodyStatusMenu = false; @endphp

                @can('checkPermission_title', 'افزودن وضعیت بدنه')
                    @php $showBodyStatusMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست وضعیت بدنه')
                    @php $showBodyStatusMenu = true; @endphp
                @endcan

                @php
                    $bodyStatusActive = Route::is('body_status.create') ||
                        Route::is('body_status.index');
                @endphp

                @if($showBodyStatusMenu)

                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                                            text-slate-200 hover:bg-white/10 transition-colors
                                                            {{ $bodyStatusActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $bodyStatusActive ? 'true' : 'false' }}">



                            <span class="flex-1 text-right font-medium">وضعیت بدنه</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <div class="dropdown-content {{ $bodyStatusActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'افزودن وضعیت بدنه')
                                    <li>
                                        <a href="{{ route('body_status.create') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('body_status.create') ? 'bg-brand text-white' : '' }}">
                                            افزودن وضعیت
                                        </a>
                                    </li>
                                @endcan

                                @can('checkPermission_title', 'لیست وضعیت بدنه')
                                    <li>
                                        <a href="{{ route('body_status.index') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('body_status.index') ? 'bg-brand text-white' : '' }}">
                                            لیست وضعیت
                                        </a>
                                    </li>
                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif
             

              


                <!-- ================================= -->
                <!-- حجم موتور -->
                <!-- ================================= -->

                @php $showEngineMenu = false; @endphp

                @can('checkPermission_title', 'افزودن حجم موتور')
                    @php $showEngineMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست حجم موتور')
                    @php $showEngineMenu = true; @endphp
                @endcan

                @php
                    $engineActive = Route::is('engine_displacement.create') ||
                        Route::is('engine_displacement.index');
                @endphp

                @if($showEngineMenu)

                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                                            text-slate-200 hover:bg-white/10 transition-colors
                                                            {{ $engineActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $engineActive ? 'true' : 'false' }}">



                            <span class="flex-1 text-right font-medium">حجم موتور</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <div class="dropdown-content {{ $engineActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'افزودن حجم موتور')
                                    <li>
                                        <a href="{{ route('engine_displacement.create') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('engine_displacement.create') ? 'bg-brand text-white' : '' }}">
                                            افزودن حجم موتور
                                        </a>
                                    </li>
                                @endcan

                                @can('checkPermission_title', 'لیست حجم موتور')
                                    <li>
                                        <a href="{{ route('engine_displacement.index') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('engine_displacement.index') ? 'bg-brand text-white' : '' }}">
                                            لیست حجم موتور
                                        </a>
                                    </li>
                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif


                <!-- ================================= -->
                <!-- سال تولید -->
                <!-- ================================= -->

                @php $showYearMenu = false; @endphp

                @can('checkPermission_title', 'افزودن سال تولید')
                    @php $showYearMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست سال تولید')
                    @php $showYearMenu = true; @endphp
                @endcan

                @php
                    $yearActive = Route::is('year_of_manufacture.create') ||
                        Route::is('year_of_manufacture.index');
                @endphp

                @if($showYearMenu)

                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                                            text-slate-200 hover:bg-white/10 transition-colors
                                                            {{ $yearActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $yearActive ? 'true' : 'false' }}">



                            <span class="flex-1 text-right font-medium">سال تولید</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <div class="dropdown-content {{ $yearActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'افزودن سال تولید')
                                    <li>
                                        <a href="{{ route('year_of_manufacture.create') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('year_of_manufacture.create') ? 'bg-brand text-white' : '' }}">
                                            افزودن سال تولید
                                        </a>
                                    </li>
                                @endcan

                                @can('checkPermission_title', 'لیست سال تولید')
                                    <li>
                                        <a href="{{ route('year_of_manufacture.index') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('year_of_manufacture.index') ? 'bg-brand text-white' : '' }}">
                                            لیست سال تولید
                                        </a>
                                    </li>
                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif


                <!-- ================================= -->
                <!-- کمپانی -->
                <!-- ================================= -->

                @php $showCompanyMenu = false; @endphp

                @can('checkPermission_title', 'افزودن کمپانی')
                    @php $showCompanyMenu = true; @endphp
                @endcan

                @can('checkPermission_title', 'لیست کمپانی')
                    @php $showCompanyMenu = true; @endphp
                @endcan

                @php
                    $companyActive = Route::is('company.create') ||
                        Route::is('company.index');
                @endphp

                @if($showCompanyMenu)

                    <li class="sidebar-dropdown">

                        <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                                                            text-slate-200 hover:bg-white/10 transition-colors
                                                            {{ $companyActive ? 'bg-white/10' : '' }}"
                            aria-expanded="{{ $companyActive ? 'true' : 'false' }}">



                            <span class="flex-1 text-right font-medium">کمپانی</span>

                            <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <div class="dropdown-content {{ $companyActive ? 'is-open' : '' }}">

                            <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                                @can('checkPermission_title', 'افزودن کمپانی')
                                    <li>
                                        <a href="{{ route('company.create') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('company.create') ? 'bg-brand text-white' : '' }}">
                                            افزودن کمپانی
                                        </a>
                                    </li>
                                @endcan

                                @can('checkPermission_title', 'لیست کمپانی')
                                    <li>
                                        <a href="{{ route('company.index') }}"
                                            class="block rounded-lg px-3 py-2 transition-colors
                                                                                                        hover:bg-[#e5173f] hover:text-white
                                                                                                        {{ Route::is('company.index') ? 'bg-brand text-white' : '' }}">
                                            لیست کمپانی
                                        </a>
                                    </li>
                                @endcan

                            </ul>

                        </div>

                    </li>

                @endif


                <!-- ================================= -->
                <!-- آگهی -->
                <!-- ================================= -->

                @php
                    $noticeActive = Route::is('Notice.create') || Route::is('Notice.index');
                @endphp

                <li class="sidebar-dropdown">

                    <button type="button" class="dropdown-trigger w-full flex items-center gap-3 rounded-lg px-4 py-3
                            text-slate-200 hover:bg-white/10 transition-colors
                            {{ $noticeActive ? 'bg-white/10' : '' }}"
                        aria-expanded="{{ $noticeActive ? 'true' : 'false' }}">

                        <svg class="w-5 h-5 flex-none" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">

                            <path d="M3 11 12 3l9 8M5 10v10h14V10M10 20v-6h4v6" />

                        </svg>

                        <span class="flex-1 text-right font-medium">آگهی</span>

                        <svg class="dropdown-arrow w-4 h-4 flex-none transition-transform duration-300"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                            <path d="m6 9 6 6 6-6" />

                        </svg>

                    </button>


                    <div class="dropdown-content {{ $noticeActive ? 'is-open' : '' }}">

                        <ul class="mt-1 mr-6 space-y-1 border-r border-white/15 pr-3 text-sm text-slate-300">

                            <li>

                                <a href="{{ route('Notice.create') }}" class="block rounded-lg px-3 py-2 hover:bg-[#e5173f] hover:text-white
                                        {{ Route::is('Notice.create') ? 'bg-brand text-white' : '' }}">

                                    افزودن آگهی

                                </a>

                            </li>

                            <li>

                                <a href="{{ route('Notice.index') }}" class="block rounded-lg px-3 py-2 hover:bg-[#e5173f] hover:text-white
                                        {{ Route::is('Notice.index') ? 'bg-brand text-white' : '' }}">

                                    لیست آگهی

                                </a>

                            </li>

                        </ul>

                    </div>

                </li>

            </ul>


            <!-- خروج -->
            <ul class="mt-4 pt-4 border-t border-white/10">

                <li>

                    <a href="{{route("User.logOut", ["id" => Auth::user()->id])}}" class="flex items-center gap-3 h-12 px-4 rounded-xl text-sm font-semibold
                            text-white/75 hover:bg-white/10 hover:text-white transition-colors">

                        <svg class="w-5 h-5 flex-none" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">

                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />

                        </svg>

                        <span>خروج</span>

                    </a>

                </li>

            </ul>

        </nav>


        <!-- فوتر سایدبار -->
        <div class="relative flex-none m-4 h-36 rounded-2xl overflow-hidden
            bg-gradient-to-b from-navy-700 to-navy-800">

            <img src="{{ asset('assets/img/car.svg') }}" alt="" class="absolute inset-x-0 bottom-8 mx-auto w-[85%]">

            <p class="absolute inset-x-0 bottom-3 text-center text-xs text-white/85">

                kadilac همیشه در کنار شماست
                <span class="text-brand">♥</span>

            </p>

        </div>

    </aside>


    <!-- محتوای داشبورد -->
    <div class="lg:pr-72 min-h-screen w-full min-w-0 flex flex-col">

        @include('header')

        @yield('content2')

        <div class="px-3">
            @include('footer')
        </div>

    </div>


    <!-- جاوااسکریپت -->
    <script src="{{ asset('assets/js/layout.js') }}"></script>

    <script>

        // باز و بسته کردن Dropdownها
        document.addEventListener('DOMContentLoaded', function () {

            const dropdowns = document.querySelectorAll('.sidebar-dropdown');

            dropdowns.forEach(function (dropdown) {

                const trigger = dropdown.querySelector('.dropdown-trigger');
                const content = dropdown.querySelector('.dropdown-content');

                if (!trigger || !content) return;

                trigger.addEventListener('click', function () {

                    const isOpen = content.classList.contains('is-open');

                    // بستن تمام منوهای دیگر
                    dropdowns.forEach(function (otherDropdown) {

                        const otherContent = otherDropdown.querySelector('.dropdown-content');
                        const otherTrigger = otherDropdown.querySelector('.dropdown-trigger');

                        if (otherContent && otherTrigger) {

                            otherContent.classList.remove('is-open');

                            otherTrigger.setAttribute('aria-expanded', 'false');

                        }

                    });

                    // باز کردن منوی انتخاب شده
                    if (!isOpen) {

                        content.classList.add('is-open');

                        trigger.setAttribute('aria-expanded', 'true');

                    }

                });

            });

        });


        // فرم افزودن نقش
        (function () {

            const form = document.getElementById('roleForm');

            // اگر فرم در صفحه وجود نداشت، ادامه نده
            if (!form) return;

            const nameInput = document.getElementById('roleName');
            const permGroup = document.getElementById('permGroup');
            const checkAll = document.getElementById('checkAll');

            const items = [...form.querySelectorAll('.perm-item')];

            Form.live(form);

            /* انتخاب همه */
            function syncAll() {

                const n = items.filter((i) => i.checked).length;

                checkAll.checked = n === items.length;

                checkAll.indeterminate = n > 0 && n < items.length;

            }

            checkAll.addEventListener('change', () => {

                items.forEach((i) => (i.checked = checkAll.checked));

                permGroup.classList.remove('invalid');

            });

            items.forEach((i) => i.addEventListener('change', () => {

                syncAll();

                permGroup.classList.remove('invalid');

            }));


            form.addEventListener('submit', (e) => {

                e.preventDefault();

                const name = nameInput.value.trim();

                const perms = items.filter((i) => i.checked).map((i) => i.value);

                let ok = true;

                if (name.length < 2) {

                    Form.error(nameInput, 'نام نقش را وارد کنید');

                    ok = false;

                }

                if (!perms.length) {

                    permGroup.classList.add('invalid');

                    permGroup.querySelector('.field-error').textContent =
                        'حداقل یک دسترسی انتخاب کنید';

                    ok = false;

                }

                if (!ok) {

                    (nameInput.getAttribute('aria-invalid') ? nameInput : items[0]).focus();

                    return;

                }

                const saved = Store.get('motoro_roles', []);

                if (saved.includes(name)) {

                    Form.error(nameInput, 'نقشی با این نام قبلاً ثبت شده است');

                    nameInput.focus();

                    return;

                }

                saved.push(name);

                Store.set('motoro_roles', saved);

                toast(`نقش «${name}» ثبت شد و در فرم افزودن کاربر قابل انتخاب است`, 'success');

                form.reset();

            });


            form.addEventListener('reset', () => {

                Form.clearAll(form);

                permGroup.classList.remove('invalid');

                setTimeout(syncAll, 0);

            });

        })();

    </script>

</body>

</html>
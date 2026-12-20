@extends("dashbord")
@section("content2")
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50/30 to-slate-100 py-10 px-4">
        <div class="max-w-4xl mx-auto space-y-6">

            {{-- ===== Profile Header Card ===== --}}
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 overflow-hidden">
                
                {{-- Cover Banner --}}
                <div class="h-32 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 relative">
                    <div class="absolute inset-0 opacity-20"
                        style="background-image: radial-gradient(circle at 20% 50%, white 1px, transparent 1px), radial-gradient(circle at 80% 20%, white 1px, transparent 1px); background-size: 40px 40px;">
                    </div>
                </div>

                {{-- Avatar & Basic Info --}}
                <div class="px-6 md:px-8 pb-6">
                    <div class="flex flex-col md:flex-row md:items-end gap-4 -mt-16">
                        
                        {{-- Avatar --}}
                        <div class="relative">
                            <div class="w-28 h-28 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 
                                        flex items-center justify-center text-white font-bold text-4xl
                                        ring-4 ring-white shadow-xl">
                                {{ mb_substr(auth()->user()->name ?? 'U', 0, 1) }}
                            </div>
                            <button class="absolute -bottom-1 -left-1 w-8 h-8 rounded-full bg-white 
                                        flex items-center justify-center shadow-md
                                        hover:bg-indigo-50 transition">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Name & Email --}}
                        <div class="flex-1 md:pb-2">
                            <h1 class="text-2xl font-bold text-slate-800">
                                {{ auth()->user()->name ?? 'نام کاربر' }}
                                {{ auth()->user()->family ?? '' }}
                            </h1>
                            <p class="text-slate-500 text-sm mt-1 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                {{ auth()->user()->email ?? 'email@example.com' }}
                            </p>
                        </div>

                        {{-- Edit Button --}}
                        <a href="#"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                                bg-gradient-to-r from-indigo-600 to-purple-600
                                text-white font-semibold text-sm
                                shadow-lg shadow-indigo-300/50
                                hover:from-indigo-700 hover:to-purple-700
                                hover:-translate-y-0.5 active:translate-y-0
                                transition-all duration-200 self-start md:self-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                            ویرایش پروفایل
                        </a>
                    </div>
                </div>
            </div>

            {{-- ===== Stats Cards ===== --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                
                {{-- Stat 1 --}}
                <div class="bg-white rounded-2xl shadow-lg shadow-slate-200/50 p-5 
                            hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-800">نقش کاربر</p>
                            <p class="text-sm text-slate-500 mt-0.5">
                                
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Stat 2 --}}
                <div class="bg-white rounded-2xl shadow-lg shadow-slate-200/50 p-5 
                            hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-800">فعال</p>
                            <p class="text-sm text-slate-500 mt-0.5">وضعیت حساب</p>
                        </div>
                    </div>
                </div>

                {{-- Stat 3 --}}
                <div class="bg-white rounded-2xl shadow-lg shadow-slate-200/50 p-5 
                            hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-800">تاریخ عضویت</p>
                            <p class="text-sm text-slate-500 mt-0.5">
                                {{ auth()->user()->created_at?->format('Y/m/d') ?? '---' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== Personal Information ===== --}}
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 p-6 md:p-8">
                <div class="flex items-center gap-2 mb-6 pb-4 border-b border-slate-100">
                    <div class="w-1 h-6 rounded-full bg-gradient-to-b from-indigo-600 to-purple-600"></div>
                    <h2 class="text-lg font-bold text-slate-800">اطلاعات شخصی</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Name --}}
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 hover:bg-indigo-50/50 transition">
                        <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center shadow-sm shrink-0">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 font-medium">نام</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1">
                                {{ auth()->user()->name ?? '---' }}
                            </p>
                        </div>
                    </div>

                    {{-- Family --}}
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 hover:bg-indigo-50/50 transition">
                        <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center shadow-sm shrink-0">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 font-medium">نام خانوادگی</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1">
                                {{ auth()->user()->family ?? '---' }}
                            </p>
                        </div>
                    </div>

                    {{-- Phone Number --}}
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 hover:bg-indigo-50/50 transition">
                        <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center shadow-sm shrink-0">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 font-medium">شماره موبایل</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1" dir="ltr">
                                {{ auth()->user()->phoneNumber ?? '---' }}
                            </p>
                        </div>
                    </div>

                    {{-- National Code --}}
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 hover:bg-indigo-50/50 transition">
                        <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center shadow-sm shrink-0">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 font-medium">کد ملی</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1" dir="ltr">
                                {{ auth()->user()->nationalCode ?? '---' }}
                            </p>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 hover:bg-indigo-50/50 transition md:col-span-2">
                        <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center shadow-sm shrink-0">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 font-medium">ایمیل</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1" dir="ltr">
                                {{ auth()->user()->email ?? '---' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== Actions Section ===== --}}
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 p-6 md:p-8">
                <div class="flex items-center gap-2 mb-6 pb-4 border-b border-slate-100">
                    <div class="w-1 h-6 rounded-full bg-gradient-to-b from-indigo-600 to-purple-600"></div>
                    <h2 class="text-lg font-bold text-slate-800">عملیات</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    
                    {{-- Change Password --}}
                    <a href="#"
                    class="flex items-center gap-3 p-4 rounded-xl border-2 border-slate-200 
                            hover:border-indigo-400 hover:bg-indigo-50/50
                            transition-all duration-200 group">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center 
                                    group-hover:bg-indigo-600 transition">
                            <svg class="w-5 h-5 text-indigo-600 group-hover:text-white transition" 
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">تغییر رمز عبور</p>
                            <p class="text-xs text-slate-500 mt-0.5">رمز عبور خود را به‌روزرسانی کنید</p>
                        </div>
                    </a>

                    {{-- Logout --}}
                    <a href="{{ route('User.logOut', ['id' => auth()->user()->id]) }}"
                    class="flex items-center gap-3 p-4 rounded-xl border-2 border-slate-200 
                            hover:border-red-400 hover:bg-red-50/50
                            transition-all duration-200 group">
                        <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center 
                                    group-hover:bg-red-600 transition">
                            <svg class="w-5 h-5 text-red-600 group-hover:text-white transition" 
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">خروج از حساب</p>
                            <p class="text-xs text-slate-500 mt-0.5">از حساب کاربری خود خارج شوید</p>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
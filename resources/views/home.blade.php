@php
    use Illuminate\Support\Facades\Auth;
@endphp

<script src="{{ asset('assets/js/tailwind.js') }}"></script>

<div class="flex items-center gap-3 p-4 bg-white border-b border-slate-200 shadow-sm">

    @if (Auth::check())

        {{-- User Info --}}
        <div class="flex items-center gap-3 flex-1 min-w-0">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 
                        flex items-center justify-center text-white font-bold text-sm shadow-md shrink-0">
                {{ mb_substr(Auth::user()->name ?? 'U', 0, 1) }}
            </div>
            <div class="hidden sm:block min-w-0">
                <p class="text-sm font-semibold text-slate-800 truncate">
                    {{ Auth::user()->name ?? 'کاربر' }}
                </p>
                <p class="text-xs text-slate-500 truncate">
                    {{ Auth::user()->email ?? 'user@example.com' }}
                </p>
            </div>
        </div>

        {{-- Profile Button --}}
        <a href="{{ route('User.profile') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl 
                  bg-indigo-50 text-indigo-600 font-semibold text-sm
                  border border-indigo-200
                  hover:bg-indigo-100 hover:border-indigo-300
                  active:scale-95
                  transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="hidden sm:inline">پروفایل</span>
        </a>

        {{-- Logout Button --}}
        <a href="{{ route('User.logOut', ['id' => Auth::user()->id]) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl 
                  bg-red-50 text-red-600 font-semibold text-sm
                  border border-red-200
                  hover:bg-red-100 hover:border-red-300
                  active:scale-95
                  transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            <span class="hidden sm:inline">خروج</span>
        </a>

    @else

        {{-- Guest State --}}
        <div class="flex items-center gap-3 flex-1">
            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <p class="text-sm text-slate-500 hidden sm:block">وارد نشده‌اید</p>
        </div>

        {{-- Login Button --}}
        <a href="{{ route('User.loginPage') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl 
                  bg-gradient-to-r from-indigo-600 to-purple-600 
                  text-white font-semibold text-sm
                  shadow-md shadow-indigo-300/50
                  hover:from-indigo-700 hover:to-purple-700 
                  hover:shadow-indigo-400/60 hover:-translate-y-0.5
                  active:translate-y-0
                  transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            ورود
        </a>

        {{-- Signup Button --}}
        <a href="{{ route('User.signupPage') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl 
                  bg-white text-indigo-600 font-semibold text-sm
                  border-2 border-indigo-500
                  hover:bg-indigo-50 hover:border-indigo-600
                  active:scale-95
                  transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            ثبت‌نام
        </a>

    @endif

</div>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحه یافت نشد | 404</title>
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Vazirmatn', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4 overflow-hidden">

    <div class="relative w-full max-w-2xl text-center">

        {{-- Decorative Background Elements --}}
        <div class="absolute top-0 right-1/4 w-72 h-72 rounded-full bg-indigo-200/40 blur-3xl -z-10"></div>
        <div class="absolute bottom-0 left-1/4 w-72 h-72 rounded-full bg-purple-200/40 blur-3xl -z-10"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 rounded-full bg-pink-200/20 blur-3xl -z-10"></div>

        {{-- 404 Number --}}
        <div class="relative mb-6">
            <h1 class="text-[140px] md:text-[200px] font-black leading-none 
                       bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 
                       bg-clip-text text-transparent select-none">
                404
            </h1>
            {{-- Floating Icons --}}
            <div class="absolute top-4 right-8 md:right-20 text-indigo-400 animate-pulse">
                <svg class="w-8 h-8 md:w-12 md:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="absolute bottom-8 left-8 md:left-20 text-purple-400 animate-pulse" style="animation-delay: 0.5s;">
                <svg class="w-8 h-8 md:w-12 md:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Message --}}
        <div class="mb-8 space-y-3">
            <h2 class="text-2xl md:text-3xl font-bold text-slate-800">
                صفحه مورد نظر پیدا نشد!
            </h2>
            <p class="text-slate-500 text-sm md:text-base max-w-md mx-auto leading-relaxed">
                متأسفانه صفحه‌ای که به دنبال آن هستید وجود ندارد یا ممکن است
                <span class="font-semibold text-indigo-600">حذف</span> یا
                <span class="font-semibold text-indigo-600">جابجا</span> شده باشد.
            </p>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">

            {{-- Go Home --}}
            <a href="{{ url('/') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl
                      bg-gradient-to-r from-indigo-600 to-purple-600
                      text-white font-semibold text-sm
                      shadow-lg shadow-indigo-300/50
                      hover:from-indigo-700 hover:to-purple-700
                      hover:-translate-y-0.5 active:translate-y-0
                      transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                بازگشت به صفحه اصلی
            </a>

            {{-- Go Back --}}
            <button type="button" onclick="history.back()"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl
                           bg-white text-slate-700 font-semibold text-sm
                           border-2 border-slate-200
                           hover:bg-slate-50 hover:border-slate-300
                           active:scale-95
                           transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                بازگشت به صفحه قبل
            </button>
        </div>

        {{-- Helper Text --}}
        <p class="mt-8 text-xs text-slate-400">
            کد خطا: <span class="font-mono font-semibold text-slate-500">404</span>
            &nbsp;|&nbsp;
            اگر مشکل ادامه داشت، با پشتیبانی تماس بگیرید.
        </p>

    </div>

</body>
</html>
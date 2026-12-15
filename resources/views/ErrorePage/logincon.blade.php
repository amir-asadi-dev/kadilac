<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود</title>
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Vazirmatn', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-sm bg-white rounded-2xl shadow-xl shadow-slate-300/50 p-8">

        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 
                        flex items-center justify-center shadow-lg shadow-indigo-300/50">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-800">ورود</h1>
            <p class="text-sm text-slate-500 mt-1">به حساب کاربری خود وارد شوید</p>
        </div>

        {{-- Error --}}
        @if (session('error'))
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm text-center">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('User.login') }}" class="space-y-4">
            @csrf

            {{-- Phone --}}
            <div>
                <label for="phoneNumber" class="block text-sm font-semibold text-slate-700 mb-2">
                    شماره موبایل
                </label>
                <input type="tel" id="phoneNumber" name="phoneNumber" 
                       value="{{ old('phoneNumber') }}"
                       placeholder="09123456789" dir="ltr"
                       class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                              bg-slate-50 text-slate-800 placeholder-slate-400
                              focus:outline-none focus:border-indigo-500 focus:bg-white 
                              focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                    رمز عبور
                </label>
                <input type="password" id="password" name="password" 
                       placeholder="••••••••" dir="ltr"
                       class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                              bg-slate-50 text-slate-800 placeholder-slate-400
                              focus:outline-none focus:border-indigo-500 focus:bg-white 
                              focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full py-3 rounded-xl 
                           bg-gradient-to-r from-indigo-600 to-purple-600 
                           text-white font-semibold
                           shadow-lg shadow-indigo-300/50
                           hover:from-indigo-700 hover:to-purple-700 
                           hover:-translate-y-0.5 active:translate-y-0
                           transition-all duration-200">
                ورود
            </button>
        </form>

    </div>

</body>
</html>
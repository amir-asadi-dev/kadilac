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

    <div class="w-full max-w-xs bg-white rounded-2xl shadow-xl shadow-slate-300/50 p-6 text-center">

        {{-- آیکون --}}
        <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 
                    flex items-center justify-center shadow-lg shadow-indigo-300/50">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
        </div>

        {{-- متن --}}
        <h1 class="text-2xl font-bold text-slate-800 mb-2">لاگین کن</h1>
        <p class="text-sm text-slate-500 mb-6">برای دسترسی وارد حساب خود شوید</p>

        {{-- دکمه --}}
        <a href="{{ route('User.loginPage') }}"
           class="block w-full py-3 rounded-xl 
                  bg-gradient-to-r from-indigo-600 to-purple-600 
                  text-white font-semibold
                  shadow-lg shadow-indigo-300/50
                  hover:from-indigo-700 hover:to-purple-700 
                  hover:-translate-y-0.5 active:translate-y-0
                  transition-all duration-200">
            لاگین کن
        </a>

    </div>

</body>
</html>
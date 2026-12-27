<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ورود به حساب کاربری | کادیلاک</title>

    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>

    <style>
        * {
            font-family: 'Vazirmatn', sans-serif;
        }

        body {
            margin: 0;
        }

        .car-animation {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>

<body>

    <main
        class="min-h-screen min-h-[100svh] w-full bg-[#f7f8fc] flex items-center justify-center px-4 py-8 relative overflow-hidden">

        <!-- Background -->
        <div class="absolute -top-32 -right-32 w-80 h-80 bg-[#e4063c]/5 rounded-full blur-3xl"></div>

        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-[#e4063c]/5 rounded-full blur-3xl"></div>


        <!-- Main Card -->
        <div
            class="relative z-10 w-full max-w-md bg-white rounded-[28px] border border-slate-100 shadow-xl shadow-slate-200/60 p-6 sm:p-9">

            <!-- Logo -->
            <div class="flex justify-center mb-7">

                <a href="{{ url('/') }}" class="flex items-center gap-3">

                    <div
                        class="w-12 h-12 rounded-2xl bg-[#e4063c] flex items-center justify-center shadow-lg shadow-[#e4063c]/20">

                        <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M3 12h18M5 12l2-6h10l2 6M5 12l-2 5h18l-2-5M7 17v2m10-2v2" />
                            <circle cx="7" cy="15" r="1" />
                            <circle cx="17" cy="15" r="1" />
                        </svg>

                    </div>

                    <span class="text-2xl font-black text-[#172033]">
                        KADILAC
                    </span>

                </a>

            </div>


            <!-- Illustration -->
            <div class="flex justify-center mb-6">

                <div
                    class="car-animation relative w-24 h-24 rounded-full bg-[#e4063c]/10 flex items-center justify-center">

                    <svg class="w-12 h-12 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="1.6">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM5 20a7 7 0 0 1 14 0" />

                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 8v4m-2-2h4" />

                    </svg>

                    <span
                        class="absolute bottom-1 right-1 w-7 h-7 rounded-full bg-[#e4063c] border-4 border-white flex items-center justify-center">

                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                        </svg>

                    </span>

                </div>

            </div>


            <!-- Text -->
            <div class="text-center">

                <span
                    class="inline-flex items-center gap-2 bg-[#e4063c]/10 text-[#e4063c] text-xs font-bold px-4 py-2 rounded-full">

                    <span class="w-2 h-2 rounded-full bg-[#e4063c]"></span>

                    نیاز به ورود

                </span>

                <h1 class="text-2xl sm:text-3xl font-black text-[#172033] mt-5">
                    اول وارد حسابت شو!
                </h1>

                <p class="text-sm text-slate-500 leading-8 mt-4">
                    برای دسترسی به این بخش، ابتدا باید وارد حساب کاربری خودت بشی.
                    اگر هنوز حساب کاربری نداری، می‌تونی به‌راحتی ثبت‌نام کنی.
                </p>

            </div>


            <!-- Buttons -->
            <div class="flex flex-col gap-3 mt-8">

                <a href="{{ route('User.loginPage') }}"
                    class="w-full h-12 rounded-xl bg-[#e4063c] hover:bg-[#c90034] text-white font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-[#e4063c]/20 transition">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4m-4-4 4-4m0 0-4-4m4 4H3" />
                    </svg>

                    ورود به حساب کاربری

                </a>

            </div>


            <!-- Back Home -->
            <div class="text-center mt-7">

                <a href="{{ url('/') }}" class="text-xs font-bold text-slate-400 hover:text-[#e4063c] transition">

                    بازگشت به صفحه اصلی

                </a>

            </div>


            <!-- Footer -->
            <div class="mt-7 pt-5 border-t border-slate-100 text-center">

                <p class="text-[11px] text-slate-400">
                    کادیلاک | همراه شما در دنیای خودرو
                </p>

            </div>

        </div>

    </main>

</body>

</html>
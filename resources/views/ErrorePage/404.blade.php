<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>صفحه پیدا نشد | کادیلاک</title>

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

        .error-number {
            -webkit-text-stroke: 2px #e4063c;
            color: transparent;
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
                transform: translateY(-12px);
            }
        }
    </style>
</head>

<body>

    <main
        class="min-h-screen min-h-[100svh] w-full bg-[#f7f8fc] flex items-center justify-center px-5 py-10 overflow-hidden relative">

        <!-- Background Decorations -->
        <div class="absolute -top-32 -right-32 w-80 h-80 bg-[#e4063c]/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-[#e4063c]/5 rounded-full blur-3xl"></div>

        <div class="relative z-10 w-full max-w-2xl text-center">

            <!-- Logo -->
            <div class="flex justify-center mb-8">

                <a href="{{ url('/') }}" class="inline-flex items-center gap-3">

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


            <!-- Error Number -->
            <div class="relative">

                <h1
                    class="error-number text-[125px] sm:text-[180px] md:text-[220px] font-black leading-none tracking-widest">
                    404
                </h1>

                <!-- Car Illustration -->
                <div class="car-animation absolute inset-0 flex items-center justify-center">

                    <svg viewBox="0 0 220 100" class="w-44 sm:w-56 md:w-64 drop-shadow-xl">

                        <path
                            d="M35 65 L45 42 Q49 32 62 30 L143 30 Q154 31 163 44 L184 55 L193 65 L193 78 L25 78 L25 67 Z"
                            fill="#e4063c" />

                        <path d="M59 42 Q63 36 72 36 L102 36 L102 56 L49 56 Z" fill="#ffffff" opacity=".9" />

                        <path d="M109 36 L141 36 Q150 37 157 48 L164 56 L109 56 Z" fill="#ffffff" opacity=".9" />

                        <path d="M25 65 H195" stroke="#a9002d" stroke-width="3" />

                        <path d="M28 62 H42" stroke="#fff" stroke-width="4" stroke-linecap="round" />

                        <path d="M178 62 H190" stroke="#fff" stroke-width="4" stroke-linecap="round" />

                        <circle cx="60" cy="77" r="13" fill="#172033" />
                        <circle cx="60" cy="77" r="6" fill="#cbd5e1" />

                        <circle cx="158" cy="77" r="13" fill="#172033" />
                        <circle cx="158" cy="77" r="6" fill="#cbd5e1" />

                    </svg>

                </div>

            </div>


            <!-- Text -->
            <div class="mt-8">

                <span
                    class="inline-flex items-center gap-2 bg-[#e4063c]/10 text-[#e4063c] px-4 py-2 rounded-full text-xs font-bold">

                    <span class="w-2 h-2 rounded-full bg-[#e4063c]"></span>

                    خطای ۴۰۴

                </span>

                <h2 class="text-2xl sm:text-3xl font-black text-[#172033] mt-5">
                    اوه! این مسیر پیدا نشد
                </h2>

                <p class="text-sm sm:text-base text-slate-500 leading-8 mt-4 max-w-md mx-auto">
                    به نظر می‌رسه صفحه‌ای که دنبالش هستی وجود نداره،
                    حذف شده یا آدرسش تغییر کرده.
                </p>

            </div>


            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-9">

                <a href="{{ url('/') }}"
                    class="w-full sm:w-auto min-w-44 h-12 px-7 rounded-xl bg-[#e4063c] hover:bg-[#c90034] text-white font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-[#e4063c]/20 transition">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6" />
                    </svg>

                    بازگشت به صفحه اصلی

                </a>


                <button type="button" onclick="history.back()"
                    class="w-full sm:w-auto min-w-44 h-12 px-7 rounded-xl bg-white border border-slate-200 hover:border-[#e4063c] hover:text-[#e4063c] text-slate-600 font-bold text-sm flex items-center justify-center gap-2 transition">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M19 12H5m7 7l-7-7 7-7" />
                    </svg>

                    بازگشت به صفحه قبل

                </button>

            </div>


            <!-- Footer Text -->
            <div class="mt-14 pt-6 border-t border-slate-200">

                <p class="text-xs text-slate-400">
                    کادیلاک | همراه شما در دنیای خودرو
                </p>

            </div>

        </div>

    </main>

</body>

</html>
@extends("home")

@section("content")

    <!DOCTYPE html>
    <html lang="fa" dir="rtl">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>kadilak</title>

        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap"
            rel="stylesheet" />

        <link rel="stylesheet" href="style/style.css">
        <link rel="stylesheet" href="style/fontiran.css">
    </head>

    <body>
        <div class="w-11/12 mx-auto container mb-30 lg:mb-0">
            <!-- <header class="w-full flex flex-col items-end">
                <section class="w-11/12 flex items-center justify-between mt-8 max-lg:hidden">
                    <ul class="w-2/3 flex items-center justify-start gap-8 ">
                        <li class="font-semibold flex items-center gap-1 max-lg:text-sm">
                            <span class="">خودروها</span>
                            <svg class="size-4 text-gray-800 dark:text-black" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m19 9-7 7-7-7" />
                            </svg>
                        </li>
                        <li class="font-semibold flex items-center gap-1 max-lg:text-sm">
                            <span class="">لوازم جانبی</span>
                            <svg class="size-4 text-gray-800 dark:text-black" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m19 9-7 7-7-7" />
                            </svg>
                        </li>
                        <li class="font-semibold flex items-center gap-1 max-lg:text-sm">
                            <span class="">فروشندگان</span>
                            <svg class="size-4 text-gray-800 dark:text-black" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m19 9-7 7-7-7" />
                            </svg>
                        </li>
                        <li class="font-semibold flex items-center gap-1 max-lg:text-sm">
                            <span class="">مجله و راهنما</span>
                            <svg class="size-4 text-gray-800 dark:text-black" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m19 9-7 7-7-7" />
                            </svg>
                        </li>
                        <li class="font-semibold flex items-center gap-1 max-lg:text-sm">
                            <span class="">بیشتر</span>
                            <svg class="size-4 text-gray-800 dark:text-black" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m19 9-7 7-7-7" />
                            </svg>
                        </li>
                    </ul>
                    <a
                        class="flex items-center justify-center pt-2 pb-2 pr-3 pl-3 rounded-3xl bg-(--color-red-lithe) gap-2">
                        <svg class="size-4 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 12h14m-7 7V5" />
                        </svg>
                        <span class="text-white font-semibold text-sm max-lg:text-xs">ثبت آگهی رایگان</span>
                    </a>
                </section>
            </header> -->
            <main class="w-full flex flex-col items-start mt-8">
                <section class="flex gap-4 h-fit">
                    <!-- عکس بنر -->
                    <div class="w-8/10 max-h-fit flex justify-center items-center max-xl:w-full">
                        <img src="{{asset("assets/img/BMW Luxury Sedan_ Power and Prestige.png")}}" alt="عکس بنر" class="rounded-2xl h-full">
                    </div>
                    <!-- بخش جدیدترین آگهی -->
                    <div
                        class="bg-[#FBEFF3] w-2/10 min-h-full flex flex-col items-center justify-start rounded-2xl pr-6 pl-6 max-xl:hidden relative vooooo">
                        <a
                            class="flex items-center justify-start pt-2 pb-2 pr-3 pl-3 rounded-3xl bg-(--color-pink-dark) gap-2 mt-4 absolute left-2">
                            <span class="text-white font-semibold text-sm">جدید ترین آگهی</span>
                        </a>
                        <div class="malll hidden w-5 h-5 rounded-full bg-(--color-pink-dark) absolute top-2 left-2"></div>
                        <div class="flex items-center justify-center mt-30 p-0 max-lg:mt-12">
                            <img src="{{asset("assets/img/Modern Automotive Catalog Grid (2).png")}}" alt="اگهی بی ام وی" class="w-full">
                        </div>
                        <div class="flex flex-col items-center justify-center mt-12">
                            <span class="font-bold text-lg max-lg:text-sm 2xl:text-2xl">BMW 2025</span>
                            <div class="flex items-center justify-center gap-2 mt-2">
                                <span class="text-gray-400 font-semibold ">25,000کیلومتر</span>
                                <div class="bg-gray-400 h-4 w-[1.5px]"></div>
                                <span class="text-gray-400 font-semibold">تهران</span>
                            </div>
                            <span
                                class="text-(--color-red-lithe) font-extrabold text-lg max-lg:text-base mt-3 mb-20 2xl:text-2xl">4,200,000,000
                                تومان</span>
                        </div>
                        <a href="#"
                            class="flex items-center justify-end pt-2 pb-2 pr-3 pl-3 rounded-3xl bg-(--color-red-lithe) gap-2 mt-4 absolute right-2 bottom-12 gooool">
                            <svg class="w-6 h-6 max-lg:size-4 text-gray-800 dark:text-white" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 12H5m14 0-4 4m4-4-4-4" />
                            </svg>
                            <span class="text-white font-semibold max-lg:text-sm">مشاهده جزییات</span>
                        </a>
                        <div class="flex items-center justify-center gap-2 absolute bottom-2">
                            <div class="w-9 h-2 rounded-3xl bg-(--color-red-lithe)"></div>
                            <div class="w-5 h-2 rounded-3xl bg-slate-300"></div>
                            <div class="w-5 h-2 rounded-3xl bg-slate-300"></div>
                            <div class="w-5 h-2 rounded-3xl bg-slate-300"></div>
                        </div>
                    </div>
                </section>
                <!-- بخش بسته بندی -->
                <section
                    class="w-full flex overflow-x-auto overflow-y-hidden justify-between items-center mt-8 gap-3 scroll-style">
                    <a href="#"
                        class="flex flex-col justify-center items-center min-w-[200px] max-w-[200px] min-h-[110px] max-h-[130px] bg-[#F1EEF6] shadow-[0px,0px,1px,3px] rounded-2xl max-sm:min-w-[100px] max-sm:min-h-[70px] p-3">
                        <img src="{{asset("assets/img/Modern Automotive Catalog Grid (1).png")}}" class="min-w-9 min-h-6" alt="عکس سدان">
                        <span class="font-bold mt-3 max-sm:text-xs">سدان</span>
                    </a>
                    <a href="#"
                        class="flex flex-col justify-center items-center min-w-[200px] max-w-[200px] min-h-[110px] max-h-[130px] bg-[#F1EEF6] shadow-[0px,0px,1px,3px] rounded-2xl max-sm:min-w-[100px] max-sm:min-h-[70px] p-3">
                        <img src="{{asset("assets/img/Modern Automotive Catalog Grid (2).png")}}" class="min-w-9 min-h-6" alt="عکس کوپه">
                        <span class="font-bold mt-3 max-sm:text-xs">کوپه</span>
                    </a>
                    <a href="#"
                        class="flex flex-col justify-center items-center min-w-[200px] max-w-[200px] min-h-[110px] max-h-[130px] bg-[#F1EEF6] shadow-[0px,0px,1px,3px] rounded-2xl max-sm:min-w-[100px] max-sm:min-h-[70px] p-3">
                        <img src="{{asset("assets/img/Modern Automotive Catalog Grid (3).png")}}" class="min-w-9 min-h-6" alt="عکس هاچبک">
                        <span class="font-bold mt-3 max-sm:text-xs">هاچبک</span>
                    </a>
                    <a href="#"
                        class="flex flex-col justify-center items-center min-w-[200px] max-w-[200px] min-h-[110px] max-h-[130px] bg-[#F1EEF6] shadow-[0px,0px,1px,3px] rounded-2xl max-sm:min-w-[100px] max-sm:min-h-[70px] p-3">
                        <img src="{{asset("assets/img/Modern Automotive Catalog Grid (4).png")}}" class="min-w-9 min-h-6" alt="عکس شاسی بلند">
                        <span class="font-bold mt-3 max-sm:text-xs">شاسی بلند</span>
                    </a>
                    <a href="#"
                        class="flex flex-col justify-center items-center min-w-[200px] max-w-[200px] min-h-[110px] max-h-[130px] bg-[#F1EEF6] shadow-[0px,0px,1px,3px] rounded-2xl max-sm:min-w-[100px] max-sm:min-h-[70px] p-3">
                        <img src="{{asset("assets/img/Modern Automotive Catalog Grid (5).png")}}" class="min-w-9 min-h-6" alt="عکس پیکاپ">
                        <span class="font-bold mt-3 max-sm:text-xs">پیکاپ</span>
                    </a>
                    <a href="#"
                        class="flex flex-col justify-center items-center min-w-[200px] max-w-[200px] min-h-[110px] max-h-[130px] bg-[#F1EEF6] shadow-[0px,0px,1px,3px] rounded-2xl max-sm:min-w-[100px] max-sm:min-h-[70px] p-3">
                        <img src="{{asset("assets/img/Schwarzer Actros Sattelzug als PNG-Cutout.png")}}" class="min-w-12 min-h-9"
                            alt="عکس کامیون">
                        <span class="font-bold mt-3 max-sm:text-xs">کامیون</span>
                    </a>
                    <a href="#"
                        class="flex flex-col justify-center items-center min-w-[200px] max-w-[200px] min-h-[110px] max-h-[130px] bg-[#F1EEF6] shadow-[0px,0px,1px,3px] rounded-2xl max-sm:min-w-[100px] max-sm:min-h-[70px] p-3">
                        <img src="{{asset("assets/img/Modern SUVs on Transparent Background.png")}}" class="min-w-12 min-h-9"
                            alt="عکس کراس اور">
                        <span class="font-bold mt-3 max-sm:text-xs">کراس اور</span>
                    </a>
                    <a href="#"
                        class="flex flex-col justify-center items-center min-w-[200px] max-w-[200px] min-h-[110px] max-h-[130px] bg-[#F1EEF6] shadow-[0px,0px,1px,3px] rounded-2xl max-sm:min-w-[100px] max-sm:min-h-[70px] p-3">
                        <img src="{{asset("assets/img/Modern SUVs on Transparent Backgroیییund.png")}}" class="min-w-12 min-h-9" alt="عکس تانک">
                        <span class="font-bold mt-3 max-sm:text-xs">تانک</span>
                    </a>
                </section>
                <!-- جدید ترین اگهی خدرو -->
                <section class="w-full flex flex-col justify-between items-center mt-8 gap-1">
                    <div class="w-full flex justify-between items-center">
                        <h1 class="font-black text-2xl max-sm:text-sm">جدیدترین آگهی خودرو</h1>
                        <a class="flex justify-center items-end" href="#">
                            <span class="text-(--color-red-lithe) font-semibold text-sm max-sm:text-xs">مشاهده همه</span>
                            <svg class="size-5 max-sm:size-4 text-gray-800 dark:text-(--color-red-lithe)" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14M5 12l4-4m-4 4 4 4" />
                            </svg>
                        </a>
                    </div>
                    <!-- بخش کارت های خدرو -->
                    <div
                        class="w-full flex justify-between items-start mt-6 gap-4 sm:gap-5 lg:gap-6 overflow-x-auto overflow-y-hidden snap-x snap-mandatory scroll-style">
                        <div class="flex flex-col items-center justify-center w-[300px] max-sm:w-[220px] shrink-0 ">
                            <img src="{{asset("assets/img/images.png")}}"
                                class="rounded-t-2xl object-cover w-full h-[160px] max-sm:min-w-[200px]"
                                alt="عکس اگهی پارس">
                            <div
                                class="w-full pb-3 p-4 flex flex-col items-center justify-center bg-white shadow-lg card-car mb-10">
                                <span class="font-extrabold text-base sm:text-lg">Pars mr asdi 2023</span>
                                <div
                                    class="flex items-center justify-center gap-2 sm:gap-3 mt-3 flex-wrap text-xs sm:text-sm">
                                    <span class="text-gray-400">33.000 کیلومتر</span>
                                    <div class="w-[2px] h-5 bg-gray-400"></div>
                                    <span class="text-gray-400">عجب شیر</span>
                                </div>
                                <div class="w-full flex justify-around items-center mt-5">
                                    <div
                                        class="flex items-center justify-center p-2 border border-blue-800 rounded-full shadow-ttt shadow-blue-800">
                                        <svg class="w-6 h-6 text-gray-800 dark:text-blue-800" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                            viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-sm sm:text-base lg:text-lg font-extrabold text-(--color-red-lithe) whitespace-nowrap">200,000,000
                                        تومان</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center w-[300px] max-sm:w-[220px] shrink-0">
                            <img src="{{asset("assets/img/Screenshot 2026-12-08 124916.png")}}"
                                class="rounded-t-2xl object-cover w-full h-[160px] max-sm:min-w-[200px]"
                                alt="عکس اگهی دناپلاس">
                            <div
                                class="w-full pb-3 p-4 flex flex-col items-center justify-center bg-white shadow-lg card-car mb-10">
                                <span class="font-extrabold text-base sm:text-lg">dena pluse 2023</span>
                                <div
                                    class="flex items-center justify-center gap-2 sm:gap-3 mt-3 flex-wrap text-xs sm:text-sm">
                                    <span class="text-gray-400">30.000 کیلومتر</span>
                                    <div class="w-[2px] h-5 bg-gray-400"></div>
                                    <span class="text-gray-400">تهران</span>
                                </div>
                                <div class="w-full flex justify-around items-center mt-5">
                                    <div
                                        class="flex items-center justify-center p-2 border border-blue-800 rounded-full shadow-ttt shadow-blue-800">
                                        <svg class="w-6 h-6 text-gray-800 dark:text-blue-800" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                            viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-sm sm:text-base lg:text-lg font-extrabold text-(--color-red-lithe) whitespace-nowrap">100,000,000
                                        تومان</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center w-[300px] max-sm:w-[220px] shrink-0">
                            <img src="{{asset("assets/img/Screenshot 2026-12-08 125014.png")}}"
                                class="rounded-t-2xl object-cover w-full h-[160px] max-sm:min-w-[200px]"
                                alt="عکس اگهی کویک">
                            <div
                                class="w-full pb-3 p-4 flex flex-col items-center justify-center bg-white shadow-lg card-car mb-10">
                                <span class="font-extrabold text-base sm:text-lg">Pride mr montazami</span>
                                <div
                                    class="flex items-center justify-center gap-2 sm:gap-3 mt-3 flex-wrap text-xs sm:text-sm">
                                    <span class="text-gray-400">0 کیلومتر</span>
                                    <div class="w-[2px] h-5 bg-gray-400"></div>
                                    <span class="text-gray-400">عجب شیر</span>
                                </div>
                                <div class="w-full flex justify-around items-center mt-5">
                                    <div
                                        class="flex items-center justify-center p-2 border border-blue-800 rounded-full shadow-ttt shadow-blue-800">
                                        <svg class="w-6 h-6 text-gray-800 dark:text-blue-800" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                            viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-sm sm:text-base lg:text-lg font-extrabold text-(--color-red-lithe) whitespace-nowrap">2.000,000,000
                                        تومان</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center w-[300px] max-sm:w-[220px] shrink-0">
                            <img src="{{asset("assets/img/Screenshot 2026-12-08 125030.png")}}"
                                class="rounded-t-2xl object-cover w-full h-[160px] max-sm:min-w-[200px]"
                                alt="عکس اگهی کویک">
                            <div
                                class="w-full pb-3 p-4 flex flex-col items-center justify-center bg-white shadow-lg card-car mb-10">
                                <span class="font-extrabold text-base sm:text-lg">koik mr tech</span>
                                <div
                                    class="flex items-center justify-center gap-2 sm:gap-3 mt-3 flex-wrap text-xs sm:text-sm">
                                    <span class="text-gray-400">33.000 کیلومتر</span>
                                    <div class="w-[2px] h-5 bg-gray-400"></div>
                                    <span class="text-gray-400">بناب</span>
                                </div>
                                <div class="w-full flex justify-around items-center mt-5">
                                    <div
                                        class="flex items-center justify-center p-2 border border-blue-800 rounded-full shadow-ttt shadow-blue-800">
                                        <svg class="w-6 h-6 text-gray-800 dark:text-blue-800" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                            viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-sm sm:text-base lg:text-lg font-extrabold text-(--color-red-lithe) whitespace-nowrap">900,000,000
                                        تومان</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center w-[300px] max-sm:w-[220px] shrink-0">
                            <img src="{{asset("assets/img/Screenshot 2026-12-08 125030.png")}}"
                                class="rounded-t-2xl object-cover w-full h-[160px] max-sm:min-w-[200px]" alt="عکس اگهی">
                            <div
                                class="w-full pb-3 p-4 flex flex-col items-center justify-center bg-white shadow-lg card-car mb-10">
                                <span class="font-extrabold text-base sm:text-lg">koik mr tech</span>
                                <div
                                    class="flex items-center justify-center gap-2 sm:gap-3 mt-3 flex-wrap text-xs sm:text-sm">
                                    <span class="text-gray-400">33.000 کیلومتر</span>
                                    <div class="w-[2px] h-5 bg-gray-400"></div>
                                    <span class="text-gray-400">بناب</span>
                                </div>
                                <div class="w-full flex justify-around items-center mt-5">
                                    <div
                                        class="flex items-center justify-center p-2 border border-blue-800 rounded-full shadow-ttt shadow-blue-800">
                                        <svg class="w-6 h-6 text-gray-800 dark:text-blue-800" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                            viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-sm sm:text-base lg:text-lg font-extrabold text-(--color-red-lithe) whitespace-nowrap">900,000,000
                                        تومان</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="w-full flex flex-col justify-center items-center mt-4 gap-6">
                    <div class="w-full flex justify-between items-center">
                        <h1 class="font-black text-2xl max-sm:text-sm">محصولات پرفروش قطعات</h1>
                        <a class="flex justify-center items-end" href="#">
                            <span class="text-(--color-red-lithe) font-semibold text-sm max-sm:text-xs">مشاهده همه</span>
                            <svg class="size-5 max-sm:size-4 text-gray-800 dark:text-(--color-red-lithe)" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14M5 12l4-4m-4 4 4 4" />
                            </svg>
                        </a>
                    </div>
                    <!-- بخش کارت های قطعات -->
                    <div
                        class="w-full flex justify-between items-start mt-4 max-sm:mt-0 gap-6 overflow-x-auto scroll-style">
                        <div class="flex flex-col items-center justify-center">
                            <div
                                class="min-w-[200px] min-h-[200px] max-sm:min-w-[100px] max-sm:min-h-[140px] bg-white rounded-2xl relative shadow-xl flex flex-col items-center justify-center">
                                <div
                                    class="w-full h-9/12 bg-zinc-100 rounded-2xl absolute top-0 p-12 max-sm:p-4 flex items-center justify-center">
                                    <img src="{{asset("assets/img/Automotive Parts Product Grid.png")}}" alt="فنر ماشین">
                                </div>
                                <span class="font-extrabold text-lg absolute bottom-2 max-sm:bottom-1 max-sm:text-sm">فنر
                                    سیاه</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center">
                            <div
                                class="min-w-[200px] min-h-[200px] max-sm:min-w-[100px] max-sm:min-h-[140px] bg-white rounded-2xl relative shadow-xl flex flex-col items-center justify-center">
                                <div
                                    class="w-full h-9/12 bg-zinc-100 rounded-2xl absolute top-0 p-12 max-sm:p-4 max-sm:h-8/12 flex items-center justify-center">
                                    <img src="{{asset("assets/img/Automotive Parts Product Grid1.png")}}" alt="دیسک ترمز">
                                </div>
                                <span class="font-extrabold text-lg absolute bottom-2 max-sm:bottom-1 max-sm:text-sm">دیسک
                                    کمر</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center">
                            <div
                                class="min-w-[200px] min-h-[200px] max-sm:min-w-[100px] max-sm:min-h-[140px] bg-white rounded-2xl relative shadow-xl flex flex-col items-center justify-center">
                                <div
                                    class="w-full h-9/12 bg-zinc-100 rounded-2xl absolute top-0 p-12 max-sm:p-4 max-sm:h-8/12 flex items-center justify-center">
                                    <img src="{{asset("assets/img/Automotive Parts Product Grid2.png")}}" alt="باتری ماشین">
                                </div>
                                <span class="font-extrabold text-lg absolute bottom-2 max-sm:bottom-1 max-sm:text-sm">باتری
                                    خانودگی</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center">
                            <div
                                class="min-w-[200px] min-h-[200px] max-sm:min-w-[100px] max-sm:min-h-[140px] bg-white rounded-2xl relative shadow-xl flex flex-col items-center justify-center">
                                <div
                                    class="w-full h-9/12 bg-zinc-100 rounded-2xl absolute top-0 p-12 max-sm:p-4 max-sm:h-8/12 flex items-center justify-center">
                                    <img src="{{asset("assets/img/Automotive Parts Product Grid3.png")}}" alt="روغن ماشین">
                                </div>
                                <span class="font-extrabold text-lg absolute bottom-2 max-sm:bottom-1 max-sm:text-sm">روغن
                                    سرخ کردنی</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center">
                            <div
                                class="min-w-[200px] min-h-[200px] max-sm:min-w-[100px] max-sm:min-h-[140px] bg-white rounded-2xl relative shadow-xl flex flex-col items-center justify-center">
                                <div
                                    class="w-full h-9/12 bg-zinc-100 rounded-2xl absolute top-0 p-12 max-sm:p-4 max-sm:h-8/12 flex items-center justify-center">
                                    <img src="{{asset("assets/img/Automotive Parts Product Grid4.png")}}" alt="فیلتر">
                                </div>
                                <span class="font-extrabold text-lg absolute bottom-2 max-sm:bottom-1 max-sm:text-sm">فیلتر
                                    شکن</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center">
                            <div
                                class="min-w-[200px] min-h-[200px] max-sm:min-w-[100px] max-sm:min-h-[140px] bg-white rounded-2xl relative shadow-xl flex flex-col items-center justify-center">
                                <div
                                    class="w-full h-9/12 bg-zinc-100 rounded-2xl absolute top-0 p-12 max-sm:p-4 max-sm:h-8/12 flex items-center justify-center">
                                    <img src="{{asset("assets/img/Automotive Parts Product Grid5.png")}}" alt="تسمه">
                                </div>
                                <span class="font-extrabold text-lg absolute bottom-2 max-sm:bottom-1 max-sm:text-sm">کش
                                    لاستیکی</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center">
                            <div
                                class="min-w-[200px] min-h-[200px] max-sm:min-w-[100px] max-sm:min-h-[140px] bg-white rounded-2xl relative shadow-xl flex flex-col items-center justify-center">
                                <div
                                    class="w-full h-9/12 bg-zinc-100 rounded-2xl absolute top-0 p-12 max-sm:p-4 max-sm:h-8/12">
                                    <img src="{{asset("assets/img/Detailed Turbocharger Assembly.png")}}" alt="قطعات موتور">
                                </div>
                                <span
                                    class="font-extrabold text-lg absolute bottom-2 max-sm:bottom-1 max-sm:text-sm">توربو</span>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
            <footer class="hidden">
                <section class="flex justify-center items-center fixed z-[999]">
                    <div class="relative max-w-[520px] min-h-[70px] max-h-[70px] mx-auto bg-red-600">
                        <div class="relative h-full rounded-3xl">
                        </div>
                    </div>
                </section>
            </footer>
        </div>
        <script src="js/tailwind.js"></script>
    </body>

    </html>

@endsection
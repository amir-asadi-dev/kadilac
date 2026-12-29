@extends("dashbord")
@section("content2")
  <!doctype html>
  <html lang="fa" dir="rtl">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>موتورو | ثبت درخواست خرید خودرو</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vazirmatn@33.0.3/Vazirmatn-Variable-font-face.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.13"></script> -->
    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <!-- تنها CSS سفارشی پروژه: رنگ برند و فونت -->

    <style>
      /* ثابت نگه داشتن ارتفاع محتوای تمام مراحل */
      #wizard>div:not(#actions) {
        height: min(445px, 55vh);
        overflow-y: auto;
        overflow-x: hidden;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: #e4063c #f1f1f1;
        padding: 12px;
      }

      /* ظاهر اسکرول در مرورگرهای کروم و اج */
      #wizard>div:not(#actions)::-webkit-scrollbar {
        width: 6px;
      }

      #wizard>div:not(#actions)::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 20px;
      }

      #wizard>div:not(#actions)::-webkit-scrollbar-thumb {
        background: #e4063c;
        border-radius: 20px;
      }

      #wizard>div:not(#actions)::-webkit-scrollbar-thumb:hover {
        background: #b90030;
      }

      /* ثابت ماندن جای دکمه‌های قبل و بعد */
      #wizard #actions {
        position: relative;
        flex-shrink: 0;
        min-height: 75px;
        background: white;
      }



      /* اسکرول افقی مراحل */
      #panel {
        display: flex;
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        justify-content: flex-start;
        flex-wrap: nowrap;
        direction: rtl;
        scroll-behavior: smooth;
        scrollbar-width: thin;
        scrollbar-color: #e4063c #f1f1f1;
        -webkit-overflow-scrolling: touch;
      }

      /* جلوگیری از جمع شدن مراحل */
      #panel>div {
        flex-shrink: 0;
      }

      /* اندازه ثابت خطوط بین مراحل */
      #panel>div[id^="line-"] {
        flex: 0 0 32px;
      }

      /* جلوگیری از شکستن متن مراحل */
      #panel>div[id^="step-"] {
        flex: 0 0 auto;
        white-space: nowrap;
      }

      /* اسکرول‌بار */
      #panel::-webkit-scrollbar {
        height: 5px;
      }

      #panel::-webkit-scrollbar-thumb {
        background: #e4063c;
        border-radius: 20px;
      }

      #panel::-webkit-scrollbar-track {
        background: #f1f1f1;
      }
    </style>

    <style type="text/tailwindcss">
        
/* =========================================
   MOTORO - MODERN WIZARD DESIGN V2
   No Header / No Footer

:root {
    --red: #e4063c;
    --red-light: #fff0f4;
    --dark: #171923;
    --gray: #9295a3;
    --bg: #f4f5f9;
    --border: #eaebf0;
}

html, body {
    min-height: 100%;
    background: var(--bg) !important;
    font-family: Tahoma, Arial, sans-serif !important;
    color: var(--dark) !important;
}

/* حذف هدر و بنر */

header,
section[aria-label="معرفی"],
footer {
    display: none !important;
}

/* صفحه اصلی */

main {
    min-height: 100vh !important;
    padding: 55px 16px 70px !important;
    background:
        radial-gradient(circle at 90% 5%, #ffe6ec 0, transparent 250px),
        var(--bg) !important;
}

main > div {
    max-width: 850px !important;
    padding: 0 !important;
    margin: auto !important;
}

/* کارت اصلی */

main > div > div {
    padding: 35px !important;
    border: 1px solid #ececf1 !important;
    border-radius: 24px !important;
    background: #fff !important;
    box-shadow: 0 15px 55px rgba(20,25,40,.07) !important;
}

/* عنوان فرم */

main > div > div::before {
    content: "ثبت آگهی خودرو";
    display: block;
    font-size: 27px;
    font-weight: 900;
    color: var(--dark);
    margin-bottom: 10px;
    text-align: right;
}

main > div > div::after {
    content: "در چند مرحله ساده مشخصات خودروی خود را وارد کنید.";
    display: block;
    color: var(--gray);
    font-size: 13px;
    margin-bottom: 30px;
}

/* پنهان کردن Stepper قدیمی */

#stepper {
    display: none !important;
}

/* نوار مراحل */

#panel {
    display: flex !important;
    justify-content: flex-start !important;
    align-items: center !important;
    gap: 7px !important;
    padding: 14px !important;
    margin-bottom: 28px !important;
    background: #f8f8fb !important;
    border: 1px solid var(--border) !important;
    border-radius: 15px !important;
    box-shadow: none !important;
    scrollbar-width: none !important;
}

#panel::-webkit-scrollbar {
    display: none !important;
}

#panel > div[id^="step-"],
#panel > div#step-type {
    display: flex !important;
    flex: 0 0 auto !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 11px 15px !important;
    min-height: 38px !important;
    border-radius: 9px !important;
    border: 1px solid #e9e9ef !important;
    background: white !important;
    color: #999ba8 !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    white-space: nowrap !important;
}

#panel > div[id^="step-"] > div,
#panel > div#step-type > div {
    display: none !important;
}

#panel > div[id^="step-"] span,
#panel > div#step-type span {
    color: inherit !important;
    font-size: inherit !important;
}

#panel > div[id^="step-"].text-red-500,
#panel > div#step-type.text-red-500 {
    background: var(--red) !important;
    color: white !important;
    border-color: var(--red) !important;
    box-shadow: 0 4px 12px #e4063c25 !important;
}

#panel > div[id^="line-"],
#panel > div#line-t {
    flex: 0 0 12px !important;
    width: 12px !important;
    height: 3px !important;
    margin: auto 0 !important;
    border-radius: 10px !important;
    background: #dedfe6 !important;
}

#panel > div[id^="line-"].bg-\[\#0b0d1a\],
#panel > div#line-t.bg-\[\#0b0d1a\] {
    background: var(--red) !important;
}

/* فرم */

#wizard {
    display: flex !important;
    flex-direction: column !important;
    gap: 0 !important;
    margin-top: 0 !important;
}

#wizard > div:not(#actions) {
    height: min(490px, 60vh) !important;
    min-height: 270px !important;
    padding: 10px 4px 20px !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    background: white !important;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    scrollbar-width: thin !important;
    scrollbar-color: #efb8c5 transparent !important;
}

#wizard h3,
#wizard h4 {
    font-size: 16px !important;
    font-weight: 900 !important;
    color: var(--dark) !important;
    margin-bottom: 15px !important;
}

#wizard label {
    color: #292b36 !important;
    font-size: 13px !important;
}

/* کارت انتخاب برند */

#form_1 .brand-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 12px !important;
}

#form_1 .brand-grid .brand-item {
    min-height: 105px !important;
    padding: 12px 5px !important;
    border: 1px solid var(--border) !important;
    border-radius: 14px !important;
    background: white !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: center !important;
    align-items: center !important;
    transition: .2s ease !important;
}

#form_1 .brand-grid .brand-item img {
    width: 48px !important;
    height: 48px !important;
    object-fit: contain !important;
}

#form_1 .brand-grid .brand-item:hover {
    border-color: #f2a4b6 !important;
    background: #fff8fa !important;
    transform: translateY(-3px);
}

#form_1 .brand-grid .brand-item:has(input:checked) {
    border: 2px solid var(--red) !important;
    background: var(--red-light) !important;
    color: var(--red) !important;
}

#form_1 .brand-list {
    display: flex !important;
    flex-direction: column !important;
    gap: 8px !important;
}

#form_1 .brand-list .brand-item {
    min-height: 60px !important;
    padding: 8px 14px !important;
    border: 1px solid var(--border) !important;
    border-radius: 12px !important;
    background: white !important;
}

#form_1 .brand-list .brand-item img {
    width: 42px !important;
    height: 42px !important;
    object-fit: contain !important;
}

/* کارت های انتخاب */

#form_2 label,
#form_3 label,
#form_4 label,
#form_6 label,
#form_type label {
    min-height: 62px !important;
    padding: 16px 18px !important;
    margin-bottom: 10px !important;
    border: 1px solid var(--border) !important;
    border-radius: 13px !important;
    background: #fff !important;
    box-shadow: 0 2px 8px rgba(0,0,0,.025) !important;
    transition: .2s ease !important;
}

#form_2 label:hover,
#form_3 label:hover,
#form_4 label:hover,
#form_6 label:hover,
#form_type label:hover {
    border-color: #f2a4b6 !important;
    background: #fff8fa !important;
}

#form_2 label:has(input:checked),
#form_3 label:has(input:checked),
#form_4 label:has(input:checked),
#form_6 label:has(input:checked),
#form_type label:has(input:checked) {
    border: 1.5px solid var(--red) !important;
    background: var(--red-light) !important;
    color: var(--red) !important;
}

/* فیلدها */

#wizard input[type="radio"] {
    accent-color: var(--red) !important;
}

#wizard input[type="text"],
#wizard input[type="search"],
#wizard select,
#wizard textarea {
    width: 100%;
    min-height: 49px;
    padding: 13px 15px !important;
    border: 1px solid var(--border) !important;
    border-radius: 11px !important;
    background: #f8f8fa !important;
    color: #252631 !important;
    font-size: 13px !important;
    outline: none !important;
    transition: .2s ease !important;
}

#wizard input:focus,
#wizard select:focus,
#wizard textarea:focus {
    border-color: var(--red) !important;
    background: white !important;
    box-shadow: 0 0 0 3px #e4063c12 !important;
}

#wizard textarea {
    min-height: 145px !important;
    line-height: 2 !important;
}

/* آپلود */

#form_9 label {
    border: 2px dashed #dedfe7 !important;
    border-radius: 16px !important;
    background: #fafafd !important;
    transition: .2s ease !important;
}

#form_9 label:hover {
    border-color: var(--red) !important;
    background: var(--red-light) !important;
}

/* دکمه های پایین */

#wizard #actions {
    position: sticky !important;
    bottom: 0 !important;
    z-index: 10 !important;
    min-height: 80px !important;
    margin: 15px -35px -35px !important;
    padding: 16px 35px !important;
    border-top: 1px solid var(--border) !important;
    border-radius: 0 0 24px 24px !important;
    background: rgba(255,255,255,.97) !important;
    box-shadow: 0 -5px 20px rgba(0,0,0,.03) !important;
}

#wizard #nextText {
    min-width: 185px !important;
    min-height: 49px !important;
    border: none !important;
    border-radius: 12px !important;
    background: var(--red) !important;
    color: white !important;
    font-size: 14px !important;
    font-weight: 900 !important;
    box-shadow: 0 5px 15px #e4063c25 !important;
    transition: .2s ease !important;
}

#wizard #nextText:hover {
    background: #c90034 !important;
    transform: translateY(-2px);
}

#wizard #back {
    min-height: 47px !important;
    padding: 12px 24px !important;
    border: 1px solid var(--border) !important;
    border-radius: 12px !important;
    background: #f6f6f8 !important;
    color: var(--dark) !important;
}

/* موبایل */

@media(max-width: 768px) {

    main {
        padding: 20px 10px 45px !important;
    }

    main > div > div {
        padding: 18px !important;
        border-radius: 17px !important;
    }

    main > div > div::before {
        font-size: 22px;
    }

    main > div > div::after {
        font-size: 11px;
        margin-bottom: 22px;
    }

    #panel {
        padding: 10px !important;
        margin-bottom: 20px !important;
    }

    #panel > div[id^="step-"],
    #panel > div#step-type {
        min-height: 34px !important;
        padding: 9px 11px !important;
        font-size: 10px !important;
    }

    #wizard > div:not(#actions) {
        height: min(480px, 58vh) !important;
        min-height: 250px !important;
    }

    #form_1 .brand-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 8px !important;
    }

    #form_1 .brand-grid .brand-item {
        min-height: 90px !important;
    }

    #form_1 .brand-grid .brand-item img {
        width: 38px !important;
        height: 38px !important;
    }

    #wizard #actions {
        margin: 12px -18px -18px !important;
        padding: 14px 18px !important;
        border-radius: 0 0 17px 17px !important;
    }

    #wizard #nextText {
        min-width: 140px !important;
        font-size: 12px !important;
    }

    #wizard #back {
        padding: 10px 15px !important;
    }
}

      @theme {
        --color-brand: #e4063c;
        --color-ink: #0d101c;
        --font-sans: "Vazirmatn", Tahoma, sans-serif;
      }
    </style>

    <style id="visual-style-only">
      /* بازطراحی ظاهری فرم؛ بدون تغییر ساختار، بک‌اند یا JavaScript */
      :root {
        --form-purple: #e4063c;
        --form-purple-soft: #ffe9ee;
        --form-lime: #e4063c;
        --form-text: #0d101c;
        --form-muted: #9295a3;
        --form-border: #e7e7eb;
      }

      html,
      body {
        min-height: 100%;
        background: #fff !important;
        color: var(--form-text) !important;
        font-family: Tahoma, Arial, sans-serif !important;
      }

      body {
        background: #fff !important;
      }

      header,
      section[aria-label="معرفی"] {
        display: none !important;
      }

      main {
        min-height: 100vh !important;
        padding: 18px 0 0 !important;
        background: #fff !important;
      }

      main>div {
        max-width: 580px !important;
        padding: 0 16px !important;
      }

      main>div>div {
        padding: 0 0 88px !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: #fff !important;
        box-shadow: none !important;
        ring: none !important;
      }

      main>div>div::before {
        content: "ثبت آگهی خودرو";
        display: block;
        margin: 0 0 34px;
        color: #111;
        text-align: center;
        font-size: 29px;
        line-height: 1.5;
        font-weight: 800;
      }

      #stepper {
        display: none !important;
      }

      #panel {
        justify-content: flex-start !important;
        gap: 7px !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 0 24px !important;
        padding: 7px 2px 13px !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: #fff !important;
        box-shadow: none !important;
        scrollbar-width: none !important;
      }

      #panel::-webkit-scrollbar {
        display: none !important;
      }

      #panel>div[id^="step-"] {
        flex: 0 0 auto !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-height: 34px !important;
        padding: 0 13px !important;
        border-radius: 9px !important;
        background: #f1f2f7 !important;
        color: #9999a5 !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        white-space: nowrap !important;
        transition: .2s ease !important;
      }

      #panel>div[id^="step-"]>div {
        display: none !important;
      }

      #panel>div[id^="step-"] span {
        display: block !important;
        color: inherit !important;
        font-size: inherit !important;
      }

      #panel>div[id^="step-"].text-red-500 {
        background: var(--form-purple) !important;
        color: #fff !important;
      }

      #panel>div[id^="line-"] {
        flex: 0 0 12px !important;
        width: 12px !important;
        height: 2px !important;
        margin: auto 0 !important;
        border-radius: 99px !important;
        background: #e6e8ef !important;
      }

      #panel>div[id^="line-"].bg-\[\#0b0d1a\] {
        background: var(--form-purple) !important;
      }

      #wizard {
        display: flex !important;
        flex-direction: column !important;
        margin-top: 0 !important;
        gap: 0 !important;
      }

      #wizard>div:not(#actions) {
        height: min(510px, 62vh) !important;
        min-height: 260px !important;
        padding: 0 1px 12px !important;
        overflow-y: auto !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: #fff !important;
        box-shadow: none !important;
        scrollbar-width: thin !important;
        scrollbar-color: #f0c2cc transparent !important;
      }

      #wizard>div:not(#actions)::-webkit-scrollbar {
        width: 4px !important;
      }

      #wizard>div:not(#actions)::-webkit-scrollbar-thumb {
        background: #f0c2cc !important;
        border-radius: 20px !important;
      }

      #wizard label {
        color: #25232b !important;
        font-size: 14px !important;
      }

      #form_1 label,
      #form_2 label,
      #form_3 label,
      #form_4 label,
      #form_6 label {
        min-height: 48px !important;
        padding: 12px 15px !important;
        border: 0 !important;
        border-bottom: 1px solid #ededf0 !important;
        border-radius: 0 !important;
        background: #fff !important;
        box-shadow: none !important;
      }

      #form_1 label:hover,
      #form_2 label:hover,
      #form_3 label:hover,
      #form_4 label:hover,
      #form_6 label:hover {
        background: #fff7f9 !important;
      }

      #form_1 label:has(input:checked),
      #form_2 label:has(input:checked),
      #form_3 label:has(input:checked),
      #form_4 label:has(input:checked),
      #form_6 label:has(input:checked) {
        border-color: #ffd6de !important;
        background: var(--form-purple-soft) !important;
        color: var(--form-purple) !important;
      }

      #wizard input[type="radio"] {
        accent-color: var(--form-purple) !important;
      }

      #wizard select,
      #wizard textarea,
      #wizard input[type="text"] {
        border: 1px solid var(--form-border) !important;
        border-radius: 10px !important;
        background: #f5f4f8 !important;
        color: #292733 !important;
        box-shadow: none !important;
      }

      #wizard select:focus,
      #wizard textarea:focus,
      #wizard input[type="text"]:focus {
        border-color: var(--form-purple) !important;
        background: #fff !important;
        outline: none !important;
        box-shadow: 0 0 0 3px #e4063c17 !important;
      }

      #wizard textarea {
        min-height: 130px !important;
      }

      #wizard #actions {
        position: sticky !important;
        bottom: 0 !important;
        z-index: 10 !important;
        min-height: 78px !important;
        margin: 8px -16px 0 !important;
        padding: 14px 16px !important;
        border: 0 !important;
        border-top: 1px solid #f0f0f2 !important;
        background: rgba(255, 255, 255, .97) !important;
        box-shadow: 0 -8px 24px rgba(20, 20, 30, .035) !important;
      }

      #wizard #nextText {
        min-width: 190px !important;
        min-height: 48px !important;
        border: 0 !important;
        border-radius: 13px !important;
        background: var(--form-lime) !important;
        color: #fff !important;
        font-size: 14px !important;
        font-weight: 800 !important;
        box-shadow: none !important;
      }

      #wizard #nextText:hover {
        filter: brightness(.96) !important;
        transform: translateY(-1px) !important;
      }

      #wizard #back {
        min-height: 46px !important;
        padding: 12px 20px !important;
        border: 0 !important;
        border-radius: 12px !important;
        background: #f4f3f7 !important;
        color: #24212b !important;
        box-shadow: none !important;
      }

      @media (max-width: 640px) {
        main {
          padding-top: 14px !important;
        }

        main>div {
          padding: 0 12px !important;
        }

        main>div>div::before {
          margin-bottom: 25px;
          font-size: 25px;
        }

        #panel {
          margin-bottom: 17px !important;
        }

        #panel>div[id^="step-"] {
          min-height: 32px !important;
          padding: 0 11px !important;
          font-size: 11px !important;
        }

        #wizard>div:not(#actions) {
          height: min(500px, 60vh) !important;
        }

        #wizard #actions {
          margin-right: -12px !important;
          margin-left: -12px !important;
        }

        #wizard #nextText {
          min-width: 155px !important;
        }
      }
    </style>

  </head>

  <body class="bg-[#f4f5f9] font-sans text-ink antialiased selection:bg-brand/20">

    <!-- هدر -->
    <header class="relative z-20">
      <svg class="absolute inset-x-0 top-0 h-[118px] w-full max-lg:hidden" viewBox="0 0 1024 118"
        preserveAspectRatio="none" aria-hidden="true">
        <path fill="#0b0d1a" d="M0 0H1024V118H0Z" />
        <path fill="#e4063c" d="M996 70h28L1000 118h-56Z" />
        <path fill="#f7f8fc" d="M0 0H1024V72L905 104Q850 118 790 118L0 113Z" />
      </svg>

      <div class="relative mx-auto max-w-5xl px-4 lg:h-[118px] lg:px-9">
        <div class="flex flex-wrap items-center justify-between gap-3 py-3 lg:pt-5 lg:pb-0">
          <a href="#" class="text-2xl font-black italic tracking-tight transition-transform duration-300 hover:scale-105"
            dir="ltr" aria-label="Motoro"><span class="text-brand">M</span>OTORO</a>

          <label
            class="order-last flex h-10 w-full items-center gap-3 rounded-full bg-white px-5 shadow-sm ring-1 ring-slate-200 focus-within:ring-brand md:order-none md:w-[510px] ">
            <svg class="size-5 shrink-0 text-slate-500" fill="none" stroke="currentColor" stroke-width="2"
              viewBox="0 0 24 24">
              <circle cx="11" cy="11" r="7" />
              <path d="m20 20-4-4" />
            </svg>
            <input type="search" placeholder="جستجو در بین خودروها، قطعات لوازم جانبی..."
              class="w-full bg-transparent text-xs outline-none placeholder:text-slate-400">
          </label>

          <div class="flex items-center gap-4 md:gap-8" dir="ltr">
            <img src="{{asset('/assets/img/avatar.jpg')}}" alt="حساب کاربری"
              class="size-9 rounded-full object-cover ring-2 ring-white shadow-md transition-transform duration-300 hover:scale-110">
            <button aria-label="علاقه‌مندی‌ها" class="cursor-pointer transition-colors duration-300 hover:text-brand">
              <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path
                  d="M12 20S3 14.5 3 8.5C3 5.5 5.2 4 7.5 4c2 0 3.500 1.200 4.500 2.700C13 5.200 14.500 4 16.500 4 18.800 4 21 5.500 21 8.500 21 14.500 12 20 12 20Z" />
              </svg>
            </button>
            <button aria-label="سبد خرید" class="relative cursor-pointer transition-colors duration-300 hover:text-brand">
              <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path d="M2 3h3l2.500 12h11l2.500-8H6" />
                <circle cx="9" cy="20" r="1.500" />
                <circle cx="17" cy="20" r="1.500" />
              </svg>
              <span
                class="absolute -top-2 -right-2 grid size-4 place-items-center rounded-full bg-brand text-[10px] text-white">۰</span>
            </button>
          </div>
        </div>

        <nav id="nav" class="flex flex-wrap justify-center gap-x-8 gap-y-2 pb-3 text-[13px] font-bold lg:mt-4"></nav>
      </div>
    </header>

    <!-- هیرو -->
    <section class="relative -z-0 h-64 overflow-hidden bg-[#0b0d1a] md:h-[330px] lg:-mt-px lg:h-[284px]"
      aria-label="معرفی">
      <div class="relative mx-auto h-full max-w-5xl">
        <img src="{{asset('/assets/img/hero.jpg')}}" alt="سدان مشکی"
          class="absolute top-0 right-0 h-full w-full object-cover object-right mask-l-from-75% md:w-auto lg:h-full">
        <div class="absolute inset-0 bg-linear-to-t from-[#0b0d1a]/70 to-transparent md:hidden"></div>
        <div class="absolute bottom-6 left-5 text-white md:top-[90px] md:bottom-auto md:left-16">
          <h1 class="text-2xl font-black md:text-4xl">ثبت درخواست خرید خودرو</h1>
          <span class="mt-3 block h-[3px] w-16 bg-brand"></span>
          <p class="mt-4 text-base text-slate-300 md:text-xl">سریع، آسان و مطمئن</p>
        </div>
      </div>
    </section>

    <!-- فرم چندمرحله‌ای -->
    <main class="relative bg-linear-to-b from-[#0b0d1a] via-[#f7f8fc] via-[130px] to-[#f7f8fc] pb-16">
      <div class="relative mx-auto max-w-[1400px] px-3 md:px-7">
        <div
          class="rounded-3xl bg-white px-4 py-6 shadow-xl shadow-slate-300/50 ring-1 ring-slate-200/70 md:px-7 md:py-7">
          <ol id="stepper" class="flex items-start justify-between gap-1 overflow-x-auto px-1 pb-2 md:px-12"></ol>

          <div id="panel"
            class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200/80 flex items-center justify-center gap-2 md:gap-3">
            <div id="step-1" class="flex flex-col items-center justify-center font-bold text-[14px] text-red-500">
              <div class="w-10 h-10 rounded-full bg-red-500 shadow-lg shadow-red-500/25 ring-4 ring-red-100"></div>
              <span>انتخاب خودرو</span>
            </div>
            <div id="line-1" class="w-8 h-1.5 bg-gray-300 rounded-full md:w-10"></div>
            <div id="step-2" class="flex flex-col items-center justify-center font-bold text-[14px] ">
              <div
                class="w-10 h-10 rounded-full border-2 border-slate-200 bg-white shadow-sm transition-all duration-300">
              </div>
              <span>انتخاب مدل خودرد</span>
            </div>
            <div id="line-2" class="w-8 h-1.5 bg-gray-300 rounded-full md:w-10"></div>
            <div id="step-3" class="flex flex-col items-center justify-center font-bold">
              <div
                class="w-10 h-10 rounded-full border-2 border-slate-200 bg-white shadow-sm transition-all duration-300">
              </div>
              <span>سال ساخت</span>
            </div>
            <div id="line-3" class="w-8 h-1.5 bg-gray-300 rounded-full md:w-10"></div>
            <div id="step-4" class="flex flex-col items-center justify-center font-bold">
              <div
                class="w-10 h-10 rounded-full border-2 border-slate-200 bg-white shadow-sm transition-all duration-300">
              </div>
              <span>کارکرد</span>
            </div>
            <div id="line-4" class="w-8 h-1.5 bg-gray-300 rounded-full md:w-10"></div>
            <div id="step-5" class="flex flex-col items-center justify-center font-bold">
              <div
                class="w-10 h-10 rounded-full border-2 border-slate-200 bg-white shadow-sm transition-all duration-300">
              </div>
              <span>وضعیت بدنه</span>
            </div>
            <div id="line-5" class="w-8 h-1.5 bg-gray-300 rounded-full md:w-10"></div>
            <div id="step-6" class="flex flex-col items-center justify-center font-bold">
              <div
                class="w-10 h-10 rounded-full border-2 border-slate-200 bg-white shadow-sm transition-all duration-300">
              </div>
              <span>قیمت</span>
            </div>
            <div id="line-6" class="w-8 h-1.5 bg-gray-300 rounded-full md:w-10"></div>
            <div id="step-7" class="flex flex-col items-center justify-center font-bold">
              <div
                class="w-10 h-10 rounded-full border-2 border-slate-200 bg-white shadow-sm transition-all duration-300">
              </div>
              <span>شهر</span>
            </div>
            <div id="line-7" class="w-8 h-1.5 bg-gray-300 rounded-full md:w-10"></div>
            <div id="step-8" class="flex flex-col items-center justify-center font-bold">
              <div
                class="w-10 h-10 rounded-full border-2 border-slate-200 bg-white shadow-sm transition-all duration-300">
              </div>
              <span>توضیحات</span>
            </div>

            <div id="line-8" class="w-8 h-1.5 bg-gray-300 rounded-full md:w-10"></div>
            <div id="step-9" class="flex flex-col items-center justify-center font-bold">
              <div
                class="w-10 h-10 rounded-full border-2 border-slate-200 bg-white shadow-sm transition-all duration-300">
              </div>
              <span>تصاویر و ویدیو</span>
            </div>
          </div>
          <form id="wizard" action="{{route('Notice.store')}}" method="post" class="mt-6" enctype='multipart/form-data'>
            @csrf
            <div id="form_5" class="hidden flex flex-col gap-5 rounded-2xl border border-slate-100 bg-white p-4 md:p-6">
              <div class="flex flex-col gap-2">
                <label for="" class="text-sm font-bold text-slate-700">رنگ بدنه</label>
                <select name="car_color"
                  class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition duration-300 hover:border-slate-300 focus:border-brand focus:bg-white focus:ring-4 focus:ring-brand/10 cursor-pointer">
                 <option value="1">سبز</option>
                 @foreach($car_colors as $color)
                  @foreach($body_status as $status)
                    @if($status->body_status)
                      <option value="{{$status->body_status}}">{{$status->body_status}}</option>
                    @endif
                  @foreach($car_colors as $color)
                    <option value="{{$color->color}}">{{$color->color}}</option>
                  @endforeach
                </select>
              </div>
              <div class="flex flex-col gap-2">
                <label for="" class="text-sm font-bold text-slate-700">رنگ داخل</label>
                <select name="inside_color"
                  class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition duration-300 hover:border-slate-300 focus:border-brand focus:bg-white focus:ring-4 focus:ring-brand/10 cursor-pointer">
                  <option value="1">سبز</option>
                  @foreach($body_status as $color_car)
                    @if($color_car->color_car)
                      <option value="{{$color_car->color_car}}">{{$color_car->color_car}}</option>
                    @endif
                  @foreach($car_colors as $color)
                    <option value="{{$color->color}}">{{$color->color}}</option>
                  @endforeach
                </select>

              </div>
              <div class="flex flex-col gap-2">
                <label for="" class="text-sm font-bold text-slate-700">وضعیت بدنه</label>
                <select name="body"
                  class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition duration-300 hover:border-slate-300 focus:border-brand focus:bg-white focus:ring-4 focus:ring-brand/10 cursor-pointer">
                  
                  <option value="1">سبز</option>
                  @foreach($body_status as $interior_car)
                    @if($interior_car->interior_car)
                      <option value="{{$interior_car->interior_car}}">{{$interior_car->interior_car}}</option>
                    @endif  
                  @foreach($body_status as $body)
                    <option value="{{$body->title}}">{{$body->title}}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div id="form_7"
              class="grid grid-cols-1 md:grid-cols-2 gap-5 hidden rounded-2xl border border-slate-100 bg-white p-4 md:p-6">
              <div>
                <label class="block text-sm font-medium mb-2">استان <span class="text-red-500">*</span></label>
                <div class="relative">
                  <select name="province" id="province"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 appearance-none outline-none transition duration-300 hover:border-slate-300 focus:border-brand focus:bg-white focus:ring-4 focus:ring-brand/10 cursor-pointer">
                    <option value="1">سبز</option>
                    @foreach ($provinces as $province)
                      <option value="{{ $province->id }}">
                        {{ $province->title }}
                      </option>
                    @endforeach
                  </select>
                  <div class="absolute left-3 top-3.5 pointer-events-none text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                      stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </div>
                </div>
              </div>
              <div>
                <label class="block text-sm font-medium mb-2">شهر <span class="text-red-500">*</span></label>
                <div class="relative">
                  <select name="city" id="city"
                    class="w-full bg-gray-100 border-none rounded-lg p-3 appearance-none focus:ring-2 focus:ring-(--bg-dark-green) focus:ring-(--bg-dark-green) outline-none cursor-pointer">
                    <option disabled>یک شهر انتخاب کنید</option>
                    @foreach ($cities as $city)
                      <option value="{{ $city->id }}">
                        {{ $city->title }}
                      </option>
                    @endforeach
                  </select>
                  <div class="absolute left-3 top-3.5 pointer-events-none text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                      stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </div>
                </div>
              </div>
            </div>


            <div id="form_1" class="w-full flex flex-col gap-3 ">
              @php
                // برندهای معروف (ترتیب نمایش همین ترتیب است)
                $popularNames = ['بی‌ام‌و', 'فولکس', 'تویوتا', 'هیوندای', 'پژو', 'دنا', 'بنز', 'تارا', 'کی‌ام‌سی', 'هیوندا', 'بی‌ام‌و', 'پژو'];
                $clean = fn($t) => str_replace(['ي', 'ك', ' ', "\u{200C}", '-'], ['ی', 'ک', '', '', ''], trim($t));
                $keys = array_map($clean, $popularNames);
                $all = collect($brnads);
                $popular = $all->filter(fn($b) => in_array($clean($b->title), $keys))
                  ->sortBy(fn($b) => array_search($clean($b->title), $keys));
                $others = $all->reject(fn($b) => in_array($clean($b->title), $keys))->sortBy('title');
              @endphp

              <h3 class="text-base font-bold">برند خودرو را انتخاب کنید</h3>
              <input type="search" id="brandSearch" placeholder="جستجوی برند ..." autocomplete="off"
                class="w-full shrink-0 rounded-xl bg-slate-100 px-4 py-3 text-sm font-medium outline-none focus:ring-2 focus:ring-brand/30">

              <div class="brand-grid">
                @foreach($popular as $brand)
                  <label class="brand-item">
                    <input type="radio" name="brand" class="check sr-only" value="{{$brand->id}}">
                    @if($brand->img_path)<img src="{{ asset('storage/brand/' . $brand->img_path) }}" alt="">@endif
                    <span>{{$brand->title}}</span>
                  </label>
                @endforeach
              </div>

              <h4 class="text-sm font-bold">همه برندها <small class="font-normal text-slate-400">(براساس الفبا)</small>
              </h4>
              <div class="brand-list">
                @foreach($others as $brand)
                  <label class="brand-item">
                    <input type="radio" name="brand" class="check sr-only" value="{{$brand->id}}">
                    @if($brand->logo)<img src="{{ asset('storage/' . $brand->logo) }}" alt="">@endif
                    <span>{{$brand->title}}</span>
                    <b aria-hidden="true">‹</b>
                  </label>
                @endforeach
              </div>
              <p id="brandEmpty" class="hidden text-center text-sm text-slate-400">برندی پیدا نشد</p>

              <style>
                #form_1 .brand-grid {
                  display: grid;
                  grid-template-columns: repeat(4, minmax(0, 1fr));
                  gap: 8px;
                  flex-shrink: 0;
                }

                #form_1 .brand-list {
                  display: flex;
                  flex-direction: column;
                  flex-shrink: 0;
                }

                #form_1 .brand-item {
                  display: flex;
                  align-items: center;
                  gap: 10px;
                  cursor: pointer;
                }

                #form_1 .brand-item img {
                  width: 80px;
                  height: 80px;
                  object-fit: contain;
                }

                #form_1 .brand-grid .brand-item {
                  flex-direction: column;
                  justify-content: center;
                  gap: 4px;
                  min-height: 74px !important;
                  padding: 8px 4px !important;
                  border: 1px solid #e2e4ec !important;
                  border-radius: 10px !important;
                  text-align: center;
                  font-size: 12px !important;
                }

                #form_1 .brand-list b {
                  margin-inline-start: auto;
                }

                #form_1 .brand-grid .brand-item:has(input:checked) {
                  border-color: #e4063c !important;
                }

                #form_1 .brand-item[hidden] {
                  display: none !important;
                }
              </style>
            </div>
            <div id="actions"
              class=" mt-7 flex items-center justify-between gap-3 border-t border-slate-100 pt-5 px-1 md:px-3">
              <div id="back"
                class="relative cursor-pointer select-none items-center gap-4 rounded-full border border-slate-300 bg-white px-7 py-3 text-xs font-bold text-slate-700 shadow-sm transition-all duration-300 hover:border-slate-500 hover:bg-slate-50 hover:shadow-md hidden">
                <span id="backText">قبل</span><span aria-hidden="true">←</span>
              </div>
              <button type="button" id="nextText" onclick="stepp1()" type="submit"
                class="relative flex min-w-40 select-none cursor-pointer items-center justify-center gap-6 rounded-full bg-brand px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand/25 transition-all duration-300 hover:-translate-y-0.5 hover:brightness-110 hover:shadow-xl active:translate-y-0">
                <span></span>بعد<span aria-hidden="true">←</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </main>
    <script>


                #form_1 .brand-list b {
                  margin-inline-start: auto;
                }

                #form_1 .brand-grid .brand-item:has(input:checked) {
                  border-color: #e4063c !important;
                }

                #form_1 .brand-item[hidden] {
                  display: none !important;
                }
              </style>
            </div>
            <div id="actions"
              class=" mt-7 flex items-center justify-between gap-3 border-t border-slate-100 pt-5 px-1 md:px-3">
              <div id="back"
                class="relative cursor-pointer select-none items-center gap-4 rounded-full border border-slate-300 bg-white px-7 py-3 text-xs font-bold text-slate-700 shadow-sm transition-all duration-300 hover:border-slate-500 hover:bg-slate-50 hover:shadow-md hidden">
                <span id="backText">قبل</span><span aria-hidden="true">←</span>
              </div>
              <button type="button" id="nextText" onclick="stepp1()" type="submit"
                class="relative flex min-w-40 select-none cursor-pointer items-center justify-center gap-6 rounded-full bg-brand px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand/25 transition-all duration-300 hover:-translate-y-0.5 hover:brightness-110 hover:shadow-xl active:translate-y-0">
                <span></span>بعد<span aria-hidden="true">←</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </main>
    <script>

      const province = document.getElementById('province');
      const city = document.getElementById('city');
      const form7 = document.getElementById('form_7');
      let form5 = document.getElementById('form_5')
      let panel = document.getElementById('panel')
      let step1 = document.getElementById('step-1')
      let step2 = document.getElementById('step-2')
      let step3 = document.getElementById('step-3')
      let step4 = document.getElementById('step-4')
      let step5 = document.getElementById('step-5')
      let step6 = document.getElementById('step-6')
      let step7 = document.getElementById('step-7')
      let step8 = document.getElementById('step-8')
      let step9 = document.getElementById('step-9')
      let line1 = document.getElementById('line-1')
      let line2 = document.getElementById('line-2')
      let line3 = document.getElementById('line-3')
      let line4 = document.getElementById('line-4')
      let line5 = document.getElementById('line-5')
      let line6 = document.getElementById('line-6')
      let line7 = document.getElementById('line-7')
      let line8 = document.getElementById('line-8')
      let backText = document.getElementById('backText')
      let nextText = document.getElementById('nextText')
      let back = document.getElementById('back')

      // جلوگیری از کلیک پشت سر هم روی دکمه‌های قبل و بعد
      let stepButtonsLocked = false;

      // انیمیشن لودینگ؛ مستقل از کلاس‌های Tailwind
      if (!document.getElementById('step-button-loader-style')) {
        const loaderStyle = document.createElement('style');
        loaderStyle.id = 'step-button-loader-style';
        loaderStyle.textContent = `
          @keyframes stepButtonSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
          }
        `;
        document.head.appendChild(loaderStyle);
      }

      function lockStepButtons() {
        if (stepButtonsLocked) return false;

        stepButtonsLocked = true;

        [back, nextText].forEach((button) => {
          if (!button) return;

          button.style.pointerEvents = 'none';
          button.style.opacity = '0.55';
          button.style.cursor = 'wait';
          button.setAttribute('aria-disabled', 'true');

          if (getComputedStyle(button).position === 'static') {
            button.style.position = 'relative';
          }

          const loader = document.createElement('span');
          loader.className = 'step-button-loader';
          loader.setAttribute('aria-hidden', 'true');
          loader.style.cssText = `
            position: absolute;
            width: 21px;
            height: 21px;
            left: 50%;
            top: 50%;
            margin-left: -10.5px;
            margin-top: -10.5px;
            border: 3px solid currentColor;
            border-top-color: transparent;
            border-radius: 50%;
            animation: stepButtonSpin 0.7s linear infinite;
            z-index: 20;
            pointer-events: none;
          `;
          button.appendChild(loader);
        });

        setTimeout(() => {
          [back, nextText].forEach((button) => {
            if (!button) return;

            button.style.pointerEvents = '';
            button.style.opacity = '';
            button.style.cursor = '';
            button.removeAttribute('aria-disabled');

            const loader = button.querySelector('.step-button-loader');
            if (loader) loader.remove();
          });

          stepButtonsLocked = false;
        }, 1500);

        return true;
      }

      [back, nextText].forEach((button) => {
        if (!button) return;

        button.addEventListener('click', (event) => {
          if (stepButtonsLocked) {
            event.preventDefault();
            event.stopImmediatePropagation();
            return;
          }

          lockStepButtons();
        }, true);
      });

      let input_check = document.querySelectorAll('.check')
      let wizard = document.getElementById('wizard')
      let form1 = document.getElementById('form_1')
      let data_value = null
      let id = null
      let id1 = null
      let divform2
      let divform3

      let api = "{{ url('/api') }}/"
      // let url = "{{ url('/') }}/"
      // let storage = "{{ asset('storage/') }}/"

      province.addEventListener('change', () => {
        $.ajax({
          url: api + 'cities',
          type: 'POST',
          dataType: 'json',

          data: {
            provinceId: province.value
          },

          success(response) {
            city.innerHTML = '<option value="">یک شهر انتخاب کنید</option>';

            (Array.isArray(response) ? response : []).forEach((cityModel) => {
              const option = document.createElement('option');
              option.value = cityModel.id;
              option.textContent = cityModel.title;
              city.append(option);
            });
          },

          error() {
            console.error('دریافت فهرست شهرها انجام نشد.');
          }
        });
      });


      function stepp1(value = null) {
        input_check.forEach(element => {
          // console.log(element.value)
          if (element.checked) {
            id = element.value
          }
        });
        if (id != null) {
          let icon_next = nextText.innerHTML
          let icon_back = backText.innerHTML
          nextText.disabled = true
          nextText.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-blue-500 rounded-full animate-spin"></div>`
          backText.disabled = true
          backText.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-blue-500 rounded-full animate-spin"></div>`
          divform2 = document.createElement('div')
          divform2.setAttribute('id', 'form_2')
          divform2.classList = `w-full flex flex-col items-center   rounded-[10px] p-2 gap-3`
          // console.log(divform2)
          $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
          })
          $.ajax({
            url: "{{route('Notice.brnad_model')}}",
            type: "post",
            dataType: "json",
            data: {
              'id': id
            },
            success: function (data) {
              nextText.disabled = false
              nextText.innerHTML = icon_next
              backText.disabled = false
              backText.innerHTML = icon_back
              // console.log(data)
              if (value == null) {
                form1.classList.add('hidden')
                data.forEach(el => {
                  // console.log(el.title)
                  divform2.innerHTML += `
                        <label class = "w-full flex gap-3 items-center border border-slate-200 bg-white rounded-xl p-4 justify-between shadow-sm transition-all duration-300 hover:border-brand/50 hover:bg-rose-50/30 hover:shadow-md cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-rose-50">
                        <div class = "flex flex-wrap gap-2 items-center text-sm font-bold text-slate-700">
                        <input type = "radio" name = "model" class = "check1 accent-[#e4063c] size-4 cursor-pointer" value = "${el.id}">
                        <span>${el.title}</span>
                        </div>
                        <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--! Font Awesome Pro 6.5.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z"/></svg>
                        </label>
                        `
                });
                wizard.prepend(divform2)
              }
            }
          })
        } else {
          // alert("برند خود را انتخاب کنید")
          // return
        }
        back.classList.toggle('hidden')
        back.classList.toggle('flex')
        line1.classList.toggle('bg-gray-300')
        line1.classList.toggle('bg-[#0b0d1a]')
        step2.children[0].classList.toggle('bg-white')
        step2.children[0].classList.toggle('bg-red-500')
        step2.classList.toggle('text-red-500')
        back.setAttribute('onclick', "stepp1('yes')")
        nextText.removeAttribute('onclick')
        if (value == null) {
          nextText.setAttribute('onclick', 'stepp2()')
        } else {
          let form2 = document.getElementById('form_2')
          nextText.setAttribute('onclick', 'stepp1()')
          form1.classList.remove('hidden')
          form2.classList.add('hidden')
        }
      }






      function stepp2(value = null) {
        let form2 = document.getElementById('form_2')
        let input_check1 = document.querySelectorAll('.check1')
        console.log(input_check1)

        input_check1.forEach(element1 => {
          console.log(element1.value)
          if (element1.checked) {
            id1 = element1.value
          }
        });
        if (id1 != null) {
          divform3 = document.createElement('div')
          divform3.setAttribute('id', 'form_3')
          divform3.classList = `w-full flex flex-col items-center  rounded-[10px] p-2 gap-3`
          let icon_next = nextText.innerHTML
          let icon_back = backText.innerHTML
          nextText.disabled = true
          nextText.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-blue-500 rounded-full animate-spin"></div>`
          backText.disabled = true
          backText.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-blue-500 rounded-full animate-spin"></div>`
          $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
          })
          $.ajax({
            url: "{{route('Notice.year_model')}}",
            type: "post",
            dataType: "json",
            data: {
              'id': id1
            },
            success: function (data) {

              nextText.disabled = false
              nextText.innerHTML = icon_next
              backText.disabled = false
              backText.innerHTML = icon_back
              if (value == null) {
                form2.classList.add('hidden')
                data.forEach(el => {
                  divform3.innerHTML += `
                        <label class = "w-full flex gap-3 items-center border border-slate-200 bg-white rounded-xl p-4 justify-between shadow-sm transition-all duration-300 hover:border-brand/50 hover:bg-rose-50/30 hover:shadow-md cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-rose-50">
                        <div class = "flex flex-wrap gap-2 items-center text-sm font-bold text-slate-700">
                        <input type = "radio" name = "year" class = "check2 accent-[#e4063c] size-4 cursor-pointer" value = "${el.year}">
                        <span>${el.year}</span>
                        </div>
                        <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--! Font Awesome Pro 6.5.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z"/></svg>
                        </label>
                        `
                });
                wizard.prepend(divform3)
              }
            }
          })
        }
        line2.classList.toggle('bg-gray-300')
        line2.classList.toggle('bg-[#0b0d1a]')
        step3.children[0].classList.toggle('bg-white')
        step3.children[0].classList.toggle('bg-red-500')
        step3.classList.toggle('text-red-500')
        if (value == null) {
          back.setAttribute('onclick', 'stepp2(back)')
          nextText.setAttribute('onclick', 'stepp3()')
        } else {
          let form3 = document.getElementById('form_3')
          back.setAttribute('onclick', 'stepp1(back)')
          nextText.setAttribute('onclick', 'stepp2()')
          form2.classList.remove('hidden')
          form3.classList.add('hidden')
        }
      }

      function stepp3(value = null) {
        let form3 = document.getElementById('form_3')
        line3.classList.toggle('bg-gray-300')
        line3.classList.toggle('bg-[#0b0d1a]')
        step4.children[0].classList.toggle('bg-white')
        step4.children[0].classList.toggle('bg-red-500')
        step4.classList.toggle('text-red-500')

        if (value == null) {
          let icon_next = nextText.innerHTML
          let icon_back = backText.innerHTML
          nextText.disabled = true
          nextText.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-blue-500 rounded-full animate-spin"></div>`
          backText.disabled = true
          backText.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-blue-500 rounded-full animate-spin"></div>`
          form3.classList.add('hidden')
          divform4 = document.createElement('div')
          divform4.setAttribute('id', 'form_4')
          divform4.classList = `w-full flex flex-col items-center  rounded-[10px] p-2 gap-3`
          divform4.innerHTML = `
            <label class = "w-full flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 transition-all duration-300 hover:border-brand/50 has-[:checked]:border-brand has-[:checked]:bg-rose-50">
              <input onclick = "usage('call_usage')" type = "radio" class = "check4" name = "use_car" value = "صفر">
              <span>صفر</span>
            </label>
            <div id = "usagee" class = "w-full flex flex-col items-center gap-3">
            <label class = "w-full flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 transition-all duration-300 hover:border-brand/50 has-[:checked]:border-brand has-[:checked]:bg-rose-50">
            <input onclick = "usage()" type = "radio" class = "check4" name = "use_car">
            <span>کارکرد</span>
            </label>
            </div>
            `
          nextText.disabled = false
          nextText.innerHTML = icon_next
          backText.disabled = false
          backText.innerHTML = icon_back
          wizard.prepend(divform4)
          back.setAttribute('onclick', 'stepp3(back)')
          nextText.setAttribute('onclick', 'stepp4()')
        } else {
          let form4 = document.getElementById('form_4')
          form3.classList.remove('hidden')
          form4.classList.add('hidden')
          back.setAttribute('onclick', 'stepp2(back)')
          nextText.setAttribute('onclick', 'stepp3()')
        }

      }
      function stepp4(value = null) {
        let form4 = document.getElementById('form_4')
        line4.classList.toggle('bg-gray-300')
        line4.classList.toggle('bg-[#0b0d1a]')
        step5.children[0].classList.toggle('bg-white')
        step5.children[0].classList.toggle('bg-red-500')
        step5.classList.toggle('text-red-500')

        if (value == null) {
          form4.classList.add('hidden')
          form5.classList.remove('hidden')
          let icon_next = nextText.innerHTML
          let icon_back = backText.innerHTML
          nextText.disabled = true
          nextText.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-blue-500 rounded-full animate-spin"></div>`
          backText.disabled = true
          backText.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-blue-500 rounded-full animate-spin"></div>`
          nextText.disabled = false
          nextText.innerHTML = icon_next
          backText.disabled = false
          backText.innerHTML = icon_back
          back.setAttribute('onclick', 'stepp4(back)')
          nextText.setAttribute('onclick', 'stepp5()')
        } else {
          let form5 = document.getElementById('form_5')
          form4.classList.remove('hidden')
          form5.classList.add('hidden')
          back.setAttribute('onclick', 'stepp3(back)')
          nextText.setAttribute('onclick', 'stepp4()')
        }

      }

      function stepp5(value = null) {
        let form5 = document.getElementById('form_5')
        line5.classList.toggle('bg-gray-300')
        line5.classList.toggle('bg-[#0b0d1a]')
        step6.children[0].classList.toggle('bg-white')
        step6.children[0].classList.toggle('bg-red-500')
        step6.classList.toggle('text-red-500')

        if (value == null) {
          let icon_next = nextText.innerHTML
          let icon_back = backText.innerHTML
          nextText.disabled = true
          nextText.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-blue-500 rounded-full animate-spin"></div>`
          backText.disabled = true
          backText.innerHTML = `<div class="w-5 h-5 border-2 border-white border-t-blue-500 rounded-full animate-spin"></div>`
          form5.classList.add('hidden')
          divform6 = document.createElement('div')
          divform6.setAttribute('id', 'form_6')
          divform6.classList = `w-full flex flex-col items-center  rounded-[10px] p-2 gap-3`
          divform6.innerHTML = `
          <label class = "w-full flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 transition-all duration-300 hover:border-brand/50 has-[:checked]:border-brand has-[:checked]:bg-rose-50">
            <input onclick = "price('car_price')" type = "radio" class = "check5" name = "prices" value = "توافقی">
            <span>توافقی</span>
          </label>
          <div id = "prices" class = "w-full flex flex-col items-center gap-3">
          <label class = "w-full flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 transition-all duration-300 hover:border-brand/50 has-[:checked]:border-brand has-[:checked]:bg-rose-50">
          <input onclick = "price()" type = "radio" class = "check5" name = "prices">
          <span>قیمت</span>
          </label>
          </div>
          `
          nextText.disabled = false
          nextText.innerHTML = icon_next
          backText.disabled = false
          backText.innerHTML = icon_back
          wizard.prepend(divform6)
          back.setAttribute('onclick', 'stepp5(back)')
          nextText.setAttribute('onclick', 'stepp6()')
        } else {
          let form6 = document.getElementById('form_6')
          form5.classList.remove('hidden')
          form6.classList.add('hidden')
          back.setAttribute('onclick', 'stepp4(back)')
          nextText.setAttribute('onclick', 'stepp5()')
        }

      }

      function stepp6(value = null) {
        let form6 = document.getElementById('form_6')
        line6.classList.toggle('bg-gray-300')
        line6.classList.toggle('bg-[#0b0d1a]')
        step7.children[0].classList.toggle('bg-white')
        step7.children[0].classList.toggle('bg-red-500')
        step7.classList.toggle('text-red-500')
        if (value == null) {
          form6.classList.add('hidden')
          form7.classList.remove('hidden')
          back.setAttribute('onclick', 'stepp6(back)')
          nextText.setAttribute('onclick', 'stepp7()')
        } else {
          let form7 = document.getElementById('form_7')
          form6.classList.remove('hidden')
          form7.classList.add('hidden')
          back.setAttribute('onclick', 'stepp5(back)')
          nextText.setAttribute('onclick', 'stepp6()')
        }

      }
      function stepp7(value = null) {
        if (nextText.type == "submit") {
          nextText.type = "button"
        }
        let form7 = document.getElementById('form_7')
        line7.classList.toggle('bg-gray-300')
        line7.classList.toggle('bg-[#0b0d1a]')
        step8.children[0].classList.toggle('bg-white')
        step8.children[0].classList.toggle('bg-red-500')
        step8.classList.toggle('text-red-500')
        if (value == null) {
          form7.classList.add('hidden')
          divform8 = document.createElement('div')
          divform8.setAttribute('id', 'form_8')
          divform8.classList = `w-full flex flex-col items-center  rounded-[10px] p-2 gap-3`
          divform8.innerHTML = `

          <div class = "flex flex-wrap gap-2 items-center text-sm font-bold text-slate-700">
            <span>توضیحات تکمیلی را بنویسید</span>
             <span>(اختیاری)</span>
           </div>
           <textarea name="description" cols = "7" rows = "5" class="w-full min-h-40 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm leading-7 text-slate-700 outline-none transition duration-300 hover:border-slate-300 focus:border-brand focus:bg-white focus:ring-4 focus:ring-brand/10" placeholder = "توضیحات..."></textarea>

          `
          wizard.prepend(divform8)
          back.setAttribute('onclick', 'stepp7(back)')
          nextText.setAttribute('onclick', 'stepp8()')
        } else {
          let form7 = document.getElementById('form_7')
          let form8 = document.getElementById('form_8')
          form7.classList.remove('hidden')
          form8.classList.add('hidden')
          back.setAttribute('onclick', 'stepp6(back)')
          nextText.setAttribute('onclick', 'stepp7()')
        }

      }
      function stepp8(value = null) {
        console.log("7")
        let form8 = document.getElementById('form_8')
        line8.classList.toggle('bg-gray-300')
        line8.classList.toggle('bg-[#0b0d1a]')
        step9.children[0].classList.toggle('bg-white')
        step9.children[0].classList.toggle('bg-red-500')
        step9.classList.toggle('text-red-500')
        if (value == null) {
          form8.classList.add('hidden')
          divform9 = document.createElement('div')
          divform9.setAttribute('id', 'form_9')
          divform9.classList = `w-full flex flex-col items-center justify-between  rounded-[10px] p-2 gap-3`
          divform9.innerHTML = `

          <div class = "flex flex-wrap items-center gap-2 text-sm font-bold text-slate-700">
          <span>تصاویر یا ویدیو را بارگذاری کنید</span>
          <span>(اختیاری)</span>
          </div>
          <div class = "flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-center">
          <input accept="image/*" class = "w-full sm:w-48 min-h-40 cursor-pointer rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-4 text-xs text-slate-600 transition duration-300 hover:border-brand hover:bg-rose-50/40 file:ml-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-2 file:text-xs file:font-bold file:text-white" type = "file" name = "img[]" multiple placeholder = "افزودن عکس">
          <input accept="video/*" class = "w-full sm:w-48 min-h-40 cursor-pointer rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-4 text-xs text-slate-600 transition duration-300 hover:border-brand hover:bg-rose-50/40 file:ml-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-2 file:text-xs file:font-bold file:text-white" type = "file" name = "video[]" multiple placeholder = "افزون ویدیو">
          </div>
          `
          wizard.prepend(divform9)
          back.setAttribute('onclick', 'stepp8(back)')
          nextText.setAttribute('onclick', 'stepp9()')
        } else {
          let form9 = document.getElementById('form_9')
          form8.classList.remove('hidden')
          form9.classList.add('hidden')
          back.setAttribute('onclick', 'stepp7(back)')
          nextText.setAttribute('onclick', 'stepp8()')
        }
      }
      function stepp9() {
        nextText.type = "submit"
      }

      function usage(value = null) {
        console.log("rere")
        let usagee = document.getElementById('usagee')
        if (usagee.children.length < 2 && value == null) {
          usagee.innerHTML += `
          <div class = "w-full flex flex-col gap-2 rounded-xl bg-slate-50 p-4">
          <span>کارکرد خود را وارد کنید</span>
          <input required class = "w-full max-w-xs h-11 px-4 bg-white border border-slate-200 rounded-xl outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/10" type = "text" name = "use_car" id = "_carusage" placeholder = "کارکرد...">
          </div>`
        } else if (usagee.children.length == 2 && value != null) {
          usagee.children[1].remove()
        }
      }
      function price(value = null) {
        console.log("rere")
        let prices = document.getElementById('prices')
        if (prices.children.length < 2 && value == null) {
          prices.innerHTML += `
          <div class = "w-full flex flex-col gap-2 rounded-xl bg-slate-50 p-4">
          <span>کارکرد خود را وارد کنید</span>
          <input required class = "w-full max-w-xs h-11 px-4 bg-white border border-slate-200 rounded-xl outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/10" type = "text" name = "prices" id = "_carusage" placeholder = "قیمت...">
          </div>`
        } else if (prices.children.length == 2 && value != null) {
          prices.children[1].remove()
        }
      }
        }
      }
      function stepp9() {
        nextText.type = "submit"
      }

      function usage(value = null) {
        console.log("rere")
        let usagee = document.getElementById('usagee')
        if (usagee.children.length < 2 && value == null) {
          usagee.innerHTML += `
          <div class = "w-full flex flex-col gap-2 rounded-xl bg-slate-50 p-4">
          <span>کارکرد خود را وارد کنید</span>
          <input required class = "w-full max-w-xs h-11 px-4 bg-white border border-slate-200 rounded-xl outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/10" type = "text" name = "use_car" id = "_carusage" placeholder = "کارکرد...">
          </div>`
        } else if (usagee.children.length == 2 && value != null) {
          usagee.children[1].remove()
        }
      }
      function price(value = null) {
        console.log("rere")
        let prices = document.getElementById('prices')
        if (prices.children.length < 2 && value == null) {
          prices.innerHTML += `
          <div class = "w-full flex flex-col gap-2 rounded-xl bg-slate-50 p-4">
          <span>کارکرد خود را وارد کنید</span>
          <input required class = "w-full max-w-xs h-11 px-4 bg-white border border-slate-200 rounded-xl outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/10" type = "text" name = "prices" id = "_carusage" placeholder = "قیمت...">
          </div>`
        } else if (prices.children.length == 2 && value != null) {
          prices.children[1].remove()
        }
      }


      // ==========================================
      // اعتبارسنجی مراحل فرم موتورو
      // ==========================================

      // افزودن گزینه پیش‌فرض به فهرست‌ها
      function addSelectPlaceholder(select, title) {
        if (!select) return;

        const option = document.createElement('option');
        option.value = '';
        option.textContent = title;
        option.disabled = true;
        option.selected = true;

        select.insertBefore(option, select.firstChild);
        select.value = '';
      }

      // وضعیت بدنه و رنگ‌ها
      document.querySelectorAll('#form_5 select').forEach((select, index) => {
        const titles = [
          'رنگ بدنه را انتخاب کنید',
          'رنگ داخل را انتخاب کنید',
          'وضعیت بدنه را انتخاب کنید'
        ];

        addSelectPlaceholder(select, titles[index]);
      });

      // استان و شهر
      addSelectPlaceholder(province, 'استان را انتخاب کنید');
      addSelectPlaceholder(city, 'شهر را انتخاب کنید');


      // تابع بررسی انتخاب رادیو
      function validateRadio(selector, message) {
        const selected = document.querySelector(selector + ':checked');

        if (!selected) {
          alert(message);
          return false;
        }

        return true;
      }


      // نگهداری توابع اصلی
      const originalStepp1 = stepp1;
      const originalStepp2 = stepp2;
      const originalStepp3 = stepp3;
      const originalStepp4 = stepp4;
      const originalStepp5 = stepp5;
      const originalStepp6 = stepp6;
      const originalStepp7 = stepp7;
      const originalStepp8 = stepp8;


      // مرحله اول: انتخاب برند
      stepp1 = function (value = null) {
        if (value == null) {
          if (!validateRadio('.check', 'لطفاً برند خودرو را انتخاب کنید')) {
            return;
          }
        }

        originalStepp1(value);
      };


      // مرحله دوم: انتخاب مدل
      stepp2 = function (value = null) {
        if (value == null) {
          if (!validateRadio('.check1', 'لطفاً مدل خودرو را انتخاب کنید')) {
            return;
          }
        }

        originalStepp2(value);
      };


      // مرحله سوم: انتخاب سال ساخت
      stepp3 = function (value = null) {
        if (value == null) {
          if (!validateRadio('.check2', 'لطفاً سال ساخت خودرو را انتخاب کنید')) {
            return;
          }
        }

        originalStepp3(value);
      };


      // مرحله چهارم: صفر یا کارکرد
      stepp4 = function (value = null) {
        if (value == null) {
          const selected = document.querySelector('.check4:checked');

          if (!selected) {
            alert('لطفاً وضعیت کارکرد خودرو را انتخاب کنید');
            return;
          }

          // اگر خودرو کارکرده باشد، مقدار کارکرد هم اجباری است
          if (selected.value !== 'صفر') {
            const usageInput = document.querySelector('#usagee input[name="use_car"]');

            if (!usageInput || !usageInput.value.trim()) {
              alert('لطفاً میزان کارکرد خودرو را وارد کنید');
              if (usageInput) usageInput.focus();
              return;
            }
          }
        }

        originalStepp4(value);
      };


      // مرحله پنجم: رنگ‌ها و وضعیت بدنه
      stepp5 = function (value = null) {
        if (value == null) {
          const selects = document.querySelectorAll('#form_5 select');

          for (const select of selects) {
            if (!select.value) {
              alert('لطفاً تمام گزینه‌های وضعیت بدنه را انتخاب کنید');
              select.focus();
              return;
            }
          }
        }

        originalStepp5(value);
      };


      // مرحله ششم: قیمت
      stepp6 = function (value = null) {
        if (value == null) {
          const selected = document.querySelector('.check5:checked');

          if (!selected) {
            alert('لطفاً وضعیت قیمت خودرو را انتخاب کنید');
            return;
          }

          // اگر قیمت توافقی نیست، مبلغ باید وارد شود
          if (selected.value !== 'توافقی') {
            const priceInput = document.querySelector('#prices input[name="prices"]');

            if (!priceInput || !priceInput.value.trim()) {
              alert('لطفاً قیمت خودرو را وارد کنید');
              if (priceInput) priceInput.focus();
              return;
            }
          }
        }

        originalStepp6(value);
      };


      // مرحله هفتم: استان و شهر
      stepp7 = function (value = null) {
        if (value == null) {
          if (!province.value) {
            alert('لطفاً استان را انتخاب کنید');
            province.focus();
            return;
          }

          if (!city.value) {
            alert('لطفاً شهر را انتخاب کنید');
            city.focus();
            return;
          }
        }

        originalStepp7(value);
      };

        originalStepp7(value);
      };


      // مرحله هشتم: توضیحات و آپلود عکس و ویدیو
      stepp8 = function (value = null) {
        originalStepp8(value);

        // فقط هنگام رفتن به مرحله آپلود
        if (value == null) {
          const form9 = document.getElementById('form_9');

          if (!form9) return;

          form9.innerHTML = `
              <div class="w-full flex flex-col gap-5">

                  <div class="flex flex-col gap-2">
                      <span class="text-sm font-bold text-slate-700">
                          بارگذاری تصاویر خودرو
                      </span>

                      <label for="imageUpload"
                          class="flex min-h-32 cursor-pointer flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-5 text-slate-600 transition duration-300 hover:border-brand hover:bg-rose-50/40">

                          <svg class="size-9 text-brand" fill="none" stroke="currentColor"
                              stroke-width="1.7" viewBox="0 0 24 24">
                              <rect x="3" y="3" width="18" height="18" rx="3"/>
                              <circle cx="8.5" cy="8.5" r="1.5"/>
                              <path d="m21 15-5-5L5 21"/>
                          </svg>

                          <span class="rounded-lg bg-brand px-5 py-2 text-xs font-bold text-white">
                              انتخاب عکس
                          </span>

      // مرحله هشتم: توضیحات و آپلود عکس و ویدیو
      stepp8 = function (value = null) {
        originalStepp8(value);

        // فقط هنگام رفتن به مرحله آپلود
        if (value == null) {
          const form9 = document.getElementById('form_9');

          if (!form9) return;

          form9.innerHTML = `
              <div class="w-full flex flex-col gap-5">

                  <div class="flex flex-col gap-2">
                      <span class="text-sm font-bold text-slate-700">
                          بارگذاری تصاویر خودرو
                      </span>

                      <label for="imageUpload"
                          class="flex min-h-32 cursor-pointer flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-5 text-slate-600 transition duration-300 hover:border-brand hover:bg-rose-50/40">

                          <svg class="size-9 text-brand" fill="none" stroke="currentColor"
                              stroke-width="1.7" viewBox="0 0 24 24">
                              <rect x="3" y="3" width="18" height="18" rx="3"/>
                              <circle cx="8.5" cy="8.5" r="1.5"/>
                              <path d="m21 15-5-5L5 21"/>
                          </svg>

                          <span class="rounded-lg bg-brand px-5 py-2 text-xs font-bold text-white">
                              انتخاب عکس
                          </span>

                          <span id="imageFileName" class="text-xs text-slate-500">
                              هنوز عکسی انتخاب نشده است
                          </span>
                      </label>

                      <input
                          id="imageUpload"
                          accept="image/*"
                          class="hidden"
                          type="file"
                          name="img[]"
                          multiple
                      >
                  </div>


                  <div class="flex flex-col gap-2">
                      <span class="text-sm font-bold text-slate-700">
                          بارگذاری ویدیوی خودرو
                      </span>

                      <label for="videoUpload"
                          class="flex min-h-32 cursor-pointer flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-5 text-slate-600 transition duration-300 hover:border-brand hover:bg-rose-50/40">

                          <svg class="size-9 text-brand" fill="none" stroke="currentColor"
                              stroke-width="1.7" viewBox="0 0 24 24">
                              <rect x="3" y="5" width="18" height="14" rx="3"/>
                              <path d="m10 9 5 3-5 3z"/>
                          </svg>

                          <span class="rounded-lg bg-brand px-5 py-2 text-xs font-bold text-white">
                              انتخاب ویدیو
                          </span>

                          <span id="videoFileName" class="text-xs text-slate-500">
                              هنوز ویدیویی انتخاب نشده است
                          </span>
                      </label>

                      <input
                          id="videoUpload"
                          accept="video/*"
                          class="hidden"
                          type="file"
                          name="video[]"
                          multiple
                      >
                  </div>

                  <p class="text-xs text-slate-400">
                      بارگذاری عکس و ویدیو اختیاری است.
                  </p>

              </div>
          `;

          // نمایش تعداد فایل‌های انتخاب‌شده
          const imageUpload = document.getElementById('imageUpload');
          const videoUpload = document.getElementById('videoUpload');

          const imageFileName = document.getElementById('imageFileName');
          const videoFileName = document.getElementById('videoFileName');

          imageUpload.addEventListener('change', function () {
            const count = this.files.length;

            imageFileName.textContent = count
              ? `${count} عکس انتخاب شد`
              : 'هنوز عکسی انتخاب نشده است';
          });

          videoUpload.addEventListener('change', function () {
            const count = this.files.length;

            videoFileName.textContent = count
              ? `${count} ویدیو انتخاب شد`
              : 'هنوز ویدیویی انتخاب نشده است';
          });
        }
      };




      // ==========================================
      // مرحله اختیاری «انتخاب تیپ» (فقط برای مدل‌هایی که تیپ دارند)
      // ==========================================
      let selectedType = null;
      let typeLoading = false;
      const TYPES_URL = "{{ url('/model-tip') }}";
      const YEAR_URL = "{{ route('Notice.year_model') }}";

      // تیپ انتخاب‌شده همراه درخواست سال ساخت هم ارسال می‌شود (اگر بک‌اند نخواهد، نادیده می‌گیرد)
      $.ajaxPrefilter(function (options) {
        if (selectedType && options.url === YEAR_URL) {
          options.data = (options.data ? options.data + '&' : '') + 'type_id=' + encodeURIComponent(selectedType);
        }
      });

      // افزودن مرحله تیپ به نوار مراحل (بین «مدل» و «سال ساخت»)
      function addTypeStep() {
        if (document.getElementById('step-type')) return;

        const lineEl = document.createElement('div');
        lineEl.id = 'line-t';
        lineEl.className = 'w-8 h-1.5 bg-gray-300 rounded-full md:w-10';

        const stepEl = document.createElement('div');
        stepEl.id = 'step-type';
        stepEl.className = 'flex flex-col items-center justify-center font-bold text-[14px]';
        stepEl.innerHTML = '<div class="w-10 h-10 rounded-full bg-red-500 shadow-lg shadow-red-500/25 ring-4 ring-red-100"></div><span>انتخاب تیپ</span>';

        panel.insertBefore(lineEl, line2);
        panel.insertBefore(stepEl, line2);

        // فعال‌سازی بعد از درج؛ تا اسکرول خودکار نوار مراحل هم اجرا شود
        lineEl.classList.remove('bg-gray-300');
        lineEl.classList.add('bg-[#0b0d1a]');
        stepEl.classList.add('text-red-500');
      }

      function removeTypeStep() {
        ['line-t', 'step-type'].forEach(function (elId) {
          const el = document.getElementById(elId);
          if (el) el.remove();
        });
      }

      function buildTypeForm(types) {
        const old = document.getElementById('form_type');
        if (old) old.remove();

        const formType = document.createElement('div');
        formType.id = 'form_type';
        formType.classList = 'w-full flex flex-col items-center rounded-[10px] p-2 gap-3';

        types.forEach(function (t) {
          const label = document.createElement('label');
          label.className = 'w-full flex gap-3 items-center border border-slate-200 bg-white rounded-xl p-4 justify-between shadow-sm transition-all duration-300 hover:border-brand/50 hover:bg-rose-50/30 hover:shadow-md cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-rose-50';
          label.innerHTML = `
              <div class="flex flex-wrap gap-2 items-center text-sm font-bold text-slate-700">
                  <input type="radio" name="type" class="check-type accent-[#e4063c] size-4 cursor-pointer">
                  <span></span>
              </div>
              <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z"/></svg>
          `;
          label.querySelector('input').value = t.id;
          label.querySelector('span').textContent = t.tip;
          formType.appendChild(label);
        });

        return formType;
      }

      function showTypeStep(types) {
        const formType = buildTypeForm(types);
        const form2El = document.getElementById('form_2');
        if (form2El) form2El.classList.add('hidden');
        wizard.prepend(formType);
        addTypeStep();
        back.setAttribute('onclick', 'typeBack()');
        nextText.setAttribute('onclick', 'typeNext()');
      }

      // «قبل» در مرحله تیپ: برگشت به مدل‌ها و حذف مرحله تیپ
      function typeBack() {
        const formType = document.getElementById('form_type');
        if (formType) formType.remove();
        removeTypeStep();
        selectedType = null;

        const form2El = document.getElementById('form_2');
        if (form2El) form2El.classList.remove('hidden');
        back.setAttribute('onclick', "stepp1('yes')");
        nextText.setAttribute('onclick', 'stepp2()');
      }

      // «بعد» در مرحله تیپ: ادامه مسیر فرم (سال ساخت)
      function typeNext() {
        const selected = document.querySelector('#form_type input[name="type"]:checked');
        if (!selected) {
          alert('لطفاً تیپ خودرو را انتخاب کنید');
          return;
        }
        selectedType = selected.value;
        document.getElementById('form_type').classList.add('hidden');
        originalStepp2(null);
      }

      const stepp2Validated = stepp2;
      stepp2 = function (value = null) {
        // برگشت از مرحله سال ساخت
        if (value != null) {
          originalStepp2(value);
          const formType = document.getElementById('form_type');
          if (formType && document.getElementById('step-type')) {
            const form2El = document.getElementById('form_2');
            if (form2El) form2El.classList.add('hidden');
            formType.classList.remove('hidden');
            back.setAttribute('onclick', 'typeBack()');
            nextText.setAttribute('onclick', 'typeNext()');
          }
          return;
        }

        // رفتن از مدل به مرحله بعد
        if (!validateRadio('.check1', 'لطفاً مدل خودرو را انتخاب کنید')) return;
        if (typeLoading) return;

        const modelId = document.querySelector('.check1:checked').value;
        typeLoading = true;

        function continueWithoutType() {
          typeLoading = false;
          selectedType = null;
          stepp2Validated(null);
        }

        $.ajax({
          url: "{{route('Notice.model_tip')}}",
          type: 'post',
          dataType: 'json',
          headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
          data: { id: modelId },
          success: function (response) {
            const types = Array.isArray(response)
              ? response
              : (response && Array.isArray(response.data) ? response.data : []);

            if (types.length) {
              typeLoading = false;
              showTypeStep(types);
            } else {
              continueWithoutType();
            }
          },
          error: continueWithoutType
        });
      };


      // جستجوی برند
      (() => {
        const input = document.getElementById('brandSearch');
        if (!input) return;
        const clean = t => t.toLowerCase().replace(/ي/g, 'ی').replace(/ك/g, 'ک').replace(/[\s\u200c-]/g, '');

        // اینتر نباید فرم را ارسال کند
        input.addEventListener('keydown', e => { if (e.key === 'Enter') e.preventDefault(); });

        input.addEventListener('input', () => {
          const q = clean(input.value);
          let found = 0;
          document.querySelectorAll('#form_1 .brand-item').forEach(item => {
            item.hidden = !clean(item.querySelector('span').textContent).includes(q);
            if (!item.hidden) found++;
          });
          document.getElementById('brandEmpty').classList.toggle('hidden', found > 0);
        });
      })();

      // اسکرول خودکار بعد از تغییر مرحله
      (() => {
        const panel = document.getElementById('panel');
        if (!panel) return;

        let timer;

        function scrollToActiveStep() {
          // مراحل طی‌شده هم قرمز می‌مانند، پس مرحله فعلی «آخرین» مرحله قرمز است
          const steps = panel.querySelectorAll('[id^="step-"].text-red-500');
          const activeStep = steps[steps.length - 1];
          if (!activeStep) return;

          panel.scrollIntoView({ behavior: 'smooth', block: 'start' });

          // فاصله مرحله فعلی تا وسط نوار (در حالت راست‌به‌چپ هم درست کار می‌کند)
          const p = panel.getBoundingClientRect();
          const a = activeStep.getBoundingClientRect();
          panel.scrollBy({
            left: (a.left + a.width / 2) - (p.left + p.width / 2),
            behavior: 'smooth'
          });
        }

        // با هر تغییر مرحله (بعدی یا قبل) اجرا می‌شود
        new MutationObserver(() => {
          clearTimeout(timer);
          timer = setTimeout(scrollToActiveStep, 80);
        }).observe(panel, {
          subtree: true,
          attributes: true,
          attributeFilter: ['class']
        });
      })();

    </script>
  </body>

  </html>
@endsection
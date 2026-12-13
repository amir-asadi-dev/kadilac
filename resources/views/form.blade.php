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
  <style type="text/tailwindcss">
    @theme {
      --color-brand: #e4063c;
      --color-ink: #0d101c;
      --font-sans: "Vazirmatn", Tahoma, sans-serif;
    }
  </style>
</head>
<body class="bg-[#f7f8fc] font-sans text-ink antialiased">

  <!-- هدر -->
  <header class="relative z-20">
    <svg class="absolute inset-x-0 top-0 h-[118px] w-full max-lg:hidden" viewBox="0 0 1024 118" preserveAspectRatio="none" aria-hidden="true">
      <path fill="#0b0d1a" d="M0 0H1024V118H0Z"/>
      <path fill="#e4063c" d="M996 70h28L1000 118h-56Z"/>
      <path fill="#f7f8fc" d="M0 0H1024V72L905 104Q850 118 790 118L0 113Z"/>
    </svg>

    <div class="relative mx-auto max-w-5xl px-4 lg:h-[118px] lg:px-9">
      <div class="flex flex-wrap items-center justify-between gap-3 py-3 lg:pt-5 lg:pb-0">
        <a href="#" class="text-2xl font-black italic tracking-tight" dir="ltr" aria-label="Motoro"><span class="text-brand">M</span>OTORO</a>

        <label class="order-last flex h-10 w-full items-center gap-3 rounded-full bg-white px-5 shadow-sm ring-1 ring-slate-200 focus-within:ring-brand md:order-none md:w-[510px]">
          <svg class="size-5 shrink-0 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
          <input type="search" placeholder="جستجو در بین خودروها، قطعات لوازم جانبی..." class="w-full bg-transparent text-xs outline-none">
        </label>

        <div class="flex items-center gap-4 md:gap-8" dir="ltr">
          <img src="{{asset('/assets/img/avatar.jpg')}}" alt="حساب کاربری" class="size-9 rounded-full object-cover">
          <button aria-label="علاقه‌مندی‌ها" class="cursor-pointer hover:text-brand">
            <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M12 20S3 14.5 3 8.5C3 5.5 5.2 4 7.5 4c2 0 3.500 1.200 4.500 2.700C13 5.200 14.500 4 16.500 4 18.800 4 21 5.500 21 8.500 21 14.500 12 20 12 20Z"/></svg>
          </button>
          <button aria-label="سبد خرید" class="relative cursor-pointer hover:text-brand">
            <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M2 3h3l2.500 12h11l2.500-8H6"/><circle cx="9" cy="20" r="1.500"/><circle cx="17" cy="20" r="1.500"/></svg>
            <span class="absolute -top-2 -right-2 grid size-4 place-items-center rounded-full bg-brand text-[10px] text-white">۰</span>
          </button>
        </div>
      </div>

      <nav id="nav" class="flex flex-wrap justify-center gap-x-8 gap-y-2 pb-2 text-[13px] font-bold lg:mt-4"></nav>
    </div>
  </header>

  <!-- هیرو -->
  <section class="relative -z-0 h-64 overflow-hidden bg-[#0b0d1a] md:h-[330px] lg:-mt-px lg:h-[284px]" aria-label="معرفی">
    <div class="relative mx-auto h-full max-w-5xl">
      <img src="{{asset('/assets/img/hero.jpg')}}" alt="سدان مشکی" class="absolute top-0 right-0 h-full w-full object-cover object-right mask-l-from-75% md:w-auto lg:h-full">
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
    <div class="relative mx-auto max-w-[1000px] px-3 md:px-7">
      <div class="rounded-2xl bg-white px-3 py-5 shadow-xl shadow-slate-300/40 md:px-5">
        <ol id="stepper" class="flex items-start justify-between md:px-12"></ol>

        <form id="wizard" class="mt-6" novalidate>
          <div id="panel" class="rounded-xl p-4 shadow-md ring-1 ring-slate-100 flex items-center justify-center">
              <div class="w-10 h-10 rounded-full bg-red-500"></div>
              <div class="w-20 h-1 bg-gray-300"></div>
              <div class="w-10 h-10 rounded-full bg-red-500"></div>
              <div class="w-20 h-1 bg-gray-300"></div>
              <div class="w-10 h-10 rounded-full bg-red-500"></div>
              <div class="w-20 h-1 bg-gray-300"></div>
              <div class="w-10 h-10 rounded-full bg-red-500"></div>
              <div class="w-20 h-1 bg-gray-300"></div>
          </div>
          <div id="actions" class="mt-5 flex items-center justify-between gap-3 px-1 md:px-3">
            <button type="button" id="back" class="flex cursor-pointer items-center gap-4 rounded-full border border-slate-500 px-6 py-3 text-xs font-bold transition hover:bg-slate-100">
              <span id="backText"></span><span aria-hidden="true">←</span>
            </button>
            <button type="submit" class="flex min-w-40 cursor-pointer items-center justify-center gap-6 rounded-full bg-brand px-8 py-3 text-sm font-bold text-white shadow-lg shadow-brand/30 transition hover:brightness-110">
              <span id="nextText"></span><span aria-hidden="true">←</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <!-- فوتر -->
  <footer class="bg-ink text-slate-300">
    <div class="mx-auto max-w-5xl px-9 pt-10 pb-20">
      <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-[1.5fr_.9fr_.9fr_1.4fr]">
        <div>
          <h2 class="mb-4 text-sm font-bold text-white">عضویت در خبرنامه</h2>
          <p class="mb-5 text-xs">با عضویت در خبرنامه از جدیدترین مطالب شوید.</p>
          <form id="newsletter" class="flex max-w-xs items-center rounded-full bg-white" novalidate>
            <input type="email" required placeholder="ایمیل خود را وارد کنید..." class="min-w-0 flex-1 bg-transparent px-4 text-xs text-ink outline-none">
            <button class="cursor-pointer rounded-full bg-brand px-6 py-3 text-xs font-bold text-white">عضویت</button>
          </form>
          <p id="newsMsg" class="mt-2 text-xs" role="status"></p>
        </div>
        <div id="guide"></div>
        <div id="quick"></div>
        <div dir="ltr">
          <p class="text-3xl font-black italic text-white"><span class="text-brand">M</span>OTORO</p>
          <p class="mt-2">Drive Smart , Live Better</p>
          <div id="social" class="mt-5 flex gap-6"></div>
        </div>
      </div>
      <p class="mt-8 border-t border-slate-700 pt-8 text-[11px]">© تمامی حقوق محفوظ است | طراحی شده <span class="text-brand">❤</span> توسط موتورو</p>
    </div>
  </footer>
  <script>
    let panel= document.getElementById('panel')
  
  </script>
  <!-- <script src="{{asset('/assets/js/app.js')}}"></script> -->
</body>
</html>

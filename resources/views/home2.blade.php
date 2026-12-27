@extends("home")

@section("content")

    <style>
        .home-page {
            --brand: #f0144e;
            --brand-dark: #d9003d;
            --navy: #0b142b;
            --soft: #eef0f6;
            color: #172033;
        }

        .home-page .hero {
            background: linear-gradient(105deg, #0a1126, #172343);
            min-height: 232px;
        }

        .home-page .hero-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .home-page .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right,
                    #0a1126 0%,
                    rgba(10, 17, 38, .98) 25%,
                    rgba(10, 17, 38, .72) 43%,
                    rgba(10, 17, 38, .05) 76%);
        }

        .home-page .banner-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right,
                    #080e20 0%,
                    rgba(8, 14, 32, .95) 23%,
                    rgba(8, 14, 32, .5) 48%,
                    transparent 85%);
        }

        .home-page .primary-btn {
            background: var(--brand);
            color: white;
            transition: .25s;
        }

        .home-page .primary-btn:hover {
            background: var(--brand-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(240, 20, 78, .25);
        }

        .home-page .section-title {
            font-size: 17px;
            font-weight: 800;
            color: #172033;
        }

        .home-page .section-line {
            width: 4px;
            height: 22px;
            border-radius: 10px;
            background: var(--brand);
        }

        .home-page .car-card,
        .home-page .part-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
            transition: .25s;
        }

        .home-page .car-card:hover,
        .home-page .part-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(15, 23, 42, .08);
        }

        .home-page .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .home-page .no-scrollbar {
            scrollbar-width: none;
        }

        @media(max-width: 640px) {
            .home-page .hero {
                min-height: 290px;
            }

            .home-page .hero-overlay {
                background: linear-gradient(to right,
                        rgba(10, 17, 38, .97),
                        rgba(10, 17, 38, .72) 65%,
                        rgba(10, 17, 38, .2));
            }

            .home-page .banner-overlay {
                background: linear-gradient(to right,
                        rgba(8, 14, 32, .96),
                        rgba(8, 14, 32, .68) 75%,
                        rgba(8, 14, 32, .2));
            }
        }
    </style>

    <div class="home-page max-w-[1240px] mx-auto px-4 pt-5 pb-10">

        <!-- Hero -->
        <section class="grid lg:grid-cols-[1fr_195px] gap-4 mt-3">

            <div class="hero relative rounded-[22px] overflow-hidden text-white">

                <img id="heroImg" src="{{ asset('assets/img/hero.jpg') }}" class="hero-image" alt="خودروهای کادیلاک">

                <div class="hero-overlay"></div>

                <div class="relative z-10 flex flex-col justify-center min-h-[232px] p-7 md:p-9 max-w-[350px] mr-auto">

                    <h2 id="heroTitle" class="text-[24px] md:text-[27px] font-extrabold leading-[1.7]"></h2>

                    <p id="heroSub" class="text-sm md:text-base font-bold text-sky-300 mt-2"></p>

                    <button type="button"
                        class="primary-btn mt-6 self-start rounded-full px-5 h-10 text-xs font-extrabold shadow-lg flex items-center gap-2">
                        <span>مشاهده خودروها</span>
                        <span>+</span>
                    </button>

                </div>

                <div id="heroDots" class="absolute bottom-4 left-5 flex gap-1.5 z-10"></div>

            </div>


            <!-- Latest Advertisement -->
            <aside
                class="relative rounded-[22px] bg-gradient-to-b from-[#ffe5eb] via-[#fff1f4] to-white p-3 shadow-sm flex flex-col border border-white">

                <div class="flex justify-between items-start">

                    <span class="bg-[#f0144e] text-white text-[10px] font-extrabold rounded-full px-3 py-1.5">
                        جدیدترین آگهی
                    </span>

                    <div class="flex flex-col gap-1">

                        <button id="sidePrev" type="button"
                            class="w-6 h-6 rounded-full bg-white shadow-sm text-slate-600 hover:bg-[#f0144e] hover:text-white transition flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>

                        <button id="sideNext" type="button"
                            class="w-6 h-6 rounded-full bg-white shadow-sm text-slate-600 hover:bg-[#f0144e] hover:text-white transition flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>

                    </div>

                </div>

                <img src="{{ asset('assets/img/side.jpg') }}"
                    class="mt-2 rounded-xl w-full h-[105px] object-contain mix-blend-multiply" alt="خودروی جدید">

                <h3 id="sideName" class="font-extrabold text-xs text-center mt-2"></h3>

                <p id="sideMeta" class="text-[10px] text-slate-500 text-center mt-1"></p>

                <p id="sidePrice" class="text-[#f0144e] font-extrabold text-[11px] text-center mt-2"></p>

                <button type="button" class="primary-btn mt-2 mx-auto rounded-full text-[10px] font-bold px-4 py-1.5 mb-1">
                    مشاهده جزئیات ←
                </button>

                <div class="flex justify-center gap-1 mt-auto pt-2">
                    <i class="w-3 h-1 rounded-full bg-slate-300"></i>
                    <i class="w-4 h-1 rounded-full bg-[#f0144e]"></i>
                    <i class="w-3 h-1 rounded-full bg-slate-300"></i>
                </div>

            </aside>

        </section>


        <!-- Categories -->
        <section class="relative mt-5">

            <button id="catNext" type="button"
                class="absolute -right-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white shadow-md text-slate-600 hover:bg-[#f0144e] hover:text-white transition flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m15 18-6-6 6-6" />
                </svg>
            </button>

            <button id="catPrev" type="button"
                class="absolute -left-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white shadow-md text-slate-600 hover:bg-[#f0144e] hover:text-white transition flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </button>

            <div id="cats" class="flex gap-3 overflow-x-auto no-scrollbar scroll-smooth px-1 py-1"></div>

        </section>


        <!-- Latest Cars -->
        <section class="mt-8">

            <div class="flex justify-between items-center mb-4">

                <h2 class="section-title">جدیدترین آگهی‌های خودرو</h2>

                <a href="#" class="text-[#f0144e] text-[11px] font-bold hover:text-[#c90034]">
                    ← مشاهده همه
                </a>

            </div>

            <div id="cars" class="grid grid-cols-2 lg:grid-cols-4 gap-3.5"></div>

        </section>


        <!-- Parts -->
        <section class="mt-8">

            <div class="flex justify-between items-center mb-4">

                <h2 class="section-title">محصولات پرفروش قطعات</h2>

                <a href="#" class="text-[#f0144e] text-[11px] font-bold hover:text-[#c90034]">
                    ← مشاهده همه
                </a>

            </div>

            <div id="parts" class="grid grid-cols-3 lg:grid-cols-6 gap-3"></div>

        </section>


        <!-- Banner -->
        <section class="relative mt-7 rounded-[22px] overflow-hidden bg-[#080e20] text-white min-h-[165px]">

            <img src="{{ asset('assets/img/banner.jpg') }}" class="absolute inset-0 w-full h-full object-cover"
                alt="انواع خودرو">

            <div class="banner-overlay"></div>

            <div class="relative z-10 p-6 md:p-7 flex flex-col justify-center min-h-[165px] max-w-[310px] mr-auto">

                <h2 class="text-xl md:text-2xl font-extrabold">
                    انواع خودرو در یک نگاه
                </h2>

                <p class="font-bold text-xs mt-2 text-slate-300">
                    از هاچبک تا سنگین برای هر سلیقه‌ای
                </p>

                <button type="button" class="primary-btn mt-5 self-start rounded-full px-5 h-9 text-xs font-bold">
                    مشاهده مدل‌ها +
                </button>

            </div>

            <div id="tabs" class="absolute top-3 right-4 z-10 flex bg-[#0b1230]/85 rounded-full p-1 text-[10px]"></div>

        </section>

    </div>

@endsection


@push('scripts')

    <script>
        (function () {

            const root = document.querySelector('.home-page');

            if (!root) return;

            const qs = selector => root.querySelector(selector);

            const assetPath = "{{ asset('assets/img') }}";

            const fa = n => String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);

            const num = n => fa(Number(n).toLocaleString('en'));

            const heart = `
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
            </svg>
        `;

            const heartBtn = `
            <button type="button" data-fav
                class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/95 text-slate-400 shadow-sm grid place-items-center hover:text-[#f0144e] transition">
                ${heart}
            </button>
        `;


            /* Data */

            const slides = [
                {
                    t: 'قدرت، تکنولوژی، پرستیژ',
                    s: 'با بهترین خودروهای روز دنیا'
                },
                {
                    t: 'خودروی رویایی‌ات را پیدا کن',
                    s: 'هزاران آگهی معتبر در سراسر کشور'
                },
                {
                    t: 'قطعات اصل با ضمانت',
                    s: 'ارسال سریع به سراسر ایران'
                }
            ];

            const sideCars = [
                {
                    n: 'تویوتا کمری ۲۰۲۴',
                    c: 'تهران',
                    km: 25000,
                    p: 4200000000
                },
                {
                    n: 'BMW 520i 2022',
                    c: 'تهران',
                    km: 45000,
                    p: 2750000000
                },
                {
                    n: 'Toyota Corolla 2023',
                    c: 'تهران',
                    km: 22000,
                    p: 1980000000
                }
            ];

            const cats = [
                ['کروزر', 'cruiser'],
                ['هاچبک', 'hatch'],
                ['سدان', 'sedan'],
                ['SUV و کراس‌اوور', 'suv'],
                ['وانت و پیکاپ', 'pickup'],
                ['خودرو سنگین', 'truck']
            ];

            const cars = [
                {
                    n: 'Mercedes-Benz C200',
                    c: 'تهران',
                    km: 21000,
                    p: 2870000000,
                    i: 'mercedes'
                },
                {
                    n: 'پژو ۲۰۷ پانوراما',
                    c: 'اصفهان',
                    km: 58000,
                    p: 980000000,
                    i: 'peugeot'
                },
                {
                    n: 'BMW 520i 2022',
                    c: 'تهران',
                    km: 45000,
                    p: 2750000000,
                    i: 'bmw'
                },
                {
                    n: 'Toyota Corolla 2023',
                    c: 'تهران',
                    km: 22000,
                    p: 1980000000,
                    i: 'corolla'
                }
            ];

            const parts = [
                ['فیلتر هوا', 'filter'],
                ['شمع خودرو', 'spark'],
                ['باتری خودرو', 'battery'],
                ['روغن موتور', 'oil'],
                ['لنت ترمز', 'pad'],
                ['دیسک ترمز', 'disc']
            ];

            const tabs = ['همه', 'هاچبک', 'کروزر', 'SUV', 'سنگین'];


            /* Hero slider */

            let cur = 0;
            let timer;

            function showSlide(i) {

                cur = (i + slides.length) % slides.length;

                qs('#heroTitle').textContent = slides[cur].t;
                qs('#heroSub').textContent = slides[cur].s;

                qs('#heroDots').innerHTML = slides.map((slide, k) => `
                <button type="button" aria-label="اسلاید ${fa(k + 1)}"
                    data-i="${k}"
                    class="h-1.5 rounded-full transition-all ${k === cur ? 'w-5 bg-[#f0144e]' : 'w-1.5 bg-white/50'
                    }">
                </button>
            `).join('');
            }

            function restart() {
                clearInterval(timer);
                timer = setInterval(() => showSlide(cur + 1), 5000);
            }

            qs('#heroDots').addEventListener('click', e => {
                const btn = e.target.closest('[data-i]');
                if (!btn) return;
                showSlide(Number(btn.dataset.i));
                restart();
            });

            showSlide(0);
            restart();


            /* Latest Advertisement */

            let sc = 0;

            function showSide(i) {

                sc = (i + sideCars.length) % sideCars.length;

                const c = sideCars[sc];

                qs('#sideName').textContent = c.n;
                qs('#sideMeta').textContent = `${c.c} | ${fa(c.km)} کیلومتر`;
                qs('#sidePrice').textContent = num(c.p) + ' تومان';
            }

            qs('#sideNext').addEventListener('click', () => showSide(sc + 1));
            qs('#sidePrev').addEventListener('click', () => showSide(sc - 1));

            showSide(0);

            setInterval(() => showSide(sc + 1), 5000);


            /* Categories */

            qs('#cats').innerHTML = cats.map(([n, i]) => `
            <a href="#"
                class="shrink-0 w-[calc(50%-6px)] sm:w-[calc(33.3%-9px)] lg:w-[calc(16.66%-10px)] bg-[#eef0f6] rounded-2xl p-2.5 text-center hover:bg-[#e5e8f0] hover:shadow-md transition">

                <img
                    src="${assetPath}/cat-${i}.jpg"
                    class="w-full h-14 object-contain"
                    alt="${n}">

                <div class="text-[10px] font-bold mt-2 text-slate-700">
                    ${n}
                </div>

            </a>
        `).join('');

            qs('#catNext').addEventListener('click', () => {
                qs('#cats').scrollBy({ left: -280, behavior: 'smooth' });
            });

            qs('#catPrev').addEventListener('click', () => {
                qs('#cats').scrollBy({ left: 280, behavior: 'smooth' });
            });


            /* Cars */

            qs('#cars').innerHTML = cars.map(c => `
            <article class="car-card p-1.5">

                <div class="relative rounded-xl overflow-hidden bg-slate-100">

                    <img
                        src="${assetPath}/car-${c.i}.jpg"
                        class="w-full h-[105px] sm:h-[112px] object-cover"
                        alt="${c.n}">

                    ${heartBtn}

                </div>

                <h3 class="font-bold text-center mt-2.5 text-[11px] text-slate-800" dir="auto">
                    ${c.n}
                </h3>

                <p class="text-center text-[9px] text-slate-400 mt-1">
                    ${c.c} | ${fa(c.km)} کیلومتر
                </p>

                <div class="flex justify-between items-center px-1.5 pb-1 mt-2">

                    <b class="text-[#f0144e] text-[9px] whitespace-nowrap">
                        ${num(c.p)} تومان
                    </b>

                    <a href="#" aria-label="مشاهده خودرو"
                        class="w-7 h-7 rounded-full bg-blue-50 text-blue-500 grid place-items-center hover:bg-[#f0144e] hover:text-white transition">

                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5M12 19l-7-7 7-7"/>
                        </svg>

                    </a>

                </div>

            </article>
        `).join('');


            /* Parts */

            qs('#parts').innerHTML = parts.map(([n, i]) => `
            <article class="part-card relative p-2.5 text-center">

                ${heartBtn}

                <a href="#" class="block">

                    <img
                        src="${assetPath}/part-${i}.jpg"
                        class="w-full h-[72px] sm:h-[82px] object-contain"
                        alt="${n}">

                    <div class="text-[10px] font-bold mt-2 text-slate-700">
                        ${n}
                    </div>

                </a>

            </article>
        `).join('');


            /* Favorites */

            root.addEventListener('click', e => {

                const btn = e.target.closest('[data-fav]');

                if (!btn) return;

                e.preventDefault();

                btn.classList.toggle('text-[#f0144e]');
                btn.classList.toggle('text-slate-400');

                const svg = btn.querySelector('svg');

                if (btn.classList.contains('text-[#f0144e]')) {
                    svg.setAttribute('fill', 'currentColor');
                } else {
                    svg.setAttribute('fill', 'none');
                }

            });


            /* Banner tabs */

            function setTab(t) {

                qs('#tabs').innerHTML = tabs.map(x => `
                <button type="button"
                    data-t="${x}"
                    class="px-3 py-1.5 rounded-full whitespace-nowrap transition ${x === t
                        ? 'bg-[#f0144e] text-white font-bold'
                        : 'text-white hover:bg-white/10'
                    }">
                    ${x}
                </button>
            `).join('');
            }

            qs('#tabs').addEventListener('click', e => {

                const btn = e.target.closest('[data-t]');

                if (!btn) return;

                setTab(btn.dataset.t);

            });

            setTab('همه');


            /* Newsletter */

            const newsForm = document.querySelector('#news');

            if (newsForm) {

                newsForm.addEventListener('submit', e => {

                    e.preventDefault();

                    e.target.reset();

                    alert('عضویت شما ثبت شد');

                });
            }
        })();
    </script>

@endpush
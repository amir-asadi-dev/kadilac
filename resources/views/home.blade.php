<!-- // @php
//     $isLoggedIn = Auth::check();
//     $ids = $isLoggedIn
//         ? Auth::user()->role->pluck('id')->toArray()
//         : [];
// @endphp -->

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>kadilac</title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="{{ asset("assets/js/tailwind.js") }}"></script>
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none
        }

        .no-scrollbar {
            scrollbar-width: none
        }

        #install-prompt {
            display: none !important;
        }

        @media (min-width: 1024px) {
            .mobile-bottom-nav {
                display: none !important;
            }
        }
    </style>
</head>

<body class="bg-[#f8f9fd] font-sans text-ink antialiased">
    <header>
        @include("header")
    </header>

    <div>
        @yield("content")
    </div>

    <footer>
        @include("footer")
    </footer>

    <script>
        const $ = s => document.querySelector(s);
        const fa = n => String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);
        const num = n => fa(n.toLocaleString('en'));
        const heart = '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11Z"/></svg>';
        const heartBtn = (c) => `<button data-fav class="absolute top-2.5 right-2.5 w-7 h-7 rounded-full bg-white/90 grid place-items-center ${c}">${heart}</button>`;

        /* ---------- data ---------- */
        const slides = [
            { t: 'قدرت، تکنولوژی، پرستیژ', s: 'با بهترین خودروهای روز دنیا' },
            { t: 'خودروی رویایی‌ات را پیدا کن', s: 'هزاران آگهی معتبر در سراسر کشور' },
            { t: 'قطعات اصل با ضمانت', s: 'ارسال سریع به سراسر ایران' }];
        const sideCars = [
            { n: 'تویوتا کمری ۲۰۲۴', c: 'تهران', km: 25000, p: 4200000000 },
            { n: 'BMW 520i 2022', c: 'تهران', km: 45000, p: 2750000000 },
            { n: 'Toyota Corolla 2023', c: 'تهران', km: 22000, p: 1980000000 }];
        const cats = [['کروزر', 'cruiser'], ['هاچبک', 'hatch'], ['سدان', 'sedan'], ['SUV و کراس‌اوور', 'suv'], ['وانت و پیکاپ', 'pickup'], ['خودرو سنگین', 'truck']];
        const cars = [
            { n: 'Mercedes-Benz C200', c: 'تهران', km: 21000, p: 2870000000, i: 'mercedes' },
            { n: 'پژو ۲۰۷ پانوراما', c: 'اصفهان', km: 58000, p: 980000000, i: 'peugeot' },
            { n: 'BMW 520i 2022', c: 'تهران', km: 45000, p: 2750000000, i: 'bmw' },
            { n: 'Toyota Corolla 2023', c: 'تهران', km: 22000, p: 1980000000, i: 'corolla' }];
        const parts = [['فیلتر هوا', 'filter'], ['شمع خودرو', 'spark'], ['باتری خودرو', 'battery'], ['روغن موتور', 'oil'], ['لنت ترمز', 'pad'], ['دیسک ترمز', 'disc']];
        const tabs = ['همه', 'هاچبک', 'کروزر', 'SUV', 'سنگین'];

        /* ---------- hero slider ---------- */
        let cur = 0, timer;
        function showSlide(i) {
            cur = (i + slides.length) % slides.length;
            $('#heroTitle').textContent = slides[cur].t; $('#heroSub').textContent = slides[cur].s;
            $('#heroDots').innerHTML = slides.map((_, k) => `<button data-i="${k}" class="h-1.5 rounded-full transition-all ${k === cur ? 'w-5 bg-brand' : 'w-1.5 bg-white/50'}"></button>`).join('');
        }
        $('#heroDots').onclick = e => { const i = e.target.dataset.i; if (i) { showSlide(+i); restart() } };
        const restart = () => { clearInterval(timer); timer = setInterval(() => showSlide(cur + 1), 5000) };
        showSlide(0); restart();

        /* ---------- side card ---------- */
        let sc = 0;
        function showSide(i) {
            sc = (i + sideCars.length) % sideCars.length; const c = sideCars[sc];
            $('#sideName').textContent = c.n; $('#sideMeta').textContent = `${c.c} | ${fa(c.km)} کیلومتر`; $('#sidePrice').textContent = num(c.p) + ' تومان';
        }
        $('#sideNext').onclick = () => showSide(sc + 1); $('#sidePrev').onclick = () => showSide(sc - 1);
        showSide(0); setInterval(() => showSide(sc + 1), 5000);

        /* ---------- categories ---------- */
        $('#cats').innerHTML = cats.map(([n, i]) => `
 <a href="#" class="shrink-0 w-[calc(50%-8px)] sm:w-[calc(33.3%-10px)] lg:w-[calc(16.66%-12px)] bg-soft rounded-2xl p-3 text-center hover:shadow-md transition">
  <img src="{{ asset('assets/img/cat-${i}.jpg') }}" class="w-full h-16 object-contain mix-blend-multiply" alt=""><div class="text-xs font-bold mt-2">${n}</div></a>`).join('');
        $('#catNext').onclick = () => $('#cats').scrollBy({ left: -300 });
        $('#catPrev').onclick = () => $('#cats').scrollBy({ left: 300 });

        /* ---------- cars ---------- */
        $('#cars').innerHTML = cars.map(c => `
 <article class="bg-white rounded-2xl p-1.5 shadow-sm border border-slate-100 hover:shadow-lg transition">
  <div class="relative rounded-xl overflow-hidden bg-slate-200">
   <img src="{{ asset('assets/img/car-${c.i}.jpg') }}" class="w-full h-32 sm:h-36 object-cover" alt="">${heartBtn('text-brand')}
  </div>
  <h3 class="font-bold text-center mt-3 text-[13px]" dir="auto">${c.n}</h3>
  <p class="text-center text-[11px] text-slate-500 mt-1">${c.c} | ${fa(c.km)} کیلومتر</p>
  <div class="flex justify-between items-center px-2 pb-1.5 mt-2.5">
   <b class="text-brand text-[11px]">${num(c.p)} تومان</b>
   <a href="#" class="w-8 h-8 rounded-full bg-blue-50 text-blue-700 grid place-items-center text-sm">←</a>
  </div>
 </article>`).join('');

        /* ---------- parts ---------- */
        $('#parts').innerHTML = parts.map(([n, i]) => `
 <a href="#" class="relative bg-white rounded-2xl p-3 text-center shadow-sm border border-slate-100 hover:shadow-lg transition">
  ${heartBtn('text-slate-300 !bg-transparent')}
  <img src="{{ asset('assets/img/part-${i}.jpg') }}" class="w-full h-24 object-contain mix-blend-multiply" alt=""><div class="text-xs font-bold mt-2">${n}</div></a>`).join('');

        /* ---------- favorites ---------- */
        document.addEventListener('click', e => {
            const b = e.target.closest('[data-fav]'); if (!b) return; e.preventDefault();
            b.classList.toggle('text-brand'); b.classList.toggle('text-slate-300');
            b.querySelector('svg').setAttribute('fill', b.classList.contains('text-brand') ? 'currentColor' : 'none');
            b.querySelector('svg').setAttribute('stroke', 'currentColor');
        });

        /* ---------- banner tabs ---------- */
        function setTab(t) { $('#tabs').innerHTML = tabs.map(x => `<button data-t="${x}" class="px-3.5 py-1.5 rounded-full ${x === t ? 'bg-brand font-bold' : ''}">${x}</button>`).join('') }
        $('#tabs').onclick = e => e.target.dataset.t && setTab(e.target.dataset.t); setTab('همه');

        /* ---------- newsletter ---------- */
        $('#news').onsubmit = e => { e.preventDefault(); e.target.reset(); alert('عضویت شما ثبت شد') };



        document.addEventListener('DOMContentLoaded', function () {
            const menuBlock = document.getElementById('menuBlock');
            if (menuBlock && menuBlock.parentElement !== document.body) {
                document.body.appendChild(menuBlock);
            }
        });


        let qrIcon = document.getElementById('qrIcon')
        let homeIcon = document.getElementById('homeIcon')
        let userIcon = document.getElementById('userIcon')
        let loading = document.getElementById('loading')
        let popupQr = document.getElementById('popupQr')

        function scanQr(state) {
            const html5QrCode = new Html5Qrcode("reader")

            if (state == 'open') {
                qrIcon.children[0].classList.remove('fill-black')
                qrIcon.children[0].classList.add('fill-white')
                popupQr.classList.remove('invisible')
                popupQr.classList.remove('opacity-0')
                popupQr.children[0].classList.remove('scale-95')
                const qrCodeSuccessCallback = (decodedText, decodedResult) => {
                    html5QrCode.stop()
                    loading.classList.remove('invisible')
                    loading.classList.remove('opacity-0')
                    loading.innerHTML = `
                    <div class="loading-wave">
                        <div class="loading-bar"></div>
                        <div class="loading-bar"></div>
                        <div class="loading-bar"></div>
                        <div class="loading-bar"></div>
                    </div>
                    `
                    window.location.assign(decodedText)
                }
                const config = {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    }
                };
                console.log(html5QrCode)
                console.log(html5QrCode.elementId)
                html5QrCode.start({
                    facingMode: "environment"
                }, config, qrCodeSuccessCallback)
            }
            if (state == 'close') {
                popupQr.classList.add('invisible')
                popupQr.classList.add('opacity-0')
                popupQr.children[0].classList.add('scale-95')
                html5QrCode.stop()
            }

        }
    </script>
    <script src="{{ asset('assets/js/jsWork.js') }}"></script>
</body>

</html>
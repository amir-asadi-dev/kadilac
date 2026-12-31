<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>kadilac</title>

    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800&display=swap" rel="stylesheet">

    <script src="{{ asset('assets/js/tailwind.js') }}"></script>

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>

    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <link rel="stylesheet" href="{{asset("assets/css/homeStyle.css")}}">
    <link rel="stylesheet" href="{{asset("assets/css/homeStyle2.css")}}">
    <link rel="stylesheet" href="{{asset("assets/css/fontiran.css")}}">

    <style>
        * {
            font-family: 'Vazirmatn', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f7f8fc;
            color: #172033;
            margin: 0;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            scrollbar-width: none;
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

<body class="antialiased">
    <header>
        @include("header")
    </header>

    <main>
        @yield("content")
    </main>

    <footer>
        @include("footer")
    </footer>

    @stack('scripts')

    <script src="{{ asset('assets/js/jsWork.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const menuBlock = document.getElementById('menuBlock');

            if (menuBlock && menuBlock.parentElement !== document.body) {
                document.body.appendChild(menuBlock);
            }

        });

    </script>

    <script>

        let qrIcon = document.getElementById('qrIcon');
        let homeIcon = document.getElementById('homeIcon');
        let userIcon = document.getElementById('userIcon');
        let loading = document.getElementById('loading');
        let popupQr = document.getElementById('popupQr');

        let html5QrCode = null;

        async function scanQr(state) {

            if (state === 'open') {

                if (typeof Html5Qrcode === 'undefined') {
                    alert('کتابخانه اسکن QR بارگذاری نشده است.');
                    return;
                }

                if (!popupQr || !qrIcon) {
                    return;
                }

                qrIcon.children[0]?.classList.remove('fill-black');
                qrIcon.children[0]?.classList.add('fill-white');

                popupQr.classList.remove('invisible', 'opacity-0');
                popupQr.children[0]?.classList.remove('scale-95');

                html5QrCode = new Html5Qrcode("reader");

                const qrCodeSuccessCallback = async (decodedText) => {

                    try {
                        await html5QrCode.stop();
                    } catch (error) {
                        console.log(error);
                    }

                    if (loading) {

                        loading.classList.remove('invisible', 'opacity-0');

                        loading.innerHTML = `
                            <div class="loading-wave">
                                <div class="loading-bar"></div>
                                <div class="loading-bar"></div>
                                <div class="loading-bar"></div>
                                <div class="loading-bar"></div>
                            </div>
                        `;

                    }

                    window.location.assign(decodedText);

                };

                const config = {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    }
                };

                try {

                    await html5QrCode.start(
                        { facingMode: "environment" },
                        config,
                        qrCodeSuccessCallback
                    );

                } catch (error) {

                    console.log(error);
                    alert('امکان فعال‌سازی دوربین وجود ندارد.');

                }

            }

            if (state === 'close') {

                if (popupQr) {
                    popupQr.classList.add('invisible', 'opacity-0');
                    popupQr.children[0]?.classList.add('scale-95');
                }

                if (qrIcon) {
                    qrIcon.children[0]?.classList.remove('fill-white');
                    qrIcon.children[0]?.classList.add('fill-black');
                }

                if (html5QrCode) {

                    try {
                        await html5QrCode.stop();
                        html5QrCode = null;
                    } catch (error) {
                        console.log(error);
                    }

                }

            }

        }

    </script>

</body>

</html>
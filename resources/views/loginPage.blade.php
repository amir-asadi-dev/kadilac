
@extends("home")
@section("content")

<style>
    #toastBox {
        position: fixed;
        top: 20px;
        left: 50%;
        z-index: 999999;
        width: calc(100% - 24px);
        max-width: 420px;
        opacity: 0;
        visibility: hidden;
        transform: translate(-50%, -130%);
        transition: transform .45s cubic-bezier(.22, 1, .36, 1),
                    opacity .35s ease,
                    visibility .35s ease;
    }

    #toastBox.show {
        opacity: 1;
        visibility: visible;
        transform: translate(-50%, 0);
    }

    #toastBox.hide {
        opacity: 0;
        transform: translate(-50%, -130%);
    }

    .toast-progress {
        height: 3px;
        width: 100%;
        transform-origin: right;
        animation: toastProgress var(--toast-duration, 4s) linear forwards;
    }

    @keyframes toastProgress {
        from { transform: scaleX(1); }
        to { transform: scaleX(0); }
    }

    @media (prefers-reduced-motion: reduce) {
        #toastBox { transition: none; }
    }
</style>

<div class="grid min-h-dvh place-items-center bg-white p-4 font-sans text-[#152747] antialiased">

    <!-- Toast -->

    <div id="toastBox">
        <div id="toastContent" class="overflow-hidden rounded-2xl border border-emerald-200 bg-white shadow-2xl">

            <div class="flex items-center gap-3 p-4">

                <div id="toastIcon" class="flex size-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">

                    <svg id="successIcon" class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>

                    <svg id="errorIcon" class="hidden size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>

                    <svg id="infoIcon" class="hidden size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M22 12a10 10 0 11-20 0 10 10 0 0120 0z"/>
                    </svg>

                </div>

                <div class="min-w-0 flex-1">
                    <p id="toastTitle" class="font-bold text-[#152747]">موفقیت</p>
                    <p id="toastMessage" class="mt-1 text-sm text-[#697089]">پیام</p>
                </div>

                <button type="button" onclick="closeToast()" class="shrink-0 text-xl text-[#697089] hover:text-[#152747]">
                    &times;
                </button>

            </div>

            <div id="toastProgress" class="toast-progress bg-emerald-500"></div>
        </div>
    </div>


    <!-- Login Container -->

    <main class="w-full max-w-[420px] rounded-[20px] border border-[#e2e4ea] bg-white px-5 pt-4 pb-6 shadow-sm">

        <!-- Logo -->

        <h1 class="flex justify-center">
            <img src="{{ asset('assets/img/kadilac.png') }}" alt="کادیلاک" class="h-auto w-[125px]">
        </h1>


        <!-- Tabs -->

        <div role="tablist" aria-label="روش ورود" class="mt-5 grid grid-cols-2 gap-4">

            <button type="button" role="tab" id="tab-otp" aria-controls="form-otp"
                aria-selected="true"
                class="border-b-2 border-[#e60039] pb-3 font-bold text-[#e60039] transition hover:text-[#152747] focus-visible:outline-2 focus-visible:outline-[#e60039]">

                ورود با کد تأیید

            </button>

            <button type="button" role="tab" id="tab-password" aria-controls="form_password"
                aria-selected="false" tabindex="-1"
                class="border-b-2 border-transparent pb-3 font-bold text-[#697089] transition hover:text-[#152747] focus-visible:outline-2 focus-visible:outline-[#e60039]">

                ورود با پسورد

            </button>

        </div>


        <!-- OTP Form -->

        <form id="form-otp" method="POST" action="{{ route('User.login') }}"
            role="tabpanel" aria-labelledby="tab-otp"
            class="mt-4 space-y-4" novalidate>

            @csrf

            <!-- Phone -->

            <label class="flex h-[50px] min-w-0 items-center gap-3 rounded-2xl border border-[#e2e4ea] bg-white px-4 transition focus-within:border-[#e60039] focus-within:ring-2 focus-within:ring-[#e60039]/15">

                <svg class="size-6 shrink-0 text-[#152747]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <rect x="6" y="2" width="12" height="20" rx="3"/>
                    <path d="M11 18.5h2"/>
                </svg>

                <span class="sr-only">شماره موبایل</span>

                <input name="phoneNumber" id="otpPhone" type="tel" dir="ltr"
                    inputmode="numeric" autocomplete="tel" maxlength="11"
                    placeholder="شماره موبایل"
                    class="h-full w-full min-w-0 bg-transparent text-right text-base text-[#152747] outline-none placeholder:text-[#697089]">

            </label>


            <!-- Code -->

            <div class="flex min-w-0 gap-2">

                <label class="flex h-[50px] min-w-0 flex-1 items-center gap-3 rounded-2xl border border-[#e2e4ea] bg-white px-4 transition focus-within:border-[#e60039] focus-within:ring-2 focus-within:ring-[#e60039]/15">

                    <svg class="size-6 shrink-0 text-[#152747]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 2.5 20 5.5v6c0 5-3.4 8.3-8 10-4.6-1.7-8-5-8-10v-6z"/>
                        <path d="m8.5 12 2.5 2.5 4.5-5"/>
                    </svg>

                    <span class="sr-only">کد تأیید</span>

                    <input name="code" id="otpCode" type="text" dir="ltr"
                        inputmode="numeric" autocomplete="one-time-code"
                        maxlength="4" placeholder="کد تأیید"
                        class="h-full w-full min-w-0 bg-transparent text-right text-base text-[#152747] outline-none placeholder:text-[#697089]">

                </label>


                <button type="button" id="send-code"
                    class="h-[50px] w-28 shrink-0 cursor-pointer rounded-2xl bg-[#e60039] font-bold text-white transition hover:bg-[#c40031] focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-[#e60039] disabled:cursor-not-allowed disabled:opacity-60">

                    دریافت کد

                </button>

            </div>


            <!-- Submit -->

            <button type="submit" id="otpSubmit"
                class="mt-2 h-[50px] w-full cursor-pointer rounded-2xl bg-[#e60039] text-lg font-bold text-white transition hover:bg-[#c40031] focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-[#e60039] disabled:cursor-not-allowed disabled:opacity-60">

                ورود

            </button>

        </form>


        <!-- Password Form -->

        <form id="form-password" method="POST" action="{{ route('User.login') }}"
            role="tabpanel" aria-labelledby="tab-password"
            class="mt-4 space-y-4" novalidate hidden>

            @csrf

            <!-- Phone -->

            <label class="flex h-[50px] min-w-0 items-center gap-3 rounded-2xl border border-[#e2e4ea] bg-white px-4 transition focus-within:border-[#e60039] focus-within:ring-2 focus-within:ring-[#e60039]/15">

                <svg class="size-6 shrink-0 text-[#152747]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <rect x="6" y="2" width="12" height="20" rx="3"/>
                    <path d="M11 18.5h2"/>
                </svg>

                <span class="sr-only">شماره موبایل</span>

                <input name="phoneNumber" id="passPhone" type="tel" dir="ltr"
                    inputmode="numeric" autocomplete="username" maxlength="11"
                    placeholder="شماره موبایل"
                    class="h-full w-full min-w-0 bg-transparent text-right text-base text-[#152747] outline-none placeholder:text-[#697089]">

            </label>


            <!-- Password -->

            <div class="flex h-[50px] min-w-0 items-center gap-3 rounded-2xl border border-[#e2e4ea] bg-white px-4 transition focus-within:border-[#e60039] focus-within:ring-2 focus-within:ring-[#e60039]/15">

                <svg class="size-6 shrink-0 text-[#152747]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <rect x="4" y="10" width="16" height="11" rx="3"/>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                </svg>

                <input name="password" id="loginPassword" type="password"
                    autocomplete="current-password" aria-label="پسورد"
                    placeholder="پسورد"
                    class="h-full w-full min-w-0 bg-transparent text-right text-base text-[#152747] outline-none placeholder:text-[#697089]">

                <button type="button" id="toggle-password" aria-pressed="false"
                    class="shrink-0 cursor-pointer text-sm text-[#697089] hover:text-[#152747]">

                    نمایش

                </button>

            </div>


            <!-- Submit -->

            <button type="submit" id="passSubmit"
                class="mt-2 h-[50px] w-full cursor-pointer rounded-2xl bg-[#e60039] text-lg font-bold text-white transition hover:bg-[#c40031] focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-[#e60039] disabled:cursor-not-allowed disabled:opacity-60">

                ورود

            </button>

        </form>


        <!-- Home -->

        <a href="{{ route('home') }}"
            class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-2xl border border-[#e2e4ea] bg-white text-sm font-bold text-[#152747] transition-all duration-300 hover:border-[#e60039] hover:bg-[#e60039]/5 hover:text-[#e60039] focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-[#e60039]">

            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m3 10 9-7 9 7"/>
                <path d="M5 9v11h14V9"/>
                <path d="M9 20v-6h6v6"/>
            </svg>

            بازگشت به خانه

        </a>


        <p id="message" role="status" class="mt-3 text-center text-sm text-[#e60039] empty:hidden"></p>


        <!-- Register -->

        <p class="mt-5 text-center text-[#697089]">

            حساب کاربری ندارید؟

            <a href="{{ route('User.signupPage') }}" class="font-bold text-[#e60039] hover:underline">
                ثبت نام کنید
            </a>

        </p>

    </main>


<script>

    // آدرس ها و تنظیمات اولیه

    const link = "{{ url('/') }}/";

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    });


    // عناصر صفحه

    const otpPhone = document.getElementById('otpPhone');
    const otpCode = document.getElementById('otpCode');
    const passPhone = document.getElementById('passPhone');
    const loginPassword = document.getElementById('loginPassword');

    const otpForm = document.getElementById('form-otp');
    const passForm = document.getElementById('form-password');

    const sendCodeButton = document.getElementById('send-code');
    const otpSubmit = document.getElementById('otpSubmit');
    const passSubmit = document.getElementById('passSubmit');


    // Toast

    const toastBox = document.getElementById('toastBox');
    const toastContent = document.getElementById('toastContent');
    const toastTitle = document.getElementById('toastTitle');
    const toastMessage = document.getElementById('toastMessage');
    const toastIcon = document.getElementById('toastIcon');
    const toastProgress = document.getElementById('toastProgress');

    let toastTimer = null;


    function showToast(type, message, duration = 4000) {

        clearTimeout(toastTimer);

        toastBox.classList.remove('hide', 'show');

        const settings = {
            success: {
                title: 'موفقیت',
                icon: 'successIcon',
                color: 'emerald',
                border: 'border-emerald-200',
                bg: 'bg-emerald-100',
                text: 'text-emerald-600'
            },
            error: {
                title: 'خطا',
                icon: 'errorIcon',
                color: 'red',
                border: 'border-red-200',
                bg: 'bg-red-100',
                text: 'text-red-600'
            },
            info: {
                title: 'توجه',
                icon: 'infoIcon',
                color: 'blue',
                border: 'border-blue-200',
                bg: 'bg-blue-100',
                text: 'text-blue-600'
            }
        };

        const current = settings[type] || settings.info;

        toastTitle.innerText = current.title;
        toastMessage.innerText = message;

        ['successIcon', 'errorIcon', 'infoIcon'].forEach(id => {
            document.getElementById(id).classList.add('hidden');
        });

        document.getElementById(current.icon).classList.remove('hidden');

        toastContent.className =
            `overflow-hidden rounded-2xl border ${current.border} bg-white shadow-2xl`;

        toastIcon.className =
            `flex size-10 shrink-0 items-center justify-center rounded-full ${current.bg} ${current.text}`;

        toastProgress.className =
            `toast-progress bg-${current.color}-500`;

        toastProgress.style.setProperty('--toast-duration', duration + 'ms');

        toastProgress.style.animation = 'none';
        void toastProgress.offsetWidth;
        toastProgress.style.animation = '';

        requestAnimationFrame(() => {
            toastBox.classList.add('show');
        });

        toastTimer = setTimeout(closeToast, duration);
    }


    function closeToast() {
        clearTimeout(toastTimer);
        toastBox.classList.remove('show');
        toastBox.classList.add('hide');
    }


    // بررسی شماره موبایل

    function checkPhone(phone) {

        const value = phone.trim();

        if (value === '') {
            showToast('error', 'شماره موبایل را وارد کنید.');
            return false;
        }

        if (!/^09\d{9}$/.test(value)) {
            showToast('error', 'شماره موبایل معتبر نیست.');
            return false;
        }

        return true;
    }


    // ارسال کد تأیید

    function loginsendCode() {

        const phone = otpPhone.value.trim();

        if (!checkPhone(phone)) return;

        sendCodeButton.disabled = true;
        sendCodeButton.classList.add('opacity-50', 'cursor-not-allowed');
        sendCodeButton.innerText = 'در حال ارسال...';

        $.ajax({

            url: link + 'api/sendLoginCode',
            type: 'POST',
            dataType: 'json',

            data: {
                phone: phone
            },

            success: function (el) {

                if (el.type === 'user' && !el.status) {

                    showToast('error', 'این شماره موبایل در سیستم ثبت نشده است.');
                    resetSendButton();
                    return;

                }

                if (el.type === 'sms' && el.status) {

                    showToast('success', 'کد تأیید با موفقیت ارسال شد.');
                    startcountNumber(el.time, sendCodeButton, el.phone);
                    return;

                }

                showToast('error', 'در ارسال کد مشکلی به وجود آمد.');
                resetSendButton();

            },

            error: function (xhr) {

                console.log(xhr.responseText);

                showToast('error', 'ارسال کد با مشکل مواجه شد. دوباره تلاش کنید.');

                resetSendButton();

            }

        });

    }


    // شمارش معکوس

    let countdownInterval = null;

    function startcountNumber(value, button, phone) {

        clearInterval(countdownInterval);

        let timer = Number(value) || 60;

        button.disabled = true;
        button.innerText = timer + ' ثانیه';

        countdownInterval = setInterval(function () {

            timer--;

            if (timer <= 0) {

                clearInterval(countdownInterval);

                button.innerText = 'دریافت کد';

                resetSendButton();

                deleteCode(phone);

            } else {

                button.innerText = timer + ' ثانیه';

            }

        }, 1000);

    }


    function resetSendButton() {

        sendCodeButton.disabled = false;
        sendCodeButton.innerText = 'دریافت کد';

        sendCodeButton.classList.remove('opacity-50', 'cursor-not-allowed');

    }


    // حذف کد

    function deleteCode(phone) {

        $.ajax({

            url: link + 'api/deleteCode',
            type: 'POST',
            dataType: 'json',

            data: {
                phone: phone
            },

            success: function (el) {
                console.log('Delete code:', el);
            },

            error: function (xhr) {
                console.log('Delete code error:', xhr.responseText);
            }

        });

    }


    // دکمه ارسال کد

    sendCodeButton.addEventListener('click', function () {
        loginsendCode();
    });


    // تغییر تب

    const tabOtp = document.getElementById('tab-otp');
    const tabPassword = document.getElementById('tab-password');

    function changeLoginMode(mode) {

        const isOtp = mode === 'otp';

        otpForm.hidden = !isOtp;
        passForm.hidden = isOtp;

        tabOtp.setAttribute('aria-selected', isOtp ? 'true' : 'false');
        tabPassword.setAttribute('aria-selected', isOtp ? 'false' : 'true');

        tabOtp.tabIndex = isOtp ? 0 : -1;
        tabPassword.tabIndex = isOtp ? -1 : 0;

        tabOtp.className = isOtp
            ? 'border-b-2 border-[#e60039] pb-3 font-bold text-[#e60039] transition hover:text-[#152747] focus-visible:outline-2 focus-visible:outline-[#e60039]'
            : 'border-b-2 border-transparent pb-3 font-bold text-[#697089] transition hover:text-[#152747] focus-visible:outline-2 focus-visible:outline-[#e60039]';

        tabPassword.className = !isOtp
            ? 'border-b-2 border-[#e60039] pb-3 font-bold text-[#e60039] transition hover:text-[#152747] focus-visible:outline-2 focus-visible:outline-[#e60039]'
            : 'border-b-2 border-transparent pb-3 font-bold text-[#697089] transition hover:text-[#152747] focus-visible:outline-2 focus-visible:outline-[#e60039]';

    }

    tabOtp.addEventListener('click', function () {
        changeLoginMode('otp');
    });

    tabPassword.addEventListener('click', function () {
        changeLoginMode('password');
    });


    // نمایش و مخفی کردن رمز

    const togglePassword = document.getElementById('toggle-password');

    togglePassword.addEventListener('click', function () {

        if (loginPassword.type === 'password') {

            loginPassword.type = 'text';
            togglePassword.innerText = 'مخفی کردن';
            togglePassword.setAttribute('aria-pressed', 'true');

        } else {

            loginPassword.type = 'password';
            togglePassword.innerText = 'نمایش';
            togglePassword.setAttribute('aria-pressed', 'false');

        }

    });


    // ورود با کد تأیید

    otpForm.addEventListener('submit', function (e) {

        e.preventDefault();

        const phone = otpPhone.value.trim();
        const code = otpCode.value.trim();

        if (!checkPhone(phone)) return;

        if (code === '') {
            showToast('error', 'کد تأیید را وارد کنید.');
            return;
        }

        if (!/^\d{4}$/.test(code)) {
            showToast('error', 'کد تأیید باید 4 رقم باشد.');
            return;
        }

        otpSubmit.disabled = true;
        otpSubmit.innerText = 'در حال بررسی...';

        $.ajax({

            url: link + 'api/loginWithCode',
            type: 'POST',
            dataType: 'json',

            data: {
                phone: phone,
                code: code
            },

            success: function (el) {

                if (el.type === 'phone' && !el.status) {

                    showToast('error', 'این شماره موبایل در سیستم موجود نیست.');
                    resetOtpSubmit();
                    return;

                }

                if (el.type === 'code' && !el.status) {

                    showToast('error', 'کد تأیید وارد شده معتبر نیست.');
                    resetOtpSubmit();
                    return;

                }

                if (el.type === 'code' && el.status) {

                    showToast('success', 'ورود شما با موفقیت انجام شد.', 1500);

                    setTimeout(function () {
                        otpForm.submit();
                    }, 500);

                    return;

                }

                showToast('error', 'پاسخ سرور قابل شناسایی نیست.');
                resetOtpSubmit();

            },

            error: function (xhr) {

                console.log(xhr.responseText);

                showToast('error', 'در بررسی کد تأیید مشکلی به وجود آمد.');

                resetOtpSubmit();

            }

        });

    });


    // ورود با رمز عبور

    passForm.addEventListener('submit', function (e) {

        e.preventDefault();

        const phone = passPhone.value.trim();
        const password = loginPassword.value.trim();

        if (!checkPhone(phone)) return;

        if (password === '') {
            showToast('error', 'رمز عبور را وارد کنید.');
            return;
        }

        passSubmit.disabled = true;
        passSubmit.innerText = 'در حال بررسی...';

        $.ajax({

            url: link + 'api/loginWithPass',
            type: 'POST',
            dataType: 'json',

            data: {
                phone: phone,
                password: password
            },

            success: function (el) {

                if (el.type === 'phone' && !el.status) {

                    showToast('error', 'این شماره موبایل در سیستم موجود نیست.');
                    resetPassSubmit();
                    return;

                }

                if (el.type === 'pass' && !el.status) {

                    showToast('error', 'رمز عبور وارد شده اشتباه است.');
                    resetPassSubmit();
                    return;

                }

                if (el.type === 'pass' && el.status) {

                    showToast('success', 'ورود شما با موفقیت انجام شد.', 1500);

                    setTimeout(function () {
                        passForm.submit();
                    }, 500);

                    return;

                }

                showToast('error', 'پاسخ سرور قابل شناسایی نیست.');
                resetPassSubmit();

            },

            error: function (xhr) {

                console.log(xhr.responseText);

                showToast('error', 'در ورود به حساب مشکلی به وجود آمد.');

                resetPassSubmit();

            }

        });

    });


    function resetOtpSubmit() {
        otpSubmit.disabled = false;
        otpSubmit.innerText = 'ورود';
    }


    function resetPassSubmit() {
        passSubmit.disabled = false;
        passSubmit.innerText = 'ورود';
    }

</script>

@endsection

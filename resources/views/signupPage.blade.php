
@extends("home")
@section("content")

<style>
    * {
        font-family: "Vazirmatn", Tahoma, sans-serif;
    }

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
        transition:
            transform .45s cubic-bezier(.22, 1, .36, 1),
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
        #toastBox {
            transition: none;
        }
    }
</style>

<div class="grid min-h-dvh place-items-center bg-white p-4 font-sans text-[#152747] antialiased">

    <!-- Toast -->

    <div id="toastBox">

        <div id="toastContent"
            class="overflow-hidden rounded-2xl border border-emerald-200 bg-white shadow-2xl">

            <div class="flex items-center gap-3 p-4">

                <div id="toastIcon"
                    class="flex size-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">

                    <svg id="successIcon" class="size-6" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>

                    <svg id="errorIcon" class="hidden size-6" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>

                    <svg id="infoIcon" class="hidden size-6" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8v4m0 4h.01M22 12a10 10 0 11-20 0 10 10 0 0120 0z" />
                    </svg>

                </div>

                <div class="min-w-0 flex-1">
                    <p id="toastTitle" class="font-bold text-[#152747]">موفقیت</p>
                    <p id="toastMessage" class="mt-1 text-sm text-[#697089]">پیام</p>
                </div>

                <button type="button" onclick="closeToast()"
                    class="shrink-0 cursor-pointer text-xl text-[#697089] hover:text-[#152747]">
                    &times;
                </button>

            </div>

            <div id="toastProgress" class="toast-progress bg-emerald-500"></div>

        </div>

    </div>


    <!-- Register Container -->

    <main class="w-full max-w-[420px] rounded-[20px] border border-[#e2e4ea] bg-white px-5 pt-4 pb-6 shadow-sm">

        <!-- Logo -->

        <h1 class="flex justify-center">
            <img src="{{ asset('assets/img/kadilac.png') }}"
                alt="کادیلاک"
                class="h-auto w-[125px]">
        </h1>

        <!-- Title -->

        <h2 id="title" class="mt-5 text-center text-lg font-bold text-[#152747]">
            ثبت نام
        </h2>


        <!-- Register Form -->

        <form id="form-register"
            action="{{ route('User.signup') }}"
            method="POST"
            aria-labelledby="title"
            class="mt-4 space-y-4"
            novalidate>

            @csrf

            <!-- Phone -->

            <label class="flex h-[50px] min-w-0 items-center gap-3 rounded-2xl border border-[#e2e4ea] bg-white px-4 transition focus-within:border-[#e60039] focus-within:ring-3 focus-within:ring-[#e60039]/15">

                <svg class="size-6 shrink-0 text-[#152747]"
                    viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" aria-hidden="true">

                    <rect x="6" y="2" width="12" height="20" rx="3" />
                    <path d="M11 18.5h2" />

                </svg>

                <span class="sr-only">شماره موبایل</span>

                <input name="phoneNumber"
                    id="phoneNumber"
                    type="tel"
                    dir="ltr"
                    inputmode="numeric"
                    autocomplete="tel"
                    maxlength="11"
                    placeholder="شماره موبایل"
                    enterkeyhint="next"
                    class="h-full w-full min-w-0 bg-transparent text-right text-base text-[#152747] outline-none placeholder:text-[#697089]">

            </label>


            <!-- Password -->

            <div class="flex h-[50px] min-w-0 items-center gap-3 rounded-2xl border border-[#e2e4ea] bg-white px-4 transition focus-within:border-[#e60039] focus-within:ring-3 focus-within:ring-[#e60039]/15">

                <svg class="size-6 shrink-0 text-[#152747]"
                    viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" aria-hidden="true">

                    <rect x="4" y="10" width="16" height="11" rx="3" />
                    <path d="M8 10V7a4 4 0 0 1 8 0v3" />

                </svg>

                <input name="password"
                    id="password"
                    type="password"
                    autocomplete="new-password"
                    aria-label="رمز عبور"
                    placeholder="رمز عبور (حداقل ۸ کاراکتر)"
                    enterkeyhint="next"
                    class="h-full w-full min-w-0 bg-transparent text-right text-base text-[#152747] outline-none placeholder:text-[#697089]">

                <button type="button"
                    id="toggle-password"
                    aria-pressed="false"
                    class="shrink-0 cursor-pointer text-sm text-[#697089] hover:text-[#152747]">
                    نمایش
                </button>

            </div>


            <!-- Verification Code -->

            <div class="flex gap-2">

                <label class="flex h-[50px] min-w-0 flex-1 items-center gap-3 rounded-2xl border border-[#e2e4ea] bg-white px-4 transition focus-within:border-[#e60039] focus-within:ring-3 focus-within:ring-[#e60039]/15">

                    <svg class="size-6 shrink-0 text-[#152747]"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">

                        <path d="M12 2.5 20 5.5v6c0 5-3.4 8.3-8 10-4.6-1.7-8-5-8-10v-6z" />
                        <path d="m8.5 12 2.5 2.5 4.5-5" />

                    </svg>

                    <span class="sr-only">کد تأیید</span>

                    <input name="code"
                        id="code"
                        type="text"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="4"
                        dir="ltr"
                        placeholder="کد تأیید"
                        enterkeyhint="go"
                        class="h-full w-full min-w-0 bg-transparent text-right text-base text-[#152747] outline-none placeholder:text-[#697089]">

                </label>


                <button type="button"
                    id="send-code"
                    class="h-[50px] w-28 shrink-0 cursor-pointer rounded-2xl bg-[#e60039] font-bold text-white transition hover:bg-[#c40031] focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-[#e60039] disabled:cursor-not-allowed disabled:opacity-60">

                    دریافت کد

                </button>

            </div>


            <!-- Submit -->

            <button type="submit"
                id="submit-register"
                class="mt-2 h-[50px] w-full cursor-pointer rounded-2xl bg-[#e60039] text-lg font-bold text-white transition hover:bg-[#c40031] focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-[#e60039] disabled:cursor-not-allowed disabled:opacity-60">

                ثبت نام

            </button>

        </form>


        <!-- Login Link -->

        <p class="mt-5 text-center text-[#697089]">

            حساب کاربری دارید؟

            <a href="{{ route('User.loginPage') }}"
                class="font-bold text-[#e60039] hover:underline focus-visible:outline-2 focus-visible:outline-[#e60039]">

                وارد شوید

            </a>

        </p>

    </main>


    <script>

        // آدرس ها و تنظیمات اولیه

        const link = "{{ url('/') }}/";

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });


        // عناصر صفحه

        const phone = document.getElementById('phoneNumber');
        const code = document.getElementById('code');
        const pass = document.getElementById('password');
        const formRegister = document.getElementById('form-register');
        const sendCodeButton = document.getElementById('send-code');
        const submitButton = document.getElementById('submit-register');
        const togglePassword = document.getElementById('toggle-password');


        // Toast Message System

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

            toastProgress.style.setProperty(
                '--toast-duration',
                duration + 'ms'
            );

            toastProgress.style.animation = 'none';

            void toastProgress.offsetWidth;

            toastProgress.style.animation = '';

            requestAnimationFrame(() => {
                toastBox.classList.add('show');
            });

            toastTimer = setTimeout(() => {
                closeToast();
            }, duration);

        }


        function closeToast() {

            clearTimeout(toastTimer);

            toastBox.classList.remove('show');

            toastBox.classList.add('hide');

        }


        // بررسی شماره موبایل

        function checkPhone(phoneNumber) {

            const value = phoneNumber.trim();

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


        // نمایش و مخفی کردن رمز عبور

        togglePassword.addEventListener('click', function () {

            if (pass.type === 'password') {

                pass.type = 'text';

                togglePassword.innerText = 'مخفی کردن';

                togglePassword.setAttribute('aria-pressed', 'true');

            } else {

                pass.type = 'password';

                togglePassword.innerText = 'نمایش';

                togglePassword.setAttribute('aria-pressed', 'false');

            }

        });


        // ارسال کد تأیید

        function sendsignupCode() {

            const phoneNumber = phone.value.trim();

            if (!checkPhone(phoneNumber)) {

                phone.focus();

                return;

            }

            sendCodeButton.disabled = true;

            sendCodeButton.classList.add(
                'opacity-50',
                'cursor-not-allowed'
            );

            sendCodeButton.innerText = 'در حال ارسال...';

            $.ajax({

                url: link + 'api/sendsignupCode',

                type: 'POST',

                dataType: 'json',

                data: {
                    phone: phoneNumber
                },

                success: function (el) {

                    if (!el) {

                        showToast(
                            'error',
                            'این کاربر قبلاً ثبت نام کرده است. لطفاً وارد شوید.'
                        );

                        resetSendButton();

                        return;

                    }

                    if (el.status) {

                        showToast(
                            'success',
                            'کد تأیید با موفقیت ارسال شد.'
                        );

                        startcountNumber(
                            el.time,
                            sendCodeButton,
                            el.phone
                        );

                        return;

                    }

                    showToast(
                        'error',
                        'در ارسال کد مشکلی به وجود آمد.'
                    );

                    resetSendButton();

                },

                error: function (xhr) {

                    console.log(xhr.responseText);

                    showToast(
                        'error',
                        'ارسال کد با مشکل مواجه شد. دوباره تلاش کنید.'
                    );

                    resetSendButton();

                }

            });

        }


        // شمارش معکوس

        let countdownInterval = null;

        function startcountNumber(value, button, phoneNumber) {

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

                    deleteCode(phoneNumber);

                } else {

                    button.innerText = timer + ' ثانیه';

                }

            }, 1000);

        }


        // فعال کردن مجدد دکمه ارسال

        function resetSendButton() {

            sendCodeButton.disabled = false;

            sendCodeButton.innerText = 'دریافت کد';

            sendCodeButton.classList.remove(
                'opacity-50',
                'cursor-not-allowed'
            );

        }


        // حذف کد بعد از پایان زمان

        function deleteCode(phoneNumber) {

            $.ajax({

                url: link + 'api/deleteCode',

                type: 'POST',

                dataType: 'json',

                data: {
                    phone: phoneNumber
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

            sendsignupCode();

        });


        // بررسی کد و ثبت نام

        formRegister.addEventListener('submit', function (e) {

            e.preventDefault();

            const phoneNumber = phone.value.trim();

            const password = pass.value.trim();

            const verificationCode = code.value.trim();


            if (!checkPhone(phoneNumber)) {

                phone.focus();

                return;

            }


            if (password === '') {

                showToast('error', 'رمز عبور را وارد کنید.');

                pass.focus();

                return;

            }


            if (password.length < 8) {

                showToast('error', 'رمز عبور باید حداقل ۸ کاراکتر باشد.');

                pass.focus();

                return;

            }


            if (verificationCode === '') {

                showToast('error', 'کد تأیید را وارد کنید.');

                code.focus();

                return;

            }


            if (!/^\d{4}$/.test(verificationCode)) {

                showToast('error', 'کد تأیید باید ۶ رقم باشد.');

                code.focus();

                return;

            }


            submitButton.disabled = true;

            submitButton.innerText = 'در حال بررسی...';


            $.ajax({

                url: link + 'api/checkCode',

                type: 'POST',

                dataType: 'json',

                data: {

                    phone: phoneNumber,

                    code: verificationCode

                },

                success: function (el) {

                    if (el.type === 'phone' && !el.status) {

                        showToast(
                            'error',
                            'این کاربر قبلاً ثبت نام کرده است.'
                        );

                        resetSubmitButton();

                        return;

                    }


                    if (el.type === 'code' && !el.status) {

                        showToast(
                            'error',
                            'کد تأیید وارد شده معتبر نیست.'
                        );

                        resetSubmitButton();

                        return;

                    }


                    if (el.type === 'code' && el.status) {

                        showToast(
                            'success',
                            'کد تأیید صحیح است. در حال ثبت نام...',
                            1500
                        );

                        setTimeout(function () {

                            formRegister.submit();

                        }, 500);

                        return;

                    }


                    showToast(
                        'error',
                        'پاسخ سرور قابل شناسایی نیست.'
                    );

                    resetSubmitButton();

                },

                error: function (xhr) {

                    console.log(xhr.responseText);

                    showToast(
                        'error',
                        'در بررسی کد تأیید مشکلی به وجود آمد.'
                    );

                    resetSubmitButton();

                }

            });

        });


        // فعال کردن مجدد دکمه ثبت نام

        function resetSubmitButton() {

            submitButton.disabled = false;

            submitButton.innerText = 'ثبت نام';

        }

    </script>

</div>

@endsection

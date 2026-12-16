<script src="{{ asset('assets/js/tailwind.js') }}"></script>
<script src="{{ asset('assets/js/jquery.js') }}"></script>

<div class="min-h-screen flex items-center justify-center px-3 sm:px-4 md:px-6 py-6 sm:py-8 md:py-10">
<form method="POST" action="{{ route('User.login') }}" id="form_login"
    class="w-full max-w-sm sm:max-w-md lg:max-w-lg bg-white rounded-2xl shadow-xl shadow-slate-200/70 
           p-4 sm:p-6 md:p-8 space-y-4 sm:space-y-5">
    @csrf

    {{-- Header --}}
    <div class="text-center mb-4 sm:mb-6">
        <div
            class="inline-flex items-center justify-center w-11 h-11 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-2xl 
                   bg-gradient-to-br from-indigo-500 to-purple-600 mb-2 sm:mb-3 
                   shadow-lg shadow-indigo-300/50">
            <svg class="w-5 h-5 sm:w-7 sm:h-7 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
        </div>
        <h2 class="text-lg sm:text-2xl md:text-3xl font-bold text-slate-800">ورود به حساب</h2>
        <p class="text-xs sm:text-sm md:text-base text-slate-500 mt-1">برای ورود، شماره موبایل خود را وارد کنید</p>
    </div>

    {{-- Phone Number --}}
    <div>
        <label for="loginPhone" class="block text-xs sm:text-sm md:text-base font-semibold text-slate-700 mb-1.5 sm:mb-2">
            شماره موبایل
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 right-0 flex items-center pr-2.5 sm:pr-3 text-slate-400">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
            </span>
            <input type="tel" id="loginPhone" name="phoneNumber" placeholder="09123456789" dir="ltr"
                class="w-full pr-9 sm:pr-11 pl-3 sm:pl-4 py-2.5 sm:py-3 rounded-xl border-2 border-slate-200 
                       bg-slate-50 text-slate-800 placeholder-slate-400 text-sm sm:text-base md:text-lg
                       focus:outline-none focus:border-indigo-500 focus:bg-white 
                       focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
        </div>
    </div>

    {{-- Code + Send Button (OTP Mode) --}}
    <div id="loginCodeBox">
        <label for="loginCode" class="block text-xs sm:text-sm md:text-base font-semibold text-slate-700 mb-1.5 sm:mb-2">
            کد تأیید
        </label>

        {{-- در موبایل زیر هم، در sm+ کنار هم --}}
        <div class="flex gap-2 sm:gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 right-0 flex items-center pr-2.5 sm:pr-3 text-slate-400">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
                <input type="text" id="loginCode" name="code" placeholder="کد ۶ رقمی" dir="ltr" maxlength="6"
                    class="w-full pr-9 sm:pr-11 pl-3 sm:pl-4 py-2.5 sm:py-3 rounded-xl border-2 border-slate-200 
                           bg-slate-50 text-slate-800 placeholder-slate-400 text-sm sm:text-base md:text-lg
                           tracking-widest text-center font-semibold
                           focus:outline-none focus:border-indigo-500 focus:bg-white 
                           focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
            </div>
            <button type="button" onclick="loginsendCode(this)"
                class="whitespace-nowrap px-3 sm:px-4 py-2.5 sm:py-3 rounded-xl 
                       border-2 border-indigo-500 text-indigo-600 font-semibold text-xs sm:text-sm md:text-base
                       bg-white hover:bg-indigo-50 hover:border-indigo-600
                       active:scale-95 transition-all duration-200 
                       disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-white">
                دریافت کد
            </button>
        </div>
    </div>

    {{-- Password (hidden by default) --}}
    <div id="loginPasswordBox" class="hidden">
        <label for="loginPassword" class="block text-xs sm:text-sm md:text-base font-semibold text-slate-700 mb-1.5 sm:mb-2">
            رمز عبور
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 right-0 flex items-center pr-2.5 sm:pr-3 text-slate-400">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </span>
            <input type="password" id="loginPassword" name="password" placeholder="••••••••" dir="ltr"
                class="w-full pr-9 sm:pr-11 pl-3 sm:pl-4 py-2.5 sm:py-3 rounded-xl border-2 border-slate-200 
                       bg-slate-50 text-slate-800 placeholder-slate-400 text-sm sm:text-base md:text-lg
                       focus:outline-none focus:border-indigo-500 focus:bg-white 
                       focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
        </div>
    </div>

    {{-- Toggle + Forgot Password --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 
                text-xs sm:text-sm md:text-base pt-1">
        <button type="button" id="clickWithPass" onclick="loginPassFanction()"
            class="font-semibold text-indigo-600 hover:text-indigo-700 hover:underline 
                   transition-colors duration-200">
            ورود با پسورد
        </button>
        <a href="#" class="text-slate-500 hover:text-red-500 transition-colors duration-200">
            فراموشی رمز عبور؟
        </a>
    </div>

    {{-- Submit Button --}}
    <button type="button" id="loginBt" onclick="btloginCode(event)"
        class="w-full py-2.5 sm:py-3 md:py-3.5 rounded-xl 
               bg-gradient-to-r from-indigo-600 to-purple-600 
               text-white font-semibold text-sm sm:text-base md:text-lg
               shadow-lg shadow-indigo-300/50
               hover:from-indigo-700 hover:to-purple-700 
               hover:shadow-indigo-400/60 hover:-translate-y-0.5
               active:translate-y-0 active:shadow-md
               disabled:opacity-60 disabled:cursor-not-allowed 
               disabled:translate-y-0 disabled:hover:shadow-lg
               transition-all duration-200">
        ورود به حساب
    </button>

    {{-- Footer Link --}}
    <p class="text-center text-xs sm:text-sm md:text-base text-slate-500 pt-2">
        حساب کاربری ندارید؟
        <a href="{{ route("User.signupPage") }}" class="text-indigo-600 font-semibold hover:text-indigo-700 hover:underline">ثبت‌نام کنید</a>
    </p>
</form>
</div>

<script>
    // ===== Elements =====
    const loginPhone = document.getElementById('loginPhone');
    const loginPassword = document.getElementById('loginPassword');
    const loginPasswordBox = document.getElementById('loginPasswordBox');
    const loginCodeBox = document.getElementById('loginCodeBox');
    const loginCode = document.getElementById('loginCode');
    const form_login = document.getElementById('form_login');
    const clickWithPass = document.getElementById('clickWithPass');
    const loginBt = document.getElementById('loginBt');
    const link = "{{ url('/') }}/";

    // ===== State =====
    let mode = 'code';

    // ===== Send Code =====
    function loginsendCode(e) {
        if (loginPhone.value.trim() === "") {
            alert("شماره موبایل الزامیست");
            return;
        }
        e.classList.add("opacity-50", "cursor-not-allowed");
        e.disabled = true;

        $.ajax({
            url: link + "api/sendLoginCode",
            type: "POST",
            dataType: "json",
            data: { phone: loginPhone.value },
            success: function (el) {
                if (el.type === "user" && !el.status) {
                    alert("این کاربر موجود نمی باشد");
                    e.disabled = false;
                    e.classList.remove("opacity-50", "cursor-not-allowed");
                }
                if (el.type === "sms" && el.status) {
                    startcountNumber(el.time, e, el.phone);
                }
            },
            error: function () {
                alert("خطا در ارسال کد");
                e.disabled = false;
                e.classList.remove("opacity-50", "cursor-not-allowed");
            }
        });
    }

    function startcountNumber(value, e, phone) {
        let timer = value;
        const originalText = e.innerHTML;
        e.innerHTML = timer + " ثانیه";

        const count = setInterval(function () {
            timer--;
            if (timer <= 0) {
                clearInterval(count);
                e.innerHTML = originalText;
                deleteCode(phone);
                e.disabled = false;
                e.classList.remove("opacity-50", "cursor-not-allowed");
            } else {
                e.innerHTML = timer + " ثانیه";
            }
        }, 1000);
    }

    function deleteCode(phone) {
        $.ajax({
            url: link + "api/deleteCode",
            type: "POST",
            dataType: "json",
            data: { phone: phone },
            success: function (el) { console.log(el); }
        });
    }

    // ===== Toggle Mode =====
    function loginPassFanction() {
        mode = 'pass';
        loginCodeBox.classList.add('hidden');
        loginPasswordBox.classList.remove('hidden');
        clickWithPass.innerText = 'ورود با کد';
        clickWithPass.setAttribute('onclick', 'loginCodeFunction()');
        loginBt.innerText = 'ورود با پسورد';
        loginBt.setAttribute('onclick', 'btloginPass(event)');
    }

    function loginCodeFunction() {
        mode = 'code';
        loginPasswordBox.classList.add('hidden');
        loginCodeBox.classList.remove('hidden');
        clickWithPass.innerText = 'ورود با پسورد';
        clickWithPass.setAttribute('onclick', 'loginPassFanction()');
        loginBt.innerText = 'ورود به حساب';
        loginBt.setAttribute('onclick', 'btloginCode(event)');
    }

    // ===== Login with Code =====
    function btloginCode(e) {
        e.preventDefault();
        if (loginPhone.value.trim() === "" || loginCode.value.trim() === "") {
            alert("همه فیلد ها الزامیست");
            return;
        }

        $.ajax({
            url: link + "api/loginWithCode",
            dataType: "json",
            type: "POST",
            data: { phone: loginPhone.value, code: loginCode.value },
            success: function (el) {
                if (el.type === "phone" && !el.status) {
                    alert("این کاربر موجود نمیباشد");
                }
                if (el.type === "code" && !el.status) {
                    alert("کد معتبر نیست");
                }
                if (el.type === "code" && el.status) {
                    form_login.submit();
                }
            },
            error: function () { alert("خطا در ورود"); }
        });
    }

    // ===== Login with Password =====
    function btloginPass(e) {
        e.preventDefault();
        if (loginPhone.value.trim() === "" || loginPassword.value.trim() === "") {
            alert("همه فیلد ها الزامیست");
            return;
        }

        $.ajax({
            url: link + "api/loginWithPass",
            dataType: "json",
            type: "POST",
            data: { phone: loginPhone.value, password: loginPassword.value },
            success: function (el) {
                if (el.type === "phone" && !el.status) {
                    alert("این کاربر موجود نمیباشد");
                }
                if (el.type === "pass" && !el.status) {
                    alert("رمز اشتباه است");
                }
                if (el.type === "pass" && el.status) {
                    form_login.submit();
                }
            },
            error: function () { alert("خطا در ورود"); }
        });
    }
</script>
<script src="{{ asset('assets/js/tailwind.js') }}"></script>
<script src="{{ asset('assets/js/jquery.js') }}"></script>

<div class="min-h-screen flex items-center justify-center px-3 sm:px-4 py-6 sm:py-8">
<form action="{{ route('User.signup') }}" method="POST" id="form_signUp"
      class="w-full max-w-sm sm:max-w-md bg-white rounded-2xl shadow-xl shadow-slate-200/70 
             p-4 sm:p-6 md:p-8 space-y-4 sm:space-y-5">

    @csrf

    {{-- Header --}}
    <div class="text-center mb-4 sm:mb-6">
        <div class="inline-flex items-center justify-center w-11 h-11 sm:w-14 sm:h-14 rounded-2xl 
                    bg-gradient-to-br from-indigo-500 to-purple-600 mb-2 sm:mb-3 
                    shadow-lg shadow-indigo-300/50">
            <svg class="w-5 h-5 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
        </div>
        <h2 class="text-lg sm:text-2xl font-bold text-slate-800">ثبت‌نام</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">برای ایجاد حساب کاربری اطلاعات زیر را وارد کنید</p>
    </div>

    {{-- Phone Number --}}
    <div>
        <label for="phoneNumber" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5 sm:mb-2">
            شماره موبایل
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 right-0 flex items-center pr-2.5 sm:pr-3 text-slate-400">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
            </span>
            <input type="tel" id="phoneNumber" name="phoneNumber" placeholder="09123456789" dir="ltr"
                class="w-full pr-9 sm:pr-11 pl-3 sm:pl-4 py-2.5 sm:py-3 rounded-xl border-2 border-slate-200 
                       bg-slate-50 text-slate-800 placeholder-slate-400 text-sm sm:text-base
                       focus:outline-none focus:border-indigo-500 focus:bg-white 
                       focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
        </div>
    </div>

    {{-- Code + Send Button --}}
    <div>
        <label for="code" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5 sm:mb-2">
            کد تأیید
        </label>
        <div class="flex gap-2 sm:gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 right-0 flex items-center pr-2.5 sm:pr-3 text-slate-400">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
                <input type="text" name="code" id="code" placeholder="کد ۶ رقمی" dir="ltr" maxlength="6"
                    class="w-full pr-9 sm:pr-11 pl-3 sm:pl-4 py-2.5 sm:py-3 rounded-xl border-2 border-slate-200 
                           bg-slate-50 text-slate-800 placeholder-slate-400 text-sm sm:text-base
                           tracking-widest text-center font-semibold
                           focus:outline-none focus:border-indigo-500 focus:bg-white 
                           focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
            </div>

            <button type="button" onclick="sendsignupCode(this)"
                class="whitespace-nowrap px-3 sm:px-4 py-2.5 sm:py-3 rounded-xl 
                       border-2 border-indigo-500 text-indigo-600 font-semibold text-xs sm:text-sm
                       bg-white hover:bg-indigo-50 hover:border-indigo-600
                       active:scale-95 transition-all duration-200 
                       disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-white">
                دریافت کد
            </button>
        </div>
    </div>

    {{-- Password --}}
    <div>
        <label for="password" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5 sm:mb-2">
            رمز عبور
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 right-0 flex items-center pr-2.5 sm:pr-3 text-slate-400">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </span>
            <input type="password" id="password" name="password" placeholder="••••••••" dir="ltr"
                class="w-full pr-9 sm:pr-11 pl-3 sm:pl-4 py-2.5 sm:py-3 rounded-xl border-2 border-slate-200 
                       bg-slate-50 text-slate-800 placeholder-slate-400 text-sm sm:text-base
                       focus:outline-none focus:border-indigo-500 focus:bg-white 
                       focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
        </div>
    </div>

    {{-- Submit Button --}}
    <button type="submit" id="btSubmit" onclick="signup(event)"
        class="w-full py-2.5 sm:py-3 rounded-xl 
               bg-gradient-to-r from-indigo-600 to-purple-600 
               text-white font-semibold text-sm sm:text-base
               shadow-lg shadow-indigo-300/50
               hover:from-indigo-700 hover:to-purple-700 
               hover:shadow-indigo-400/60 hover:-translate-y-0.5
               active:translate-y-0 active:shadow-md
               disabled:opacity-60 disabled:cursor-not-allowed 
               disabled:translate-y-0 disabled:hover:shadow-lg
               transition-all duration-200">
        ثبت‌نام
    </button>

    {{-- Footer Link --}}
    <p class="text-center text-xs sm:text-sm text-slate-500 pt-2">
        قبلاً ثبت‌نام کرده‌اید؟
        <a href="{{ route("User.loginPage") }}" class="text-indigo-600 font-semibold hover:text-indigo-700 hover:underline">
            وارد شوید
        </a>
    </p>
</form>
</div>

<script>
    let link = "{{ url('/') }}/";
    let phone = document.getElementById("phoneNumber");
    let code = document.getElementById("code");
    let pass = document.getElementById("password");
    let form_signUp = document.getElementById('form_signUp');

    function sendsignupCode(e) {
        if (phone.value.trim() === "") {
            alert("شماره موبایل نامعتبر است");
            return;
        }
        e.classList.add("opacity-50", "cursor-not-allowed");
        e.disabled = true;

        $.ajax({
            url: link + "api/sendsignupCode",
            dataType: "json",
            type: "POST",
            data: { phone: phone.value },
            success: function (el) {
                if (!el) {
                    alert("این کاربر قبلا ثبت نام کرده لطفا وارد شوید");
                    e.disabled = false;
                    e.classList.remove("opacity-50", "cursor-not-allowed");
                }
                if (el && el.status) {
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

    function signup(e) {
        e.preventDefault();
        if (pass.value.trim() === "" || phone.value.trim() === "" || code.value.trim() === "") {
            alert("همه فیلد ها الزامیست");
            return;
        }
        $.ajax({
            url: link + "api/checkCode",
            type: "POST",
            dataType: "json",
            data: { phone: phone.value, code: code.value },
            success: function (el) {
                if (el.type === "phone" && !el.status) {
                    alert("این کاربر موجود میباشد");
                }
                if (el.type === "code" && !el.status) {
                    alert("معتبر نیست");
                }
                if (el.type === "code" && el.status) {
                    form_signUp.submit();
                }
            },
            error: function () { alert("خطا در ثبت‌نام"); }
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
</script>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>kadilak/register</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style_withLogin.css') }}">

    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.js') }}"></script>

    <style>
        * {
            font-family: "Vazirmatn";
        }

        /* پیام اطلاع رسانی */

        #messageBox {
            position: fixed;
            top: 25px;
            left: 50%;
            transform: translate(-50%, -25px);
            opacity: 0;
            visibility: hidden;
            z-index: 9999;
            min-width: 280px;
            max-width: calc(100% - 30px);
            padding: 14px 22px;
            border-radius: 16px;
            color: white;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
            transition: all 0.45s ease;
        }

        #messageBox.show {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, 0);
        }

        #messageBox.success {
            background: #16a34a;
        }

        #messageBox.error {
            background: #dc2626;
        }

        #messageBox.info {
            background: #2563eb;
        }
    </style>

</head>

<body class="flex items-center">

    <!-- پیام ها -->
    <div id="messageBox"></div>

    <!-- سمت راست فرم -->
    <section class="w-5/12 bg-(--color-motoro-purple) p-3">

        <div class="w-11/12 bg-white flex flex-col items-center justify-center rounded-2xl">

            <!-- آیکون -->
            <div class="p-3 bg-white shadow-lg rounded-full relative mt-4">

                <svg class="w-15 h-15 text-gray-800 dark:text-(--color-motoro-navy)" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="none" viewBox="0 0 24 24">

                    <path stroke="currentColor" stroke-width="2"
                        d="M7 17v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3Zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />

                </svg>

                <div
                    class="rounded-full bg-(--color-motoro-red) p-1 flex items-center justify-center absolute bottom-3 right-1">

                    <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">

                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 12h14m-7 7V5" />

                    </svg>

                </div>

            </div>

            <!-- عنوان -->
            <div class="mt-3 text-center">

                <h1 class="font-black text-(--color-motoro-navy) text-3xl">
                    ثبت نام در کادیلاک
                </h1>

                <span class="text-(--color-motoro-grayblue) font-extrabold">
                    برای استفاده از امکانات کامل سایت ثبت نام کنید
                </span>

            </div>


            <form action="{{ route('User.signup') }}" method="POST" id="form_signUp"
                class="w-full flex flex-col items-center justify-center px-5 mt-5">

                @csrf

                <!-- شماره موبایل -->
                <label class="w-full flex items-center gap-4 border border-(--color-motoro-pink) p-3 rounded-2xl">

                    <input type="tel" name="phoneNumber" id="phoneNumber" dir="ltr" placeholder="شماره موبایل" required
                        class="w-full h-full text-(--color-motoro-navy) border-none outline-none">

                </label>

                <!-- رمز عبور -->
                <label class="w-full flex items-center gap-4 border border-(--color-motoro-pink) p-3 rounded-2xl mt-2">

                    <input type="password" name="password" id="password" placeholder="رمز عبور" required
                        class="w-full h-full text-(--color-motoro-navy) border-none outline-none">

                </label>

                <!-- کد تایید -->
                <div class="w-full mt-2">

                    <div class="flex items-center gap-2">

                        <input type="text" name="code" id="code" maxlength="6" dir="ltr" placeholder="کد ۶ رقمی"
                            required
                            class="w-full border border-(--color-motoro-pink) rounded-2xl p-3 outline-none text-center">

                        <button type="button" id="sendCode" onclick="sendsignupCode(this)"
                            class="whitespace-nowrap bg-(--color-motoro-red) text-white font-bold p-3 rounded-2xl">

                            دریافت کد

                        </button>

                    </div>

                </div>

                <!-- دکمه ثبت نام -->
                <button type="submit" id="btSubmit"
                    class="w-full flex justify-center items-center bg-(--color-motoro-red) p-3 rounded-3xl gap-3 mt-4">

                    <span class="text-white font-bold">
                        ثبت نام
                    </span>

                </button>

            </form>


            <!-- ورود -->
            <a href="{{ route('User.loginPage') }}" class="flex items-center justify-center gap-1 mt-4 mb-6">

                <span class="font-bold">حساب کاربری دارید؟</span>

                <span class="font-bold text-(--color-motoro-red)">
                    ورود به حساب کاربری
                </span>

            </a>

        </div>

    </section>

    <!-- سمت چپ -->
    <section class="hero">

        <img src="{{ asset('assets/img/hero-bg.jpg') }}" alt="" class="object-cover">

        <div class="hero-head">

            <img src="{{ asset('assets/img/kadilac.png') }}" alt="Kadilac">

            <h2>به <b>kadilac</b> خوش آمدید!</h2>

            <p>همیشه یک قدم جلوتر باشید</p>

        </div>

        <ul class="hero-features">

            <li>
                <span>تجربه متفاوت</span>
            </li>

            <li>
                <span>پشتیبانی حرفه‌ای</span>
            </li>

            <li>
                <span>سرعت بالا</span>
            </li>

            <li>
                <span>امنیت بالا</span>
            </li>

        </ul>

    </section>


    <script>
        let link = "{{ url('/') }}/";
        let phone = document.getElementById("phoneNumber");
        let code = document.getElementById("code");
        let pass = document.getElementById("password");
        let form_signUp = document.getElementById("form_signUp");
        let messageBox = document.getElementById("messageBox");
        let sendCodeButton = document.getElementById("sendCode");
        let messageTimer;
        // نمایش پیام با انیمیشن
        function showMessage(message, type = "info") {

            clearTimeout(messageTimer);

            messageBox.innerHTML = message;

            messageBox.className = "";

            messageBox.classList.add(type);

            setTimeout(function () {
                messageBox.classList.add("show");
            }, 10);

            messageTimer = setTimeout(function () {

                messageBox.classList.remove("show");

            }, 3500);

        }


        // ارسال کد تایید

        function sendsignupCode(e) {

            if (phone.value.trim() === "") {

                showMessage("لطفاً شماره موبایل را وارد کنید", "error");

                return;
            }

            e.disabled = true;

            $.ajax({

                url: link + "api/sendsignupCode",

                dataType: "json",

                type: "POST",

                data: {
                    phone: phone.value
                },

                success: function (el) {

                    if (!el) {

                        showMessage("این کاربر قبلاً ثبت نام کرده است. لطفاً وارد شوید", "error");

                        e.disabled = false;

                        return;
                    }

                    if (el && el.status) {

                        startcountNumber(el.time, e, el.phone);

                        showMessage("کد تأیید با موفقیت ارسال شد", "success");

                    } else {

                        e.disabled = false;

                        showMessage("ارسال کد با مشکل مواجه شد", "error");

                    }

                },

                error: function () {

                    showMessage("خطا در ارسال کد تأیید", "error");

                    e.disabled = false;

                }

            });

        }


        // شمارش معکوس

        function startcountNumber(value, e, phoneNumber) {

            let timer = value;

            const originalText = "دریافت کد";

            e.innerHTML = timer + " ثانیه";

            const count = setInterval(function () {

                timer--;

                if (timer <= 0) {

                    clearInterval(count);

                    e.innerHTML = originalText;

                    deleteCode(phoneNumber);

                    e.disabled = false;

                } else {

                    e.innerHTML = timer + " ثانیه";

                }

            }, 1000);

        }


        // حذف کد

        function deleteCode(phoneNumber) {

            $.ajax({

                url: link + "api/deleteCode",

                type: "POST",

                dataType: "json",

                data: {
                    phone: phoneNumber
                },

                success: function (el) {

                    console.log(el);

                }

            });

        }


        // ثبت نام

        form_signUp.addEventListener("submit", function (e) {

            e.preventDefault();

            // بررسی فیلدهای الزامی

            if (
                phone.value.trim() === "" ||
                pass.value.trim() === "" ||
                code.value.trim() === ""
            ) {

                showMessage("لطفاً تمام فیلدهای الزامی را تکمیل کنید", "error");

                return;

            }

            // بررسی کد تایید

            $.ajax({

                url: link + "api/checkCode",

                type: "POST",

                dataType: "json",

                data: {

                    phone: phone.value,

                    code: code.value

                },

                success: function (el) {

                    if (el.type === "phone" && !el.status) {

                        showMessage("این کاربر قبلاً ثبت نام کرده است", "error");

                    }

                    else if (el.type === "code" && !el.status) {

                        showMessage("کد تأیید وارد شده معتبر نیست", "error");

                    }

                    else if (el.type === "code" && el.status) {

                        showMessage("کد تأیید صحیح است. در حال ثبت نام...", "success");

                        form_signUp.submit();

                    }

                },

                error: function () {

                    showMessage("خطا در بررسی کد تأیید", "error");

                }

            });

        });

    </script>
</body>
</html>
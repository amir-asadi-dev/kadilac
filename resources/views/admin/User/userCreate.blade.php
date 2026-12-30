@extends("dashbord")

@section("content2")

    <style>
        @keyframes toastEnter {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes toastLeave {
            from {
                opacity: 1;
                transform: translateY(0);
            }

            to {
                opacity: 0;
                transform: translateY(-30px);
            }
        }

        .toast-enter {
            animation: toastEnter 0.45s ease-out forwards;
        }

        .toast-leave {
            animation: toastLeave 0.45s ease-in forwards;
        }
    </style>

    {{-- Toast --}}
    <div id="toastMessage" class="hidden fixed top-5 left-3 right-3 sm:left-1/2 sm:right-auto sm:-translate-x-1/2
        z-[999999] sm:w-[420px] rounded-xl border bg-white p-4 shadow-2xl">

        <div class="flex items-center gap-3">

            <div id="toastIcon" class="w-10 h-10 shrink-0 rounded-full flex items-center justify-center">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>

            </div>

            <div class="flex-1 min-w-0">
                <p id="toastTitle" class="font-bold text-sm"></p>
                <p id="toastText" class="text-sm mt-1 text-slate-500 break-words"></p>
            </div>

            <button type="button" onclick="hideToast()" class="text-slate-400 hover:text-slate-700 transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>

            </button>

        </div>

        {{-- Progress --}}
        <div class="absolute bottom-0 right-0 left-0 h-1 overflow-hidden rounded-b-xl bg-slate-100">
            <div id="toastProgress" class="h-full w-full transition-all duration-[4000ms] ease-linear">
            </div>
        </div>

    </div>


    {{-- Main --}}
    <div class="min-h-screen bg-[#f5f6fb] px-3 py-6 sm:px-5 sm:py-8" dir="rtl">

        <main class="max-w-5xl mx-auto">

            {{-- Header --}}
            <div class="flex items-center gap-4 mb-7">

                <div class="w-14 h-14 rounded-2xl bg-white border border-[#e7e7eb]
                    shadow-sm flex items-center justify-center shrink-0">

                    <svg class="w-7 h-7 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="9" cy="7" r="4" stroke-width="1.8" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M2 21v-2c0-3 3-5 7-5s7 2 7 5v2M19 8v6m-3-3h6" />
                    </svg>

                </div>

                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0d101c]">
                        افزودن کاربر جدید
                    </h1>

                    <p class="text-sm text-[#9295a3] mt-2">
                        مشخصات کاربر جدید را وارد کنید
                    </p>
                </div>

            </div>


            {{-- Breadcrumb --}}
            <div class="flex flex-wrap items-center gap-2 text-sm text-[#9295a3] mb-5">
                <span>داشبورد</span>
                <span>/</span>
                <span>مدیریت کاربران</span>
                <span>/</span>
                <span class="text-[#e4063c] font-bold">افزودن کاربر</span>
            </div>


            {{-- Form Card --}}
            <div class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm overflow-hidden">

                <div class="p-5 sm:p-7 border-b border-[#e7e7eb]">

                    <h2 class="text-lg font-black text-[#0d101c]">
                        اطلاعات کاربر
                    </h2>

                    <p class="text-sm text-[#9295a3] mt-2">
                        اطلاعات موردنیاز را وارد کرده و نقش کاربر را مشخص کنید.
                    </p>

                </div>


                <form action="{{ route('User.createUser') }}" method="POST" enctype="multipart/form-data" id="form_isUser">

                    @csrf

                    <div class="p-5 sm:p-7">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            {{-- نام --}}
                            <div>
                                <label for="name" class="block mb-2 text-sm font-bold text-[#263746]">
                                    نام <span class="text-[#e4063c]">*</span>
                                </label>

                                <div
                                    class="flex items-center gap-3 h-14 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 transition focus-within:border-[#e4063c] focus-within:ring-2 focus-within:ring-[#e4063c]/10">

                                    <svg class="w-5 h-5 shrink-0 text-[#9295a3]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="7" r="4" />
                                        <path d="M4 21v-2c0-3 4-5 8-5s8 2 8 5v2" />
                                    </svg>

                                    <input id="name" name="name" type="text" placeholder="نام کاربر"
                                        class="w-full bg-transparent outline-none text-sm text-[#263746] placeholder:text-[#a5a7b2]">
                                </div>
                            </div>


                            {{-- نام خانوادگی --}}
                            <div>
                                <label for="family" class="block mb-2 text-sm font-bold text-[#263746]">
                                    نام خانوادگی <span class="text-[#e4063c]">*</span>
                                </label>

                                <div
                                    class="flex items-center gap-3 h-14 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 transition focus-within:border-[#e4063c] focus-within:ring-2 focus-within:ring-[#e4063c]/10">

                                    <svg class="w-5 h-5 shrink-0 text-[#9295a3]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="7" r="4" />
                                        <path d="M4 21v-2c0-3 4-5 8-5s8 2 8 5v2" />
                                    </svg>

                                    <input id="family" name="family" type="text" placeholder="نام خانوادگی"
                                        class="w-full bg-transparent outline-none text-sm text-[#263746] placeholder:text-[#a5a7b2]">
                                </div>
                            </div>


                            {{-- موبایل --}}
                            <div>
                                <label for="phoneNumber" class="block mb-2 text-sm font-bold text-[#263746]">
                                    شماره موبایل <span class="text-[#e4063c]">*</span>
                                </label>

                                <div
                                    class="flex items-center gap-3 h-14 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 transition focus-within:border-[#e4063c] focus-within:ring-2 focus-within:ring-[#e4063c]/10">

                                    <svg class="w-5 h-5 shrink-0 text-[#9295a3]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <rect x="6" y="2" width="12" height="20" rx="2" />
                                        <path d="M11 18h2" />
                                    </svg>

                                    <input id="phoneNumber" name="phoneNumber" type="tel" pattern="09[0-9]{9}"
                                        title="مثال: 09123456789" maxlength="11" dir="ltr" placeholder="09123456789"
                                        class="w-full bg-transparent outline-none text-sm text-[#263746] placeholder:text-[#a5a7b2]">
                                </div>
                            </div>


                            {{-- ایمیل --}}
                            <div>
                                <label for="email" class="block mb-2 text-sm font-bold text-[#263746]">
                                    ایمیل
                                    <span class="text-[#9295a3] font-normal">(اختیاری)</span>
                                </label>

                                <div
                                    class="flex items-center gap-3 h-14 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 transition focus-within:border-[#e4063c] focus-within:ring-2 focus-within:ring-[#e4063c]/10">

                                    <svg class="w-5 h-5 shrink-0 text-[#9295a3]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <path d="m3 7 9 7 9-7" />
                                    </svg>

                                    <input id="email" name="email" type="email" dir="ltr" placeholder="example@gmail.com"
                                        class="w-full bg-transparent outline-none text-sm text-[#263746] placeholder:text-[#a5a7b2]">
                                </div>
                            </div>


                            {{-- کد ملی --}}
                            <div>
                                <label for="nationalCode" class="block mb-2 text-sm font-bold text-[#263746]">
                                    کد ملی
                                    <span class="text-[#9295a3] font-normal">(اختیاری)</span>
                                </label>

                                <div
                                    class="flex items-center gap-3 h-14 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 transition focus-within:border-[#e4063c] focus-within:ring-2 focus-within:ring-[#e4063c]/10">

                                    <svg class="w-5 h-5 shrink-0 text-[#9295a3]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <path d="M7 10h10M7 14h6" />
                                    </svg>

                                    <input id="nationalCode" name="nationalCode" type="text" maxlength="10" dir="ltr"
                                        placeholder="کد ملی"
                                        class="w-full bg-transparent outline-none text-sm text-[#263746] placeholder:text-[#a5a7b2]">
                                </div>
                            </div>


                            {{-- نقش --}}
                            <div>
                                <label for="role" class="block mb-2 text-sm font-bold text-[#263746]">
                                    نقش کاربری <span class="text-[#e4063c]">*</span>
                                </label>

                                <div
                                    class="flex items-center gap-3 h-14 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 transition focus-within:border-[#e4063c] focus-within:ring-2 focus-within:ring-[#e4063c]/10">

                                    <svg class="w-5 h-5 shrink-0 text-[#9295a3]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 2 4 5v6c0 5 4 9 8 11 4-2 8-6 8-11V5Z" />
                                        <path d="m8.5 12 2.5 2.5 4.5-5" />
                                    </svg>

                                    <select id="role" name="role" aria-label="نقش کاربری"
                                        class="w-full bg-transparent outline-none text-sm text-[#263746]">

                                        <option value="0">
                                            انتخاب نقش کاربری *
                                        </option>

                                        @foreach($rols as $rol)
                                            <option value="{{ $rol->id }}">
                                                {{ $rol->title }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>


                            {{-- رمز عبور --}}
                            <div class="sm:col-span-2">

                                <label for="password" class="block mb-2 text-sm font-bold text-[#263746]">
                                    رمز عبور <span class="text-[#e4063c]">*</span>
                                </label>

                                <div
                                    class="flex items-center gap-3 h-14 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 transition focus-within:border-[#e4063c] focus-within:ring-2 focus-within:ring-[#e4063c]/10">

                                    <svg class="w-5 h-5 shrink-0 text-[#9295a3]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <rect x="5" y="11" width="14" height="10" rx="2" />
                                        <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                                    </svg>

                                    <input id="password" name="password" type="password" minlength="8"
                                        autocomplete="new-password" dir="ltr" placeholder="حداقل ۸ کاراکتر"
                                        class="w-full bg-transparent outline-none text-sm text-[#263746] placeholder:text-[#a5a7b2]">

                                    <button id="eye" type="button" aria-label="نمایش رمز" aria-pressed="false"
                                        class="text-[#9295a3] hover:text-[#e4063c] transition">

                                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">

                                            <path d="M2 12s4-6 10-6 10 6 10 6-4 6-10 6S2 12 2 12Z" />
                                            <circle cx="12" cy="12" r="3" />
                                            <path id="slash" d="M4 4l16 16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>


                            {{-- تصویر پروفایل --}}
                            <div class="sm:col-span-2">

                                <label for="img" class="block mb-2 text-sm font-bold text-[#263746]">
                                    تصویر پروفایل
                                    <span class="text-[#9295a3] font-normal">(اختیاری)</span>
                                </label>

                                <div
                                    class="flex items-center gap-3 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 py-3.5">

                                    <svg class="w-5 h-5 shrink-0 text-[#9295a3]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 16V4m0 0L8 8m4-4 4 4M4 16v4h16v-4" />
                                    </svg>

                                    <input type="file" name="img" id="img" accept="image/png,image/jpeg"
                                        class="w-full min-w-0 text-sm text-[#9295a3]">
                                </div>
                            </div>

                        </div>


                        {{-- دکمه‌ها --}}
                        <div class="grid sm:grid-cols-2 gap-4 mt-7">

                            <button type="button" id="createButton" onclick="btCreateUser(event)"
                                class="flex items-center justify-center gap-2 h-14 rounded-xl font-bold bg-[#e4063c] text-white hover:bg-[#c90034] transition shadow-sm">

                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="m8 12 3 3 5-6" />
                                </svg>

                                افزودن کاربر
                            </button>


                            <button type="reset"
                                class="flex items-center justify-center gap-2 h-14 rounded-xl font-bold bg-[#f5f6fb] text-[#263746] hover:bg-[#e9eaf0] transition">

                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M20 11a8 8 0 0 0-14-4L4 9m0-5v5h5M4 13a8 8 0 0 0 14 4l2-2m0 5v-5h-5" />
                                </svg>

                                بازنشانی فرم
                            </button>

                        </div>

                    </div>
                </form>
            </div>
        </main>
    </div>


    <script src="{{ asset('assets/js/jquery.js') }}"></script>

    <script>

        // Toast
        let toastTimer;

        let toast = document.getElementById("toastMessage");

        let toastProgress = document.getElementById("toastProgress");

        document.body.appendChild(toast);


        function showToast(message, type = "error") {

            let title = document.getElementById("toastTitle");

            let text = document.getElementById("toastText");

            let icon = document.getElementById("toastIcon");


            clearTimeout(toastTimer);


            toast.classList.remove("hidden", "toast-leave");

            toast.classList.add("toast-enter");


            text.innerText = message;


            if (type === "success") {

                title.innerText = "عملیات موفق";

                toast.classList.remove("border-red-200");

                toast.classList.add("border-emerald-200");


                icon.className = "w-10 h-10 shrink-0 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center";


                toastProgress.className = "h-full w-full bg-emerald-500 transition-all duration-[4000ms] ease-linear";

            } else {

                title.innerText = "خطا";

                toast.classList.remove("border-emerald-200");

                toast.classList.add("border-red-200");


                icon.className = "w-10 h-10 shrink-0 rounded-full bg-red-100 text-red-600 flex items-center justify-center";


                toastProgress.className = "h-full w-full bg-red-500 transition-all duration-[4000ms] ease-linear";
            }


            toastProgress.style.transition = "none";

            toastProgress.style.width = "100%";


            setTimeout(function () {

                toastProgress.style.transition = "width 4s linear";

                toastProgress.style.width = "0%";

            }, 50);


            toastTimer = setTimeout(hideToast, 4000);

        }


        function hideToast() {

            clearTimeout(toastTimer);


            if (toast.classList.contains("hidden")) {
                return;
            }


            toast.classList.remove("toast-enter");

            toast.classList.add("toast-leave");


            setTimeout(function () {

                toast.classList.add("hidden");

                toast.classList.remove("toast-leave");

            }, 450);

        }


        // دریافت فیلدها
        let link = "{{ url('/') }}/";

        let name = document.getElementById("name");

        let family = document.getElementById("family");

        let phoneNumber = document.getElementById("phoneNumber");

        let email = document.getElementById("email");

        let nationalCode = document.getElementById("nationalCode");

        let password = document.getElementById("password");

        let role = document.getElementById("role");

        let form_isUser = document.getElementById("form_isUser");

        let eye = document.getElementById("eye");

        let slash = document.getElementById("slash");

        let submitButton = document.getElementById("createButton");


        // نمایش و مخفی کردن رمز
        function revealPassword(show) {

            password.type = show ? "text" : "password";

            eye.setAttribute("aria-pressed", show ? "true" : "false");

            eye.setAttribute("aria-label", show ? "مخفی کردن رمز" : "نمایش رمز");

            slash.style.display = show ? "none" : "block";

        }


        eye.addEventListener("click", function () {

            revealPassword(password.type === "password");

        });


        // فعال کردن دکمه
        function enableButton() {

            submitButton.disabled = false;

            submitButton.classList.remove("opacity-60", "cursor-not-allowed");

        }


        // غیرفعال کردن دکمه
        function disableButton() {

            submitButton.disabled = true;

            submitButton.classList.add("opacity-60", "cursor-not-allowed");

        }


        // ثبت کاربر
        function btCreateUser(e) {

            e.preventDefault();


            let userName = name.value.trim();

            let userFamily = family.value.trim();

            let phone = phoneNumber.value.trim();

            let pass = password.value;

            let selectedRole = role.value;


            // بررسی نام
            if (userName === "") {

                showToast("وارد کردن نام الزامی است");

                name.focus();

                return;

            }


            // بررسی نام خانوادگی
            if (userFamily === "") {

                showToast("وارد کردن نام خانوادگی الزامی است");

                family.focus();

                return;

            }


            // بررسی شماره موبایل
            if (phone === "") {

                showToast("وارد کردن شماره موبایل الزامی است");

                phoneNumber.focus();

                return;

            }


            if (!/^09[0-9]{9}$/.test(phone)) {

                showToast("شماره موبایل معتبر نیست");

                phoneNumber.focus();

                return;

            }


            // بررسی نقش
            // if (selectedRole === "" || selectedRole === "0") {

            //     showToast("لطفاً نقش کاربری را انتخاب کنید");

            //     role.focus();

            //     return;

            // }


            // بررسی رمز عبور
            if (pass.trim() === "") {

                showToast("وارد کردن رمز عبور الزامی است");

                password.focus();

                return;

            }


            if (pass.length < 8) {

                showToast("رمز عبور باید حداقل ۸ کاراکتر باشد");

                password.focus();

                return;

            }


            // بررسی ایمیل در صورت وارد کردن
            if (email.value.trim() !== "" && !email.checkValidity()) {

                showToast("فرمت ایمیل وارد شده صحیح نیست");

                email.focus();

                return;

            }


            // جلوگیری از ارسال چندباره
            disableButton();


            // بررسی شماره موبایل در دیتابیس
            $.ajax({

                url: link + "api/checkIsUser",

                type: "POST",

                dataType: "json",

                data: {
                    phoneNumber: phone
                },


                success: function (w) {

                    if (w === true || w === 1 || w === "1") {

                        form_isUser.submit();

                    } else {

                        showToast("این کاربر موجود است");

                        enableButton();

                    }

                },


                error: function () {

                    showToast("خطا در بررسی اطلاعات کاربر");

                    enableButton();

                }

            });

        }


        // بازنشانی فرم
        form_isUser.addEventListener("reset", function () {

            setTimeout(function () {

                revealPassword(false);

                enableButton();

            }, 0);

        });


        // پیام موفقیت لاراول
        @if(session("message"))
            showToast(@json(session("message")), "success");
        @endif


        // پیام خطای اعتبارسنجی لاراول
        @if($errors->any())
            showToast(@json($errors->first()), "error");
        @endif

    </script>

@endsection
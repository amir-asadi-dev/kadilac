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

    {{-- Main Content --}}

    <div class="min-h-screen bg-[#f5f6fb] px-3 py-6 sm:px-5 sm:py-8" dir="rtl">

        <main class="max-w-4xl mx-auto">

            {{-- Header --}}
            <div class="flex items-center gap-4 mb-7">

                <div class="w-14 h-14 rounded-2xl bg-white border border-[#e7e7eb]
                shadow-sm flex items-center justify-center shrink-0">

                    <svg class="w-7 h-7 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14M5 12h14" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0d101c]">
                        افزودن نقش جدید
                    </h1>

                    <p class="text-sm text-[#9295a3] mt-2">
                        ایجاد نقش جدید و تعیین سطح دسترسی کاربران
                    </p>
                </div>

            </div>


            {{-- Breadcrumb --}}
            <div class="flex flex-wrap items-center gap-2 text-sm text-[#9295a3] mb-5">
                <span>داشبورد</span>
                <span>/</span>
                <span>مدیریت نقش‌ها</span>
                <span>/</span>
                <span class="text-[#e4063c] font-bold">افزودن نقش</span>
            </div>


            {{-- Form Card --}}
            <div class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm overflow-hidden">

                <div class="p-5 sm:p-7 border-b border-[#e7e7eb]">
                    <h2 class="text-lg font-black text-[#0d101c]">
                        اطلاعات نقش
                    </h2>

                    <p class="text-sm text-[#9295a3] mt-2">
                        ابتدا نام نقش را وارد کنید و سپس دسترسی‌های موردنظر را انتخاب کنید.
                    </p>
                </div>


                <form action="{{ route('Role.createRol') }}" method="POST" id="role_form">
                    @csrf

                    <div class="p-5 sm:p-7 space-y-7">

                        {{-- Role Name --}}
                        <div>
                            <label for="role" class="block mb-3 text-sm font-bold text-[#263746]">
                                نام نقش
                                <span class="text-[#e4063c]">*</span>
                            </label>

                            <div class="flex items-center gap-3 bg-[#f7f8fc] border border-[#e7e7eb]
                            rounded-xl px-4 py-3.5 transition
                            focus-within:border-[#e4063c] focus-within:ring-2 focus-within:ring-[#e4063c]/10">

                                <svg class="w-5 h-5 shrink-0 text-[#9295a3]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <circle cx="9" cy="8" r="3.5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.2a6.5 6.5 0 0 1 3.5 5.8" />
                                </svg>

                                <input id="role" name="role" type="text" placeholder="مثلاً: مدیر فروش، کاربر ویژه و ..."
                                    class="w-full min-w-0 bg-transparent outline-none text-sm text-[#263746]
                                placeholder:text-[#a5a7b2]">
                            </div>
                        </div>


                        {{-- Permissions --}}
                        <fieldset>

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">

                                <div>
                                    <legend class="font-bold text-[#263746] text-sm">
                                        سطح دسترسی
                                        <span class="text-[#e4063c]">*</span>
                                    </legend>

                                    <p class="text-xs text-[#9295a3] mt-2">
                                        دسترسی‌های موردنیاز این نقش را انتخاب کنید.
                                    </p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="button" id="selectAll" class="text-xs font-bold text-[#e4063c] bg-[#fff0f3]
                                    hover:bg-[#ffe0e7] px-3 py-2 rounded-lg transition">
                                        انتخاب همه
                                    </button>

                                    <button type="button" id="unselectAll" class="text-xs font-bold text-[#9295a3] bg-[#f5f6fb]
                                    hover:bg-[#e9eaf0] px-3 py-2 rounded-lg transition">
                                        لغو همه
                                    </button>
                                </div>

                            </div>


                            <div class="rounded-xl border border-[#e7e7eb] overflow-hidden">

                                <div class="bg-[#fafafd] px-4 py-3 flex items-center justify-between">
                                    <span class="text-xs font-bold text-[#9295a3]">
                                        لیست دسترسی‌ها
                                    </span>

                                    <span class="text-xs text-[#9295a3]">
                                        انتخاب شده:
                                        <span id="selectedCount" class="text-[#e4063c] font-black">0</span>
                                    </span>
                                </div>


                                <div class="divide-y divide-[#f0f0f3] max-h-[450px] overflow-y-auto">

                                    @forelse($permis as $permi)

                                        <label class="permission-item flex items-center gap-3 px-4 py-4
                                            cursor-pointer hover:bg-[#fafafd] transition">

                                            <input type="checkbox" name="permi[]" value="{{ $permi->id }}"
                                                class="role_checkbox w-5 h-5 shrink-0 accent-[#e4063c] cursor-pointer">

                                            <div class="w-9 h-9 rounded-lg bg-[#fff0f3]
                                                flex items-center justify-center shrink-0">

                                                <svg class="w-5 h-5 text-[#e4063c]" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M9 12l2 2 4-4m5-3a9 9 0 1 1-16 0 9 9 0 0 1 16 0Z" />
                                                </svg>

                                            </div>

                                            <span class="flex-1 text-sm font-medium text-[#263746]">
                                                {{ $permi->title }}
                                            </span>

                                        </label>

                                    @empty

                                        <div class="text-center py-10 text-sm text-[#9295a3]">
                                            هنوز هیچ دسترسی‌ای ثبت نشده است.
                                        </div>

                                    @endforelse

                                </div>
                            </div>

                        </fieldset>


                        <p id="msg" role="status" class="text-sm font-medium"></p>


                        {{-- Buttons --}}
                        <div class="flex flex-col sm:flex-row gap-3 pt-2">

                            <button type="button" id="bt_role_form" onclick="fnBtSub(event)" class="flex-1 flex justify-center items-center gap-2 rounded-xl
                            bg-[#e4063c] text-white font-bold py-4
                            hover:bg-[#c90034] transition shadow-sm">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M12 5v14M5 12h14" />
                                </svg>

                                ثبت نقش
                            </button>


                            <button type="reset" class="flex-1 flex justify-center items-center gap-2 rounded-xl
                            bg-[#f5f6fb] text-[#263746] font-bold py-4
                            hover:bg-[#e9eaf0] transition">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M20 11a8 8 0 0 0-14-4L4 9m0-5v5h5M4 13a8 8 0 0 0 14 4l2-2m0 5v-5h-5" />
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


        let link = "{{ url('/') }}/";

        let role_form = document.getElementById("role_form");

        let role_checkbox = document.querySelectorAll(".role_checkbox");

        let role = document.getElementById("role");

        let bt_role_form = document.getElementById("bt_role_form");


        // تعداد دسترسی‌های انتخاب شده
        function updateSelectedCount() {

            let count = 0;

            role_checkbox.forEach(x => {
                if (x.checked) {
                    count++;
                }
            });

            document.getElementById("selectedCount").innerText = count;
        }


        // انتخاب همه دسترسی‌ها
        document.getElementById("selectAll").addEventListener("click", function () {

            role_checkbox.forEach(x => {
                x.checked = true;
            });

            updateSelectedCount();

        });


        // لغو انتخاب همه
        document.getElementById("unselectAll").addEventListener("click", function () {

            role_checkbox.forEach(x => {
                x.checked = false;
            });

            updateSelectedCount();

        });


        // تغییر انتخاب دسترسی
        role_checkbox.forEach(x => {

            x.addEventListener("change", updateSelectedCount);

        });


        // ارسال فرم
        function fnBtSub(e) {

            e.preventDefault();

            let m = 0;

            role_checkbox.forEach(x => {

                if (x.checked) {
                    m++;
                }

            });


            if (!role.value.trim()) {

                showToast("اسم نقش الزامیست");

                role.focus();

                return;
            }


            if (m == 0) {

                showToast("باید حداقل یک دسترسی را انتخاب کنید");

                return;
            }


            $.ajax({

                url: link + "api/checkCreateRole",

                type: "POST",

                dataType: "json",

                data: {
                    "roleName": role.value
                },

                success: function (w) {

                    if (w) {

                        role_form.submit();

                    } else {

                        showToast("این نقش موجود است لطفا نقش دیگری را ثبت کنید");

                    }

                },

                error: function (w) {

                    showToast("بررسی نام نقش با خطا مواجه شد. دوباره تلاش کنید.");

                }

            });

        }


        // بازنشانی تعداد انتخاب‌ها
        role_form.addEventListener("reset", function () {

            setTimeout(updateSelectedCount, 0);

        });

        updateSelectedCount();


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
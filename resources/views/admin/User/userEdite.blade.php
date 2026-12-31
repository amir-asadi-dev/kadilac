

@extends("dashbord")
@section("content2")


{{-- استایل پیام --}}
<style>
    @keyframes toastEnter {
        from {
            opacity: 0;
            transform: translate(-50%, -20px);
        }
        to {
            opacity: 1;
            transform: translate(-50%, 0);
        }
    }

    @keyframes toastLeave {
        from {
            opacity: 1;
            transform: translate(-50%, 0);
        }
        to {
            opacity: 0;
            transform: translate(-50%, -20px);
        }
    }

    .toast-enter {
        animation: toastEnter .4s ease forwards;
    }

    .toast-leave {
        animation: toastLeave .4s ease forwards;
        pointer-events: none;
    }
</style>

{{-- نمایش پیام --}}
@if(session("message"))

    <div id="toastMessage"
         class="fixed top-3 sm:top-5
                left-1/2 lg:left-[calc(50%+144px)]
                z-[999999]
                w-[calc(100%-24px)]
                sm:w-[calc(100%-40px)]
                max-w-[420px]
                -translate-x-1/2
                overflow-hidden
                rounded-xl sm:rounded-2xl
                border border-emerald-100
                bg-white
                shadow-lg shadow-gray-900/10
                toast-enter">

        <div class="flex items-center gap-2.5 sm:gap-3 p-3 sm:p-4">

            {{-- آیکون --}}
            <div class="flex h-9 w-9 sm:h-11 sm:w-11 shrink-0
                        items-center justify-center
                        rounded-lg sm:rounded-xl
                        bg-emerald-50 text-emerald-600">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 sm:w-6 sm:h-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 13l4 4L19 7" />
                </svg>

            </div>

            {{-- متن پیام --}}
            <div class="min-w-0 flex-1">

                <p class="text-xs sm:text-sm font-bold
                          leading-6 sm:leading-7
                          break-words text-gray-800">

                    {{ session("message") }}

                </p>

            </div>

            {{-- دکمه بستن --}}
            <button type="button"
                    onclick="closeToast()"
                    aria-label="بستن پیام"
                    class="flex h-8 w-8 sm:h-9 sm:w-9 shrink-0
                           items-center justify-center
                           rounded-lg text-gray-400
                           transition hover:bg-gray-100
                           hover:text-gray-700
                           active:scale-95">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4 sm:w-5 sm:h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M6 18L18 6M6 6l12 12" />

                </svg>

            </button>

        </div>

        {{-- نوار پیشرفت --}}
        <div class="h-1 sm:h-1.5 w-full bg-emerald-100">

            <div id="toastProgress"
                 class="h-full w-full bg-emerald-500
                        transition-all duration-[4000ms]
                        ease-linear">
            </div>

        </div>

    </div>

@endif


{{-- جاوااسکریپت پیام --}}
<script>

    document.addEventListener("DOMContentLoaded", function () {

        const toast = document.getElementById("toastMessage");

        if (!toast) return;

        const progress = document.getElementById("toastProgress");

        // شروع نوار پیشرفت
        setTimeout(function () {

            if (progress) {
                progress.style.width = "0%";
            }

        }, 50);

        // بستن خودکار بعد از 4 ثانیه
        setTimeout(function () {

            closeToast();

        }, 4000);

    });


    // بستن پیام
    function closeToast() {

        const toast = document.getElementById("toastMessage");

        if (!toast || toast.classList.contains("toast-leave")) return;

        toast.classList.remove("toast-enter");

        toast.classList.add("toast-leave");

        setTimeout(function () {

            toast.remove();

        }, 400);

    }

</script>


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
<div id="toastMessage"
    class="hidden fixed top-5 left-3 right-3 sm:left-1/2 sm:right-auto sm:-translate-x-1/2
    z-[999999] sm:w-[420px] rounded-xl border bg-white p-4 shadow-2xl">

    <div class="flex items-center gap-3">

        <div id="toastIcon"
            class="w-10 h-10 shrink-0 rounded-full flex items-center justify-center">

            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>

        </div>

        <div class="flex-1 min-w-0">
            <p id="toastTitle" class="font-bold text-sm"></p>

            <p id="toastText" class="text-sm mt-1 text-slate-500 break-words"></p>
        </div>

        <button type="button" onclick="hideToast()"
            class="text-slate-400 hover:text-slate-700 transition">

            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>

        </button>

    </div>

    {{-- Progress --}}
    <div class="absolute bottom-0 right-0 left-0 h-1 overflow-hidden rounded-b-xl bg-slate-100">

        <div id="toastProgress"
            class="h-full w-full transition-all duration-[4000ms] ease-linear">
        </div>

    </div>

</div>


<div class="min-h-screen bg-[#f5f6fb] py-8 px-4" dir="rtl">

    <div class="max-w-3xl mx-auto">

        {{-- Header --}}
        <div class="mb-7">

            <div class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-2xl bg-[#e4063c]/10 flex items-center justify-center">

                    <svg class="w-6 h-6 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>

                </div>

                <div>

                    <h1 class="text-xl md:text-2xl font-bold text-[#0d101c]">
                        ویرایش کاربر
                    </h1>

                    <p class="text-sm text-[#9295a3] mt-1">
                        ویرایش اطلاعات حساب کاربری
                    </p>

                </div>

            </div>

        </div>


        {{-- Breadcrumb --}}
        <div class="flex flex-wrap items-center gap-2 text-sm text-[#9295a3] mb-5">

            <span>داشبورد</span>
            <span>/</span>
            <span>مدیریت کاربران</span>
            <span>/</span>
            <span class="text-[#e4063c] font-bold">ویرایش کاربر</span>

        </div>


        {{-- Form Card --}}
        <form action="{{ route('User.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm overflow-hidden">

            @csrf

            <input type="hidden" name="id" value="{{ $user->id }}">


            {{-- Card Header --}}
            <div class="px-5 md:px-7 py-5 border-b border-[#eeeeF2]">

                <h2 class="font-bold text-[#0d101c]">
                    اطلاعات کاربر
                </h2>

                <p class="text-xs text-[#9295a3] mt-1">
                    اطلاعات موردنظر را تغییر دهید و ذخیره کنید.
                </p>

            </div>


            <div class="p-5 md:p-7 space-y-6">


                {{-- Profile Image --}}
                <div>

                    <label class="block text-sm font-semibold text-[#263746] mb-3">
                        تصویر پروفایل
                    </label>

                    <label class="relative flex flex-col items-center justify-center
                        w-full h-44 rounded-2xl border-2 border-dashed
                        border-[#e7e7eb] bg-[#fafafd] cursor-pointer
                        hover:border-[#e4063c] hover:bg-[#fff8fa]
                        transition-all overflow-hidden group">

                        @if ($user->img)

                            <img src="{{ asset('storage/' . $user->img) }}"
                                alt="{{ $user->name }}"
                                class="absolute inset-0 w-full h-full object-contain p-3">

                            <div class="absolute inset-0 bg-black/40 opacity-0
                                group-hover:opacity-100 flex items-center
                                justify-center transition-all">

                                <span class="text-white text-sm font-semibold">
                                    تغییر تصویر
                                </span>

                            </div>

                        @else

                            <div class="flex flex-col items-center">

                                <div class="w-12 h-12 rounded-xl bg-[#e4063c]/10
                                    flex items-center justify-center mb-3">

                                    <svg class="w-6 h-6 text-[#e4063c]" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>

                                    </svg>

                                </div>

                                <p class="text-sm text-[#263746]">

                                    <span class="font-bold text-[#e4063c]">
                                        انتخاب تصویر
                                    </span>

                                    یا فایل را اینجا بکشید

                                </p>

                                <p class="text-xs text-[#9295a3] mt-2">
                                    PNG و JPG - حداکثر 2MB
                                </p>

                            </div>

                        @endif

                        <input type="file" name="img"
                            accept="image/png,image/jpeg" class="hidden">

                    </label>

                    @error('img')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror

                </div>


                <div class="border-t border-[#eeeeF2]"></div>


                {{-- Name and Family --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                    {{-- Name --}}
                    <div>

                        <label for="name" class="block text-sm font-semibold text-[#263746] mb-2">
                            نام
                        </label>

                        <input type="text" id="name" name="name"
                            value="{{ old('name', $user->name) }}"
                            placeholder="مثلاً: علی"
                            class="w-full px-4 py-3 rounded-xl border border-[#e7e7eb]
                            bg-[#f7f8fc] text-[#0d101c] text-sm
                            placeholder:text-[#b2b4bf]
                            outline-none focus:bg-white focus:border-[#e4063c]
                            focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                        @error('name')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror

                    </div>


                    {{-- Family --}}
                    <div>

                        <label for="family" class="block text-sm font-semibold text-[#263746] mb-2">
                            نام خانوادگی
                        </label>

                        <input type="text" id="family" name="family"
                            value="{{ old('family', $user->family) }}"
                            placeholder="مثلاً: محمدی"
                            class="w-full px-4 py-3 rounded-xl border border-[#e7e7eb]
                            bg-[#f7f8fc] text-[#0d101c] text-sm
                            placeholder:text-[#b2b4bf]
                            outline-none focus:bg-white focus:border-[#e4063c]
                            focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                        @error('family')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror

                    </div>


                    {{-- Phone --}}
                    <div>

                        <label for="phoneNumber" class="block text-sm font-semibold text-[#263746] mb-2">
                            شماره موبایل
                        </label>

                        <div class="relative">

                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#9295a3]">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>

                                </svg>

                            </span>

                            <input type="tel" id="phoneNumber" name="phoneNumber"
                                value="{{ old('phoneNumber', $user->phoneNumber) }}"
                                placeholder="09123456789" dir="ltr"
                                class="w-full pr-11 pl-4 py-3 rounded-xl border border-[#e7e7eb]
                                bg-[#f7f8fc] text-[#0d101c] text-sm
                                placeholder:text-[#b2b4bf]
                                outline-none focus:bg-white focus:border-[#e4063c]
                                focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                        </div>

                        @error('phoneNumber')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror

                    </div>


                    {{-- National Code --}}
                    <div>

                        <label for="nationalCode" class="block text-sm font-semibold text-[#263746] mb-2">
                            کد ملی
                        </label>

                        <input type="text" id="nationalCode" name="nationalCode"
                            value="{{ old('nationalCode', $user->nationalCode) }}"
                            placeholder="xxxxxxxxxx" dir="ltr" maxlength="10"
                            class="w-full px-4 py-3 rounded-xl border border-[#e7e7eb]
                            bg-[#f7f8fc] text-[#0d101c] text-sm
                            placeholder:text-[#b2b4bf]
                            outline-none focus:bg-white focus:border-[#e4063c]
                            focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                        @error('nationalCode')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror

                    </div>


                    {{-- Email --}}
                    <div class="md:col-span-2">

                        <label for="email" class="block text-sm font-semibold text-[#263746] mb-2">
                            ایمیل
                        </label>

                        <div class="relative">

                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#9295a3]">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>

                                </svg>

                            </span>

                            <input type="email" id="email" name="email"
                                value="{{ old('email', $user->email) }}"
                                placeholder="example@email.com" dir="ltr"
                                class="w-full pr-11 pl-4 py-3 rounded-xl border border-[#e7e7eb]
                                bg-[#f7f8fc] text-[#0d101c] text-sm
                                placeholder:text-[#b2b4bf]
                                outline-none focus:bg-white focus:border-[#e4063c]
                                focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                        </div>

                        @error('email')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror

                    </div>


                    {{-- Password --}}
                    <div class="md:col-span-2">

                        <label for="password" class="block text-sm font-semibold text-[#263746] mb-2">

                            رمز عبور

                            <span class="text-xs font-normal text-[#9295a3]">
                                (اختیاری)
                            </span>

                        </label>

                        <div class="relative">

                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#9295a3]">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>

                                </svg>

                            </span>

                            <input type="password" id="password" name="password"
                                placeholder="در صورت تمایل پر کنید" dir="ltr"
                                class="w-full pr-11 pl-12 py-3 rounded-xl border border-[#e7e7eb]
                                bg-[#f7f8fc] text-[#0d101c] text-sm
                                placeholder:text-[#b2b4bf]
                                outline-none focus:bg-white focus:border-[#e4063c]
                                focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                            <button type="button"
                                onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 left-0 flex items-center pl-3
                                text-[#9295a3] hover:text-[#e4063c] transition-colors">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>

                                </svg>

                            </button>

                        </div>

                        <p class="text-xs text-[#9295a3] mt-2">
                            اگر نمی‌خواهید رمز عبور تغییر کند، این فیلد را خالی بگذارید.
                        </p>

                        @error('password')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror

                    </div>


                    {{-- Role --}}
                    <div class="md:col-span-2">

                        <label for="role" class="block text-sm font-semibold text-[#263746] mb-2">
                            نقش کاربر
                        </label>

                        <div class="relative">

                            <select name="role" id="role"
                                class="w-full appearance-none px-4 py-3 rounded-xl
                                border border-[#e7e7eb] bg-[#f7f8fc]
                                text-[#0d101c] text-sm cursor-pointer
                                outline-none focus:bg-white focus:border-[#e4063c]
                                focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                                @foreach ($roles as $role)

                                    <option value="{{ $role->id }}"
                                        {{ old('role', $user->role_id) == $role->id ? 'selected' : '' }}>

                                        {{ $role->title }}

                                    </option>

                                @endforeach

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-4 text-[#9295a3]">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M19 9l-7 7-7-7"/>

                                </svg>

                            </div>

                        </div>

                        @error('role')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror

                    </div>

                </div>


                {{-- Footer Buttons --}}
                <div class="px-5 md:px-7 py-5 bg-[#fafafd] border-t border-[#eeeeF2]
                    flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                    <a href="{{ url()->previous() }}"
                        class="w-full sm:w-auto px-7 py-3 rounded-xl border border-[#e7e7eb]
                        bg-white text-[#263746] text-sm font-semibold text-center
                        hover:bg-[#f5f6fb] transition-all">

                        انصراف

                    </a>

                    <button type="submit"
                        class="w-full sm:w-auto px-9 py-3 rounded-xl
                        bg-[#e4063c] text-white text-sm font-bold
                        hover:bg-[#c90034] shadow-lg shadow-[#e4063c]/20
                        transition-all active:scale-[0.98]">

                        ذخیره تغییرات

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>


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


    // نمایش و مخفی کردن رمز عبور
    function togglePassword(fieldId, btn) {

        const input = document.getElementById(fieldId);

        input.type = input.type === 'password' ? 'text' : 'password';

        btn.classList.toggle('text-[#e4063c]');

    }


    // پیام موفقیت لاراول
    @if(session('success'))

        showToast(@json(session('success')), "success");

    @endif


    // پیام خطای اعتبارسنجی لاراول
    @if($errors->any())

        showToast(@json($errors->first()), "error");

    @endif

</script>

@endsection

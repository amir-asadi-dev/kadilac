@extends("dashbord")

@section("content2")
    <div class="min-h-screen bg-[#f5f6fb] px-3 py-5 sm:px-5 sm:py-7 mb-20" dir="rtl">
        <main class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-5 items-start">

            {{-- کارت پروفایل --}}
            <aside class="order-first space-y-5">

                <div class="rounded-2xl bg-white border border-[#e7e7eb] shadow-sm p-5 sm:p-6 text-center">

                    <div class="relative w-36 h-36 sm:w-40 sm:h-40 mx-auto">

                        @if (!$user->img)
                            <img id="avatar" src="{{ asset('assets/img/user.jpg') }}" alt="تصویر پروفایل"
                                class="w-full h-full rounded-full object-cover border-4 border-[#e4063c]/10 shadow-sm">
                        @else
                            <img id="avatar" src="{{ asset('storage/' . $user->img) }}" alt="تصویر پروفایل"
                                class="w-full h-full rounded-full object-cover border-4 border-[#e4063c]/10 shadow-sm">
                        @endif

                        <input id="file" type="file" accept="image/*" class="hidden">
                    </div>

                    <h1 class="mt-5 text-xl sm:text-2xl font-extrabold text-[#0d101c]">
                        {{ $user->name ?: 'کاربر' }}
                        {{ $user->family }}
                    </h1>

                    <p class="text-sm text-[#9295a3] mt-2">
                        پروفایل کاربری
                    </p>

                    <div class="mt-5 pt-5 border-t border-[#e7e7eb]">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-[#9295a3]">شماره موبایل</span>
                            <span class="font-bold text-[#263746]" dir="ltr">
                                {{ $user->phoneNumber ?: 'ثبت نشده' }}
                            </span>
                        </div>
                    </div>

                </div>

                <div class="rounded-2xl bg-white border border-[#e7e7eb] shadow-sm p-4">
                    <div class="flex items-start gap-3 rounded-xl bg-[#e4063c]/5 p-4">
                        <div class="w-9 h-9 shrink-0 rounded-xl bg-[#e4063c]/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 11v6m0-10v.01" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#263746]">نکته امنیتی</h3>
                            <p class="text-xs text-[#9295a3] leading-6 mt-1">
                                برای امنیت بیشتر حساب خود، اطلاعات کاربری و رمز عبورتان را به‌روز نگه دارید.
                            </p>
                        </div>
                    </div>
                </div>

            </aside>

            {{-- محتوای پروفایل --}}
            <section class="rounded-2xl bg-white border border-[#e7e7eb] shadow-sm min-w-0 overflow-hidden">

                {{-- تب ها --}}
                <div role="tablist" class="grid grid-cols-3 border-b border-[#e7e7eb] px-1 sm:px-3">

                    <button type="button" role="tab" data-tab="info" aria-selected="true"
                        class="tab-btn flex flex-col sm:flex-row items-center justify-center gap-2 px-2 py-4 text-xs sm:text-sm font-bold text-[#e4063c] border-b-[3px] border-[#e4063c] transition">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="7" r="4" />
                            <path d="M4 21c0-4 3.5-6 8-6s8 2 8 6Z" />
                        </svg>
                        اطلاعات شخصی
                    </button>

                    <button type="button" role="tab" data-tab="pass" aria-selected="false"
                        class="tab-btn flex flex-col sm:flex-row items-center justify-center gap-2 px-2 py-4 text-xs sm:text-sm font-bold text-[#9295a3] border-b-[3px] border-transparent transition">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <rect x="5" y="11" width="14" height="10" rx="2" />
                            <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                        </svg>
                        تغییر رمز عبور
                    </button>

                    <button type="button" role="tab" data-tab="notify" aria-selected="false"
                        class="tab-btn flex flex-col sm:flex-row items-center justify-center gap-2 px-2 py-4 text-xs sm:text-sm font-bold text-[#9295a3] border-b-[3px] border-transparent transition">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path d="M6 16V10a6 6 0 0 1 12 0v6l2 2H4Zm4 5h4" />
                        </svg>
                        اعلان‌ها
                    </button>

                </div>

                <div class="p-4 sm:p-6 lg:p-8">

                    {{-- اطلاعات شخصی --}}
                    <div id="info" class="panel">

                        <div class="mb-6">
                            <h2 class="text-lg sm:text-xl font-extrabold text-[#0d101c]">
                                اطلاعات کاربری
                            </h2>
                            <p class="text-xs text-[#9295a3] mt-2">
                                اطلاعات ثبت‌شده در حساب کاربری شما
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div class="rounded-xl border border-[#e7e7eb] overflow-hidden">
                                <label
                                    class="block px-4 py-3 text-xs font-bold text-[#9295a3] bg-[#f7f8fc] border-b border-[#e7e7eb]">
                                    نام
                                </label>
                                <div class="px-4 py-4 text-sm font-bold text-[#263746]">
                                    {{ $user->name ?: 'ثبت نشده' }}
                                </div>
                            </div>

                            <div class="rounded-xl border border-[#e7e7eb] overflow-hidden">
                                <label
                                    class="block px-4 py-3 text-xs font-bold text-[#9295a3] bg-[#f7f8fc] border-b border-[#e7e7eb]">
                                    نام خانوادگی
                                </label>
                                <div class="px-4 py-4 text-sm font-bold text-[#263746]">
                                    {{ $user->family ?: 'ثبت نشده' }}
                                </div>
                            </div>

                            <div class="rounded-xl border border-[#e7e7eb] overflow-hidden">
                                <label
                                    class="block px-4 py-3 text-xs font-bold text-[#9295a3] bg-[#f7f8fc] border-b border-[#e7e7eb]">
                                    شماره موبایل
                                </label>
                                <div class="px-4 py-4 text-sm font-bold text-[#263746]" dir="ltr">
                                    {{ $user->phoneNumber ?: 'ثبت نشده' }}
                                </div>
                            </div>

                            <div class="rounded-xl border border-[#e7e7eb] overflow-hidden">
                                <label
                                    class="block px-4 py-3 text-xs font-bold text-[#9295a3] bg-[#f7f8fc] border-b border-[#e7e7eb]">
                                    ایمیل
                                </label>
                                <div class="px-4 py-4 text-sm font-bold text-[#263746]" dir="ltr">
                                    {{ $user->email ?: 'ثبت نشده' }}
                                </div>
                            </div>

                            <div class="rounded-xl border border-[#e7e7eb] overflow-hidden">
                                <label
                                    class="block px-4 py-3 text-xs font-bold text-[#9295a3] bg-[#f7f8fc] border-b border-[#e7e7eb]">
                                    کد ملی
                                </label>
                                <div class="px-4 py-4 text-sm font-bold text-[#263746]" dir="ltr">
                                    {{ $user->nationalCode ?: 'ثبت نشده' }}
                                </div>
                            </div>

                        </div>

                        <div class="mt-7">
                            <a href="{{ route('User.editeProfile', ['id' => Auth::user()->id]) }}"
                                class="inline-flex items-center justify-center gap-2 w-full sm:w-auto rounded-xl bg-[#e4063c] hover:bg-[#c90034] text-white font-bold px-8 py-3.5 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4Z" />
                                </svg>
                                ویرایش پروفایل
                            </a>
                        </div>

                    </div>

                    {{-- تغییر رمز عبور --}}
                    <div id="pass" class="panel hidden">

                        <div class="mb-6">
                            <h2 class="text-lg sm:text-xl font-extrabold text-[#0d101c]">
                                تغییر رمز عبور
                            </h2>
                            <p class="text-xs text-[#9295a3] mt-2">
                                برای تغییر رمز عبور از بخش ویرایش پروفایل استفاده کنید.
                            </p>
                        </div>

                        <div class="rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] p-4 sm:p-5">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-[#e4063c]/10 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#e4063c]" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2">
                                        <rect x="4" y="11" width="16" height="10" rx="2" />
                                        <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-sm text-[#263746]">
                                        رمز عبور خود را مدیریت کنید
                                    </h3>
                                    <p class="text-xs text-[#9295a3] leading-6 mt-2">
                                        برای ثبت رمز جدید، وارد صفحه ویرایش پروفایل شوید و رمز عبور جدید را در قسمت مربوطه
                                        وارد کنید.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('User.editeProfile', ['id' => Auth::user()->id]) }}"
                                class="inline-flex items-center justify-center gap-2 mt-5 w-full sm:w-auto rounded-xl bg-[#e4063c] hover:bg-[#c90034] text-white font-bold px-7 py-3 transition">
                                ویرایش رمز عبور
                            </a>
                        </div>

                    </div>

                    {{-- تنظیمات اعلان --}}
                    <div id="notify" class="panel hidden">

                        <div class="mb-6">
                            <h2 class="text-lg sm:text-xl font-extrabold text-[#0d101c]">
                                تنظیمات اعلان‌ها
                            </h2>
                            <p class="text-xs text-[#9295a3] mt-2">
                                مدیریت اعلان‌های حساب کاربری
                            </p>
                        </div>

                        <div class="rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] p-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-[#e4063c]/10 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#e4063c]" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2">
                                        <path d="M6 16V10a6 6 0 0 1 12 0v6l2 2H4Zm4 5h4" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-sm text-[#263746]">
                                        تنظیمات اعلان هنوز فعال نشده است
                                    </h3>
                                    <p class="text-xs text-[#9295a3] leading-6 mt-2">
                                        در حال حاضر تنظیمات اعلان ایمیلی و پیامکی در این صفحه ذخیره نمی‌شوند.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <p id="msg" role="status" class="mt-4 text-sm font-medium"></p>

                </div>
            </section>

        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const tabs = document.querySelectorAll('[data-tab]');
            const panels = document.querySelectorAll('.panel');
            const msg = document.getElementById('msg');

            function clearMsg() {
                msg.textContent = '';
                msg.className = 'mt-4 text-sm font-medium';
            }

            tabs.forEach(button => {
                button.addEventListener('click', function () {

                    tabs.forEach(tab => {
                        const selected = tab === button;

                        tab.setAttribute('aria-selected', selected);

                        tab.classList.toggle('text-[#e4063c]', selected);
                        tab.classList.toggle('border-[#e4063c]', selected);

                        tab.classList.toggle('text-[#9295a3]', !selected);
                        tab.classList.toggle('border-transparent', !selected);
                    });

                    panels.forEach(panel => {
                        panel.classList.toggle('hidden', panel.id !== button.dataset.tab);
                    });

                    clearMsg();
                });
            });

            // پیش نمایش عکس پروفایل
            const file = document.getElementById('file');

            file.addEventListener('change', function (e) {

                const selectedFile = e.target.files[0];

                if (!selectedFile) return;

                if (!selectedFile.type.startsWith('image/')) {
                    e.target.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (event) {
                    document.getElementById('avatar').src = event.target.result;
                };

                reader.readAsDataURL(selectedFile);
            });

        });
    </script>
@endsection
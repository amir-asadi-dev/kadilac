
@extends("dashbord")

@section("content2")

    {{-- Toast Message --}}
    <div id="messageBox"
         class="fixed top-5 left-0 right-0 mx-auto z-[999999]
                w-[calc(100%-24px)] max-w-md
                -translate-y-[150%] opacity-0
                rounded-2xl border border-emerald-200
                bg-white p-4 shadow-2xl
                flex items-center gap-3
                transition-all duration-500 pointer-events-none">

        <div class="w-10 h-10 shrink-0 rounded-full bg-emerald-100
                    text-emerald-600 flex items-center justify-center">

            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>

        </div>

        <div class="flex-1 min-w-0">
            <p class="font-bold text-sm text-emerald-800">
                عملیات موفق
            </p>

            <p id="messageText"
               class="text-sm mt-1 text-emerald-700 break-words">
            </p>
        </div>

        <button type="button"
                onclick="hideMessage()"
                class="text-emerald-600 hover:text-emerald-800 transition">

            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>

        </button>

    </div>

    @php
        $totalUsers = $users->count();
        $activeUsers = $users->where('active', 1)->count();
        $blockedUsers = $totalUsers - $activeUsers;
    @endphp

    <div class="min-h-screen bg-[#f5f6fb] p-3 sm:p-5" dir="rtl">

        <div class="max-w-[1500px] mx-auto space-y-5">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-[#0d101c]">
                        مدیریت کاربران
                    </h1>

                    <p class="text-sm text-[#9295a3] mt-1">
                        مشاهده، جستجو و مدیریت کاربران سیستم
                    </p>
                </div>

                <a href="{{ route('User.userCreate') }}"
                   id="add"
                   class="inline-flex items-center justify-center gap-2
                          rounded-xl bg-[#e4063c] text-white font-bold
                          px-5 py-3 text-sm hover:bg-[#c90034]
                          shadow-lg shadow-[#e4063c]/20 transition-all">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>

                    افزودن کاربر جدید
                </a>

            </div>

            {{-- Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                {{-- Total --}}
                <div class="bg-white rounded-2xl border border-[#e7e7eb]
                            p-5 shadow-sm flex items-center gap-4">

                    <div class="w-14 h-14 rounded-2xl bg-blue-50
                                flex items-center justify-center shrink-0">

                        <img src="{{ asset('assets/img/users-blue.svg') }}"
                             alt="" class="w-8 h-8">

                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#9295a3]">
                            کل کاربران
                        </p>

                        <p class="text-2xl font-extrabold text-[#0d101c] mt-1">
                            {{ number_format($totalUsers) }}
                        </p>
                    </div>

                </div>

                {{-- Active --}}
                <div class="bg-white rounded-2xl border border-[#e7e7eb]
                            p-5 shadow-sm flex items-center gap-4">

                    <div class="w-14 h-14 rounded-2xl bg-emerald-50
                                flex items-center justify-center shrink-0">

                        <img src="{{ asset('assets/img/active.svg') }}"
                             alt="" class="w-8 h-8">

                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#9295a3]">
                            کاربران فعال
                        </p>

                        <p class="text-2xl font-extrabold text-emerald-600 mt-1">
                            {{ number_format($activeUsers) }}
                        </p>
                    </div>

                </div>

                {{-- Blocked --}}
                <div class="bg-white rounded-2xl border border-[#e7e7eb]
                            p-5 shadow-sm flex items-center gap-4">

                    <div class="w-14 h-14 rounded-2xl bg-[#fff0f3]
                                flex items-center justify-center shrink-0">

                        <img src="{{ asset('assets/img/blocked.svg') }}"
                             alt="" class="w-8 h-8">

                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#9295a3]">
                            کاربران مسدود
                        </p>

                        <p class="text-2xl font-extrabold text-[#e4063c] mt-1">
                            {{ number_format($blockedUsers) }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- Users Table Card --}}
            <section class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm overflow-hidden">

                {{-- Search Header --}}
                <div class="p-4 sm:p-5 border-b border-[#eeeeF2]
                            flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <h2 class="font-bold text-[#0d101c]">
                            لیست کاربران
                        </h2>

                        <p class="text-xs text-[#9295a3] mt-1">
                            فهرست تمام کاربران ثبت‌شده در سیستم
                        </p>
                    </div>

                    <div class="relative w-full md:max-w-sm">

                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#9295a3]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>

                        <input type="text" id="search"
                               placeholder="جستجوی نام، موبایل یا نقش..."
                               class="w-full pr-10 pl-4 py-3 rounded-xl border border-[#e7e7eb]
                                      bg-[#f7f8fc] text-[#0d101c] text-sm
                                      placeholder:text-[#b2b4bf]
                                      outline-none focus:bg-white focus:border-[#e4063c]
                                      focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                    </div>

                </div>

                {{-- Desktop Table --}}
                <div class="hidden lg:block overflow-x-auto">

                    <table class="w-full text-center whitespace-nowrap">

                        <thead class="bg-[#fafafd] text-[#9295a3] text-xs">
                            <tr>

                                <th class="p-4">
                                    <label class="inline-flex items-center gap-2">
                                        انتخاب

                                        <input id="all" type="checkbox"
                                               aria-label="انتخاب همه"
                                               class="w-4 h-4 accent-[#e4063c] cursor-pointer">
                                    </label>
                                </th>

                                <th class="p-4">ردیف</th>
                                <th class="p-4">تصویر</th>
                                <th class="p-4">نام و نام خانوادگی</th>
                                <th class="p-4">شماره موبایل</th>
                                <th class="p-4">نقش کاربری</th>
                                <th class="p-4">تاریخ عضویت</th>
                                <th class="p-4">عملیات</th>

                            </tr>
                        </thead>

                        <tbody id="rows">

                            @foreach ($users as $user)

                                @php
                                    $userRole = $user->roles->first();
                                @endphp

                                <tr class="border-b border-[#eeeeF2] hover:bg-[#fafafd] transition-colors"
                                    data-search="{{ $user->name }} {{ $user->family }} {{ $user->phoneNumber }} {{ $userRole->title ?? '' }}">

                                    {{-- Select --}}
                                    <td class="p-4">
                                        <input type="checkbox"
                                               data-id="{{ $user->id }}"
                                               aria-label="انتخاب {{ $user->name }}"
                                               class="userCheckbox w-4 h-4 accent-[#e4063c] cursor-pointer">
                                    </td>

                                    {{-- Number --}}
                                    <td class="p-4 text-sm text-[#9295a3]">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- Image --}}
                                    <td class="p-4">
                                        @if ($user->img)

                                            <img src="{{ asset('storage/' . $user->img) }}"
                                                 alt="{{ $user->name }}"
                                                 class="w-11 h-11 mx-auto rounded-xl object-cover border border-[#e7e7eb]">

                                        @else

                                            <div class="w-11 h-11 mx-auto rounded-xl bg-[#fff0f3]
                                                        flex items-center justify-center
                                                        font-bold text-[#e4063c]">

                                                {{ mb_substr($user->name ?? 'U', 0, 1) }}

                                            </div>

                                        @endif
                                    </td>

                                    {{-- Name --}}
                                    <td class="p-4">
                                        <span class="font-semibold text-sm text-[#263746]">
                                            {{ $user->name }} {{ $user->family }}
                                        </span>
                                    </td>

                                    {{-- Phone --}}
                                    <td class="p-4 text-sm text-[#263746]">
                                        <span dir="ltr">
                                            {{ $user->phoneNumber ?? '---' }}
                                        </span>
                                    </td>

                                    {{-- Role --}}
                                    <td class="p-4">
                                        <span class="inline-block rounded-lg px-3 py-1.5 text-xs font-semibold
                                            {{ $userRole ? 'bg-[#fff0f3] text-[#e4063c]' : 'bg-slate-100 text-slate-500' }}">

                                            {{ $userRole->title ?? 'بدون نقش' }}

                                        </span>
                                    </td>

                                    {{-- Date --}}
                                    <td class="p-4 text-sm text-[#9295a3]">
                                        {{ $user->created_at ? $user->created_at->format('Y/m/d') : '---' }}
                                    </td>

                                    {{-- Actions --}}
                                    <td class="p-4">

                                        <span class="inline-flex items-center gap-2">

                                            <!-- {{-- View --}}
                                            <button type="button"
                                                    data-action="view"
                                                    data-name="{{ $user->name }} {{ $user->family }}"
                                                    class="grid place-items-center w-9 h-9 rounded-xl
                                                           bg-[#f1f2f6] hover:bg-[#e7e8ee] transition"
                                                    title="مشاهده">

                                                <img src="{{ asset('assets/img/eye.svg') }}"
                                                     alt="" class="w-5 h-5">

                                            </button> -->

                                            

                                                <a href="{{ route('User.delete', ['id' => $user->id]) }}"
                                                   class="deleteUser grid place-items-center w-9 h-9
                                                          rounded-xl bg-[#fff0f3] hover:bg-[#ffe0e7] transition"
                                                   title="حذف">

                                                    <img src="{{ asset('assets/img/trash.svg') }}"
                                                         alt="" class="w-5 h-5">

                                                </a>

                                            

                                            

                                                <a href="{{ route('User.edite', ['id' => $user->id]) }}"
                                                   class="grid place-items-center w-9 h-9 rounded-xl
                                                          bg-[#f1f2f6] hover:bg-[#e7e8ee] transition"
                                                   title="ویرایش">

                                                    <img src="{{ asset('assets/img/edit.svg') }}"
                                                         alt="" class="w-5 h-5">

                                                </a>

                                            

                                        </span>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Mobile Cards --}}
                <div id="mobileRows" class="lg:hidden p-3 sm:p-4 space-y-3">

                    @foreach ($users as $user)

                        @php
                            $userRole = $user->roles->first();
                        @endphp

                        <div class="mobileUserCard rounded-2xl border border-[#e7e7eb]
                                    bg-white p-4 space-y-4"
                             data-search="{{ $user->name }} {{ $user->family }} {{ $user->phoneNumber }} {{ $userRole->title ?? '' }}">

                            <div class="flex items-center gap-3">

                                <input type="checkbox"
                                       data-id="{{ $user->id }}"
                                       aria-label="انتخاب {{ $user->name }}"
                                       class="userCheckbox w-4 h-4 accent-[#e4063c] cursor-pointer">

                                @if ($user->img)

                                    <img src="{{ asset('storage/' . $user->img) }}"
                                         alt="{{ $user->name }}"
                                         class="w-12 h-12 rounded-xl object-cover border border-[#e7e7eb]">

                                @else

                                    <div class="w-12 h-12 rounded-xl bg-[#fff0f3]
                                                flex items-center justify-center
                                                font-bold text-[#e4063c]">

                                        {{ mb_substr($user->name ?? 'U', 0, 1) }}

                                    </div>

                                @endif

                                <div class="flex-1 min-w-0">

                                    <p class="font-bold text-sm text-[#0d101c] truncate">
                                        {{ $user->name }} {{ $user->family }}
                                    </p>

                                    <p class="text-xs text-[#9295a3] mt-1" dir="ltr">
                                        {{ $user->phoneNumber ?? '---' }}
                                    </p>

                                </div>

                                <span class="text-xs rounded-lg px-2.5 py-1.5 font-semibold shrink-0
                                    {{ $userRole ? 'bg-[#fff0f3] text-[#e4063c]' : 'bg-slate-100 text-slate-500' }}">

                                    {{ $userRole->title ?? 'بدون نقش' }}

                                </span>

                            </div>

                            <div class="flex items-center justify-between border-t border-[#eeeeF2] pt-3">

                                <span class="text-xs text-[#9295a3]">

                                    تاریخ عضویت:

                                    {{ $user->created_at ? $user->created_at->format('Y/m/d') : '---' }}

                                </span>

                                <div class="flex items-center gap-2">

                                    <button type="button"
                                            data-action="view"
                                            data-name="{{ $user->name }} {{ $user->family }}"
                                            class="grid place-items-center w-9 h-9 rounded-xl
                                                   bg-[#f1f2f6] hover:bg-[#e7e8ee] transition"
                                            title="مشاهده">

                                        <img src="{{ asset('assets/img/eye.svg') }}"
                                             alt="" class="w-5 h-5">

                                    </button>

                                    @can("checkPermission_title", "حذف کاربر")

                                        <a href="{{ route('User.delete', ['id' => $user->id]) }}"
                                           class="deleteUser grid place-items-center w-9 h-9
                                                  rounded-xl bg-[#fff0f3] hover:bg-[#ffe0e7] transition"
                                           title="حذف">

                                            <img src="{{ asset('assets/img/trash.svg') }}"
                                                 alt="" class="w-5 h-5">

                                        </a>

                                    @endcan

                                    @can("checkPermission_title", "ویرایش کاربر")

                                        <a href="{{ route('User.edite', ['id' => $user->id]) }}"
                                           class="grid place-items-center w-9 h-9 rounded-xl
                                                  bg-[#f1f2f6] hover:bg-[#e7e8ee] transition"
                                           title="ویرایش">

                                            <img src="{{ asset('assets/img/edit.svg') }}"
                                                 alt="" class="w-5 h-5">

                                        </a>

                                    @endcan

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- Search Message --}}
                <p id="msg" role="status"
                   class="text-center text-sm text-[#9295a3] py-3">
                </p>

            </section>

        </div>

    </div>

    <script>

        const $ = id => document.getElementById(id);

        // نمایش پیام
        let messageTimer;

        function showMessage(message) {

            const box = $('messageBox');

            $('messageText').textContent = message;

            box.classList.remove('-translate-y-[150%]', 'opacity-0', 'pointer-events-none');

            box.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');

            clearTimeout(messageTimer);

            messageTimer = setTimeout(() => {
                hideMessage();
            }, 3000);

        }

        // مخفی کردن پیام
        function hideMessage() {

            const box = $('messageBox');

            box.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');

            box.classList.add('-translate-y-[150%]', 'opacity-0', 'pointer-events-none');

            clearTimeout(messageTimer);

        }

        // پیام Controller
        @if (session("message"))
            showMessage(@json(session("message")));
        @endif

        // جستجوی کاربران
        function renderSearch() {

            const q = $('search').value.trim().toLowerCase();

            const rows = [...$('rows').querySelectorAll('tr[data-search]')];

            const cards = [...$('mobileRows').querySelectorAll('.mobileUserCard')];

            let count = 0;

            rows.forEach(row => {

                const found = row.dataset.search.toLowerCase().includes(q);

                row.classList.toggle('hidden', !found);

            });

            cards.forEach(card => {

                const found = card.dataset.search.toLowerCase().includes(q);

                card.classList.toggle('hidden', !found);

                if (found) count++;

            });

            $('msg').textContent = count ? '' : 'کاربری پیدا نشد.';

            sync();

        }

        $('search').addEventListener('input', renderSearch);

        // انتخاب یک کاربر
        document.addEventListener('change', function(e) {

            if (!e.target.classList.contains('userCheckbox')) return;

            const id = e.target.dataset.id;

            document.querySelectorAll('.userCheckbox').forEach(c => {

                if (c.dataset.id === id) {
                    c.checked = e.target.checked;
                }

            });

            sync();

        });

        // انتخاب همه کاربران
        $('all').addEventListener('change', function(e) {

            const checked = e.target.checked;

            document.querySelectorAll('.userCheckbox').forEach(c => {

                const parent = c.closest('tr') || c.closest('.mobileUserCard');

                if (!parent || parent.classList.contains('hidden')) return;

                const id = c.dataset.id;

                document.querySelectorAll('.userCheckbox').forEach(item => {

                    if (item.dataset.id === id) {
                        item.checked = checked;
                    }

                });

            });

            sync();

        });

        // هماهنگ کردن انتخاب همه
        function sync() {

            const visibleCards = [...$('mobileRows').querySelectorAll('.mobileUserCard')]
                .filter(card => !card.classList.contains('hidden'));

            const visibleIds = visibleCards.map(card => {
                return card.querySelector('.userCheckbox').dataset.id;
            });

            const selectedIds = visibleIds.filter(id => {

                const checkboxes = [...document.querySelectorAll('.userCheckbox')];

                return checkboxes.some(c => c.dataset.id === id && c.checked);

            });

            $('all').checked = visibleIds.length > 0 &&
                selectedIds.length === visibleIds.length;

        }

        // تأیید حذف کاربر
        document.addEventListener('click', function(e) {

            const deleteLink = e.target.closest('.deleteUser');

            if (!deleteLink) return;

            if (!confirm('آیا از حذف این کاربر مطمئن هستید؟')) {
                e.preventDefault();
            }

        });

        // دکمه مشاهده
        document.addEventListener('click', function(e) {

            const button = e.target.closest('button[data-action="view"]');

            if (!button) return;

            $('msg').textContent = 'مشاهده اطلاعات: ' + button.dataset.name;

        });

    </script>

@endsection


@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-6 sm:px-6 lg:px-8 mb-30 lg:mb-6">

    {{-- عنوان صفحه --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-bold text-[#0d101c] sm:text-2xl">
                مدیریت کاربران
            </h1>
            <p class="mt-2 text-sm text-[#9295a3]">
                مشاهده، جستجو و مدیریت کاربران سیستم
            </p>
        </div>

        @can("checkPermission_title", "افزودن کاربران")
            <a href="{{ route('User.userCreate') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#c90034]">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="20" height="20"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M12 5v14"/>
                    <path d="M5 12h14"/>
                </svg>

                افزودن کاربر جدید
            </a>
        @endcan
    </div>

    {{-- آمار کاربران --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- کل کاربران --}}
        <div class="rounded-2xl border border-[#e7e7eb] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-[#9295a3]">تمام کاربران</p>
                    <h3 class="mt-2 text-2xl font-bold text-[#0d101c]">
                        {{ $totalUsers ?? $users->count() }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="25" height="25"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="10" cy="7" r="4"/>
                        <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- کاربران فعال --}}
        <div class="rounded-2xl border border-[#e7e7eb] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-[#9295a3]">کاربران فعال</p>
                    <h3 class="mt-2 text-2xl font-bold text-green-600">
                        {{ $activeUsers ?? 0 }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="25" height="25"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- کاربران مسدود --}}
        <div class="rounded-2xl border border-[#e7e7eb] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-[#9295a3]">کاربران مسدود</p>
                    <h3 class="mt-2 text-2xl font-bold text-red-600">
                        {{ $blockedUsers ?? 0 }}
                    </h3>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="25" height="25"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="m15 9-6 6"/>
                        <path d="m9 9 6 6"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- پیام موفقیت --}}
    @if(session("message"))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session("message") }}
        </div>
    @endif

    {{-- جدول کاربران --}}
    <div class="overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

        {{-- جستجو --}}
        <div class="flex flex-col gap-4 border-b border-[#e7e7eb] p-4 sm:flex-row sm:items-center sm:justify-between">

            <div class="relative w-full sm:max-w-sm">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="19" height="19"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     class="absolute right-3 top-1/2 -translate-y-1/2 text-[#9295a3]">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                </svg>

                <input
                    type="text"
                    id="search"
                    placeholder="جستجوی نام، موبایل یا ایمیل..."
                    class="w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] py-3 pr-10 pl-10 text-sm text-[#0d101c] outline-none transition placeholder:text-[#9295a3] focus:border-[#e4063c] focus:ring-2 focus:ring-[#e4063c]/10"
                >

                <button
                    type="button"
                    id="clearSearch"
                    title="پاک کردن جستجو"
                    class="absolute left-3 top-1/2 hidden -translate-y-1/2 text-[#9295a3] transition hover:text-red-500">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="17" height="17"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>

            </div>

            <div class="flex items-center justify-between gap-3 text-sm text-[#9295a3] sm:justify-end">

                <span>
                    تعداد نمایش:
                    <strong id="visibleCount" class="text-[#0d101c]">
                        {{ $users->count() }}
                    </strong>
                </span>

                <button
                    type="button"
                    id="clearSelected"
                    class="hidden rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100">
                    لغو انتخاب‌ها
                </button>

            </div>

        </div>

        {{-- تعداد انتخاب شده --}}
        <div id="selectedBox" class="hidden border-b border-[#e7e7eb] bg-red-50 px-4 py-3">
            <span class="text-sm text-red-700">
                تعداد کاربران انتخاب شده:
                <strong id="selectedCount">0</strong>
            </span>
        </div>

        {{-- جدول --}}
        <div class="block w-full overflow-x-auto">

            <table class="w-full min-w-[1100px] text-right">

                <thead class="bg-[#fafafd] text-xs font-bold text-[#9295a3]">
                    <tr>
                        <th class="w-14 px-4 py-4 text-center">
                            <input
                                type="checkbox"
                                id="all"
                                class="h-4 w-4 cursor-pointer rounded border-gray-300 accent-[#e4063c]"
                            >
                        </th>

                        <th class="px-4 py-4">کاربر</th>
                        <th class="px-4 py-4">شماره موبایل</th>
                        <th class="px-4 py-4">ایمیل</th>
                        <th class="px-4 py-4">نقش</th>
                        <th class="px-4 py-4">وضعیت</th>
                        <th class="px-4 py-4 text-center">عملیات</th>
                    </tr>
                </thead>

                <tbody id="rows" class="divide-y divide-[#f0f0f3]">

                    @forelse($users as $user)

                        <tr
                            class="userRow transition hover:bg-[#fafafd]"
                            data-search="{{ mb_strtolower(($user->name ?? '') . ' ' . ($user->family ?? '') . ' ' . ($user->phoneNumber ?? '') . ' ' . ($user->email ?? ''), 'UTF-8') }}"
                        >

                            {{-- انتخاب کاربر --}}
                            <td class="px-4 py-4 text-center">
                                <input
                                    type="checkbox"
                                    class="userCheckbox h-4 w-4 cursor-pointer rounded border-gray-300 accent-[#e4063c]"
                                    data-id="{{ $user->id }}"
                                >
                            </td>

                            {{-- مشخصات --}}
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-red-50 text-sm font-bold text-[#e4063c]">

                                        @if(!empty($user->img))
                                            <img
                                                src="{{ asset('storage/' . $user->img) }}"
                                                alt="{{ $user->name }}"
                                                class="h-full w-full object-cover"
                                            >
                                        @else
                                            {{ mb_substr($user->name ?? 'U', 0, 1) }}
                                        @endif

                                    </div>

                                    <div>
                                        <p class="whitespace-nowrap text-sm font-bold text-[#0d101c]">
                                            {{ $user->name }} {{ $user->family }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#9295a3]">
                                            شناسه: {{ $user->id }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- موبایل --}}
                            <td class="px-4 py-4 text-sm text-[#263746]">
                                {{ $user->phoneNumber ?? '---' }}
                            </td>

                            {{-- ایمیل --}}
                            <td class="px-4 py-4 text-sm text-[#263746]">
                                {{ $user->email ?? '---' }}
                            </td>

                            {{-- نقش --}}
                            <td class="px-4 py-4">
                                @php
                                    $userRole = $user->roles->first();
                                @endphp

                                @if($userRole)
                                    <span class="inline-flex whitespace-nowrap rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-600">
                                        {{ $userRole->title }}
                                    </span>
                                @else
                                    <span class="text-xs text-[#9295a3]">
                                        بدون نقش
                                    </span>
                                @endif
                            </td>

                            {{-- وضعیت --}}
                            <td class="px-4 py-4">
                                @if(isset($user->is_active) && $user->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-green-50 px-3 py-1.5 text-xs font-bold text-green-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        فعال
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        غیرفعال
                                    </span>
                                @endif
                            </td>

                            {{-- عملیات --}}
                            <td class="px-4 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    {{-- مشاهده --}}
                                    @can("checkPermission_title", "سینگل کاربران")
                                        <a
                                            href="{{ route('User.single', $user->id) }}"
                                            title="مشاهده کاربر"
                                            aria-label="مشاهده کاربر"
                                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition hover:bg-blue-100">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 width="18" height="18"
                                                 viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="1.8"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">
                                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>

                                        </a>
                                    @endcan

                                    {{-- ویرایش --}}
                                    @can("checkPermission_title", "ویرایش کاربران")
                                        <a
                                            href="{{ route('User.edite', $user->id) }}"
                                            title="ویرایش کاربر"
                                            aria-label="ویرایش کاربر"
                                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600 transition hover:bg-amber-100">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 width="18" height="18"
                                                 viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="1.8"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                            </svg>

                                        </a>
                                    @endcan

                                    {{-- حذف --}}
                                    @can("checkPermission_title", "حذف کاربران")
                                        <a
                                            href="{{ route('User.delete', $user->id) }}"
                                            onclick="return confirm('آیا از حذف این کاربر مطمئن هستید؟')"
                                            title="حذف کاربر"
                                            aria-label="حذف کاربر"
                                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600 transition hover:bg-red-100">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 width="18" height="18"
                                                 viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="1.8"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">
                                                <path d="M3 6h18"/>
                                                <path d="M8 6V4h8v2"/>
                                                <path d="m19 6-1 14H6L5 6"/>
                                                <path d="M10 11v5"/>
                                                <path d="M14 11v5"/>
                                            </svg>

                                        </a>
                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">

                                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="28" height="28"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                            <circle cx="10" cy="7" r="4"/>
                                            <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                        </svg>
                                    </div>

                                    <p class="text-sm font-bold text-[#263746]">
                                        هنوز کاربری ثبت نشده است
                                    </p>

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- نتیجه جستجوی خالی --}}
        <div id="emptySearch" class="hidden px-4 py-12 text-center">
            <p class="text-sm font-medium text-[#9295a3]">
                کاربری با این مشخصات پیدا نشد.
            </p>
        </div>

    </div>

</div>

{{-- JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('search');
    const clearSearch = document.getElementById('clearSearch');
    const visibleCount = document.getElementById('visibleCount');

    const all = document.getElementById('all');
    const selectedBox = document.getElementById('selectedBox');
    const selectedCount = document.getElementById('selectedCount');
    const clearSelected = document.getElementById('clearSelected');
    const emptySearch = document.getElementById('emptySearch');

    const rows = document.querySelectorAll('#rows .userRow');

    // جستجوی کاربران
    function updateSearch() {

        const value = search.value.trim().toLowerCase();
        let count = 0;

        rows.forEach(function (row) {

            const text = row.dataset.search || '';
            const matched = text.includes(value);

            row.style.display = matched ? '' : 'none';

            if (matched) {
                count++;
            } else {
                const checkbox = row.querySelector('.userCheckbox');

                if (checkbox) {
                    checkbox.checked = false;
                }
            }

        });

        visibleCount.textContent = count;

        clearSearch.classList.toggle('hidden', value === '');
        emptySearch.classList.toggle('hidden', count !== 0);

        updateSelected();
    }

    // بروزرسانی انتخاب‌ها
    function updateSelected() {

        const checkboxes = document.querySelectorAll('.userCheckbox');
        const checked = document.querySelectorAll('.userCheckbox:checked');

        selectedCount.textContent = checked.length;

        selectedBox.classList.toggle('hidden', checked.length === 0);
        clearSelected.classList.toggle('hidden', checked.length === 0);

        const visibleCheckboxes = Array.from(checkboxes).filter(function (checkbox) {
            return checkbox.closest('.userRow').style.display !== 'none';
        });

        const visibleChecked = visibleCheckboxes.filter(function (checkbox) {
            return checkbox.checked;
        });

        all.checked = visibleCheckboxes.length > 0 &&
                      visibleChecked.length === visibleCheckboxes.length;

        all.indeterminate = visibleChecked.length > 0 &&
                            visibleChecked.length < visibleCheckboxes.length;
    }

    // جستجو
    search.addEventListener('input', updateSearch);

    // پاک کردن جستجو
    clearSearch.addEventListener('click', function () {

        search.value = '';

        updateSearch();

        search.focus();
    });

    // انتخاب همه کاربران قابل مشاهده
    all.addEventListener('change', function () {

        document.querySelectorAll('.userCheckbox').forEach(function (checkbox) {

            if (checkbox.closest('.userRow').style.display !== 'none') {
                checkbox.checked = all.checked;
            }

        });

        updateSelected();
    });

    // انتخاب تکی
    document.querySelectorAll('.userCheckbox').forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSelected);
    });

    // لغو انتخاب‌ها
    clearSelected.addEventListener('click', function () {

        document.querySelectorAll('.userCheckbox').forEach(function (checkbox) {
            checkbox.checked = false;
        });

        all.checked = false;
        all.indeterminate = false;

        updateSelected();
    });

    updateSearch();

});
</script>

@endsection

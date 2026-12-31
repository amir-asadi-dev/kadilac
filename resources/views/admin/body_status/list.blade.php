
@extends("dashbord")

@section("content2")

<div class="min-h-screen bg-[#f5f6fb] px-4 py-8 md:py-10 mb-30 lg:mb-0" dir="rtl">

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

    <main class="max-w-7xl mx-auto">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8">

            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white border border-[#e7e7eb] shadow-sm flex items-center justify-center">
                    <svg class="w-7 h-7 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M5 12h14M5 12l4-4m-4 4 4 4M19 5v14" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl md:text-2xl font-black text-[#0d101c]">
                        وضعیت بدنه خودرو
                    </h1>
                    <p class="text-sm text-[#9295a3] mt-2">
                        مدیریت و مشاهده وضعیت‌های مختلف بدنه خودرو
                    </p>
                </div>
            </div>

            <a href="{{ route('body_status.create') }}"
                class="flex items-center justify-center gap-2 bg-[#e4063c] hover:bg-[#c90034] text-white px-5 py-3 rounded-xl text-sm font-bold transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4" />
                </svg>
                افزودن وضعیت جدید
            </a>

        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-7">

            <div class="bg-white border border-[#e7e7eb] rounded-2xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#9295a3]">تعداد کل وضعیت‌ها</p>
                        <h2 class="text-3xl font-black text-[#0d101c] mt-3">
                            {{ $body_statuss->count() }}
                        </h2>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-[#fff0f3] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#e7e7eb] rounded-2xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#9295a3]">وضعیت نمایش داده شده</p>
                        <h2 class="text-3xl font-black text-[#0d101c] mt-3">
                            {{ $body_statuss->count() }}
                        </h2>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-[#f0f1f8] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#263746]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- Main Card --}}
        <div class="bg-white border border-[#e7e7eb] rounded-2xl shadow-sm overflow-hidden">

            <div class="p-5 md:p-6 border-b border-[#e7e7eb]">
                <h2 class="font-black text-[#0d101c] text-lg">
                    لیست وضعیت‌های بدنه
                </h2>
                <p class="text-sm text-[#9295a3] mt-2">
                    در این قسمت می‌توانید وضعیت‌ها را مشاهده، ویرایش یا حذف کنید.
                </p>
            </div>

            {{-- Search --}}
            <div class="p-5 md:px-6">
                <div class="relative max-w-md">
                    <svg class="w-5 h-5 text-[#9295a3] absolute right-4 top-1/2 -translate-y-1/2"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                        <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4" />
                    </svg>

                    <input type="text" id="searchBodyStatus"
                        placeholder="جستجو در وضعیت‌ها..."
                        class="w-full bg-[#f7f8fc] border border-[#e7e7eb] rounded-xl py-3 pr-12 pl-4 text-sm text-[#263746] outline-none focus:border-[#e4063c] focus:ring-2 focus:ring-[#e4063c]/10 transition">
                </div>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-right">
                    <thead class="bg-[#fafafd] text-[#9295a3] text-sm">
                        <tr>
                            <th class="px-6 py-4 font-semibold">ردیف</th>
                            <th class="px-6 py-4 font-semibold">عنوان وضعیت</th>
                            <th class="px-6 py-4 font-semibold">خلاصه</th>
                            <th class="px-6 py-4 font-semibold text-center">عملیات</th>
                        </tr>
                    </thead>

                    <tbody id="bodyStatusTable" class="divide-y divide-[#f0f0f3]">

                        @forelse($body_statuss as $body_status)
                            <tr class="body-status-row hover:bg-[#fafafd] transition">
                                <td class="px-6 py-5 text-sm text-[#9295a3]">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-5">
                                    <span class="font-bold text-[#0d101c]">
                                        {{ $body_status->title }}
                                    </span>
                                </td>

                                <td class="px-6 py-5 text-sm text-[#9295a3] max-w-md">
                                    {{ $body_status->summry ?: 'بدون خلاصه' }}
                                </td>

                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('body_status.edit', $body_status->id) }}"
                                            class="w-9 h-9 rounded-lg bg-[#fff5e9] text-[#d97706] hover:bg-[#ffedd5] flex items-center justify-center transition"
                                            title="ویرایش">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="m16 4 4 4M4 20l4-.8L19.5 7.7a2.1 2.1 0 0 0-3-3L5 16.2 4 20Z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('body_status.destroy', $body_status->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('آیا از حذف این وضعیت اطمینان دارید؟')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="w-9 h-9 rounded-lg bg-[#fff0f3] text-[#e4063c] hover:bg-[#ffe0e7] flex items-center justify-center transition"
                                                title="حذف">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                                </svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-12 text-[#9295a3]">
                                    هنوز هیچ وضعیتی ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div id="bodyStatusMobile" class="md:hidden p-4 space-y-3">

                @forelse($body_statuss as $body_status)
                    <div class="body-status-card border border-[#e7e7eb] rounded-xl p-4">

                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div>
                                <p class="text-xs text-[#9295a3] mb-2">
                                    وضعیت شماره {{ $loop->iteration }}
                                </p>
                                <h3 class="font-black text-[#0d101c]">
                                    {{ $body_status->title }}
                                </h3>
                            </div>

                            <div class="w-9 h-9 rounded-lg bg-[#fff0f3] flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M5 12h14M12 5v14" />
                                </svg>
                            </div>
                        </div>

                        <p class="text-sm text-[#9295a3] leading-7 mb-4">
                            {{ $body_status->summry ?: 'بدون خلاصه' }}
                        </p>

                        <div class="flex items-center gap-2 border-t border-[#f0f0f3] pt-3">

                            <a href="{{ route('body_status.edit', $body_status->id) }}"
                                class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg bg-[#fff5e9] text-[#d97706] text-sm font-bold">
                                ویرایش
                            </a>

                            <form action="{{ route('body_status.destroy', $body_status->id) }}"
                                method="POST" class="flex-1"
                                onsubmit="return confirm('آیا از حذف این وضعیت اطمینان دارید؟')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="w-full flex items-center justify-center gap-2 py-2.5 rounded-lg bg-[#fff0f3] text-[#e4063c] text-sm font-bold">
                                    حذف
                                </button>
                            </form>

                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-sm text-[#9295a3]">
                        هنوز هیچ وضعیتی ثبت نشده است.
                    </div>
                @endforelse

            </div>

        </div>

    </main>
</div>

{{-- Search Script --}}
<script>
    $(document).ready(function () {
        $("#searchBodyStatus").on("keyup", function () {
            let value = $(this).val().toLowerCase();

            $(".body-status-row, .body-status-card").each(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    });
</script>

@endsection

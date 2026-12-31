
@extends("dashbord")

@section("content2")

<div class="min-h-screen bg-[#f7f8fc] px-3 py-7 sm:px-6 lg:px-8 mb-30 lg:mb-0" dir="rtl">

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


    <div class="mx-auto max-w-7xl">

        {{-- عنوان صفحه --}}
        <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-xl font-black text-[#0d101c] sm:text-2xl">
                    کشورهای سازنده
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    مدیریت و مشاهده کشورهای سازنده خودرو
                </p>
            </div>

            <a href="{{ route('country_of_manufacture.create') }}"
                class="flex h-11 items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-5 text-sm font-bold text-white shadow-md shadow-red-200 transition hover:bg-[#c90032]">

                <svg class="size-5" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 5v14m-7-7h14"/>
                </svg>

                افزودن کشور جدید
            </a>

        </div>


        {{-- آمار --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">تعداد کل کشورها</span>

                    <div class="flex size-10 items-center justify-center rounded-xl bg-rose-50 text-[#e4063c]">
                        <svg class="size-5" fill="none" stroke="currentColor"
                            stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-3 text-2xl font-black text-[#0d101c]">
                    {{ $country_of_manufactures->count() }}
                </p>
            </div>


            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">کشورهای فعال</span>

                    <div class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="size-5" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-3 text-2xl font-black text-[#0d101c]">
                    {{ $country_of_manufactures->where('is_active', '1')->count() }}
                </p>
            </div>


            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">نمایش در صفحه اصلی</span>

                    <div class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="size-5" fill="none" stroke="currentColor"
                            stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-3 text-2xl font-black text-[#0d101c]">
                    {{ $country_of_manufactures->where('show_in_home', '1')->count() }}
                </p>
            </div>

        </div>


        {{-- جستجو --}}
        <div class="mb-5 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">

            <div class="relative">
                <svg class="absolute right-4 top-3.5 size-5 text-slate-400"
                    fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>

                <input type="text"
                    id="searchCountry"
                    placeholder="جستجوی نام کشور..."
                    class="h-12 w-full rounded-xl border border-slate-200 bg-[#f8f8fb] pr-12 pl-4 text-sm outline-none transition focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-rose-50">
            </div>

        </div>


        {{-- جدول دسکتاپ --}}
        <div class="hidden overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm md:block">

            <div class="overflow-x-auto">

                <table class="w-full text-right">

                    <thead class="border-b border-slate-100 bg-[#fafafd]">
                        <tr class="text-xs font-bold text-slate-500">

                            <th class="px-5 py-5">تصویر</th>
                            <th class="px-5 py-5">نام کشور</th>
                            <th class="px-5 py-5">توضیحات</th>
                            <th class="px-5 py-5">وضعیت</th>
                            <th class="px-5 py-5">صفحه اصلی</th>
                            <th class="px-5 py-5 text-center">عملیات</th>

                        </tr>
                    </thead>


                    <tbody id="countryTable" class="divide-y divide-slate-100">

                        @forelse($country_of_manufactures as $country_of_manufacture)

                            <tr class="country-row transition hover:bg-slate-50/70">

                                {{-- تصویر --}}
                                <td class="px-5 py-4">

                                    @if($country_of_manufacture->img_country)
                                        <img
                                            src="{{ asset('storage/country_imgs/' . $country_of_manufacture->img_country) }}"
                                            alt="{{ $country_of_manufacture->title }}"
                                            class="size-14 rounded-xl border border-slate-100 bg-slate-50 object-cover">
                                    @else
                                        <div class="flex size-14 items-center justify-center rounded-xl bg-slate-100 text-xs text-slate-400">
                                            بدون عکس
                                        </div>
                                    @endif

                                </td>


                                {{-- نام --}}
                                <td class="px-5 py-4">
                                    <span class="country-title font-bold text-[#0d101c]">
                                        {{ $country_of_manufacture->title }}
                                    </span>
                                </td>


                                {{-- توضیحات --}}
                                <td class="max-w-xs px-5 py-4 text-sm text-slate-500">
                                    {{ $country_of_manufacture->description ?: 'بدون توضیحات' }}
                                </td>


                                {{-- وضعیت --}}
                                <td class="px-5 py-4">

                                    @if($country_of_manufacture->is_active == "1")
                                        <span class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                            فعال
                                        </span>
                                    @else
                                        <span class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600">
                                            غیرفعال
                                        </span>
                                    @endif

                                </td>


                                {{-- صفحه اصلی --}}
                                <td class="px-5 py-4">

                                    @if($country_of_manufacture->show_in_home == "1")
                                        <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                                            نمایش داده شود
                                        </span>
                                    @else
                                        <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-500">
                                            نمایش داده نشود
                                        </span>
                                    @endif

                                </td>


                                {{-- عملیات --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('country_of_manufacture.edit', ['id' => $country_of_manufacture->id]) }}"
                                            class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 transition hover:bg-blue-100"
                                            title="ویرایش">

                                            <svg class="size-4" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path d="m16 4 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15v5Z"/>
                                            </svg>

                                        </a>


                                        <form action="{{ route('country_of_manufacture.destroy', ['id' => $country_of_manufacture->id]) }}"
                                            method="POST"
                                            onsubmit="return confirm('آیا از حذف این کشور مطمئن هستید؟')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="flex size-9 items-center justify-center rounded-lg bg-rose-50 text-[#e4063c] transition hover:bg-rose-100"
                                                title="حذف">

                                                <svg class="size-4" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24">
                                                    <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/>
                                                </svg>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-5 py-16 text-center">

                                    <p class="font-bold text-slate-600">
                                        هنوز کشوری ثبت نشده است.
                                    </p>

                                    <p class="mt-2 text-sm text-slate-400">
                                        برای شروع، یک کشور جدید اضافه کنید.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- کارت موبایل --}}
        <div id="countryCards" class="space-y-4 md:hidden">

            @forelse($country_of_manufactures as $country_of_manufacture)

                <div class="country-row rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">

                    <div class="flex items-start gap-3">

                        @if($country_of_manufacture->img_country)
                            <img
                                src="{{ asset('storage/country_imgs/' . $country_of_manufacture->img_country) }}"
                                alt="{{ $country_of_manufacture->title }}"
                                class="size-16 shrink-0 rounded-xl border border-slate-100 object-cover">
                        @else
                            <div class="flex size-16 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xs text-slate-400">
                                بدون عکس
                            </div>
                        @endif


                        <div class="min-w-0 flex-1">

                            <h3 class="country-title font-black text-[#0d101c]">
                                {{ $country_of_manufacture->title }}
                            </h3>

                            <p class="mt-2 text-sm text-slate-500">
                                {{ $country_of_manufacture->description ?: 'بدون توضیحات' }}
                            </p>

                        </div>

                    </div>


                    <div class="mt-4 flex flex-wrap gap-2">

                        @if($country_of_manufacture->is_active == "1")
                            <span class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                فعال
                            </span>
                        @else
                            <span class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600">
                                غیرفعال
                            </span>
                        @endif


                        @if($country_of_manufacture->show_in_home == "1")
                            <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                                نمایش در صفحه اصلی
                            </span>
                        @else
                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-500">
                                عدم نمایش در صفحه اصلی
                            </span>
                        @endif

                    </div>


                    <div class="mt-4 flex gap-2 border-t border-slate-100 pt-4">

                        <a href="{{ route('country_of_manufacture.edit', ['id' => $country_of_manufacture->id]) }}"
                            class="flex h-10 flex-1 items-center justify-center gap-2 rounded-xl bg-blue-50 text-sm font-bold text-blue-600 hover:bg-blue-100">
                            ویرایش
                        </a>


                        <form action="{{ route('country_of_manufacture.destroy', ['id' => $country_of_manufacture->id]) }}"
                            method="POST"
                            class="flex-1"
                            onsubmit="return confirm('آیا از حذف این کشور مطمئن هستید؟')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="h-10 w-full rounded-xl bg-rose-50 text-sm font-bold text-[#e4063c] hover:bg-rose-100">
                                حذف
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="rounded-2xl border border-slate-100 bg-white px-5 py-12 text-center shadow-sm">
                    <p class="font-bold text-slate-600">
                        هنوز کشوری ثبت نشده است.
                    </p>

                    <p class="mt-2 text-sm text-slate-400">
                        برای شروع، یک کشور جدید اضافه کنید.
                    </p>
                </div>

            @endforelse

        </div>


        {{-- پیام جستجو --}}
        <p id="noSearchResult" class="mt-5 hidden rounded-xl bg-white p-5 text-center text-sm text-slate-500">
            کشوری با این نام پیدا نشد.
        </p>

    </div>

</div>


{{-- جستجوی کشورها --}}
<script>

    const searchCountry = document.getElementById('searchCountry');

    searchCountry.addEventListener('input', function () {

        const value = this.value.trim().toLowerCase();

        const rows = document.querySelectorAll('.country-row');

        let visibleCount = 0;

        rows.forEach(function (row) {

            const title = row.querySelector('.country-title');

            const text = title ? title.textContent.toLowerCase() : '';

            if (text.includes(value)) {

                row.classList.remove('hidden');
                visibleCount++;

            } else {

                row.classList.add('hidden');

            }

        });

        document.getElementById('noSearchResult')
            .classList.toggle('hidden', visibleCount > 0);

    });

</script>

@endsection


@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6f8] px-4 py-8 sm:px-6 lg:px-8">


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
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-[#0b0d1a]">
                    لیست شرکت‌ها
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    مدیریت اطلاعات شرکت‌های ثبت‌شده در سایت
                </p>
            </div>

            {{-- افزودن شرکت --}}
            <a href="{{ route('company.create') }}"
               class="flex items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#c90032]">

                <span class="text-lg">+</span>
                افزودن شرکت جدید

            </a>

        </div>


        {{-- پیام موفقیت --}}
        @if(session("message"))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session("message") }}
            </div>
        @endif


        {{-- تعداد شرکت‌ها --}}
        <div class="mb-6 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-gray-500">
                        تعداد کل شرکت‌ها
                    </p>

                    <p class="mt-2 text-2xl font-bold text-[#0b0d1a]">
                        {{ $companys->count() }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#e4063c]/10 text-2xl text-[#e4063c]">
                    🏢
                </div>

            </div>

        </div>


        {{-- لیست شرکت‌ها --}}
        @forelse($companys as $company)

            <div class="mb-5 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:shadow-md">

                <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:p-6">

                    {{-- تصویر شرکت --}}
                    <div class="h-40 w-full shrink-0 overflow-hidden rounded-xl bg-gray-100 sm:h-28 sm:w-36">

                        <img
                            src="{{ asset('storage/country_imgs/' . ltrim($company->img_country, '/')) }}"
                            alt="{{ $company->title }}"
                            class="h-full w-full object-cover"
                        >

                    </div>


                    {{-- اطلاعات شرکت --}}
                    <div class="min-w-0 flex-1">

                        <h2 class="text-lg font-bold text-[#0b0d1a]">
                            {{ $company->title }}
                        </h2>

                        <p class="mt-2 text-sm leading-7 text-gray-500">
                            {{ $company->description ?: 'توضیحاتی ثبت نشده است.' }}
                        </p>


                        {{-- وضعیت‌ها --}}
                        <div class="mt-4 flex flex-wrap gap-2">

                            @if($company->is_active == "1")

                                <span class="rounded-lg bg-green-50 px-3 py-2 text-xs font-semibold text-green-700">
                                    ● فعال
                                </span>

                            @else

                                <span class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600">
                                    ● غیرفعال
                                </span>

                            @endif


                            @if($company->show_in_home == "1")

                                <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                                    نمایش در صفحه اول
                                </span>

                            @else

                                <span class="rounded-lg bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-600">
                                    عدم نمایش در صفحه اول
                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- عملیات --}}
                    <div class="flex shrink-0 flex-row gap-2 sm:flex-col">

                        {{-- ویرایش --}}
                        <a
                            href="{{ route('company.edit', $company->id) }}"
                            class="flex flex-1 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm font-semibold text-blue-600 transition hover:bg-blue-100 sm:flex-none"
                        >
                            ویرایش
                        </a>


                        {{-- حذف --}}
                        <form
                            action="{{ route('company.destroy', $company->id) }}"
                            method="POST"
                            class="flex-1 sm:flex-none"
                            onsubmit="return confirm('آیا از حذف این شرکت اطمینان دارید؟')"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="w-full rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm font-semibold text-[#e4063c] transition hover:bg-red-100"
                            >
                                حذف
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            {{-- زمانی که شرکتی وجود ندارد --}}
            <div class="rounded-2xl border border-gray-100 bg-white px-5 py-16 text-center shadow-sm">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-3xl">
                    🏢
                </div>

                <h3 class="mt-5 text-lg font-bold text-[#0b0d1a]">
                    هنوز شرکتی ثبت نشده است
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    برای شروع، اولین شرکت خود را ثبت کنید.
                </p>

                <a
                    href="{{ route('company.create') }}"
                    class="mt-6 inline-flex rounded-xl bg-[#e4063c] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#c90032]"
                >
                    افزودن شرکت جدید
                </a>

            </div>

        @endforelse

    </div>

</div>

@endsection

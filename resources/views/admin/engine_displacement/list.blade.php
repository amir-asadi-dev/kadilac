
@extends("dashbord")

@section("content2")

<div class="min-h-screen bg-[#f5f6fb] p-4 sm:p-6 lg:p-8" dir="rtl">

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


    {{-- عنوان صفحه --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">

        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0d101c]">
                مدیریت حجم موتور خودرو
            </h1>

            <p class="text-sm text-[#9295a3] mt-2">
                مشاهده و مدیریت حجم موتورهای ثبت شده در سیستم
            </p>
        </div>

        <div class="flex items-center gap-2 bg-white border border-[#e7e7eb] rounded-xl px-4 py-3">
            <span class="text-sm text-[#9295a3]">تعداد حجم موتور:</span>

            <span class="font-bold text-[#e4063c]">
                {{ $engine_displacements->count() }}
            </span>
        </div>

    </div>


    {{-- کارت اصلی --}}
    <div class="bg-white border border-[#e7e7eb] rounded-2xl shadow-sm overflow-hidden">

        {{-- سربرگ --}}
        <div class="p-5 border-b border-[#e7e7eb]">

            <h2 class="font-bold text-[#0d101c]">
                لیست حجم موتور خودروها
            </h2>

            <p class="text-xs text-[#9295a3] mt-1">
                اطلاعات حجم موتورهای موجود در فروشگاه
            </p>

        </div>


        {{-- جستجو --}}
        <div class="p-4 sm:p-5">

            <div class="relative w-full sm:max-w-sm">

                <input
                    type="text"
                    id="searchEngine"
                    placeholder="جستجوی حجم موتور..."
                    class="w-full bg-[#f7f8fc] border border-[#e7e7eb] rounded-xl py-3 px-4 text-sm outline-none focus:border-[#e4063c] transition"
                >

            </div>

        </div>


        {{-- جدول دسکتاپ --}}
        <div class="hidden md:block overflow-x-auto">

            <table class="w-full text-sm text-right">

                <thead class="bg-[#f7f8fc] text-[#9295a3]">

                    <tr>
                        <th class="px-6 py-4 font-medium">#</th>
                        <th class="px-6 py-4 font-medium">تصویر</th>
                        <th class="px-6 py-4 font-medium">حجم موتور</th>
                        <th class="px-6 py-4 font-medium">توضیحات</th>
                        <th class="px-6 py-4 font-medium">وضعیت</th>
                        <th class="px-6 py-4 font-medium">نمایش در صفحه اصلی</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($engine_displacements as $engine_displacement)

                        <tr class="engine-item border-t border-[#e7e7eb] hover:bg-[#fafbff] transition">

                            {{-- شماره --}}
                            <td class="px-6 py-5 text-[#9295a3]">
                                {{ $loop->iteration }}
                            </td>


                            {{-- تصویر --}}
                            <td class="px-6 py-4">

                                @if(isset($engine_displacement->img_path) && $engine_displacement->img_path != "")

                                    <img
                                        class="w-14 h-14 rounded-xl object-cover border border-[#e7e7eb]"
                                        src="{{ asset('/storage/engine_displacements/' . $engine_displacement->img_path) }}"
                                        alt="{{ $engine_displacement->title }}"
                                    >

                                @else

                                    <div class="w-14 h-14 rounded-xl bg-[#f7f8fc] flex items-center justify-center text-xs text-[#9295a3]">
                                        بدون عکس
                                    </div>

                                @endif

                            </td>


                            {{-- عنوان --}}
                            <td class="px-6 py-5">

                                <span class="engine-title font-bold text-[#0d101c]">
                                    {{ $engine_displacement->title }}
                                </span>

                            </td>


                            {{-- توضیحات --}}
                            <td class="px-6 py-5 text-[#9295a3] max-w-xs">

                                <p class="line-clamp-2">
                                    {{ $engine_displacement->description ?: 'بدون توضیحات' }}
                                </p>

                            </td>


                            {{-- وضعیت --}}
                            <td class="px-6 py-5">

                                @if($engine_displacement->is_active == "1")

                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-green-50 text-green-600 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        فعال
                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-50 text-red-500 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        غیرفعال
                                    </span>

                                @endif

                            </td>


                            {{-- نمایش در صفحه اصلی --}}
                            <td class="px-6 py-5">

                                @if($engine_displacement->show_in_home == "1")

                                    <span class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 text-xs font-semibold">
                                        نمایش داده می‌شود
                                    </span>

                                @else

                                    <span class="px-3 py-1.5 rounded-lg bg-[#f7f8fc] text-[#9295a3] text-xs font-semibold">
                                        نمایش داده نمی‌شود
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-14">

                                <div class="text-4xl mb-3">🚗</div>

                                <p class="font-bold text-[#0d101c]">
                                    هنوز حجم موتوری ثبت نشده است
                                </p>

                                <p class="text-sm text-[#9295a3] mt-2">
                                    بعد از ثبت حجم موتور جدید، اطلاعات آن در این قسمت نمایش داده می‌شود.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- کارت‌های موبایل --}}
        <div class="md:hidden p-4 space-y-4">

            @forelse($engine_displacements as $engine_displacement)

                <div class="engine-item bg-white border border-[#e7e7eb] rounded-xl p-4">

                    {{-- تصویر و عنوان --}}
                    <div class="flex items-center gap-3 mb-4">

                        @if(isset($engine_displacement->img_path) && $engine_displacement->img_path != "")

                            <img
                                class="w-16 h-16 rounded-xl object-cover border border-[#e7e7eb]"
                                src="{{ asset('/storage/engine_displacements/' . $engine_displacement->img_path) }}"
                                alt="{{ $engine_displacement->title }}"
                            >

                        @else

                            <div class="w-16 h-16 rounded-xl bg-[#f7f8fc] flex items-center justify-center text-xs text-[#9295a3]">
                                بدون عکس
                            </div>

                        @endif

                        <div class="flex-1 min-w-0">

                            <h3 class="engine-title font-bold text-[#0d101c]">
                                {{ $engine_displacement->title }}
                            </h3>

                            <p class="text-xs text-[#9295a3] mt-1">
                                حجم موتور شماره {{ $loop->iteration }}
                            </p>

                        </div>

                    </div>


                    {{-- توضیحات --}}
                    <div class="bg-[#f7f8fc] rounded-xl p-3 mb-3">

                        <p class="text-xs text-[#9295a3] mb-2">
                            توضیحات
                        </p>

                        <p class="text-sm text-[#263746] leading-6">
                            {{ $engine_displacement->description ?: 'بدون توضیحات' }}
                        </p>

                    </div>


                    {{-- وضعیت‌ها --}}
                    <div class="grid grid-cols-2 gap-3">

                        <div class="border border-[#e7e7eb] rounded-xl p-3">

                            <p class="text-xs text-[#9295a3] mb-2">
                                وضعیت حجم موتور
                            </p>

                            @if($engine_displacement->is_active == "1")

                                <span class="text-xs font-bold text-green-600">
                                    ● فعال
                                </span>

                            @else

                                <span class="text-xs font-bold text-red-500">
                                    ● غیرفعال
                                </span>

                            @endif

                        </div>


                        <div class="border border-[#e7e7eb] rounded-xl p-3">

                            <p class="text-xs text-[#9295a3] mb-2">
                                صفحه اصلی
                            </p>

                            @if($engine_displacement->show_in_home == "1")

                                <span class="text-xs font-bold text-blue-600">
                                    نمایش داده شود
                                </span>

                            @else

                                <span class="text-xs font-bold text-[#9295a3]">
                                    نمایش داده نشود
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-12">

                    <div class="text-4xl mb-3">🚗</div>

                    <p class="font-bold text-[#0d101c]">
                        هنوز حجم موتوری ثبت نشده است
                    </p>

                </div>

            @endforelse

        </div>


        {{-- پیام جستجوی بدون نتیجه --}}
        <div id="emptySearch" class="hidden text-center py-10 text-sm text-[#9295a3]">
            حجم موتوری با این عنوان پیدا نشد.
        </div>

    </div>

</div>


{{-- جستجوی حجم موتور --}}
<script>

    document.getElementById("searchEngine").addEventListener("input", function () {

        let searchValue = this.value.trim().toLowerCase();

        let engines = document.querySelectorAll(".engine-item");

        let visibleCount = 0;

        engines.forEach(function (engine) {

            let title = engine.querySelector(".engine-title").innerText.toLowerCase();

            if (title.includes(searchValue)) {

                engine.style.display = "";

                visibleCount++;

            } else {

                engine.style.display = "none";

            }

        });

        document.getElementById("emptySearch").classList.toggle("hidden", visibleCount > 0);

    });

</script>

@endsection

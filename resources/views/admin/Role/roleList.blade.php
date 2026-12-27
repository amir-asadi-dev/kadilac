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
            animation: toastEnter .45s ease forwards;
        }

        .toast-leave {
            animation: toastLeave .45s ease forwards;
        }
    </style>


    {{-- Toast Message --}}
    @if(session("message"))

        <div id="toastMessage" class="fixed top-5 left-3 right-3 sm:left-1/2 sm:right-auto
                sm:-translate-x-1/2 sm:w-[420px] z-[9999]
                rounded-2xl bg-emerald-600 text-white
                shadow-xl overflow-hidden toast-enter">

            <div class="flex items-center gap-3 p-4">

                {{-- Icon --}}
                <div class="w-10 h-10 rounded-xl bg-white/20
                        flex items-center justify-center shrink-0">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m5 12 4 4L19 7" />

                    </svg>

                </div>


                {{-- Text --}}
                <div class="flex-1 min-w-0">

                    <p class="font-black text-sm mb-1">
                        عملیات موفق
                    </p>

                    <p class="text-sm text-white/90 leading-6">
                        {{ session("message") }}
                    </p>

                </div>


                {{-- Close Button --}}
                <button type="button" onclick="closeToast()" class="w-8 h-8 rounded-lg hover:bg-white/20
                        flex items-center justify-center shrink-0">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18" />

                    </svg>

                </button>

            </div>


            {{-- Progress Bar --}}
            <div class="h-1 bg-white/20">

                <div id="toastProgress" class="h-full bg-white w-full" style="transition: width 4s linear;">

                </div>

            </div>

        </div>

    @endif


    <div class="min-h-screen w-full bg-[#f5f6fb] px-3 py-6 sm:px-5 sm:py-8 pb-28 lg:pb-8" dir="rtl">

        <main class="max-w-6xl mx-auto">


            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-2xl bg-white border border-[#e7e7eb]
                        shadow-sm flex items-center justify-center shrink-0">

                        <svg class="w-7 h-7 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-1v6m3-3h-6" />
                        </svg>

                    </div>

                    <div>
                        <h1 class="text-xl sm:text-2xl font-black text-[#0d101c]">
                            مدیریت نقش‌ها
                        </h1>

                        <p class="text-sm text-[#9295a3] mt-2">
                            مشاهده، ویرایش و مدیریت نقش‌های ثبت شده
                        </p>
                    </div>

                </div>

                <a href="{{ route('Role.role') }}" class="inline-flex items-center justify-center gap-2 rounded-xl
                    bg-[#e4063c] text-white px-5 py-3.5 text-sm font-bold
                    hover:bg-[#c90034] transition shadow-sm">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v14m-7-7h14" />
                    </svg>

                    افزودن نقش جدید
                </a>

            </div>


            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-sm text-[#9295a3] mb-5">
                <span>داشبورد</span>
                <span>/</span>
                <span>مدیریت نقش‌ها</span>
                <span>/</span>
                <span class="text-[#e4063c] font-bold">لیست نقش‌ها</span>
            </div>


            {{-- Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

                <div class="bg-white rounded-2xl border border-[#e7e7eb]
                    p-5 shadow-sm flex items-center gap-4">

                    <div class="w-12 h-12 rounded-xl bg-[#fff0f3]
                        flex items-center justify-center">

                        <svg class="w-6 h-6 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-1v6m3-3h-6" />
                        </svg>

                    </div>

                    <div>
                        <p class="text-sm text-[#9295a3]">تعداد کل نقش‌ها</p>

                        <p class="text-2xl font-black text-[#142033] mt-1">
                            {{ $roles->count() }}
                        </p>
                    </div>

                </div>


                <div class="bg-white rounded-2xl border border-[#e7e7eb]
                    p-5 shadow-sm flex items-center gap-4">

                    <div class="w-12 h-12 rounded-xl bg-[#f0f3ff]
                        flex items-center justify-center">

                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M9 12l2 2 4-4m5-3a9 9 0 1 1-16 0 9 9 0 0 1 16 0Z" />
                        </svg>

                    </div>

                    <div>
                        <p class="text-sm text-[#9295a3]">تعداد دسترسی‌های ثبت شده</p>

                        <p class="text-2xl font-black text-[#142033] mt-1">
                            {{ $roles->sum(function ($role) {
        return $role->permissions->count(); }) }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- List Card --}}
            <div class="bg-white rounded-2xl border border-[#e7e7eb]
                shadow-sm overflow-hidden">

                {{-- Card Header --}}
                <div class="p-5 sm:p-6 border-b border-[#e7e7eb]
                    flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <h2 class="text-lg font-black text-[#0d101c]">
                            لیست نقش‌ها
                        </h2>

                        <p class="text-sm text-[#9295a3] mt-2">
                            تمام نقش‌های ایجاد شده در سیستم
                        </p>
                    </div>


                    {{-- Search --}}
                    <div class="relative w-full sm:w-72">

                        <svg class="w-5 h-5 absolute right-4 top-1/2
                            -translate-y-1/2 text-[#9295a3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                            <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4" />

                        </svg>

                        <input type="text" id="searchRole" placeholder="جستجوی نام نقش..." class="w-full rounded-xl bg-[#f7f8fc]
                            border border-[#e7e7eb] pr-11 pl-4 py-3
                            text-sm outline-none transition
                            focus:border-[#e4063c]">

                    </div>

                </div>


                {{-- Table --}}
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[750px] text-right">

                        <thead class="bg-[#fafafd]">

                            <tr class="text-xs text-[#9295a3]">

                                <th class="px-6 py-4 font-bold">شناسه</th>

                                <th class="px-6 py-4 font-bold">نام نقش</th>

                                <th class="px-6 py-4 font-bold">تعداد دسترسی‌ها</th>

                                <th class="px-6 py-4 font-bold">عملیات</th>

                            </tr>

                        </thead>


                        <tbody id="roleTable" class="divide-y divide-[#f0f0f3]">

                            @forelse($roles as $rol)

                                <tr class="role-row hover:bg-[#fafafd] transition">

                                    <td class="px-6 py-5">
                                        <span class="text-sm font-bold text-[#9295a3]">
                                            #{{ $rol->id }}
                                        </span>
                                    </td>


                                    <td class="px-6 py-5">

                                        <div class="flex items-center gap-3">

                                            <div class="w-10 h-10 rounded-xl bg-[#fff0f3]
                                                    flex items-center justify-center shrink-0">

                                                <svg class="w-5 h-5 text-[#e4063c]" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-1v6m3-3h-6" />

                                                </svg>

                                            </div>

                                            <span class="role-name font-bold text-sm text-[#263746]">
                                                {{ $rol->title }}
                                            </span>

                                        </div>

                                    </td>


                                    <td class="px-6 py-5">

                                        <span class="inline-flex items-center gap-2
                                                rounded-lg bg-[#f5f6fb] px-3 py-2
                                                text-xs font-bold text-[#263746]">

                                            {{ $rol->permissions->count() }}

                                            <span class="text-[#9295a3]">
                                                دسترسی
                                            </span>

                                        </span>

                                    </td>


                                    <td class="px-6 py-5">

                                        <div class="flex items-center gap-2">

                                            {{-- Show Single --}}
                                            <a href="{{ route('Role.single', $rol->id) }}" title="نمایش جزئیات" class="w-9 h-9 rounded-lg bg-blue-50
                                                    text-blue-600 flex items-center justify-center
                                                    hover:bg-blue-100 transition">

                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />

                                                    <circle cx="12" cy="12" r="3" stroke-width="1.8" />

                                                </svg>

                                            </a>


                                            {{-- Update --}}
                                            <a href="{{ route('Role.edite', $rol->id) }}" title="ویرایش نقش" class="w-9 h-9 rounded-lg bg-amber-50
                                                    text-amber-600 flex items-center justify-center
                                                    hover:bg-amber-100 transition">

                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />

                                                </svg>

                                            </a>


                                            <a href="{{ route('Role.delete', $rol->id) }}" class="w-9 h-9 rounded-lg bg-red-50
                                                        text-red-600 flex items-center justify-center
                                                        hover:bg-red-100 transition">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />

                                                    </svg>
                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center py-16">

                                        <div class="flex flex-col items-center">

                                            <div class="w-16 h-16 rounded-2xl bg-[#fff0f3]
                                                    flex items-center justify-center mb-4">

                                                <svg class="w-8 h-8 text-[#e4063c]" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />

                                                </svg>

                                            </div>

                                            <p class="font-bold text-[#263746]">
                                                هنوز هیچ نقشی ثبت نشده است.
                                            </p>

                                            <p class="text-sm text-[#9295a3] mt-2">
                                                برای شروع، اولین نقش خود را ایجاد کنید.
                                            </p>

                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                    <div id="emptySearch" class="hidden text-center py-10 text-sm text-[#9295a3]">
                        نقشی با این نام پیدا نشد.
                    </div>

                </div>

            </div>

        </main>

    </div>


    <script>

        // Toast Message
        document.addEventListener("DOMContentLoaded", function () {

            const toast = document.getElementById("toastMessage");

            if (toast) {

                const progress = document.getElementById("toastProgress");

                setTimeout(function () {

                    if (progress) {
                        progress.style.width = "0%";
                    }

                }, 50);

                setTimeout(function () {

                    closeToast();

                }, 4000);

            }

        });


        // Close Toast
        function closeToast() {

            const toast = document.getElementById("toastMessage");

            if (!toast) return;

            toast.classList.remove("toast-enter");

            toast.classList.add("toast-leave");

            setTimeout(function () {

                toast.remove();

            }, 450);

        }


        // Search Roles
        document.getElementById("searchRole").addEventListener("input", function () {

            let value = this.value.trim().toLowerCase();

            let rows = document.querySelectorAll(".role-row");

            let visibleCount = 0;

            rows.forEach(row => {

                let name = row.querySelector(".role-name").innerText.toLowerCase();

                if (name.includes(value)) {

                    row.style.display = "";

                    visibleCount++;

                } else {

                    row.style.display = "none";

                }

            });

            let emptySearch = document.getElementById("emptySearch");

            if (visibleCount === 0 && rows.length > 0) {

                emptySearch.classList.remove("hidden");

            } else {

                emptySearch.classList.add("hidden");

            }

        });

    </script>

@endsection
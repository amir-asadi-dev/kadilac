
@extends("dashbord")

@section("content2")

<div class="min-h-screen w-full bg-[#f5f6fb] px-3 py-6 sm:px-5 sm:py-8 pb-28 lg:pb-8" dir="rtl">

    <main class="max-w-5xl mx-auto">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-white border border-[#e7e7eb]
                    shadow-sm flex items-center justify-center shrink-0">

                    <svg class="w-7 h-7 text-[#e4063c]" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-1v6m3-3h-6" />

                    </svg>

                </div>

                <div>

                    <h1 class="text-xl sm:text-2xl font-black text-[#0d101c]">
                        جزئیات نقش
                    </h1>

                    <p class="text-sm text-[#9295a3] mt-2">
                        مشاهده اطلاعات و مجوزهای اختصاص داده شده به نقش
                    </p>

                </div>

            </div>


            <a href="{{ route('Role.list') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl
                bg-white border border-[#e7e7eb] text-[#263746]
                px-5 py-3.5 text-sm font-bold hover:bg-[#f7f8fc] transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M15 18l-6-6 6-6" />

                </svg>

                بازگشت به لیست نقش‌ها

            </a>

        </div>


        {{-- Breadcrumb --}}
        <div class="flex flex-wrap items-center gap-2 text-sm text-[#9295a3] mb-5">

            <span>داشبورد</span>
            <span>/</span>
            <a href="{{ route('Role.list') }}" class="hover:text-[#e4063c]">
                مدیریت نقش‌ها
            </a>
            <span>/</span>
            <span class="text-[#e4063c] font-bold">جزئیات نقش</span>

        </div>


        {{-- Role Information --}}
        <div class="bg-white rounded-2xl border border-[#e7e7eb]
            shadow-sm p-5 sm:p-7 mb-6">

            <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                <div class="w-16 h-16 rounded-2xl bg-[#fff0f3]
                    flex items-center justify-center shrink-0">

                    <svg class="w-8 h-8 text-[#e4063c]" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />

                    </svg>

                </div>


                <div class="flex-1 min-w-0">

                    <p class="text-sm text-[#9295a3] mb-2">
                        نام نقش
                    </p>

                    <h2 class="text-xl sm:text-2xl font-black text-[#142033] break-words">
                        {{ $role->title }}
                    </h2>

                    <p class="text-xs text-[#9295a3] mt-2">
                        شناسه نقش: #{{ $role->id }}
                    </p>

                </div>


                <a href="{{ route('Role.edite', $role->id) }}"
                    class="inline-flex items-center justify-center gap-2
                    rounded-xl bg-[#fff5e8] text-amber-600
                    px-5 py-3 text-sm font-bold hover:bg-[#ffedd5] transition">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />

                    </svg>

                    ویرایش نقش

                </a>

            </div>

        </div>


        {{-- Permission Statistics --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

            <div class="bg-white rounded-2xl border border-[#e7e7eb]
                p-5 shadow-sm flex items-center gap-4">

                <div class="w-12 h-12 rounded-xl bg-[#fff0f3]
                    flex items-center justify-center shrink-0">

                    <svg class="w-6 h-6 text-[#e4063c]" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M9 12l2 2 4-4m5-3a9 9 0 1 1-16 0 9 9 0 0 1 16 0Z" />

                    </svg>

                </div>

                <div>

                    <p class="text-sm text-[#9295a3]">
                        تعداد مجوزها
                    </p>

                    <p class="text-2xl font-black text-[#142033] mt-1">
                        {{ $role->permissions->count() }}
                    </p>

                </div>

            </div>


            <div class="bg-white rounded-2xl border border-[#e7e7eb]
                p-5 shadow-sm flex items-center gap-4">

                <div class="w-12 h-12 rounded-xl bg-[#f0f3ff]
                    flex items-center justify-center shrink-0">

                    <svg class="w-6 h-6 text-blue-600" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M12 3v18m9-9H3" />

                    </svg>

                </div>

                <div>

                    <p class="text-sm text-[#9295a3]">
                        وضعیت نقش
                    </p>

                    <p class="text-base font-black text-emerald-600 mt-2">
                        فعال در سیستم
                    </p>

                </div>

            </div>

        </div>


        {{-- Permissions List --}}
        <div class="bg-white rounded-2xl border border-[#e7e7eb]
            shadow-sm overflow-hidden">

            <div class="p-5 sm:p-6 border-b border-[#e7e7eb]">

                <h2 class="text-lg font-black text-[#0d101c]">
                    مجوزهای این نقش
                </h2>

                <p class="text-sm text-[#9295a3] mt-2">
                    فهرست تمام دسترسی‌هایی که برای این نقش تعریف شده‌اند
                </p>

            </div>


            <div class="p-5 sm:p-6">

                @if($role->permissions->count() > 0)

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">

                        @foreach($role->permissions as $permission)

                            <div class="flex items-center gap-3 rounded-xl
                                border border-[#e7e7eb] bg-[#fafafd]
                                p-4 min-w-0">

                                <div class="w-9 h-9 rounded-lg bg-emerald-50
                                    flex items-center justify-center shrink-0">

                                    <svg class="w-5 h-5 text-emerald-600"
                                        fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="m5 12 4 4L19 6" />

                                    </svg>

                                </div>

                                <span class="text-sm font-bold text-[#263746] break-words">
                                    {{ $permission->title }}
                                </span>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="flex flex-col items-center text-center py-12">

                        <div class="w-16 h-16 rounded-2xl bg-[#fff0f3]
                            flex items-center justify-center mb-4">

                            <svg class="w-8 h-8 text-[#e4063c]"
                                fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M12 9v4m0 4h.01M10.3 3.9 2.8 17.5A2 2 0 0 0 4.5 20.5h15a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" />

                            </svg>

                        </div>

                        <h3 class="font-bold text-[#263746]">
                            این نقش هنوز مجوزی ندارد
                        </h3>

                        <p class="text-sm text-[#9295a3] mt-2">
                            برای این نقش هیچ دسترسی‌ای ثبت نشده است.
                        </p>

                        <a href="{{ route('Role.edite', $role->id) }}"
                            class="mt-5 inline-flex items-center justify-center
                            rounded-xl bg-[#e4063c] text-white px-5 py-3
                            text-sm font-bold hover:bg-[#c90034] transition">

                            افزودن مجوز به نقش

                        </a>

                    </div>

                @endif

            </div>

        </div>

    </main>

</div>

@endsection
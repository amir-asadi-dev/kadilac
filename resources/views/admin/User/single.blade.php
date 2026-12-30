
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-6 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-5xl">

        {{-- عنوان صفحه --}}
        <div class="mb-7 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-xl font-extrabold text-[#0d101c] sm:text-2xl">
                    پروفایل کاربر
                </h1>

                <p class="mt-2 text-sm text-[#9295a3]">
                    مشاهده اطلاعات و جزئیات حساب کاربری
                </p>
            </div>

            <a href="{{ url()->previous() }}"
               class="flex h-11 items-center justify-center gap-2 rounded-xl border border-[#e7e7eb] bg-white px-5 text-sm font-bold text-[#263746] transition hover:bg-[#fafafd]">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M15 18l-6-6 6-6"/>
                </svg>

                بازگشت
            </a>

        </div>

        {{-- کارت پروفایل --}}
        <div class="mb-6 overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

            <div class="h-28 bg-gradient-to-l from-[#c90034] to-[#e4063c] sm:h-36"></div>

            <div class="px-5 pb-6 sm:px-7">

                <div class="-mt-12 flex flex-col gap-4 sm:-mt-14 sm:flex-row sm:items-end sm:justify-between">

                    <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-end">

                        {{-- تصویر کاربر --}}
                        <div class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-2xl border-4 border-white bg-[#f7f8fc] shadow-sm sm:h-28 sm:w-28">

                            @if(!empty($user->img))
                                <img src="{{ asset('storage/' . $user->img) }}"
                                     alt="{{ $user->name }}"
                                     class="h-full w-full object-cover">
                            @else
                                <svg class="h-12 w-12 text-[#b5b7c1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                          d="M20 21a8 8 0 00-16 0m8-10a4 4 0 100-8 4 4 0 000 8z"/>
                                </svg>
                            @endif

                        </div>

                        <div class="pb-1">
                            <h2 class="text-xl font-extrabold text-[#0d101c]">
                                {{ $user->name }} {{ $user->family }}
                            </h2>

                            <p class="mt-2 text-sm text-[#9295a3]">
                                {{ $user->phoneNumber }}
                            </p>
                        </div>

                    </div>

                    {{-- وضعیت کاربر --}}
                    <div class="pb-1">
                        @if($user->active == "1")
                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-600">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                حساب فعال
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-2 text-xs font-bold text-red-500">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                حساب غیرفعال
                            </span>
                        @endif
                    </div>

                </div>

            </div>

        </div>

        {{-- اطلاعات کاربر --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            {{-- اطلاعات شخصی --}}
            <div class="overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-[#e7e7eb] px-5 py-5">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#fff0f3] text-[#e4063c]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M20 21a8 8 0 00-16 0m8-10a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-sm font-extrabold text-[#0d101c]">
                            اطلاعات شخصی
                        </h3>
                        <p class="mt-1 text-xs text-[#9295a3]">
                            مشخصات هویتی کاربر
                        </p>
                    </div>

                </div>

                <div class="space-y-5 p-5">

                    <div>
                        <p class="mb-2 text-xs text-[#9295a3]">نام و نام خانوادگی</p>
                        <p class="text-sm font-bold text-[#263746]">
                            {{ $user->name }} {{ $user->family }}
                        </p>
                    </div>

                    <div class="border-t border-[#f0f0f3] pt-5">
                        <p class="mb-2 text-xs text-[#9295a3]">شماره تلفن</p>
                        <p class="text-sm font-bold text-[#263746]" dir="ltr">
                            {{ $user->phoneNumber }}
                        </p>
                    </div>

                    <div class="border-t border-[#f0f0f3] pt-5">
                        <p class="mb-2 text-xs text-[#9295a3]">کد ملی</p>
                        <p class="text-sm font-bold text-[#263746]">
                            {{ $user->nationalCode ?: 'ثبت نشده است' }}
                        </p>
                    </div>

                    <div class="border-t border-[#f0f0f3] pt-5">
                        <p class="mb-2 text-xs text-[#9295a3]">ایمیل</p>
                        <p class="break-all text-sm font-bold text-[#263746]">
                            {{ $user->email ?: 'ثبت نشده است' }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- اطلاعات حساب --}}
            <div class="overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-[#e7e7eb] px-5 py-5">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#fff0f3] text-[#e4063c]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/>
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-sm font-extrabold text-[#0d101c]">
                            اطلاعات حساب کاربری
                        </h3>
                        <p class="mt-1 text-xs text-[#9295a3]">
                            وضعیت و سطح دسترسی
                        </p>
                    </div>

                </div>

                <div class="space-y-5 p-5">

                    <div>
                        <p class="mb-2 text-xs text-[#9295a3]">
                            شناسه کاربر
                        </p>
                        <p class="text-sm font-bold text-[#263746]">
                            #{{ $user->id }}
                        </p>
                    </div>

                    <div class="border-t border-[#f0f0f3] pt-5">
                        <p class="mb-2 text-xs text-[#9295a3]">
                            نقش کاربر
                        </p>

                        <div class="flex flex-wrap gap-2">
                            @forelse($user->roles as $role)
                                <span class="rounded-lg bg-[#fff0f3] px-3 py-2 text-xs font-bold text-[#e4063c]">
                                    {{ $role->title }}
                                </span>
                            @empty
                                <span class="text-sm text-[#9295a3]">
                                    نقشی ثبت نشده است
                                </span>
                            @endforelse
                        </div>
                    </div>

                    <div class="border-t border-[#f0f0f3] pt-5">
                        <p class="mb-2 text-xs text-[#9295a3]">
                            تاریخ ثبت حساب
                        </p>
                        <p class="text-sm font-bold text-[#263746]" dir="ltr">
                            {{ $user->created_at ? $user->created_at->format('Y/m/d - H:i') : 'نامشخص' }}
                        </p>
                    </div>

                    <div class="border-t border-[#f0f0f3] pt-5">
                        <p class="mb-2 text-xs text-[#9295a3]">
                            آخرین بروزرسانی
                        </p>
                        <p class="text-sm font-bold text-[#263746]" dir="ltr">
                            {{ $user->updated_at ? $user->updated_at->format('Y/m/d - H:i') : 'نامشخص' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

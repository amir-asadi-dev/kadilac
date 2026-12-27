
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-6 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-6xl">

        {{-- عنوان صفحه --}}
        <div class="mb-7 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-xl font-extrabold text-[#0d101c] sm:text-2xl">
                    جزئیات برند خودرو
                </h1>

                <p class="mt-2 text-sm text-[#9295a3]">
                    مشاهده اطلاعات کامل برند و مدل‌های مربوط به آن.
                </p>
            </div>

            <a href="{{ url()->previous() }}"
               class="flex h-11 items-center justify-center gap-2 rounded-xl border border-[#e7e7eb] bg-white px-5 text-sm font-bold text-[#263746] transition hover:bg-[#f7f8fc]">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M15 18l-6-6 6-6"/>
                </svg>

                بازگشت
            </a>

        </div>


        {{-- کارت اصلی برند --}}
        <div class="overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

            {{-- هدر برند --}}
            <div class="relative overflow-hidden bg-gradient-to-l from-[#c90034] to-[#ed174f] p-6 text-white sm:p-8">

                <div class="absolute -left-10 -top-16 h-52 w-52 rounded-full border-[25px] border-white/10"></div>
                <div class="absolute -bottom-20 right-1/3 h-48 w-48 rounded-full border-[20px] border-white/10"></div>

                <div class="relative z-10 flex flex-col items-center gap-5 sm:flex-row sm:items-center">

                    {{-- تصویر برند --}}
                    <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-white/30 bg-white p-3 shadow-lg">

                        @if(isset($brand->img_path) && $brand->img_path)

                            <img
                                src="{{ asset('/storage/brands/' . $brand->img_path) }}"
                                alt="{{ $brand->title }}"
                                class="h-full w-full object-contain">

                        @else

                            <span class="text-xs font-bold text-[#9295a3]">
                                بدون تصویر
                            </span>

                        @endif

                    </div>


                    {{-- نام و وضعیت --}}
                    <div class="min-w-0 flex-1 text-center sm:text-right">

                        <p class="mb-2 text-xs font-medium text-white/70">
                            برند خودرو
                        </p>

                        <h2 class="text-2xl font-extrabold sm:text-3xl">
                            {{ $brand->title }}
                        </h2>

                        <div class="mt-4 flex flex-wrap justify-center gap-2 sm:justify-start">

                            @if($brand->is_active == "1")

                                <span class="rounded-full bg-white/20 px-3 py-1.5 text-xs font-bold text-white">
                                    فعال
                                </span>

                            @else

                                <span class="rounded-full bg-black/20 px-3 py-1.5 text-xs font-bold text-white">
                                    غیرفعال
                                </span>

                            @endif


                            @if($brand->show_in_home == "1")

                                <span class="rounded-full bg-white/20 px-3 py-1.5 text-xs font-bold text-white">
                                    نمایش در صفحه اول
                                </span>

                            @else

                                <span class="rounded-full bg-black/20 px-3 py-1.5 text-xs font-bold text-white">
                                    عدم نمایش در صفحه اول
                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- ویرایش --}}
                    <div class="shrink-0">

                        <a href="{{ route('brand.edit', $brand->id) }}"
                           class="flex h-11 items-center justify-center gap-2 rounded-xl bg-white px-5 text-sm font-bold text-[#e4063c] shadow-sm transition hover:bg-[#fff0f3]">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>

                            ویرایش برند

                        </a>

                    </div>

                </div>

            </div>


            {{-- اطلاعات برند --}}
            <div class="p-5 sm:p-7">

                <div class="mb-5">
                    <h3 class="text-base font-extrabold text-[#0d101c]">
                        اطلاعات برند
                    </h3>

                    <p class="mt-1 text-xs text-[#9295a3]">
                        مشخصات ثبت‌شده برای این برند
                    </p>
                </div>


                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    {{-- نام --}}
                    <div class="rounded-xl border border-[#e7e7eb] bg-[#fafafd] p-4">

                        <p class="text-xs text-[#9295a3]">
                            نام برند
                        </p>

                        <p class="mt-2 break-words text-sm font-bold text-[#0d101c]">
                            {{ $brand->title }}
                        </p>

                    </div>


                    {{-- وضعیت --}}
                    <div class="rounded-xl border border-[#e7e7eb] bg-[#fafafd] p-4">

                        <p class="text-xs text-[#9295a3]">
                            وضعیت برند
                        </p>

                        <p class="mt-2 text-sm font-bold {{ $brand->is_active == '1' ? 'text-emerald-600' : 'text-red-500' }}">
                            {{ $brand->is_active == '1' ? 'فعال است' : 'غیرفعال است' }}
                        </p>

                    </div>


                    {{-- نمایش در صفحه اول --}}
                    <div class="rounded-xl border border-[#e7e7eb] bg-[#fafafd] p-4">

                        <p class="text-xs text-[#9295a3]">
                            نمایش در صفحه اول
                        </p>

                        <p class="mt-2 text-sm font-bold text-[#263746]">
                            {{ $brand->show_in_home == '1' ? 'نمایش داده می‌شود' : 'نمایش داده نمی‌شود' }}
                        </p>

                    </div>


                    {{-- شناسه --}}
                    <div class="rounded-xl border border-[#e7e7eb] bg-[#fafafd] p-4">

                        <p class="text-xs text-[#9295a3]">
                            شناسه برند
                        </p>

                        <p class="mt-2 text-sm font-bold text-[#263746]">
                            #{{ $brand->id }}
                        </p>

                    </div>

                </div>


                {{-- توضیحات --}}
                <div class="mt-5 rounded-xl border border-[#e7e7eb] bg-[#fafafd] p-4 sm:p-5">

                    <div class="mb-3 flex items-center gap-2">

                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fff0f3] text-[#e4063c]">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                      d="M7 8h10M7 12h10M7 16h6M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                            </svg>

                        </div>

                        <h3 class="text-sm font-bold text-[#0d101c]">
                            توضیحات برند
                        </h3>

                    </div>

                    <p class="whitespace-pre-line break-words text-sm leading-8 text-[#647080]">
                        {{ $brand->description ?: 'توضیحاتی برای این برند ثبت نشده است.' }}
                    </p>

                </div>

            </div>

        </div>


        {{-- مدل های برند --}}
        <div class="mt-7 overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e7e7eb] p-5 sm:px-7">

                <div>
                    <h3 class="text-base font-extrabold text-[#0d101c]">
                        مدل‌های این برند
                    </h3>

                    <p class="mt-1 text-xs text-[#9295a3]">
                        مدل‌های ثبت‌شده برای {{ $brand->title }}
                    </p>
                </div>

                @isset($models)
                    <span class="rounded-full bg-[#fff0f3] px-3 py-1.5 text-xs font-bold text-[#e4063c]">
                        {{ $models->count() }} مدل
                    </span>
                @endisset

            </div>


            <div class="p-5 sm:p-7">

                @isset($models)

                    @if($models->count() > 0)

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                            @foreach($models as $model)

                                <div class="flex items-center justify-between gap-3 rounded-xl border border-[#e7e7eb] bg-[#fafafd] p-4 transition hover:border-[#e4063c]/30 hover:bg-[#fff8fa]">

                                    <div class="flex min-w-0 items-center gap-3">

                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0f3] text-[#e4063c]">

                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3 13l2-5h14l2 5M5 13h14l1 6H4l1-6zM7 19v2m10-2v2M5 13l-2 2m16-2 2 2"/>
                                            </svg>

                                        </div>

                                        <div class="min-w-0">

                                            <p class="truncate text-sm font-bold text-[#263746]">
                                                {{ $model->title }}
                                            </p>

                                            <p class="mt-1 text-[11px] text-[#9295a3]">
                                                مدل خودرو
                                            </p>

                                        </div>

                                    </div>


                                    @if(isset($model->is_active))

                                        @if($model->is_active == "1")
                                            <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-600">
                                                فعال
                                            </span>
                                        @else
                                            <span class="shrink-0 rounded-full bg-red-50 px-2.5 py-1 text-[10px] font-bold text-red-500">
                                                غیرفعال
                                            </span>
                                        @endif

                                    @endif

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="py-10 text-center">

                            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#fff0f3] text-[#e4063c]">

                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                          d="M3 13l2-5h14l2 5M5 13h14l1 6H4l1-6z"/>
                                </svg>

                            </div>

                            <p class="text-sm font-bold text-[#263746]">
                                هنوز مدلی برای این برند ثبت نشده است.
                            </p>

                        </div>

                    @endif

                @else

                    <div class="py-8 text-center">
                        <p class="text-sm text-[#9295a3]">
                            اطلاعات مدل‌های این برند هنوز به صفحه ارسال نشده است.
                        </p>
                    </div>

                @endisset

            </div>

        </div>


        {{-- دکمه بازگشت پایین صفحه --}}
        <div class="mt-6 flex justify-end">

            <a href="{{ url()->previous() }}"
               class="flex h-12 items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-7 text-sm font-bold text-white transition hover:bg-[#c90034]">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M15 18l-6-6 6-6"/>
                </svg>

                بازگشت به لیست برندها

            </a>

        </div>

    </div>

</div>

@endsection

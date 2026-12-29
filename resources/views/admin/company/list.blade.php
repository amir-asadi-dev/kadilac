
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6f8] px-4 py-8 sm:px-6 lg:px-8">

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

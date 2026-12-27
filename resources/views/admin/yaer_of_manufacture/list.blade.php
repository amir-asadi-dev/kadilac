```blade
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6f8] px-4 py-8 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        {{-- عنوان صفحه --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-[#0b0d1a]">
                    سال‌های تولید خودرو
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    مدیریت سال‌های تولید ثبت‌شده در سیستم
                </p>
            </div>

            <a href="{{ route('year_of_manufacture.create') }}"
               class="flex items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#c90032]">

                <span class="text-lg">+</span>
                افزودن سال تولید

            </a>

        </div>


        {{-- تعداد سال‌ها --}}
        <div class="mb-6 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

            <p class="text-sm text-gray-500">
                تعداد کل سال‌های ثبت‌شده
            </p>

            <p class="mt-2 text-2xl font-bold text-[#0b0d1a]">
                {{ $year_of_manufactures->count() }}
            </p>

        </div>


        {{-- لیست سال‌ها --}}
        @forelse($year_of_manufactures as $country_of_manufacture)

            <div class="mb-4 flex flex-col gap-4 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:shadow-md sm:flex-row sm:items-center sm:justify-between">

                {{-- اطلاعات سال --}}
                <div class="flex items-center gap-4">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#e4063c]/10 text-[#e4063c]">

                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8" />
                            <path stroke-width="1.8" stroke-linecap="round" d="M16 3v4M8 3v4M3 11h18" />
                        </svg>

                    </div>

                    <div>
                        <p class="text-xs text-gray-400">
                            سال تولید
                        </p>

                        <h2 class="mt-1 text-xl font-bold text-[#0b0d1a]">
                            {{ $country_of_manufacture->year }}
                        </h2>
                    </div>

                </div>


                {{-- عملیات --}}
                <div class="flex gap-2">

                    {{-- ویرایش --}}
                    <a
                        href="{{ route('year_of_manufacture.edit', $country_of_manufacture->id) }}"
                        class="flex flex-1 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 px-5 py-3 text-sm font-semibold text-blue-600 transition hover:bg-blue-100 sm:flex-none"
                    >
                        ویرایش
                    </a>


                    {{-- حذف --}}
                    <form
                        action="{{ route('year_of_manufacture.destroy', $country_of_manufacture->id) }}"
                        method="POST"
                        class="flex-1 sm:flex-none"
                        onsubmit="return confirm('آیا از حذف این سال تولید اطمینان دارید؟')"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full rounded-xl border border-red-100 bg-red-50 px-5 py-3 text-sm font-semibold text-[#e4063c] transition hover:bg-red-100"
                        >
                            حذف
                        </button>

                    </form>

                </div>

            </div>

        @empty

            {{-- لیست خالی --}}
            <div class="rounded-2xl border border-gray-100 bg-white px-5 py-16 text-center shadow-sm">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100">

                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8" />
                        <path stroke-width="1.8" stroke-linecap="round" d="M16 3v4M8 3v4M3 11h18" />
                    </svg>

                </div>

                <h3 class="mt-5 text-lg font-bold text-[#0b0d1a]">
                    هنوز سال تولیدی ثبت نشده است
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    برای شروع، اولین سال تولید خودرو را ثبت کنید.
                </p>

                <a
                    href="{{ route('year_of_manufacture.create') }}"
                    class="mt-6 inline-flex rounded-xl bg-[#e4063c] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#c90032]"
                >
                    افزودن سال تولید
                </a>

            </div>

        @endforelse

    </div>

</div>

@endsection
```
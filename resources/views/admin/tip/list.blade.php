
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6f8] px-4 py-8 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        {{-- عنوان صفحه --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-[#0b0d1a]">
                    مدل‌های خودرو
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    مدیریت مدل‌های ثبت‌شده و برندهای مرتبط با آن‌ها
                </p>
            </div>

            <a
                href="{{ route('modell.create') }}"
                class="flex items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#c90032]"
            >
                <span class="text-lg">+</span>
                افزودن مدل جدید
            </a>

        </div>


        {{-- تعداد مدل‌ها --}}
        <div class="mb-6 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

            <p class="text-sm text-gray-500">
                تعداد کل مدل‌های ثبت‌شده
            </p>

            <p class="mt-2 text-2xl font-bold text-[#0b0d1a]">
                {{ $modells->count() }}
            </p>

        </div>


        {{-- لیست مدل‌ها --}}
        @forelse($modells as $modell)

            <div class="mb-4 flex flex-col gap-4 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition hover:shadow-md sm:flex-row sm:items-center sm:justify-between">

                {{-- اطلاعات مدل --}}
                <div class="flex min-w-0 items-center gap-4">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#e4063c]/10 text-[#e4063c]">

                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 13h18l-2-5a2 2 0 0 0-2-1.5H7A2 2 0 0 0 5 8l-2 5Z" />
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 13v4h14v-4M7 17v2m10-2v2" />
                        </svg>

                    </div>

                    <div class="min-w-0">

                        <h2 class="truncate text-lg font-bold text-[#0b0d1a]">
                            {{ $modell->title }}
                        </h2>

                        <div class="mt-2 flex flex-wrap items-center gap-2">

                            <span class="text-xs text-gray-400">
                                برند:
                            </span>

                            <span class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                                {{ $modell->brand->title ?? 'بدون برند' }}
                            </span>

                        </div>

                    </div>

                </div>


                {{-- عملیات --}}
                <div class="flex gap-2">

                    {{-- ویرایش --}}
                    <a
                        href="{{ route('modell.edit', $modell->id) }}"
                        class="flex flex-1 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 px-5 py-3 text-sm font-semibold text-blue-600 transition hover:bg-blue-100 sm:flex-none"
                    >
                        ویرایش
                    </a>


                    {{-- حذف --}}
                    <form
                        action="{{ route('modell.destroy', $modell->id) }}"
                        method="POST"
                        class="flex-1 sm:flex-none"
                        onsubmit="return confirm('آیا از حذف این مدل خودرو اطمینان دارید؟')"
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
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M3 13h18l-2-5a2 2 0 0 0-2-1.5H7A2 2 0 0 0 5 8l-2 5Z" />
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M5 13v4h14v-4" />
                    </svg>

                </div>

                <h3 class="mt-5 text-lg font-bold text-[#0b0d1a]">
                    هنوز مدلی ثبت نشده است
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    برای شروع، اولین مدل خودرو را ثبت کنید.
                </p>

                <a
                    href="{{ route('modell.create') }}"
                    class="mt-6 inline-flex rounded-xl bg-[#e4063c] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#c90032]"
                >
                    افزودن مدل جدید
                </a>

            </div>

        @endforelse

    </div>

</div>

@endsection
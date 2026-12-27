
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-8 sm:px-6 lg:px-8">

    <main class="mx-auto max-w-3xl">

        {{-- عنوان صفحه --}}
        <div class="mb-7">
            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#fff0f3] text-[#e4063c]">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M5 17h14l-1.5-6a2 2 0 0 0-2-1.5h-7A2 2 0 0 0 6.5 11L5 17Zm0 0v2m14-2v2M7 17h10"/>
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl font-extrabold text-[#0d101c] sm:text-2xl">
                        ثبت مدل خودرو
                    </h1>
                    <p class="mt-2 text-sm text-[#9295a3]">
                        اطلاعات مدل جدید خودرو را وارد کنید.
                    </p>
                </div>

            </div>
        </div>

        {{-- فرم اصلی --}}
        <form action="{{ route('modell.store') }}"
              method="post"
              enctype="multipart/form-data"
              class="overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

            @csrf

            <div class="space-y-7 p-5 sm:p-7">

                {{-- عنوان فرم --}}
                <div class="border-b border-[#e7e7eb] pb-5">
                    <h2 class="text-lg font-bold text-[#0d101c]">
                        اطلاعات مدل خودرو
                    </h2>
                    <p class="mt-2 text-xs text-[#9295a3]">
                        مشخصات مدل جدید را در فرم زیر وارد کنید.
                    </p>
                </div>

                {{-- نام مدل --}}
                <div>
                    <label for="title" class="mb-2 block text-sm font-bold text-[#263746]">
                        نام مدل
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <div class="relative">
                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title') }}"
                            placeholder="نام مدل خودرو را وارد کنید"
                            required
                            class="h-12 w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-12 text-sm text-[#0d101c] outline-none transition placeholder:text-[#a5a7b1] focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-[#e4063c]/10">

                        <svg class="absolute right-4 top-3.5 h-5 w-5 text-[#9295a3]"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 7h10M7 12h10M7 17h6"/>
                        </svg>
                    </div>

                    @error('title')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- انتخاب برند --}}
                <div>
                    <label for="brand_id" class="mb-2 block text-sm font-bold text-[#263746]">
                        برند خودرو
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <div class="relative">
                        <select
                            name="brand_id"
                            id="brand_id"
                            required
                            class="h-12 w-full cursor-pointer appearance-none rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 pl-10 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-[#e4063c]/10">

                            <option value="0" disabled {{ old('brand_id', '0') == '0' ? 'selected' : '' }}>
                                انتخاب برند خودرو
                            </option>

                            @foreach($brands as $brand)
                                <option
                                    value="{{ $brand->id }}"
                                    {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->title }}
                                </option>
                            @endforeach

                        </select>

                        <svg class="pointer-events-none absolute left-4 top-4 h-4 w-4 text-[#9295a3]"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                  d="m19 9-7 7-7-7"/>
                        </svg>
                    </div>

                    @error('brand_id')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- تنظیمات مدل --}}
                <div class="rounded-xl border border-[#e7e7eb] bg-[#fafafd] p-4 sm:p-5">

                    <h3 class="mb-5 text-sm font-bold text-[#0d101c]">
                        تنظیمات نمایش مدل
                    </h3>

                    <div class="space-y-5">

                        {{-- فعال بودن --}}
                        <div class="flex items-center justify-between gap-4 border-b border-[#e7e7eb] pb-5">

                            <div>
                                <p class="text-sm font-bold text-[#263746]">
                                    فعال بودن مدل
                                </p>
                                <p class="mt-2 text-xs text-[#9295a3]">
                                    مدل خودرو در سایت فعال باشد.
                                </p>
                            </div>

                            <input type="hidden" name="is_active" id="is_active"
                                   value="{{ old('is_active', '0') }}">

                            <button type="button"
                                    data-switch="is_active"
                                    aria-pressed="{{ old('is_active', '0') == '1' ? 'true' : 'false' }}"
                                    class="relative h-7 w-12 shrink-0 rounded-full transition-all duration-300 {{ old('is_active', '0') == '1' ? 'bg-[#e4063c]' : 'bg-slate-300' }}">

                                <span class="absolute top-1 h-5 w-5 rounded-full bg-white shadow-sm transition-all duration-300 {{ old('is_active', '0') == '1' ? 'right-6' : 'right-1' }}"></span>

                            </button>
                        </div>

                        {{-- نمایش در صفحه اول --}}
                        <div class="flex items-center justify-between gap-4">

                            <div>
                                <p class="text-sm font-bold text-[#263746]">
                                    نمایش در صفحه اول
                                </p>
                                <p class="mt-2 text-xs text-[#9295a3]">
                                    این مدل در صفحه اصلی سایت نمایش داده شود.
                                </p>
                            </div>

                            <input type="hidden" name="show_in_home" id="show_in_home"
                                   value="{{ old('show_in_home', '0') }}">

                            <button type="button"
                                    data-switch="show_in_home"
                                    aria-pressed="{{ old('show_in_home', '0') == '1' ? 'true' : 'false' }}"
                                    class="relative h-7 w-12 shrink-0 rounded-full transition-all duration-300 {{ old('show_in_home', '0') == '1' ? 'bg-[#e4063c]' : 'bg-slate-300' }}">

                                <span class="absolute top-1 h-5 w-5 rounded-full bg-white shadow-sm transition-all duration-300 {{ old('show_in_home', '0') == '1' ? 'right-6' : 'right-1' }}"></span>

                            </button>
                        </div>

                    </div>
                </div>

            </div>

            {{-- دکمه ثبت --}}
            <div class="border-t border-[#e7e7eb] bg-[#fafafd] p-5 sm:px-7">

                <button type="submit"
                        class="flex h-12 w-full items-center justify-center gap-3 rounded-xl bg-[#e4063c] text-sm font-bold text-white shadow-sm shadow-red-100 transition hover:-translate-y-0.5 hover:bg-[#c90034] active:scale-[0.99]">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="m5 12 4 4L19 6"/>
                    </svg>

                    ثبت مدل خودرو

                </button>

            </div>

        </form>

    </main>

</div>

{{-- JavaScript --}}
<script>
    // عملکرد سوییچ ها
    const switches = document.querySelectorAll('[data-switch]');

    switches.forEach((switchBtn) => {

        switchBtn.addEventListener('click', () => {

            const inputId = switchBtn.dataset.switch;
            const input = document.getElementById(inputId);

            const isActive = input.value === '1';

            input.value = isActive ? '0' : '1';

            const circle = switchBtn.querySelector('span');

            if (input.value === '1') {

                switchBtn.classList.remove('bg-slate-300');
                switchBtn.classList.add('bg-[#e4063c]');

                circle.classList.remove('right-1');
                circle.classList.add('right-6');

                switchBtn.setAttribute('aria-pressed', 'true');

            } else {

                switchBtn.classList.remove('bg-[#e4063c]');
                switchBtn.classList.add('bg-slate-300');

                circle.classList.remove('right-6');
                circle.classList.add('right-1');

                switchBtn.setAttribute('aria-pressed', 'false');

            }

        });

    });
</script>

@endsection


@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6f8] px-4 py-8 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-4xl">

        {{-- عنوان صفحه --}}
        <div class="mb-8">

            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#e4063c]/10 text-[#e4063c]">

                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M3 13h18l-2-5a2 2 0 0 0-2-1.5H7A2 2 0 0 0 5 8l-2 5Z" />
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M5 13v4h14v-4M7 17v2m10-2v2M6 10h12" />
                    </svg>

                </div>

                <div>
                    <h1 class="text-xl font-bold text-[#0b0d1a] sm:text-2xl">
                        ثبت تیپ خودرو
                    </h1>

                    <p class="mt-2 text-sm text-gray-500">
                        اطلاعات برند، مدل و تیپ خودرو را وارد کنید.
                    </p>
                </div>

            </div>

        </div>


        {{-- فرم اصلی --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            <form
                action="{{ route('tip.store') }}"
                method="post"
                enctype="multipart/form-data"
                class="flex flex-col gap-7 p-5 sm:p-8"
            >

                @csrf

                {{-- عنوان بخش --}}
                <div class="border-b border-gray-100 pb-5">

                    <h2 class="text-lg font-bold text-[#0b0d1a]">
                        اطلاعات خودرو
                    </h2>

                    <p class="mt-2 text-sm text-gray-400">
                        ابتدا برند و مدل خودرو را انتخاب کنید و سپس تیپ آن را وارد کنید.
                    </p>

                </div>


                {{-- انتخاب برند و مدل --}}
                <div id="form_7" class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- برند --}}
                    <div class="flex flex-col gap-2">

                        <label for="brand" class="text-sm font-semibold text-[#0b0d1a]">
                            برند خودرو
                            <span class="text-[#e4063c]">*</span>
                        </label>

                        <div class="relative">

                            <select
                                name="brand_id"
                                id="brand"
                                class="h-12 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-[#f8f9fa] px-4 pl-10 text-sm text-gray-700 outline-none transition focus:border-[#e4063c] focus:bg-white focus:ring-2 focus:ring-[#e4063c]/10"
                            >

                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}">
                                        {{ $brand->title }}
                                    </option>
                                @endforeach

                            </select>

                            <svg class="pointer-events-none absolute left-4 top-4 h-4 w-4 text-gray-400"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                      d="m19 9-7 7-7-7" />
                            </svg>

                        </div>

                    </div>


                    {{-- مدل --}}
                    <div class="flex flex-col gap-2">

                        <label for="models" class="text-sm font-semibold text-[#0b0d1a]">
                            مدل خودرو
                            <span class="text-[#e4063c]">*</span>
                        </label>

                        <div class="relative">

                            <select
                                name="model_id"
                                id="models"
                                class="h-12 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-[#f8f9fa] px-4 pl-10 text-sm text-gray-700 outline-none transition focus:border-[#e4063c] focus:bg-white focus:ring-2 focus:ring-[#e4063c]/10"
                            >

                                <option value="" disabled selected>
                                    یک مدل انتخاب کنید
                                </option>

                                @foreach ($models as $model)
                                    <option value="{{ $model->id }}">
                                        {{ $model->title }}
                                    </option>
                                @endforeach

                            </select>

                            <svg class="pointer-events-none absolute left-4 top-4 h-4 w-4 text-gray-400"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                      d="m19 9-7 7-7-7" />
                            </svg>

                        </div>

                    </div>

                </div>


                {{-- تیپ خودرو --}}
                <div class="flex flex-col gap-2">

                    <label for="tip" class="text-sm font-semibold text-[#0b0d1a]">
                        تیپ خودرو
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <div class="relative">

                        <input
                            type="text"
                            name="tip"
                            id="tip"
                            placeholder="مثلاً تیپ ۲، اتوماتیک، توربو..."
                            required
                            class="h-12 w-full rounded-xl border border-gray-200 bg-[#f8f9fa] px-12 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-[#e4063c] focus:bg-white focus:ring-2 focus:ring-[#e4063c]/10"
                        >

                        <svg class="absolute right-4 top-3.5 h-5 w-5 text-gray-400"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 13h18l-2-5a2 2 0 0 0-2-1.5H7A2 2 0 0 0 5 8l-2 5Z" />
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 13v4h14v-4M7 17v2m10-2v2" />

                        </svg>

                    </div>

                    <p class="text-xs text-gray-400">
                        نام یا مشخصات تیپ خودرو را وارد کنید.
                    </p>

                </div>


                {{-- دکمه ثبت --}}
                <div class="border-t border-gray-100 pt-6">

                    <button
                        type="submit"
                        class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-6 text-sm font-bold text-white transition hover:bg-[#c90032] active:scale-[0.99] sm:w-auto"
                    >

                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                  d="m5 12 4 4L19 6" />
                        </svg>

                        ثبت تیپ خودرو

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- AJAX --}}
<script>

    const models = document.getElementById('models');
    const brand = document.getElementById('brand');

    let api = "{{ url('/api') }}/";

    brand.addEventListener('change', () => {

        $.ajax({

            url: api + 'brands',
            type: 'POST',
            dataType: 'json',

            data: {
                brand_id: brand.value
            },

            success(response) {

                models.innerHTML = '<option value="">یک مدل انتخاب کنید</option>';

                (Array.isArray(response) ? response : []).forEach((brnad_model) => {

                    const option = document.createElement('option');

                    option.value = brnad_model.id;
                    option.textContent = brnad_model.title;

                    models.append(option);

                });

            },

            error() {
                console.error('دریافت فهرست مدل ها انجام نشد.');
            }

        });

    });

</script>

@endsection
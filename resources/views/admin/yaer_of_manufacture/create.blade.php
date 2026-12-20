
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>

    <title>ثبت سال تولید خودرو</title>
</head>

<body class="bg-[#f5f6fb] text-slate-800 min-h-screen">

    <main class="max-w-6xl mx-auto px-4 py-10">

        <!-- عنوان صفحه -->
        <div class="mb-8 text-center">

            <div class="w-20 h-20 rounded-full border-2 border-dashed border-slate-300 bg-white flex items-center justify-center mx-auto mb-4">

                <svg class="w-10 h-10 text-[#d20b40]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/>
                    <path stroke-width="1.8" stroke-linecap="round" d="M16 3v4M8 3v4M3 11h18"/>
                    <path stroke-width="1.8" stroke-linecap="round" d="M8 15h3"/>
                </svg>

            </div>

            <h1 class="text-2xl font-black text-slate-900">
                ثبت سال تولید خودرو
            </h1>

            <p class="text-sm text-slate-500 mt-3">
                لطفاً اطلاعات سال تولید خودرو را وارد کنید
            </p>

        </div>


        <!-- فرم اصلی -->
        <form action="{{route('year_of_manufacture.store')}}"
            class="bg-white rounded-[25px] border border-slate-100 shadow-sm p-5 md:p-8 flex flex-col gap-6"
            method="post" enctype="multipart/form-data">

            @csrf

            <!-- عنوان -->
            <div class="border-b border-slate-100 pb-5">

                <h2 class="text-xl font-black text-slate-900">
                    اطلاعات خودرو
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    برند، مدل و سال تولید خودرو را مشخص کنید.
                </p>

            </div>


            <!-- انتخاب برند و مدل -->
            <div id="form_7"
                class="grid grid-cols-1 md:grid-cols-2 gap-6 rounded-2xl border border-slate-100 bg-white">

                <!-- برند -->
                <div>

                    <label class="block text-sm font-bold mb-3">
                        برند خودرو <span class="text-[#d20b40]">*</span>
                    </label>

                    <div class="relative">

                        <select name="brand_id" id="brand"
                            class="w-full h-14 rounded-xl border border-slate-200 bg-[#f7f8fc] px-4 pl-10 text-sm outline-none transition focus:border-[#d20b40] focus:bg-white focus:ring-4 focus:ring-red-100 appearance-none cursor-pointer">

                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">
                                    {{ $brand->title }}
                                </option>
                            @endforeach

                        </select>

                        <div class="absolute left-4 top-5 pointer-events-none text-slate-500">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    d="m19 9-7 7-7-7" />
                            </svg>

                        </div>

                    </div>

                </div>


                <!-- مدل -->
                <div>

                    <label class="block text-sm font-bold mb-3">
                        مدل خودرو <span class="text-[#d20b40]">*</span>
                    </label>

                    <div class="relative">

                        <select name="model_id" id="models"
                            class="w-full h-14 rounded-xl border border-slate-200 bg-[#f7f8fc] px-4 pl-10 text-sm outline-none transition focus:border-[#d20b40] focus:bg-white focus:ring-4 focus:ring-red-100 appearance-none cursor-pointer">

                            <option disabled selected>یک مدل انتخاب کنید</option>

                            @foreach ($models as $model)
                                <option value="{{ $model->id }}">
                                    {{ $model->title }}
                                </option>
                            @endforeach

                        </select>

                        <div class="absolute left-4 top-5 pointer-events-none text-slate-500">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    d="m19 9-7 7-7-7" />
                            </svg>

                        </div>

                    </div>

                </div>

            </div>


            <!-- سال تولید -->
            <div>

                <label for="year" class="block text-sm font-bold mb-3">
                    سال تولید <span class="text-[#d20b40]">*</span>
                </label>

                <div class="relative">

                    <input
                        class="w-full h-14 rounded-xl border border-slate-200 bg-[#f7f8fc] px-12 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#d20b40] focus:bg-white focus:ring-4 focus:ring-red-100"
                        type="text"
                        name="year"
                        id="year"
                        placeholder="سال تولید خودرو را وارد کنید"
                        required>

                    <svg class="w-5 h-5 absolute right-4 top-4 text-slate-500"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/>
                        <path stroke-width="1.8" stroke-linecap="round" d="M16 3v4M8 3v4M3 11h18"/>

                    </svg>

                </div>

                <p class="text-xs text-slate-400 mt-2">
                    مثال: ۱۴۰۴
                </p>

            </div>


            <!-- دکمه ثبت -->
            <button type="submit"
                class="w-full h-14 rounded-xl bg-gradient-to-l from-[#d9003b] to-[#ed174f] text-white font-bold text-base shadow-lg shadow-red-100 transition duration-300 hover:shadow-red-200 hover:-translate-y-1 active:scale-[0.99] flex items-center justify-center gap-3">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        d="m5 12 4 4L19 6" />

                </svg>

                ثبت سال تولید خودرو

            </button>

        </form>

    </main>


    <!-- AJAX -->
    <script>

        const models = document.getElementById('models');
        const province = document.getElementById('brand');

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

</body>
</html>

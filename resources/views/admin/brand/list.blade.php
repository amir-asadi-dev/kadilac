@extends("dashbord")

@section("content2")

    <div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-6 sm\:px-6 lg\:px-8">


        {{-- پیام موفقیت --}}
        @if(session("message"))

            <div id="messageBox" class="fixed z-[999999] top-5 left-1/2
                               w-[calc(100%-24px)] max-w-[400px]
                               overflow-hidden rounded-2xl border border-emerald-200
                               bg-white shadow-2xl">

                <div class="flex items-center gap-3 p-4">

                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-extrabold text-emerald-800">
                            عملیات موفق
                        </p>

                        <p class="mt-1 break-words text-sm leading-6 text-gray-600">
                            {{ session("message") }}
                        </p>
                    </div>

                    <button type="button" onclick="closeToast()"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-700">
                        ✕
                    </button>

                </div>

                <div class="h-1 w-full bg-emerald-100">
                    <div id="toastProgress" class="h-full w-full bg-emerald-500"></div>
                </div>

            </div>

            <style>
                #messageBox {
                    transform: translateX(-50%);
                    animation: toastEnter .4s ease forwards;
                }

                #messageBox.hide {
                    animation: toastExit .4s ease forwards;
                }

                @keyframes toastEnter {
                    from {
                        opacity: 0;
                        transform: translate(-50%, -15px);
                    }

                    to {
                        opacity: 1;
                        transform: translate(-50%, 0);
                    }
                }

                @keyframes toastExit {
                    from {
                        opacity: 1;
                        transform: translate(-50%, 0);
                    }

                    to {
                        opacity: 0;
                        transform: translate(-50%, -15px);
                    }
                }

                #toastProgress {
                    transform-origin: right;
                    animation: toastTimer 4s linear forwards;
                }

                @keyframes toastTimer {
                    from {
                        transform: scaleX(1);
                    }

                    to {
                        transform: scaleX(0);
                    }
                }
            </style>

        @endif


        <div class="mx-auto max-w-7xl">

            {{-- عنوان صفحه --}}
            <div class="mb-7">

                <div class="flex items-center gap-4">

                    <div
                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#fff0f3] text-[#e4063c]">

                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z" />
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                        </svg>

                    </div>

                    <div>

                        <h1 class="text-xl font-extrabold text-[#0d101c] sm:text-2xl">
                            لیست برندهای خودرو
                        </h1>

                        <p class="mt-2 text-sm text-[#9295a3]">
                            مشاهده و بررسی اطلاعات برندهای ثبت‌شده.
                        </p>

                    </div>

                </div>

            </div>


            {{-- تعداد برندها --}}
            <div
                class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#e7e7eb] bg-white p-5 shadow-sm">

                <div>

                    <p class="text-sm text-[#9295a3]">
                        تعداد برندهای ثبت‌شده
                    </p>

                    <p class="mt-1 text-2xl font-extrabold text-[#0d101c]">
                        {{ $brands->count() }}
                    </p>

                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#fff0f3] text-[#e4063c]">

                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            d="M4 7h16M4 12h16M4 17h16" />
                    </svg>

                </div>

            </div>


            {{-- جدول برندها: در تمام اندازه‌ها --}}
            <div class="overflow-hidden rounded-2xl border border-[#e7e7eb] bg-white shadow-sm">

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1050px] text-right">

                        {{-- سرستون‌ها --}}
                        <thead class="bg-[#fafafd]">

                            <tr class="border-b border-[#e7e7eb] text-xs font-bold text-[#9295a3]">

                                <th class="px-6 py-5">
                                    تصویر
                                </th>

                                <th class="px-6 py-5">
                                    نام برند
                                </th>

                                <th class="px-6 py-5">
                                    توضیحات
                                </th>

                                <th class="px-6 py-5 text-center">
                                    وضعیت
                                </th>

                                <th class="px-6 py-5 text-center">
                                    نمایش در صفحه اول
                                </th>

                                <th class="px-6 py-5 text-center">
                                    عملیات
                                </th>

                            </tr>

                        </thead>


                        {{-- اطلاعات برندها --}}
                        <tbody class="divide-y divide-[#f0f0f3]">

                            @forelse($brands as $brand)

                                <tr class="transition hover:bg-[#fafafd]">

                                    {{-- تصویر --}}
                                    <td class="px-6 py-4">

                                        <div
                                            class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-xl border border-[#e7e7eb] bg-[#f7f8fc]">

                                            @if(isset($brand->img_path) && $brand->img_path)

                                                <img class="h-full w-full object-contain p-1"
                                                    src="{{ asset('/storage/brands/' . $brand->img_path) }}"
                                                    alt="{{ $brand->title }}">

                                            @else

                                                <span class="text-[10px] text-[#9295a3]">
                                                    بدون عکس
                                                </span>

                                            @endif

                                        </div>

                                    </td>


                                    {{-- نام برند --}}
                                    <td class="px-6 py-4">

                                        <span class="text-sm font-bold text-[#0d101c]">
                                            {{ $brand->title }}
                                        </span>

                                    </td>


                                    {{-- توضیحات --}}
                                    <td class="max-w-xs px-6 py-4">

                                        <p class="line-clamp-2 text-sm leading-7 text-[#9295a3]">
                                            {{ $brand->description ?: 'توضیحاتی ثبت نشده است.' }}
                                        </p>

                                    </td>


                                    {{-- وضعیت --}}
                                    <td class="px-6 py-4 text-center">

                                        @if($brand->is_active == "1")

                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-600">

                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>

                                                فعال

                                            </span>

                                        @else

                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-500">

                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>

                                                غیرفعال

                                            </span>

                                        @endif

                                    </td>


                                    {{-- نمایش صفحه اول --}}
                                    <td class="px-6 py-4 text-center">

                                        @if($brand->show_in_home == "1")

                                            <span
                                                class="inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-600">
                                                نمایش داده می‌شود
                                            </span>

                                        @else

                                            <span
                                                class="inline-flex rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-500">
                                                نمایش داده نمی‌شود
                                            </span>

                                        @endif

                                    </td>


                                    {{-- دکمه‌های عملیات --}}
                                    <td class="px-4 py-4">

                                        <div class="flex items-center justify-center gap-2">

                                            <!-- {{-- مشاهده --}}
                                                    <button type="button" onclick="showBrand(this)" data-title="{{ $brand->title }}"
                                                        data-description="{{ $brand->description }}"
                                                        data-image="{{ $brand->img_path ? asset('/storage/brands/' . $brand->img_path) : '' }}"
                                                        data-active="{{ $brand->is_active == '1' ? 'فعال' : 'غیرفعال' }}"
                                                        data-home="{{ $brand->show_in_home == '1' ? 'نمایش داده می‌شود' : 'نمایش داده نمی‌شود' }}"
                                                        >

                                                        مشاهده

                                                    </button> -->


                                            <a href="{{route("brand.single", $brand->id)}}"
                                                class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-600 transition hover:bg-blue-100">
                                                مشاهده
                                            </a>


                                            {{-- ویرایش --}}
                                            <a href="{{ route('brand.edit', $brand->id) }}"
                                                class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-bold text-amber-600 transition hover:bg-amber-100">

                                                ویرایش

                                            </a>


                                            {{-- حذف --}}
                                            <a href="{{ route('brand.delete', $brand->id) }}"
                                                onclick="return confirm('آیا از حذف این برند مطمئن هستید؟')"
                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100">

                                                حذف

                                            </a>

                                        </div>

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td colspan="6" class="px-6 py-14 text-center">

                                        <div class="flex flex-col items-center">

                                            <div
                                                class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#fff0f3] text-[#e4063c]">

                                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                        d="M4 7h16M4 12h16M4 17h16" />
                                                </svg>

                                            </div>

                                            <p class="text-sm font-bold text-[#263746]">
                                                هنوز برندی ثبت نشده است.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        {{-- پنجره مشاهده اطلاعات برند --}}
        <div id="brandModal" onclick="if(event.target === this) closeBrand()"
            class="fixed inset-0 z-[999998] hidden items-center justify-center bg-black/50 p-4">

            <div class="w-full max-w-md max-h-[90vh] overflow-y-auto rounded-2xl bg-white p-5 shadow-2xl">

                {{-- عنوان پنجره --}}
                <div class="mb-5 flex items-center justify-between">

                    <h2 class="text-lg font-extrabold text-gray-800">
                        اطلاعات برند
                    </h2>

                    <button type="button" onclick="closeBrand()"
                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-gray-500 transition hover:bg-gray-200">

                        ✕

                    </button>

                </div>


                {{-- تصویر برند --}}
                <div class="mb-4 flex justify-center">

                    <img id="modalImage" class="h-24 w-24 rounded-xl border border-gray-200 bg-gray-50 object-contain p-2"
                        alt="تصویر برند">

                    <div id="modalNoImage"
                        class="hidden h-24 w-24 items-center justify-center rounded-xl border border-gray-200 bg-gray-50 text-xs text-gray-400">

                        بدون عکس

                    </div>

                </div>


                {{-- نام برند --}}
                <div class="mb-3 rounded-xl bg-gray-50 p-3">

                    <span class="text-xs text-gray-400">
                        نام برند
                    </span>

                    <p id="modalTitle" class="mt-1 break-words text-sm font-bold text-gray-800"></p>

                </div>


                {{-- توضیحات --}}
                <div class="mb-3 rounded-xl bg-gray-50 p-3">

                    <span class="text-xs text-gray-400">
                        توضیحات
                    </span>

                    <p id="modalDescription" class="mt-1 break-words text-sm leading-7 text-gray-700"></p>

                </div>


                {{-- وضعیت --}}
                <div class="mb-3 rounded-xl bg-gray-50 p-3">

                    <span class="text-xs text-gray-400">
                        وضعیت
                    </span>

                    <p id="modalActive" class="mt-1 text-sm font-bold text-gray-800"></p>

                </div>


                {{-- نمایش در صفحه اول --}}
                <div class="rounded-xl bg-gray-50 p-3">

                    <span class="text-xs text-gray-400">
                        نمایش در صفحه اول
                    </span>

                    <p id="modalHome" class="mt-1 text-sm font-bold text-gray-800"></p>

                </div>


                {{-- دکمه بستن --}}
                <button type="button" onclick="closeBrand()"
                    class="mt-5 w-full rounded-xl bg-[#e4063c] py-3 text-sm font-bold text-white transition hover:bg-[#c90034]">

                    بستن پنجره

                </button>

            </div>

        </div>

    </div>

    {{-- اسکریپت‌ها --}}

    
    <script>      
     const messageBox = document.getElementById("messageBox");
           function closeToast() {
         if (!messageBox) return;
            messageBox.classList.add("hide");
            setTimeout(function () {
                messageBox.remove();
                                                      
            }, 400);      
        }
    if (messageBox) {
    setTimeout(function () {
    closeToast();
                                              
                     }, 4000);      
        }      
         // نمایش اطلاعات برند     function showBrand(button) {          document.getElementById("modalTitle").textContent =             button.dataset.title || "";          document.getElementById("modalDescription").textContent =             button.dataset.description || "توضیحاتی ثبت نشده است.";          document.getElementById("modalActive").textContent =             button.dataset.active || "";          document.getElementById("modalHome").textContent =             button.dataset.home || "";           // تصویر برند         const image = document.getElementById("modalImage");         const noImage = document.getElementById("modalNoImage");          if (button.dataset.image) {              image.src = button.dataset.image;              image.classList.remove("hidden");             noImage.classList.add("hidden");          } else {              image.classList.add("hidden");             noImage.classList.remove("hidden");             noImage.classList.add("flex");          }           // باز کردن پنجره         const modal = document.getElementById("brandModal");          modal.classList.remove("hidden");         modal.classList.add("flex");          document.body.style.overflow = "hidden";      }       // بستن پنجره اطلاعات برند     function closeBrand() {          const modal = document.getElementById("brandModal");          modal.classList.add("hidden");         modal.classList.remove("flex");          document.body.style.overflow = "";      }       // بستن پنجره با کلید Escape     document.addEventListener("keydown", function(event) {          if (event.key === "Escape") {              closeBrand();          }      });  \
    </script>
    <script>      // بستن پیام موفقیت     const messageBox = document.getElementById("messageBox");      function closeToast() {          if (!messageBox) return;          messageBox.classList.add("hide");          setTimeout(function () {              messageBox.remove();          }, 400);      }      if (messageBox) {          setTimeout(function () {              closeToast();          }, 4000);      }       // نمایش اطلاعات برند     function showBrand(button) {          document.getElementById("modalTitle").textContent =             button.dataset.title || "";          document.getElementById("modalDescription").textContent =             button.dataset.description || "توضیحاتی ثبت نشده است.";          document.getElementById("modalActive").textContent =             button.dataset.active || "";          document.getElementById("modalHome").textContent =             button.dataset.home || "";           // تصویر برند         const image = document.getElementById("modalImage");         const noImage = document.getElementById("modalNoImage");          if (button.dataset.image) {              image.src = button.dataset.image;              image.classList.remove("hidden");             noImage.classList.add("hidden");          } else {              image.classList.add("hidden");             noImage.classList.remove("hidden");             noImage.classList.add("flex");          }           // باز کردن پنجره         const modal = document.getElementById("brandModal");          modal.classList.remove("hidden");         modal.classList.add("flex");          document.body.style.overflow = "hidden";      }       // بستن پنجره اطلاعات برند     function closeBrand() {          const modal = document.getElementById("brandModal");          modal.classList.add("hidden");         modal.classList.remove("flex");          document.body.style.overflow = "";      }       // بستن پنجره با کلید Escape     document.addEventListener("keydown", function(event) {          if (event.key === "Escape") {              closeBrand();          }      });  \</script>

@endsection
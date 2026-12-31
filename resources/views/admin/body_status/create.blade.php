
@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-8 md:py-12 mb-30 lg:mb-0">

    {{-- استایل پیام --}}
    <style>
        @keyframes toastEnter {
            from {
                opacity: 0;
                transform: translate(-50%, -20px);
            }
            to {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }

        @keyframes toastLeave {
            from {
                opacity: 1;
                transform: translate(-50%, 0);
            }
            to {
                opacity: 0;
                transform: translate(-50%, -20px);
            }
        }

        .toast-enter {
            animation: toastEnter .4s ease forwards;
        }

        .toast-leave {
            animation: toastLeave .4s ease forwards;
            pointer-events: none;
        }
    </style>

    {{-- نمایش پیام --}}
    @if(session("message"))

        <div id="toastMessage"
             class="fixed top-3 sm:top-5 left-1/2 lg:left-[calc(50%+144px)]
                    z-[999999] w-[calc(100%-24px)] sm:w-[calc(100%-40px)]
                    max-w-[420px] -translate-x-1/2 overflow-hidden
                    rounded-xl sm:rounded-2xl border border-emerald-100
                    bg-white shadow-lg shadow-gray-900/10 toast-enter">

            <div class="flex items-center gap-3 p-3 sm:p-4">

                <div class="flex h-9 w-9 sm:h-11 sm:w-11 shrink-0
                            items-center justify-center rounded-xl
                            bg-emerald-50 text-emerald-600">

                    <svg class="w-5 h-5 sm:w-6 sm:h-6"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>

                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-xs sm:text-sm font-bold leading-6 break-words text-gray-800">
                        {{ session("message") }}
                    </p>
                </div>

                <button type="button"
                        onclick="closeToast()"
                        aria-label="بستن پیام"
                        class="flex h-8 w-8 shrink-0 items-center justify-center
                               rounded-lg text-gray-400 transition
                               hover:bg-gray-100 hover:text-gray-700">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>

                </button>

            </div>

            <div class="h-1.5 w-full bg-emerald-100">
                <div id="toastProgress"
                     class="h-full w-full bg-emerald-500 transition-all duration-[4000ms] ease-linear">
                </div>
            </div>

        </div>

    @endif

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
    <main class="max-w-3xl mx-auto">

        {{-- عنوان صفحه --}}
        <div class="text-center mb-8">

            <div class="w-16 h-16 md:w-20 md:h-20 rounded-2xl
                        border border-red-100 bg-white shadow-sm
                        flex items-center justify-center mx-auto mb-4">

                <svg class="w-9 h-9 text-[#e4063c]"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-width="1.8" stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>

                    <path stroke-width="1.8" stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M9 3h6v4H9zM9 12h6M9 16h4"/>

                </svg>

            </div>

            <h1 class="text-xl md:text-2xl font-black text-[#0d101c]">
                ثبت وضعیت بدنه خودرو
            </h1>

            <p class="text-xs md:text-sm text-[#9295a3] mt-3">
                اطلاعات وضعیت جدید بدنه خودرو را وارد کنید.
            </p>

        </div>


        {{-- فرم اصلی --}}
        <form action="{{ route('body_status.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white rounded-2xl md:rounded-[25px]
                     border border-[#e7e7eb] shadow-sm overflow-hidden">

            @csrf

            {{-- سربرگ فرم --}}
            <div class="px-5 py-5 md:px-8 md:py-6 border-b border-[#f0f0f3]">

                <div class="flex items-center gap-3">

                    <div class="w-1 h-8 rounded-full bg-[#e4063c]"></div>

                    <div>
                        <h2 class="text-base md:text-lg font-black text-[#0d101c]">
                            اطلاعات وضعیت
                        </h2>

                        <p class="text-xs text-[#9295a3] mt-1">
                            مشخصات وضعیت بدنه را در فرم زیر تکمیل کنید.
                        </p>
                    </div>

                </div>

            </div>


            {{-- محتوای فرم --}}
            <div class="p-5 md:p-8 space-y-7">


                {{-- عنوان وضعیت --}}
                <div>

                    <label for="body_status" class="block text-sm font-bold text-[#263746] mb-3">
                        عنوان وضعیت
                        <span class="text-[#e4063c]">*</span>

                    </label>

                    <div class="relative">

                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-[#9295a3]">

                            <svg class="w-5 h-5" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-width="1.8" stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M7 7h10M7 12h10M7 17h6"/>

                            </svg>

                        </div>

                        <input
                            type="text"
                            name="body_status"
                            id="body_status"
                            value="{{ old('body_status') }}"
                            placeholder="مثلاً: بدون رنگ، دور رنگ، رنگ‌شدگی"
                            required
                            class="w-full h-12 md:h-14 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] pr-12 pl-4 text-sm text-[#0d101c] outline-none transition placeholder:text-[#a5a7b1] focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-red-50">

                    </div>

                    @error('body_status')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror

                </div>
                <div>

                    <label for="color_car" class="block text-sm font-bold text-[#263746] mb-3">
                         رنگ خودرد
                        <span class="text-[#e4063c]">*</span>

                    </label>

                    <div class="relative">

                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-[#9295a3]">

                            <svg class="w-5 h-5" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-width="1.8" stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M7 7h10M7 12h10M7 17h6"/>

                            </svg>

                        </div>

                        <input
                            type="text"
                            name="color_car"
                            id="color_car"
                            value="{{ old('color_car') }}"
                            placeholder="مثلاً:رنگ سیاه یا سفید"
                            required
                            class="w-full h-12 md:h-14 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] pr-12 pl-4 text-sm text-[#0d101c] outline-none transition placeholder:text-[#a5a7b1] focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-red-50">

                    </div>

                    @error('color_car')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror

                </div>
                <div>

                    <label for="interior_car" class="block text-sm font-bold text-[#263746] mb-3">
                         رنگ داخلی خودرو
                        <span class="text-[#e4063c]">*</span>
                    </label>

                    <div class="relative">

                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-[#9295a3]">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    d="M7 7h10M7 12h10M7 17h6" />
                            </svg>

                        </div>

                        <input
                            type="text"
                            name="interior_car"
                            id="interior_car"
                            value="{{ old('interior_car') }}"
                            placeholder="مثلاً:رنگ کرمی یا سیاه"
                            required
                            class="w-full h-12 md:h-14 rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] pr-12 pl-4 text-sm text-[#0d101c] outline-none transition placeholder:text-[#a5a7b1] focus:border-[#e4063c] focus:bg-white focus:ring-4 focus:ring-red-50">

                    </div>

                    @error('interior_car')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror

                </div>


                {{-- خلاصه وضعیت --}}
                <div>

                    <label for="summry"
                           class="block text-sm font-bold text-[#263746] mb-3">

                        خلاصه وضعیت

                    </label>

                    <textarea name="summry"
                              id="summry"
                              rows="4"
                              placeholder="توضیح کوتاهی درباره این وضعیت وارد کنید..."
                              class="w-full min-h-[120px] rounded-xl border border-[#e7e7eb]
                                     bg-[#f7f8fc] px-4 py-4 text-sm text-[#0d101c]
                                     outline-none transition placeholder:text-[#a5a7b1]
                                     resize-y focus:border-[#e4063c] focus:bg-white
                                     focus:ring-4 focus:ring-red-50">{{ old('summry') }}</textarea>

                    @error('summry')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror

                </div>


                {{-- راهنمای فرم --}}
                <div class="flex items-start gap-3 rounded-xl
                            bg-red-50/70 border border-red-100 p-4">

                {{-- راهنمای فرم --}}
                <div class="flex items-start gap-3 rounded-xl bg-red-50/70 border border-red-100 p-4">

                    </svg>

                    <div>

                        <p class="text-xs font-bold text-[#263746]">
                            راهنمای ثبت اطلاعات
                        </p>

                        <p class="text-xs text-[#9295a3] leading-6 mt-1">
                            عنوان وضعیت را واضح و کوتاه وارد کنید تا هنگام ثبت مشخصات خودرو،
                            انتخاب آن برای کاربران آسان باشد.
                        </p>

                    </div>

                </div>


                {{-- دکمه ثبت --}}
                <div class="pt-2">

                    <button type="submit"
                            class="w-full h-12 md:h-14 rounded-xl bg-[#e4063c]
                                   hover:bg-[#c90034] text-white font-bold text-sm
                                   md:text-base shadow-lg shadow-red-100
                                   transition duration-300 hover:-translate-y-0.5
                                   active:scale-[0.99] flex items-center
                                   justify-center gap-3">

                        <svg class="w-5 h-5" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-width="2" stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="m5 12 4 4L19 6"/>

                        </svg>

                        ثبت وضعیت بدنه

                    </button>

                </div>

            </div>

        </form>

    </main>
 <script>      
     const messageBox = document.getElementById("messageBox");      
     function closeToast() { 
        if (!messageBox)
            return;          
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
</div>

@endsection

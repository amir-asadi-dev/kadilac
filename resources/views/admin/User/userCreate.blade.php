@extends("dashbord")
@section("content2")

    @if (session("message"))
        <div id="messageBox" class="relative mb-5 sm:mb-6 overflow-hidden rounded-xl sm:rounded-2xl 
                                        border border-emerald-200/80 
                                        bg-gradient-to-l from-emerald-50 via-white to-emerald-50/50 
                                        shadow-md sm:shadow-lg shadow-emerald-100/60
                                        animate-fadeIn">

            {{-- نوار رنگی سمت راست --}}
            <div class="absolute inset-y-0 right-0 w-1 sm:w-1.5 
                                            bg-gradient-to-b from-emerald-400 to-emerald-600"></div>

            {{-- افکت دایره تزئینی (فقط در دسکتاپ) --}}
            <div class="hidden sm:block absolute -top-10 -left-10 w-32 h-32 rounded-full 
                                            bg-emerald-200/30 blur-2xl pointer-events-none"></div>

            <div class="relative flex items-start gap-3 sm:gap-4 p-3.5 sm:p-5 pr-5 sm:pr-6">

                {{-- آیکون --}}
                <div class="shrink-0 w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl 
                                                bg-gradient-to-br from-emerald-400 to-emerald-600 
                                                flex items-center justify-center 
                                                shadow-sm sm:shadow-md shadow-emerald-300/50">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                {{-- متن پیام --}}
                <div class="flex-1 min-w-0 pt-0.5">
                    <p class="text-xs sm:text-sm font-semibold text-emerald-800">
                        عملیات موفق
                    </p>
                    <p class="text-[11px] sm:text-sm text-emerald-700/90 mt-0.5 sm:mt-1 
                                                  leading-relaxed break-words">
                        {{ session("message") }}
                    </p>
                </div>

            {{-- نوار پیشرفت --}}
            <div class="h-0.5 sm:h-1 bg-emerald-100 overflow-hidden">
                <div class="h-full bg-gradient-to-l from-emerald-400 to-emerald-600 animate-shrink"></div>
            </div>
        </div>

        <style>
            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(-12px) scale(0.98);
                }

                to {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }

            .animate-fadeIn {
                animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            @keyframes shrink {
                from {
                    width: 100%;
                }

                to {
                    width: 0%;
                }
            }

            .animate-shrink {
                animation: shrink 5s linear forwards;
            }
        </style>
    @endif


    <div id="messageBox"
        class="hidden mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm shadow-sm">
        <p id="messageText" class="leading-relaxed"></p>
    </div>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50/30 to-slate-100 py-10 px-4">
        <div class="max-w-3xl mx-auto">

            {{-- Header --}}
            <div class="mb-8 text-center">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-100 mb-3">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-slate-800 mb-2">افزودن کاربر جدید</h1>
                <p class="text-slate-500 text-sm">اطلاعات کاربر را تکمیل کنید</p>
            </div>

            {{-- Form Card --}}
            <form action="{{ route('User.createUser') }}" method="POST" enctype="multipart/form-data" id="form_isUser"
                class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 p-6 md:p-8 space-y-6">
                @csrf

                {{-- Image Upload --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">تصویر پروفایل</label>
                    <label class="flex flex-col items-center justify-center w-full h-36 
                                                  border-2 border-dashed border-slate-300 rounded-xl 
                                                  bg-slate-50 cursor-pointer transition-all duration-200
                                                  hover:border-indigo-400 hover:bg-indigo-50/50">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-10 h-10 mb-2 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-sm text-slate-500">
                                <span class="font-semibold text-indigo-600">کلیک کنید</span> یا فایل را بکشید
                            </p>
                            <p class="text-xs text-slate-400 mt-1">PNG, JPG (حداکثر 2MB)</p>
                        </div>
                        <input type="file" name="img" id="img" class="hidden">
                    </label>
                </div>

                {{-- Grid Fields --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Name --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">نام</label>
                        <input type="text" name="name" placeholder="مثلاً: علی" id="name" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                                      bg-slate-50 text-slate-800 placeholder-slate-400
                                                      focus:outline-none focus:border-indigo-500 focus:bg-white 
                                                      focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    </div>

                    {{-- Family --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">نام خانوادگی</label>
                        <input type="text" name="family" placeholder="مثلاً: محمدی" id="family" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                                      bg-slate-50 text-slate-800 placeholder-slate-400
                                                      focus:outline-none focus:border-indigo-500 focus:bg-white 
                                                      focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    </div>

                    {{-- Phone Number --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">شماره موبایل</label>
                        <input type="tel" name="phoneNumber" placeholder="09xxxxxxxxx" dir="ltr" id="phoneNumber" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                                      bg-slate-50 text-slate-800 placeholder-slate-400
                                                      focus:outline-none focus:border-indigo-500 focus:bg-white 
                                                      focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    </div>

                    {{-- National Code --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">کد ملی</label>
                        <input type="text" name="nationalCode" placeholder="xxxxxxxxxx" dir="ltr" id="nationalCode" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                                      bg-slate-50 text-slate-800 placeholder-slate-400
                                                      focus:outline-none focus:border-indigo-500 focus:bg-white 
                                                      focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    </div>

                    {{-- Email --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">ایمیل</label>
                        <input type="email" name="email" placeholder="example@email.com" dir="ltr" id="email" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                                      bg-slate-50 text-slate-800 placeholder-slate-400
                                                      focus:outline-none focus:border-indigo-500 focus:bg-white 
                                                      focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">رمز عبور</label>
                        <input type="password" name="password" placeholder="••••••••" dir="ltr" id="password" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                                      bg-slate-50 text-slate-800 placeholder-slate-400
                                                      focus:outline-none focus:border-indigo-500 focus:bg-white 
                                                      focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    </div>

                    {{-- Role --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">نقش</label>
                        <div class="relative">
                            <select name="role" id="role" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                                           bg-slate-50 text-slate-800 appearance-none
                                                           focus:outline-none focus:border-indigo-500 focus:bg-white 
                                                           focus:ring-4 focus:ring-indigo-100 transition-all duration-200
                                                           cursor-pointer">
                                <option>بدون نقش</option>
                                @foreach ($rols as $rol)
                                    <option value="{{ $rol->id }}">{{ $rol->title }}</option>
                                @endforeach
                            </select>
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Submit Buttons --}}
                <div class="flex flex-col-reverse md:flex-row md:justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="reset" class="w-full md:w-auto md:px-6 py-3 rounded-xl 
                                                   border-2 border-slate-200 text-slate-600 font-semibold
                                                   hover:bg-slate-50 hover:border-slate-300
                                                   transition-all duration-200">
                        انصراف
                    </button>
                    <button type="button" onclick="btCreateUser(event)" class="w-full md:w-auto md:px-10 py-3 rounded-xl 
                                                   bg-gradient-to-r from-indigo-600 to-purple-600 
                                                   text-white font-semibold shadow-lg shadow-indigo-300/50
                                                   hover:from-indigo-700 hover:to-purple-700 
                                                   hover:shadow-indigo-400/60 hover:-translate-y-0.5
                                                   active:translate-y-0 active:shadow-md
                                                   transition-all duration-200">
                        ثبت کاربر
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{asset("assets/js/jquery.js")}}"></script>
    <script>
        let link = "{{url('/')}}/"
        let img = document.getElementById("img")
        let name = document.getElementById("name")
        let family = document.getElementById("family")
        let phoneNumber = document.getElementById("phoneNumber")
        let nationalCode = document.getElementById("nationalCode")
        let email = document.getElementById("email")
        let password = document.getElementById("password")
        let role = document.getElementById("role")
        let messageText = document.getElementById("messageText")
        let messageBox = document.getElementById("messageBox")
        let form_isUser = document.getElementById("form_isUser")
        function btCreateUser(e) {
            e.preventDefault()
            if (!img.value || !name.value || !family.value || !phoneNumber.value || !nationalCode.value || !email.value || !password.value || !role.value) {
                alert("همه فیلد ها الزامیست")
                return
            } else {
                $.ajax({
                    url: link + "api/checkIsUser",
                    type: "POST",
                    dataType: "json",
                    data: { "phoneNumber": phoneNumber.value },
                    success: function (w) {
                        if (w) {
                            form_isUser.submit()
                        }
                        if (!w) {
                            alert("این کاربر موجود است ")
                        }
                    }
                })
            }
        }
        setTimeout(() => {
            messageBox.classList.add("hidden")
        }, 5000)
    </script>
@endsection
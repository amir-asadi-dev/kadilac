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

                {{-- دکمه بستن --}}
                <button type="button" onclick="document.getElementById('messageBox').remove()" class="shrink-0 w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center
                                   text-emerald-500 hover:text-emerald-700 hover:bg-emerald-100/70
                                   active:scale-90 transition-all duration-200">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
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

    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-10 px-4">
        <div class="max-w-2xl mx-auto">

            {{-- Header --}}
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold text-slate-800 mb-2">ایجاد نقش جدید</h1>
                <p class="text-slate-500 text-sm">دسترسی‌های مورد نظر را انتخاب و نام نقش را وارد کنید</p>
            </div>

            {{-- Form Card --}}
            <form action="{{ route("User.createRol") }}" method="POST" id="role_form"
                class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 p-6 md:p-8 space-y-6">
                @csrf

                {{-- Permissions Section --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">
                        دسترسی‌ها
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($permis as $permi)
                            <label class="group relative flex items-center gap-3 p-3 rounded-xl border-2 border-slate-200 
                                                                                              bg-slate-50 cursor-pointer transition-all duration-200
                                                                                              hover:border-indigo-400 hover:bg-indigo-50
                                                                                              has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 
                                                                                              has-[:checked]:shadow-sm">

                                <input type="checkbox" name="permi[]" value="{{ $permi->id }}"
                                    class="role_checkbox peer w-5 h-5 rounded-md border-2 border-slate-300 text-indigo-600 
                                                                                                  focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                                                                                  cursor-pointer accent-indigo-600">

                                <span class="text-sm font-medium text-slate-700 peer-checked:text-indigo-700">
                                    {{ $permi->title }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Role Name Input --}}
                <div>
                    <label for="role" class="block text-sm font-semibold text-slate-700 mb-2">
                        نام نقش
                    </label>
                    <input type="text" id="role" name="role" placeholder="نقش رو بنویس..." class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                                          bg-slate-50 text-slate-800 placeholder-slate-400
                                                          focus:outline-none focus:border-indigo-500 focus:bg-white 
                                                          focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="button" id="bt_role_form" onclick="fnBtSub(event)" class="w-full md:w-auto md:px-10 py-3 rounded-xl 
                                                           bg-gradient-to-r from-indigo-600 to-purple-600 
                                                           text-white font-semibold shadow-lg shadow-indigo-300/50
                                                           hover:from-indigo-700 hover:to-purple-700 
                                                           hover:shadow-indigo-400/60 hover:-translate-y-0.5
                                                           active:translate-y-0 active:shadow-md
                                                           transition-all duration-200">
                        ثبت نقش
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{asset("assets/js/jquery.js")}}"></script>
    <script>
        let messageBox = document.getElementById("messageBox")
        let link = "{{url('/')}}/"
        let role_form = document.getElementById("role_form")
        let role_checkbox = document.querySelectorAll(".role_checkbox")
        let role = document.getElementById("role")
        let bt_role_form = document.getElementById("bt_role_form")
        function fnBtSub(e) {
            e.preventDefault()
            let m = 0
            role_checkbox.forEach(x => {
                if (x.checked) {
                    m++
                }
            })
            if (!m == 0 && !role.value) {
                alert("همه فیلد ها الزامیست")
                return
            }
            if (m == 0) {
                alert("باید حداقل یک دسترسی را انتخاب کنید")
                return
            }
            if (!role.value) {
                alert("اسم نقش الزامیست")
                return
            }
            $.ajax({
                url: link + "api/checkCreateRole",
                type: "POST",
                dataType: "json",
                data: { "roleName": role.value },
                success: function (w) {
                    if (w) {
                        role_form.submit();
                    }
                },
                error: function (w) {
                    if (!w) {
                        alert("این نقش موجود است لطفا نقش دیگری را ثبت کنید");
                    }
                }
            })

        }
        setTimeout(function () {
            messageBox.classList.add("hidden")
        }, 5000)
    </script>
@endsection
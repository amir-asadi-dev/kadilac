
@extends('dashbord')

@section("content2")
<div class="min-h-screen bg-[#f5f6fb] p-3 sm:p-5 lg:p-7 mb-20" dir="rtl">
    <div class="max-w-6xl mx-auto">

        {{-- عنوان صفحه --}}
        <header class="mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-[#e4063c]/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM5 21a7 7 0 0114 0H5z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-[#0d101c]">
                        ویرایش پروفایل
                    </h1>
                    <p class="text-xs sm:text-sm text-[#9295a3] mt-1">
                        داشبورد / پروفایل / ویرایش
                    </p>
                </div>
            </div>
        </header>

        <form id="form"
            action="{{ route('User.updateProfile') }}"
            method="POST"
            enctype="multipart/form-data"
            class="grid grid-cols-1 lg:grid-cols-[1fr_300px] gap-5 items-start">

            @csrf

            <input type="hidden" name="id" value="{{ $user->id }}">

            {{-- اطلاعات اصلی --}}
            <div class="space-y-5 min-w-0">

                <section class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm p-4 sm:p-6">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-9 h-9 rounded-xl bg-[#e4063c]/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM5 21a7 7 0 0114 0H5z" />
                            </svg>
                        </div>
                        <h2 class="font-extrabold text-[#0d101c]">اطلاعات شخصی</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <label for="name" class="block text-sm font-bold text-[#263746] mb-2">
                                نام <span class="text-[#e4063c]">*</span>
                            </label>
                            <input id="name" type="text" name="name"
                                value="{{ old('name', $user->name) }}" required
                                class="w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 py-3 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:ring-2 focus:ring-[#e4063c]/10">
                            @error('name')
                                <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="family" class="block text-sm font-bold text-[#263746] mb-2">
                                نام خانوادگی <span class="text-[#e4063c]">*</span>
                            </label>
                            <input id="family" type="text" name="family"
                                value="{{ old('family', $user->family) }}" required
                                class="w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 py-3 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:ring-2 focus:ring-[#e4063c]/10">
                            @error('family')
                                <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-bold text-[#263746] mb-2">
                                ایمیل
                            </label>
                            <input id="email" name="email" type="email"
                                value="{{ old('email', $user->email) }}" dir="ltr"
                                class="w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 py-3 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:ring-2 focus:ring-[#e4063c]/10">
                            @error('email')
                                <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="nationalCode" class="block text-sm font-bold text-[#263746] mb-2">
                                کد ملی
                            </label>
                            <input id="nationalCode" name="nationalCode" type="text"
                                value="{{ old('nationalCode', $user->nationalCode) }}" dir="ltr"
                                class="w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 py-3 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:ring-2 focus:ring-[#e4063c]/10">
                            @error('nationalCode')
                                <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </section>

                {{-- تغییر رمز --}}
                <section class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm p-4 sm:p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-9 h-9 rounded-xl bg-[#e4063c]/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm3-9V7a3 3 0 016 0v3" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-extrabold text-[#0d101c]">تغییر رمز عبور</h2>
                            <p class="text-xs text-[#9295a3] mt-1">در صورت تمایل رمز جدید خود را وارد کنید.</p>
                        </div>
                    </div>

                    <div>
                        <label for="old" class="block text-sm font-bold text-[#263746] mb-2">
                            رمز عبور جدید
                        </label>
                        <input name="password" id="old" type="password"
                            value="" autocomplete="new-password" dir="ltr"
                            placeholder="رمز عبور جدید را وارد کنید"
                            class="w-full rounded-xl border border-[#e7e7eb] bg-[#f7f8fc] px-4 py-3 text-sm text-[#0d101c] outline-none transition focus:border-[#e4063c] focus:ring-2 focus:ring-[#e4063c]/10">
                        @error('password')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- دکمه ها --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit"
                        class="flex-1 flex items-center justify-center gap-2 rounded-xl bg-[#e4063c] hover:bg-[#c90034] text-white font-bold py-3.5 transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>
                        ذخیره تغییرات
                    </button>

                    <button type="reset"
                        class="flex-1 sm:flex-none sm:min-w-40 rounded-xl bg-white border border-[#e7e7eb] text-[#263746] font-bold py-3.5 hover:bg-[#f7f8fc] transition">
                        بازنشانی فرم
                    </button>
                </div>

                <p id="msg" role="status" class="font-medium text-sm"></p>

            </div>

            {{-- تصویر پروفایل --}}
            <aside class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm p-5 sm:p-6 text-center order-first lg:order-last">

                <h2 class="font-extrabold text-[#0d101c] mb-5">
                    تصویر پروفایل
                </h2>

                <div class="relative w-36 h-36 mx-auto">
                    @if (!$user->img)
                        <img id="avatar"
                            src="{{ asset('assets/img/user.jpg') }}"
                            alt="تصویر پروفایل"
                            class="w-36 h-36 rounded-full object-cover border-4 border-[#e4063c]/10">
                    @else
                        <img id="avatar"
                            src="{{ asset('storage/'.$user->img) }}"
                            alt="تصویر پروفایل"
                            class="w-36 h-36 rounded-full object-cover border-4 border-[#e4063c]/10">
                    @endif
                </div>

                <p class="text-xs text-[#9295a3] mt-4 mb-4">
                    برای تغییر تصویر پروفایل روی دکمه زیر کلیک کنید.
                </p>

                <label for="file"
                    class="inline-flex items-center justify-center gap-2 w-full rounded-xl bg-[#e4063c]/10 text-[#e4063c] hover:bg-[#e4063c] hover:text-white font-bold text-sm py-3 cursor-pointer transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 16l4.5-4.5a2.1 2.1 0 013 0L16 16m-2-2l1.5-1.5a2.1 2.1 0 013 0L20 14m-9-7h.01M4 6h16v12H4z" />
                    </svg>
                    تغییر عکس پروفایل

                    <input id="file" type="file" name="file" accept="image/*" class="hidden">
                </label>

                @error('file')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror

                <div class="mt-5 pt-4 border-t border-[#e7e7eb]">
                    <p class="text-xs text-[#9295a3]">
                        تصویر جدید بعد از ذخیره تغییرات ثبت خواهد شد.
                    </p>
                </div>

            </aside>

        </form>
    </div>
</div>

{{-- پیش نمایش عکس انتخاب شده --}}
<script>
    document.getElementById('file')?.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            event.target.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            document.getElementById('avatar').src = e.target.result;
        };

        reader.readAsDataURL(file);
    });
</script>
@endsection

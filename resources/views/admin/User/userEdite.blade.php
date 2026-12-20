@extends("dashbord")
@section("content2")

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50/30 to-slate-100 py-10 px-4">
    <div class="max-w-3xl mx-auto">

        {{-- ===== Header ===== --}}
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl 
                        bg-gradient-to-br from-amber-500 to-orange-600 mb-3 
                        shadow-lg shadow-amber-300/50">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-slate-800 mb-2">ویرایش کاربر</h1>
            <p class="text-slate-500 text-sm">
                اطلاعات کاربر <span class="font-semibold text-indigo-600">{{ $user->name }} {{ $user->family }}</span> را ویرایش کنید
            </p>
        </div>

        {{-- ===== Success Message ===== --}}
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 
                        text-emerald-700 text-sm flex items-center gap-2">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- ===== Form Card ===== --}}
        <form action="{{ route('User.update') }}" method="POST" enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 p-6 md:p-8 space-y-6">
            @csrf

            <input type="hidden" name="id" value="{{ $user->id }}">

            {{-- Image Upload --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">تصویر پروفایل</label>
                <label class="flex flex-col items-center justify-center w-full h-40 
                              border-2 border-dashed border-slate-300 rounded-xl 
                              bg-slate-50 cursor-pointer transition-all duration-200
                              hover:border-indigo-400 hover:bg-indigo-50/50 relative overflow-hidden">

                    @if ($user->img)
                        <img src="{{ asset('storage/' . $user->img) }}" alt="{{ $user->name }}"
                             class="absolute inset-0 w-full h-full object-contain p-2">
                        <div class="absolute inset-0 bg-black/0 hover:bg-black/40 
                                    flex items-center justify-center opacity-0 hover:opacity-100 
                                    transition-all duration-200">
                            <span class="text-white font-semibold text-sm">تغییر تصویر</span>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-10 h-10 mb-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <p class="text-sm text-slate-500">
                                <span class="font-semibold text-indigo-600">کلیک کنید</span> یا فایل را بکشید
                            </p>
                            <p class="text-xs text-slate-400 mt-1">PNG, JPG (حداکثر 2MB)</p>
                        </div>
                    @endif

                    <input type="file" name="img" class="hidden">
                </label>
                @error('img')
                    <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            {{-- Grid Fields --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">نام</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                           placeholder="مثلاً: علی"
                           class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                  bg-slate-50 text-slate-800 placeholder-slate-400
                                  focus:outline-none focus:border-indigo-500 focus:bg-white 
                                  focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Family --}}
                <div>
                    <label for="family" class="block text-sm font-semibold text-slate-700 mb-2">نام خانوادگی</label>
                    <input type="text" id="family" name="family" value="{{ old('family', $user->family) }}"
                           placeholder="مثلاً: محمدی"
                           class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                  bg-slate-50 text-slate-800 placeholder-slate-400
                                  focus:outline-none focus:border-indigo-500 focus:bg-white 
                                  focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    @error('family')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone Number --}}
                <div>
                    <label for="phoneNumber" class="block text-sm font-semibold text-slate-700 mb-2">
                        شماره موبایل
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </span>
                        <input type="tel" id="phoneNumber" name="phoneNumber" 
                               value="{{ old('phoneNumber', $user->phoneNumber) }}"
                               placeholder="09123456789" dir="ltr"
                               class="w-full pr-11 pl-4 py-3 rounded-xl border-2 border-slate-200 
                                      bg-slate-50 text-slate-800 placeholder-slate-400
                                      focus:outline-none focus:border-indigo-500 focus:bg-white 
                                      focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    </div>
                    @error('phoneNumber')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- National Code --}}
                <div>
                    <label for="nationalCode" class="block text-sm font-semibold text-slate-700 mb-2">کد ملی</label>
                    <input type="text" id="nationalCode" name="nationalCode" 
                           value="{{ old('nationalCode', $user->nationalCode) }}"
                           placeholder="xxxxxxxxxx" dir="ltr" maxlength="10"
                           class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                  bg-slate-50 text-slate-800 placeholder-slate-400
                                  focus:outline-none focus:border-indigo-500 focus:bg-white 
                                  focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    @error('nationalCode')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">ایمیل</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                               placeholder="example@email.com" dir="ltr"
                               class="w-full pr-11 pl-4 py-3 rounded-xl border-2 border-slate-200 
                                      bg-slate-50 text-slate-800 placeholder-slate-400
                                      focus:outline-none focus:border-indigo-500 focus:bg-white 
                                      focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="md:col-span-2">
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                        رمز عبور
                        <span class="text-xs font-normal text-slate-400">(اختیاری)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" 
                               placeholder="در صورت تمایل پر کنید" dir="ltr"
                               class="w-full pr-11 pl-4 py-3 rounded-xl border-2 border-slate-200 
                                      bg-slate-50 text-slate-800 placeholder-slate-400
                                      focus:outline-none focus:border-indigo-500 focus:bg-white 
                                      focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                        {{-- Toggle Password Visibility --}}
                        <button type="button" onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 
                                       hover:text-indigo-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <p class="text-xs text-slate-400 mt-1.5">
                        اگر نمی‌خواهید رمز را تغییر دهید، این فیلد را خالی بگذارید.
                    </p>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Role --}}
                <div class="md:col-span-2">
                    <label for="role" class="block text-sm font-semibold text-slate-700 mb-2">نقش</label>
                    <div class="relative">
                        <select name="role" id="role"
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                                       bg-slate-50 text-slate-800 appearance-none
                                       focus:outline-none focus:border-indigo-500 focus:bg-white 
                                       focus:ring-4 focus:ring-indigo-100 transition-all duration-200
                                       cursor-pointer">
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role', $user->role_id) == $role->id ? 'selected' : '' }}>
                                    {{ $role->title }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-4 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                    @error('role')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex flex-col-reverse md:flex-row md:justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ url()->previous() }}"
                   class="w-full md:w-auto md:px-6 py-3 rounded-xl 
                          border-2 border-slate-200 text-slate-600 font-semibold text-center
                          hover:bg-slate-50 hover:border-slate-300
                          transition-all duration-200">
                    انصراف
                </a>
                <button type="submit"
                        class="w-full md:w-auto md:px-10 py-3 rounded-xl 
                               bg-gradient-to-r from-amber-500 to-orange-600 
                               text-white font-semibold shadow-lg shadow-amber-300/50
                               hover:from-amber-600 hover:to-orange-700 
                               hover:shadow-amber-400/60 hover:-translate-y-0.5
                               active:translate-y-0 active:shadow-md
                               transition-all duration-200">
                    ذخیره تغییرات
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Toggle Password Script --}}
<script>
    function togglePassword(fieldId, btn) {
        const input = document.getElementById(fieldId);
        input.type = input.type === 'password' ? 'text' : 'password';
        btn.classList.toggle('text-indigo-600');
    }
</script>

@endsection
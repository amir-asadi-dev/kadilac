
@extends("dashbord")

@section("content2")

<div class="min-h-screen bg-[#f5f6fb] py-8 px-4" dir="rtl">

    <div class="max-w-2xl mx-auto">

        {{-- Header --}}
        <div class="mb-7">
            <div class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-2xl bg-[#e4063c]/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#e4063c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 7h16M4 12h16M4 17h16M8 7v10m8-10v10"/>
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-[#0d101c]">
                        ویرایش مدل خودرو
                    </h1>
                    <p class="text-sm text-[#9295a3] mt-1">
                        اطلاعات مدل خودرو را ویرایش کنید.
                    </p>
                </div>

            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('modell.update') }}"
              method="POST"
              class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm overflow-hidden">

            @csrf

            <input type="hidden" name="id" value="{{ $modell->id }}">

            <div class="px-5 md:px-7 py-5 border-b border-[#eeeeF2]">
                <h2 class="font-bold text-[#0d101c]">اطلاعات مدل خودرو</h2>
                <p class="text-xs text-[#9295a3] mt-1">
                    اطلاعات موردنظر را تغییر دهید.
                </p>
            </div>

            <div class="p-5 md:p-7 space-y-5">

                {{-- Model Name --}}
                <div>
                    <label for="title" class="block text-sm font-semibold text-[#263746] mb-2">
                        اسم مدل
                    </label>

                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title', $modell->title) }}"
                           placeholder="نام مدل خودرو را وارد کنید"
                           class="w-full px-4 py-3 rounded-xl border border-[#e7e7eb]
                                  bg-[#f7f8fc] text-[#0d101c] text-sm
                                  placeholder:text-[#b2b4bf] outline-none
                                  focus:bg-white focus:border-[#e4063c]
                                  focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                    @error('title')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Brand --}}
                <div>
                    <label for="brand_id" class="block text-sm font-semibold text-[#263746] mb-2">
                        اسم برند
                    </label>

                    <div class="relative">
                        <select name="brand_id"
                                id="brand_id"
                                class="w-full appearance-none px-4 py-3 rounded-xl
                                       border border-[#e7e7eb] bg-[#f7f8fc]
                                       text-[#0d101c] text-sm cursor-pointer
                                       outline-none focus:bg-white focus:border-[#e4063c]
                                       focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}"
                                    {{ old('brand_id', $modell->brand_id) == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->title }}
                                </option>
                            @endforeach

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-4 text-[#9295a3]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    @error('brand_id')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Active Status --}}
                <div>
                    <label for="is_active" class="block text-sm font-semibold text-[#263746] mb-2">
                        وضعیت فعالیت
                    </label>

                    <div class="relative">
                        <select name="is_active"
                                id="is_active"
                                class="w-full appearance-none px-4 py-3 rounded-xl
                                       border border-[#e7e7eb] bg-[#f7f8fc]
                                       text-[#0d101c] text-sm cursor-pointer
                                       outline-none focus:bg-white focus:border-[#e4063c]
                                       focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                            <option value="1" {{ old('is_active', $modell->is_active) == '1' ? 'selected' : '' }}>
                                فعال شود
                            </option>

                            <option value="0" {{ old('is_active', $modell->is_active) == '0' ? 'selected' : '' }}>
                                فعال نشود
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-4 text-[#9295a3]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    @error('is_active')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Show In Home --}}
                <div>
                    <label for="show_in_home" class="block text-sm font-semibold text-[#263746] mb-2">
                        نمایش در صفحه اول
                    </label>

                    <div class="relative">
                        <select name="show_in_home"
                                id="show_in_home"
                                class="w-full appearance-none px-4 py-3 rounded-xl
                                       border border-[#e7e7eb] bg-[#f7f8fc]
                                       text-[#0d101c] text-sm cursor-pointer
                                       outline-none focus:bg-white focus:border-[#e4063c]
                                       focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                            <option value="1" {{ old('show_in_home', $modell->show_in_home) == '1' ? 'selected' : '' }}>
                                دیده شود
                            </option>

                            <option value="0" {{ old('show_in_home', $modell->show_in_home) == '0' ? 'selected' : '' }}>
                                دیده نشود
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-4 text-[#9295a3]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    @error('show_in_home')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Buttons --}}
            <div class="px-5 md:px-7 py-5 bg-[#fafafd] border-t border-[#eeeeF2]
                        flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                <a href="{{ url()->previous() }}"
                   class="w-full sm:w-auto px-7 py-3 rounded-xl border border-[#e7e7eb]
                          bg-white text-[#263746] text-sm font-semibold text-center
                          hover:bg-[#f5f6fb] transition-all">
                    انصراف
                </a>

                <button type="submit"
                        class="w-full sm:w-auto px-9 py-3 rounded-xl bg-[#e4063c]
                               text-white text-sm font-bold hover:bg-[#c90034]
                               shadow-lg shadow-[#e4063c]/20 transition-all active:scale-[0.98]">
                    ذخیره تغییرات
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

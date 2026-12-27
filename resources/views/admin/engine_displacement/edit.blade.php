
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
                              d="M12 8v8m-4-4h8m-9 8h10a2 2 0 002-2V6a2 2 0 00-2-2H9L5 8v10a2 2 0 002 2z"/>
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-[#0d101c]">
                        ویرایش حجم موتور
                    </h1>
                    <p class="text-sm text-[#9295a3] mt-1">
                        اطلاعات حجم موتور را ویرایش کنید.
                    </p>
                </div>

            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('engine_displacement.update') }}"
              method="POST"
              class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm overflow-hidden">

            @csrf

            <input type="hidden" name="id" value="{{ $engine_displacement->id }}">

            <div class="px-5 md:px-7 py-5 border-b border-[#eeeeF2]">
                <h2 class="font-bold text-[#0d101c]">اطلاعات حجم موتور</h2>
                <p class="text-xs text-[#9295a3] mt-1">
                    اطلاعات موردنظر را تغییر دهید.
                </p>
            </div>

            <div class="p-5 md:p-7 space-y-5">

                {{-- Title --}}
                <div>
                    <label for="title" class="block text-sm font-semibold text-[#263746] mb-2">
                        حجم موتور
                    </label>

                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title', $engine_displacement->title) }}"
                           placeholder="مثلاً: 1600 یا 2000 سی‌سی"
                           class="w-full px-4 py-3 rounded-xl border border-[#e7e7eb]
                                  bg-[#f7f8fc] text-[#0d101c] text-sm
                                  placeholder:text-[#b2b4bf] outline-none
                                  focus:bg-white focus:border-[#e4063c]
                                  focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                    @error('title')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Summary --}}
                <div>
                    <label for="summry" class="block text-sm font-semibold text-[#263746] mb-2">
                        خلاصه
                    </label>

                    <textarea name="summry"
                              id="summry"
                              rows="3"
                              placeholder="توضیح کوتاهی درباره حجم موتور وارد کنید..."
                              class="w-full px-4 py-3 rounded-xl border border-[#e7e7eb]
                                     bg-[#f7f8fc] text-[#0d101c] text-sm resize-y
                                     placeholder:text-[#b2b4bf] outline-none
                                     focus:bg-white focus:border-[#e4063c]
                                     focus:ring-4 focus:ring-[#e4063c]/10 transition-all">{{ old('summry', $engine_displacement->summry) }}</textarea>

                    @error('summry')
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


@extends("dashbord")

@section("content2")

<div class="min-h-screen bg-[#f5f6fb] py-8 px-4" dir="rtl">

    <div class="max-w-2xl mx-auto">

        {{-- Header --}}
        <div class="mb-7">
            <div class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-2xl bg-[#e4063c]/10
                            flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#e4063c]" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-[#0d101c]">
                        ویرایش نوع بدنه خودرو
                    </h1>
                    <p class="text-sm text-[#9295a3] mt-1">
                        اطلاعات نوع بدنه خودرو را ویرایش کنید.
                    </p>
                </div>

            </div>
        </div>

        {{-- Form Card --}}
        <form action="{{ route('car_body_type.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white rounded-2xl border border-[#e7e7eb] shadow-sm overflow-hidden">

            @csrf

            <input type="hidden" name="id" value="{{ $car_body_type->id }}">

            {{-- Form Header --}}
            <div class="px-5 md:px-7 py-5 border-b border-[#eeeeF2]">
                <h2 class="font-bold text-[#0d101c]">
                    اطلاعات نوع بدنه
                </h2>
                <p class="text-xs text-[#9295a3] mt-1">
                    اطلاعات موردنظر را تغییر دهید.
                </p>
            </div>

            <div class="p-5 md:p-7 space-y-5">

                {{-- Title --}}
                <div>
                    <label for="title"
                           class="block text-sm font-semibold text-[#263746] mb-2">
                        نام نوع بدنه
                    </label>

                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title', $car_body_type->title) }}"
                           placeholder="مثلاً: سدان، شاسی‌بلند و ..."
                           class="w-full px-4 py-3 rounded-xl border border-[#e7e7eb]
                                  bg-[#f7f8fc] text-[#0d101c] text-sm
                                  placeholder:text-[#b2b4bf]
                                  outline-none focus:bg-white focus:border-[#e4063c]
                                  focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                    @error('title')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description"
                           class="block text-sm font-semibold text-[#263746] mb-2">
                        توضیحات نوع بدنه
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="3"
                              placeholder="توضیحات مربوط به این نوع بدنه را وارد کنید..."
                              class="w-full px-4 py-3 rounded-xl border border-[#e7e7eb]
                                     bg-[#f7f8fc] text-[#0d101c] text-sm resize-y
                                     placeholder:text-[#b2b4bf]
                                     outline-none focus:bg-white focus:border-[#e4063c]
                                     focus:ring-4 focus:ring-[#e4063c]/10 transition-all">{{ old('description', $car_body_type->description) }}</textarea>

                    @error('description')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Image --}}
                <div>
                    <label for="file"
                           class="block text-sm font-semibold text-[#263746] mb-2">
                        تصویر نوع بدنه
                    </label>

                    @if ($car_body_type->file)
                        <div class="mb-3 rounded-xl border border-[#e7e7eb]
                                    bg-[#fafafd] p-3 flex items-center gap-3">

                            <img src="{{ asset('storage/' . $car_body_type->file) }}"
                                 alt="{{ $car_body_type->title }}"
                                 class="w-20 h-20 rounded-xl object-cover border border-[#e7e7eb]">

                            <div>
                                <p class="text-sm font-semibold text-[#263746]">
                                    تصویر فعلی
                                </p>
                                <p class="text-xs text-[#9295a3] mt-1">
                                    برای تغییر تصویر، فایل جدید انتخاب کنید.
                                </p>
                            </div>

                        </div>
                    @endif

                    <label for="file"
                           class="flex flex-col items-center justify-center w-full
                                  min-h-36 rounded-2xl border-2 border-dashed
                                  border-[#e7e7eb] bg-[#fafafd] cursor-pointer
                                  hover:border-[#e4063c] hover:bg-[#fff8fa]
                                  transition-all p-5">

                        <div class="w-12 h-12 rounded-xl bg-[#e4063c]/10
                                    flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-[#e4063c]" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>

                        <p class="text-sm text-[#263746]">
                            <span class="font-bold text-[#e4063c]">انتخاب تصویر</span>
                            برای بارگذاری
                        </p>

                        <p id="fileName" class="text-xs text-[#9295a3] mt-2">
                            هنوز فایلی انتخاب نشده است.
                        </p>

                        <input type="file" name="file" id="file"
                               accept="image/*" class="hidden">
                    </label>

                    @error('file')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Active Status --}}
                <div>
                    <label for="is_active"
                           class="block text-sm font-semibold text-[#263746] mb-2">
                        وضعیت نمایش
                    </label>

                    <div class="relative">
                        <select name="is_active" id="is_active"
                                class="w-full appearance-none px-4 py-3 rounded-xl
                                       border border-[#e7e7eb] bg-[#f7f8fc]
                                       text-[#0d101c] text-sm cursor-pointer
                                       outline-none focus:bg-white focus:border-[#e4063c]
                                       focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                            <option value="1"
                                {{ old('is_active', $car_body_type->is_active) == '1' ? 'selected' : '' }}>
                                فعال شود
                            </option>

                            <option value="0"
                                {{ old('is_active', $car_body_type->is_active) == '0' ? 'selected' : '' }}>
                                فعال نشود
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-4 text-[#9295a3]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    @error('is_active')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Show In Home --}}
                <div>
                    <label for="show_in_home"
                           class="block text-sm font-semibold text-[#263746] mb-2">
                        نمایش در صفحه اول
                    </label>

                    <div class="relative">
                        <select name="show_in_home" id="show_in_home"
                                class="w-full appearance-none px-4 py-3 rounded-xl
                                       border border-[#e7e7eb] bg-[#f7f8fc]
                                       text-[#0d101c] text-sm cursor-pointer
                                       outline-none focus:bg-white focus:border-[#e4063c]
                                       focus:ring-4 focus:ring-[#e4063c]/10 transition-all">

                            <option value="1"
                                {{ old('show_in_home', $car_body_type->show_in_home) == '1' ? 'selected' : '' }}>
                                نمایش داده شود
                            </option>

                            <option value="0"
                                {{ old('show_in_home', $car_body_type->show_in_home) == '0' ? 'selected' : '' }}>
                                نمایش داده نشود
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-4 text-[#9295a3]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    @error('show_in_home')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Buttons --}}
            <div class="px-5 md:px-7 py-5 bg-[#fafafd]
                        border-t border-[#eeeeF2]
                        flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                <a href="{{ url()->previous() }}"
                   class="w-full sm:w-auto px-7 py-3 rounded-xl
                          border border-[#e7e7eb] bg-white
                          text-[#263746] text-sm font-semibold text-center
                          hover:bg-[#f5f6fb] transition-all">
                    انصراف
                </a>

                <button type="submit"
                        class="w-full sm:w-auto px-9 py-3 rounded-xl
                               bg-[#e4063c] text-white text-sm font-bold
                               hover:bg-[#c90034] shadow-lg
                               shadow-[#e4063c]/20 transition-all
                               active:scale-[0.98]">
                    ذخیره تغییرات
                </button>

            </div>

        </form>

    </div>

</div>

{{-- نمایش نام فایل انتخاب‌شده --}}
<script>
    document.getElementById('file').addEventListener('change', function () {
        const fileName = document.getElementById('fileName');

        fileName.textContent = this.files.length
            ? this.files[0].name
            : 'هنوز فایلی انتخاب نشده است.';
    });
</script>

@endsection

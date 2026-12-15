@extends("dashbord")
@section("content")
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-10 px-4">
    <div class="max-w-2xl mx-auto">
        
        {{-- Header --}}
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-slate-800 mb-2">ایجاد نقش جدید</h1>
            <p class="text-slate-500 text-sm">دسترسی‌های مورد نظر را انتخاب و نام نقش را وارد کنید</p>
        </div>

        {{-- Form Card --}}
        <form action="{{ route("User.createRol") }}" method="POST" 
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
                            
                            <input type="checkbox" 
                                   name="permi[]" value="{{ $permi->id }}"
                                   class="peer w-5 h-5 rounded-md border-2 border-slate-300 text-indigo-600 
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
                <input type="text" 
                       id="role"
                       name="role"
                       placeholder="نقش رو بنویس..."
                       class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 
                              bg-slate-50 text-slate-800 placeholder-slate-400
                              focus:outline-none focus:border-indigo-500 focus:bg-white 
                              focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
            </div>

            {{-- Submit Button --}}
            <div class="pt-2">
                <button type="submit"
                        class="w-full md:w-auto md:px-10 py-3 rounded-xl 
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
@endsection
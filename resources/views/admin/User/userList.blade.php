@extends("dashbord")
@section("content2")

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50/30 to-slate-100 py-10 px-4">
        <div class="max-w-7xl mx-auto space-y-6">

            {{-- ===== Page Header ===== --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        لیست کاربران
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        مجموع {{ $users->count() }} کاربر در سیستم ثبت شده است
                    </p>
                </div>

                <a href="{{ route('User.userCreate') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                                  bg-gradient-to-r from-indigo-600 to-purple-600
                                  text-white font-semibold text-sm
                                  shadow-lg shadow-indigo-300/50
                                  hover:from-indigo-700 hover:to-purple-700
                                  hover:-translate-y-0.5 active:translate-y-0
                                  transition-all duration-200 self-start sm:self-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    افزودن کاربر
                </a>
            </div>

            {{-- ===== Table Card ===== --}}
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 overflow-hidden">

                {{-- Search Bar --}}
                <div class="p-4 md:p-6 border-b border-slate-100">
                    <div class="relative max-w-md">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" id="searchInput" placeholder="جستجوی کاربر..." class="w-full pr-10 pl-4 py-2.5 rounded-xl border-2 border-slate-200
                                              bg-slate-50 text-slate-800 placeholder-slate-400 text-sm
                                              focus:outline-none focus:border-indigo-500 focus:bg-white
                                              focus:ring-4 focus:ring-indigo-100 transition-all duration-200">
                    </div>
                </div>

                {{-- Table Wrapper (for horizontal scroll on mobile) --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-right" id="usersTable">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr class="text-slate-600 text-xs uppercase">
                                <th class="px-4 md:px-6 py-4 font-semibold text-right">کاربر</th>
                                <th class="px-4 md:px-6 py-4 font-semibold text-right hidden md:table-cell">موبایل</th>
                                <th class="px-4 md:px-6 py-4 font-semibold text-right hidden lg:table-cell">ایمیل</th>
                                <th class="px-4 md:px-6 py-4 font-semibold text-right hidden lg:table-cell">کد ملی</th>
                                <th class="px-4 md:px-6 py-4 font-semibold text-center">نقش</th>
                                <th class="px-4 md:px-6 py-4 font-semibold text-center">عملیات</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($users as $user)
                                <tr class="hover:bg-indigo-50/40 transition-colors duration-150">

                                    {{-- User (Avatar + Name) --}}
                                    <td class="px-4 md:px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($user->img)
                                                <img src="{{ asset('storage/' . $user->img) }}" alt="{{ $user->name }}"
                                                    class="w-10 h-10 rounded-xl object-cover ring-2 ring-slate-100 shrink-0">
                                            @else
                                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600
                                                                                            flex items-center justify-center text-white font-bold text-sm
                                                                                            shadow-md shrink-0">
                                                    {{ mb_substr($user->name ?? 'U', 0, 1) }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-800 truncate">
                                                    {{ $user->name }} {{ $user->family }}
                                                </p>
                                                <p class="text-xs text-slate-500 md:hidden" dir="ltr">
                                                    {{ $user->phoneNumber ?? '---' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Phone --}}
                                    <td class="px-4 md:px-6 py-4 hidden md:table-cell text-slate-600" dir="ltr">
                                        {{ $user->phoneNumber ?? '---' }}
                                    </td>

                                    {{-- Email --}}
                                    <td class="px-4 md:px-6 py-4 hidden lg:table-cell text-slate-600" dir="ltr">
                                        {{ $user->email ?? '---' }}
                                    </td>

                                    {{-- National Code --}}
                                    <td class="px-4 md:px-6 py-4 hidden lg:table-cell text-slate-600" dir="ltr">
                                        {{ $user->nationalCode ?? '---' }}
                                    </td>

                                    {{-- Role --}}
                                    <td class="px-4 md:px-6 py-4 text-center">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                                                         bg-indigo-100 text-indigo-700 border border-indigo-200">

                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-4 md:px-6 py-4">
                                        <div class="flex items-center justify-center gap-1">

                                            {{-- Edit --}}
                                            <a href="{{ route("User.edite", ["id" => $user->id]) }}" title="ویرایش" class="p-2 rounded-lg text-slate-500 hover:text-amber-600 
                                                                          hover:bg-amber-50 transition-colors duration-200">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                </svg>
                                            </a>

                                            {{-- Delete --}}
                                            <a href="{{ route("User.delete", ["id" => $user->id]) }}" title="حذف"
                                                class="p-2 rounded-lg text-slate-500 hover:text-red-600 
                                                                                   hover:bg-red-50 transition-colors duration-200">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </a>


                                        </div>
                                    </td>

                                </tr>
                            @empty
                                {{-- Empty State --}}
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center">
                                                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </div>
                                            <p class="text-slate-500 font-medium">هیچ کاربری یافت نشد</p>
                                            <a href="{{ route('User.userCreate') }}"
                                                class="text-sm text-indigo-600 font-semibold hover:underline">
                                                افزودن اولین کاربر
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Table Footer --}}
                @if ($users->count() > 0)
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                        <p class="text-xs text-slate-500">
                            نمایش {{ $users->count() }} کاربر
                        </p>
                        {{-- اگر pagination داری، اینجا قرار بده --}}
                        {{-- {{ $users->links() }} --}}
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- Search Script --}}
    <script>
        document.getElementById('searchInput')?.addEventListener('input', function (e) {
            const term = e.target.value.trim().toLowerCase();
            document.querySelectorAll('#usersTable tbody tr').forEach(row => {
                if (row.querySelector('td[colspan]')) return; // skip empty row
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });
    </script>

@endsection
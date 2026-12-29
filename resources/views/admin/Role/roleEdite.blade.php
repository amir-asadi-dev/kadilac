
@extends("dashbord")

@section("content2")

<style>
    @keyframes toastEnter {
        from {
            opacity: 0;
            transform: translateY(-25px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes toastLeave {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-25px);
        }
    }

    .toast-enter {
        animation: toastEnter .4s ease forwards;
    }

    .toast-leave {
        animation: toastLeave .4s ease forwards;
    }
</style>


{{-- Toast Message --}}
@if(session('message') || $errors->any())

    <div id="toastMessage"
        class="fixed top-5 left-3 right-3 sm:left-auto sm:right-1/2
        sm:translate-x-1/2 sm:w-[420px] z-[9999]
        rounded-2xl shadow-xl overflow-hidden
        {{ session('message') ? 'bg-green-600' : 'bg-red-600' }} text-white toast-enter">

        <div class="flex items-center gap-3 p-4">

            {{-- Icon --}}
            <div class="w-10 h-10 rounded-xl bg-white/20
                flex items-center justify-center shrink-0">

                @if(session('message'))

                    <svg class="w-6 h-6" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2"
                            d="m5 12 4 4L19 6" />

                    </svg>

                @else

                    <svg class="w-6 h-6" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2"
                            d="M12 9v4m0 4h.01M10.3 3.9 1.8 18.5A2 2 0 0 0 3.5 21h17a2 2 0 0 0 1.7-2.5L13.7 3.9a2 2 0 0 0-3.4 0Z" />

                    </svg>

                @endif

            </div>


            {{-- Message --}}
            <div class="flex-1 min-w-0">

                <p class="font-black text-sm mb-1">

                    {{ session('message') ? 'عملیات موفق' : 'خطا در اطلاعات' }}

                </p>

                <p class="text-sm text-white/90 leading-6">

                    @if(session('message'))

                        {{ session('message') }}

                    @else

                        {{ $errors->first() }}

                    @endif

                </p>

            </div>


            {{-- Close --}}
            <button type="button"
                onclick="closeToast()"
                class="w-8 h-8 rounded-lg hover:bg-white/20
                flex items-center justify-center shrink-0">

                <svg class="w-5 h-5" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2"
                        d="m6 6 12 12M18 6 6 18" />

                </svg>

            </button>

        </div>

        {{-- Progress --}}
        <div class="h-1 bg-white/20">

            <div id="toastProgress"
                class="h-full bg-white w-full"
                style="transition: width 4s linear;">

            </div>

        </div>

    </div>

@endif


<div class="min-h-screen w-full bg-[#f5f6fb] px-3 py-6 sm:px-5 sm:py-8 pb-28 lg:pb-8" dir="rtl">

    <main class="max-w-5xl mx-auto">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-white border border-[#e7e7eb]
                    shadow-sm flex items-center justify-center shrink-0">

                    <svg class="w-7 h-7 text-[#e4063c]" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />

                    </svg>

                </div>

                <div>

                    <h1 class="text-xl sm:text-2xl font-black text-[#0d101c]">
                        ویرایش نقش
                    </h1>

                    <p class="text-sm text-[#9295a3] mt-2">
                        تغییر نام و مدیریت مجوزهای نقش
                    </p>

                </div>

            </div>


            <a href="{{ route('Role.list') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl
                bg-white border border-[#e7e7eb] text-[#263746]
                px-5 py-3.5 text-sm font-bold hover:bg-[#f7f8fc] transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M15 18l-6-6 6-6" />

                </svg>

                بازگشت به لیست نقش‌ها

            </a>

        </div>


        {{-- Breadcrumb --}}
        <div class="flex flex-wrap items-center gap-2 text-sm text-[#9295a3] mb-5">

            <span>داشبورد</span>
            <span>/</span>

            <a href="{{ route('Role.list') }}" class="hover:text-[#e4063c]">
                مدیریت نقش‌ها
            </a>

            <span>/</span>

            <span class="text-[#e4063c] font-bold">ویرایش نقش</span>

        </div>


        {{-- Edit Form --}}
        <form action="{{ route('Role.update') }}"
            method="post" id="roleEditForm">

            @csrf

            <input type="hidden" name="id" value="{{$role->id}}">


            {{-- Role Information --}}
            <div class="bg-white rounded-2xl border border-[#e7e7eb]
                shadow-sm p-5 sm:p-7 mb-6">

                <div class="mb-6">

                    <h2 class="text-lg font-black text-[#0d101c]">
                        اطلاعات نقش
                    </h2>

                    <p class="text-sm text-[#9295a3] mt-2">
                        نام نقش مورد نظر خود را ویرایش کنید.
                    </p>

                </div>


                <div>

                    <label for="roleName"
                        class="block text-sm font-bold text-[#263746] mb-3">

                        نام نقش

                        <span class="text-[#e4063c]">*</span>

                    </label>

                    <input type="text"
                        name="role"
                        id="roleName"
                        required
                        value="{{ old('role', $role->title) }}"
                        placeholder="مثلاً مدیر، کاربر، نویسنده..."
                        class="w-full rounded-xl bg-[#f7f8fc]
                        border border-[#e7e7eb] px-4 py-3.5
                        text-sm text-[#263746] outline-none transition
                        focus:border-[#e4063c] focus:ring-2
                        focus:ring-[#e4063c]/10">

                </div>

            </div>


            {{-- Permissions --}}
            <div class="bg-white rounded-2xl border border-[#e7e7eb]
                shadow-sm overflow-hidden mb-6">

                <div class="p-5 sm:p-6 border-b border-[#e7e7eb]
                    flex flex-col sm:flex-row sm:items-center
                    sm:justify-between gap-4">

                    <div>

                        <h2 class="text-lg font-black text-[#0d101c]">
                            مدیریت مجوزها
                        </h2>

                        <p class="text-sm text-[#9295a3] mt-2">
                            حداقل یک مجوز برای این نقش انتخاب کنید.
                        </p>

                    </div>


                    <label class="flex items-center gap-3 cursor-pointer
                        rounded-xl bg-[#fff0f3] px-4 py-3
                        text-sm font-bold text-[#e4063c]">

                        <input type="checkbox" id="checkAll"
                            class="w-4 h-4 accent-[#e4063c] cursor-pointer">

                        انتخاب همه مجوزها

                    </label>

                </div>


                <div class="p-5 sm:p-6">

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3"
                        id="permGroup">

                        @foreach($permis as $per)

                            <label class="permission-card flex items-center gap-3
                                rounded-xl border border-[#e7e7eb]
                                bg-[#fafafd] p-4 cursor-pointer
                                hover:border-[#e4063c]/40 hover:bg-[#fff8fa]
                                transition">

                                <input type="checkbox"
                                    name="permi[]"
                                    value="{{ $per->id }}"
                                    class="perm-item w-5 h-5 accent-[#e4063c] shrink-0"
                                    {{ in_array($per->id, old('permi', $role->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>

                                <span class="text-sm font-bold text-[#263746]">
                                    {{ $per->title }}
                                </span>

                            </label>

                        @endforeach

                    </div>

                </div>

            </div>


            {{-- Actions --}}
            <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-end">

                <a href="{{ route('Role.list') }}"
                    class="inline-flex items-center justify-center rounded-xl
                    bg-white border border-[#e7e7eb] text-[#263746]
                    px-6 py-3.5 text-sm font-bold hover:bg-[#f7f8fc] transition">

                    انصراف

                </a>


                <button type="submit"
                    class="inline-flex items-center justify-center gap-2
                    rounded-xl bg-[#e4063c] text-white px-7 py-3.5
                    text-sm font-bold hover:bg-[#c90034]
                    transition shadow-sm">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="m5 12 4 4L19 6" />

                    </svg>

                    ذخیره تغییرات

                </button>

            </div>

        </form>

    </main>

</div>


<script>

    document.addEventListener('DOMContentLoaded', function () {

        // Toast
        const toast = document.getElementById('toastMessage');

        if (toast) {

            const progress = document.getElementById('toastProgress');

            setTimeout(function () {

                if (progress) {
                    progress.style.width = '0%';
                }

            }, 50);

            setTimeout(function () {

                closeToast();

            }, 4000);

        }


        // Select All
        const checkAll = document.getElementById('checkAll');

        const items = document.querySelectorAll('.perm-item');

        if (!checkAll) return;


        function syncAll() {

            const checkedCount =
                document.querySelectorAll('.perm-item:checked').length;

            checkAll.checked =
                items.length > 0 && checkedCount === items.length;

            checkAll.indeterminate =
                checkedCount > 0 && checkedCount < items.length;

        }


        checkAll.addEventListener('change', function () {

            items.forEach(function (item) {

                item.checked = checkAll.checked;

            });

        });


        items.forEach(function (item) {

            item.addEventListener('change', syncAll);

        });


        syncAll();

    });


    // Close Toast
    function closeToast() {

        const toast = document.getElementById('toastMessage');

        if (!toast) return;

        toast.classList.remove('toast-enter');

        toast.classList.add('toast-leave');

        setTimeout(function () {

            toast.remove();

        }, 400);

    }

</script>

@endsection
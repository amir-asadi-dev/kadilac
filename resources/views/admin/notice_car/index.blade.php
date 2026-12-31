@extends("dashbord")

@section("content2")

<div dir="rtl" class="min-h-screen bg-[#f5f6fb] px-4 py-6 sm:px-6 lg:px-8">
@if(session("message"))

            <div id="messageBox" class="fixed z-[999999] top-5 left-1/2
                       w-[calc(100%-24px)] max-w-[400px]
                       overflow-hidden rounded-2xl border border-emerald-200
                       bg-white shadow-2xl">

                <div class="flex items-center gap-3 p-4">

                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-extrabold text-emerald-800">
                            عملیات موفق
                        </p>

                        <p class="mt-1 break-words text-sm leading-6 text-gray-600">
                            {{ session("message") }}
                        </p>
                    </div>

                    <button type="button" onclick="closeToast()"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-700">
                        ✕
                    </button>

                </div>

                <div class="h-1 w-full bg-emerald-100">
                    <div id="toastProgress" class="h-full w-full bg-emerald-500"></div>
                </div>

            </div>

            <style>
                #messageBox {
                    transform: translateX(-50%);
                    animation: toastEnter .4s ease forwards;
                }

                #messageBox.hide {
                    animation: toastExit .4s ease forwards;
                }

                @keyframes toastEnter {
                    from {
                        opacity: 0;
                        transform: translate(-50%, -15px);
                    }

                    to {
                        opacity: 1;
                        transform: translate(-50%, 0);
                    }
                }

                @keyframes toastExit {
                    from {
                        opacity: 1;
                        transform: translate(-50%, 0);
                    }

                    to {
                        opacity: 0;
                        transform: translate(-50%, -15px);
                    }
                }

                #toastProgress {
                    transform-origin: right;
                    animation: toastTimer 4s linear forwards;
                }

                @keyframes toastTimer {
                    from {
                        transform: scaleX(1);
                    }

                    to {
                        transform: scaleX(0);
                    }
                }
            </style>

        @endif
        
    <div class="mx-auto max-w-7xl">

        {{-- عنوان صفحه --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-black text-[#0d101c] sm:text-3xl">
                    آگهی‌های من
                </h1>

                <p class="mt-2 text-sm text-[#9295a3]">
                    مدیریت و مشاهده آگهی‌های ثبت‌شده شما
                </p>
            </div>

            <a href="{{ route('Notice.create') }}"
               class="flex items-center justify-center gap-2 rounded-xl bg-[#e4063c] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#c90034]">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4v16m8-8H4"/>
                </svg>

                ثبت آگهی جدید
            </a>

        </div>

        {{-- جستجو و فیلتر --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex w-full rounded-xl border border-[#e7e7eb] bg-white p-1 sm:w-auto">

                <button type="button" data-filter="all"
                        class="notice-tab active-tab flex-1 rounded-lg px-4 py-2.5 text-sm font-bold sm:flex-none">
                    همه آگهی‌ها
                </button>

                <button type="button" data-filter="active"
                        class="notice-tab flex-1 rounded-lg px-4 py-2.5 text-sm font-bold sm:flex-none">
                    فعال
                </button>

                <button type="button" data-filter="inactive"
                        class="notice-tab flex-1 rounded-lg px-4 py-2.5 text-sm font-bold sm:flex-none">
                    غیرفعال
                </button>

            </div>


            <div class="relative w-full sm:max-w-xs">

                <svg class="absolute right-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#9295a3]"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke-width="2"/>
                    <path stroke-linecap="round" stroke-width="2" d="m20 20-4-4"/>
                </svg>

                <input type="text"
                       id="noticeSearch"
                       placeholder="جستجوی برند یا مدل خودرو..."
                       class="w-full rounded-xl border border-[#e7e7eb] bg-white py-3 pr-12 pl-4 text-sm outline-none transition focus:border-[#e4063c]">

            </div>

        </div>


        {{-- لیست آگهی‌ها --}}
        <div id="noticeContainer"
             class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            @forelse($notices as $notice)

                @php
                    $status = !empty($notice->is_active) ? 'active' : 'inactive';

                    $carName = ($notice->brand->title ?? '') . ' ' . ($notice->model->title ?? '');

                    $searchName = strtolower($carName);
                @endphp

                <article class="notice-card overflow-hidden rounded-xl border border-[#e7e7eb] bg-white transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                         data-status="{{ $status }}"
                         data-name="{{ $searchName }}">

                    {{-- تصویر خودرو --}}
                    <div class="group relative aspect-[16/9] overflow-hidden bg-[#f0f0f0]">

                        @if(!empty($notice->media))
                            @foreach($notice->media as $media)
                                @if($media->is_main == "1")
                                    <img src="{{ asset('/storage/notice_img/' . $media->path) }}"
                                     alt="{{ $carName }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105">

                                @endif
                            @endforeach
                        @else

                            <div class="flex h-full w-full flex-col items-center justify-center gap-2 text-[#9295a3]">

                                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M3 13h2l2-5h10l2 5h2v6h-2a2 2 0 0 1-4 0H9a2 2 0 0 1-4 0H3v-6Z"/>
                                    <circle cx="7" cy="17" r="1.5"/>
                                    <circle cx="17" cy="17" r="1.5"/>
                                </svg>

                                <span class="text-xs">تصویر خودرو</span>

                            </div>

                        @endif


                        {{-- وضعیت آگهی --}}
                        <div class="absolute right-3 top-3">

                            @if($status == 'active')
                                <span class="rounded-md bg-emerald-500 px-3 py-1.5 text-xs font-bold text-white shadow">
                                    فعال
                                </span>
                            @else
                                <span class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-bold text-white shadow">
                                    غیرفعال
                                </span>
                            @endif

                        </div>

                        {{-- سال تولید روی عکس --}}
                        <div class="absolute bottom-3 left-3 rounded-md bg-black/60 px-3 py-1.5 text-xs font-bold text-white backdrop-blur">
                            مدل {{ $notice->year ?? '---' }}
                        </div>

                    </div>


                    {{-- اطلاعات خودرو --}}
                    <div class="p-4">

                        <h2 class="truncate text-base font-black text-[#0d101c]">
                            {{ $carName ?: 'خودرو' }}
                        </h2>

                        <div class="mt-2 flex items-center gap-1.5 text-xs text-[#9295a3]">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17.657 16.657 13.414 20.9a2 2 0 0 1-2.828 0l-4.243-4.243a8 8 0 1 1 11.314 0Z"/>
                                <circle cx="12" cy="11" r="2.5" stroke-width="2"/>
                            </svg>

                            {{ $notice->city }}
                            {{ $notice->province }}

                        </div>


                        {{-- مشخصات --}}
                        <div class="mt-4 grid grid-cols-3 gap-2 border-y border-[#eeeeef] py-4">

                            <div>
                                <p class="text-[11px] text-[#9295a3]">سال تولید</p>
                                <p class="mt-1 truncate text-xs font-bold text-[#263746]">
                                    {{ $notice->year ?? '---' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] text-[#9295a3]">کارکرد</p>
                                <p class="mt-1 truncate text-xs font-bold text-[#263746]">
                                    {{ $notice->use_car ?? '---' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] text-[#9295a3]">رنگ</p>
                                <p class="mt-1 truncate text-xs font-bold text-[#263746]">
                                    {{ $notice->color_car ?? '---' }}
                                </p>
                            </div>

                        </div>


                        {{-- قیمت --}}
                        <div class="flex items-center justify-between gap-2 py-4">

                            <div class="min-w-0">
                                <p class="mb-1 text-[11px] text-[#9295a3]">
                                    قیمت خودرو
                                </p>

                                <p class="truncate text-base font-black text-[#0d101c]">
                                    {{$notice->price}}

                                    @if(is_numeric($notice->price ?? null))
                                        <span class="text-xs font-normal text-[#9295a3]">تومان</span>
                                    @endif
                                </p>
                            </div>

                            <span class="shrink-0 rounded-lg bg-[#fff0f3] px-3 py-2 text-xs font-bold text-[#e4063c]">
                                آگهی خودرو
                            </span>

                        </div>


                        {{-- عملیات --}}
                        <div class="grid grid-cols-3 gap-2 border-t border-[#eeeeef] pt-4">

                            {{-- مشاهده --}}
                            @if(Route::has('Notice.show'))

                                <a href="{{ route('Notice.show', $notice->id) }}"
                                   class="flex flex-col items-center justify-center gap-1.5 rounded-lg bg-[#f7f8fc] py-3 text-xs font-bold text-[#263746] transition hover:bg-[#e9ebf2]">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7Z"/>
                                        <circle cx="12" cy="12" r="3" stroke-width="2"/>
                                    </svg>

                                    مشاهده
                                </a>

                            @else

                                <div class="flex flex-col items-center justify-center gap-1.5 rounded-lg bg-[#f7f8fc] py-3 text-xs text-[#9295a3]">
                                    <icon name="eye" size="lg"/>
                                    مشاهده
                                </div>

                            @endif


                            {{-- ویرایش --}}
                            @if(Route::has('Notice.edite'))

                                <a href="{{ route('Notice.edite', $notice->id) }}"
                                   class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-[#e7e7eb] bg-white py-3 text-xs font-bold text-[#263746] transition hover:border-[#e4063c] hover:text-[#e4063c]">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="m16.862 4.487 1.687-1.687a2.121 2.121 0 0 1 3 3l-1.687 1.687m-3-3L7.5 13.849 6 18l4.151-1.5 9.711-9.711m-3-3 3 3"/>
                                    </svg>

                                    ویرایش
                                </a>

                            @else

                                <a href = "{{route('Notice.edit' , ['notice_car' => $notice->id])}}" class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-[#e7e7eb] bg-white py-3 text-xs text-[#9295a3]">
                                    <icon name="pencil" size="lg"/>
                                    ویرایش
                                </a>

                            @endif


                            {{-- حذف --}}
                            @if(Route::has('Notice.delete'))

                            <a href="{{route("'Notice.delete', $notice->id")}}" onsubmit="return confirm('آیا از حذف این آگهی مطمئن هستید؟');" class="flex w-full flex-col items-center justify-center gap-1.5 rounded-lg bg-[#fff0f3] py-3 text-xs font-bold text-[#e4063c] transition hover:bg-[#ffe0e7]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7 18 20H6L5 7m4 0V4h6v3m-9 0h12m-7 4v5m-3-5v5"/>
                                        </svg>

                                        حذف
                            </a>

                            @else

                                <a href = "#" class="flex flex-col items-center justify-center gap-1.5 rounded-lg bg-[#fff0f3] py-3 text-xs text-[#e4063c]">
                                    <icon name="trash-2" size="lg"/>
                                    حذف
                                </a>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="col-span-full rounded-xl border border-[#e7e7eb] bg-white px-5 py-16 text-center">

                    <svg class="mx-auto h-16 w-16 text-[#c5c6ce]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M3 13h2l2-5h10l2 5h2v6h-2a2 2 0 0 1-4 0H9a2 2 0 0 1-4 0H3v-6Z"/>
                        <circle cx="7" cy="17" r="1.5"/>
                        <circle cx="17" cy="17" r="1.5"/>
                    </svg>

                    <h3 class="mt-4 text-lg font-black text-[#0d101c]">
                        هنوز آگهی ثبت نکرده‌اید
                    </h3>

                    <p class="mt-2 text-sm text-[#9295a3]">
                        اولین آگهی خود را ثبت کنید تا اینجا نمایش داده شود.
                    </p>

                    <a href="{{ route('Notice.create') }}"
                       class="mt-5 inline-flex rounded-xl bg-[#e4063c] px-6 py-3 text-sm font-bold text-white hover:bg-[#c90034]">
                        ثبت آگهی جدید
                    </a>

                </div>

            @endforelse

        </div>


        {{-- نتیجه جستجو --}}
        <div id="noSearchResult"
             class="mt-6 hidden rounded-xl border border-[#e7e7eb] bg-white p-8 text-center text-sm text-[#9295a3]">
            آگهی موردنظر پیدا نشد.
        </div>

    </div>

</div>


<style>
    .notice-tab {
        color: #777b86;
        transition: all .2s ease;
    }

    .notice-tab.active-tab {
        background: #e4063c;
        color: white;
    }
</style>


<script>

     const messageBox = document.getElementById("messageBox");
           function closeToast() {
         if (!messageBox) return;
            messageBox.classList.add("hide");
            setTimeout(function () {
                messageBox.remove();
                                                      
            }, 400);      
        }
    if (messageBox) {
    setTimeout(function () {
    closeToast();
                                              
                     }, 4000);      
        }  

    document.addEventListener('DOMContentLoaded', function () {

        const tabs = document.querySelectorAll('.notice-tab');
        const cards = document.querySelectorAll('.notice-card');
        const searchInput = document.getElementById('noticeSearch');
        const noResult = document.getElementById('noSearchResult');

        let currentFilter = 'all';

        function filterNotices() {

            const search = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            cards.forEach(function (card) {

                const status = card.dataset.status;
                const name = card.dataset.name.toLowerCase();

                const statusMatch =
                    currentFilter === 'all' || status === currentFilter;

                const searchMatch = name.includes(search);

                if (statusMatch && searchMatch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }

            });

            noResult.classList.toggle('hidden', visibleCount !== 0);

        }

        tabs.forEach(function (tab) {

            tab.addEventListener('click', function () {

                tabs.forEach(function (item) {
                    item.classList.remove('active-tab');
                });

                this.classList.add('active-tab');

                currentFilter = this.dataset.filter;

                filterNotices();

            });

        });

        searchInput.addEventListener('input', filterNotices);

    });
</script>

@endsection
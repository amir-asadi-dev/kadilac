@extends("dashbord")
@section("content2")
  <!doctype html>
  <html lang="fa" dir="rtl">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>موتورو | آگهی خودرو</title>

    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>

    <style type="text/tailwindcss">
      @theme {
    --color-brand: #e4063c;
    --color-ink: #0d101c;
    --font-sans: "Vazirmatn", Tahoma, sans-serif;
  }
  </style>
  </head>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>آگهی‌های من</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Vazirmatn', sans-serif;
    background: #f3f6fb;
    color: #172033;
    padding: 35px 15px;
}

.container {
    max-width: 1000px;
    margin: auto;
}

/* عنوان */

.page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.page-heading h2 {
    font-size: 24px;
    font-weight: 800;
}

.page-heading p {
    color: #8b95a7;
    font-size: 13px;
    margin-top: 7px;
}

.count {
    background: #e8efff;
    color: #2563eb;
    padding: 9px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
}

/* جستجو */

.search-box {
    margin-bottom: 20px;
}

.search-box input {
    width: 100%;
    padding: 15px 18px;
    border: 1px solid #e4e9f1;
    border-radius: 12px;
    outline: none;
    background: white;
    font-family: inherit;
    font-size: 13px;
}

.search-box input:focus {
    border-color: #2563eb;
}

/* لیست */

.car-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

/* کارت خودرو */

.car-card {
    background: white;
    border: 1px solid #edf0f5;
    border-radius: 16px;
    padding: 18px;
    transition: .2s;
}

.car-card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,.04);
    transform: translateY(-2px);
}

.car-main {
    display: flex;
    gap: 20px;
    align-items: center;
}

.car-image {
    width: 175px;
    height: 135px;
    flex-shrink: 0;
    background: #edf2fa;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

.car-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.car-image .placeholder {
    font-size: 48px;
}

.car-info {
    flex: 1;
    min-width: 0;
}

.car-title {
    font-size: 18px;
    font-weight: 800;
    margin-bottom: 12px;
}

.car-details {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 20px;
    color: #7d8799;
    font-size: 12px;
    margin-bottom: 15px;
}

.car-details span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.price {
    color: #2563eb;
    font-size: 19px;
    font-weight: 800;
}

/* وضعیت */

.status {
    display: inline-block;
    font-size: 11px;
    padding: 5px 11px;
    border-radius: 7px;
    margin-top: 10px;
}

.status.green {
    color: #15803d;
    background: #dcfce7;
}

.status.orange {
    color: #c07816;
    background: #fff4d8;
}

/* فوتر کارت */

.car-footer {
    border-top: 1px solid #edf0f5;
    margin-top: 18px;
    padding-top: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.location {
    color: #8992a4;
    font-size: 12px;
}

.actions {
    display: flex;
    gap: 8px;
}

.btn {
    border: none;
    padding: 9px 15px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
}

.btn-detail {
    background: #eaf0ff;
    color: #2563eb;
}

.btn-edit {
    background: #f1f3f7;
    color: #475569;
}

/* جزئیات بیشتر */

.extra-details {
    display: none;
    margin-top: 15px;
    padding: 15px;
    background: #f8faff;
    border-radius: 10px;
    color: #64748b;
    font-size: 13px;
    line-height: 2;
}

.extra-details.show {
    display: block;
}

/* حالت خالی */

.empty {
    display: none;
    text-align: center;
    background: white;
    padding: 50px 20px;
    border-radius: 15px;
    color: #8992a4;
    font-size: 14px;
}

/* موبایل */

@media(max-width: 650px) {
    body {
        padding: 20px 10px;
    }

    .page-heading h2 {
        font-size: 19px;
    }

    .car-card {
        padding: 13px;
    }

    .car-main {
        align-items: flex-start;
        gap: 12px;
    }

    .car-image {
        width: 105px;
        height: 105px;
    }

    .car-title {
        font-size: 14px;
    }

    .car-details {
        gap: 8px;
        font-size: 11px;
    }

    .price {
        font-size: 15px;
    }

    .car-footer {
        flex-wrap: wrap;
    }

    .actions {
        width: 100%;
    }

    .actions button {
        flex: 1;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="page-heading">
        <div>
            <h2>آگهی‌های من</h2>
            <p>خودروهایی که برای فروش ثبت کرده‌اید</p>
        </div>

        <div class="count">
            <span id="carCount">۳</span>
            آگهی
        </div>
    </div>

    <div class="search-box">
        <input
            type="text"
            id="searchInput"
            placeholder="جستجو بر اساس برند یا مدل خودرو..."
        >
    </div>

    <div class="car-list" id="carList"></div>

    <div class="empty" id="empty">
        هیچ آگهی خودرویی پیدا نشد.
    </div>

</div>

<script>

// اطلاعات نمونه؛ بعداً از دیتابیس دریافت می‌شوند

const cars = [
    {
        id: 125,
        brand: "پژو",
        model: "۲۰۶ تیپ ۵",
        year: "۱۴۰۲",
        use_car: "کارکرده",
        color_car: "سفید",
        Body_status: "سالم",
        price: "580000000",
        province: "تهران",
        city: "تهران",
        description: "خودرو تمیز و بدون ایراد فنی."
    },
    {
        id: 126,
        brand: "سمند",
        model: "سورن پلاس",
        year: "۱۴۰۰",
        use_car: "کارکرده",
        color_car: "مشکی",
        Body_status: "یک لکه رنگ",
        price: "720000000",
        province: "اصفهان",
        city: "اصفهان",
        description: "دارای امکانات کامل و سرویس منظم."
    },
    {
        id: 127,
        brand: "دنا",
        model: "پلاس توربو",
        year: "۱۴۰۱",
        use_car: "کارکرده",
        color_car: "نقره‌ای",
        Body_status: "سالم",
        price: "890000000",
        province: "فارس",
        city: "شیراز",
        description: "خودرو آماده بازدید."
    }
];

const carList = document.getElementById("carList");
const searchInput = document.getElementById("searchInput");

function formatPrice(price) {
    return Number(price).toLocaleString("fa-IR") + " تومان";
}

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

function renderCars(list) {

    carList.innerHTML = "";

    document.getElementById("carCount").textContent =
        list.length.toLocaleString("fa-IR");

    document.getElementById("empty").style.display =
        list.length === 0 ? "block" : "none";

    list.forEach(car => {

        const statusClass =
            car.Body_status === "سالم" ? "green" : "orange";

        const card = document.createElement("div");
        card.className = "car-card";

        card.innerHTML = `
            <div class="car-main">

                <div class="car-image">
                    <div class="placeholder">🚘</div>
                </div>

                <div class="car-info">

                    <div class="car-title">
                        ${escapeHTML(car.brand)}
                        ${escapeHTML(car.model)}
                    </div>

                    <div class="car-details">
                        <span>📅 ${escapeHTML(car.year)}</span>
                        <span>🎨 ${escapeHTML(car.color_car)}</span>
                        <span>🚗 ${escapeHTML(car.use_car)}</span>
                    </div>

                    <div class="price">
                        ${formatPrice(car.price)}
                    </div>

                    <span class="status ${statusClass}">
                        ${escapeHTML(car.Body_status)}
                    </span>

                </div>
            </div>

            <div class="car-footer">

                <div class="location">
                    📍 ${escapeHTML(car.province)}
                    - ${escapeHTML(car.city)}
                    | کد آگهی: ${escapeHTML(car.id)}
                </div>

                <div class="actions">

                    <button class="btn btn-detail"
                        data-action="detail">
                        مشاهده جزئیات
                    </button>

                    <button class="btn btn-edit"
                        data-action="edit">
                        ویرایش
                    </button>

                </div>
            </div>

            <div class="extra-details">
                <strong>توضیحات آگهی:</strong>
                <p>${escapeHTML(car.description)}</p>
            </div>
        `;

        const detailButton = card.querySelector(
            '[data-action="detail"]'
        );

        detailButton.addEventListener("click", () => {
            const details = card.querySelector(".extra-details");
            details.classList.toggle("show");

            detailButton.textContent =
                details.classList.contains("show")
                ? "بستن جزئیات"
                : "مشاهده جزئیات";
        });

        const editButton = card.querySelector(
            '[data-action="edit"]'
        );

        editButton.addEventListener("click", () => {
            alert("ویرایش آگهی شماره " + car.id);
        });

        carList.appendChild(card);
    });
}

// جستجوی خودرو

searchInput.addEventListener("input", function() {

    const value = this.value.trim().toLowerCase();

    const filteredCars = cars.filter(car => {

        const text = (
            car.brand + " " +
            car.model + " " +
            car.year
        ).toLowerCase();

        return text.includes(value);
    });

    renderCars(filteredCars);
});

renderCars(cars);
  <body class="bg-[#f4f5f9] font-sans text-ink">

    <!-- Header -->
    <header class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">

        <a href="#" class="text-3xl font-black italic" dir="ltr">
          <span class="text-brand">M</span>OTORO
        </a>

        <div class="flex-1 max-w-xl">
          <div class="flex items-center bg-[#f4f5f9] rounded-xl px-4 py-3 gap-3">
            <span class="text-slate-400">⌕</span>
            <input id="search" type="search" placeholder="جستجوی برند، مدل خودرو..."
              class="w-full bg-transparent outline-none text-sm">
          </div>
        </div>

        <button class="bg-brand text-white px-5 py-3 rounded-xl text-sm font-bold">
          ثبت آگهی خودرو +
        </button>

      </div>
    </header>


    <!-- Hero -->
    <section class="bg-[#0d101c] text-white">
      <div class="max-w-7xl mx-auto px-4 py-12 md:py-16">

        <span class="text-brand font-bold text-sm">
          بازار خرید و فروش خودرو
        </span>

        <h1 class="text-3xl md:text-5xl font-black mt-4">
          خودروی مورد علاقه‌ات
          <span class="text-brand">اینجاست!</span>
        </h1>

        <p class="text-slate-400 mt-4 text-sm md:text-base">
          جدیدترین آگهی‌های خرید و فروش خودرو را در موتورو پیدا کن.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
          <span class="bg-white/10 rounded-lg px-4 py-2 text-sm">خودروهای صفر و کارکرده</span>
          <span class="bg-white/10 rounded-lg px-4 py-2 text-sm">آگهی‌های متنوع</span>
          <span class="bg-white/10 rounded-lg px-4 py-2 text-sm">جستجوی آسان</span>
        </div>

      </div>
    </section>


    <!-- Main -->
    <main class="max-w-7xl mx-auto px-4 py-10">

      <div class="flex flex-col lg:flex-row gap-6">

        <!-- Filters -->
        <aside class="w-full lg:w-72 shrink-0">

          <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">

            <div class="flex justify-between items-center mb-6">
              <h2 class="font-black text-lg">فیلتر آگهی‌ها</h2>
              <button onclick="resetFilters()" class="text-brand text-xs font-bold">
                حذف فیلترها
              </button>
            </div>

            <div class="flex flex-col gap-5">

              <div>
                <label class="text-sm font-bold block mb-2">برند خودرو</label>
                <select id="brandFilter"
                  class="filter w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm outline-none focus:border-brand">
                  <option value="">همه برندها</option>
                </select>
              </div>

              <div>
                <label class="text-sm font-bold block mb-2">مدل خودرو</label>
                <select id="modelFilter"
                  class="filter w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm outline-none focus:border-brand">
                  <option value="">همه مدل‌ها</option>
                </select>
              </div>

              <div>
                <label class="text-sm font-bold block mb-2">سال ساخت</label>
                <select id="yearFilter"
                  class="filter w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm outline-none focus:border-brand">
                  <option value="">همه سال‌ها</option>
                </select>
              </div>

              <div>
                <label class="text-sm font-bold block mb-2">استان</label>
                <select id="provinceFilter"
                  class="filter w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm outline-none focus:border-brand">
                  <option value="">همه استان‌ها</option>
                </select>
              </div>

              <div>
                <label class="text-sm font-bold block mb-2">شهر</label>
                <select id="cityFilter"
                  class="filter w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm outline-none focus:border-brand">
                  <option value="">همه شهرها</option>
                </select>
              </div>

              <div>
                <label class="text-sm font-bold block mb-2">وضعیت بدنه</label>
                <select id="bodyFilter"
                  class="filter w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm outline-none focus:border-brand">
                  <option value="">همه وضعیت‌ها</option>
                </select>
              </div>

              <div>
                <label class="text-sm font-bold block mb-2">نوع کارکرد</label>
                <select id="usageFilter"
                  class="filter w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm outline-none focus:border-brand">
                  <option value="">همه</option>
                  <option value="صفر">صفر کیلومتر</option>
                  <option value="کارکرده">کارکرده</option>
                </select>
              </div>

              <div>
                <label class="text-sm font-bold block mb-2">نوع قیمت</label>
                <select id="priceFilter"
                  class="filter w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm outline-none focus:border-brand">
                  <option value="">همه قیمت‌ها</option>
                  <option value="توافقی">توافقی</option>
                  <option value="قیمت">قیمت‌دار</option>
                </select>
              </div>

              <button onclick="applyFilters()"
                class="bg-brand text-white rounded-xl py-3 font-bold text-sm hover:bg-red-700 transition">
                اعمال فیلترها
              </button>

            </div>
          </div>

        </aside>


        <!-- Listings -->
        <section class="flex-1 min-w-0">

          <div class="flex flex-wrap justify-between items-center gap-4 mb-6">

            <div>
              <h2 class="font-black text-xl">آگهی‌های خودرو</h2>
              <p class="text-xs text-slate-400 mt-2">
                <span id="resultCount">۰</span> آگهی پیدا شد
              </p>
            </div>

            <select id="sortFilter" class="bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none">
              <option value="newest">جدیدترین</option>
              <option value="cheap">ارزان‌ترین</option>
              <option value="expensive">گران‌ترین</option>
              <option value="year">جدیدترین مدل</option>
            </select>

          </div>


          <!-- Cars Grid -->
          <div id="carsGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

          </div>

          <div id="emptyState" class="hidden bg-white rounded-2xl p-10 text-center">
            <div class="text-4xl mb-4">🚗</div>
            <h3 class="font-black text-lg">خودرویی پیدا نشد!</h3>
            <p class="text-slate-400 text-sm mt-2">
              فیلترها را تغییر بده و دوباره جستجو کن.
            </p>
          </div>

        </section>

      </div>

    </main>


    <script>

      // نمونه اطلاعات؛ بعداً با اطلاعات Laravel جایگزین می‌شوند.

      const cars = [

        {
          id: 1,
          brand: "بنز",
          model: "C200",
          year: 1402,
          usage: "25000",
          body: "بدون رنگ",
          color: "مشکی",
          inside: "کرم",
          price: 4850000000,
          province: "تهران",
          city: "تهران",
          priceType: "قیمت",
          image: "{{asset('assets/img/hero.jpg')}}",
          date: 3
        },

        {
          id: 2,
          brand: "بی ام و",
          model: "530",
          year: 1401,
          usage: "صفر",
          body: "بدون رنگ",
          color: "سفید",
          inside: "مشکی",
          price: 6200000000,
          province: "تهران",
          city: "تهران",
          priceType: "قیمت",
          image: "{{asset('assets/img/hero.jpg')}}",
          date: 2
        },

        {
          id: 3,
          brand: "پژو",
          model: "207",
          year: 1400,
          usage: "85000",
          body: "یک لکه رنگ",
          color: "سفید",
          inside: "مشکی",
          price: null,
          province: "اصفهان",
          city: "اصفهان",
          priceType: "توافقی",
          image: "{{asset('assets/img/hero.jpg')}}",
          date: 1
        },

        {
          id: 4,
          brand: "پژو",
          model: "پارس",
          year: 1399,
          usage: "120000",
          body: "دو لکه رنگ",
          color: "نقره‌ای",
          inside: "مشکی",
          price: 850000000,
          province: "فارس",
          city: "شیراز",
          priceType: "قیمت",
          image: "{{asset('assets/img/hero.jpg')}}",
          date: 4
        }

      ];

      const carsGrid = document.getElementById("carsGrid");

      const filters = {
        search: document.getElementById("search"),
        brand: document.getElementById("brandFilter"),
        model: document.getElementById("modelFilter"),
        year: document.getElementById("yearFilter"),
        province: document.getElementById("provinceFilter"),
        city: document.getElementById("cityFilter"),
        body: document.getElementById("bodyFilter"),
        usage: document.getElementById("usageFilter"),
        price: document.getElementById("priceFilter"),
        sort: document.getElementById("sortFilter")
      };

      function money(value) {
        return new Intl.NumberFormat("fa-IR").format(value) + " تومان";
      }

      function fillSelect(select, values) {
        const firstOption = select.options[0];
        select.innerHTML = "";
        select.appendChild(firstOption);

        [...new Set(values)].filter(Boolean).forEach(value => {
          const option = document.createElement("option");
          option.value = value;
          option.textContent = value;
          select.appendChild(option);
        });
      }

      function setupFilters() {
        fillSelect(filters.brand, cars.map(c => c.brand));
        fillSelect(filters.model, cars.map(c => c.model));
        fillSelect(filters.year, cars.map(c => c.year));
        fillSelect(filters.province, cars.map(c => c.province));
        fillSelect(filters.city, cars.map(c => c.city));
        fillSelect(filters.body, cars.map(c => c.body));
      }

      function renderCars(data) {

        carsGrid.innerHTML = "";

        document.getElementById("resultCount").textContent =
          data.length.toLocaleString("fa-IR");

        document.getElementById("emptyState").classList.toggle(
          "hidden", data.length !== 0
        );

        data.forEach(car => {

          const usage = car.usage === "صفر"
            ? "صفر کیلومتر"
            : Number(car.usage).toLocaleString("fa-IR") + " کیلومتر";

          const price = car.priceType === "توافقی"
            ? "توافقی"
            : money(car.price);

          const card = document.createElement("article");

          card.className =
            "group bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300";

          card.innerHTML = `

        <div class="relative h-48 overflow-hidden bg-slate-100">

          <img src="${car.image}" alt="${car.brand} ${car.model}"
            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

          <span class="absolute top-3 right-3 bg-white/95 text-brand text-xs font-bold px-3 py-2 rounded-lg">
            ${car.year}
          </span>

          <button class="absolute top-3 left-3 bg-white/90 rounded-full size-9 text-lg"
            aria-label="علاقه‌مندی">
            ♡
          </button>

        </div>

        <div class="p-4">

          <div class="flex justify-between items-center gap-2">
            <h3 class="font-black text-base">${car.brand} ${car.model}</h3>
            <span class="text-[10px] bg-slate-100 px-2 py-1 rounded-lg">
              ${car.body}
            </span>
          </div>

          <div class="grid grid-cols-2 gap-3 mt-5 text-xs text-slate-500">

            <span>⚙️ ${usage}</span>
            <span>🎨 ${car.color}</span>
            <span>📍 ${car.city}</span>
            <span>🚘 ${car.inside}</span>

          </div>

          <div class="border-t border-slate-100 mt-5 pt-4 flex items-center justify-between">

            <div>
              <p class="text-[10px] text-slate-400 mb-1">قیمت خودرو</p>
              <strong class="text-sm text-brand">
                ${price}
              </strong>
            </div>

            <button onclick="showDetails(${car.id})"
              class="bg-[#0d101c] text-white rounded-xl px-4 py-3 text-xs font-bold hover:bg-brand transition">
              جزئیات
            </button>

          </div>

        </div>
      `;

          carsGrid.appendChild(card);

        });

      }

      function getFilteredCars() {

        let result = cars.filter(car => {

          const search = filters.search.value.trim().toLowerCase();

          const searchable = `${car.brand} ${car.model} ${car.city}`.toLowerCase();

          return (
            (!search || searchable.includes(search)) &&
            (!filters.brand.value || car.brand === filters.brand.value) &&
            (!filters.model.value || car.model === filters.model.value) &&
            (!filters.year.value || car.year == filters.year.value) &&
            (!filters.province.value || car.province === filters.province.value) &&
            (!filters.city.value || car.city === filters.city.value) &&
            (!filters.body.value || car.body === filters.body.value) &&
            (!filters.usage.value ||
              (filters.usage.value === "صفر"
                ? car.usage === "صفر"
                : car.usage !== "صفر")) &&
            (!filters.price.value || car.priceType === filters.price.value)
          );

        });

        if (filters.sort.value === "cheap") {
          result.sort((a, b) => (a.price ?? Infinity) - (b.price ?? Infinity));
        }

        if (filters.sort.value === "expensive") {
          result.sort((a, b) => (b.price ?? -Infinity) - (a.price ?? -Infinity));
        }

        if (filters.sort.value === "year") {
          result.sort((a, b) => b.year - a.year);
        }

        if (filters.sort.value === "newest") {
          result.sort((a, b) => b.date - a.date);
        }

        return result;
      }

      function applyFilters() {
        renderCars(getFilteredCars());
      }

      function resetFilters() {

        Object.values(filters).forEach(filter => {
          filter.value = "";
        });

        applyFilters();
      }

      function showDetails(id) {
        const car = cars.find(car => car.id === id);

        if (!car) return;

        alert(
          `${car.brand} ${car.model}\n` +
          `سال ساخت: ${car.year}\n` +
          `کارکرد: ${car.usage}\n` +
          `وضعیت بدنه: ${car.body}\n` +
          `رنگ بدنه: ${car.color}\n` +
          `رنگ داخل: ${car.inside}\n` +
          `استان: ${car.province}\n` +
          `شهر: ${car.city}\n` +
          `قیمت: ${car.priceType === "توافقی" ? "توافقی" : money(car.price)}`
        );
      }

      document.querySelectorAll(".filter").forEach(element => {
        element.addEventListener("change", applyFilters);
      });

      filters.search.addEventListener("input", applyFilters);
      filters.sort.addEventListener("change", applyFilters);

      setupFilters();
      renderCars(cars);

    </script>

  </body>

  </html>

@endsection
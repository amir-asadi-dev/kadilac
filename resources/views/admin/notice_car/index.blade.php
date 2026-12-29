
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

</script>

</body>
</html>

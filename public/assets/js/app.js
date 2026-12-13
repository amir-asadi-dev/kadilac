const $ = (s) => document.querySelector(s);
const esc = (s = '') => String(s).replace(/[&<>"']/g, (c) => `&#${c.charCodeAt(0)};`);

/* ---------- داده‌ها ---------- */
const cars = [
  ['mercedes', 'Mercedes-Benz C200'], ['peugeot', 'پژو 207i اتوماتیک'],
  ['bmw', 'BMW 520i 2022'], ['corolla', 'Toyota Corolla 2023'],
  ['audi', 'Audi A6'], ['honda', 'Honda Accord'],
  ['kia', 'KIA Optima'], ['hyundai', 'Hyundai Sonata'],
];

const steps = [
  { title: 'انتخاب خودرو', icon: '<path d="M5 11l1.500-5h11l1.500 5 2 1v7h-3v-2H6v2H3v-7zm2.300-.5h9.400L15.800 8H8.200zM6.500 15a1.300 1.300 0 100-2.600 1.300 1.300 0 000 2.600zm11 0a1.300 1.300 0 100-2.600 1.300 1.300 0 000 2.600z" fill-rule="evenodd"/>' },
  { title: 'اطلاعات شما', icon: '<circle cx="12" cy="7" r="4.500"/><path d="M3 21c0-5 4-8 9-8s9 3 9 8z"/>' },
  { title: 'جزئیات بیشتر', icon: '<path d="M3 12.500l3-3 4 4 8-8 3 3-11 11z"/>' },
  { title: 'تأیید نهایی', icon: '<path d="M4 3h2v18H4zM7 4h13v11H7zm2 2v2.500h3V6zm6 0v2.500h3V6zm-3 2.500V11h3V8.500zM9 11v2h3v-2zm6 0v2h3v-2z" fill-rule="evenodd"/>' },
];

const state = { step: 0, car: 'corolla', data: {}, done: false };

/* ---------- کلاس‌های تکراری ---------- */
const inputCls = 'mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-normal outline-none focus:border-brand';

const field = (name, label, attrs = '') => `
  <label class="block text-sm font-bold">${label}
    <input name="${name}" value="${esc(state.data[name])}" class="${inputCls}" ${attrs}>
    <span data-error="${name}" class="mt-1 block h-4 text-xs font-normal text-brand"></span>
  </label>`;

const select = (name, label, options) => `
  <label class="block text-sm font-bold">${label}
    <select name="${name}" class="${inputCls}">
      ${options.map((o) => `<option ${state.data[name] === o ? 'selected' : ''}>${o}</option>`).join('')}
    </select>
  </label>`;

const heading = (title, sub) => `
  <h2 class="border-r-4 border-brand pr-4 text-xl font-black">${title}</h2>
  <p class="mt-3 mb-6 text-sm text-slate-700">${sub}</p>`;

/* ---------- محتوای هر مرحله ---------- */
const views = [
  () => heading('انتخاب خودرو', 'لطفاً خودروی مورد نظر خود را انتخاب کنید.') + `
    <div class="grid grid-cols-2 gap-x-4 gap-y-4 md:grid-cols-4 md:gap-y-8">
      ${cars.map(([id, name]) => `
        <label class="group relative cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-2 pt-5 pb-3 transition hover:-translate-y-1 hover:shadow-lg has-checked:border-brand has-checked:bg-rose-100 has-focus-visible:ring-2 has-focus-visible:ring-brand">
          <input type="radio" name="car" value="${id}" class="peer sr-only" ${state.car === id ? 'checked' : ''}>
          <span class="absolute top-2 right-2 size-5 rounded-full border-2 border-slate-300 bg-white"></span>
          <span class="absolute top-2 left-3 z-10 hidden size-6 place-items-center rounded-full bg-brand text-sm text-white peer-checked:grid">✓</span>
          <img src="assets/${id}.png" alt="${name}" class="aspect-2/1 w-full mix-blend-multiply">
          <span class="mt-3 block text-center text-xs font-bold md:text-[13px]">${name}</span>
        </label>`).join('')}
    </div>`,

  () => heading('اطلاعات شما', 'برای پیگیری درخواست، مشخصات خود را وارد کنید.') + `
    <div class="grid gap-3 md:grid-cols-2">
      ${field('name', 'نام و نام خانوادگی', 'autocomplete="name"')}
      ${field('phone', 'شماره موبایل', 'type="tel" inputmode="numeric" placeholder="09123456789" dir="ltr"')}
      ${field('city', 'شهر')}
      ${field('email', 'ایمیل (اختیاری)', 'type="email" dir="ltr"')}
    </div>`,

  () => heading('جزئیات بیشتر', 'شرایط خرید مورد نظر خود را مشخص کنید.') + `
    <div class="grid gap-4 md:grid-cols-2">
      ${select('color', 'رنگ', ['سفید', 'مشکی', 'نقره‌ای', 'خاکستری'])}
      ${select('payment', 'روش پرداخت', ['نقدی', 'اقساطی', 'لیزینگ'])}
      <label class="block text-sm font-bold md:col-span-2">توضیحات
        <textarea name="note" rows="4" class="${inputCls}">${esc(state.data.note)}</textarea>
      </label>
    </div>`,

  () => {
    const d = state.data;
    const rows = [
      ['خودرو', cars.find(([id]) => id === state.car)[1]], ['نام', d.name], ['موبایل', d.phone],
      ['شهر', d.city], ['ایمیل', d.email || '—'], ['رنگ', d.color],
      ['روش پرداخت', d.payment], ['توضیحات', d.note || '—'],
    ];
    return heading('تأیید نهایی', 'اطلاعات زیر را بررسی کنید.') + `
      <dl class="divide-y divide-slate-100 text-sm">
        ${rows.map(([k, v]) => `
          <div class="flex justify-between gap-4 py-3">
            <dt class="text-slate-500">${k}</dt><dd class="min-w-0 font-bold break-words">${esc(v)}</dd>
          </div>`).join('')}
      </dl>`;
  },
];

/* ---------- رندر ---------- */
function renderStepper() {
  $('#stepper').innerHTML = steps.map((s, i) => {
    const active = i === state.step;
    const line = i < steps.length - 1
      ? `<li aria-hidden="true" class="mt-[26px] h-0.5 flex-1 ${i < state.step ? 'bg-brand' : 'bg-slate-400/70'}"></li>` : '';
    return `
      <li class="flex w-16 flex-col items-center gap-3 md:w-28" ${active ? 'aria-current="step"' : ''}>
        <span class="grid place-items-center rounded-full text-white shadow-md transition-all ${active ? 'size-14 bg-brand shadow-brand/40' : 'size-[52px] bg-[#868ba3]'}">
          <svg class="size-7" fill="currentColor" viewBox="0 0 24 24">${s.icon}</svg>
        </span>
        <span class="text-center text-[11px] font-bold md:text-base ${active ? 'text-brand' : 'text-slate-500'}">${s.title}</span>
      </li>${line}`;
  }).join('');
}

function render() {
  renderStepper();
  $('#actions').classList.toggle('hidden', state.done);
  if (state.done) {
    $('#panel').innerHTML = `
      <div class="py-14 text-center">
        <p class="mx-auto grid size-16 place-items-center rounded-full bg-green-500 text-3xl text-white">✓</p>
        <h2 class="mt-5 text-xl font-black">درخواست شما ثبت شد</h2>
        <p class="mt-3 text-sm text-slate-600">کارشناسان ما به‌زودی با شما تماس می‌گیرند.</p>
        <button type="button" id="restart" class="mt-6 cursor-pointer rounded-full bg-brand px-8 py-3 text-sm font-bold text-white">ثبت درخواست جدید</button>
      </div>`;
    $('#restart').onclick = reset;
    return;
  }
  $('#panel').innerHTML = views[state.step]();
  $('#backText').textContent = state.step === 0 ? 'لغو و بازگشت به سایت' : 'مرحله قبل';
  $('#nextText').textContent = state.step === steps.length - 1 ? 'ثبت نهایی' : 'مرحله بعد';
}

/* ---------- منطق ---------- */
const toEnglishDigits = (s) => s.replace(/[۰-۹٠-٩]/g, (d) => d.charCodeAt(0) & 15);

function save() {
  for (const [key, value] of new FormData($('#wizard'))) {
    if (key === 'car') state.car = value;
    else state.data[key] = value.trim();
  }
  if (state.data.phone) state.data.phone = toEnglishDigits(state.data.phone);
}

function validate() {
  if (state.step !== 1) return true;
  const { name = '', phone = '', city = '', email = '' } = state.data;
  const errors = {
    name: name.length < 3 && 'نام را کامل وارد کنید',
    phone: !/^09\d{9}$/.test(phone) && 'شماره موبایل معتبر نیست',
    city: !city && 'شهر را وارد کنید',
    email: email && !/^\S+@\S+\.\S+$/.test(email) && 'ایمیل معتبر نیست',
  };
  Object.entries(errors).forEach(([k, msg]) => ($(`[data-error="${k}"]`).textContent = msg || ''));
  return !Object.values(errors).some(Boolean);
}

function reset() {
  Object.assign(state, { step: 0, car: 'corolla', data: {}, done: false });
  render();
}

$('#wizard').addEventListener('submit', (e) => {
  e.preventDefault();
  save();
  if (!validate()) return;
  if (state.step === steps.length - 1) state.done = true; // اینجا داده را به سرور بفرستید
  else state.step++;
  render();
});

$('#back').addEventListener('click', () => {
  if (state.step === 0) return reset(); // یا: location.href = '/'
  save();
  state.step--;
  render();
});

$('#newsletter').addEventListener('submit', (e) => {
  e.preventDefault();
  const input = e.target.querySelector('input');
  const ok = input.value && input.checkValidity();
  $('#newsMsg').textContent = ok ? 'عضویت شما ثبت شد ✓' : 'لطفاً یک ایمیل معتبر وارد کنید';
  if (ok) input.value = '';
});

/* ---------- منو و فوتر ---------- */
const menu = {
  'خودروها': ['خودرو صفر', 'خودرو کارکرده'],
  'لوازم جانبی': ['داخل کابین', 'بدنه'],
  'فروشندگان': ['نمایندگی‌ها', 'نمایشگاه‌ها'],
  'مجله و راهنما': ['اخبار', 'راهنمای خرید'],
  'بیشتر': ['درباره ما', 'تماس با ما'],
};

$('#nav').innerHTML = Object.entries(menu).map(([title, items]) => `
  <details name="menu" class="group relative">
    <summary class="flex cursor-pointer list-none items-center gap-2 hover:text-brand">${title}
      <svg class="size-3 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="4" viewBox="0 0 24 24"><path d="m5 9 7 7 7-7"/></svg>
    </summary>
    <ul class="absolute right-0 z-30 mt-2 w-36 rounded-xl bg-white p-2 text-ink shadow-xl">
      ${items.map((t) => `<li><a href="#" class="block rounded-lg px-3 py-2 hover:bg-rose-50">${t}</a></li>`).join('')}
    </ul>
  </details>`).join('');

document.addEventListener('click', (e) => {
  document.querySelectorAll('#nav details[open]').forEach((d) => d.contains(e.target) || (d.open = false));
});

const links = (title, items) => `
  <h2 class="mb-4 text-sm font-bold text-white">${title}</h2>
  <ul class="space-y-2 text-[13px]">${items.map((t) => `<li><a href="#" class="hover:text-brand">${t}</a></li>`).join('')}</ul>`;

$('#guide').innerHTML = links('راهنمای سایت', ['قوانین و مقررات', 'حریم خصوصی', 'سوالات متداول', 'تماس با ما']);
$('#quick').innerHTML = links('دسترسی سریع', ['صفحه اصلی', 'خرید خودرو', 'قطعات یدکی', 'لوازم جانبی']);

const social = {
  Telegram: '<path d="M2 11.500 21 4l-3 16-6-4-3 3v-5l8-7-10 6z" fill="currentColor"/>',
  Instagram: '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r="1"/>',
  YouTube: '<rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3z" fill="currentColor"/>',
  Aparat: '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/>',
};

$('#social').innerHTML = Object.entries(social).map(([name, icon]) => `
  <a href="#" aria-label="${name}" class="text-white hover:text-brand">
    <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" viewBox="0 0 24 24">${icon}</svg>
  </a>`).join('');

render();

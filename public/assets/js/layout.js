(function () {
	'use strict';
	const icon = (name, cls) =>
		`<svg class="${cls || 'w-5 h-5'}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${ICONS[name] || ''}</svg>`;

	function hydrateIcons(root) {
		(root || document).querySelectorAll('[data-icon]').forEach((el) => {
			const tpl = document.createElement('template');
			tpl.innerHTML = icon(el.dataset.icon, el.getAttribute('class') || 'w-5 h-5');
			el.replaceWith(tpl.content.firstElementChild);
		});
	}

	const logo = (dark) =>
		`<span class="inline-flex items-center select-none" dir="ltr" role="img" aria-label="Motoro">
			<svg viewBox="0 0 40 28" class="h-6 w-auto -me-0.5" aria-hidden="true"><path d="M1 28 9 2h8l4 13L26 2h8l-8 26h-6l-3-10-5 10z" fill="#E5173F"/></svg>
			<span class="font-black italic tracking-tight text-[1.65rem] leading-none ${dark ? 'text-navy' : 'text-white'}">OTORO</span>
		</span>`;

	function hydrateLogos() {
		document.querySelectorAll('[data-logo]').forEach((el) => {
			el.outerHTML = logo(el.dataset.logo === 'dark');
		});
	}

	const toEn = (s) =>
		String(s)
			.replace(/[۰-۹]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
			.replace(/[٠-٩]/g, (d) => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));

	const Store = {
		get(key, fallback) {
			try {
				const v = JSON.parse(localStorage.getItem(key));
				return v === null || v === undefined ? fallback : v;
			} catch (e) {
				return fallback;
			}
		},
		set(key, value) {
			try {
				localStorage.setItem(key, JSON.stringify(value));
			} catch (e) {
			}
		},
	};

	const Form = {
		error(input, msg) {
			const group = input.closest('.form-group');
			if (!group) return;
			group.classList.add('invalid');
			const p = group.querySelector('.field-error');
			if (p) p.textContent = msg;
			input.setAttribute('aria-invalid', 'true');
		},
		clear(input) {
			const group = input.closest('.form-group');
			if (!group) return;
			group.classList.remove('invalid');
			input.removeAttribute('aria-invalid');
		},
		clearAll(form) {
			form.querySelectorAll('.form-group.invalid').forEach((g) => g.classList.remove('invalid'));
		},
		live(form) {
			form.addEventListener('input', (e) => Form.clear(e.target));
			form.addEventListener('change', (e) => Form.clear(e.target));
		},
	};

	function toast(message, type) {
		let box = document.getElementById('toasts');
		if (!box) {
			box = document.createElement('div');
			box.id = 'toasts';
			box.setAttribute('role', 'status');
			box.setAttribute('aria-live', 'polite');
			box.className = 'fixed inset-x-0 bottom-4 z-[100] flex flex-col items-center gap-2 px-4 pointer-events-none';
			document.body.appendChild(box);
		}
		const kinds = {
			success: ['check-circle', 'text-emerald-400'],
			error: ['alert-circle', 'text-rose-400'],
			info: ['info', 'text-sky-400'],
		};
		const [ico, color] = kinds[type] || kinds.info;
		const el = document.createElement('div');
		el.className = 'toast pointer-events-auto';
		el.innerHTML = `${icon(ico, 'w-5 h-5 flex-none ' + color)}<span></span>`;
		el.querySelector('span').textContent = message;
		box.appendChild(el);
		setTimeout(() => {
			el.classList.add('out');
			setTimeout(() => el.remove(), 300);
		}, 3200);
	}

	function buildSidebar(active) {
		const links = NAV.map((n) => {
			const on = n.id === active;
			const cls = on
				? 'bg-brand text-white shadow-lg shadow-brand/30'
				: 'text-white/75 hover:bg-white/10 hover:text-white';
			return `<li>
				<a href="${n.href}" ${n.href === '#' ? 'data-soon' : ''} ${on ? 'aria-current="page"' : ''}
					class="flex items-center gap-3 h-12 px-4 rounded-xl text-sm font-semibold transition-colors ${cls}">
					${icon(n.icon, 'w-5 h-5 flex-none')}<span>${n.label}</span>
				</a>
			</li>`;
		}).join('');

		return `
		<div id="overlay" class="fixed inset-0 z-30 bg-navy/60 backdrop-blur-[2px] hidden lg:hidden"></div>
		<aside id="sidebar" class="fixed inset-y-0 right-0 z-40 w-72 max-w-[85vw] flex flex-col bg-navy text-white translate-x-full lg:translate-x-0 transition-transform duration-300" aria-label="منوی اصلی">
			<div class="flex items-center justify-between h-[72px] px-6 flex-none">
				<a href="dashboard.html" aria-label="موتورو – داشبورد">${logo(false)}</a>
				<button id="closeBtn" type="button" class="lg:hidden grid place-items-center w-10 h-10 rounded-xl hover:bg-white/10" aria-label="بستن منو">${icon('x', 'w-5 h-5')}</button>
			</div>
			<nav class="flex-1 overflow-y-auto nice-scroll px-4 pt-3 pb-2">
				<ul class="space-y-1.5">${links}</ul>
				<ul class="mt-4 pt-4 border-t border-white/10">
					<li><a href="index.html" class="flex items-center gap-3 h-12 px-4 rounded-xl text-sm font-semibold text-white/75 hover:bg-white/10 hover:text-white transition-colors">${icon('logout', 'w-5 h-5 flex-none')}<span>خروج</span></a></li>
				</ul>
			</nav>
			<div class="relative flex-none m-4 h-36 rounded-2xl overflow-hidden bg-gradient-to-b from-navy-700 to-navy-800">
				<img src="assets/img/car.svg" alt="" class="absolute inset-x-0 bottom-8 mx-auto w-[85%]">
				<p class="absolute inset-x-0 bottom-3 text-center text-xs text-white/85">موتورو همیشه در کنار شماست <span class="text-brand">♥</span></p>
			</div>
		</aside>`;
	}

	function buildTopbar() {
		const notifs = NOTIFS.map(
			(n) => `<li class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50">
				<span class="grid place-items-center w-9 h-9 rounded-full bg-brand/10 text-brand flex-none">${icon(n.icon, 'w-4 h-4')}</span>
				<div class="min-w-0"><p class="text-sm font-semibold truncate">${n.text}</p><p class="text-xs text-slate-400">${n.time}</p></div>
			</li>`
		).join('');

		return `
		<header class="sticky top-0 z-20 bg-[#EEF1F7]/85 backdrop-blur">
			<div class="flex items-center gap-3 h-[72px] px-4 sm:px-6 lg:px-8">
				<button id="menuBtn" type="button" class="lg:hidden icon-btn" aria-label="باز کردن منو" aria-controls="sidebar" aria-expanded="false">${icon('menu', 'w-6 h-6')}</button>

				<div class="relative" data-dd>
					<button type="button" data-dd-btn class="flex items-center gap-1.5 rounded-full p-0.5 pe-2 bg-white shadow-sm hover:shadow transition-shadow" aria-haspopup="true" aria-expanded="false" aria-label="منوی کاربر">
						<img src="assets/img/avatar.svg" alt="" class="w-10 h-10 rounded-full object-cover">
						${icon('chevron-down', 'w-4 h-4 text-slate-500 hidden sm:block')}
					</button>
					<div data-dd-panel class="hidden absolute top-full start-0 mt-2 w-56 card p-2 z-30">
						<div class="px-3 py-2 border-b border-slate-100 mb-1">
							<p class="text-sm font-bold">امیر محمدی</p>
							<p class="text-xs text-slate-400">مدیر کل سایت</p>
						</div>
						<a href="profile.html" class="flex items-center gap-2 px-3 h-10 rounded-lg text-sm hover:bg-slate-50">${icon('user', 'w-4 h-4 text-slate-500')} پروفایل من</a>
						<a href="profile.html#password" class="flex items-center gap-2 px-3 h-10 rounded-lg text-sm hover:bg-slate-50">${icon('key', 'w-4 h-4 text-slate-500')} تغییر رمز عبور</a>
						<a href="index.html" class="flex items-center gap-2 px-3 h-10 rounded-lg text-sm text-brand hover:bg-brand/5">${icon('logout', 'w-4 h-4')} خروج</a>
					</div>
				</div>

				<div class="relative" data-dd>
					<button type="button" data-dd-btn class="icon-btn" aria-haspopup="true" aria-expanded="false" aria-label="اعلان‌ها، ۳ اعلان جدید">
						${icon('bell', 'w-5 h-5')}
						<span class="absolute -top-1 -start-1 grid place-items-center min-w-[1.15rem] h-[1.15rem] px-1 rounded-full bg-brand text-white text-[10px] font-bold ring-2 ring-[#EEF1F7]">3</span>
					</button>
					<div data-dd-panel class="hidden fixed inset-x-4 top-[76px] sm:absolute sm:inset-x-auto sm:top-full sm:start-0 sm:w-80 mt-0 sm:mt-2 card z-30 overflow-hidden">
						<div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
							<p class="text-sm font-bold">اعلان‌ها</p>
							<a href="profile.html#notifications" class="text-xs text-brand font-semibold">تنظیمات</a>
						</div>
						<ul class="divide-y divide-slate-50">${notifs}</ul>
					</div>
				</div>

				<form id="searchForm" role="search" class="relative flex-1 max-w-md ms-auto">
					<label for="siteSearch" class="sr-only">جستجو در سایت</label>
					<input id="siteSearch" type="search" placeholder="جستجو در سایت..." autocomplete="off"
						class="w-full h-11 ps-11 pe-4 rounded-full bg-white border border-transparent text-sm shadow-sm focus:outline-none focus:border-brand focus:ring-4 focus:ring-brand/10">
					<button type="submit" class="absolute inset-y-0 start-0 grid place-items-center w-11 text-slate-500 hover:text-brand" aria-label="جستجو">${icon('search', 'w-5 h-5')}</button>
				</form>
			</div>
		</header>`;
	}




	function initShell() {

		// عناصر اختصاصی سایدبار داشبورد
		const sidebar = document.getElementById('dashboardSidebar');
		const overlay = document.getElementById('dashboardOverlay');
		const closeBtn = document.getElementById('dashboardCloseBtn');

		// دکمه منوی موبایل داخل header
		const menuBtn = document.getElementById('menuBtn');

		// اگر صفحه داشبورد نبود، کاری انجام نده
		if (!sidebar || !overlay || !menuBtn || !closeBtn) {
			return;
		}

		// جلوگیری از اجرای منوی موبایل اصلی سایت در داشبورد
		menuBtn.removeAttribute('onclick');

		function setDrawer(open) {

			sidebar.classList.toggle('translate-x-full', !open);

			overlay.classList.toggle('hidden', !open);

			menuBtn.setAttribute('aria-expanded', String(open));

			document.body.style.overflow = open ? 'hidden' : '';

		}

		// باز و بسته کردن منو با دکمه هدر
		menuBtn.addEventListener('click', function () {

			const isOpen = !sidebar.classList.contains('translate-x-full');

			setDrawer(!isOpen);

		});

		// بستن منو با ضربدر
		closeBtn.addEventListener('click', function () {

			setDrawer(false);

		});

		// بستن منو با کلیک روی فضای تاریک
		overlay.addEventListener('click', function () {

			setDrawer(false);

		});

		// بستن منو با Escape
		document.addEventListener('keydown', function (e) {

			if (e.key === 'Escape') {
				setDrawer(false);
			}

		});

		// بستن منو هنگام رفتن به حالت دسکتاپ
		window.addEventListener('resize', function () {

			if (window.innerWidth >= 1024) {
				setDrawer(false);
			}

		});

	}



	document.addEventListener('click', (e) => {
		const a = e.target.closest('[data-soon]');
		if (!a) return;
		e.preventDefault();
		toast('این بخش به‌زودی اضافه می‌شود', 'info');
	});
	Object.assign(window, { icon, hydrateIcons, toast, toEn, Store, Form });
	initShell();
	hydrateLogos();
	hydrateIcons();
})();
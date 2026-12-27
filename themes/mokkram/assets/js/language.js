/*
 * สลับภาษาให้นุ่ม: ช่องทึบบนปุ่มเลื่อนข้าม ข้อความค่อยๆ เปลี่ยน และอยู่จุดเดิมของหน้า
 * ใช้ View Transitions ของเบราว์เซอร์ รุ่นที่ไม่รองรับจะเปลี่ยนหน้าตามปกติแต่ยังอยู่จุดเดิม
 */
(() => {
	const KEY = 'mokkram-language';
	const root = document.documentElement;
	const parts = () => [...document.querySelectorAll('main section, main .wp-block-post, .end')];
	const top = (el) => el.getBoundingClientRect().top + scrollY;
	const longest = () => Math.max(1, root.scrollHeight - innerHeight);

	// เปิดการเปลี่ยนแบบนุ่มเฉพาะตอนสลับภาษา ลิงก์อื่นยังเปิดหน้าตามปกติ
	const smooth = () => {
		if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		document.head.append(Object.assign(document.createElement('style'), { textContent: '@view-transition { navigation: auto; }' }));
	};

	document.addEventListener('click', (event) => {
		const link = event.target.closest?.('.is-language a');
		if (!link || event.metaKey || event.ctrlKey || event.shiftKey) return;
		if (link.closest('.is-current')) return event.preventDefault();
		const list = parts();
		const index = list.findLastIndex((el) => top(el) <= scrollY + 1);
		const roast = [...document.querySelectorAll('.pick button')].findIndex((button) => button.ariaPressed === 'true');
		try {
			sessionStorage.setItem(KEY, JSON.stringify({
				to: link.href,
				count: list.length,
				index,
				inside: index < 0 ? 0 : (scrollY - top(list[index])) / list[index].offsetHeight,
				ratio: scrollY / longest(),
				roast,
			}));
			smooth();
		} catch {} // เบราว์เซอร์ปิดการเก็บข้อมูลไว้ ก็เปลี่ยนหน้าตามปกติ
	});

	let saved;
	try {
		saved = JSON.parse(sessionStorage.getItem(KEY));
		sessionStorage.removeItem(KEY);
	} catch {}
	if (saved?.to !== location.href) return;

	smooth();
	// ให้หน้าใหม่มาครบก่อนค่อยแสดง จะได้กลับไปจุดเดิมได้ทันที
	document.head.append(Object.assign(document.createElement('link'), { rel: 'expect', href: '#contact', blocking: 'render' }));

	const restore = () => {
		const list = parts();
		const el = list.length === saved.count && list[saved.index];
		scrollTo({ top: el ? top(el) + saved.inside * el.offsetHeight : saved.ratio * longest(), behavior: 'instant' });
	};
	document.addEventListener('DOMContentLoaded', restore, { once: true });

	// หน้าแรกรอฉาก 3 มิติวาดเสร็จก่อน ถุงจะได้ไม่หายไปแวบหนึ่ง
	let ready;
	const scene = new Promise((resolve) => (ready = resolve));
	window.mokkramSwitch = { roast: saved.roast, ready };

	addEventListener('pagereveal', async ({ viewTransition }) => {
		restore();
		if (!viewTransition || !root.classList.contains('scene')) return;
		try {
			await viewTransition.ready;
		} catch {
			return;
		}
		const fades = document.getAnimations().filter(({ effect }) => effect.pseudoElement?.endsWith('(root)'));
		fades.forEach((fade) => fade.pause());
		await Promise.race([scene, new Promise((resolve) => setTimeout(resolve, 2500))]);
		fades.forEach((fade) => fade.play());
	});
})();

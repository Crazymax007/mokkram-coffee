/*
 * กดลิงก์ในหน้า: ที่ใกล้ค่อยๆ เลื่อนไป
 * ที่ไกลเลื่อนออก หมอกบัง แล้วเลื่อนเข้าที่หมาย จะได้ไม่ต้องผ่านทุกฉาก
 */
import { clamp, mix, smooth } from '@mokkram/math';

export function setupTravel({ veil, still, jump }) {
	let trip = 0;

	const stop = () => {
		if (!trip) return;
		trip = 0;
		veil.style.transition = 'opacity .4s';
		veil.style.opacity = 0;
	};

	let lastId = 0;
	const glide = (id, from, to, ms, ease, onStep) =>
		new Promise((done) => {
			let elapsed = 0;
			let previous = performance.now();
			const step = (now) => {
				if (id !== trip) return;
				elapsed += clamp(now - previous, 0, 34); // เครื่องสะดุดแล้วไม่กระโดดข้าม
				previous = now;
				const t = clamp(elapsed / ms);
				scrollTo(0, mix(from, to, ease(t)));
				onStep?.(t);
				t < 1 ? requestAnimationFrame(step) : done();
			};
			step(previous);
		});

	async function travel(target) {
		const id = (trip = ++lastId);
		const vh = innerHeight;
		const from = scrollY;
		// ช่วงย้อนเวลาเริ่มด้วยถุงหมุน จึงเลยเข้าไปให้ถึงฉากแรก
		const offset = target.classList.contains('back') ? vh * 0.3 : 0;
		const end = document.documentElement.scrollHeight - vh;
		const to = clamp(target.getBoundingClientRect().top + from + offset, 0, end);
		const distance = to - from;
		const direction = Math.sign(distance);

		veil.style.transition = 'none';
		if (still) {
			scrollTo(0, to);
		} else if (Math.abs(distance) < vh * 2.2) {
			veil.style.opacity = 0;
			await glide(id, from, to, 650 + (Math.abs(distance) / vh) * 420, (t) => t * t * t * (t * (t * 6 - 15) + 10));
		} else {
			await glide(id, from, from + direction * vh * 0.45, 620, (t) => t * t, (t) => (veil.style.opacity = smooth(0.15, 1, t)));
			const near = to - direction * vh * 0.55;
			scrollTo(0, near);
			jump(near);
			await glide(id, near, to, 1250, (t) => 1 - (1 - t) ** 3, (t) => (veil.style.opacity = 1 - smooth(0.08, 0.7, t)));
		}
		if (id === trip) trip = 0;
	}

	document.addEventListener('click', (event) => {
		const link = event.target.closest('a[href*="#"]');
		if (!link || event.metaKey || event.ctrlKey || event.shiftKey) return;
		if (link.origin !== location.origin || link.pathname !== location.pathname || link.search !== location.search) return;
		const target = document.getElementById(decodeURIComponent(link.hash.slice(1)));
		if (!target) return;
		event.preventDefault();
		if (location.hash !== link.hash) history.pushState(null, '', link.hash);
		// รอให้เมนูมือถือปิดก่อน ไม่งั้นหน้ายังล็อกการเลื่อนอยู่
		setTimeout(() => {
			target.tabIndex = -1;
			target.focus({ preventScroll: true });
			travel(target);
		});
	});
	['wheel', 'touchstart', 'keydown'].forEach((name) => addEventListener(name, stop, { passive: true }));
}

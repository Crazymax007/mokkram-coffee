/* ฉากหลังที่วาดด้วยโค้ด: หมอก และสันเขาสีครามซ้อนชั้น */
import { mix, smooth } from '@mokkram/math';

// เลขสุ่มที่ได้ค่าเดิมทุกครั้ง ภูเขาจะได้หน้าตาเดิมทุกครั้งที่เปิด
let seed = 7;
const random = () => (seed = (seed * 16807) % 2147483647) / 2147483647;

// noise ที่ขอบซ้ายกับขวาต่อกันได้
function noise(nx, ny) {
	const grid = Array.from({ length: nx * (ny + 1) }, random);
	const at = (a, b) => grid[(a % nx) + b * nx];
	return (u, v) => {
		const x = u * nx;
		const y = v * ny;
		const i = Math.floor(x);
		const j = Math.min(ny - 1, Math.floor(y));
		const fx = smooth(0, 1, x - i);
		const fy = smooth(0, 1, y - j);
		return mix(mix(at(i, j), at(i + 1, j), fx), mix(at(i, j + 1), at(i + 1, j + 1), fx), fy);
	};
}

export function fogImage() {
	const w = 640;
	const h = 220;
	const canvas = Object.assign(document.createElement('canvas'), { width: w, height: h });
	const ctx = canvas.getContext('2d');
	const image = ctx.createImageData(w, h);
	seed = 7;
	const layers = [[3, 2, 0.5], [7, 5, 0.27], [15, 11, 0.14], [34, 24, 0.09]].map(([a, b, k]) => [noise(a, b), k]);
	for (let j = 0; j < h; j++) {
		for (let i = 0; i < w; i++) {
			const v = layers.reduce((sum, [f, k]) => sum + f(i / w, j / h) * k, 0);
			const alpha = 255 * smooth(0.36, 0.74, v) * Math.sin((Math.PI * j) / h) ** 1.2;
			image.data.set([238, 243, 247, alpha], (j * w + i) * 4);
		}
	}
	ctx.putImageData(image, 0, 0);
	return `url(${canvas.toDataURL()})`;
}

export function paintRidges(canvas) {
	const w = (canvas.width = Math.min(1800, innerWidth * 1.5));
	const h = (canvas.height = (w * canvas.clientHeight) / canvas.clientWidth);
	const ctx = canvas.getContext('2d');
	const colors = ['#a5bad2', '#86a0c1', '#6481ab', '#41608f', '#273f73', '#14224a'];
	seed = 23;
	colors.forEach((color, k) => {
		const layers = [[3 + k, 0.6], [9 + k * 2, 0.26], [31, 0.09], [95, 0.05]].map(([a, b]) => [noise(a, 1), b]);
		const base = h * (0.2 + k * 0.135);
		const height = h * (0.26 - k * 0.012);
		if (k < colors.length - 1) {
			const fade = ctx.createLinearGradient(0, base - height * 0.6, 0, base + h * 0.3);
			fade.addColorStop(0, color);
			fade.addColorStop(0.55, color);
			fade.addColorStop(1, colors[k + 1]);
			ctx.fillStyle = fade;
		} else {
			ctx.fillStyle = color;
		}
		ctx.beginPath();
		ctx.moveTo(0, h);
		for (let i = 0; i <= w; i += 2) {
			const v = layers.reduce((sum, [f, b]) => sum + f((i / w) * 0.98, 0) * b, 0);
			ctx.lineTo(i, base - (v - 0.5) * height);
		}
		ctx.lineTo(w, h);
		ctx.fill();
	});
}

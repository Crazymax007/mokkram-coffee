export const clamp = (v, min = 0, max = 1) => Math.min(max, Math.max(min, v));

// ไล่จาก 0 ไป 1 แบบนุ่มหัวท้าย เมื่อ v วิ่งจาก a ไป b
export const smooth = (a, b, v) => {
	const t = clamp((v - a) / (b - a));
	return t * t * (3 - 2 * t);
};

export const mix = (a, b, t) => a + (b - a) * t;

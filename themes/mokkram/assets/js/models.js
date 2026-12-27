/* โมเดล 3 มิติทั้งหมด ปั้นจากทรงพื้นฐานด้วยโค้ด ไม่มีไฟล์โมเดลให้โหลด */
import * as THREE from 'three';
import { mix, smooth } from '@mokkram/math';

const gauss = (d2, width) => Math.exp(-d2 / width);

// ข้อความบนถุงมาจาก functions.php ตามภาษาของหน้า
const PRINT = JSON.parse(document.getElementById('wp-script-module-data-@mokkram/models').textContent);

// ผิวหยาบเล็กๆ ใช้ร่วมกันทุกชิ้น
function grainTexture() {
	const canvas = Object.assign(document.createElement('canvas'), { width: 256, height: 256 });
	const ctx = canvas.getContext('2d');
	ctx.fillStyle = '#808080';
	ctx.fillRect(0, 0, 256, 256);
	for (let i = 0; i < 5200; i++) {
		const v = (90 + Math.random() * 80) | 0;
		ctx.fillStyle = `rgba(${v},${v},${v},.35)`;
		ctx.fillRect(Math.random() * 256, Math.random() * 256, 1 + Math.random() * 2, 2 + Math.random() * 7);
	}
	const texture = new THREE.CanvasTexture(canvas);
	texture.wrapS = texture.wrapT = THREE.RepeatWrapping;
	texture.repeat.set(3, 2);
	return texture;
}

// เมล็ดกาแฟ: ทรงรีที่ด้านหนึ่งแบนและมีร่องกลาง
function beanGeometry(segments, rings) {
	const geometry = new THREE.SphereGeometry(1, segments, rings);
	const p = geometry.attributes.position;
	const shade = new Float32Array(p.count * 3);
	for (let i = 0; i < p.count; i++) {
		const x = p.getX(i);
		const y = p.getY(i);
		let z = p.getZ(i);
		let v = 1;
		if (z > 0) {
			const groove = gauss((x - 0.09 * Math.sin(y * 2.6)) ** 2, 0.006) * smooth(1, 0.82, Math.abs(y));
			z = z * 0.36 - groove * 0.26;
			v = 1 - groove * 0.72;
		} else {
			z *= 0.8;
		}
		p.setXYZ(i, x * 0.93, y * 1.32, z);
		shade.set([v, v, v], i * 3);
	}
	geometry.setAttribute('color', new THREE.BufferAttribute(shade, 3));
	geometry.computeVertexNormals();
	return geometry;
}

// ผลกาแฟ: ทรงกลมบุ๋มที่ขั้ว มีสะดือด้านล่าง และสีไม่เท่ากันทั้งลูก
function cherryGeometry() {
	const geometry = new THREE.SphereGeometry(1, 72, 56);
	const p = geometry.attributes.position;
	const shade = new Float32Array(p.count * 3);
	for (let i = 0; i < p.count; i++) {
		const y = p.getY(i);
		const r = Math.hypot(p.getX(i), p.getZ(i));
		const dent = y < 0 ? gauss((r - 0.13) ** 2, 0.004) * 0.05 - gauss(r * r, 0.007) * 0.12 : -gauss(r * r, 0.02) * 0.1;
		p.setY(i, y * 1.08 - (y < 0 ? dent : -dent));
	}
	for (let i = 0; i < p.count; i++) {
		const x = p.getX(i);
		const y = p.getY(i);
		const z = p.getZ(i);
		const n = 0.5 + 0.5 * Math.sin(x * 2.3 + y * 1.7) * Math.sin(z * 2.9 - y * 2.1 + 1);
		const navel = y < 0 ? gauss(x * x + z * z, 0.03) : 0;
		const k = mix(0.62, 1.12, n) * (1 - navel * 0.7);
		shade.set([k, k * mix(0.7, 1.25, n) + navel * 0.12, k * 0.9], i * 3);
	}
	geometry.setAttribute('color', new THREE.BufferAttribute(shade, 3));
	geometry.computeVertexNormals();
	return geometry;
}

function leafGeometry() {
	const geometry = new THREE.PlaneGeometry(1, 1, 40, 80);
	const p = geometry.attributes.position;
	for (let i = 0; i < p.count; i++) {
		const u = p.getX(i) * 2;
		const a = Math.abs(u);
		const t = p.getY(i) + 0.5;
		const width = Math.sin(Math.PI * t ** 0.85) ** 0.85 * (1 - 0.25 * t) || 0;
		const veins = Math.sin((t * 17 - a * 2.4) * 2) * 0.035 * a * (1 - t);
		const wave = Math.sin(t * 14 + (u > 0 ? 1 : 0)) * 0.09 * a * a;
		p.setXYZ(i, u * width * 0.95, t * 4.6, -0.85 * t * t + a * a * 0.3 * width + veins + wave - gauss(u * u, 0.002) * 0.06);
	}
	geometry.computeVertexNormals();
	return geometry;
}

// กิ่ง: ผลรอบๆ ใบ และก้าน
function createTwig(cherryShape, cherryMaterial) {
	const twig = new THREE.Group();
	[
		[-1.5, 0.5, -0.6, 0.9, '#b3121c'],
		[1.45, 0.35, -0.7, 0.94, '#8f0d18'],
		[-0.75, -1.5, -0.5, 0.86, '#c4331d'],
		[0.95, -1.35, -0.8, 0.88, '#a80f1a'],
		[0.2, 1.5, -1.5, 0.8, '#6f8a2c'],
	].forEach(([x, y, z, size, color]) => {
		const fruit = new THREE.Mesh(cherryShape, cherryMaterial(color));
		fruit.position.set(x, y, z);
		fruit.scale.setScalar(size);
		fruit.rotation.set(-x * 0.3, 0, x * 0.25);
		twig.add(fruit);
	});

	const leafShape = leafGeometry();
	const leafMaterial = new THREE.MeshPhysicalMaterial({ color: '#1d5a33', roughness: 0.36, clearcoat: 0.45, clearcoatRoughness: 0.35, side: THREE.DoubleSide });
	[
		[-0.3, 0.8, -1.7, 1.05, 0],
		[0.4, 0.8, -1.8, -1.1, 0.2],
		[-0.2, 1.2, -2.1, 0.25, -0.1],
		[-0.3, -0.4, -2, 2.1, 0.1],
		[0.4, -0.4, -2.1, -2.15, 0],
	].forEach(([x, y, z, turn, tilt]) => {
		const leaf = new THREE.Mesh(leafShape, leafMaterial);
		leaf.position.set(x, y, z);
		leaf.rotation.set(tilt, 0, turn);
		twig.add(leaf);
	});

	const path = [[-1.1, -5, -2.2], [-0.2, -1, -1.7], [0.1, 2, -1.8], [1, 6, -2.6]].map((v) => new THREE.Vector3(...v));
	twig.add(new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(path), 40, 0.13, 10), new THREE.MeshStandardMaterial({ color: '#5b4a33', roughness: 0.85 })));
	return twig;
}

/*
 * ถุงฟอยล์ผิวด้าน: พองช่วงล่างที่มีเมล็ด แบนที่ปาก มีจีบข้าง และรอยพับคม
 * u, v, w = ตำแหน่งบนกล่องตั้งต้น ช่วง -1 ถึง 1 (ขวา, บน, หน้า)
 */
// สุ่มแบบได้ผลเดิมทุกครั้ง ถุงจึงยับเหมือนกันทุกครั้งที่เปิดหน้า
function seeded(seed) {
	return () => {
		seed = (seed * 16807) % 2147483647;
		return seed / 2147483647;
	};
}

// รอยพับหนึ่งเส้น: สันคมที่จางลงด้านข้างและปลายทั้งสอง [u, v, มุม, ยาว, กว้าง, สูง]
function crease([cu, cv, angle, length, width, height], u, v) {
	const du = u - cu;
	const dv = (v - cv) * 1.6;
	const along = (du * Math.cos(angle) + dv * Math.sin(angle)) / length;
	if (Math.abs(along) > 1) return 0;
	const across = du * Math.sin(angle) - dv * Math.cos(angle);
	if (Math.abs(across) > width * 6) return 0; // ไกลจนมองไม่เห็น ไม่ต้องคำนวณต่อ
	return height * (1 - along * along) ** 2 * Math.exp(-Math.sqrt(across * across + 0.0004) / width);
}

// รอยใหญ่ที่ดันผิวถุงจริง: รั้งลงจากแถบรัด รั้งขึ้นจากมุมล่าง และบุ๋มที่ขอบข้าง
const FOLDS = [
	[-0.72, 0.46, 1.35, 0.62, 0.13, 0.075],
	[-0.3, 0.52, 1.7, 0.44, 0.1, -0.05],
	[0.24, 0.5, 1.42, 0.5, 0.11, 0.05],
	[0.7, 0.44, 1.82, 0.66, 0.13, 0.075],
	[-0.82, -0.72, 0.95, 0.5, 0.12, 0.06],
	[0.8, -0.7, 2.2, 0.52, 0.12, 0.065],
	[-0.95, 0.02, 0.2, 0.5, 0.1, -0.07],
	[0.96, -0.16, -0.24, 0.55, 0.1, -0.07],
	[0.9, 0.24, 0.35, 0.4, 0.08, 0.045],
	[-0.9, -0.34, -0.3, 0.42, 0.09, 0.045],
	[0.05, -0.86, 0.06, 0.7, 0.09, -0.03],
];

function bagPoint(u, v, w) {
	const top = smooth(0.2, 0.8, v);
	const face = Math.abs(w) > 0.99 ? Math.sign(w) : 0;
	const full = (1 - top) * smooth(-1.05, -0.6, v);
	let x = 1.15 * u * mix(0.95, 1.03, top);
	let y = 1.85 * v;
	let z = w * mix(0.52, 0.03, top);
	if (face) {
		const mirror = u * face; // ด้านหลังยับคนละแบบกับด้านหน้า
		z += face * 0.23 * (1 - u * u) ** 0.8 * full;
		z += face * (1 - top) * smooth(1, 0.9, Math.abs(u)) * FOLDS.reduce((sum, fold) => sum + crease(fold, mirror, v), 0) * 1.35;
	} else {
		x -= Math.sign(u) * mix(0.17, 0.42, top) * (1 - Math.abs(w)) * smooth(0.8, 1, Math.abs(u)) * smooth(-1, -0.8, v); // จีบข้าง
	}
	z -= w * (1 - top) * (0.09 * smooth(0.88, 1, Math.abs(u)) ** 2 + 0.1 * smooth(-0.93, -1, v) ** 2); // ขอบมน
	if (v > 0.86) z += 0.03 * Math.sin(u * 3.2 + 0.6) * smooth(0.86, 1, v) + 0.005 * Math.sin(v * 230); // ปากถุงและรอยซีล
	if (v < -0.98) y += 0.05 * u * u;
	return [x, y, z];
}

function bagGeometry() {
	const geometry = new THREE.BoxGeometry(2, 2, 2, 60, 100, 12);
	const p = geometry.attributes.position;
	const shade = new Float32Array(p.count * 3);
	for (let i = 0; i < p.count; i++) {
		const [u, v, w] = [p.getX(i), p.getY(i), p.getZ(i)];
		p.setXYZ(i, ...bagPoint(u, v, w));
		// เงาที่แสงเข้าไม่ถึง: ใต้แถบรัด ในจีบข้าง และชิดก้นถุง
		const tie = 1 - 0.5 * gauss((v - 0.765) ** 2, 0.0022) * (v < 0.83 ? 1 : 0);
		const gusset = Math.abs(w) > 0.99 ? 1 : mix(0.42, 1, w * w);
		const k = tie * gusset * mix(0.72, 1, smooth(-1, -0.86, v));
		shade.set([k, k, k], i * 3);
	}
	geometry.setAttribute('color', new THREE.BufferAttribute(shade, 3));
	geometry.computeVertexNormals();
	return geometry;
}

// รอยยับเล็กบนฟอยล์ เก็บเป็นทิศของผิว (normal map) จึงไม่ต้องเพิ่มจุดในโมเดล
function crinkleTexture() {
	const w = 384;
	const h = 576;
	const height = new Float32Array(w * h);
	const random = seeded(41);
	for (let n = 0; n < 90; n++) {
		const edge = random() < 0.65; // ขอบยับมากกว่ากลางถุงที่มีตัวหนังสือ
		const u = edge ? (random() < 0.5 ? -1 : 1) * (0.68 + random() * 0.32) : random() * 1.6 - 0.8;
		const v = random() * 2 - 1;
		const length = 0.12 + random() * 0.3;
		const fold = [u, v, random() * Math.PI, length, 0.012 + random() * 0.03, (random() - 0.5) * (edge ? 5.3 : 2.3)];
		const x0 = Math.max(0, ((u - length + 1) / 2) * w) | 0;
		const x1 = Math.min(w, ((u + length + 1) / 2) * w) | 0;
		const y0 = Math.max(0, ((1 - v - length) / 2) * h) | 0;
		const y1 = Math.min(h, ((1 - v + length) / 2) * h) | 0;
		for (let y = y0; y < y1; y++) for (let x = x0; x < x1; x++) height[y * w + x] += crease(fold, (x / w) * 2 - 1, 1 - (y / h) * 2);
	}
	const canvas = Object.assign(document.createElement('canvas'), { width: w, height: h });
	const ctx = canvas.getContext('2d');
	const image = ctx.createImageData(w, h);
	for (let y = 0, i = 0; y < h; y++) {
		const up = Math.max(0, y - 1) * w;
		const down = Math.min(h - 1, y + 1) * w;
		for (let x = 0; x < w; x++, i += 4) {
			const nx = height[y * w + Math.max(0, x - 1)] - height[y * w + Math.min(w - 1, x + 1)] + (random() - 0.5) * 0.07;
			const ny = height[down + x] - height[up + x] + (random() - 0.5) * 0.07;
			const l = 127 / Math.sqrt(nx * nx + ny * ny + 1);
			image.data[i] = nx * l + 128;
			image.data[i + 1] = ny * l + 128;
			image.data[i + 2] = l + 128;
			image.data[i + 3] = 255;
		}
	}
	ctx.putImageData(image, 0, 0);
	const texture = new THREE.CanvasTexture(canvas);
	texture.anisotropy = 8;
	return texture;
}

// แถบลวดรัดปากถุง ปลายสองข้างพับมาทับด้านหน้า
function createTie(red) {
	const band = (width, height) => {
		const [x, y, r] = [width / 2, height / 2, 0.035];
		const shape = new THREE.Shape().moveTo(-x + r, -y).lineTo(x - r, -y).quadraticCurveTo(x, -y, x, -y + r).lineTo(x, y - r).quadraticCurveTo(x, y, x - r, y).lineTo(-x + r, y).quadraticCurveTo(-x, y, -x, y - r).lineTo(-x, -y + r).quadraticCurveTo(-x, -y, -x + r, -y);
		return new THREE.ExtrudeGeometry(shape, { depth: 0.004, bevelSize: 0.01, bevelThickness: 0.01, bevelSegments: 3, curveSegments: 6 });
	};
	const material = new THREE.MeshPhysicalMaterial({ color: red, roughness: 0.42, clearcoat: 0.3, clearcoatRoughness: 0.4 });
	const tie = new THREE.Group();
	const add = (width, x, z, turn = 0, tilt = 0) => {
		const mesh = new THREE.Mesh(band(width, 0.15), material);
		mesh.position.set(x, 0, z);
		mesh.rotation.set(0, turn, tilt);
		tie.add(mesh);
	};
	add(2.46, 0, 0.04);
	add(2.46, 0, -0.05);
	add(0.36, -1.06, 0.066, 0.05, 0.025);
	add(0.36, 1.06, 0.066, -0.05, -0.03);
	for (const x of [-1.235, 1.235]) {
		const bend = new THREE.Mesh(new THREE.CylinderGeometry(0.065, 0.065, 0.168, 16), material);
		bend.position.set(x, 0, 0.012);
		bend.scale.x = 0.45;
		tie.add(bend);
	}
	tie.position.y = 1.52;
	return tie;
}

// วาล์วระบายอากาศ ใช้เป็นดวงอาทิตย์ของลายบนถุง (ตรงกับจุด 800, 655 ของฉลาก)
function createValve(red) {
	const profile = [[0, 0.012], [0.03, 0.012], [0.036, 0.02], [0.066, 0.02], [0.072, 0.028], [0.096, 0.026], [0.108, 0.012], [0.11, -0.03]].reverse().map(([x, y]) => new THREE.Vector2(x, y));
	const valve = new THREE.Mesh(new THREE.LatheGeometry(profile, 40), new THREE.MeshPhysicalMaterial({ color: red, roughness: 0.38, clearcoat: 0.3, clearcoatRoughness: 0.3 }));
	const hole = new THREE.MeshStandardMaterial({ color: '#4a0d0b', roughness: 0.9 });
	for (let i = 0; i < 5; i++) {
		const dot = new THREE.Mesh(new THREE.CylinderGeometry(0.006, 0.006, 0.004, 10), hole);
		dot.position.set(i ? Math.cos(i * 1.571) * 0.018 : 0, 0.012, i ? Math.sin(i * 1.571) * 0.018 : 0);
		valve.add(dot);
	}
	const [u, v] = [(800 / 1024) * 2 - 1, 1 - (655 / 1536) * 2];
	const at = (du, dv) => new THREE.Vector3(...bagPoint(u + du, v + dv, 1));
	const normal = at(0.08, 0).sub(at(-0.08, 0)).cross(at(0, 0.05).sub(at(0, -0.05))).normalize();
	valve.position.copy(at(0, 0)).addScaledVector(normal, 0.008);
	valve.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), normal);
	return valve;
}

const HILLS = [
	[0, 900, 200, 740, 470, 930, 720, 690, 1024, 880],
	[0, 1090, 260, 930, 560, 1120, 800, 940, 1024, 1080],
	[0, 1290, 340, 1140, 700, 1310, 1024, 1160],
];

function drawFront(ctx, look, name) {
	HILLS.forEach((points, i) => {
		const trace = (down) => {
			ctx.beginPath();
			for (let j = 0; j < points.length; j += 2) ctx[j ? 'lineTo' : 'moveTo'](points[j], points[j + 1] + down);
		};
		trace(0);
		ctx.lineTo(1024, 1536);
		ctx.lineTo(0, 1536);
		ctx.fillStyle = look.hills[i];
		ctx.fill();
		trace(26);
		ctx.strokeStyle = '#ffffffb0';
		ctx.lineWidth = 5;
		ctx.setLineDash([22, 16]);
		ctx.stroke();
		ctx.setLineDash([]);
	});
	ctx.fillStyle = look.print;
	ctx.font = '700 210px Srisakdi';
	PRINT.name.forEach((word, i) => ctx.fillText(word, 512, 400 + i * 180));
	ctx.fillStyle = look.caption;
	ctx.font = '600 54px Anuphan';
	ctx.fillText(name, 512, 1420);
	ctx.font = '400 38px Anuphan';
	ctx.fillText(PRINT.weight, 512, 1480);
}

function drawBack(ctx, look) {
	ctx.font = '700 108px Srisakdi';
	ctx.fillText(PRINT.farm, 512, 430);
	ctx.font = '400 46px Anuphan';
	PRINT.facts.forEach((line, i) => ctx.fillText(line, 512, 620 + i * 82));
	ctx.strokeStyle = look.print;
	ctx.lineWidth = 5;
	ctx.setLineDash([22, 16]);
	ctx.strokeRect(110, 270, 804, 980);
	ctx.setLineDash([]);
}

function createBag(red) {
	const labels = [drawFront, drawBack].map((draw) => {
		const canvas = Object.assign(document.createElement('canvas'), { width: 1024, height: 1536 });
		const texture = new THREE.CanvasTexture(canvas);
		texture.colorSpace = THREE.SRGBColorSpace;
		texture.anisotropy = 8;
		return { draw, canvas, texture };
	});
	const foil = { vertexColors: true, roughness: 0.46, clearcoat: 0.22, clearcoatRoughness: 0.42, normalMap: crinkleTexture(), normalScale: new THREE.Vector2(1.15, 1.15) };
	const side = new THREE.MeshPhysicalMaterial(foil);
	const faces = labels.map(({ texture }) => new THREE.MeshPhysicalMaterial({ ...foil, map: texture }));
	const bag = new THREE.Group();
	bag.add(new THREE.Mesh(bagGeometry(), [side, side, side, side, ...faces]), createTie(red), createValve(red));

	// เปลี่ยนสีถุงและพิมพ์ฉลากใหม่ตามระดับคั่ว
	const printBag = (look, name) => {
		labels.forEach(({ draw, canvas, texture }) => {
			const ctx = canvas.getContext('2d');
			ctx.fillStyle = look.bag;
			ctx.fillRect(0, 0, 1024, 1536);
			ctx.fillStyle = look.print;
			ctx.textAlign = 'center';
			draw(ctx, look, name);
			texture.needsUpdate = true;
		});
		side.color.set(look.bag);
	};
	return { bag, printBag };
}

export function createModels({ swarmCount, roast, red }) {
	const grain = grainTexture();

	const bean = new THREE.Mesh(
		beanGeometry(128, 96),
		new THREE.MeshPhysicalMaterial({ vertexColors: true, roughness: 0.42, clearcoat: 0.35, clearcoatRoughness: 0.4, bumpMap: grain, bumpScale: 1.2 })
	);

	const swarm = new THREE.InstancedMesh(
		beanGeometry(28, 20),
		new THREE.MeshPhysicalMaterial({ vertexColors: true, color: roast, roughness: 0.4, clearcoat: 0.4 }),
		swarmCount
	);
	swarm.frustumCulled = false;

	const cherryShape = cherryGeometry();
	const cherryMaterial = (color) => new THREE.MeshPhysicalMaterial({ color, vertexColors: true, roughness: 0.46, clearcoat: 0.42, clearcoatRoughness: 0.3, bumpMap: grain, bumpScale: 0.55 });
	const cherry = new THREE.Mesh(cherryShape, cherryMaterial('#a80f1a'));

	return { bean, swarm, cherry, twig: createTwig(cherryShape, cherryMaterial), ...createBag(red) };
}

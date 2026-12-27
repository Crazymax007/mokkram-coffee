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

// ถุง: กล่องที่บีบปากและเป่าให้พอง
function bagGeometry() {
	const geometry = new THREE.BoxGeometry(2.3, 3.7, 1.1, 50, 80, 22);
	const p = geometry.attributes.position;
	for (let i = 0; i < p.count; i++) {
		let x = p.getX(i);
		let y = p.getY(i);
		let z = p.getZ(i);
		const u = x / 1.15;
		const v = y / 1.85;
		const w = z / 0.55;
		const top = smooth(0.18, 0.86, v);
		z *= mix(1 + 0.24 * (1 - u * u) * (1 - v * v), 0.05, top);
		if (Math.abs(w) > 0.99) z += 0.045 * Math.sin(u * 5 + v * 7) * Math.sin(v * 9 - u * 3) * (1 - top) * Math.sign(w); // รอยยับ
		x -= Math.sign(x) * 0.16 * (1 - Math.abs(w)) * smooth(0.8, 1, Math.abs(u)) * (1 - top * 0.4);
		x *= 1 - 0.035 * Math.cos(v * 2.4) + top * 0.03;
		if (v > 0.86) z += 0.012 * Math.sin(v * 190); // รอยซีลปากถุง
		if (v < -0.98) y += 0.05 * u * u;
		p.setXYZ(i, x, y, z);
	}
	geometry.computeVertexNormals();
	return geometry;
}

const HILLS = [
	[0, 900, 200, 740, 470, 930, 720, 690, 1024, 880],
	[0, 1090, 260, 930, 560, 1120, 800, 940, 1024, 1080],
	[0, 1290, 340, 1140, 700, 1310, 1024, 1160],
];

function drawFront(ctx, look, name, red) {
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
	ctx.fillStyle = red;
	ctx.beginPath();
	ctx.arc(800, 655, 46, 0, 7);
	ctx.fill();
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

function createBag(grain, red) {
	const labels = [drawFront, drawBack].map((draw) => {
		const canvas = Object.assign(document.createElement('canvas'), { width: 1024, height: 1536 });
		const texture = new THREE.CanvasTexture(canvas);
		texture.colorSpace = THREE.SRGBColorSpace;
		texture.anisotropy = 8;
		return { draw, canvas, texture };
	});
	const side = new THREE.MeshPhysicalMaterial({ roughness: 0.55, bumpMap: grain, bumpScale: 0.25 });
	const faces = labels.map(({ texture }) => new THREE.MeshPhysicalMaterial({ map: texture, roughness: 0.5, clearcoat: 0.12, clearcoatRoughness: 0.5, bumpMap: grain, bumpScale: 0.25 }));
	const tie = new THREE.Mesh(new THREE.BoxGeometry(2.5, 0.13, 0.14), new THREE.MeshStandardMaterial({ color: red, roughness: 0.5 }));
	tie.position.y = 1.52;

	const bag = new THREE.Group();
	bag.add(new THREE.Mesh(bagGeometry(), [side, side, side, side, ...faces]), tie);

	// เปลี่ยนสีถุงและพิมพ์ฉลากใหม่ตามระดับคั่ว
	const printBag = (look, name) => {
		labels.forEach(({ draw, canvas, texture }) => {
			const ctx = canvas.getContext('2d');
			ctx.fillStyle = look.bag;
			ctx.fillRect(0, 0, 1024, 1536);
			ctx.fillStyle = look.print;
			ctx.textAlign = 'center';
			draw(ctx, look, name, red);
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

	return { bean, swarm, cherry, twig: createTwig(cherryShape, cherryMaterial), ...createBag(grain, red) };
}

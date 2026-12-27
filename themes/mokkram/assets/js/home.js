/*
 * ฉากหน้าแรก: ถุงกาแฟที่เลื่อนแล้วย้อนกลับไปเป็นเมล็ดคั่ว สารกาแฟ ผล และกิ่ง
 * ข้อความทั้งหมดมาจากบล็อกในหน้า WordPress สคริปต์นี้เติมเฉพาะฉากและการเคลื่อนไหว
 */
import * as THREE from 'three';
import { RoomEnvironment } from 'three/room-environment';
import { clamp, mix, smooth } from '@mokkram/math';
import { fogImage, paintRidges } from '@mokkram/backdrop';
import { createModels } from '@mokkram/models';
import { setupTravel } from '@mokkram/travel';

const root = document.documentElement;
const $ = (selector) => document.querySelector(selector);
const css = getComputedStyle(root);
const palette = (name) => css.getPropertyValue(`--wp--preset--color--${name}`).trim();
const element = (tag, className, parent) => {
	const el = Object.assign(document.createElement(tag), { className });
	if (tag !== 'button') el.setAttribute('aria-hidden', 'true');
	parent?.append(el);
	return el;
};

/*
 * สีของฉากตามระดับคั่ว เรียงตามลำดับในหน้า: อ่อน กลาง เข้ม
 * ink = ตัวหนังสือบนหน้า, on = ตัวหนังสือบนปุ่มที่เลือก, print/caption = ตัวพิมพ์บนถุง, glow = พื้นหลังจากกลางออกขอบ
 */
const LOOKS = [
	{ bean: '#a5683a', ink: '#3a1d12', on: '#fff', bag: '#f0e3d0', print: '#3a1d12', caption: '#fff', hills: ['#e9b98c', '#d98a5a', '#b9583a'], glow: ['#fff3e2', '#f3cfa9', '#e3ac80'] },
	{ bean: '#6a371c', ink: palette('deep'), on: '#fff', bag: palette('kram'), print: '#fff', caption: palette('deep'), hills: [palette('mid'), '#8fa9cf', '#dfe8f1'], glow: ['#f1f6fb', '#bdcfe5', '#8ea9cd'] },
	{ bean: '#33190f', ink: '#f6e9e2', on: '#2a0f12', bag: '#101a38', print: '#fff', caption: '#fff', hills: ['#6f1f22', '#a32a28', '#d0342c'], glow: ['#7d2a23', '#3a1418', '#170a10'] },
];
const ROAST = '#4a2413';
const GREEN = '#a9a77e';

function start(hero, story, back, pick) {
	const still = matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------- กล้อง แสง และโมเดล ---------- */
	const canvas = element('canvas', 'scene-canvas');
	const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true }); // เปิด 3 มิติไม่ได้จะโยน error ก่อนแตะหน้าเว็บ
	renderer.toneMapping = THREE.ACESFilmicToneMapping;
	renderer.toneMappingExposure = 1.05;
	const scene = new THREE.Scene();
	const camera = new THREE.PerspectiveCamera(30, 1, 0.1, 60);
	camera.position.z = 12;
	scene.environment = new THREE.PMREMGenerator(renderer).fromScene(new RoomEnvironment(), 0.04).texture;
	scene.environmentIntensity = 0.55;
	const key = new THREE.DirectionalLight('#fff4e2', 2.6);
	key.position.set(-4, 6, 7);
	const rim = new THREE.DirectionalLight('#a9c6ff', 1.8);
	rim.position.set(6, 2, -4);

	const swarmCount = innerWidth < 760 ? 70 : 130;
	const { bean, swarm, cherry, twig, bag, printBag } = createModels({ swarmCount, roast: ROAST, red: palette('cherry') });
	const subject = new THREE.Group();
	subject.add(bean, cherry, twig, bag);
	scene.add(key, rim, subject, swarm);
	const seeds = Array.from({ length: swarmCount }, () => ({
		angle: Math.random() * 6.28,
		radius: 2.1 + Math.random() * 4.2,
		height: (Math.random() - 0.5) * 8,
		depth: (Math.random() - 0.5) * 5 - 1,
		size: 0.13 + Math.random() * 0.17,
		turn: Math.random() * 6,
	}));

	/* ---------- ของตกแต่งที่ไม่อยู่ในเนื้อหา ---------- */
	document.body.prepend(canvas);
	const veil = element('div', 'veil', document.body);
	root.style.setProperty('--fog', fogImage());
	hero.append(element('div', 'fog fog-far'), element('div', 'fog fog-low'));
	const frontFog = element('div', 'fog fog-front', hero);
	const footer = $('.end');
	if (footer) element('div', 'fog', footer);
	paintRidges(element('canvas', 'ridges', story));

	const pin = element('div', 'pin');
	const captions = element('div', 'caps');
	captions.removeAttribute('aria-hidden');
	const stages = [...back.querySelectorAll('.stage')];
	captions.append(...stages);
	back.replaceChildren(pin, captions);

	/* ---------- เลือกระดับคั่ว: เปลี่ยนรายการในหน้าเป็นปุ่ม ---------- */
	const list = pick.querySelector('.roasts');
	const roasts = [...pick.querySelectorAll('.roast')].slice(0, LOOKS.length).map((el, i) => {
		const [taste, detail] = [...el.querySelectorAll('p')].map((p) => p.textContent);
		return { name: el.querySelector('h2, h3, h4')?.textContent ?? '', taste: taste ?? '', detail: detail ?? '', look: LOOKS[i] };
	});
	const glows = roasts.map(({ look }) => {
		const glow = element('div', 'glow', pick);
		look.glow.forEach((color, i) => glow.style.setProperty(`--g${i}`, color));
		return glow;
	});
	const detail = document.createElement('output');
	detail.setAttribute('aria-live', 'polite');
	const choices = document.createElement('fieldset');
	choices.setAttribute('aria-label', pick.querySelector('h2')?.textContent ?? '');
	const buttons = roasts.map(({ name, taste }) => {
		const button = element('button', '', choices);
		button.type = 'button';
		button.append(Object.assign(document.createElement('b'), { textContent: name }), Object.assign(document.createElement('span'), { textContent: taste }));
		return button;
	});
	list?.replaceWith(choices, detail);

	let chosen = -1;
	let spin = 0;
	let spinTarget = 0;
	function choose(index) {
		if (index === chosen || !roasts[index]) return;
		const first = chosen < 0;
		const { look, name, detail: text } = roasts[index];
		chosen = index;
		buttons.forEach((button, i) => button.setAttribute('aria-pressed', i === index));
		glows.forEach((glow, i) => glow.classList.toggle('on', i === index));
		detail.textContent = text;
		pick.style.setProperty('--ink', look.ink);
		pick.style.setProperty('--on', look.on);
		if (first || still) {
			printBag(look, name);
		} else {
			spinTarget += Math.PI * 2;
			setTimeout(() => printBag(look, name), 260); // เปลี่ยนฉลากตอนถุงหันข้าง
		}
		wake();
	}
	buttons.forEach((button, i) => button.addEventListener('click', () => choose(i)));

	// รูปเมล็ดบนปุ่ม ถ่ายจากโมเดลเดียวกับในฉาก
	renderer.setPixelRatio(1);
	renderer.setSize(240, 240, false);
	cherry.visible = twig.visible = bag.visible = swarm.visible = false;
	bean.scale.setScalar(1.8);
	bean.rotation.set(0.1, -0.2, 0.5);
	buttons.forEach((button, i) => {
		bean.material.color.set(LOOKS[i].bean);
		renderer.render(scene, camera);
		button.prepend(Object.assign(new Image(), { alt: '', src: canvas.toDataURL() }));
	});

	/* ---------- เส้นทางของถุง ---------- */
	// แต่ละจุด: [ระยะเลื่อน, x, y, ขนาด, หมุน x, หมุน y, หมุน z] โดย x และ y เป็นสัดส่วนของครึ่งจอ
	let path, vh, vw, mobile, pickTop, bagReturn, backTop, backLength;

	function measure() {
		vw = root.clientWidth;
		vh = innerHeight;
		mobile = vw < 760;
		renderer.setPixelRatio(Math.min(devicePixelRatio, mobile ? 1.5 : 1.75));
		renderer.setSize(vw, vh, false);
		camera.aspect = vw / vh;
		camera.updateProjectionMatrix();

		const top = (el) => el.getBoundingClientRect().top + scrollY;
		const storyTop = top(story);
		pickTop = top(pick);
		backTop = top(back);
		backLength = back.offsetHeight - vh;
		const backEnd = backTop + backLength;
		bagReturn = pickTop - vh * 1.05;
		const branchGone = Math.min(backEnd + vh * 0.98, bagReturn - 1);

		path = mobile
			? [
					[0, 0, -0.24, 0.72, 0.08, -0.35, -0.2],
					[storyTop, 0, -0.12, 0.62, 0.05, 3.4, 0.06],
					[storyTop + vh * 1.1, 0, -0.12, 0.62, 0.05, 6.1, 0.04],
					[backTop, 0, 0.26, 0.74, 0, 6.28, 0],
					[backEnd, 0, 0.26, 0.74, 0, 6.28, 0],
					[branchGone, 0, 0.26, 0.74, 0, 6.28, 0],
					[bagReturn, 0, 0.47, 0.62, 0.06, 5.4, 0.1],
					[pickTop, 0, 0.47, 0.62, 0.06, 5.95, 0.08],
					[pickTop + vh * 1.1, 0, 0.47, 0.62, 0.06, 5.6, 0.08],
				]
			: [
					[0, 0.45, -0.01, 1.06, 0.1, -0.38, -0.2],
					[storyTop, 0, 0, 1, 0.05, 3.42, 0.05],
					[storyTop + vh * 1.1, 0, 0, 1, 0.05, 6.1, 0.03],
					[backTop, 0, 0, 1, 0, 6.28, 0],
					[backEnd, 0, 0, 1, 0, 6.28, 0],
					[branchGone, 0, 0, 1, 0, 6.28, 0],
					[bagReturn, -0.44, -0.02, 1.1, 0.05, 5.6, 0.1],
					[pickTop, -0.44, -0.02, 1.1, 0.08, 6.7, -0.1],
					[pickTop + vh * 1.1, -0.44, -0.02, 1.1, 0.08, 7.4, 0],
				];
		wake();
	}

	function poseAt(y) {
		let i = 0;
		while (i < path.length - 2 && y > path[i + 1][0]) i++;
		const t = smooth(path[i][0], path[i + 1][0], y);
		return path[i].slice(1).map((v, j) => mix(v, path[i + 1][j + 1], t));
	}

	const progressAt = (y) => clamp((y - backTop + vh * 0.45) / (backLength + vh * 0.45));

	/* ---------- ช่วงย้อนเวลา: สีพื้นและข้อความตามความคืบหน้า p ---------- */
	const BACKGROUND = [[0, 'deep'], [0.3, 'deep'], [0.38, 'pale'], [0.56, 'pale'], [0.62, '#eef2f5'], [0.76, '#eef2f5'], [0.84, 'leaf'], [1, 'leaf']].map(([p, c]) => [p, new THREE.Color(c[0] === '#' ? c : palette(c))]);
	const STAGE_RANGE = [[0.035, 0.31], [0.36, 0.55], [0.6, 0.76], [0.82, 1.1]];
	const roastColor = new THREE.Color(ROAST);
	const greenColor = new THREE.Color(GREEN);
	const color = new THREE.Color();

	function paintStages(p) {
		let i = 0;
		while (i < BACKGROUND.length - 2 && p > BACKGROUND[i + 1][0]) i++;
		color.copy(BACKGROUND[i][1]).lerp(BACKGROUND[i + 1][1], smooth(BACKGROUND[i][0], BACKGROUND[i + 1][0], p));
		const light = p > 0.345 && p < 0.8;
		back.style.setProperty('--bg', `#${color.getHexString()}`);
		back.style.setProperty('--glow', light ? '55%' : `${smooth(0.08, 0.15, p) * 20}%`);
		back.style.setProperty('--fg', light ? palette('deep') : '#fff');
		stages.forEach((stage, j) => {
			const [from, to] = STAGE_RANGE[j] ?? [2, 3];
			const opacity = smooth(from - 0.03, from + 0.025, p) * (1 - smooth(to - 0.025, to + 0.02, p));
			stage.style.opacity = opacity;
			stage.style.visibility = opacity > 0.01 ? 'visible' : 'hidden';
			stage.style.transform = `translateY(${still ? 0 : (smooth(from - 0.03, to, p) - 0.5) * -9}vh)`;
		});
	}

	const matrix = new THREE.Matrix4();
	const quaternion = new THREE.Quaternion();
	const euler = new THREE.Euler();
	const position = new THREE.Vector3();
	const size = new THREE.Vector3();

	function moveSwarm(p, t, amount, halfWidth) {
		swarm.material.color.copy(roastColor).lerp(greenColor, smooth(0.31, 0.4, p));
		const spread = mix(0.1, 1, smooth(0.02, 0.13, p));
		seeds.forEach((s, i) => {
			const angle = s.angle + p * 5 + t * 0.05;
			const radius = s.radius * spread * (mobile ? 0.55 : 1);
			const fall = ((((s.height - p * 26 - 4) % 10) + 10) % 10) - 5;
			position.set(Math.cos(angle) * radius, fall * spread, s.depth * spread + Math.sin(angle) * 1.6);
			// เว้นที่ให้ข้อความ ไม่ให้เมล็ดลอยทับ
			const clear = mobile
				? smooth(-1.3, -0.7, position.y)
				: Math.max(smooth(1.2, 1.8, Math.abs(position.y)), 1 - smooth(0.3, 0.45, (position.x * (p < 0.34 ? -1 : 1)) / halfWidth));
			euler.set(s.turn + p * 14 + t * 0.2, s.turn * 2 + p * 10, s.turn);
			matrix.compose(position, quaternion.setFromEuler(euler), size.setScalar(s.size * amount * clear * (mobile ? 0.8 : 1) + 1e-5));
			swarm.setMatrixAt(i, matrix);
		});
		swarm.instanceMatrix.needsUpdate = true;
	}

	/* ---------- วาดทีละเฟรม ---------- */
	const pose = [0, 0, 0, 0, 0, 0];
	const startTime = performance.now();
	let progress = 0;
	let first = true;
	let request = 0;
	let quietFrames = 0;
	let lastTime = startTime;

	function frame(now) {
		request = 0;
		const y = scrollY;
		const dt = Math.min(0.4, (now - lastTime) / 1000);
		lastTime = now;
		const t = still ? 0 : (now - startTime) / 1000;
		// หน่วงตามเวลาจริง จอ 60 และ 120 เฮิรตซ์จึงนุ่มเท่ากัน
		const follow = (rate) => (still ? 1 : 1 - Math.exp(-dt * rate));
		const target = poseAt(y);
		const progressTarget = progressAt(y);

		if (first) {
			target.forEach((v, i) => (pose[i] = v));
			progress = progressTarget;
			if (!still && y < vh * 0.5 && !window.mokkramSwitch) {
				pose[1] = -2.4; // ถุงลอยขึ้นมาตอนเปิดหน้า
				pose[4] -= 3;
			}
			first = false;
		}
		let movement = Math.abs(progressTarget - progress) * 4 + Math.abs(spinTarget - spin);
		target.forEach((v, i) => {
			movement += Math.abs(v - pose[i]);
			pose[i] += (v - pose[i]) * follow(7);
		});
		progress += (progressTarget - progress) * follow(7);
		spin += (spinTarget - spin) * follow(5.5);

		const p = progress;
		const backEnd = backTop + backLength;
		const after = y >= backEnd;
		const halfHeight = Math.tan(Math.PI / 12) * 12;
		const halfWidth = halfHeight * camera.aspect;

		if (y < vh) frontFog.style.setProperty('--front', 1 - smooth(0, 0.35, y / vh));
		paintStages(p);

		const [x, up, scale, rx, ry, rz] = pose;
		subject.position.set(x * halfWidth, up * halfHeight + Math.sin(t * 0.9) * 0.05, 0);
		subject.scale.setScalar(scale * Math.min(1, halfWidth / (mobile ? 1.65 : 4.2))); // จอแคบ เช่นแท็บเล็ตแนวตั้ง ย่อไม่ให้บังข้อความ
		if (!mobile && y < backEnd + vh) subject.position.x -= smooth(0.78, 0.9, p) * halfWidth * 0.2;

		const bagSize = p < 0.5 ? 1 - smooth(0, 0.07, p) : Number(y > bagReturn);
		bag.visible = bagSize > 0.001;
		bag.scale.setScalar(Math.max(bagSize, 0.0001));
		bag.rotation.set(rx, ry + spin + (p < 0.5 ? p * 8 : 0), rz);

		const beanSize = smooth(0.02, 0.09, p) * (1 - smooth(0.57, 0.63, p));
		const raw = smooth(0.33, 0.41, p);
		bean.visible = beanSize > 0.001;
		bean.scale.setScalar(Math.max(beanSize * 1.42, 0.0001));
		bean.rotation.set(0.2 + Math.sin(p * 9) * 0.2, -0.4 + (p - 0.2) * 24.2, 0.5 - p * 0.9);
		bean.material.color.copy(roastColor).lerp(greenColor, raw);
		bean.material.clearcoat = mix(0.4, 0.05, raw);

		const cherrySize = smooth(0.56, 0.64, p);
		const branch = smooth(0.78, 0.88, p);
		cherry.visible = cherrySize > 0.001;
		cherry.scale.setScalar(Math.max(cherrySize * mix(1.4, 0.92, branch), 0.0001));
		cherry.rotation.set(-0.5 + p * 1.4, p * 9, 0.35);
		twig.visible = branch > 0.001;
		twig.scale.setScalar(Math.max(branch * 0.92, 0.0001));
		twig.rotation.set(0.05, mix(-1.1, 0.12, branch) + Math.sin(t * 0.5) * 0.04, mix(0.5, -0.08, branch));

		// พ้นช่วงที่ตรึงไว้แล้ว ให้ของเลื่อนติดไปกับหน้าทันที ถ้าหน่วงตรงนี้จะโดนส่วนถัดไปทับตอนเลื่อนแรง
		subject.visible = true;
		swarm.position.y = 0;
		if (after && bagSize === 0) {
			const gone = (y - backEnd) / vh;
			subject.position.y += gone * halfHeight * 2;
			swarm.position.y = gone * halfHeight * 2;
			subject.visible = gone < 1;
			if (!subject.visible) target.forEach((v, i) => (pose[i] = v));
		} else if (after) {
			subject.position.y += ((y - pickTop) / vh) * halfHeight * 2;
			cherry.visible = twig.visible = bean.visible = false;
		}

		const swarmAmount = smooth(0.02, 0.1, p) * (1 - smooth(0.36, 0.5, p));
		swarm.visible = swarmAmount > 0.001 && y > backTop - vh * 0.5 && y < backEnd + vh * 1.1 && !(after && bagSize > 0);
		if (swarm.visible) moveSwarm(p, t, swarmAmount, halfWidth);

		const seen = y < path.at(-1)[0];
		canvas.style.visibility = seen ? 'visible' : 'hidden';
		if (seen) renderer.render(scene, camera);
		window.mokkramSwitch?.ready(); // เพิ่งสลับภาษามา บอกว่าฉากพร้อมแล้ว

		// หยุดวาดเมื่อไม่มีอะไรขยับ จะได้ไม่กินแบต
		quietFrames = movement < 0.002 ? quietFrames + 1 : 0;
		if ((seen && !still) || quietFrames < 3) request = requestAnimationFrame(frame);
	}

	function wake() {
		quietFrames = 0;
		request ||= requestAnimationFrame(frame);
	}

	measure();
	choose(roasts[window.mokkramSwitch?.roast] ? window.mokkramSwitch.roast : Math.min(1, roasts.length - 1));
	setupTravel({
		veil,
		still,
		jump(y) {
			poseAt(y).forEach((v, i) => (pose[i] = v));
			progress = progressAt(y);
			wake();
		},
	});
	addEventListener('resize', measure);
	addEventListener('scroll', wake, { passive: true });
	addEventListener('load', () => {
		measure();
		document.querySelectorAll('main img, .end img').forEach((image) => image.decode?.().catch(() => {})); // ภาพใหญ่จะได้ไม่สะดุดตอนเลื่อนถึง
	});

	// เปิดหน้าด้วยลิงก์แบบ /#visit ต้องหาตำแหน่งใหม่ เพราะความสูงเพิ่งเปลี่ยน
	const linked = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
	if (linked && scrollY === 0) linked.scrollIntoView();
}

const sections = ['.hero', '.story', '.back', '.pick'].map((selector) => $(`main ${selector}`));
window.mokkramScene = true;
try {
	// เจ้าของเว็บลบส่วนใดส่วนหนึ่งออกได้ หน้าจะแสดงแบบอ่านปกติแทนฉาก 3 มิติ
	if (sections.includes(null)) throw new Error('มีส่วนของฉากไม่ครบ');
	await Promise.race([
		Promise.all(['700 80px Srisakdi', '400 40px Anuphan', '600 40px Anuphan'].map((font) => document.fonts.load(font, 'หมอก'))),
		new Promise((resolve) => setTimeout(resolve, 3000)),
	]);
	start(...sections);
} catch (error) {
	root.classList.remove('scene');
	window.mokkramSwitch?.ready();
	console.warn('แสดงหน้าแบบไม่มีฉาก 3 มิติ:', error.message);
}

import { naira } from "./naira"

const clamp = (value, min = 0, max = 1) => Math.min(max, Math.max(min, value))

/**
 * Market day in Umuahia: a top-down scene the visitor can poke at. Tapping a
 * stall calls customers over, tapping the ground adds one, and every sale
 * goes to `showProfit` as formatted naira, eased towards the running total.
 */
export default function openMarket(canvas, openingProfit, showProfit) {
	const ctx = canvas.getContext("2d")
	const TAU = Math.PI * 2
	const UMBRELLAS = [
		["#e4572e", "#fff3e0"],
		["#17a05d", "#fff3e0"],
		["#2f6fde", "#ffd23f"],
		["#ffb400", "#fff3e0"],
		["#d7263d", "#ffd23f"],
		["#7b2cbf", "#ffe5ec"],
		["#0fa3b1", "#fff3e0"],
	]
	const CLOTHS = [
		"#e63946",
		"#f4a261",
		"#2a9d8f",
		"#264653",
		"#e9c46a",
		"#7b2cbf",
		"#ff7f51",
		"#1d4ed8",
		"#f72585",
		"#fdfcf7",
		"#1b1b1b",
	]
	const SKINS = ["#3b2417", "#4a2c1a", "#5c3a21", "#6f4526"]
	const GOODS = ["#d62828", "#f77f00", "#fcbf49", "#2d6a4f", "#8d6e4a", "#f1e3c0"]
	const BASINS = ["#2f6fde", "#c3c7cb", "#d7263d", "#17a05d"]
	const PRICES = [200, 300, 500, 700, 1000, 1500]
	const SHADOW = "rgba(70, 25, 5,"
	const WIND = [15, -11]
	// Most shoppers only look; one called over by a trader always buys.
	const BUY_CHANCE = 0.3
	// Seeded, so the market is laid out the same way on every visit.
	let seed = 7
	const random = () => {
		seed |= 0
		seed = (seed + 0x6d2b79f5) | 0
		let t = Math.imul(seed ^ (seed >>> 15), 1 | seed)
		t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t
		return ((t ^ (t >>> 14)) >>> 0) / 4294967296
	}
	const between = (min, max) => min + random() * (max - min)
	const pick = (list) => list[Math.floor(random() * list.length)]

	let W, H, roadY, ground, stalls, palms, people, chickens, keke, grill, flock, floats, puffs, rings
	let profit = openingProfit
	let shownProfit = openingProfit
	let running = false
	let last = 0
	let hovered = null
	let smokeClock = 0

	function softSpot(g, x, y, radius, color, alpha) {
		const gradient = g.createRadialGradient(x, y, radius * 0.2, x, y, radius)
		gradient.addColorStop(0, `${color} ${alpha})`)
		gradient.addColorStop(1, `${color} 0)`)
		g.fillStyle = gradient
		g.beginPath()
		g.arc(x, y, radius, 0, TAU)
		g.fill()
	}

	// The earth, paths, road and grass are painted once per layout onto their own canvas, so a frame only has to copy it.
	function paintGround() {
		ground = document.createElement("canvas")
		ground.width = W
		ground.height = H
		const g = ground.getContext("2d")
		g.fillStyle = "#d9a077"
		g.fillRect(0, 0, W, H)
		for (let i = 0; i < 170; i++)
			softSpot(
				g,
				between(0, W),
				between(0, H),
				between(30, 130),
				random() < 0.5 ? "rgba(255, 226, 180," : "rgba(140, 62, 28,",
				between(0.05, 0.13),
			)

		g.lineCap = "round"
		for (const stall of stalls)
			softSpot(g, stall.x, stall.y + stall.r + 18, stall.r * 1.5, "rgba(244, 214, 170,", 0.5)
		for (let pass = 0; pass < 3; pass++) {
			g.strokeStyle = `rgba(246, 218, 176, ${0.16 + pass * 0.07})`
			g.lineWidth = 46 - pass * 14
			for (const y of new Set(stalls.map((stall) => stall.row))) {
				g.beginPath()
				g.moveTo(-20, y + 62)
				for (let x = 0; x <= W + 60; x += 60) g.lineTo(x, y + 62 + Math.sin(x * 0.013 + y) * 9)
				g.stroke()
			}
		}

		g.fillStyle = "#5f5852"
		g.fillRect(0, roadY - 36, W, 72)
		for (let x = 0; x < W; x += 5) {
			g.fillStyle = `rgba(217, 160, 119, ${between(0.5, 0.95)})`
			g.fillRect(x, roadY - 38 - between(0, 5), 6, between(4, 9))
			g.fillRect(x, roadY + 31 - between(0, 4), 6, between(5, 11))
		}
		g.strokeStyle = "rgba(255, 240, 210, .6)"
		g.lineWidth = 3
		g.setLineDash([20, 22])
		g.lineCap = "butt"
		g.beginPath()
		g.moveTo(0, roadY)
		g.lineTo(W, roadY)
		g.stroke()
		g.setLineDash([])

		g.lineCap = "round"
		for (let i = 0; i < 46; i++) {
			const x = between(0, W)
			const y = random() < 0.6 ? between(0, 46) : between(roadY + 44, H)
			for (let blade = 0; blade < 6; blade++) {
				g.strokeStyle = pick(["#3f8f3a", "#2f7a33", "#5aa646"])
				g.lineWidth = between(1.2, 2.4)
				g.beginPath()
				g.moveTo(x + between(-7, 7), y)
				g.lineTo(x + between(-12, 12), y - between(5, 13))
				g.stroke()
			}
		}
		for (let i = 0; i < 380; i++) {
			g.fillStyle = random() < 0.5 ? "rgba(90, 40, 20, .22)" : "rgba(255, 235, 200, .3)"
			g.beginPath()
			g.arc(between(0, W), between(0, H), between(0.6, 2), 0, TAU)
			g.fill()
		}
		// Film grain, so the flat fills read as dust rather than vector art.
		const image = g.getImageData(0, 0, W, H)
		for (let i = 0; i < image.data.length; i += 4) {
			const grain = (Math.random() - 0.5) * 26
			image.data[i] += grain
			image.data[i + 1] += grain
			image.data[i + 2] += grain
		}
		g.putImageData(image, 0, 0)
	}

	function newPerson(x, y) {
		const barrow = random() < 0.12
		return {
			x,
			y,
			dir: between(0, TAU),
			speed: between(24, 40),
			cloth: pick(CLOTHS),
			skin: pick(SKINS),
			barrow,
			load: !barrow && random() < 0.35 ? pick(UMBRELLAS)[0] : null,
			loadFill: pick(GOODS),
			step: between(0, TAU),
			state: "walk",
			timer: 0,
			stall: null,
			tx: x,
			ty: y,
			pop: 0,
		}
	}

	function edgePoint() {
		const side = Math.floor(random() * 3)
		if (side === 0) return [-24, between(60, roadY - 70)]
		if (side === 1) return [W + 24, between(60, roadY - 70)]
		return [between(40, W - 40), -24]
	}

	function sendToStall(person, stall, hurry) {
		person.stall = stall
		person.state = "walk"
		person.tx = stall.x + between(-stall.r * 0.6, stall.r * 0.6)
		person.ty = stall.y + stall.r + between(14, 26)
		person.called = hurry
		if (hurry) person.speed = 78
	}

	function decide(person) {
		if (random() < 0.24) {
			const [x, y] = edgePoint()
			person.tx = x
			person.ty = y
			person.state = "leave"
			person.stall = null
		} else {
			sendToStall(person, pick(stalls), false)
		}
	}

	// Lays the market out for the canvas's width: wide and short on a desktop, tall and narrow on a phone.
	function build() {
		seed = 7
		const narrow = canvas.clientWidth < 620
		W = narrow ? 640 : 1000
		H = narrow ? 800 : 600
		roadY = H - 66
		stalls = []
		for (let y = 112; y <= roadY - 124; y += 150) {
			for (let x = 105; x <= W - 80; x += 164) {
				if (random() < 0.16) continue
				const side = random() < 0.5 ? -1 : 1
				stalls.push({
					x: x + between(-22, 22),
					y: y + between(-16, 16),
					row: y,
					r: between(31, 41),
					colors: pick(UMBRELLAS),
					rot: between(0, TAU),
					phase: between(0, TAU),
					bounce: 0,
					hover: 0,
					goods: [pick(GOODS), pick(GOODS)],
					trader: { side, cloth: pick(CLOTHS), skin: pick(SKINS) },
					basins: Array.from({ length: random() < 0.6 ? 2 : 1 }, () => ({
						rim: pick(BASINS),
						fill: pick(GOODS),
					})),
				})
			}
		}
		const cook = stalls[Math.floor(stalls.length / 2)]
		grill = { x: cook.x - cook.trader.side * (cook.r + 22), y: cook.y - 8 }
		palms = [
			[46, 44],
			[W - 54, 58],
			[W * 0.5 + 30, 188],
			[52, roadY - 92],
			[W - 44, roadY - 108],
		].map(([x, y]) => ({
			x,
			y,
			size: between(46, 62),
			phase: between(0, TAU),
			fronds: Array.from({ length: 11 }, (_, i) => ({
				angle: (i / 11) * TAU + between(-0.15, 0.15),
				length: between(0.78, 1.08),
				shade: pick(["#2f7d32", "#3f9b3f", "#256d27", "#4caf50"]),
			})),
		}))
		people = Array.from({ length: narrow ? 12 : 20 }, () => {
			const person = newPerson(between(40, W - 40), between(60, roadY - 60))
			person.pop = 1
			decide(person)
			return person
		})
		chickens = Array.from({ length: narrow ? 4 : 6 }, () => ({
			x: between(60, W - 60),
			y: between(70, roadY - 70),
			dir: between(0, TAU),
			state: "peck",
			timer: between(0.5, 3),
			color: pick(["#fdfaf2", "#c98b4a", "#6b3f1d", "#f0e2c0"]),
		}))
		keke = { x: -80, dir: 1, wait: 2, beep: 0 }
		flock = { wait: 5, birds: [] }
		floats = []
		puffs = []
		rings = []
		paintGround()
		const scale = Math.min(devicePixelRatio || 1, 2)
		canvas.style.aspectRatio = `${W} / ${H}`
		canvas.width = Math.round(canvas.clientWidth * scale)
		canvas.height = Math.round(((canvas.clientWidth * H) / W) * scale)
	}

	function sale(stall) {
		const amount = pick(PRICES)
		profit += amount
		stall.bounce = 1
		floats.push({ x: stall.x, y: stall.y - stall.r * 0.4, text: naira(amount), life: 3, color: "#0b5a35" })
	}

	function update(dt) {
		for (const person of people) {
			person.pop = Math.min(1, person.pop + dt * 4)
			if (person.state === "buy") {
				person.timer -= dt
				if (person.timer <= 0) {
					if (person.called || random() < BUY_CHANCE) sale(person.stall)
					person.speed = between(24, 40)
					decide(person)
				}
				continue
			}
			let dx = person.tx - person.x
			let dy = person.ty - person.y
			const distance = Math.hypot(dx, dy)
			if (distance < 5) {
				if (person.state === "leave") {
					Object.assign(person, newPerson(...edgePoint()))
					decide(person)
				} else if (person.stall) {
					person.state = "buy"
					person.timer = between(2.5, 6)
					person.dir = -Math.PI / 2
				} else {
					decide(person)
				}
				continue
			}
			dx /= distance
			dy /= distance
			// Shoppers lean away from anyone within arm's reach, so a crowd flows instead of stacking.
			for (const other of people) {
				if (other === person) continue
				const ox = person.x - other.x
				const oy = person.y - other.y
				const gap = Math.hypot(ox, oy)
				if (gap > 0 && gap < 20) {
					dx += (ox / gap) * (20 - gap) * 0.08
					dy += (oy / gap) * (20 - gap) * 0.08
				}
			}
			person.x += dx * person.speed * dt
			person.y += dy * person.speed * dt
			let turn = Math.atan2(dy, dx) - person.dir
			turn = Math.atan2(Math.sin(turn), Math.cos(turn))
			person.dir += turn * Math.min(1, dt * 8)
			person.step += person.speed * dt * 0.28
		}
		for (const chicken of chickens) {
			chicken.timer -= dt
			if (chicken.state !== "peck") {
				const speed = chicken.state === "flee" ? 120 : 16
				chicken.x = clamp(chicken.x + Math.cos(chicken.dir) * speed * dt, 20, W - 20)
				chicken.y = clamp(chicken.y + Math.sin(chicken.dir) * speed * dt, 30, roadY - 56)
			}
			if (chicken.timer <= 0) {
				chicken.state = chicken.state === "peck" ? "walk" : "peck"
				chicken.timer = between(0.6, 2.6)
				if (chicken.state === "walk") chicken.dir += between(-1.6, 1.6)
			}
		}
		for (const stall of stalls) {
			stall.bounce = Math.max(0, stall.bounce - dt * 2.4)
			stall.hover += ((stall === hovered ? 1 : 0) - stall.hover) * Math.min(1, dt * 12)
		}

		if (keke.wait > 0) {
			keke.wait -= dt
			if (keke.wait <= 0) {
				keke.dir = random() < 0.5 ? 1 : -1
				keke.x = keke.dir > 0 ? -70 : W + 70
			}
		} else {
			keke.x += keke.dir * 96 * dt
			if (keke.x < -90 || keke.x > W + 90) keke.wait = between(3, 8)
		}
		keke.beep = Math.max(0, keke.beep - dt)
		if (flock.birds.length) {
			for (const bird of flock.birds) {
				bird.x += flock.vx * dt
				bird.y += flock.vy * dt
			}
			if (flock.birds.every((bird) => bird.x < -160 || bird.x > W + 160)) {
				flock.birds = []
				flock.wait = between(9, 18)
			}
		} else if ((flock.wait -= dt) <= 0) {
			const direction = random() < 0.5 ? 1 : -1
			const startY = between(40, H * 0.5)
			flock.vx = direction * between(150, 190)
			flock.vy = between(26, 60)
			flock.birds = Array.from({ length: 3 + Math.floor(random() * 3) }, (_, i) => ({
				x: (direction > 0 ? -60 : W + 60) - direction * i * 24,
				y: startY + (i % 2 ? 1 : -1) * Math.ceil(i / 2) * 20,
				phase: between(0, TAU),
			}))
		}

		smokeClock -= dt
		if (smokeClock <= 0) {
			smokeClock = 0.22
			puffs.push({ x: grill.x + between(-4, 4), y: grill.y, r: 4, life: 1 })
		}
		for (const puff of puffs) {
			puff.life -= dt / 3.2
			puff.x += WIND[0] * dt
			puff.y += WIND[1] * dt
			puff.r += 6.5 * dt
		}
		puffs = puffs.filter((puff) => puff.life > 0)

		for (const float of floats) {
			float.life -= dt
			float.y -= 12 * dt
		}
		floats = floats.filter((float) => float.life > 0)
		for (const ring of rings) ring.life -= dt
		rings = rings.filter((ring) => ring.life > 0)

		if (Math.abs(profit - shownProfit) > 0.5) {
			shownProfit += (profit - shownProfit) * Math.min(1, dt * 2)
			showProfit(naira(shownProfit))
		}
	}

	function ellipse(x, y, rx, ry, fill) {
		ctx.fillStyle = fill
		ctx.beginPath()
		ctx.ellipse(x, y, rx, ry, 0, 0, TAU)
		ctx.fill()
	}

	function drawPerson(person) {
		ctx.save()
		ctx.translate(person.x, person.y)
		ctx.scale(1.3 * person.pop, 1.3 * person.pop)
		ellipse(4, 6, 8, 6, `${SHADOW} .22)`)
		ctx.rotate(person.dir)
		if (person.barrow) {
			ctx.strokeStyle = "#5a3d22"
			ctx.lineWidth = 1.4
			ctx.beginPath()
			ctx.moveTo(3, -5)
			ctx.lineTo(11, -5)
			ctx.moveTo(3, 5)
			ctx.lineTo(11, 5)
			ctx.stroke()
			ctx.fillStyle = "#1b1b1b"
			ctx.fillRect(22, -1.6, 5, 3.2)
			ctx.fillStyle = "#2e7d4f"
			ctx.beginPath()
			ctx.roundRect(9, -6.5, 14, 13, 3)
			ctx.fill()
			for (let i = 0; i < 4; i++)
				ellipse(13 + (i % 2) * 6, -2.6 + Math.floor(i / 2) * 5.4, 2.5, 2.5, person.loadFill)
			ellipse(4.5, -5, 2.3, 2.3, person.skin)
			ellipse(4.5, 5, 2.3, 2.3, person.skin)
		} else {
			const swing = person.state === "walk" || person.state === "leave" ? Math.sin(person.step) * 2.6 : 0
			ellipse(swing, -7.6, 2.3, 2.3, person.skin)
			ellipse(-swing, 7.6, 2.3, 2.3, person.skin)
		}
		ellipse(0, 0, 4.4, 7.6, person.cloth)
		ellipse(0.8, 0, 3.9, 3.9, person.skin)
		if (person.load) {
			ellipse(0.8, 0, 6.6, 6.6, person.load)
			ellipse(0.8, 0, 4.8, 4.8, person.loadFill)
		}
		ctx.restore()
	}

	function drawChicken(chicken, time) {
		ctx.save()
		ctx.translate(chicken.x, chicken.y)
		ellipse(2, 3, 6, 4, `${SHADOW} .2)`)
		ctx.rotate(chicken.dir)
		const peck = chicken.state === "peck" ? Math.max(0, Math.sin(time * 9 + chicken.x)) * 2 : 0
		ellipse(-1, 0, 6, 4.4, chicken.color)
		ellipse(-6, 0, 2.6, 2, chicken.color)
		ellipse(5 + peck, 0, 2.5, 2.5, chicken.color)
		ellipse(5 + peck, 0, 1, 1, "#d62828")
		ctx.fillStyle = "#f77f00"
		ctx.beginPath()
		ctx.moveTo(7 + peck, -1.2)
		ctx.lineTo(10 + peck, 0)
		ctx.lineTo(7 + peck, 1.2)
		ctx.fill()
		ctx.restore()
	}

	function drawKeke() {
		if (keke.wait > 0) return
		ctx.save()
		ctx.translate(keke.x, roadY + keke.dir * 15)
		ellipse(6, 8, 30, 14, `${SHADOW} .28)`)
		ctx.scale(keke.dir, 1)
		ctx.fillStyle = "#1b1b1b"
		ctx.fillRect(-24, -16, 9, 5)
		ctx.fillRect(-24, 11, 9, 5)
		ctx.fillRect(20, -2.5, 8, 5)
		ctx.fillStyle = "#f6c21c"
		ctx.beginPath()
		ctx.roundRect(-26, -13, 50, 26, 8)
		ctx.fill()
		ctx.fillStyle = "#1c1c1c"
		ctx.beginPath()
		ctx.roundRect(-18, -11, 30, 22, 5)
		ctx.fill()
		ctx.fillStyle = "#bfe3ff"
		ctx.beginPath()
		ctx.roundRect(13, -9, 5, 18, 2)
		ctx.fill()
		ctx.fillStyle = "#0c7a43"
		ctx.fillRect(-26, -2, 8, 4)
		ctx.restore()
	}

	function drawStallBase(stall) {
		softSpot(ctx, stall.x + 13 + stall.hover * 3, stall.y + 17 + stall.hover * 4, stall.r * 1.2, SHADOW, 0.34)
		const width = stall.r * 1.5
		const depth = stall.r * 0.62
		const left = stall.x - width / 2
		const top = stall.y + stall.r * 0.28
		ctx.fillStyle = "#8b5a33"
		ctx.beginPath()
		ctx.roundRect(left, top, width, depth, 3)
		ctx.fill()
		ctx.fillStyle = "#a06a3d"
		ctx.fillRect(left + 2, top + 2, width - 4, 3)
		for (let i = 0; i < 12; i++)
			ellipse(
				left + 7 + ((i % 6) * (width - 14)) / 5,
				top + depth - 8 - Math.floor(i / 6) * 8,
				3.6,
				3.6,
				stall.goods[Math.floor(i / 6)],
			)

		stall.basins.forEach((basin, index) => {
			const x = stall.x - stall.trader.side * (stall.r * 0.98 + index * 20)
			const y = stall.y + stall.r * 0.86 + index * 5
			ellipse(x + 3, y + 4, 10, 9, `${SHADOW} .22)`)
			ellipse(x, y, 9.5, 9.5, basin.rim)
			ellipse(x, y, 7.4, 7.4, basin.fill)
			for (let i = 0; i < 5; i++)
				ellipse(
					x + Math.cos(i * 1.26) * 3.6,
					y + Math.sin(i * 1.26) * 3.6,
					2.1,
					2.1,
					"rgba(255, 255, 255, .22)",
				)
		})
		drawPerson({
			x: stall.x + stall.trader.side * stall.r * 1.02,
			y: stall.y + stall.r * 0.6,
			dir: Math.PI / 2,
			pop: 1,
			state: "sit",
			cloth: stall.trader.cloth,
			skin: stall.trader.skin,
		})
	}

	function drawGrill(time) {
		ellipse(grill.x + 4, grill.y + 6, 15, 10, `${SHADOW} .25)`)
		ctx.fillStyle = "#2a2623"
		ctx.beginPath()
		ctx.roundRect(grill.x - 13, grill.y - 8, 26, 16, 3)
		ctx.fill()
		for (let i = 0; i < 3; i++) {
			ellipse(
				grill.x - 7 + i * 7,
				grill.y + 3,
				2.2,
				2.2,
				`rgba(255, ${90 + Math.sin(time * 6 + i) * 50}, 20, .95)`,
			)
			ellipse(grill.x - 7 + i * 7, grill.y - 3, 2.4, 5, "#f4c542")
		}
	}

	function drawUmbrella(stall, time) {
		ctx.save()
		ctx.translate(stall.x - stall.hover * 2, stall.y - stall.hover * 3)
		const size = 1 + Math.sin(stall.bounce * Math.PI) * 0.16 + stall.hover * 0.07
		ctx.scale(size, size)
		ctx.rotate(stall.rot + Math.sin(time * 0.8 + stall.phase) * 0.035)
		for (let i = 0; i < 8; i++) {
			ctx.fillStyle = stall.colors[i % 2]
			ctx.beginPath()
			ctx.moveTo(0, 0)
			ctx.arc(0, 0, stall.r, (i * TAU) / 8, ((i + 1) * TAU) / 8 + 0.01)
			ctx.fill()
		}
		ctx.strokeStyle = "rgba(0, 0, 0, .12)"
		ctx.lineWidth = 1
		for (let i = 0; i < 8; i++) {
			ctx.beginPath()
			ctx.moveTo(0, 0)
			ctx.lineTo(Math.cos((i * TAU) / 8) * stall.r, Math.sin((i * TAU) / 8) * stall.r)
			ctx.stroke()
		}
		const shade = ctx.createRadialGradient(-stall.r * 0.3, -stall.r * 0.35, 2, 0, 0, stall.r)
		shade.addColorStop(0, "rgba(255, 255, 255, .3)")
		shade.addColorStop(0.6, "rgba(255, 255, 255, 0)")
		shade.addColorStop(1, "rgba(0, 0, 0, .2)")
		ctx.fillStyle = shade
		ctx.beginPath()
		ctx.arc(0, 0, stall.r, 0, TAU)
		ctx.fill()
		ellipse(0, 0, 3.2, 3.2, "#3a2a1c")
		ctx.restore()
	}

	function drawPalm(palm, time, shadow) {
		ctx.save()
		ctx.translate(palm.x + (shadow ? 16 : 0), palm.y + (shadow ? 22 : 0))
		for (const frond of palm.fronds) {
			ctx.save()
			ctx.rotate(frond.angle + Math.sin(time * 0.9 + palm.phase + frond.angle * 3) * 0.05)
			const length = palm.size * frond.length
			ctx.fillStyle = shadow ? `${SHADOW} .2)` : frond.shade
			ctx.beginPath()
			ctx.moveTo(0, 0)
			ctx.quadraticCurveTo(length * 0.5, -9, length, 0)
			ctx.quadraticCurveTo(length * 0.5, 9, 0, 0)
			ctx.fill()
			if (!shadow) {
				ctx.strokeStyle = "rgba(20, 60, 20, .45)"
				ctx.lineWidth = 1
				ctx.beginPath()
				ctx.moveTo(2, 0)
				ctx.lineTo(length * 0.94, 0)
				ctx.stroke()
			}
			ctx.restore()
		}
		if (!shadow) ellipse(0, 0, 5, 5, "#5a3d22")
		ctx.restore()
	}

	function drawBird(bird, time, shadow) {
		ctx.save()
		ctx.translate(bird.x + (shadow ? 46 : 0), bird.y + (shadow ? 64 : 0))
		ctx.rotate(Math.atan2(flock.vy, flock.vx))
		const span = 8 + Math.sin(time * 13 + bird.phase) * 4.5
		ctx.strokeStyle = shadow ? `${SHADOW} .16)` : "#2b2622"
		ctx.lineWidth = shadow ? 3 : 2.2
		ctx.lineCap = "round"
		ctx.lineJoin = "round"
		ctx.beginPath()
		ctx.moveTo(-4, -span)
		ctx.lineTo(2, 0)
		ctx.lineTo(-4, span)
		ctx.stroke()
		if (!shadow) ellipse(1, 0, 4.5, 1.8, "#2b2622")
		ctx.restore()
	}

	// Back to front: ground, shadows, things on the ground, then the umbrellas, smoke, palms and birds that sit above them.
	function draw(time) {
		ctx.setTransform(canvas.width / W, 0, 0, canvas.width / W, 0, 0)
		ctx.drawImage(ground, 0, 0)
		for (const ring of rings) {
			const age = 1 - ring.life / 0.6
			ctx.strokeStyle = `rgba(255, 246, 228, ${(1 - age) * 0.7})`
			ctx.lineWidth = 3
			ctx.beginPath()
			ctx.arc(ring.x, ring.y, 5 + age * 30, 0, TAU)
			ctx.stroke()
		}
		for (const palm of palms) drawPalm(palm, time, true)
		for (const bird of flock.birds) drawBird(bird, time, true)
		drawGrill(time)
		for (const stall of stalls) drawStallBase(stall)
		for (const chicken of chickens) drawChicken(chicken, time)
		for (const person of [...people].sort((a, b) => a.y - b.y)) drawPerson(person)
		drawKeke()
		for (const stall of stalls) drawUmbrella(stall, time)
		for (const puff of puffs) softSpot(ctx, puff.x, puff.y, puff.r, "rgba(255, 255, 255,", puff.life * 0.3)
		for (const palm of palms) drawPalm(palm, time, false)
		for (const bird of flock.birds) drawBird(bird, time, false)

		ctx.font = '700 17px "Geist Variable", system-ui, sans-serif'
		ctx.textAlign = "center"
		ctx.lineJoin = "round"
		for (const float of floats) {
			ctx.globalAlpha = clamp(float.life / 0.8)
			ctx.strokeStyle = "rgba(255, 249, 236, .95)"
			ctx.lineWidth = 5
			ctx.strokeText(float.text, float.x, float.y)
			ctx.fillStyle = float.color
			ctx.fillText(float.text, float.x, float.y)
		}
		ctx.globalAlpha = 1
		if (keke.beep > 0) {
			ctx.font = '600 22px "Caveat Variable", cursive'
			ctx.fillStyle = "#17140f"
			ctx.fillText("beep beep!", clamp(keke.x, 70, W - 70), roadY - 44)
		}
	}

	function frame(now) {
		if (!running) return
		const dt = Math.min(0.05, (now - last) / 1000)
		last = now
		update(dt)
		draw(now / 1000)
		requestAnimationFrame(frame)
	}

	const toWorld = (event) => {
		const box = canvas.getBoundingClientRect()
		return [((event.clientX - box.left) / box.width) * W, ((event.clientY - box.top) / box.height) * H]
	}
	const stallAt = (x, y) => stalls.find((stall) => Math.hypot(x - stall.x, y - stall.y) < stall.r + 6)
	const onKeke = (x, y) => keke.wait <= 0 && Math.abs(x - keke.x) < 36 && Math.abs(y - (roadY + keke.dir * 15)) < 24

	// The keke's horn, the scene's only sound: two short honks, synthesised so the page ships no audio file.
	// The context is built on the first tap because browsers only allow sound after a gesture.
	let audio = null
	function honk() {
		audio ??= new AudioContext()
		audio.resume()
		for (const delay of [0, 0.2]) {
			const at = audio.currentTime + delay
			const volume = audio.createGain()
			volume.gain.setValueAtTime(0, at)
			volume.gain.linearRampToValueAtTime(0.12, at + 0.01)
			volume.gain.setValueAtTime(0.12, at + 0.12)
			volume.gain.exponentialRampToValueAtTime(0.001, at + 0.17)
			volume.connect(audio.destination)
			for (const pitch of [415, 523]) {
				const horn = audio.createOscillator()
				horn.type = "square"
				horn.frequency.value = pitch
				horn.connect(volume)
				horn.start(at)
				horn.stop(at + 0.19)
			}
		}
	}

	canvas.addEventListener("pointermove", (event) => {
		const [x, y] = toWorld(event)
		hovered = stallAt(x, y) || null
		canvas.style.cursor = hovered || onKeke(x, y) ? "pointer" : "default"
	})
	canvas.addEventListener("pointerleave", () => {
		hovered = null
	})
	canvas.addEventListener("pointerdown", (event) => {
		const [x, y] = toWorld(event)
		if (onKeke(x, y)) {
			keke.beep = 1.4
			honk()
			return
		}
		const stall = stallAt(x, y)
		if (stall) {
			stall.bounce = 1
			floats.push({ x: stall.x, y: stall.y - stall.r - 6, text: "Come and buy!", life: 1.3, color: "#17140f" })
			people
				.filter((person) => person.state !== "buy")
				.sort((a, b) => Math.hypot(a.x - stall.x, a.y - stall.y) - Math.hypot(b.x - stall.x, b.y - stall.y))
				.slice(0, 2)
				.forEach((person) => sendToStall(person, stall, true))
			return
		}
		rings.push({ x, y, life: 0.6 })
		for (const chicken of chickens) {
			if (Math.hypot(chicken.x - x, chicken.y - y) < 110) {
				chicken.state = "flee"
				chicken.dir = Math.atan2(chicken.y - y, chicken.x - x)
				chicken.timer = 0.9
			}
		}
		if (y < roadY - 40 && people.length < 36) {
			const person = newPerson(x, y)
			decide(person)
			people.push(person)
		}
	})

	let width = 0
	function resize() {
		if (canvas.clientWidth !== width) {
			width = canvas.clientWidth
			build()
			draw(0)
		}
	}
	addEventListener("resize", resize)
	resize()

	// The loop only runs while the scene is on screen; with reduced motion it stays one still frame.
	if (!matchMedia("(prefers-reduced-motion: reduce)").matches) {
		new IntersectionObserver(([entry]) => {
			const visible = entry.isIntersecting
			if (visible && !running) {
				running = true
				last = performance.now()
				requestAnimationFrame(frame)
			}
			running = visible
		}).observe(canvas)
	}
	// Text on the canvas is drawn in the page's webfonts, so the still frame is redrawn once they have loaded.
	document.fonts.ready.then(() => draw(0))
}

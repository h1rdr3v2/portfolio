import { Livewire, Alpine } from "../../vendor/livewire/livewire/dist/livewire.esm"
import { naira } from "./naira"

const reducedMotion = matchMedia("(prefers-reduced-motion: reduce)").matches

/**
 * One observer for everything that reacts to arriving on screen. Each
 * element's callbacks run once, the first time enough of it is in view, and
 * `onArrival` returns the way to stop waiting if the element leaves the page.
 */
const arrivals = new WeakMap()
const arrivalWatcher = new IntersectionObserver(
	(entries) => {
		for (const entry of entries) {
			if (!entry.isIntersecting) continue
			arrivalWatcher.unobserve(entry.target)
			arrivals.get(entry.target)?.forEach((callback) => callback())
			arrivals.delete(entry.target)
		}
	},
	{ threshold: 0.15 },
)

function onArrival(el, callback) {
	arrivals.set(el, [...(arrivals.get(el) ?? []), callback])
	arrivalWatcher.observe(el)

	return () => {
		arrivalWatcher.unobserve(el)
		arrivals.delete(el)
	}
}

/** `x-reveal`: marks the element `in` when it first scrolls into view, which is what the stylesheet's entrances wait for. */
Alpine.directive("reveal", (el, directive, { cleanup }) => {
	cleanup(onArrival(el, () => el.classList.add("in")))
})

/**
 * `x-count`: a figure such as "5k+" or "3 yrs" counts up from zero when it
 * first scrolls into view, keeping whatever follows the number. Anything that
 * does not open with a whole number ("4.8", "Top 3") is left as written.
 */
Alpine.directive("count", (el, directive, { cleanup }) => {
	const written = el.textContent.trim()
	const match = written.match(/^(\d{1,3}(?:,\d{3})+|\d+)(?!\d|\.\d)(.*)$/s)
	if (!match || reducedMotion) return

	const [, figure, rest] = match
	const grouped = figure.includes(",")
	const target = Number(figure.replaceAll(",", ""))
	const duration = 1300

	cleanup(
		onArrival(el, () => {
			const start = performance.now()
			const tick = (now) => {
				const progress = Math.min(1, (now - start) / duration)
				if (progress === 1) {
					el.textContent = written
					return
				}
				const value = Math.round(target * (1 - (1 - progress) ** 4))
				el.textContent = (grouped ? value.toLocaleString("en-US") : value) + rest
				requestAnimationFrame(tick)
			}
			requestAnimationFrame(tick)
		}),
	)
})

/**
 * The market on the homepage. The scene itself is fetched only where this
 * component is used, so no other page downloads it; until it arrives the
 * profit pill keeps the opening figure the server printed.
 */
Alpine.data("market", (openingProfit) => ({
	profit: naira(openingProfit),

	async init() {
		const { default: openMarket } = await import("./market")
		openMarket(this.$refs.canvas, openingProfit, (profit) => (this.profit = profit))
	},
}))

/**
 * The name and email prompt: when it slides in, whether it starts folded down
 * to its heading (`mini`, on a phone), and remembering for the rest of the
 * visit that it was closed or answered.
 */
Alpine.data("leadPrompt", function () {
	return {
		open: false,
		mini: false,
		dismissed: this.$persist(false).as("lead-prompt-dismissed").using(sessionStorage),

		offer() {
			if (this.dismissed || this.open) return

			// Wait until the visitor has reached the work, or a little way down a page that has none.
			const after = document.querySelector("[data-prompt-after]")
			if (scrollY > (after ? after.offsetTop : 420)) {
				this.mini = innerWidth < 560
				this.open = true
			}
		},
		dismiss() {
			this.open = false
			this.dismissed = true
		},
	}
})

/** The 👋 in the intro: waves when the pointer arrives, and again once it has finished. */
Alpine.data("wavingHand", () => ({
	waving: false,
	busyUntil: 0,
	timer: null,

	wave() {
		if (Date.now() < this.busyUntil) return
		clearTimeout(this.timer)
		this.waving = false
		requestAnimationFrame(() => (this.waving = true))
		this.busyUntil = Date.now() + 1800
		this.timer = setTimeout(() => (this.waving = false), 1800)
	},
}))

/** The hairline at the top of a post showing how far through it you are. */
Alpine.data("readingProgress", () => ({
	progress: 0,

	init() {
		const measure = () => {
			const scrollable = document.documentElement.scrollHeight - innerHeight
			this.progress = scrollable <= 0 ? 0 : (scrollY / scrollable) * 100
		}
		measure()
		addEventListener("scroll", measure, { passive: true })
		addEventListener("resize", measure)
	},
}))

Livewire.start()

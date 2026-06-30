<script lang="ts">
	import worldLight from '$lib/assets/world-light.png';
	import coinVideo from '$lib/assets/Coin-Falling3.webm';
	import andiImg from '$lib/assets/andi.jpeg';
	import tquilaImg from '$lib/assets/tquilaevm.jpeg';
	import { onMount } from 'svelte';
	import { gsap } from 'gsap';
	import { ScrollTrigger } from 'gsap/dist/ScrollTrigger';

	let activeFaq = $state<number | null>(null);

	function toggleFaq(index: number) {
		activeFaq = activeFaq === index ? null : index;
	}

	onMount(() => {
		gsap.registerPlugin(ScrollTrigger);

		// Animate Main Headings
		const revealElements = document.querySelectorAll('.gsap-reveal');
		revealElements.forEach((el) => {
			gsap.fromTo(
				el,
				{
					opacity: 0,
					y: 40,
					filter: 'blur(15px)'
				},
				{
					opacity: 1,
					y: 0,
					filter: 'blur(0px)',
					duration: 1.2,
					ease: 'power3.out',
					scrollTrigger: {
						trigger: el,
						start: 'top 90%',
						toggleActions: 'play reverse play reverse'
					}
				}
			);
		});

		// Animate Subheadings with slight delay
		const revealDelayElements = document.querySelectorAll('.gsap-reveal-delay');
		revealDelayElements.forEach((el) => {
			gsap.fromTo(
				el,
				{
					opacity: 0,
					y: 40,
					filter: 'blur(15px)'
				},
				{
					opacity: 1,
					y: 0,
					filter: 'blur(0px)',
					duration: 1.2,
					delay: 0.2, // Slight delay after heading
					ease: 'power3.out',
					scrollTrigger: {
						trigger: el,
						start: 'top 90%',
						toggleActions: 'play reverse play reverse'
					}
				}
			);
		});
	});

	const faqs = [
		{
			question: 'Apakah Anda (pihak developer) bisa melihat kata sandi saya?',
			answer:
				'Tidak sama sekali. Berkat arsitektur Zero-Knowledge, kata sandi (Master Password) Anda tidak pernah meninggalkan peramban (browser) Anda. Kami tidak menyimpan kata sandi di server, melainkan hanya hash untuk otentikasi.'
		},
		{
			question: 'Bagaimana jika saya lupa kata sandi saya?',
			answer:
				'Karena kami tidak menyimpan kata sandi asli Anda, tidak ada fitur "Lupa Sandi". Jika Anda melupakannya, Anda akan kehilangan akses ke data Anda selamanya. Pastikan untuk mengingatnya dengan baik!'
		},
		{
			question: 'Bagaimana cara kerja enkripsi di VaultProtocol?',
			answer:
				'Data Anda dienkripsi secara lokal di peramban menggunakan AES-256-CBC sebelum dikirim ke server. Kunci enkripsinya diturunkan dari Master Password Anda menggunakan algoritma PBKDF2 dengan 100.000 iterasi.'
		}
	];

	const contributors = [
		{ name: '@andidelouise', image: andiImg, link: '/contributors/andidelouise' },
		{ name: '@tquilaevm', image: tquilaImg, link: '/contributors/tquilaevm' }
	];
</script>

<div class="mx-auto w-full max-w-7xl px-6 py-24 lg:px-12 space-y-32 overflow-hidden">
	<!-- Hero Band -->
	<section class="flex flex-col gap-12 lg:flex-row lg:items-center">
		<!-- Left: Typography & CTAs -->
		<div class="flex-1 space-y-8">
			<h1
				class="gsap-reveal font-display text-5xl leading-[1.05] tracking-tight text-[var(--color-brand-ink)] md:text-6xl lg:text-[64px]"
			>
				Brankas digital Anda,<br /> dikunci dengan pasti.
			</h1>

			<p class="gsap-reveal-delay max-w-xl text-lg leading-relaxed text-[var(--color-brand-body)]">
				VaultProtocol adalah platform manajemen kata sandi dan catatan rahasia berarsitektur
				<span class="italic font-medium text-[var(--color-brand-ink)]">Zero-Knowledge</span>. Data
				Anda dienkripsi secara eksklusif di peramban Anda sebelum melintasi jaringan. Kami tidak
				bisa membaca rahasia Anda, begitu pula peretas.
			</p>

			<div class="gsap-reveal-delay flex flex-wrap items-center gap-4">
				<a
					href="/register"
					class="flex h-12 items-center justify-center rounded-md bg-[var(--color-brand-primary)] px-6 text-base font-medium text-[var(--color-brand-on-primary)] transition-colors hover:bg-[var(--color-brand-primary-active)]"
				>
					Mulai Menabung Data
				</a>
				<a
					href="https://docs.vaultprotocol.web.id"
					class="flex h-12 items-center justify-center rounded-md border border-[var(--color-brand-hairline)] bg-transparent px-6 text-base font-medium text-[var(--color-brand-ink)] transition-colors hover:bg-[var(--color-brand-surface-card)]"
				>
					Pelajari Kriptografi Kami
				</a>
			</div>
		</div>

		<!-- Right: Hero Illustration Card -->
		<div
			class="flex-1 relative flex items-center justify-center rounded-2xl bg-[var(--color-brand-surface-card)] p-8 overflow-hidden shadow-sm"
		>
			<img
				src={worldLight}
				alt="Jaringan sinkronisasi aman global"
				class="w-full max-w-[500px] object-contain drop-shadow-sm opacity-90 hover:scale-105 transition-transform duration-700 ease-out"
			/>
			<div
				class="absolute bottom-8 left-8 rounded-xl border border-[var(--color-brand-hairline)] bg-[var(--color-brand-canvas)] p-4 shadow-lg transition-transform hover:-translate-y-1"
			>
				<div class="flex items-center gap-3">
					<div
						class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--color-brand-primary)] text-white"
					>
						<svg
							xmlns="http://www.w3.org/2000/svg"
							width="16"
							height="16"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="2"
							stroke-linecap="round"
							stroke-linejoin="round"
							><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
								d="M7 11V7a5 5 0 0 1 10 0v4"
							/></svg
						>
					</div>
					<div>
						<p class="font-sans text-sm font-semibold text-[var(--color-brand-ink)]">
							Enkripsi Klien Aktif
						</p>
						<p class="font-sans text-xs text-[var(--color-brand-muted)]">AES-256 Zero-Knowledge</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Intelligence Infrastructure Section -->
	<section id="architecture" class="pt-12">
		<!-- Top 2-col header -->
		<div class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-16">
			<h2
				class="gsap-reveal flex-1 text-5xl md:text-6xl font-display font-medium text-[var(--color-brand-ink)] leading-tight"
			>
				The <span class="text-[var(--color-brand-primary)]">Zero-Knowledge</span><br /> Architecture
			</h2>
			<div class="flex-1">
				<p
					class="gsap-reveal-delay text-lg text-[var(--color-brand-muted)] max-w-lg leading-relaxed md:ml-auto"
				>
					Pendekatan absolut terhadap privasi digital. Bangun infrastruktur catatan harian dan kata
					sandi Anda dengan keyakinan penuh, mengetahui bahwa rahasia Anda dilindungi oleh enkripsi
					lokal dan kepastian matematis.
				</p>
			</div>
		</div>

		<!-- 4-Col Grid Features -->
		<div
			class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 border-t border-l border-[var(--color-brand-hairline)] bg-[var(--color-brand-canvas)]"
		>
			<!-- Card 1 -->
			<div
				class="flex flex-col h-full p-8 border-b border-r border-[var(--color-brand-hairline)] space-y-6 hover:bg-[var(--color-brand-surface-card)] transition-colors group"
			>
				<div
					class="w-12 h-12 flex items-center justify-center rounded-full bg-[var(--color-brand-primary)] text-white shadow-[0_0_15px_rgba(204,120,92,0.4)] group-hover:scale-110 transition-transform shrink-0"
				>
					<svg
						xmlns="http://www.w3.org/2000/svg"
						width="20"
						height="20"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round"
						><path d="m11 17 2 2a1 1 0 1 0 3-3" /><path
							d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"
						/><path d="m21 3-6 6" /><path d="m21 3 1 2.5-2.5 1" /><path d="M3 21l6-6" /></svg
					>
				</div>
				<h3 class="font-display text-2xl font-semibold text-[var(--color-brand-ink)]">
					Kriptografi Klien
				</h3>
				<p class="text-sm text-[var(--color-brand-body)] leading-relaxed">
					Proses enkripsi AES-256-CBC dieksekusi seutuhnya di dalam peramban Anda sebelum melintasi
					jaringan.
				</p>
				<a
					href="https://docs.vaultprotocol.web.id"
					class="mt-auto inline-flex items-center gap-2 text-xs font-bold tracking-widest text-[var(--color-brand-primary)] uppercase group-hover:opacity-80 pt-4"
				>
					Explore Protocol &rarr;
				</a>
			</div>

			<!-- Card 2 -->
			<div
				class="flex flex-col h-full p-8 border-b border-r border-[var(--color-brand-hairline)] space-y-6 hover:bg-[var(--color-brand-surface-card)] transition-colors group"
			>
				<div
					class="w-12 h-12 flex items-center justify-center rounded-full border border-[var(--color-brand-primary)] text-[var(--color-brand-primary)] group-hover:scale-110 transition-transform shrink-0"
				>
					<svg
						xmlns="http://www.w3.org/2000/svg"
						width="20"
						height="20"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round"
						><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
							d="M7 11V7a5 5 0 0 1 10 0v4"
						/></svg
					>
				</div>
				<h3 class="font-display text-2xl font-semibold text-[var(--color-brand-ink)]">
					RAM Ephemeral
				</h3>
				<p class="text-sm text-[var(--color-brand-body)] leading-relaxed">
					Kunci Utama (Master Key) tidak pernah disimpan persisten. Hanya ada sementara di memori
					RAM.
				</p>
				<a
					href="https://docs.vaultprotocol.web.id"
					class="mt-auto inline-flex items-center gap-2 text-xs font-bold tracking-widest text-[var(--color-brand-primary)] uppercase group-hover:opacity-80 pt-4"
				>
					Explore Protocol &rarr;
				</a>
			</div>

			<!-- Card 3 -->
			<div
				class="flex flex-col h-full p-8 border-b border-r border-[var(--color-brand-hairline)] space-y-6 hover:bg-[var(--color-brand-surface-card)] transition-colors group"
			>
				<div
					class="w-12 h-12 flex items-center justify-center rounded-full bg-[var(--color-brand-primary)] text-white shadow-[0_0_15px_rgba(204,120,92,0.4)] group-hover:scale-110 transition-transform shrink-0"
				>
					<svg
						xmlns="http://www.w3.org/2000/svg"
						width="20"
						height="20"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round"
						><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" /><path
							d="M9.88 9.88a3 3 0 1 0 4.24 4.24"
						/><path d="m2 2 20 20" /></svg
					>
				</div>
				<h3 class="font-display text-2xl font-semibold text-[var(--color-brand-ink)]">
					Tanpa Jejak
				</h3>
				<p class="text-sm text-[var(--color-brand-body)] leading-relaxed">
					Server kami murni hanya menyimpan noise acak (Ciphertext). Data asli Anda tidak pernah
					kami ketahui.
				</p>
				<a
					href="https://docs.vaultprotocol.web.id"
					class="mt-auto inline-flex items-center gap-2 text-xs font-bold tracking-widest text-[var(--color-brand-primary)] uppercase group-hover:opacity-80 pt-4"
				>
					Explore Protocol &rarr;
				</a>
			</div>

			<!-- Card 4 -->
			<div
				class="flex flex-col h-full p-8 border-b border-r border-[var(--color-brand-hairline)] space-y-6 hover:bg-[var(--color-brand-surface-card)] transition-colors group"
			>
				<div
					class="w-12 h-12 flex items-center justify-center rounded-full border border-[var(--color-brand-ink)] text-[var(--color-brand-ink)] group-hover:scale-110 transition-transform shrink-0"
				>
					<svg
						xmlns="http://www.w3.org/2000/svg"
						width="20"
						height="20"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round"
						><ellipse cx="12" cy="5" rx="9" ry="3" /><path d="M3 5V19A9 3 0 0 0 21 19V5" /><path
							d="M3 12A9 3 0 0 0 21 12"
						/></svg
					>
				</div>
				<h3 class="font-display text-2xl font-semibold text-[var(--color-brand-ink)]">
					Serverless Tier
				</h3>
				<p class="text-sm text-[var(--color-brand-body)] leading-relaxed">
					Didukung oleh Neon DB PostgreSQL yang memberikan latensi rendah dan reliabilitas tingkat
					enterprise.
				</p>
				<a
					href="https://docs.vaultprotocol.web.id"
					class="mt-auto inline-flex items-center gap-2 text-xs font-bold tracking-widest text-[var(--color-brand-primary)] uppercase group-hover:opacity-80 pt-4"
				>
					Explore Protocol &rarr;
				</a>
			</div>
		</div>
	</section>

	<!-- Features Section -->
	<section id="features" class="pt-12">
		<div
			class="flex flex-col lg:flex-row items-center gap-16 bg-[var(--color-brand-surface-dark)] p-8 md:p-16 rounded-[2rem] border border-[var(--color-brand-hairline)]"
		>
			<div class="flex-1 space-y-6">
				<h2
					class="gsap-reveal text-4xl md:text-5xl font-display font-medium text-white leading-tight"
				>
					What is <span class="text-[#cc785c] bg-[#cc785c]/10 px-2 py-1 rounded-lg"
						>VaultProtocol?</span
					>
				</h2>
				<p class="gsap-reveal-delay text-[var(--color-brand-muted)] text-lg leading-relaxed">
					VaultProtocol adalah perwujudan dari keamanan absolut. Platform kami dirancang secara
					khusus untuk memastikan bahwa data Anda tidak pernah dapat diakses oleh pihak ketiga,
					bahkan oleh kami sendiri.
				</p>
				<p class="gsap-reveal-delay text-[var(--color-brand-muted-soft)] text-base leading-relaxed">
					Berbeda dengan layanan cloud konvensional yang memegang kunci dekripsi Anda, kami
					memindahkan seluruh beban kriptografi ke perangkat klien. Kunci Master Anda (berupa
					derivasi PBKDF2) hanya berada sementara di RAM peramban, dan teks asli langsung berubah
					menjadi Ciphertext Base64 sebelum mengalir melewati jaringan internet.
				</p>
			</div>

			<div
				class="flex-1 w-full h-[400px] relative rounded-2xl overflow-hidden bg-black flex items-center justify-center border border-[var(--color-brand-hairline)] shadow-xl"
			>
				<video
					src={coinVideo}
					autoplay
					loop
					muted
					playsinline
					class="absolute inset-0 w-full h-full object-cover opacity-80"
				></video>
				<!-- Subtle gradient overlay to blend perfectly -->
				<div class="absolute inset-0 bg-gradient-to-tr from-black/80 to-transparent"></div>
			</div>
		</div>
	</section>

	<!-- Contributors Section -->
	<section id="contributors" class="pt-12">
		<div class="text-center mb-16">
			<h2 class="gsap-reveal text-4xl md:text-5xl font-display font-medium text-white">
				The Vault <span class="text-[#cc785c] bg-[#cc785c]/10 px-3 py-1 rounded-xl"
					>Contributors</span
				>
			</h2>
			<p class="gsap-reveal-delay text-[var(--color-brand-muted)] mt-4 max-w-2xl mx-auto">
				Tim insinyur dan peneliti keamanan yang mewujudkan infrastruktur ini.
			</p>
		</div>

		<div class="flex flex-wrap justify-center gap-4 max-w-4xl mx-auto">
			{#each contributors as c (c.name)}
				<a
					href={c.link}
					class="relative block w-40 h-40 md:w-48 md:h-48 rounded-2xl overflow-hidden bg-[var(--color-brand-surface-card)] border border-[var(--color-brand-hairline)] group hover:scale-105 hover:border-[#cc785c] transition-all duration-300 shadow-lg cursor-pointer"
				>
					<!-- Background Avatar -->
					<img src={c.image} alt={c.name} class="absolute inset-0 w-full h-full object-cover" />

					<!-- Middle Banner -->
					<div
						class="absolute inset-x-0 top-1/2 -translate-y-1/2 bg-black/60 backdrop-blur-sm py-2.5 group-hover:bg-black/80 transition-colors border-y border-white/10"
					>
						<p class="text-center text-sm md:text-base font-bold text-white tracking-wide">
							{c.name}
						</p>
					</div>
				</a>
			{/each}
		</div>
	</section>

	<!-- FAQ Section -->
	<section class="pt-12 pb-24">
		<div class="max-w-3xl mx-auto">
			<div class="text-center mb-12">
				<h2
					class="gsap-reveal text-3xl md:text-4xl font-display font-medium text-[var(--color-brand-ink)]"
				>
					Pertanyaan Seputar Keamanan
				</h2>
			</div>

			<div class="space-y-4">
				{#each faqs as faq, i (i)}
					<div
						class="border border-[var(--color-brand-hairline)] rounded-xl bg-[var(--color-brand-surface-card)] overflow-hidden transition-all duration-300 ease-in-out"
					>
						<button
							onclick={() => toggleFaq(i)}
							class="w-full px-6 py-5 flex items-center justify-between text-left hover:bg-[var(--color-brand-surface-dark-elevated)] transition-colors"
							aria-expanded={activeFaq === i}
						>
							<span class="font-medium text-[var(--color-brand-ink)] pr-8">{faq.question}</span>
							<span
								class="flex-shrink-0 text-[var(--color-brand-primary)] w-6 h-6 flex items-center justify-center text-xl font-light transition-transform duration-300 {activeFaq ===
								i
									? 'rotate-45'
									: ''}"
							>
								+
							</span>
						</button>

						<div
							class="overflow-hidden transition-[max-height,opacity,padding] duration-500 ease-in-out"
							style="max-height: {activeFaq === i ? '500px' : '0'}; opacity: {activeFaq === i
								? '1'
								: '0'};"
						>
							<div class="px-6 pb-6 text-[var(--color-brand-body)] leading-relaxed">
								{faq.answer}
							</div>
						</div>
					</div>
				{/each}
			</div>
		</div>
	</section>
</div>

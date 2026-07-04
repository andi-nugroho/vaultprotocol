<script lang="ts">
	import worldLight from '$lib/assets/world-light.png';
	import coinVideo from '$lib/assets/Coin-Falling3.webm';
	import andiImg from '$lib/assets/andi.jpeg';
	import tquilaImg from '$lib/assets/tquilaevm.jpeg';
	import dollarVideo from '$lib/assets/Dollar-Sign2.mp4';
	import vsolVideo from '$lib/assets/Vsol-Coin-Animation2.mp4';
	import { onMount } from 'svelte';

	import { gsap } from 'gsap';
	import { vaultState } from '$lib/state.svelte';

	let activeFaq = $state<number | null>(null);
	let activeAboutCard = $state(0);

	function toggleFaq(index: number) {
		activeFaq = activeFaq === index ? null : index;
	}

	function scrollToCard(index: number) {
		activeAboutCard = index;
	}

	onMount(async () => {
		const { ScrollTrigger } = await import('gsap/dist/ScrollTrigger');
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

		// Mobile Horizontal Scroll Pin
		let mm = gsap.matchMedia();

		mm.add('(max-width: 767px)', () => {
			const mobilePinContainer = document.querySelector('#mobile-pin-container');
			const mobileHorizontalScroll = document.querySelector('#mobile-horizontal-scroll');

			if (mobilePinContainer && mobileHorizontalScroll) {
				const scrollEl = mobileHorizontalScroll as HTMLElement;
				const parentEl = mobilePinContainer as HTMLElement;

				gsap.to(scrollEl, {
					x: () => -(scrollEl.scrollWidth - parentEl.offsetWidth) + 'px',
					ease: 'none',
					scrollTrigger: {
						trigger: mobilePinContainer,
						start: 'top 10%',
						end: () => '+=' + (scrollEl.scrollWidth - parentEl.offsetWidth),
						scrub: 1,
						pin: true,
						invalidateOnRefresh: true,
						anticipatePin: 1,
						refreshPriority: 1 // Crucial for correct calculation of elements below
					}
				});
			}
		});
	});

	let faqs = $derived([
		{
			question:
				vaultState.lang === 'ID'
					? 'Apakah Anda (pihak developer) bisa melihat kata sandi saya?'
					: 'Can you (the developers) see my password?',
			answer:
				vaultState.lang === 'ID'
					? 'Tidak sama sekali. Berkat arsitektur Zero-Knowledge, kata sandi (Master Password) Anda tidak pernah meninggalkan peramban (browser) Anda. Kami tidak menyimpan kata sandi di server, melainkan hanya hash untuk otentikasi.'
					: 'Not at all. Thanks to the Zero-Knowledge architecture, your Master Password never leaves your browser. We do not store passwords on the server, only a hash for authentication.'
		},
		{
			question:
				vaultState.lang === 'ID'
					? 'Bagaimana jika saya lupa kata sandi saya?'
					: 'What if I forget my password?',
			answer:
				vaultState.lang === 'ID'
					? 'Karena kami tidak menyimpan kata sandi asli Anda, tidak ada fitur "Lupa Sandi". Jika Anda melupakannya, Anda akan kehilangan akses ke data Anda selamanya. Pastikan untuk mengingatnya dengan baik!'
					: 'Since we do not store your original password, there is no "Forgot Password" feature. If you forget it, you will lose access to your data forever. Make sure to remember it well!'
		},
		{
			question:
				vaultState.lang === 'ID'
					? 'Bagaimana cara kerja enkripsi di VaultProtocol?'
					: 'How does encryption work in VaultProtocol?',
			answer:
				vaultState.lang === 'ID'
					? 'Data Anda dienkripsi secara lokal di peramban menggunakan AES-256-GCM sebelum dikirim ke server (jika diperlukan). Kunci enkripsinya diturunkan dari Master Password Anda.'
					: 'Your data is encrypted locally in the browser using AES-256-GCM before being sent to the server (if needed). The encryption key is derived from your Master Password.'
		},
		{
			question:
				vaultState.lang === 'ID'
					? 'Di mana data rahasia saya disimpan?'
					: 'Where is my sensitive data stored?',
			answer:
				vaultState.lang === 'ID'
					? 'Semua data terenkripsi Anda saat ini disimpan secara eksklusif di Local Storage peramban Anda secara offline, menjaganya tetap 100% berada di perangkat Anda sendiri tanpa server sentral.'
					: "All your encrypted data is currently saved exclusively in your browser's Local Storage offline, keeping it 100% on your own device without a central server."
		},
		{
			question:
				vaultState.lang === 'ID'
					? 'Apakah VaultProtocol aman untuk Seed Phrase Web3?'
					: 'Is VaultProtocol safe for Web3 Seed Phrases?',
			answer:
				vaultState.lang === 'ID'
					? 'Sangat aman. Karena bersifat non-custodial dan tidak menyimpan kunci Anda, VaultProtocol adalah tempat yang tepat untuk mengamankan kredensial Web3, Private Key, dan Passphrase Anda secara lokal.'
					: 'Absolutely. Because it is non-custodial and does not store your keys, VaultProtocol is the perfect place to secure your Web3 credentials, Private Keys, and Passphrases locally.'
		},
		{
			question:
				vaultState.lang === 'ID'
					? 'Bisakah saya menggunakan VaultProtocol di smartphone?'
					: 'Can I use VaultProtocol on my smartphone?',
			answer:
				vaultState.lang === 'ID'
					? 'Ya, antarmuka VaultProtocol sepenuhnya responsif dan proses enkripsi sisi-klien berfungsi mulus di semua peramban seluler modern.'
					: 'Yes, the VaultProtocol interface is fully responsive, and the client-side encryption process works seamlessly in all modern mobile browsers.'
		}
	]);

	const contributors = [
		{ name: '@andidelouise', image: andiImg, link: '/contributors/andidelouise' },
		{ name: '@tquilaevm', image: tquilaImg, link: '/contributors/tquilaevm' }
	];
</script>

<svelte:head>
	<title>VaultProtocol | Zero-Knowledge Architecture</title>
</svelte:head>

<div class="mx-auto w-full max-w-7xl px-6 py-24 lg:px-12 space-y-32 overflow-x-clip">
	<!-- Hero Band -->
	<section class="flex flex-col gap-12 lg:flex-row lg:items-center">
		<!-- Left: Typography & CTAs -->
		<div class="flex-1 space-y-8">
			<h1
				class="gsap-reveal font-display text-5xl leading-[1.05] tracking-tight text-[var(--color-brand-ink)] md:text-6xl lg:text-[64px]"
			>
				{#if vaultState.lang === 'ID'}
					Brankas digital Anda,<br /> dikunci dengan pasti.
				{:else}
					Your digital vault,<br /> securely locked.
				{/if}
			</h1>

			<p class="gsap-reveal-delay max-w-xl text-lg leading-relaxed text-[var(--color-brand-body)]">
				{#if vaultState.lang === 'ID'}
					Brankas zero-knowledge, non-custodial yang dirancang untuk mengamankan Kata Sandi, Kunci
					Privat Kriptografi, Seed Phrase Web3, dan File Sensitif Anda.
				{:else}
					A zero-knowledge, non-custodial vault engineered to secure your Passwords, Cryptographic
					Private Keys, Web3 Seed Phrases, and Sensitive Files.
				{/if}
			</p>

			<div class="gsap-reveal-delay flex flex-wrap items-center gap-4">
				<a
					href="/app"
					class="flex h-12 items-center justify-center rounded-md bg-[var(--color-brand-primary)] px-6 text-base font-medium text-[var(--color-brand-on-primary)] transition-colors hover:bg-[var(--color-brand-primary-active)]"
				>
					{vaultState.lang === 'ID' ? 'Buka App Vault' : 'Open App Vault'}
				</a>
				<a
					href="https://docs.vaultprotocol.web.id"
					class="flex h-12 items-center justify-center rounded-md border border-[var(--color-brand-hairline)] bg-transparent px-6 text-base font-medium text-[var(--color-brand-ink)] transition-colors hover:bg-[var(--color-brand-surface-card)]"
				>
					{vaultState.lang === 'ID' ? 'Pelajari Kriptografi Kami' : 'Learn Our Cryptography'}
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
							{vaultState.lang === 'ID' ? 'Enkripsi Klien Aktif' : 'Active Client Encryption'}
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
				The <span
					class="text-[var(--color-brand-primary)] bg-[var(--color-brand-primary)]/10 px-3 py-1 rounded-xl"
					>Zero-Knowledge</span
				><br /> Architecture
			</h2>
			<div class="flex-1">
				<p
					class="gsap-reveal-delay text-lg text-[var(--color-brand-muted)] max-w-lg leading-relaxed md:ml-auto"
				>
					{#if vaultState.lang === 'ID'}
						Pendekatan absolut terhadap privasi digital. Amankan Kunci Privat Kriptografi, Seed
						Phrase Web3, Kata Sandi, dan File Sensitif Anda dengan keyakinan penuh, mengetahui bahwa
						rahasia Anda dilindungi oleh enkripsi lokal dan kepastian matematis.
					{:else}
						An absolute approach to digital privacy. Secure your Cryptographic Private Keys, Web3
						Seed Phrases, Passwords, and Sensitive Files with full confidence, knowing that your
						secrets are protected by local encryption and mathematical certainty.
					{/if}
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
					{vaultState.lang === 'ID' ? 'Kriptografi Klien' : 'Client Cryptography'}
				</h3>
				<p class="text-sm text-[var(--color-brand-body)] leading-relaxed">
					{vaultState.lang === 'ID'
						? 'Proses enkripsi AES-256-GCM dieksekusi seutuhnya di dalam peramban Anda sebelum melintasi jaringan.'
						: 'The AES-256-GCM encryption process is executed entirely inside your browser before traversing the network.'}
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
					{vaultState.lang === 'ID' ? 'RAM Ephemeral' : 'Ephemeral RAM'}
				</h3>
				<p class="text-sm text-[var(--color-brand-body)] leading-relaxed">
					{vaultState.lang === 'ID'
						? 'Kunci Utama (Master Key) tidak pernah disimpan persisten. Hanya ada sementara di memori RAM.'
						: 'The Master Key is never stored persistently. It only exists temporarily in RAM memory.'}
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
						><path d="m2 2 20 20" /><path
							d="M22.61 16.95A5 5 0 0 0 18 10h-1.26a8 8 0 0 0-7.05-6M5 5a8 8 0 0 0 4 15h9a5 5 0 0 0 1.7-.3"
						/></svg
					>
				</div>
				<h3 class="font-display text-2xl font-semibold text-[var(--color-brand-ink)]">
					{vaultState.lang === 'ID' ? '100% Stateless' : '100% Stateless'}
				</h3>
				<p class="text-sm text-[var(--color-brand-body)] leading-relaxed">
					{vaultState.lang === 'ID'
						? 'Tidak ada database, tidak ada backend. Data Anda tidak pernah dikirim ke server kami, menjadikannya kebal terhadap kebocoran data terpusat.'
						: 'No database, no backend. Your data is never sent to our servers, making it immune to centralized data breaches.'}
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
						><rect width="20" height="14" x="2" y="3" rx="2" /><line
							x1="8"
							y1="21"
							x2="16"
							y2="21"
						/><line x1="12" y1="17" x2="12" y2="21" /></svg
					>
				</div>
				<h3 class="font-display text-2xl font-semibold text-[var(--color-brand-ink)]">
					{vaultState.lang === 'ID' ? 'Penyimpanan Lokal' : 'Local Storage'}
				</h3>
				<p class="text-sm text-[var(--color-brand-body)] leading-relaxed">
					{vaultState.lang === 'ID'
						? 'Semua Kunci Privat dan Seed Phrase Anda disimpan secara aman di Local Storage perangkat Anda menggunakan namespace terisolasi.'
						: "All your Private Keys and Seed Phrases are securely stored in your device's Local Storage using an isolated namespace."}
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

	<!-- About Us Section -->
	<section id="about" class="pt-12">
		<div class="mb-12">
			<h2
				class="gsap-reveal text-5xl md:text-6xl font-display font-medium text-[var(--color-brand-ink)] leading-tight"
			>
				About <span
					class="text-[var(--color-brand-primary)] bg-[var(--color-brand-primary)]/10 px-3 py-1 rounded-xl"
					>Us</span
				>
			</h2>
			<p
				class="gsap-reveal-delay mt-6 text-lg text-[var(--color-brand-muted)] max-w-2xl leading-relaxed"
			>
				{vaultState.lang === 'ID'
					? 'Pelajari lebih lanjut tentang misi dan visi kami di balik pembuatan VaultProtocol.'
					: 'Learn more about our mission and vision behind the creation of VaultProtocol.'}
			</p>
		</div>

		<!-- Desktop Peek Carousel Container -->
		<div class="hidden md:block relative w-full overflow-hidden">
			<!-- Track -->
			<div class="flex items-center justify-center gap-4 transition-all duration-500 ease-in-out">
				{#each [{ step: 'Step 1', title_en: 'Who We Are', title_id: 'Siapa Kami', desc_en: 'We are a highly dedicated team of security researchers and blockchain developers.', desc_id: 'Kami adalah tim peneliti keamanan dan developer blockchain yang berdedikasi tinggi.', video: dollarVideo }, { step: 'Step 2', title_en: 'Our Mission', title_id: 'Misi Kami', desc_en: 'To democratize absolute privacy for everyone through Zero-Knowledge architecture.', desc_id: 'Mendemokratisasikan privasi absolut untuk semua orang melalui arsitektur Zero-Knowledge.', video: vsolVideo }, { step: 'Step 3', title_en: 'Our Vision', title_id: 'Visi Kami', desc_en: 'Building a future where data ownership is truly yours and immutable.', desc_id: 'Membangun masa depan di mana kepemilikan data benar-benar milik Anda dan tak dapat diubah.', video: vsolVideo }] as card, idx (idx)}
					{@const offset = idx - activeAboutCard}
					{@const isActive = offset === 0}
					{@const isPrev = offset === -1}
					{@const isNext = offset === 1}
					{#if Math.abs(offset) <= 1}
						<!-- Card visible: active center, prev/next peeking -->
						<div
							role="button"
							tabindex="0"
							onclick={() => !isActive && scrollToCard(idx)}
							onkeydown={(e) => e.key === 'Enter' && !isActive && scrollToCard(idx)}
							style="
								flex-shrink: 0;
								width: {isActive ? 'min(780px, 90vw)' : 'min(220px, 22vw)'};
								transform: {isPrev ? 'translateX(30px)' : isNext ? 'translateX(-30px)' : 'translateX(0)'};
								opacity: {isActive ? '1' : '0.4'};
								filter: {isActive ? 'none' : 'blur(2px)'};
								transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
								cursor: {isActive ? 'default' : 'pointer'};
							"
							class="bg-[#141414] rounded-[20px] flex overflow-hidden"
						>
							{#if isActive}
								<!-- Active full card -->
								<div class="flex flex-col md:flex-row w-full p-4 gap-4 items-center">
									<div
										class="w-full pl-0 md:pl-4 mb-8 md:mb-0 flex flex-col justify-center flex-1 space-y-4"
									>
										<p class="text-base text-[var(--color-brand-primary)]">{card.step}</p>
										<h2 class="text-white text-2xl md:text-[36px] font-medium">
											{vaultState.lang === 'ID' ? card.title_id : card.title_en}
										</h2>
										<p
											class="text-base md:text-[22px] text-[var(--color-brand-muted)] leading-relaxed"
										>
											{vaultState.lang === 'ID' ? card.desc_id : card.desc_en}
										</p>
									</div>
									<div class="w-full md:w-auto flex justify-center md:justify-end flex-1">
										<div
											class="bg-[#0e0e0e] border border-white/[8%] rounded-xl overflow-hidden w-full max-w-[280px] md:max-w-[320px] aspect-square"
										>
											<video
												src={card.video}
												preload="auto"
												autoplay
												loop
												muted
												playsinline
												class="w-full h-full object-cover"
											></video>
										</div>
									</div>
								</div>
							{:else}
								<!-- Peeking side card - show only the video -->
								<div class="w-full h-full min-h-[200px] md:min-h-[280px] p-2">
									<div
										class="bg-[#0e0e0e] border border-white/[8%] rounded-xl overflow-hidden w-full h-full"
									>
										<video
											src={card.video}
											preload="auto"
											autoplay
											loop
											muted
											playsinline
											class="w-full h-full object-cover grayscale"
										></video>
									</div>
								</div>
							{/if}
						</div>
					{/if}
				{/each}
			</div>

			<!-- Pagination Dots -->
			<div class="flex items-center justify-center gap-3 mt-8">
				{#each [0, 1, 2] as dotIndex (dotIndex)}
					<button
						aria-label="Slide {dotIndex + 1}"
						onclick={() => scrollToCard(dotIndex)}
						class="rounded-full transition-all duration-300 {activeAboutCard === dotIndex
							? 'bg-white w-6 h-2.5'
							: 'bg-white/30 w-2.5 h-2.5 hover:bg-white/50'}"
					></button>
				{/each}
			</div>
		</div>

		<!-- Mobile Horizontal Scroll Pin for GSAP -->
		<div class="md:hidden mt-8">
			<!-- Pinned container -->
			<div
				id="mobile-pin-container"
				class="relative h-[80svh] w-full bg-[#111111] rounded-[2rem] overflow-hidden border border-white/5 shadow-2xl"
			>
				<!-- The sliding track -->
				<div id="mobile-horizontal-scroll" class="flex h-full w-[300%] will-change-transform">
					{#each [{ step: 'Step 1', title_en: 'Who We Are', title_id: 'Siapa Kami', desc_en: 'We are a highly dedicated team of security researchers and blockchain developers.', desc_id: 'Kami adalah tim peneliti keamanan dan developer blockchain yang berdedikasi tinggi.', video: dollarVideo }, { step: 'Step 2', title_en: 'Our Mission', title_id: 'Misi Kami', desc_en: 'To democratize absolute privacy for everyone through Zero-Knowledge architecture.', desc_id: 'Mendemokratisasikan privasi absolut untuk semua orang melalui arsitektur Zero-Knowledge.', video: vsolVideo }, { step: 'Step 3', title_en: 'Our Vision', title_id: 'Visi Kami', desc_en: 'Building a future where data ownership is truly yours and immutable.', desc_id: 'Membangun masa depan di mana kepemilikan data benar-benar milik Anda dan tak dapat diubah.', video: vsolVideo }] as card, i (i)}
						<!-- Each panel is 1/3 of the track -->
						<div class="relative w-1/3 h-full flex-shrink-0 flex items-center justify-center p-5">
							<!-- Card Content -->
							<div
								class="bg-[#1a1a1a] border border-white/5 rounded-3xl p-6 space-y-4 flex flex-col w-full shadow-2xl relative z-10"
							>
								<div
									class="bg-[#0e0e0e] border border-white/10 rounded-2xl overflow-hidden aspect-video w-full"
								>
									<video
										src={card.video}
										preload="auto"
										autoplay
										loop
										muted
										playsinline
										class="w-full h-full object-cover"
									></video>
								</div>
								<div class="flex items-center justify-between mt-4">
									<p
										class="text-[10px] uppercase tracking-[0.25em] text-[var(--color-brand-primary)] font-bold"
									>
										{card.step}
									</p>
									<span class="text-[10px] tracking-[0.25em] font-source-code-pro text-white/40">
										[ {i + 1} / 3 ]
									</span>
								</div>
								<h3 class="text-white text-3xl font-display font-medium leading-tight">
									{vaultState.lang === 'ID' ? card.title_id : card.title_en}
								</h3>
								<p class="text-[var(--color-brand-muted)] leading-relaxed text-sm">
									{vaultState.lang === 'ID' ? card.desc_id : card.desc_en}
								</p>
							</div>

							<!-- Background Watermark text -->
							<div
								class="absolute left-0 top-1/2 -translate-y-1/2 pointer-events-none opacity-5 flex flex-col items-center"
							>
								<h2
									class="text-[80px] leading-[0.8] font-display text-white whitespace-nowrap font-bold"
								>
									{vaultState.lang === 'ID'
										? card.title_id.toUpperCase()
										: card.title_en.toUpperCase()}
								</h2>
							</div>
						</div>
					{/each}
				</div>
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
				{#if vaultState.lang === 'ID'}
					<p class="gsap-reveal-delay text-[var(--color-brand-muted)] text-lg leading-relaxed">
						VaultProtocol adalah perwujudan dari keamanan absolut. Platform kami dirancang secara
						khusus untuk memastikan bahwa data Anda tidak pernah dapat diakses oleh pihak ketiga,
						bahkan oleh kami sendiri.
					</p>
					<p
						class="gsap-reveal-delay text-[var(--color-brand-muted-soft)] text-base leading-relaxed"
					>
						Berbeda dengan layanan cloud konvensional yang memegang kunci dekripsi Anda, kami
						memindahkan seluruh beban kriptografi ke perangkat klien. Kunci Master Anda (berupa
						derivasi PBKDF2) hanya berada sementara di RAM peramban, dan teks asli langsung berubah
						menjadi Ciphertext Base64 sebelum mengalir melewati jaringan internet.
					</p>
				{:else}
					<p class="gsap-reveal-delay text-[var(--color-brand-muted)] text-lg leading-relaxed">
						VaultProtocol is the embodiment of absolute security. Our platform is specifically
						designed to ensure that your data can never be accessed by third parties, not even by
						us.
					</p>
					<p
						class="gsap-reveal-delay text-[var(--color-brand-muted-soft)] text-base leading-relaxed"
					>
						Unlike conventional cloud services that hold your decryption keys, we move the entire
						cryptographic load to the client device. Your Master Key (as a PBKDF2 derivation) only
						temporarily resides in the browser's RAM, and the plaintext immediately turns into
						Base64 Ciphertext before flowing through the internet.
					</p>
				{/if}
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
			<!-- <p class="gsap-reveal-delay text-[var(--color-brand-muted)] mt-4 max-w-2xl mx-auto">
				{vaultState.lang === 'ID'
					? 'Tim insinyur dan peneliti keamanan yang mewujudkan infrastruktur ini.'
					: 'The team of engineers and security researchers who brought this infrastructure to life.'}
			</p> -->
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
					{#if vaultState.lang === 'ID'}
						Pertanyaan Seputar <span
							class="text-[var(--color-brand-primary)] bg-[var(--color-brand-primary)]/10 px-3 py-1 rounded-xl"
							>Keamanan</span
						>
					{:else}
						Security <span
							class="text-[var(--color-brand-primary)] bg-[var(--color-brand-primary)]/10 px-3 py-1 rounded-xl"
							>Questions</span
						>
					{/if}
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

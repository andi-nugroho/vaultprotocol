<script lang="ts">
	import { vaultState } from '$lib/state.svelte';
	import { onMount } from 'svelte';
	import gsap from 'gsap';
	import ScrollTrigger from 'gsap/dist/ScrollTrigger';

	let progressLine: HTMLDivElement;
	let containerDiv: HTMLDivElement;

	onMount(() => {
		gsap.registerPlugin(ScrollTrigger);

		let ctx = gsap.context(() => {
			gsap.to(progressLine, {
				scaleY: 1,
				ease: 'none',
				scrollTrigger: {
					trigger: containerDiv,
					start: 'top 60%',
					end: 'bottom 80%',
					scrub: true
				}
			});
		});

		return () => ctx.revert();
	});

	const content = $derived(
		{
			EN: {
				title: 'The Vault Protocol',
				subtitle: 'Understanding our Zero-Knowledge architecture and cryptographic guarantees.',
				sections: [
					{
						title: 'End-to-End Encryption (E2EE)',
						desc: 'All data is encrypted on your device before it ever reaches our servers. We use AES-256-GCM for symmetric encryption of your notes and metadata.'
					},
					{
						title: 'Zero-Knowledge Proofs',
						desc: 'Your master password is never sent to our servers. We use cryptographic hashing (SHA-256 with PBKDF2) and salt to authenticate your session without knowing your key.'
					},
					{
						title: 'Key Derivation',
						desc: 'Your encryption keys are derived dynamically on the client-side using a robust derivation function. This ensures that even if our database is compromised, your notes remain unreadable.'
					},
					{
						title: 'Open Source Cryptography',
						desc: "We rely on widely tested, open-source cryptographic libraries like CryptoJS. We don't roll our own crypto, ensuring industry-standard security."
					}
				]
			},
			ID: {
				title: 'Protokol Vault',
				subtitle: 'Memahami arsitektur Zero-Knowledge dan jaminan kriptografi kami.',
				sections: [
					{
						title: 'Enkripsi Ujung-ke-Ujung (E2EE)',
						desc: 'Semua data dienkripsi di perangkat Anda sebelum mencapai server kami. Kami menggunakan AES-256-GCM untuk enkripsi simetris pada catatan dan metadata Anda.'
					},
					{
						title: 'Zero-Knowledge Proofs',
						desc: 'Kata sandi utama Anda tidak pernah dikirim ke server kami. Kami menggunakan hashing kriptografi (SHA-256 dengan PBKDF2) dan salt untuk mengautentikasi sesi Anda tanpa mengetahui kunci Anda.'
					},
					{
						title: 'Turunan Kunci (Key Derivation)',
						desc: 'Kunci enkripsi Anda diturunkan secara dinamis di sisi klien menggunakan fungsi turunan yang kuat. Hal ini memastikan bahwa meskipun database kami disusupi, catatan Anda tetap tidak dapat dibaca.'
					},
					{
						title: 'Kriptografi Open Source',
						desc: 'Kami mengandalkan pustaka kriptografi open source yang telah diuji secara luas seperti CryptoJS. Kami tidak membuat algoritma kriptografi sendiri, untuk memastikan keamanan berstandar industri.'
					}
				]
			}
		}[vaultState.lang]
	);
</script>

<svelte:head>
	<title>{content.title} - VaultProtocol</title>
</svelte:head>

<div
	class="relative pt-32 pb-20 px-6 lg:px-12 max-w-4xl mx-auto flex-1 flex flex-col items-center w-full"
>
	<div class="text-center mb-16">
		<h1 class="text-4xl md:text-5xl font-display font-bold tracking-tight mb-6">
			{content.title}
		</h1>
		<p class="text-lg text-[var(--color-brand-muted)] max-w-2xl mx-auto">
			{content.subtitle}
		</p>
	</div>

	<div bind:this={containerDiv} class="w-full space-y-12 relative pl-4 md:pl-0">
		<div class="absolute left-9 md:left-8 top-0 bottom-0 w-px bg-[var(--color-brand-hairline)]">
			<div
				bind:this={progressLine}
				class="w-full h-full bg-[var(--color-brand-primary)] origin-top scale-y-0"
			></div>
		</div>

		{#each content.sections as section, idx (idx)}
			<div class="relative flex flex-col md:flex-row gap-4 md:gap-12 pl-12 md:pl-0">
				<div
					class="absolute md:relative left-0 md:left-auto top-0 flex items-center justify-center w-10 h-10 md:w-16 md:h-16 shrink-0 bg-[var(--color-brand-canvas)] border border-[var(--color-brand-primary)] text-[var(--color-brand-primary)] rounded-full font-display font-bold text-sm md:text-xl z-10 transform -translate-x-[50%] md:translate-x-0 mt-1 md:mt-0"
				>
					0{idx + 1}
				</div>
				<div class="md:pt-4">
					<h3 class="text-xl md:text-2xl font-bold mb-3 md:mb-4">
						{section.title}
					</h3>
					<p class="text-[var(--color-brand-muted)] leading-relaxed text-base md:text-lg">
						{section.desc}
					</p>
				</div>
			</div>
		{/each}
	</div>

	<div class="mt-20 text-center w-full">
		<a
			href="/"
			class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-[var(--color-brand-hairline)] hover:border-[var(--color-brand-primary)] hover:text-[var(--color-brand-primary)] transition-all font-medium bg-[var(--color-brand-surface)] md:bg-transparent"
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
				stroke-linejoin="round"><path d="m15 18-6-6 6-6" /></svg
			>
			{vaultState.lang === 'ID' ? 'Kembali ke Beranda' : 'Back to Home'}
		</a>
	</div>
</div>

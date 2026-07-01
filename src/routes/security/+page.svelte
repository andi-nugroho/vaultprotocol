<script lang="ts">
	import { vaultState } from '$lib/state.svelte';

	const content = $derived(
		{
			EN: {
				title: 'Security Architecture',
				subtitle:
					"An in-depth look at VaultProtocol's Zero-Knowledge implementation and encryption standards.",
				lastUpdated: 'Last updated: October 2026',
				sections: [
					{
						title: '1. Zero-Knowledge Proof & E2EE',
						desc: "VaultProtocol is built from the ground up on a strict Zero-Knowledge Architecture. This means our servers are entirely 'blind' to your data. Your plain-text notes are encrypted on your local device (End-to-End Encryption) before being transmitted over the network."
					},
					{
						title: '2. Master Key Derivation (PBKDF2)',
						desc: "Your Master Password never leaves your device. Instead, it is passed through PBKDF2 (Password-Based Key Derivation Function 2) with a unique, cryptographically secure salt. This generates a robust 256-bit encryption key in your browser's local memory."
					},
					{
						title: '3. AES-GCM 256-bit Encryption',
						desc: 'All data payloads are encrypted using AES-GCM (Advanced Encryption Standard in Galois/Counter Mode) with 256-bit keys. GCM provides both data confidentiality and authenticity (integrity), ensuring ciphertexts cannot be tampered with.'
					},
					{
						title: '4. Impermanent Memory State',
						desc: 'Your derived keys exist solely in the volatile RAM of your browser or client device. They are immediately flushed upon session termination or tab closure. No cryptographic keys are ever persisted to disk, localStorage, or cookies.'
					}
				]
			},
			ID: {
				title: 'Arsitektur Keamanan',
				subtitle:
					'Tinjauan mendalam tentang implementasi Zero-Knowledge dan standar enkripsi VaultProtocol.',
				lastUpdated: 'Terakhir diperbarui: Oktober 2026',
				sections: [
					{
						title: '1. Zero-Knowledge Proof & E2EE',
						desc: "VaultProtocol dibangun dari awal di atas Arsitektur Zero-Knowledge yang ketat. Ini berarti server kami sepenuhnya 'buta' terhadap data Anda. Catatan teks biasa Anda dienkripsi secara lokal di perangkat Anda (End-to-End Encryption) sebelum dikirimkan melalui jaringan."
					},
					{
						title: '2. Derivasi Kunci Master (PBKDF2)',
						desc: 'Kata Sandi Utama Anda tidak pernah meninggalkan perangkat Anda. Sebagai gantinya, kata sandi dilewatkan melalui PBKDF2 (Password-Based Key Derivation Function 2) dengan garam yang unik secara kriptografis. Ini menghasilkan kunci enkripsi 256-bit yang kuat di memori lokal peramban Anda.'
					},
					{
						title: '3. Enkripsi AES-GCM 256-bit',
						desc: 'Semua muatan data dienkripsi menggunakan AES-GCM (Advanced Encryption Standard in Galois/Counter Mode) dengan kunci 256-bit. GCM memberikan kerahasiaan sekaligus otentikasi data (integritas), memastikan ciphertext tidak dapat dimanipulasi.'
					},
					{
						title: '4. Keadaan Memori Tidak Permanen',
						desc: 'Kunci derivasi Anda hanya ada secara sementara di dalam RAM (volatile) peramban atau perangkat klien Anda. Kunci tersebut segera dihapus saat sesi diakhiri atau tab ditutup. Tidak ada kunci kriptografi yang pernah disimpan di disk, localStorage, atau cookie.'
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
		<p class="mt-4 text-sm font-mono opacity-60">{content.lastUpdated}</p>
	</div>

	<div class="w-full space-y-10">
		{#each content.sections as section (section.title)}
			<div
				class="bg-[var(--color-brand-surface)] border border-[var(--color-brand-hairline)] p-8 rounded-2xl shadow-sm"
			>
				<h3 class="text-xl md:text-2xl font-bold mb-4">{section.title}</h3>
				<p class="text-[var(--color-brand-muted)] leading-relaxed text-base md:text-lg">
					{section.desc}
				</p>
			</div>
		{/each}
	</div>

	<div class="mt-16 text-center w-full">
		<a
			href="/"
			class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-[var(--color-brand-hairline)] hover:border-[var(--color-brand-primary)] hover:text-[var(--color-brand-primary)] transition-all font-medium"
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

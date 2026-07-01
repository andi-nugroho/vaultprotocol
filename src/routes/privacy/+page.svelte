<script lang="ts">
	import { vaultState } from '$lib/state.svelte';

	const content = $derived(
		{
			EN: {
				title: 'Privacy Policy',
				subtitle: 'How we protect your data with Zero-Knowledge architecture.',
				lastUpdated: 'Last updated: October 2026',
				sections: [
					{
						title: '1. Data Collection',
						desc: 'Because of our Zero-Knowledge architecture, we do NOT collect your master password, your encryption keys, or the plaintext contents of your notes. We only store encrypted blobs (ciphertext).'
					},
					{
						title: '2. Information We Store',
						desc: 'We store your email address (for account identification), the salted hash of your master password (for authentication), and your encrypted notes metadata.'
					},
					{
						title: '3. Third-Party Sharing',
						desc: 'We do not sell, rent, or share any of your personal information or encrypted data with third parties.'
					}
				]
			},
			ID: {
				title: 'Kebijakan Privasi',
				subtitle: 'Bagaimana kami melindungi data Anda dengan arsitektur Zero-Knowledge.',
				lastUpdated: 'Terakhir diperbarui: Oktober 2026',
				sections: [
					{
						title: '1. Pengumpulan Data',
						desc: 'Karena arsitektur Zero-Knowledge kami, kami TIDAK mengumpulkan kata sandi utama Anda, kunci enkripsi Anda, atau isi teks biasa dari catatan Anda. Kami hanya menyimpan gumpalan terenkripsi (ciphertext).'
					},
					{
						title: '2. Informasi yang Kami Simpan',
						desc: 'Kami menyimpan alamat email Anda (untuk identifikasi akun), hash bergaram dari kata sandi utama Anda (untuk otentikasi), dan metadata catatan Anda yang terenkripsi.'
					},
					{
						title: '3. Berbagi Pihak Ketiga',
						desc: 'Kami tidak menjual, menyewakan, atau membagikan informasi pribadi atau data terenkripsi Anda kepada pihak ketiga mana pun.'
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

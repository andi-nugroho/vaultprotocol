<script lang="ts">
	import { vaultState } from '$lib/state.svelte';

	const content = $derived(
		{
			EN: {
				title: 'Terms of Service',
				subtitle: 'Rules and guidelines for using VaultProtocol.',
				lastUpdated: 'Last updated: October 2026',
				sections: [
					{
						title: '1. Acceptance of Terms',
						desc: 'By accessing or using VaultProtocol, you agree to be bound by these Terms of Service. If you disagree with any part of the terms, you may not access the service.'
					},
					{
						title: '2. Your Master Password',
						desc: 'You are solely responsible for remembering and safeguarding your Master Password. Because of our Zero-Knowledge architecture, we cannot recover your data if you lose your password.'
					},
					{
						title: '3. Acceptable Use',
						desc: 'You agree not to use the service for any illegal or unauthorized purpose. You must not violate any laws in your jurisdiction.'
					},
					{
						title: '4. Termination',
						desc: 'We may terminate or suspend access to our service immediately, without prior notice or liability, for any reason whatsoever, including without limitation if you breach the Terms.'
					}
				]
			},
			ID: {
				title: 'Syarat & Ketentuan',
				subtitle: 'Aturan dan panduan penggunaan VaultProtocol.',
				lastUpdated: 'Terakhir diperbarui: Oktober 2026',
				sections: [
					{
						title: '1. Penerimaan Syarat',
						desc: 'Dengan mengakses atau menggunakan VaultProtocol, Anda setuju untuk terikat dengan Syarat Layanan ini. Jika Anda tidak setuju dengan bagian apa pun dari persyaratan, Anda tidak boleh mengakses layanan ini.'
					},
					{
						title: '2. Kata Sandi Utama Anda',
						desc: 'Anda sepenuhnya bertanggung jawab untuk mengingat dan menjaga Kata Sandi Utama Anda. Karena arsitektur Zero-Knowledge kami, kami tidak dapat memulihkan data Anda jika Anda kehilangan kata sandi Anda.'
					},
					{
						title: '3. Penggunaan yang Dapat Diterima',
						desc: 'Anda setuju untuk tidak menggunakan layanan ini untuk tujuan ilegal atau tidak sah. Anda tidak boleh melanggar undang-undang apa pun di yurisdiksi Anda.'
					},
					{
						title: '4. Penghentian',
						desc: 'Kami dapat menghentikan atau menangguhkan akses ke layanan kami dengan segera, tanpa pemberitahuan atau kewajiban sebelumnya, untuk alasan apa pun, termasuk tanpa batasan jika Anda melanggar Persyaratan.'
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

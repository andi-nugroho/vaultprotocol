<script lang="ts">
	import { vaultState } from '$lib/state.svelte';

	const content = $derived(
		{
			EN: {
				title: 'Help Center',
				subtitle: 'How can we help you today? Find guides, FAQs, and support for VaultProtocol.',
				searchPlaceholder: 'Search for articles...',
				categories: [
					{
						title: 'Getting Started',
						desc: 'Learn the basics of setting up and securing your first vault.'
					},
					{
						title: 'Account & Security',
						desc: 'Manage your master password, 2FA, and recovery options.'
					},
					{
						title: 'Troubleshooting',
						desc: 'Solve common issues with decryption, sync, or login.'
					},
					{
						title: 'Billing & Plans',
						desc: 'Information about premium features and subscriptions.'
					}
				]
			},
			ID: {
				title: 'Pusat Bantuan',
				subtitle:
					'Ada yang bisa kami bantu? Temukan panduan, FAQ, dan dukungan untuk VaultProtocol.',
				searchPlaceholder: 'Cari artikel...',
				categories: [
					{
						title: 'Memulai',
						desc: 'Pelajari dasar-dasar pengaturan dan pengamanan vault pertama Anda.'
					},
					{
						title: 'Akun & Keamanan',
						desc: 'Kelola kata sandi utama, 2FA, dan opsi pemulihan Anda.'
					},
					{
						title: 'Pemecahan Masalah',
						desc: 'Selesaikan masalah umum terkait dekripsi, sinkronisasi, atau login.'
					},
					{ title: 'Tagihan & Paket', desc: 'Informasi mengenai fitur premium dan langganan.' }
				]
			}
		}[vaultState.lang]
	);
</script>

<svelte:head>
	<title>{content.title} - VaultProtocol</title>
</svelte:head>

<div class="relative pt-32 pb-20 px-6 lg:px-12 max-w-7xl mx-auto flex-1 flex flex-col items-center">
	<div class="text-center max-w-2xl mx-auto mb-16">
		<h1 class="text-4xl md:text-5xl font-display font-bold tracking-tight mb-6">
			{content.title}
		</h1>
		<p class="text-lg text-[var(--color-brand-muted)] mb-8">
			{content.subtitle}
		</p>
		<div class="relative max-w-md mx-auto">
			<input
				type="text"
				placeholder={content.searchPlaceholder}
				class="w-full bg-[var(--color-brand-surface)] border border-[var(--color-brand-hairline)] rounded-full px-6 py-4 outline-none focus:border-[var(--color-brand-primary)] transition-colors shadow-sm"
			/>
			<button
				aria-label="Search"
				class="absolute right-2 top-2 bottom-2 bg-[var(--color-brand-primary)] text-white px-6 rounded-full font-medium hover:bg-black transition-colors"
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
					stroke-linejoin="round"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg
				>
			</button>
		</div>
	</div>

	<div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-4xl mx-auto">
		{#each content.categories as category (category.title)}
			<a
				href="/help-center"
				class="bg-[var(--color-brand-surface)] border border-[var(--color-brand-hairline)] p-8 rounded-2xl hover:border-[var(--color-brand-primary)] transition-all group hover:shadow-md cursor-pointer"
			>
				<h3
					class="text-xl font-bold mb-3 group-hover:text-[var(--color-brand-primary)] transition-colors"
				>
					{category.title}
				</h3>
				<p class="text-[var(--color-brand-muted)] leading-relaxed">{category.desc}</p>
			</a>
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

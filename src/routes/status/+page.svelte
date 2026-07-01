<script lang="ts">
	import { vaultState } from '$lib/state.svelte';

	const content = $derived(
		{
			EN: {
				title: 'System Status',
				subtitle: 'Real-time information about VaultProtocol system performance and security.',
				overall: 'All Systems Operational',
				services: [
					{ name: 'Web Application', status: 'Operational', color: 'bg-green-500' },
					{ name: 'Zero-Knowledge API', status: 'Operational', color: 'bg-green-500' },
					{ name: 'Database & Storage', status: 'Operational', color: 'bg-green-500' },
					{ name: 'Authentication Server', status: 'Operational', color: 'bg-green-500' }
				],
				lastUpdated: 'Last updated just now'
			},
			ID: {
				title: 'Status Sistem',
				subtitle: 'Informasi real-time mengenai performa dan keamanan sistem VaultProtocol.',
				overall: 'Semua Sistem Beroperasi',
				services: [
					{ name: 'Aplikasi Web', status: 'Beroperasi', color: 'bg-green-500' },
					{ name: 'Zero-Knowledge API', status: 'Beroperasi', color: 'bg-green-500' },
					{ name: 'Database & Penyimpanan', status: 'Beroperasi', color: 'bg-green-500' },
					{ name: 'Server Otentikasi', status: 'Beroperasi', color: 'bg-green-500' }
				],
				lastUpdated: 'Terakhir diperbarui baru saja'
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
		<p class="text-lg text-[var(--color-brand-muted)] mb-12">
			{content.subtitle}
		</p>

		<div
			class="bg-green-500/10 border border-green-500/20 text-green-700 rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm"
		>
			<div class="flex items-center gap-4">
				<div class="relative flex h-4 w-4">
					<span
						class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"
					></span>
					<span class="relative inline-flex rounded-full h-4 w-4 bg-green-500"></span>
				</div>
				<span class="text-xl font-bold">{content.overall}</span>
			</div>
			<span class="text-sm font-mono opacity-80">{content.lastUpdated}</span>
		</div>
	</div>

	<div
		class="w-full bg-[var(--color-brand-surface)] border border-[var(--color-brand-hairline)] rounded-2xl overflow-hidden shadow-sm"
	>
		<div class="divide-y divide-[var(--color-brand-hairline)]">
			{#each content.services as service (service.name)}
				<div
					class="p-6 flex items-center justify-between hover:bg-[var(--color-brand-canvas)] transition-colors"
				>
					<span class="font-medium text-lg">{service.name}</span>
					<div class="flex items-center gap-2">
						<span class="text-sm text-[var(--color-brand-muted)] font-medium">{service.status}</span
						>
						<div class={`w-2.5 h-2.5 rounded-full ${service.color}`}></div>
					</div>
				</div>
			{/each}
		</div>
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

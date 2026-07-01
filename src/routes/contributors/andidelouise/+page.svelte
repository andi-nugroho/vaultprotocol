<script lang="ts">
	import andiImg from '$lib/assets/andi.jpeg';
	import { vaultState } from '$lib/state.svelte';

	const content = $derived(
		{
			EN: {
				title: 'Backend & Smart Contract Developer',
				desc: "Lead developer behind VaultProtocol's Zero-Knowledge cryptographic architecture. Fully responsible for ensuring your data is absolutely encrypted in the browser, and designing smart contracts and defense systems based on Ephemeral RAM.",
				github: 'View GitHub Profile',
				back: 'Back to Contributors List'
			},
			ID: {
				title: 'Backend & Smart Contract Developer',
				desc: 'Pengembang utama di balik arsitektur kriptografi Zero-Knowledge VaultProtocol. Bertanggung jawab penuh untuk memastikan seluruh data Anda terenkripsi mutlak di peramban, serta merancang smart contract dan sistem pertahanan berbasis Ephemeral RAM.',
				github: 'Lihat Profil GitHub',
				back: 'Kembali ke Daftar Kontributor'
			}
		}[vaultState.lang]
	);
</script>

<svelte:head>
	<title>@andidelouise | VaultProtocol Contributors</title>
</svelte:head>

<div
	class="min-h-[calc(100vh-144px)] flex flex-col items-center justify-center p-6 bg-[var(--color-brand-canvas)] py-16"
>
	<div
		class="max-w-2xl w-full bg-[var(--color-brand-surface-card)] rounded-[2rem] p-8 md:p-12 border border-[var(--color-brand-hairline)] text-center relative overflow-hidden shadow-2xl"
	>
		<div
			class="absolute -top-32 -left-32 w-64 h-64 bg-[#cc785c] rounded-full mix-blend-screen filter blur-[100px] opacity-20 animate-pulse"
		></div>
		<div
			class="absolute -bottom-32 -right-32 w-64 h-64 bg-[var(--color-brand-primary)] rounded-full mix-blend-screen filter blur-[100px] opacity-20 animate-pulse"
			style="animation-delay: 2s;"
		></div>

		<div class="relative z-10 flex flex-col items-center">
			<div
				class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-4 border-[var(--color-brand-surface-dark)] shadow-[0_0_30px_rgba(204,120,92,0.3)] mb-6"
			>
				<img src={andiImg} alt="Andi Nugroho" class="w-full h-full object-cover" />
			</div>

			<h1 class="font-display text-3xl md:text-5xl font-medium text-white mb-2">andidelouise</h1>
			<p class="text-xl font-medium text-[var(--color-brand-primary)] mb-6">@andidelouise</p>

			<div
				class="inline-block bg-[var(--color-brand-surface-dark)] px-4 py-2 rounded-lg border border-[var(--color-brand-hairline)] mb-8"
			>
				<span class="text-[var(--color-brand-muted)] text-sm tracking-widest uppercase font-bold"
					>{content.title}</span
				>
			</div>

			<p class="text-[var(--color-brand-body)] leading-relaxed max-w-lg mx-auto mb-10 text-lg">
				{content.desc}
			</p>

			<a
				href="https://github.com/andi-nugroho"
				target="_blank"
				rel="noopener noreferrer"
				class="inline-flex items-center gap-3 bg-white text-black hover:bg-gray-200 px-6 py-3.5 rounded-xl font-bold transition-transform hover:-translate-y-1 hover:shadow-[0_10px_25px_rgba(255,255,255,0.2)]"
			>
				<svg
					xmlns="http://www.w3.org/2000/svg"
					width="20"
					height="20"
					viewBox="0 0 24 24"
					fill="currentColor"
					><path
						d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"
					/></svg
				>
				{content.github}
			</a>

			<div class="mt-12">
				<a
					href="/#contributors"
					class="text-[var(--color-brand-muted)] hover:text-white transition-colors text-sm flex items-center justify-center gap-2"
				>
					<span>&larr;</span>
					{content.back}
				</a>
			</div>
		</div>
	</div>
</div>

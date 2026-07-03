<script lang="ts">
	import logo from '$lib/assets/logo.svg';
	import { vaultState } from '$lib/state.svelte';

	let cursorX = $state(-200);
	let cursorY = $state(-200);
	let showGlow = $state(false);

	function handleMouseMove(e: MouseEvent) {
		const rect = (e.currentTarget as HTMLElement).getBoundingClientRect();
		cursorX = e.clientX - rect.left;
		cursorY = e.clientY - rect.top;
	}
</script>

<footer
	class="relative overflow-hidden bg-[var(--color-brand-surface-dark)] px-6 pt-24 pb-8 text-[var(--color-brand-on-dark-soft)] lg:px-12 border-t border-[var(--color-brand-hairline)]"
	onmousemove={handleMouseMove}
	onmouseenter={() => (showGlow = true)}
	onmouseleave={() => (showGlow = false)}
>
	<!-- Cursor Glow Orb -->
	<div
		class="pointer-events-none absolute z-0 h-[500px] w-[500px] rounded-full blur-[100px] transition-opacity duration-300 ease-out {showGlow
			? 'opacity-20'
			: 'opacity-0'}"
		style="background: radial-gradient(circle, #cc785c 0%, #b8664c 40%, transparent 70%); transform: translate({cursorX -
			250}px, {cursorY - 250}px);"
	></div>
	<!-- Giant Watermark Background -->
	<div
		class="pointer-events-none absolute bottom-0 left-0 right-0 flex justify-center select-none overflow-hidden h-32 md:h-48 items-end pb-8"
	>
		<span
			class="text-[10vw] font-display font-bold leading-none tracking-tighter text-transparent"
			style="-webkit-text-stroke: 2px rgba(255, 255, 255, 0.15); opacity: 0.8;"
		>
			VAULTPROTOCOL
		</span>
	</div>

	<div class="relative z-10 mx-auto max-w-7xl">
		<!-- Top Section -->
		<div class="grid grid-cols-1 gap-12 md:grid-cols-12 lg:gap-8 mb-24">
			<!-- Left Brand & Description -->
			<div class="md:col-span-5 lg:col-span-4 space-y-6">
				<a href="/" class="flex items-center gap-2">
					<img src={logo} alt="VaultProtocol" class="h-6" />
				</a>
				<p class="text-sm leading-relaxed max-w-sm text-[var(--color-brand-muted)]">
					{#if vaultState.lang === 'ID'}
						Platform brankas non-custodial berarsitektur Zero-Knowledge untuk mengamankan Kata
						Sandi, Kunci Privat Kriptografi, Seed Phrase Web3, dan File Sensitif secara E2EE.
					{:else}
						A zero-knowledge, non-custodial vault platform engineered to secure your Passwords,
						Cryptographic Private Keys, Web3 Seed Phrases, and Sensitive Files with E2EE.
					{/if}
				</p>
				<!-- Social Icons -->
				<div class="flex items-center gap-4 text-[var(--color-brand-muted)] pt-4">
					<a href="/" class="hover:text-white transition-colors" aria-label="GitHub">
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
							><path
								d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"
							/><path d="M9 18c-4.51 2-5-2-7-2" /></svg
						>
					</a>
					<a href="/" class="hover:text-white transition-colors" aria-label="Twitter">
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
							><path
								d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"
							/></svg
						>
					</a>
					<a href="/" class="hover:text-white transition-colors" aria-label="YouTube">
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
							><path
								d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"
							/><path d="m10 15 5-3-5-3z" /></svg
						>
					</a>
				</div>
			</div>

			<!-- Right Columns -->
			<div class="md:col-span-7 lg:col-span-8 grid grid-cols-2 lg:grid-cols-3 gap-8 text-sm">
				<div class="space-y-6">
					<h3 class="font-bold tracking-widest uppercase text-white text-xs">System</h3>
					<ul class="space-y-4">
						{#each [{ label: 'Features', href: '/#features' }, { label: 'Architecture', href: '/#architecture' }, { label: 'Security', href: '/security' }, { label: 'Docs', href: 'https://docs.vaultprotocol.web.id' }] as link (link.label)}
							<li>
								<a
									href={link.href}
									class="group inline-flex items-center gap-1 hover:text-white transition-all hover:underline decoration-2 underline-offset-4 decoration-[var(--color-brand-primary)]"
									>{link.label}
									<svg
										xmlns="http://www.w3.org/2000/svg"
										width="14"
										height="14"
										viewBox="0 0 24 24"
										fill="none"
										stroke="currentColor"
										stroke-width="2"
										stroke-linecap="round"
										stroke-linejoin="round"
										class="transition-all duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 text-[var(--color-brand-primary)] opacity-70 group-hover:opacity-100"
										><path d="M7 17L17 7" /><path d="M7 7h10v10" /></svg
									></a
								>
							</li>
						{/each}
					</ul>
				</div>
				<div class="space-y-6">
					<h3 class="font-bold tracking-widest uppercase text-white text-xs">Organization</h3>
					<ul class="space-y-4">
						{#each [{ label: 'About Us', href: '/#about' }, { label: 'Contributors', href: '/#contributors' }, { label: 'Privacy', href: '/privacy' }, { label: 'Terms', href: '/terms' }] as link (link.label)}
							<li>
								<a
									href={link.href}
									class="group inline-flex items-center gap-1 hover:text-white transition-all hover:underline decoration-2 underline-offset-4 decoration-[var(--color-brand-primary)]"
									>{link.label}
									<svg
										xmlns="http://www.w3.org/2000/svg"
										width="14"
										height="14"
										viewBox="0 0 24 24"
										fill="none"
										stroke="currentColor"
										stroke-width="2"
										stroke-linecap="round"
										stroke-linejoin="round"
										class="transition-all duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 text-[var(--color-brand-primary)] opacity-70 group-hover:opacity-100"
										><path d="M7 17L17 7" /><path d="M7 7h10v10" /></svg
									></a
								>
							</li>
						{/each}
					</ul>
				</div>
				<div class="space-y-6">
					<h3 class="font-bold tracking-widest uppercase text-white text-xs">Support</h3>
					<ul class="space-y-4">
						{#each [{ label: 'Help Center', href: '/help-center' }, { label: 'Status', href: '/status' }, { label: 'Contact', href: '/contact' }, { label: 'Protocol', href: '/protocol' }] as link (link.label)}
							<li>
								<a
									href={link.href}
									class="group inline-flex items-center gap-1 hover:text-white transition-all hover:underline decoration-2 underline-offset-4 decoration-[var(--color-brand-primary)]"
									>{link.label}
									<svg
										xmlns="http://www.w3.org/2000/svg"
										width="14"
										height="14"
										viewBox="0 0 24 24"
										fill="none"
										stroke="currentColor"
										stroke-width="2"
										stroke-linecap="round"
										stroke-linejoin="round"
										class="transition-all duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 text-[var(--color-brand-primary)] opacity-70 group-hover:opacity-100"
										><path d="M7 17L17 7" /><path d="M7 7h10v10" /></svg
									></a
								>
							</li>
						{/each}
					</ul>
				</div>
			</div>
		</div>

		<!-- Bottom Bar -->
		<div
			class="flex flex-col md:flex-row items-center justify-between gap-4 border-t border-[var(--color-brand-hairline)] pt-8 text-[11px] font-mono tracking-wide text-[var(--color-brand-muted)]"
		>
			<div class="flex items-center gap-2">
				<span class="text-[var(--color-brand-primary)]">&raquo;</span>
				<span>2026 VAULTPROTOCOL. ZERO-KNOWLEDGE ARCHITECTURE. ALL SESSIONS ENCRYPTED.</span>
			</div>

			<div class="flex items-center gap-6">
				<div class="flex items-center gap-2">
					<div
						class="w-1.5 h-1.5 rounded-full bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.6)]"
					></div>
					<span>V1.0.0-STABLE</span>
				</div>
				<span class="hidden md:inline">ID-JKT-ACTIVE</span>
				<a
					href="https://www.andidev.space"
					target="_blank"
					rel="noopener noreferrer"
					class="font-bold text-[var(--color-brand-body)] underline underline-offset-4 decoration-[var(--color-brand-muted)] hover:decoration-[var(--color-brand-primary)] hover:text-[var(--color-brand-primary)] transition-colors"
					>@andidelouise</a
				>
			</div>
		</div>
	</div>
</footer>

<script lang="ts">
	import logo from '$lib/assets/logo.svg';
	import { page } from '$app/stores';
	import { goto } from '$app/navigation';
	import { vaultState } from '$lib/state.svelte';

	let isMenuOpen = $state(false);

	function closeMenu() {
		isMenuOpen = false;
	}
</script>

{#snippet langSwitcher()}
	<div
		class="flex items-center gap-1 p-[3px] rounded-full border border-[var(--color-brand-hairline)] bg-[var(--color-brand-surface-card)] shrink-0 ml-1"
	>
		<button
			class="flex items-center justify-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold font-sans transition-all {vaultState.lang ===
			'ID'
				? 'bg-white/10 text-[var(--color-brand-ink)]'
				: 'text-[var(--color-brand-muted)] hover:text-[var(--color-brand-ink)] bg-transparent'}"
			onclick={() => (vaultState.lang = 'ID')}
		>
			<img
				src="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.3.2/flags/4x3/id.svg"
				alt="ID"
				class="h-[12px] w-auto rounded-[2px]"
			/>
			ID
		</button>
		<button
			class="flex items-center justify-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold font-sans transition-all {vaultState.lang ===
			'EN'
				? 'bg-white/10 text-[var(--color-brand-ink)]'
				: 'text-[var(--color-brand-muted)] hover:text-[var(--color-brand-ink)] bg-transparent'}"
			onclick={() => (vaultState.lang = 'EN')}
		>
			<img
				src="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.3.2/flags/4x3/us.svg"
				alt="EN"
				class="h-[12px] w-auto rounded-[2px]"
			/>
			EN
		</button>
	</div>
{/snippet}

<header
	class="sticky top-0 z-50 flex h-20 w-full items-center border-b border-[var(--color-brand-hairline)] bg-[var(--color-brand-canvas)] px-6 lg:px-12 relative"
>
	<div class="flex w-full items-center justify-between mx-auto max-w-7xl">
		<a
			href="/"
			class="flex items-center gap-2 relative z-[60]"
			aria-label="VaultProtocol Home"
			onclick={closeMenu}
		>
			<img src={logo} alt="Vault" class="h-6" />
		</a>

		{#if $page.url.pathname === '/'}
			<nav class="hidden md:flex items-center gap-8 font-medium text-sm">
				<a
					href="#about"
					class="flex items-center gap-2 text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] hover:underline decoration-2 underline-offset-8 transition-all"
				>
					<svg
						width="15"
						height="15"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round"
						class="opacity-60"
						><circle cx="12" cy="12" r="10" /><path d="M12 16v-4" /><path d="M12 8h.01" /></svg
					>
					ABOUT
				</a>
				<a
					href="#features"
					class="flex items-center gap-2 text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] hover:underline decoration-2 underline-offset-8 transition-all"
				>
					<svg
						width="15"
						height="15"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round"
						class="opacity-60"
						><path
							d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"
						/></svg
					>
					FEATURES
				</a>
				<a
					href="#architecture"
					class="flex items-center gap-2 text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] hover:underline decoration-2 underline-offset-8 transition-all"
				>
					<svg
						width="15"
						height="15"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round"
						class="opacity-60"
						><path
							d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"
						/><polyline points="3.27 6.96 12 12.01 20.73 6.96" /><line
							x1="12"
							y1="22.08"
							x2="12"
							y2="12"
						/></svg
					>
					ARCHITECTURE
				</a>
				<a
					href="https://docs.vaultprotocol.web.id"
					class="flex items-center gap-2 text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] hover:underline decoration-2 underline-offset-8 transition-all"
				>
					<svg
						width="15"
						height="15"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round"
						class="opacity-60"
						><path
							d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"
						/><polyline points="14 2 14 8 20 8" /><line x1="16" y1="13" x2="8" y2="13" /><line
							x1="16"
							y1="17"
							x2="8"
							y2="17"
						/><line x1="10" y1="9" x2="8" y2="9" /></svg
					>
					DOCS
				</a>
			</nav>
		{/if}

		<!-- Desktop Buttons -->
		<div class="hidden md:flex items-center gap-4 relative z-[60]">
			{@render langSwitcher()}

			{#if vaultState.isUnlocked}
				<a
					href="/app/dashboard"
					class="text-sm font-bold text-[#cc785c] hover:text-[#b8664c] transition-colors flex items-center gap-1 mr-2"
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
						><path
							d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"
						></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line
							x1="12"
							y1="22.08"
							x2="12"
							y2="12"
						></line></svg
					>
					{vaultState.lang === 'ID' ? 'Brankas Saya' : 'My Vault'}
				</a>

				<button
					onclick={() => vaultState.lock()}
					class="text-sm font-bold text-red-500 hover:text-red-600 transition-colors mr-2"
				>
					{vaultState.lang === 'ID' ? 'Kunci Brankas' : 'Lock Vault'}
				</button>
			{/if}

			<a
				href="/app"
				class="flex h-10 items-center justify-center gap-1.5 rounded-full bg-[#cc785c] hover:bg-[#b8664c] px-5 text-sm font-medium text-white transition-all shadow-[0_4px_14px_0_rgba(204,120,92,0.35)] hover:shadow-[0_6px_20px_rgba(204,120,92,0.25)] hover:-translate-y-0.5"
			>
				{vaultState.lang === 'ID' ? 'Coba App Vault' : 'Try App Vault'}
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
					><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
						d="M7 11V7a5 5 0 0 1 10 0v4"
					/></svg
				>
			</a>
		</div>

		<!-- Mobile Hamburger Button -->
		<button
			class="md:hidden flex flex-col items-center justify-center w-8 h-8 gap-[5px] relative z-[60] focus:outline-none group"
			onclick={() => (isMenuOpen = !isMenuOpen)}
			aria-label="Toggle Menu"
		>
			<span
				class="block w-6 h-[2px] bg-[var(--color-brand-ink)] transition-all duration-300 ease-in-out origin-center {isMenuOpen
					? 'rotate-45 translate-y-[7px]'
					: 'group-hover:bg-[var(--color-brand-primary)]'}"
			></span>
			<span
				class="block w-6 h-[2px] bg-[var(--color-brand-ink)] transition-all duration-300 ease-in-out {isMenuOpen
					? 'opacity-0 translate-x-2'
					: 'opacity-100 group-hover:bg-[var(--color-brand-primary)]'}"
			></span>
			<span
				class="block w-6 h-[2px] bg-[var(--color-brand-ink)] transition-all duration-300 ease-in-out origin-center {isMenuOpen
					? '-rotate-45 -translate-y-[7px]'
					: 'group-hover:bg-[var(--color-brand-primary)]'}"
			></span>
		</button>
	</div>
</header>

<!-- Mobile Menu Dropdown Overlay -->
<div
	class="fixed inset-0 z-40 bg-[var(--color-brand-surface-dark)]/95 backdrop-blur-xl flex flex-col justify-center px-12 transition-all duration-500 ease-[cubic-bezier(0.4,0,0.2,1)] md:hidden"
	style="opacity: {isMenuOpen ? '1' : '0'}; pointer-events: {isMenuOpen
		? 'auto'
		: 'none'}; clip-path: {isMenuOpen ? 'circle(150% at 90% 10%)' : 'circle(0% at 90% 10%)'};"
>
	<nav
		class="flex flex-col items-start gap-8 font-display text-3xl font-medium"
		style="transform: {isMenuOpen
			? 'translateY(0)'
			: 'translateY(20px)'}; transition: transform 0.5s ease-out 0.1s;"
	>
		{#if $page.url.pathname === '/'}
			<a
				href="#about"
				class="group flex items-center gap-3 text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] hover:underline decoration-2 underline-offset-8 transition-all"
				onclick={closeMenu}
				>About Us <svg
					xmlns="http://www.w3.org/2000/svg"
					width="24"
					height="24"
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="3"
					stroke-linecap="round"
					stroke-linejoin="round"
					class="transition-all duration-300 group-hover:-translate-y-1 group-hover:translate-x-1 text-[var(--color-brand-primary)] opacity-70 group-hover:opacity-100"
					><path d="M7 17L17 7" /><path d="M7 7h10v10" /></svg
				></a
			>
			<a
				href="#features"
				class="group flex items-center gap-3 text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] hover:underline decoration-2 underline-offset-8 transition-all"
				onclick={closeMenu}
				>Features <svg
					xmlns="http://www.w3.org/2000/svg"
					width="24"
					height="24"
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="3"
					stroke-linecap="round"
					stroke-linejoin="round"
					class="transition-all duration-300 group-hover:-translate-y-1 group-hover:translate-x-1 text-[var(--color-brand-primary)] opacity-70 group-hover:opacity-100"
					><path d="M7 17L17 7" /><path d="M7 7h10v10" /></svg
				></a
			>
			<a
				href="#architecture"
				class="group flex items-center gap-3 text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] hover:underline decoration-2 underline-offset-8 transition-all"
				onclick={closeMenu}
				>Architecture <svg
					xmlns="http://www.w3.org/2000/svg"
					width="24"
					height="24"
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="3"
					stroke-linecap="round"
					stroke-linejoin="round"
					class="transition-all duration-300 group-hover:-translate-y-1 group-hover:translate-x-1 text-[var(--color-brand-primary)] opacity-70 group-hover:opacity-100"
					><path d="M7 17L17 7" /><path d="M7 7h10v10" /></svg
				></a
			>
			<a
				href="https://docs.vaultprotocol.web.id"
				class="group flex items-center gap-3 text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] hover:underline decoration-2 underline-offset-8 transition-all"
				onclick={closeMenu}
				>Docs <svg
					xmlns="http://www.w3.org/2000/svg"
					width="24"
					height="24"
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="3"
					stroke-linecap="round"
					stroke-linejoin="round"
					class="transition-all duration-300 group-hover:-translate-y-1 group-hover:translate-x-1 text-[var(--color-brand-primary)] opacity-70 group-hover:opacity-100"
					><path d="M7 17L17 7" /><path d="M7 7h10v10" /></svg
				></a
			>
		{/if}

		<div class="h-px w-24 bg-[var(--color-brand-hairline)] my-2"></div>

		<!-- Mobile Lang Switcher -->
		<div class="mb-2">
			{@render langSwitcher()}
		</div>

		<a
			href="/app"
			class="flex h-14 px-8 items-center justify-center gap-2 rounded-full bg-[#cc785c] hover:bg-[#b8664c] text-xl font-medium text-white transition-all shadow-[0_4px_14px_0_rgba(204,120,92,0.4)]"
			onclick={closeMenu}
		>
			{vaultState.lang === 'ID' ? 'Coba App Vault' : 'Try App Vault'}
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
		</a>
		{#if vaultState.isUnlocked}
			<a
				href="/app/dashboard"
				class="flex h-12 mt-3 px-8 items-center justify-center rounded-full bg-white hover:bg-gray-50 text-[#cc785c] border border-[#cc785c]/30 text-lg font-bold transition-all w-full shadow-sm"
				onclick={closeMenu}
			>
				{vaultState.lang === 'ID' ? 'Brankas Saya 📂' : 'My Vault 📂'}
			</a>

			<button
				onclick={() => {
					vaultState.lock();
					closeMenu();
				}}
				class="text-xl font-bold text-red-500 hover:text-red-600 transition-colors mt-3 text-center w-full"
			>
				{vaultState.lang === 'ID' ? 'Kunci Brankas' : 'Lock Vault'}
			</button>
		{/if}
	</nav>
</div>

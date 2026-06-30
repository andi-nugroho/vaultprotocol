<script lang="ts">
	import favicon from '$lib/assets/favicon.svg';
	import logo from '$lib/assets/logo.svg';
	import { page } from '$app/stores';
	import { goto } from '$app/navigation';

	function handleLogout() {
		// Because it's Zero-Knowledge, logout is just redirecting 
		// and letting the browser wipe the RAM key + clearing session cookie
		document.cookie = 'vault_session=; Max-Age=0; path=/';
		goto('/login');
	}
</script>

<header class="sticky top-0 z-50 flex h-16 w-full items-center border-b border-[var(--color-brand-hairline)] bg-[var(--color-brand-canvas)] px-6 lg:px-12">
	<div class="flex w-full items-center justify-between mx-auto max-w-7xl">
		<a href="/" class="flex items-center gap-2" aria-label="VaultProtocol Home">
			<img src={favicon} alt="" class="h-8 w-8" />
			<img src={logo} alt="VaultProtocol" class="h-5" />
		</a>

		{#if $page.url.pathname === '/'}
			<nav class="hidden md:flex items-center gap-8 font-medium text-sm">
				<a href="#features" class="text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] transition-colors">Features</a>
				<a href="#architecture" class="text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] transition-colors">Architecture</a>
				<a href="https://docs.vaultprotocol.web.id" class="text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] transition-colors">Docs</a>
			</nav>
		{/if}

		<div class="flex items-center gap-4">
			{#if $page.url.pathname === '/dashboard'}
				<span class="hidden md:inline-block text-xs font-medium text-[var(--color-brand-primary)] bg-[var(--color-brand-surface-card)] px-3 py-1 rounded-full">
					Kunci Master Aktif di RAM
				</span>
				<button onclick={handleLogout} class="text-sm font-medium text-[var(--color-brand-ink)] hover:text-red-500 transition-colors">Kunci & Keluar</button>
			{:else if $page.url.pathname !== '/login' && $page.url.pathname !== '/register'}
				<a href="/login" class="text-sm font-medium text-[var(--color-brand-ink)] hover:text-[var(--color-brand-primary)] transition-colors">Sign in</a>
				<a href="/register" class="flex h-10 items-center justify-center rounded-md bg-[var(--color-brand-primary)] px-5 text-sm font-medium text-[var(--color-brand-on-primary)] transition-colors hover:bg-[var(--color-brand-primary-active)]">
					Try VaultProtocol
				</a>
			{/if}
		</div>
	</div>
</header>

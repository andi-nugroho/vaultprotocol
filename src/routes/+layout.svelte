<script lang="ts">
	import './layout.css';
	import TopNav from '$lib/components/TopNav.svelte';
	import Footer from '$lib/components/Footer.svelte';
	import ProgressBar from '$lib/components/ProgressBar.svelte';
	import favicon from '$lib/assets/favicon.svg';
	import { page } from '$app/stores';

	let { children } = $props();

	let isStandalonePage = $derived(
		($page.url.pathname as string) === '/login' ||
			($page.url.pathname as string) === '/register' ||
			($page.url.pathname as string).startsWith('/dashboard') ||
			($page.url.pathname as string).startsWith('/api') ||
			($page.url.pathname as string) === '/help-center' ||
			($page.url.pathname as string) === '/status' ||
			($page.url.pathname as string) === '/contact' ||
			($page.url.pathname as string) === '/protocol' ||
			($page.url.pathname as string) === '/privacy' ||
			($page.url.pathname as string) === '/terms' ||
			($page.url.pathname as string) === '/security'
	);
</script>

<svelte:head>
	<link rel="icon" href={favicon} />
	<title>VaultProtocol - Secure Digital Notes</title>
</svelte:head>

<ProgressBar />

<div class="flex min-h-screen flex-col bg-[var(--color-brand-canvas)]">
	{#if !isStandalonePage}
		<TopNav />
	{/if}

	<main class="flex-grow flex flex-col">
		{@render children()}
	</main>

	{#if !isStandalonePage}
		<Footer />
	{/if}
</div>

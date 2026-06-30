<script lang="ts">
	import './layout.css';
	import TopNav from '$lib/components/TopNav.svelte';
	import Footer from '$lib/components/Footer.svelte';
	import favicon from '$lib/assets/favicon.svg';

	let { children } = $props();
</script>

<svelte:head>
	<link rel="icon" href={favicon} />
	<title>VaultProtocol - Secure Digital Notes</title>
</svelte:head>

<div class="flex min-h-screen flex-col">
	<TopNav />

	<main class="flex-grow flex flex-col">
		{@render children()}
	</main>

	<Footer />
</div>

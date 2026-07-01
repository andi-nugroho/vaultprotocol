<script lang="ts">
	import { fade, fly } from 'svelte/transition';
	import { onMount } from 'svelte';
	import { cubicOut } from 'svelte/easing';

	let mounted = $state(false);

	onMount(() => {
		mounted = true;
	});
</script>

<svelte:head>
	<title>API Portal | VaultProtocol</title>
	<meta name="description" content="VaultProtocol API Portal is currently under development." />
</svelte:head>

<div
	class="min-h-screen bg-[#111111] flex items-center justify-center p-6 relative overflow-hidden"
>
	<!-- Content -->
	{#if mounted}
		<div class="relative z-10 max-w-2xl w-full text-center" in:fade={{ duration: 600 }}>
			<!-- Premium Barricade Icon from Image 2 -->
			<div
				class="inline-flex items-center justify-center w-28 h-28 rounded-full bg-[#1c1c1c] mb-8 shadow-2xl"
				in:fly={{ y: 20, duration: 600, delay: 200, easing: cubicOut }}
			>
				<svg
					width="48"
					height="48"
					viewBox="0 0 24 24"
					fill="none"
					stroke="white"
					stroke-width="2"
					stroke-linecap="round"
					stroke-linejoin="round"
				>
					<!-- Body -->
					<rect x="3" y="9" width="18" height="6" rx="1.5" />
					<!-- Stripes -->
					<path d="M7 9l3.5 6" />
					<path d="M12 9l3.5 6" />
					<path d="M17 9l3.5 6" />
					<!-- Left pole -->
					<path d="M7 5v4" />
					<path d="M7 15v5" />
					<!-- Right pole -->
					<path d="M17 5v4" />
					<path d="M17 15v5" />
				</svg>
			</div>

			<!-- Typography -->
			<h1
				class="text-4xl md:text-[42px] font-semibold text-white tracking-tight mb-4"
				in:fly={{ y: 20, duration: 600, delay: 300, easing: cubicOut }}
			>
				API Portal Under Development
			</h1>

			<p
				class="text-gray-300 text-[17px] md:text-lg mb-10 max-w-lg mx-auto leading-relaxed"
				in:fly={{ y: 20, duration: 600, delay: 400, easing: cubicOut }}
			>
				We are actively building the developer portal for managing API keys, webhooks, and real-time
				vault analytics. Stay tuned for our next major release!
			</p>

			<!-- Action Button -->
			<div in:fly={{ y: 20, duration: 600, delay: 500, easing: cubicOut }}>
				<a
					href="/"
					class="inline-flex items-center justify-center px-10 py-3 rounded-full bg-white text-black font-semibold text-sm transition-all hover:bg-gray-200 hover:scale-105 active:scale-95 shadow-lg"
				>
					Return Home
				</a>
			</div>
		</div>
	{/if}
</div>

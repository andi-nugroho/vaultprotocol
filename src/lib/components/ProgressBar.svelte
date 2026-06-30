<script lang="ts">
	import { navigating } from '$app/stores';
	import { tweened } from 'svelte/motion';
	import { cubicOut } from 'svelte/easing';
	import { fade } from 'svelte/transition';

	const progress = tweened(0, {
		duration: 300,
		easing: cubicOut
	});

	let visible = $state(false);

	$effect(() => {
		if ($navigating) {
			visible = true;
			progress.set(0.1, { duration: 0 }); // Start small instantly
			progress.set(0.85, { duration: 4000 }); // Creep to 85% slowly
		} else if (visible) {
			progress.set(1, { duration: 300 }).then(() => {
				setTimeout(() => {
					visible = false;
					setTimeout(() => {
						progress.set(0, { duration: 0 }); // Reset invisible
					}, 300);
				}, 200);
			});
		}
	});
</script>

{#if visible}
	<div 
		transition:fade={{ duration: 200 }}
		class="fixed top-0 left-0 h-[3px] bg-[var(--color-brand-primary)] z-[999999] shadow-[0_0_15px_var(--color-brand-primary)] origin-left"
		style="width: {$progress * 100}%"
	></div>
{/if}

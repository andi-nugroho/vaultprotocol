<script lang="ts">
	import favicon from '$lib/assets/favicon.svg';
</script>

<footer class="bg-[var(--color-brand-surface-dark)] px-6 py-16 text-[var(--color-brand-on-dark-soft)] lg:px-12">
	<div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 md:flex-row">
		<div class="flex items-center gap-2">
			<img src={favicon} alt="" class="h-6 w-6 opacity-70" />
			<span class="font-sans text-sm font-medium">VaultProtocol</span>
		</div>
		<div class="text-sm">&copy; 2026 VaultProtocol. Zero-Knowledge Architecture.</div>
	</div>
</footer>

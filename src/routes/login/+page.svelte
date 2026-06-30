<script lang="ts">
	import { deriveMasterKey } from '$lib/utils/crypto';
	import CryptoJS from 'crypto-js';
	import { vaultState } from '$lib/state.svelte';
	import { goto } from '$app/navigation';

	let email = $state('');
	let masterPassword = $state('');
	let isSubmitting = $state(false);
	let errorMsg = $state('');

	async function handleLogin(e: Event) {
		e.preventDefault();
		errorMsg = '';
		isSubmitting = true;

		try {
			const masterKeyHex = deriveMasterKey(masterPassword, email);
			const authHash = CryptoJS.SHA256(masterKeyHex).toString(CryptoJS.enc.Hex);

			const res = await fetch('/api/auth/login', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ email, authHash })
			});

			const data = await res.json();
			if (!res.ok) throw new Error(data.error || 'Gagal login');

			// Save to ephemeral state (RAM only)
			vaultState.masterKey = masterKeyHex;

			goto('/dashboard');
		} catch (err) {
			errorMsg = (err as Error).message;
		} finally {
			isSubmitting = false;
		}
	}
</script>

<svelte:head>
	<title>Masuk | VaultProtocol</title>
</svelte:head>

<div class="flex min-h-[calc(100vh-64px-100px)] items-center justify-center py-12 px-6">
	<!-- Main Login Card -->
	<div
		class="w-full max-w-md overflow-hidden rounded-2xl bg-[var(--color-brand-surface-card)] p-8 shadow-sm border border-[var(--color-brand-hairline)]"
	>
		<h1 class="font-display text-3xl font-normal tracking-tight text-[var(--color-brand-ink)]">
			Buka Brankas
		</h1>
		<p class="mt-2 text-sm text-[var(--color-brand-muted)]">
			Kunci utama Anda akan diturunkan secara lokal untuk dekripsi.
		</p>

		<form onsubmit={handleLogin} class="mt-8 space-y-5">
			<div>
				<label for="email" class="block text-sm font-medium text-[var(--color-brand-ink)]"
					>Alamat Email</label
				>
				<input
					id="email"
					type="email"
					bind:value={email}
					required
					class="mt-1 block w-full rounded-md border border-[var(--color-brand-hairline)] bg-[var(--color-brand-canvas)] px-3 py-2 text-sm text-[var(--color-brand-ink)] placeholder:text-[var(--color-brand-muted-soft)] focus:border-[var(--color-brand-primary)] focus:outline-none focus:ring-1 focus:ring-[var(--color-brand-primary)]"
					placeholder="nama@perusahaan.com"
				/>
			</div>

			<div>
				<label for="password" class="block text-sm font-medium text-[var(--color-brand-ink)]"
					>Master Password</label
				>
				<input
					id="password"
					type="password"
					bind:value={masterPassword}
					required
					class="mt-1 block w-full rounded-md border border-[var(--color-brand-hairline)] bg-[var(--color-brand-canvas)] px-3 py-2 text-sm text-[var(--color-brand-ink)] placeholder:text-[var(--color-brand-muted-soft)] focus:border-[var(--color-brand-primary)] focus:outline-none focus:ring-1 focus:ring-[var(--color-brand-primary)]"
					placeholder="••••••••••••"
				/>
			</div>

			{#if errorMsg}
				<div class="rounded-md bg-red-50 p-3 text-sm text-red-600 border border-red-200">
					{errorMsg}
				</div>
			{/if}

			<button
				type="submit"
				disabled={isSubmitting}
				class="mt-6 flex w-full items-center justify-center rounded-md bg-[var(--color-brand-primary)] px-4 py-2.5 text-sm font-medium text-[var(--color-brand-on-primary)] transition-all hover:bg-[var(--color-brand-primary-active)] focus:outline-none focus:ring-2 focus:ring-[var(--color-brand-primary)] focus:ring-offset-2 focus:ring-offset-[var(--color-brand-surface-card)] disabled:opacity-50 disabled:cursor-not-allowed"
			>
				{isSubmitting ? 'Membuka...' : 'Dekripsi & Masuk'}
			</button>
		</form>

		<div class="mt-6 text-center text-sm text-[var(--color-brand-muted)]">
			Belum memiliki brankas?
			<a href="/register" class="font-medium text-[var(--color-brand-primary)] hover:underline"
				>Buat di sini</a
			>
		</div>
	</div>
</div>

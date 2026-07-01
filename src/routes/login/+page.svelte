<script lang="ts">
	import { deriveMasterKey } from '$lib/utils/crypto';
	import CryptoJS from 'crypto-js';
	import { vaultState } from '$lib/state.svelte';
	import { goto } from '$app/navigation';
	import coinVideo from '$lib/assets/Coin-Falling3.webm';
	import logo from '$lib/assets/favicon.svg';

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

<div
	class="bg-[var(--color-brand-surface-dark)] min-h-screen flex items-center justify-center p-6 md:p-10 font-sans relative"
>
	<a
		href="/"
		class="absolute top-6 left-6 md:top-10 md:left-10 flex items-center gap-2 text-sm font-medium text-[var(--color-brand-muted)] hover:text-white transition-colors z-10"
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
		>
			<path d="m12 19-7-7 7-7" /><path d="M19 12H5" />
		</svg>
		Kembali ke Beranda
	</a>

	<div class="w-full max-w-sm md:max-w-4xl mt-12 md:mt-0">
		<div
			class="bg-[var(--color-brand-surface-card)] rounded-2xl shadow-[0_0_50px_rgba(0,0,0,0.5)] overflow-hidden border border-[var(--color-brand-hairline)]"
		>
			<div class="grid md:grid-cols-2">
				<!-- Form Side (order-2 on mobile, order-1 on desktop) -->
				<div class="p-8 md:p-12 order-2 md:order-1 flex flex-col justify-center">
					<form onsubmit={handleLogin} class="space-y-6">
						<div class="flex flex-col items-center gap-3 text-center mb-8">
							<img
								src={logo}
								alt="VaultProtocol"
								class="h-16 w-16 mb-2 drop-shadow-[0_0_15px_rgba(204,120,92,0.3)]"
							/>
							<h1 class="text-2xl font-bold text-white tracking-tight">
								{vaultState.lang === 'ID' ? 'Selamat Datang' : 'Welcome Back'}
							</h1>
							<p class="text-[var(--color-brand-muted)] text-sm">
								{vaultState.lang === 'ID'
									? 'Masuk untuk mendekripsi brankas Anda'
									: 'Sign in to decrypt your vault'}
							</p>
						</div>

						{#if errorMsg}
							<div
								class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg text-sm"
							>
								{errorMsg}
							</div>
						{/if}

						<div class="space-y-2">
							<label
								for="email"
								class="block text-sm font-medium text-[var(--color-brand-muted-soft)]"
								>{vaultState.lang === 'ID' ? 'Alamat Email' : 'Email Address'}</label
							>
							<input
								type="email"
								id="email"
								placeholder="nama@perusahaan.com"
								required
								bind:value={email}
								class="w-full px-4 py-3 bg-[var(--color-brand-canvas)] border border-[var(--color-brand-hairline)] rounded-xl text-white placeholder-[var(--color-brand-muted)] focus:outline-none focus:border-[var(--color-brand-primary)] focus:ring-1 focus:ring-[var(--color-brand-primary)] transition"
							/>
						</div>

						<div class="space-y-2">
							<div class="flex items-center justify-between">
								<label
									for="password"
									class="block text-sm font-medium text-[var(--color-brand-muted-soft)]"
									>Master Password</label
								>
								<span class="text-xs text-[var(--color-brand-muted)]"
									>{vaultState.lang === 'ID'
										? 'Kunci tidak bisa di-reset'
										: 'Keys cannot be reset'}</span
								>
							</div>
							<input
								type="password"
								id="password"
								required
								bind:value={masterPassword}
								class="w-full px-4 py-3 bg-[var(--color-brand-canvas)] border border-[var(--color-brand-hairline)] rounded-xl text-white placeholder-[var(--color-brand-muted)] focus:outline-none focus:border-[var(--color-brand-primary)] focus:ring-1 focus:ring-[var(--color-brand-primary)] transition"
								placeholder="••••••••••••"
							/>
						</div>

						<button
							type="submit"
							disabled={isSubmitting}
							class="w-full mt-2 bg-[var(--color-brand-primary)] hover:bg-[var(--color-brand-primary-active)] text-white font-medium py-3.5 rounded-xl hover:shadow-[0_0_15px_rgba(204,120,92,0.4)] transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
						>
							{#if isSubmitting}
								{vaultState.lang === 'ID' ? 'Mendekripsi Kunci...' : 'Decrypting Key...'}
							{:else}
								{vaultState.lang === 'ID' ? 'Masuk ke Brankas' : 'Enter Vault'}
							{/if}
						</button>

						<p class="text-center text-sm text-[var(--color-brand-muted)] pt-4">
							{vaultState.lang === 'ID' ? 'Belum memiliki brankas?' : "Don't have a vault yet?"}
							<a
								href="/register"
								class="text-[var(--color-brand-primary)] hover:text-white font-medium hover:underline transition-colors"
								>{vaultState.lang === 'ID' ? 'Daftar sekarang' : 'Register now'}</a
							>
						</p>
					</form>
				</div>

				<!-- Video Side (order-1 on mobile, order-2 on desktop) -->
				<div
					class="relative h-56 md:h-auto order-1 md:order-2 bg-black overflow-hidden border-b md:border-b-0 md:border-l border-[var(--color-brand-hairline)]"
				>
					<video
						autoplay
						loop
						muted
						playsinline
						class="absolute inset-0 w-full h-full object-cover opacity-80"
						src={coinVideo}
					></video>
					<div
						class="absolute inset-0 bg-gradient-to-tr from-[var(--color-brand-surface-card)] to-transparent opacity-80 md:opacity-100"
					></div>
					<div
						class="absolute inset-0 bg-gradient-to-t from-[var(--color-brand-surface-card)] md:from-transparent via-transparent to-transparent"
					></div>
				</div>
			</div>
		</div>
	</div>
</div>

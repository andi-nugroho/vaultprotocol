<script lang="ts">
	import coinVideo from '$lib/assets/Coin-Falling3.webm';
	import logo from '$lib/assets/favicon.svg';
	import { deriveMasterKey } from '$lib/utils/crypto';
	import CryptoJS from 'crypto-js';
	import { goto } from '$app/navigation';
	import { vaultState } from '$lib/state.svelte';

	let email = $state('');
	let masterPassword = $state('');
	let videoElement: HTMLVideoElement;
	let isSubmitting = $state(false);
	let errorMsg = $state('');

	// Password strength: 0 to 100
	let passwordStrength = $derived.by(() => {
		let score = 0;
		if (masterPassword.length > 8) score += 30;
		if (masterPassword.length > 12) score += 30;
		if (/[A-Z]/.test(masterPassword)) score += 10;
		if (/[0-9]/.test(masterPassword)) score += 15;
		if (/[^A-Za-z0-9]/.test(masterPassword)) score += 15;
		return Math.min(100, score);
	});

	let isStrong = $derived(passwordStrength >= 80);

	// Play video when strong
	$effect(() => {
		if (videoElement) {
			if (isStrong) {
				videoElement.play().catch(() => {});
			} else {
				videoElement.pause();
				videoElement.currentTime = 0;
			}
		}
	});

	async function handleRegister(e: Event) {
		e.preventDefault();
		errorMsg = '';
		if (!isStrong) {
			errorMsg =
				vaultState.lang === 'ID'
					? 'Mohon buat Master Password yang lebih kuat.'
					: 'Please create a stronger Master Password.';
			return;
		}

		isSubmitting = true;
		try {
			// Zero-Knowledge Magic
			const masterKeyHex = deriveMasterKey(masterPassword, email);
			const authHash = CryptoJS.SHA256(masterKeyHex).toString(CryptoJS.enc.Hex);

			const res = await fetch('/api/auth/register', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ email, authHash })
			});

			const data = await res.json();
			if (!res.ok)
				throw new Error(
					data.error || (vaultState.lang === 'ID' ? 'Gagal mendaftar' : 'Registration failed')
				);

			alert(
				vaultState.lang === 'ID'
					? 'Registrasi berhasil! Kunci utama telah diamankan. Silakan login.'
					: 'Registration successful! Master key secured. Please login.'
			);
			goto('/login');
		} catch (err) {
			errorMsg = (err as Error).message;
		} finally {
			isSubmitting = false;
		}
	}
</script>

<svelte:head>
	<title>Register | VaultProtocol</title>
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
		{vaultState.lang === 'ID' ? 'Kembali ke Beranda' : 'Back to Home'}
	</a>

	<div class="w-full max-w-sm md:max-w-4xl mt-12 md:mt-0">
		<div
			class="bg-[var(--color-brand-surface-card)] rounded-2xl shadow-[0_0_50px_rgba(0,0,0,0.5)] overflow-hidden border border-[var(--color-brand-hairline)] transition-all duration-700"
			class:shadow-[0_0_80px_rgba(204,120,92,0.3)]={isStrong}
		>
			<div class="grid md:grid-cols-2">
				<!-- Form Side (order-2 on mobile, order-1 on desktop) -->
				<div class="p-8 md:p-12 order-2 md:order-1 flex flex-col justify-center">
					<form onsubmit={handleRegister} class="space-y-6">
						<div class="flex flex-col items-center gap-3 text-center mb-8">
							<img
								src={logo}
								alt="VaultProtocol"
								class="h-16 w-16 mb-2 drop-shadow-[0_0_15px_rgba(204,120,92,0.3)]"
							/>
							<h1 class="text-2xl font-bold text-white tracking-tight">
								{vaultState.lang === 'ID' ? 'Buat Brankas Baru' : 'Create New Vault'}
							</h1>
							<p class="text-[var(--color-brand-muted)] text-sm">
								{vaultState.lang === 'ID'
									? 'Amankan catatan Anda dengan Zero-Knowledge'
									: 'Secure your notes with Zero-Knowledge'}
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
							</div>
							<input
								type="password"
								id="password"
								required
								bind:value={masterPassword}
								class="w-full px-4 py-3 bg-[var(--color-brand-canvas)] border border-[var(--color-brand-hairline)] rounded-xl text-white placeholder-[var(--color-brand-muted)] focus:outline-none focus:border-[var(--color-brand-primary)] focus:ring-1 focus:ring-[var(--color-brand-primary)] transition"
								placeholder={vaultState.lang === 'ID'
									? 'Gunakan frasa panjang yang unik...'
									: 'Use a unique long phrase...'}
							/>

							<!-- Strength Indicator -->
							<div
								class="mt-3 flex h-1.5 w-full overflow-hidden rounded-full bg-[var(--color-brand-hairline)]"
							>
								<div
									class="h-full transition-all duration-300 ease-out {passwordStrength < 40
										? 'bg-red-500'
										: passwordStrength < 80
											? 'bg-amber-500'
											: 'bg-emerald-500'}"
									style="width: {passwordStrength}%"
								></div>
							</div>
							<div class="mt-1 flex justify-between text-xs font-medium">
								<span class="text-[var(--color-brand-muted)]"
									>{vaultState.lang === 'ID'
										? 'Kunci tidak bisa di-reset.'
										: 'Keys cannot be reset.'}</span
								>
								<span
									class="{passwordStrength < 40
										? 'text-red-500'
										: passwordStrength < 80
											? 'text-amber-500'
											: 'text-emerald-500'} flex items-center gap-1.5"
								>
									{passwordStrength < 40
										? vaultState.lang === 'ID'
											? 'Lemah'
											: 'Weak'
										: passwordStrength < 80
											? vaultState.lang === 'ID'
												? 'Sedang'
												: 'Medium'
											: vaultState.lang === 'ID'
												? 'Sangat Kuat'
												: 'Very Strong'}
									{#if passwordStrength >= 80}
										<svg
											xmlns="http://www.w3.org/2000/svg"
											width="14"
											height="14"
											viewBox="0 0 24 24"
											fill="none"
											stroke="currentColor"
											stroke-width="2.5"
											stroke-linecap="round"
											stroke-linejoin="round"
											class="animate-pulse"
											><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
												d="M7 11V7a5 5 0 0 1 10 0v4"
											/></svg
										>
									{/if}
								</span>
							</div>
						</div>

						<button
							type="submit"
							disabled={isSubmitting || !isStrong}
							class="w-full mt-2 bg-[var(--color-brand-primary)] hover:bg-[var(--color-brand-primary-active)] text-white font-medium py-3.5 rounded-xl hover:shadow-[0_0_15px_rgba(204,120,92,0.4)] transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
						>
							{#if isSubmitting}
								{vaultState.lang === 'ID'
									? 'Memproses Kriptografi...'
									: 'Processing Cryptography...'}
							{:else}
								{vaultState.lang === 'ID' ? 'Simpan Master Key' : 'Save Master Key'}
							{/if}
						</button>

						<p class="text-center text-sm text-[var(--color-brand-muted)] pt-4">
							{vaultState.lang === 'ID' ? 'Sudah memiliki brankas?' : 'Already have a vault?'}
							<a
								href="/login"
								class="text-[var(--color-brand-primary)] hover:text-white font-medium hover:underline transition-colors"
								>{vaultState.lang === 'ID' ? 'Masuk di sini' : 'Sign in here'}</a
							>
						</p>
					</form>
				</div>

				<!-- Video Side (order-1 on mobile, order-2 on desktop) -->
				<div
					class="relative h-56 md:h-auto order-1 md:order-2 bg-black overflow-hidden border-b md:border-b-0 md:border-l border-[var(--color-brand-hairline)] group"
				>
					<video
						bind:this={videoElement}
						muted
						loop
						playsinline
						class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 opacity-20"
						class:!opacity-90={isStrong}
						src={coinVideo}
					></video>
					<div
						class="absolute inset-0 bg-gradient-to-tr from-[var(--color-brand-surface-card)] to-transparent opacity-80 md:opacity-100 mix-blend-overlay"
					></div>
					<div
						class="absolute inset-0 bg-gradient-to-t from-[var(--color-brand-surface-card)] md:from-transparent via-transparent to-transparent"
					></div>

					<!-- Overlay message when not strong enough -->
					<div
						class="absolute inset-0 flex items-center justify-center pointer-events-none transition-opacity duration-500"
						class:opacity-0={isStrong}
					>
						<div
							class="px-6 py-3 rounded-full bg-black/60 backdrop-blur-sm border border-white/10 text-white/70 text-xs font-medium tracking-wide uppercase"
						>
							{vaultState.lang === 'ID' ? 'Kunci brankas untuk memulai' : 'Lock vault to start'}
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script lang="ts">
	import coinVideo from '$lib/assets/Coin-Falling3.webm';
	import { deriveMasterKey } from '$lib/utils/crypto';
	import CryptoJS from 'crypto-js';
	import { goto } from '$app/navigation';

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
			errorMsg = 'Mohon buat Master Password yang lebih kuat.';
			return;
		}

		isSubmitting = true;
		try {
			// Zero-Knowledge Magic:
			// 1. Derive 256-bit Master Key locally
			const masterKeyHex = deriveMasterKey(masterPassword, email);

			// 2. Hash it again just for Server Auth (Server never sees Master Key)
			const authHash = CryptoJS.SHA256(masterKeyHex).toString(CryptoJS.enc.Hex);

			const res = await fetch('/api/auth/register', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ email, authHash })
			});

			const data = await res.json();
			if (!res.ok) throw new Error(data.error || 'Gagal mendaftar');

			alert('Registrasi berhasil! Kunci utama telah diamankan. Silakan login.');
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

<div class="flex min-h-[calc(100vh-64px-100px)] items-center justify-center py-12 px-6">
	<!-- Main Registration Card -->
	<div
		class="relative w-full max-w-md overflow-hidden rounded-2xl bg-[var(--color-brand-surface-card)] p-8 shadow-sm border border-[var(--color-brand-hairline)]"
	>
		<!-- Gamification Video Background (absolute behind text, or positioned absolutely inside card) -->
		<!-- We will place it top right corner playfully, or full background with low opacity -->
		<video
			bind:this={videoElement}
			src={coinVideo}
			muted
			loop
			playsinline
			preload="none"
			class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-1000 mix-blend-overlay"
			class:opacity-40={isStrong}
		></video>

		<div class="relative z-10">
			<h1 class="font-display text-3xl font-normal tracking-tight text-[var(--color-brand-ink)]">
				Buat Brankas Baru
			</h1>
			<p class="mt-2 text-sm text-[var(--color-brand-muted)]">
				Sandi ini tidak pernah kami ketahui dan <b>tidak bisa di-reset</b>. Jangan sampai lupa!
			</p>

			<form onsubmit={handleRegister} class="mt-8 space-y-5">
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
						placeholder="Gunakan frasa yang panjang..."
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
					<div class="mt-1 text-right text-xs text-[var(--color-brand-muted)] font-medium">
						{passwordStrength < 40 ? 'Lemah' : passwordStrength < 80 ? 'Sedang' : 'Sangat Kuat 🔒'}
					</div>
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
					{isSubmitting ? 'Memproses...' : 'Simpan Master Key'}
				</button>
			</form>

			<div class="mt-6 text-center text-sm text-[var(--color-brand-muted)]">
				Sudah memiliki brankas?
				<a href="/login" class="font-medium text-[var(--color-brand-primary)] hover:underline"
					>Masuk di sini</a
				>
			</div>
		</div>
	</div>
</div>

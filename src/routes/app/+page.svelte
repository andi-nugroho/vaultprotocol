<script lang="ts">
	import { encryptText, decryptText } from '$lib/crypto';
	import { vaultState } from '$lib/state.svelte';
	import { fade, slide } from 'svelte/transition';
	import { onMount } from 'svelte';
	import { goto } from '$app/navigation';

	// ── State ──────────────────────────────────────────────────────────────────
	let password = $state('');
	let inputText = $state('');
	let outputText = $state('');
	let isEncrypting = $state(true);
	let errorMsg = $state('');
	let successMsg = $state('');
	let isProcessing = $state(false);

	let unlockPassword = $state('');
	let unlockError = $state('');

	// Category tagging
	type Category = 'web3' | 'password' | 'note';
	let selectedCategory = $state<Category>('password');

	const CATEGORIES: Record<Category, { icon: string; label: string; labelId: string }> = {
		web3: {
			icon: '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>',
			label: 'Web3 Credentials',
			labelId: 'Kredensial Web3'
		},
		password: {
			icon: '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
			label: 'Account Password',
			labelId: 'Kata Sandi Akun'
		},
		note: {
			icon: '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>',
			label: 'Secure Recovery Note',
			labelId: 'Catatan Pemulihan Aman'
		}
	};

	// Local Vault
	type SavedItem = {
		id: string;
		title: string;
		payload: string;
		category: Category;
		created_at: string;
	};
	let savedItems = $state<SavedItem[]>([]);

	// Cursor glow
	let cursorX = $state(-200);
	let cursorY = $state(-200);

	// ── Helpers ────────────────────────────────────────────────────────────────
	async function getStorageKey(): Promise<string> {
		const hash = await vaultState.ensureStorageHash();
		return `vault_notes_${hash}`;
	}

	async function loadVaultItems() {
		const key = await getStorageKey();
		const stored = localStorage.getItem(key);
		if (stored) {
			try {
				savedItems = JSON.parse(stored);
			} catch {
				savedItems = [];
			}
		} else {
			savedItems = [];
		}
	}

	// ── Save to Vault ──────────────────────────────────────────────────────────
	async function saveToLocalVault() {
		if (!outputText || !isEncrypting) return;
		const cat = CATEGORIES[selectedCategory];
		const newItem: SavedItem = {
			id: crypto.randomUUID(),
			title: `${vaultState.lang === 'ID' ? cat.labelId : cat.label} #${savedItems.length + 1}`,
			payload: outputText,
			category: selectedCategory,
			created_at: new Date().toISOString()
		};
		const updated = [...savedItems, newItem];
		const key = await getStorageKey();
		localStorage.setItem(key, JSON.stringify(updated));
		savedItems = updated;
		goto('/app/dashboard');
	}

	// ── Unlock ─────────────────────────────────────────────────────────────────
	function handleUnlock() {
		unlockError = '';
		if (!unlockPassword.trim()) {
			unlockError =
				vaultState.lang === 'ID' ? 'Password tidak boleh kosong!' : 'Password cannot be empty!';
			return;
		}
		vaultState.sessionKey = unlockPassword;
		unlockPassword = '';
		loadVaultItems();
	}

	// ── Encrypt / Decrypt ──────────────────────────────────────────────────────
	async function handleTextProcess() {
		errorMsg = '';
		successMsg = '';

		const effectivePassword = vaultState.sessionKey || password;
		if (!effectivePassword) {
			errorMsg =
				vaultState.lang === 'ID' ? 'Password tidak boleh kosong!' : 'Password cannot be empty!';
			return;
		}
		if (!inputText.trim()) {
			errorMsg = vaultState.lang === 'ID' ? 'Teks tidak boleh kosong!' : 'Text cannot be empty!';
			return;
		}

		isProcessing = true;
		try {
			if (isEncrypting) {
				outputText = await encryptText(inputText, effectivePassword);
				successMsg = vaultState.lang === 'ID' ? 'Enkripsi berhasil! ✓' : 'Encryption successful! ✓';
			} else {
				outputText = await decryptText(inputText, effectivePassword);
				successMsg = vaultState.lang === 'ID' ? 'Dekripsi berhasil! ✓' : 'Decryption successful! ✓';
			}
		} catch (e: unknown) {
			errorMsg = e instanceof Error ? e.message : 'Terjadi kesalahan saat memproses data.';
			outputText = '';
		} finally {
			isProcessing = false;
		}
	}

	function copyToClipboard() {
		if (outputText) {
			navigator.clipboard.writeText(outputText);
			successMsg = vaultState.lang === 'ID' ? 'Disalin ke clipboard!' : 'Copied to clipboard!';
			setTimeout(() => {
				successMsg = '';
			}, 3000);
		}
	}

	// ── Lifecycle & Effects ───────────────────────────────────────────────────
	$effect(() => {
		// When the vault is locked (e.g. from the dashboard or timeout),
		// ensure all sensitive data inside this component's memory is wiped clean.
		if (!vaultState.isUnlocked) {
			inputText = '';
			outputText = '';
			errorMsg = '';
			successMsg = '';
			savedItems = [];
		}
	});

	onMount(() => {
		if (vaultState.isUnlocked) {
			loadVaultItems();
		}

		// Handle pending decrypt payload from dashboard click
		if (vaultState.pendingDecryptPayload) {
			isEncrypting = false;
			inputText = vaultState.pendingDecryptPayload;
			vaultState.pendingDecryptPayload = null;
			if (vaultState.isUnlocked) {
				setTimeout(() => {
					handleTextProcess();
				}, 150);
			}
		}

		const handleMouseMove = (e: MouseEvent) => {
			cursorX = e.clientX;
			cursorY = e.clientY;
		};
		window.addEventListener('mousemove', handleMouseMove);
		return () => window.removeEventListener('mousemove', handleMouseMove);
	});
</script>

<svelte:head>
	<title>Vault App — Personal Key Management | VaultProtocol</title>
	<meta
		name="description"
		content="A zero-knowledge, non-custodial vault for Passwords, Cryptographic Private Keys, Web3 Seed Phrases, and Sensitive Files."
	/>
</svelte:head>

<!-- Cursor Glow Orb -->
<div
	class="pointer-events-none fixed z-[999] h-64 w-64 rounded-full opacity-20 blur-3xl transition-transform duration-150 ease-out"
	style="background: radial-gradient(circle, #cc785c 0%, #b8664c 40%, transparent 70%); transform: translate({cursorX -
		128}px, {cursorY - 128}px);"
></div>

<div class="relative mx-auto w-full max-w-5xl px-6 py-12 lg:px-12">
	<!-- Header -->
	<div class="mb-6 text-center">
		<h1
			class="font-display text-4xl font-bold tracking-tight text-white md:text-5xl lg:text-6xl leading-[1.1]"
		>
			{vaultState.lang === 'ID' ? 'Enkripsi Waktu Nyata' : 'Real-time Encryption Vault'}
		</h1>
		<p class="mt-4 text-lg text-white/60 max-w-2xl mx-auto leading-relaxed">
			{vaultState.lang === 'ID'
				? 'Brankas zero-knowledge, non-custodial untuk mengamankan Kata Sandi, Private Key Kriptografi, Seed Phrase Web3, dan File Sensitif Anda.'
				: 'A zero-knowledge, non-custodial vault engineered to secure your Passwords, Cryptographic Private Keys, Web3 Seed Phrases, and Sensitive Files.'}
		</p>
	</div>

	<div class="flex justify-center mb-12">
		<div
			class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#cc785c]/10 border border-[#cc785c]/25 text-sm text-[#b8664c] font-medium"
		>
			<svg
				xmlns="http://www.w3.org/2000/svg"
				width="16"
				height="16"
				viewBox="0 0 24 24"
				fill="none"
				stroke="currentColor"
				stroke-width="2.5"
				stroke-linecap="round"
				stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /></svg
			>
			{vaultState.lang === 'ID'
				? 'Non-Custodial & Stateless — Data Anda tidak pernah disimpan di server kami.'
				: 'Non-Custodial & Stateless — Your data is never stored on our servers.'}
		</div>
	</div>

	{#if !vaultState.isUnlocked}
		<!-- ── Lock Screen Card (Two Columns inside card) ───────────────────── -->
		<div
			class="max-w-4xl mx-auto bg-[#141414] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden"
			transition:slide
		>
			<div class="grid grid-cols-1 md:grid-cols-2">
				<!-- Left Side: Video -->
				<div class="hidden md:block relative bg-black border-r border-white/5 overflow-hidden">
					<!-- Inner Glow Overlay -->
					<div
						class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent z-10 pointer-events-none"
					></div>
					<video
						src="/videos/Coin-Falling3.webm"
						preload="auto"
						autoplay
						loop
						muted
						playsinline
						class="absolute inset-0 w-full h-full object-cover z-0 opacity-80"
					></video>
				</div>

				<!-- Right Side: Lock Form -->
				<div class="p-8 md:p-12 flex flex-col justify-center text-center relative overflow-hidden">
					<div
						class="w-16 h-16 bg-[#cc785c]/10 text-[#cc785c] border border-[#cc785c]/20 rounded-2xl flex items-center justify-center mx-auto mb-6 relative z-10"
					>
						<svg
							xmlns="http://www.w3.org/2000/svg"
							width="28"
							height="28"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="2"
							stroke-linecap="round"
							stroke-linejoin="round"
							><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
								d="M7 11V7a5 5 0 0 1 10 0v4"
							/></svg
						>
					</div>
					<h2 class="text-2xl font-bold text-white mb-2 relative z-10">
						{vaultState.lang === 'ID' ? 'Buka Brankas Anda' : 'Unlock Your Vault'}
					</h2>
					<p class="text-white/40 text-sm mb-8 relative z-10">
						{vaultState.lang === 'ID'
							? 'Masukkan Master Password. Kunci hanya tersimpan di RAM browser, tidak pernah dikirim ke server.'
							: 'Enter your Master Password. Key lives only in browser RAM — never sent to any server.'}
					</p>
					<form
						onsubmit={(e) => {
							e.preventDefault();
							handleUnlock();
						}}
						class="flex flex-col gap-4 relative z-10"
					>
						<input
							type="password"
							bind:value={unlockPassword}
							placeholder="••••••••••••"
							class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3.5 text-white placeholder-white/20 focus:outline-none focus:border-[#cc785c]/50 focus:bg-[#cc785c]/5 transition-all font-mono text-center text-lg tracking-widest shadow-inner"
						/>
						{#if unlockError}
							<p class="text-red-400 text-sm font-medium">{unlockError}</p>
						{/if}
						<button
							type="submit"
							class="w-full bg-[#cc785c] hover:bg-[#b8664c] text-white font-bold py-3.5 px-6 rounded-xl transition-all shadow-[0_0_20px_rgba(204,120,92,0.3)] hover:shadow-[0_0_30px_rgba(204,120,92,0.5)] hover:-translate-y-0.5 mt-2"
						>
							{vaultState.lang === 'ID' ? 'Buka Brankas' : 'Unlock Vault'}
						</button>
					</form>
				</div>
			</div>
		</div>
	{:else}
		<!-- ── Mode Switcher ─────────────────────────────────────────────────── -->
		<div class="flex justify-center mb-8">
			<div
				class="bg-[var(--color-brand-surface-card)] p-1 rounded-full border border-[var(--color-brand-hairline)] flex shadow-sm"
			>
				<button
					class="px-6 py-2 rounded-full text-sm font-bold transition-all {isEncrypting
						? 'bg-[#cc785c] text-white shadow-md'
						: 'text-[#cc785c] hover:bg-[#cc785c]/10'}"
					onclick={() => {
						isEncrypting = true;
						outputText = '';
						errorMsg = '';
					}}
				>
					{vaultState.lang === 'ID' ? 'Enkripsi Teks' : 'Encrypt Text'}
				</button>
				<button
					class="px-6 py-2 rounded-full text-sm font-bold transition-all {!isEncrypting
						? 'bg-[#cc785c] text-white shadow-md'
						: 'text-[#cc785c] hover:bg-[#cc785c]/10'}"
					onclick={() => {
						isEncrypting = false;
						outputText = '';
						errorMsg = '';
					}}
				>
					{vaultState.lang === 'ID' ? 'Dekripsi Teks' : 'Decrypt Text'}
				</button>
			</div>
		</div>

		<!-- ── Editor Grid ───────────────────────────────────────────────────── -->
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
			<!-- Input Card -->
			<div
				class="bg-[#181715] rounded-3xl p-6 md:p-8 shadow-2xl flex flex-col relative overflow-hidden"
			>
				<!-- Window chrome -->
				<div class="flex gap-2 mb-6">
					<div class="w-3 h-3 rounded-full bg-red-500/80"></div>
					<div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
					<div class="w-3 h-3 rounded-full bg-green-500/80"></div>
				</div>

				<div class="flex flex-col flex-grow gap-5">
					<!-- Master Password (locked to RAM) -->
					<div class="space-y-2">
						<label for="password" class="text-sm font-medium text-white/70">
							{vaultState.lang === 'ID' ? 'Master Password (Kunci)' : 'Master Password (Key)'}
						</label>
						<div class="relative">
							<input
								type="password"
								id="password"
								bind:value={vaultState.sessionKey}
								readonly
								placeholder="••••••••••••"
								class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white/50 placeholder-white/30 focus:outline-none transition-all font-mono cursor-not-allowed pr-32"
							/>
							<span
								class="absolute right-3 top-3 text-xs bg-[#cc785c]/20 text-[#cc785c] font-bold px-2 py-0.5 rounded-full"
								>RAM</span
							>
						</div>
					</div>

					<!-- Category selector (only in Encrypt mode) -->
					{#if isEncrypting}
						<div class="space-y-2" transition:fade>
							<span class="block text-sm font-medium text-white/70">
								{vaultState.lang === 'ID' ? 'Kategori Catatan' : 'Note Category'}
							</span>
							<div class="flex flex-wrap gap-2">
								{#each Object.entries(CATEGORIES) as [key, cat] (key)}
									<button
										onclick={() => (selectedCategory = key as Category)}
										class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-medium border transition-all {selectedCategory ===
										key
											? 'bg-[#cc785c] border-[#cc785c] text-white shadow-md'
											: 'bg-white/5 border-white/10 text-white/60 hover:border-white/30'}"
									>
										<span class="flex items-center justify-center opacity-80">
											<!-- eslint-disable-next-line svelte/no-at-html-tags -->
											{@html cat.icon}
										</span>
										{vaultState.lang === 'ID' ? cat.labelId : cat.label}
									</button>
								{/each}
							</div>
						</div>
					{/if}

					<!-- Text input -->
					<div class="space-y-2 flex-grow flex flex-col">
						<label for="input-text" class="text-sm font-medium text-white/70">
							{vaultState.lang === 'ID'
								? isEncrypting
									? 'Pesan Rahasia (Plaintext)'
									: 'Teks Terenkripsi (Ciphertext Base64)'
								: isEncrypting
									? 'Secret Message (Plaintext)'
									: 'Encrypted Text (Ciphertext Base64)'}
						</label>
						<textarea
							id="input-text"
							bind:value={inputText}
							placeholder={isEncrypting
								? vaultState.lang === 'ID'
									? 'Ketik pesan, private key, seed phrase...'
									: 'Type your message, private key, seed phrase...'
								: vaultState.lang === 'ID'
									? 'Tempel teks Base64 di sini...'
									: 'Paste Base64 ciphertext here...'}
							class="w-full flex-grow bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-[#cc785c] focus:border-transparent transition-all font-mono resize-none min-h-[150px]"
						></textarea>
					</div>

					<!-- Process button -->
					<button
						onclick={handleTextProcess}
						disabled={isProcessing}
						class="w-full mt-2 bg-[#cc785c] hover:bg-[#b8664c] text-white font-bold py-3 px-6 rounded-xl transition-all shadow-[0_4px_14px_0_rgba(204,120,92,0.39)] hover:shadow-[0_6px_20px_rgba(204,120,92,0.23)] hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
					>
						{#if isProcessing}
							<svg
								class="animate-spin h-5 w-5"
								xmlns="http://www.w3.org/2000/svg"
								fill="none"
								viewBox="0 0 24 24"
							>
								<circle
									class="opacity-25"
									cx="12"
									cy="12"
									r="10"
									stroke="currentColor"
									stroke-width="4"
								></circle>
								<path
									class="opacity-75"
									fill="currentColor"
									d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
								></path>
							</svg>
							{vaultState.lang === 'ID' ? 'Memproses...' : 'Processing...'}
						{:else}
							<svg
								xmlns="http://www.w3.org/2000/svg"
								width="20"
								height="20"
								viewBox="0 0 24 24"
								fill="none"
								stroke="currentColor"
								stroke-width="2"
								stroke-linecap="round"
								stroke-linejoin="round"
							>
								{#if isEncrypting}
									<rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
										d="M7 11V7a5 5 0 0 1 10 0v4"
									/>
								{:else}
									<rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
										d="M7 11V7a5 5 0 0 1 9.9-1"
									/>
								{/if}
							</svg>
							{isEncrypting
								? vaultState.lang === 'ID'
									? 'Enkripsi Teks'
									: 'Encrypt Text'
								: vaultState.lang === 'ID'
									? 'Dekripsi Teks'
									: 'Decrypt Text'}
						{/if}
					</button>
				</div>
			</div>

			<!-- Output Card -->
			<div
				class="bg-[#181715] rounded-3xl p-6 md:p-8 shadow-2xl border border-white/10 flex flex-col relative overflow-hidden"
			>
				<!-- Error -->
				{#if errorMsg}
					<div
						transition:slide
						class="mb-4 p-4 bg-red-500/10 border border-red-500/30 text-red-400 rounded-xl text-sm font-medium flex items-start gap-3"
					>
						<svg
							xmlns="http://www.w3.org/2000/svg"
							width="18"
							height="18"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="2"
							class="shrink-0 mt-0.5"
							><circle cx="12" cy="12" r="10" /><line x1="12" x2="12" y1="8" y2="12" /><line
								x1="12"
								x2="12.01"
								y1="16"
								y2="16"
							/></svg
						>
						{errorMsg}
					</div>
				{/if}

				<!-- Success -->
				{#if successMsg}
					<div
						transition:slide
						class="mb-4 p-4 bg-green-500/10 border border-green-500/30 text-green-400 rounded-xl text-sm font-medium flex items-start gap-3"
					>
						<svg
							xmlns="http://www.w3.org/2000/svg"
							width="18"
							height="18"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="2"
							class="shrink-0 mt-0.5"
							><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" /><polyline
								points="22 4 12 14.01 9 11.01"
							/></svg
						>
						{successMsg}
					</div>
				{/if}

				<!-- Output area -->
				<div class="space-y-2 flex-grow flex flex-col">
					<div class="flex items-center justify-between">
						<label for="output-text" class="text-sm font-bold text-white/70">
							{vaultState.lang === 'ID' ? 'Hasil (Output)' : 'Result (Output)'}
						</label>
						{#if outputText}
							<button
								onclick={copyToClipboard}
								class="text-[#cc785c] hover:text-[#b8664c] text-sm font-medium flex items-center gap-1 transition-colors"
							>
								<svg
									xmlns="http://www.w3.org/2000/svg"
									width="15"
									height="15"
									viewBox="0 0 24 24"
									fill="none"
									stroke="currentColor"
									stroke-width="2"
									stroke-linecap="round"
									stroke-linejoin="round"
									><rect width="14" height="14" x="8" y="8" rx="2" ry="2" /><path
										d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"
									/></svg
								>
								{vaultState.lang === 'ID' ? 'Salin' : 'Copy'}
							</button>
						{/if}
					</div>
					<textarea
						id="output-text"
						readonly
						value={outputText}
						placeholder={vaultState.lang === 'ID'
							? 'Hasil akan muncul di sini...'
							: 'Result will appear here...'}
						class="w-full flex-grow bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none transition-all font-mono resize-none min-h-[150px] placeholder-white/20"
					></textarea>
				</div>

				<!-- Save button (encrypt mode only) -->
				{#if outputText && isEncrypting}
					<button
						onclick={saveToLocalVault}
						class="w-full mt-4 bg-white/10 hover:bg-[#cc785c]/20 border border-white/10 hover:border-[#cc785c]/40 text-white hover:text-[#cc785c] font-bold py-3 px-6 rounded-xl transition-all flex items-center justify-center gap-2"
					>
						<svg
							xmlns="http://www.w3.org/2000/svg"
							width="18"
							height="18"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="2"
							stroke-linecap="round"
							stroke-linejoin="round"
							><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" /><polyline
								points="17 21 17 13 7 13 7 21"
							/><polyline points="7 3 7 8 15 8" /></svg
						>
						{vaultState.lang === 'ID' ? 'Simpan ke Brankas Lokal' : 'Save to Local Vault'}
					</button>
				{/if}

				<!-- Info footer -->
				{#if outputText}
					<div
						transition:fade
						class="mt-4 p-3 bg-white/5 rounded-xl border border-white/10 text-xs text-white/50"
					>
						{#if isEncrypting}
							<span class="font-bold text-white/80">Info:</span> AES-256-GCM · Salt (16-byte) + IV (12-byte)
							· Zero-Knowledge
						{:else}
							<span class="font-bold text-white/80">Info:</span> Dekripsi berhasil diverifikasi secara
							kriptografis.
						{/if}
					</div>
				{/if}
			</div>
		</div>

		<!-- ── File Encryption ─────────────────────────────────────────────── -->
		<div class="mt-16 bg-[#181715] rounded-3xl p-8 shadow-2xl border border-white/10">
			<div class="text-center mb-8">
				<h2 class="font-display text-2xl font-bold text-white">
					{vaultState.lang === 'ID'
						? 'Enkripsi File (Server-Side)'
						: 'File Encryption (Server-Side)'}
				</h2>
				<p class="text-white/60 mt-2">
					{vaultState.lang === 'ID'
						? 'Amankan file menggunakan pemrosesan buffer AES-256 di sisi server.'
						: 'Secure files using AES-256 server-side buffer processing.'}
				</p>
			</div>

			<form
				method="POST"
				action="/api/file"
				enctype="multipart/form-data"
				class="max-w-xl mx-auto flex flex-col gap-5"
			>
				<div class="space-y-2">
					<label for="file-password" class="text-sm font-bold text-white/70">
						{vaultState.lang === 'ID'
							? 'Master Password (Kunci File)'
							: 'Master Password (File Key)'}
					</label>
					<input
						type="password"
						name="password"
						id="file-password"
						required
						placeholder="••••••••••••"
						class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-[#cc785c] focus:border-transparent transition-all font-mono"
					/>
				</div>

				<div class="space-y-2">
					<label for="file-upload" class="text-sm font-bold text-white/70">
						{vaultState.lang === 'ID' ? 'Unggah File (Maks 10MB)' : 'Upload File (Max 10MB)'}
					</label>
					<div
						class="border-2 border-dashed border-white/20 hover:border-[#cc785c] bg-white/5 rounded-xl p-8 text-center transition-colors"
					>
						<input
							type="file"
							name="file"
							id="file-upload"
							required
							class="w-full text-sm text-white/60 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#cc785c] file:text-white hover:file:bg-[#b8664c] transition-all cursor-pointer"
						/>
					</div>
				</div>

				<div class="flex gap-4">
					<button
						type="submit"
						name="action"
						value="encrypt"
						class="flex-1 bg-[#cc785c] hover:bg-[#b8664c] text-white font-bold py-3 px-6 rounded-xl transition-all shadow-[0_4px_14px_0_rgba(204,120,92,0.39)] hover:-translate-y-0.5"
					>
						{vaultState.lang === 'ID' ? 'Amankan File (.enc)' : 'Secure File (.enc)'}
					</button>
					<button
						type="submit"
						name="action"
						value="decrypt"
						class="flex-1 bg-white/10 hover:bg-white/20 text-white border border-white/20 font-bold py-3 px-6 rounded-xl transition-all"
					>
						{vaultState.lang === 'ID' ? 'Buka File' : 'Decrypt File'}
					</button>
				</div>
			</form>
		</div>
	{/if}
</div>

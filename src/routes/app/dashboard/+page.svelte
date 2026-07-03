<script lang="ts">
	import { vaultState } from '$lib/state.svelte';
	import { decryptText } from '$lib/crypto';
	import { onMount, onDestroy } from 'svelte';
	import { goto } from '$app/navigation';
	import { fade } from 'svelte/transition';

	type Category = 'web3' | 'password' | 'note' | 'all';
	type SavedItem = {
		id: string;
		title: string;
		payload: string;
		category: 'web3' | 'password' | 'note';
		created_at: string;
	};
	type DecryptedItem = SavedItem & { decryptedPreview: string; decryptFailed: boolean };

	let savedItems = $state<SavedItem[]>([]);
	let decryptedItems = $state<DecryptedItem[]>([]);
	let isInitializing = $state(true);
	let activeFilter = $state<Category>('all');
	let sidebarOpen = $state(false);
	let searchQuery = $state('');

	const CATS: Record<
		string,
		{ icon: string; label: string; labelId: string; color: string; bg: string }
	> = {
		all: {
			icon: '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9h16"/><path d="M4 15h16"/><path d="M10 3L8 21"/><path d="M16 3l-2 18"/></svg>',
			label: 'All Notes',
			labelId: 'Semua Catatan',
			color: 'text-white/80',
			bg: 'bg-white/8'
		},
		web3: {
			icon: '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>',
			label: 'Web3 Credentials',
			labelId: 'Kredensial Web3',
			color: 'text-violet-400',
			bg: 'bg-violet-500/12'
		},
		password: {
			icon: '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
			label: 'Account Passwords',
			labelId: 'Kata Sandi Akun',
			color: 'text-sky-400',
			bg: 'bg-sky-500/12'
		},
		note: {
			icon: '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>',
			label: 'Recovery Notes',
			labelId: 'Catatan Pemulihan',
			color: 'text-emerald-400',
			bg: 'bg-emerald-500/12'
		}
	};

	async function getStorageKey() {
		const hash = await vaultState.ensureStorageHash();
		return `vault_notes_${hash}`;
	}

	async function loadAndDecrypt() {
		if (!vaultState.isUnlocked || !vaultState.sessionKey) {
			isInitializing = false;
			return;
		}
		const key = await getStorageKey();
		const stored = localStorage.getItem(key);
		if (!stored) {
			decryptedItems = [];
			isInitializing = false;
			return;
		}
		try {
			savedItems = JSON.parse(stored);
		} catch {
			savedItems = [];
			isInitializing = false;
			return;
		}

		const results: DecryptedItem[] = [];
		for (const item of savedItems) {
			try {
				const plain = await decryptText(item.payload, vaultState.sessionKey!);
				results.push({
					...item,
					decryptedPreview: plain.substring(0, 90) + (plain.length > 90 ? '…' : ''),
					decryptFailed: false
				});
			} catch {
				results.push({
					...item,
					decryptedPreview: '[Wrong key — cannot decrypt]',
					decryptFailed: true
				});
			}
		}
		decryptedItems = results.reverse();
		isInitializing = false;
	}

	async function deleteItem(id: string) {
		savedItems = savedItems.filter((i) => i.id !== id);
		decryptedItems = decryptedItems.filter((i) => i.id !== id);
		const key = await getStorageKey();
		localStorage.setItem(key, JSON.stringify(savedItems));
	}

	function handleItemClick(item: DecryptedItem) {
		vaultState.pendingDecryptPayload = item.payload;
		goto('/app');
	}

	let filtered = $derived(
		decryptedItems.filter((item) => {
			const matchCat = activeFilter === 'all' || item.category === activeFilter;
			const q = searchQuery.toLowerCase();
			return (
				matchCat &&
				(!q ||
					item.title.toLowerCase().includes(q) ||
					item.decryptedPreview.toLowerCase().includes(q))
			);
		})
	);

	let counts = $derived({
		all: decryptedItems.length,
		web3: decryptedItems.filter((i) => i.category === 'web3').length,
		password: decryptedItems.filter((i) => i.category === 'password').length,
		note: decryptedItems.filter((i) => i.category === 'note').length
	});

	onMount(() => {
		if (!vaultState.isUnlocked) {
			goto('/app');
			return;
		}
		loadAndDecrypt();

		// Prevent body scroll only while on this page
		document.body.style.overflow = 'hidden';
	});

	onDestroy(() => {
		if (typeof document !== 'undefined') {
			document.body.style.overflow = '';
		}
	});
</script>

<svelte:head>
	<title>My Vault | VaultProtocol</title>
</svelte:head>

{#if vaultState.isUnlocked}
	<!-- Full-screen shell, completely independent of global TopNav -->
	<div class="h-screen w-screen flex flex-col bg-[#0e0d0c] overflow-hidden">
		<!-- ═══════════ TOP NAVBAR ═══════════ -->
		<header
			class="h-14 shrink-0 flex items-center gap-3 px-4 border-b border-white/8 bg-[#131110]/95 backdrop-blur-xl z-50"
		>
			<!-- Mobile sidebar toggle -->
			<button
				class="lg:hidden w-8 h-8 grid place-items-center rounded-lg text-white/50 hover:text-white hover:bg-white/8 transition-all shrink-0"
				onclick={() => (sidebarOpen = !sidebarOpen)}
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
				>
					{#if sidebarOpen}<line x1="18" y1="6" x2="6" y2="18" /><line
							x1="6"
							y1="6"
							x2="18"
							y2="18"
						/>
					{:else}<line x1="3" y1="8" x2="21" y2="8" /><line x1="3" y1="16" x2="21" y2="16" />{/if}
				</svg>
			</button>

			<!-- Logo -->
			<a href="/" class="flex items-center gap-2 shrink-0 mr-2">
				<div class="w-7 h-7 rounded-lg bg-[#cc785c]/20 grid place-items-center">
					<svg
						xmlns="http://www.w3.org/2000/svg"
						width="14"
						height="14"
						viewBox="0 0 24 24"
						fill="none"
						stroke="#cc785c"
						stroke-width="2.5"
						stroke-linecap="round"
						stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /></svg
					>
				</div>
				<span class="hidden sm:block text-sm font-bold text-white/90 tracking-tight"
					>VaultProtocol</span
				>
			</a>

			<!-- Breadcrumb -->
			<div class="hidden sm:flex items-center gap-1.5 text-xs text-white/35">
				<a href="/app" class="hover:text-white/70 transition-colors">App</a>
				<svg
					xmlns="http://www.w3.org/2000/svg"
					width="12"
					height="12"
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="2"><path d="m9 18 6-6-6-6" /></svg
				>
				<span class="text-white/60 font-medium">My Vault</span>
			</div>

			<!-- Search (center, grows) -->
			<div class="flex-1 max-w-sm mx-auto">
				<div class="relative">
					<svg
						xmlns="http://www.w3.org/2000/svg"
						width="14"
						height="14"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						class="absolute left-3 top-1/2 -translate-y-1/2 text-white/25 pointer-events-none"
						><circle cx="11" cy="11" r="8" /><path d="m21 21-4.35-4.35" /></svg
					>
					<input
						type="text"
						bind:value={searchQuery}
						placeholder={vaultState.lang === 'ID' ? 'Cari catatan...' : 'Search notes...'}
						class="w-full h-8 bg-white/5 border border-white/10 rounded-lg pl-8 pr-3 text-sm text-white placeholder-white/25 focus:outline-none focus:ring-1 focus:ring-[#cc785c]/60 focus:border-[#cc785c]/40 transition-all"
					/>
				</div>
			</div>

			<!-- Right actions -->
			<div class="flex items-center gap-2 shrink-0 ml-auto">
				<a
					href="/app"
					class="hidden sm:flex items-center gap-1.5 h-8 px-3.5 bg-[#cc785c] hover:bg-[#b8664c] text-white text-xs font-bold rounded-lg transition-all shadow-[0_2px_10px_rgba(204,120,92,0.45)] hover:-translate-y-px"
				>
					<svg
						xmlns="http://www.w3.org/2000/svg"
						width="13"
						height="13"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2.5"><path d="M12 5v14" /><path d="M5 12h14" /></svg
					>
					{vaultState.lang === 'ID' ? 'Enkripsi Baru' : 'New Note'}
				</a>
				<button
					onclick={() => {
						vaultState.lock();
						goto('/app');
					}}
					class="hidden sm:flex items-center gap-1.5 h-8 px-3 bg-red-500/10 hover:bg-red-500/20 text-red-400 text-xs font-semibold rounded-lg border border-red-500/20 transition-all"
				>
					<svg
						xmlns="http://www.w3.org/2000/svg"
						width="12"
						height="12"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
							d="M7 11V7a5 5 0 0 1 10 0v4"
						/></svg
					>
					Lock
				</button>
			</div>
		</header>

		<!-- ═══════════ BODY (sidebar + main) ═══════════ -->
		<div class="flex flex-1 min-h-0">
			<!-- Mobile overlay -->
			{#if sidebarOpen}
				<button
					aria-label="Close sidebar"
					class="lg:hidden fixed inset-0 z-30 bg-black/65 backdrop-blur-sm block w-full h-full cursor-default border-none outline-none"
					transition:fade={{ duration: 150 }}
					onclick={() => (sidebarOpen = false)}
				></button>
			{/if}

			<!-- ═══ SIDEBAR ═══ -->
			<aside
				class="
			fixed top-14 bottom-0 left-0 z-40 w-60 flex flex-col bg-[#131110] border-r border-white/8
			transition-transform duration-300 ease-in-out will-change-transform
			{sidebarOpen ? 'translate-x-0' : '-translate-x-full'}
			lg:relative lg:top-auto lg:bottom-auto lg:translate-x-0 lg:flex lg:shrink-0
		"
			>
				<!-- Sidebar inner scroll -->
				<div class="flex flex-col flex-1 overflow-y-auto py-4 gap-6">
					<!-- Session pill -->
					<div
						class="mx-3 px-3 py-2 rounded-xl bg-[#cc785c]/8 border border-[#cc785c]/15 flex items-center gap-2"
					>
						<div class="w-1.5 h-1.5 rounded-full bg-[#cc785c] animate-pulse shrink-0"></div>
						<div>
							<p class="text-[10px] font-bold text-[#cc785c]/80 uppercase tracking-widest">
								Session Active
							</p>
							<p class="text-[9px] text-white/30">RAM-only · Zero-Knowledge</p>
						</div>
					</div>

					<!-- Category nav -->
					<nav class="px-3 space-y-0.5">
						<p class="px-2 mb-2 text-[9px] font-bold uppercase tracking-widest text-white/25">
							{vaultState.lang === 'ID' ? 'Filter Kategori' : 'Categories'}
						</p>
						{#each Object.entries(CATS) as [key, cat] (key)}
							<button
								onclick={() => {
									activeFilter = key as Category;
									sidebarOpen = false;
								}}
								class="
								w-full flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition-all border
								{activeFilter === key
									? 'bg-[#cc785c]/12 text-[#cc785c] border-[#cc785c]/20'
									: 'text-white/55 hover:text-white/90 hover:bg-white/5 border-transparent'}
							"
							>
								<span class="flex items-center gap-2.5 min-w-0">
									<span class="text-base leading-none shrink-0 flex items-center justify-center">
										<!-- eslint-disable-next-line svelte/no-at-html-tags -->
										{@html cat.icon}</span
									>
									<span class="truncate">{vaultState.lang === 'ID' ? cat.labelId : cat.label}</span>
								</span>
								<span
									class="
								shrink-0 text-[10px] font-bold min-w-[1.25rem] text-center px-1.5 py-0.5 rounded-md
								{activeFilter === key ? 'bg-[#cc785c]/25 text-[#cc785c]' : 'bg-white/8 text-white/35'}
							"
								>
									{counts[key as keyof typeof counts] ?? 0}
								</span>
							</button>
						{/each}
					</nav>

					<!-- Bottom links -->
					<div class="px-3 mt-auto space-y-0.5 border-t border-white/6 pt-4">
						<a
							href="/app"
							class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm text-white/50 hover:text-white/90 hover:bg-white/5 transition-all"
							onclick={() => (sidebarOpen = false)}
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
								><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
									d="M7 11V7a5 5 0 0 1 10 0v4"
								/></svg
							>
							{vaultState.lang === 'ID' ? 'Enkripsi Baru' : 'New Encryption'}
						</a>
						<button
							onclick={() => {
								vaultState.lock();
								goto('/app');
							}}
							class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm text-red-400/80 hover:text-red-400 hover:bg-red-500/8 transition-all"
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
								><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
									d="M7 11V7a5 5 0 0 1 10 0v4"
								/></svg
							>
							{vaultState.lang === 'ID' ? 'Kunci Brankas' : 'Lock Vault'}
						</button>
					</div>
				</div>
			</aside>

			<!-- ═══ MAIN CONTENT ═══ -->
			<main class="flex-1 overflow-y-auto p-5 md:p-7 min-w-0">
				<!-- Page heading -->
				<div class="flex items-center justify-between mb-6">
					<div>
						<h1 class="text-xl font-bold text-white flex items-center gap-2">
							<span class="flex items-center justify-center">
								<!-- eslint-disable-next-line svelte/no-at-html-tags -->
								{@html CATS[activeFilter]?.icon}
							</span>
							{vaultState.lang === 'ID' ? CATS[activeFilter]?.labelId : CATS[activeFilter]?.label}
						</h1>
						<p class="text-xs text-white/35 mt-0.5">
							{filtered.length}
							{filtered.length === 1
								? vaultState.lang === 'ID'
									? 'catatan'
									: 'note'
								: vaultState.lang === 'ID'
									? 'catatan'
									: 'notes'}
							{searchQuery ? `· "${searchQuery}"` : ''}
						</p>
					</div>
					<!-- Mobile new note shortcut -->
					<a
						href="/app"
						class="sm:hidden flex items-center gap-1 h-8 px-3 bg-[#cc785c] text-white text-xs font-bold rounded-lg shadow-[0_2px_10px_rgba(204,120,92,0.4)]"
					>
						<svg
							xmlns="http://www.w3.org/2000/svg"
							width="13"
							height="13"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="2.5"><path d="M12 5v14" /><path d="M5 12h14" /></svg
						>
						{vaultState.lang === 'ID' ? 'Baru' : 'New'}
					</a>
				</div>

				{#if isInitializing}
					<div class="flex items-center justify-center py-24">
						<svg
							class="animate-spin h-8 w-8 text-[#cc785c]/50"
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
								d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
							></path>
						</svg>
					</div>
				{:else if filtered.length === 0}
					<!-- Empty state -->
					<div class="flex flex-col items-center justify-center py-20 text-center" in:fade>
						<div
							class="w-18 h-18 w-[4.5rem] h-[4.5rem] rounded-2xl bg-white/4 border border-white/8 grid place-items-center mb-5"
						>
							{#if searchQuery}
								<svg
									xmlns="http://www.w3.org/2000/svg"
									width="28"
									height="28"
									viewBox="0 0 24 24"
									fill="none"
									stroke="currentColor"
									stroke-width="1.5"
									class="text-white/20"
									><circle cx="11" cy="11" r="8" /><path d="m21 21-4.35-4.35" /></svg
								>
							{:else}
								<svg
									xmlns="http://www.w3.org/2000/svg"
									width="28"
									height="28"
									viewBox="0 0 24 24"
									fill="none"
									stroke="currentColor"
									stroke-width="1.5"
									class="text-white/20"
									><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
										d="M7 11V7a5 5 0 0 1 10 0v4"
									/></svg
								>
							{/if}
						</div>
						<p class="text-white/45 font-semibold text-sm mb-1">
							{searchQuery
								? vaultState.lang === 'ID'
									? 'Tidak ditemukan'
									: 'No results found'
								: vaultState.lang === 'ID'
									? 'Brankas kosong'
									: 'Vault is empty'}
						</p>
						<p class="text-white/25 text-xs mb-6 max-w-xs">
							{vaultState.lang === 'ID'
								? 'Enkripsi data sensitif Anda dan simpan ke brankas ini.'
								: 'Encrypt your sensitive data and save it to this vault.'}
						</p>
						{#if !searchQuery}
							<a
								href="/app"
								class="flex items-center gap-2 px-5 py-2.5 bg-[#cc785c] hover:bg-[#b8664c] text-white text-sm font-bold rounded-xl transition-all shadow-[0_4px_14px_rgba(204,120,92,0.4)] hover:-translate-y-0.5"
							>
								<svg
									xmlns="http://www.w3.org/2000/svg"
									width="15"
									height="15"
									viewBox="0 0 24 24"
									fill="none"
									stroke="currentColor"
									stroke-width="2.5"><path d="M12 5v14" /><path d="M5 12h14" /></svg
								>
								{vaultState.lang === 'ID' ? 'Buat Catatan Pertama' : 'Create First Note'}
							</a>
						{/if}
					</div>
				{:else}
					<!-- Notes grid -->
					<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
						{#each filtered as item (item.id)}
							<div
								class="group relative bg-[#1a1816] hover:bg-[#1f1d1a] rounded-2xl border border-white/7 hover:border-white/14 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-2xl flex flex-col"
								in:fade={{ duration: 120 }}
							>
								<!-- Card body -->
								<div class="p-5 flex-1">
									<div class="flex items-start justify-between gap-2 mb-3">
										<span
											class="inline-flex items-center gap-1.5 text-[11px] font-semibold px-2.5 py-1 rounded-lg {CATS[
												item.category
											]?.bg} {CATS[item.category]?.color}"
										>
											<span class="flex items-center justify-center">
												<!-- eslint-disable-next-line svelte/no-at-html-tags -->
												{@html CATS[item.category]?.icon}</span
											>
											{vaultState.lang === 'ID'
												? CATS[item.category]?.labelId
												: CATS[item.category]?.label}
										</span>
										<button
											onclick={() => deleteItem(item.id)}
											class="opacity-0 group-hover:opacity-100 shrink-0 w-6 h-6 grid place-items-center rounded-md text-white/25 hover:text-red-400 hover:bg-red-500/10 transition-all"
											aria-label="Delete"
										>
											<svg
												xmlns="http://www.w3.org/2000/svg"
												width="12"
												height="12"
												viewBox="0 0 24 24"
												fill="none"
												stroke="currentColor"
												stroke-width="2.5"
												><path d="M3 6h18" /><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" /><path
													d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"
												/></svg
											>
										</button>
									</div>

									<h3
										class="text-sm font-semibold text-white/85 mb-2.5 truncate group-hover:text-[#cc785c] transition-colors"
									>
										{item.title}
									</h3>

									<p
										class="text-xs font-mono leading-relaxed text-white/38 line-clamp-3 {item.decryptFailed
											? 'text-red-400/50 italic'
											: ''}"
									>
										{item.decryptedPreview}
									</p>
								</div>

								<!-- Card footer -->
								<div
									class="px-5 pb-4 pt-3 border-t border-white/5 flex items-center justify-between"
								>
									<time class="text-[10px] text-white/28 font-medium">
										{new Date(item.created_at).toLocaleDateString(
											vaultState.lang === 'ID' ? 'id-ID' : 'en-US',
											{ day: 'numeric', month: 'short', year: 'numeric' }
										)}
									</time>
									{#if !item.decryptFailed}
										<button
											onclick={() => handleItemClick(item)}
											class="flex items-center gap-1 text-xs font-bold text-[#cc785c] hover:text-[#b8664c] transition-colors"
										>
											{vaultState.lang === 'ID' ? 'Dekripsi' : 'Decrypt'}
											<svg
												xmlns="http://www.w3.org/2000/svg"
												width="11"
												height="11"
												viewBox="0 0 24 24"
												fill="none"
												stroke="currentColor"
												stroke-width="2.5"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg
											>
										</button>
									{/if}
								</div>
							</div>
						{/each}
					</div>
				{/if}
			</main>
		</div>
	</div>
{/if}

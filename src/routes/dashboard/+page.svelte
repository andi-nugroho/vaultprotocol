<script lang="ts">
	import { onMount } from 'svelte';
	import { vaultState } from '$lib/state.svelte';
	import { encryptData, decryptData } from '$lib/utils/crypto';
	import logo from '$lib/assets/logo.svg';

	interface VaultItem {
		id?: string;
		title?: string;
		type?: string;
		content?: string;
		updatedAt?: string | Date;
		encryptedBlob?: string;
		iv?: string;
	}

	// Real state for Vault
	let items = $state<VaultItem[]>([]);
	let activeItem = $state<VaultItem | null>(null);
	let isLoading = $state(true);
	let isSaving = $state(false);

	onMount(async () => {
		if (!vaultState.masterKey) {
			alert(
				vaultState.lang === 'ID'
					? 'Master Key tidak ditemukan di memori. Silakan login kembali.'
					: 'Master Key not found in memory. Please log in again.'
			);
			window.location.href = '/login';
			return;
		}
		await fetchItems();
	});

	function handleLogout() {
		// Hapus kunci dari memori
		vaultState.masterKey = null as never;
		// Arahkan kembali ke halaman awal
		window.location.href = '/';
	}

	async function fetchItems() {
		isLoading = true;
		try {
			const res = await fetch('/api/vault');
			if (res.status === 401) {
				window.location.href = '/login';
				return;
			}
			const data = await res.json();
			if (data.items) {
				// Decrypt all items on the fly
				items = data.items.map((item: VaultItem) => {
					try {
						const decryptedStr = decryptData(item.encryptedBlob!, item.iv!, vaultState.masterKey!);
						const parsed = JSON.parse(decryptedStr);
						return { ...item, ...parsed };
					} catch {
						return {
							...item,
							title: 'Error Decrypting',
							content:
								vaultState.lang === 'ID'
									? 'Kunci salah atau data rusak'
									: 'Wrong key or corrupted data'
						};
					}
				});
				if (items.length > 0) activeItem = items[0];
			}
		} catch {
			console.error('Failed to load items');
		} finally {
			isLoading = false;
		}
	}

	async function addNewItem() {
		if (!vaultState.masterKey) return;

		const newItem = {
			title: vaultState.lang === 'ID' ? 'Catatan Baru' : 'New Note',
			type: 'note',
			content:
				vaultState.lang === 'ID' ? 'Ketik rahasia Anda di sini...' : 'Type your secrets here...'
		};

		const plaintext = JSON.stringify(newItem);
		const { ciphertext, iv } = encryptData(plaintext, vaultState.masterKey);

		isSaving = true;
		try {
			const res = await fetch('/api/vault', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ encryptedBlob: ciphertext, iv })
			});
			if (res.ok) {
				await fetchItems(); // refresh list
			}
		} catch {
			console.error('Failed to save');
		} finally {
			isSaving = false;
		}
	}

	let editorContent = $state('');

	$effect(() => {
		if (activeItem) {
			editorContent = activeItem.content || '';
		}
	});

	async function saveActiveItem() {
		if (!activeItem || !vaultState.masterKey) return;
		const updatedItem = {
			title: activeItem.title,
			type: activeItem.type,
			content: editorContent
		};
		const plaintext = JSON.stringify(updatedItem);
		const { ciphertext, iv } = encryptData(plaintext, vaultState.masterKey);

		isSaving = true;
		try {
			// Using POST for both insert and update (for simplicity in this TA MVP)
			const res = await fetch('/api/vault', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ encryptedBlob: ciphertext, iv })
			});
			if (res.ok) {
				alert(vaultState.lang === 'ID' ? 'Disimpan dan dienkripsi!' : 'Saved and encrypted!');
				await fetchItems();
			}
		} finally {
			isSaving = false;
		}
	}
</script>

<svelte:head>
	<title>Dashboard | VaultProtocol</title>
</svelte:head>

<div class="min-h-screen flex flex-col bg-[var(--color-brand-surface-dark)]">
	<!-- Dashboard Header -->
	<header
		class="h-16 border-b border-[var(--color-brand-hairline)] bg-[var(--color-brand-surface-card)] flex items-center justify-between px-6 lg:px-12 shrink-0"
	>
		<div class="flex items-center gap-3">
			<img src={logo} alt="VaultProtocol" class="h-6" />
		</div>
		<div class="flex items-center gap-4 md:gap-6">
			<span
				class="hidden md:flex items-center gap-2 text-xs font-medium text-[var(--color-brand-muted)] tracking-wide"
			>
				<span class="relative flex h-2 w-2">
					<span
						class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"
					></span>
					<span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
				</span>
				{vaultState.lang === 'ID' ? 'Sesi Terenkripsi (RAM-Only)' : 'Encrypted Session (RAM-Only)'}
			</span>
			<div class="h-4 w-px bg-[var(--color-brand-hairline)] hidden md:block"></div>
			<button
				onclick={handleLogout}
				class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-[var(--color-brand-muted)] hover:text-white hover:bg-red-500/20 border border-transparent hover:border-red-500/30 transition-all"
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
					><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" /><polyline
						points="16 17 21 12 16 7"
					/><line x1="21" y1="12" x2="9" y2="12" /></svg
				>
				{vaultState.lang === 'ID' ? 'Kunci & Keluar' : 'Lock & Exit'}
			</button>
		</div>
	</header>

	<!-- Dashboard Content -->
	<div
		class="flex-grow bg-[var(--color-brand-canvas)] p-4 md:p-6 lg:p-8 flex items-center justify-center"
	>
		<!-- "code-window-card" style wrapper for the vault -->
		<div
			class="mx-auto flex flex-col md:flex-row h-[calc(100vh-120px)] md:h-[calc(100vh-140px)] w-full max-w-7xl overflow-hidden rounded-2xl bg-[var(--color-brand-surface-dark)] border border-[var(--color-brand-hairline)] shadow-[0_0_50px_rgba(0,0,0,0.4)]"
		>
			<!-- Left Sidebar: Vault List -->
			<div
				class="w-full md:w-1/3 h-2/5 md:h-full flex flex-col flex-shrink-0 border-b md:border-b-0 md:border-r border-[var(--color-brand-surface-dark-elevated)] bg-[var(--color-brand-surface-dark)]"
			>
				<div
					class="flex h-16 items-center justify-between border-b border-[var(--color-brand-surface-dark-elevated)] px-6"
				>
					<h2 class="font-sans text-sm font-semibold text-[var(--color-brand-on-dark)]">
						Vault Items
					</h2>
					<button
						aria-label="Add new item"
						onclick={addNewItem}
						disabled={isSaving}
						class="flex h-8 w-8 items-center justify-center rounded-md bg-[var(--color-brand-primary)] text-[var(--color-brand-on-primary)] hover:bg-[var(--color-brand-primary-active)] transition-colors disabled:opacity-50"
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
							><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg
						>
					</button>
				</div>

				<div class="flex-grow overflow-y-auto p-4 space-y-2">
					{#if isLoading}
						<div class="text-xs text-[var(--color-brand-muted)] text-center mt-4">
							{vaultState.lang === 'ID' ? 'Memuat data tersandi...' : 'Loading encrypted data...'}
						</div>
					{:else if items.length === 0}
						<div class="text-xs text-[var(--color-brand-muted)] text-center mt-4">
							{vaultState.lang === 'ID'
								? 'Brankas kosong. Tambah baru!'
								: 'Vault is empty. Add new!'}
						</div>
					{/if}
					{#each items as item (item.id || Math.random())}
						<!-- svelte-ignore a11y_click_events_have_key_events -->
						<!-- svelte-ignore a11y_no_static_element_interactions -->
						<div
							class="cursor-pointer rounded-lg px-4 py-3 transition-colors {activeItem?.id ===
							item.id
								? 'bg-[var(--color-brand-surface-dark-elevated)] border border-[var(--color-brand-surface-dark-elevated)]'
								: 'hover:bg-[var(--color-brand-surface-dark-soft)] border border-transparent'}"
							onclick={() => (activeItem = item)}
						>
							<h3 class="truncate text-sm font-medium text-[var(--color-brand-on-dark)]">
								{item.title || (vaultState.lang === 'ID' ? 'Tanpa Judul' : 'Untitled')}
							</h3>
							<div class="mt-1 flex items-center justify-between">
								<span class="text-xs text-[var(--color-brand-on-dark-soft)] capitalize"
									>{item.type || 'note'}</span
								>
								<span class="text-xs text-[var(--color-brand-muted-soft)]"
									>{new Date(item.updatedAt || Date.now()).toLocaleDateString()}</span
								>
							</div>
						</div>
					{/each}
				</div>
			</div>

			<!-- Right Content: Editor -->
			<div
				class="w-full md:w-2/3 h-3/5 md:h-full flex flex-col bg-[var(--color-brand-surface-dark-soft)] p-4 md:p-8"
			>
				{#if activeItem}
					<div
						class="mb-4 md:mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4"
					>
						<input
							bind:value={activeItem.title}
							class="font-display text-2xl md:text-3xl font-medium text-[var(--color-brand-on-dark)] bg-transparent border-b border-transparent hover:border-[var(--color-brand-surface-dark-elevated)] focus:border-[var(--color-brand-primary)] focus:outline-none transition-colors w-full sm:w-2/3"
						/>
						<div
							class="flex items-center gap-2 md:gap-4 w-full sm:w-auto justify-between sm:justify-end"
						>
							<span
								class="rounded-full bg-[var(--color-brand-surface-dark-elevated)] px-3 py-1 text-[10px] md:text-xs font-medium uppercase tracking-wider text-[var(--color-brand-primary)] shrink-0"
							>
								{vaultState.lang === 'ID' ? 'Terdekripsi' : 'Decrypted'}
							</span>
							<button
								onclick={saveActiveItem}
								disabled={isSaving}
								class="rounded-md bg-[var(--color-brand-primary)] px-3 py-1.5 md:px-4 md:py-1.5 text-xs md:text-sm font-medium text-white transition-colors hover:bg-[var(--color-brand-primary-active)] disabled:opacity-50 shrink-0"
							>
								{isSaving
									? vaultState.lang === 'ID'
										? 'Menyandikan...'
										: 'Encrypting...'
									: vaultState.lang === 'ID'
										? 'Simpan & Enkripsi'
										: 'Save & Encrypt'}
							</button>
						</div>
					</div>

					<!-- Code/Text Window -->
					<textarea
						bind:value={editorContent}
						class="flex-grow w-full rounded-lg bg-[var(--color-brand-surface-dark)] p-4 md:p-6 font-mono text-sm text-[var(--color-brand-on-dark)] shadow-inner outline-none overflow-y-auto resize-none focus:ring-1 focus:ring-[var(--color-brand-primary)]"
						placeholder={vaultState.lang === 'ID'
							? 'Tulis rahasia di sini...'
							: 'Write secrets here...'}></textarea>
				{:else}
					<div
						class="flex h-full items-center justify-center text-[var(--color-brand-on-dark-soft)] text-sm"
					>
						{vaultState.lang === 'ID'
							? 'Pilih item untuk mendekripsi dan melihat isi.'
							: 'Select an item to decrypt and view its contents.'}
					</div>
				{/if}
			</div>
		</div>
	</div>
</div>

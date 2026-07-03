<script lang="ts">
	import { docsState } from '$lib/state.svelte';
</script>

<svelte:head>
	<title>VaultProtocol Docs – Introduction</title>
</svelte:head>

<div class="hero">
	<div class="hero-badge">
		<span class="dot"></span>
		v1.0.0-stable
	</div>
	<h1>VaultProtocol {docsState.lang === 'ID' ? 'Dokumentasi' : 'Documentation'}</h1>
	<p class="hero-desc">
		{#if docsState.lang === 'ID'}
			Dokumentasi resmi untuk platform VaultProtocol – sebuah sistem manajemen brankas dengan enkripsi 
			end-to-end berarsitektur Zero-Knowledge. Pelajari cara mengintegrasikan dan menggunakan sistem kami.
		{:else}
			Official documentation for the VaultProtocol platform – a Zero-Knowledge end-to-end encrypted
			vault management system. Learn how to integrate, build, and extend using our API.
		{/if}
	</p>
</div>

<hr />

<h2>{docsState.lang === 'ID' ? 'Apa itu VaultProtocol?' : 'What is VaultProtocol?'}</h2>
<p>
	{#if docsState.lang === 'ID'}
		VaultProtocol adalah platform berbasis privasi yang dibangun dari nol dengan <strong>Arsitektur Zero-Knowledge</strong>. Ini berarti server kami sepenuhnya buta terhadap isi data Anda. Semua proses enkripsi dan dekripsi terjadi secara eksklusif di perangkat klien.
	{:else}
		VaultProtocol is a privacy-first platform built from the ground up on a <strong>Zero-Knowledge Architecture</strong>. This means our servers are entirely blind to the contents of your data. All encryption and decryption happens exclusively on the client's device.
	{/if}
</p>

<div class="callout callout-info">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
	<span>
		{#if docsState.lang === 'ID'}
			<strong>Desain Zero-Knowledge.</strong> Kami tidak dapat membaca data Anda, begitu pula siapa pun yang menyadap lalu lintas jaringan. Master Password Anda tidak pernah dikirim keluar dari perangkat.
		{:else}
			<strong>Zero-Knowledge by design.</strong> We cannot read your data, and neither can anyone who intercepts the network traffic. Your Master Password never leaves your device.
		{/if}
	</span>
</div>

<h2>{docsState.lang === 'ID' ? 'Teknologi Utama' : 'Core Technology Stack'}</h2>
<table>
	<thead>
		<tr>
			<th>{docsState.lang === 'ID' ? 'Lapisan' : 'Layer'}</th>
			<th>{docsState.lang === 'ID' ? 'Teknologi' : 'Technology'}</th>
			<th>{docsState.lang === 'ID' ? 'Tujuan' : 'Purpose'}</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>{docsState.lang === 'ID' ? 'Kerangka Kerja' : 'Framework'}</td>
			<td><code>SvelteKit</code> (Svelte 5 Runes)</td>
			<td>{docsState.lang === 'ID' ? 'Antarmuka reaktif super cepat tanpa beban Virtual DOM' : 'Lightning-fast reactive UI without virtual DOM overhead'}</td>
		</tr>
		<tr>
			<td>{docsState.lang === 'ID' ? 'Turunan Kunci' : 'Key Derivation'}</td>
			<td><code>PBKDF2-SHA256</code></td>
			<td>{docsState.lang === 'ID' ? 'Menurunkan kunci enkripsi 256-bit (100.000 iterasi)' : 'Derives 256-bit encryption keys (100,000 iterations)'}</td>
		</tr>
		<tr>
			<td>{docsState.lang === 'ID' ? 'Enkripsi' : 'Encryption'}</td>
			<td><code>AES-GCM 256-bit</code></td>
			<td>{docsState.lang === 'ID' ? 'Enkripsi terautentikasi untuk semua data brankas' : 'Authenticated encryption of all vault data'}</td>
		</tr>
		<tr>
			<td>{docsState.lang === 'ID' ? 'Penyimpanan' : 'Storage'}</td>
			<td><code>SHA-256</code> Namespace</td>
			<td>{docsState.lang === 'ID' ? 'Penyimpanan lokal diisolasi per hash Master Password' : 'Local storage isolated per Master Password hash'}</td>
		</tr>
		<tr>
			<td>{docsState.lang === 'ID' ? 'Memori' : 'Memory'}</td>
			<td>{docsState.lang === 'ID' ? 'State RAM Sementara' : 'Ephemeral RAM State'}</td>
			<td>{docsState.lang === 'ID' ? 'Penghapusan sesi ketat saat brankas dikunci / komponen dihancurkan' : 'Strict session wipe on vault lock / component destroy'}</td>
		</tr>
	</tbody>
</table>

<h2>{docsState.lang === 'ID' ? 'Alur Arsitektur' : 'Architecture Flow'}</h2>

<div class="flow">
	<div class="flow-step">
		<div class="step-num">1</div>
		<div>
			<p class="step-title">{docsState.lang === 'ID' ? 'Input Master Password' : 'Master Password Entry'}</p>
			<p class="step-desc">
				{#if docsState.lang === 'ID'}
					Pengguna memasukkan Master Password secara lokal. Browser menggunakan <strong>PBKDF2 (100.000 iterasi)</strong> untuk menghasilkan kunci enkripsi yang aman sepenuhnya di dalam RAM.
				{:else}
					User enters a Master Password locally. The browser uses <strong>PBKDF2 (100,000 iterations)</strong> to generate a secure encryption key entirely in RAM.
				{/if}
			</p>
		</div>
	</div>
	<div class="flow-arrow">↓</div>
	<div class="flow-step">
		<div class="step-num">2</div>
		<div>
			<p class="step-title">{docsState.lang === 'ID' ? 'Enkripsi Klien (AES-GCM)' : 'Client-Side Encryption (AES-GCM)'}</p>
			<p class="step-desc">
				{#if docsState.lang === 'ID'}
					Data yang dimasukkan ke brankas segera dienkripsi secara lokal. Tidak ada data teks biasa yang pernah terekspos ke jaringan atau disimpan ke disk.
				{:else}
					Data entered into the vault is immediately encrypted locally. No plaintext data is ever exposed to the network or saved to disk.
				{/if}
			</p>
		</div>
	</div>
	<div class="flow-arrow">↓</div>
	<div class="flow-step">
		<div class="step-num">3</div>
		<div>
			<p class="step-title">{docsState.lang === 'ID' ? 'Penyimpanan Lokal Terisolasi' : 'Isolated Local Storage'}</p>
			<p class="step-desc">
				{#if docsState.lang === 'ID'}
					Ciphertext yang dihasilkan disimpan di Local Storage browser, di dalam namespace spesifik yang diturunkan dari <strong>hash SHA-256</strong> dari Master Password.
				{:else}
					The resulting Ciphertext is saved in the browser's Local Storage, within a specific namespace derived from the <strong>SHA-256 hash</strong> of the Master Password.
				{/if}
			</p>
		</div>
	</div>
	<div class="flow-arrow">↓</div>
	<div class="flow-step">
		<div class="step-num">4</div>
		<div>
			<p class="step-title">{docsState.lang === 'ID' ? 'Pembersihan Sesi' : 'Session Wiping'}</p>
			<p class="step-desc">
				{#if docsState.lang === 'ID'}
					Saat mengklik "Kunci Brankas", state reaktif (Svelte <code>$effect</code>) secara paksa menghapus semua variabel sensitif dari RAM browser, memastikan isolasi zero-knowledge.
				{:else}
					Upon clicking "Lock Vault", the reactive state (Svelte <code>$effect</code>) forcefully wipes all sensitive variables from the browser's RAM, ensuring zero-knowledge isolation.
				{/if}
			</p>
		</div>
	</div>
</div>

<h2>{docsState.lang === 'ID' ? 'Navigasi Cepat' : 'Quick Navigation'}</h2>

<div class="card-grid">
	<a href="/quick-start" class="card">
		<div class="card-icon">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--brand)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
		</div>
		<div>
			<p class="card-title">{docsState.lang === 'ID' ? 'Mulai Cepat' : 'Quick Start'}</p>
			<p class="card-desc">
				{#if docsState.lang === 'ID'}
					Mulai menggunakan VaultProtocol dalam waktu kurang dari 5 menit.
				{:else}
					Get up and running with VaultProtocol in under 5 minutes.
				{/if}
			</p>
		</div>
	</a>
	<a href="/concepts/zero-knowledge" class="card">
		<div class="card-icon">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
		</div>
		<div>
			<p class="card-title">{docsState.lang === 'ID' ? 'Konsep Inti' : 'Core Concepts'}</p>
			<p class="card-desc">
				{#if docsState.lang === 'ID'}
					Pahami arsitektur Zero-Knowledge yang mendasari platform ini.
				{:else}
					Understand the Zero-Knowledge architecture powering the platform.
				{/if}
			</p>
		</div>
	</a>
</div>

<style>
	.hero { margin-bottom: 2rem; }
	.hero-badge {
		display: inline-flex; align-items: center; gap: 0.4rem;
		font-family: var(--font-mono); font-size: 0.72rem; font-weight: 500;
		color: var(--green); background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.2);
		padding: 0.25rem 0.65rem; border-radius: 20px; margin-bottom: 1.25rem;
	}
	.dot { width: 6px; height: 6px; border-radius: 50%; background: var(--green); animation: pulse 2s infinite; }
	@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }
	.hero-desc { font-size: 1.05rem; color: var(--text-muted); max-width: 600px; margin-top: 0.85rem; }

	.card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin-top: 1.25rem; }
	.card {
		display: flex; align-items: flex-start; gap: 0.9rem;
		padding: 1.1rem 1.15rem; border-radius: var(--radius-lg);
		background: var(--bg-surface); border: 1px solid var(--border);
		text-decoration: none; transition: all 0.18s; color: inherit;
	}
	.card:hover { border-color: var(--brand); background: var(--bg-hover); text-decoration: none; }
	.card-icon { font-size: 1.4rem; margin-top: 0.1rem; flex-shrink: 0; }
	.card-title { font-weight: 600; font-size: 0.9rem; color: var(--text); margin: 0; }
	.card-desc { font-size: 0.8rem; color: var(--text-muted); margin: 0.25rem 0 0; line-height: 1.5; }

	.flow { display: flex; flex-direction: column; gap: 0; margin-top: 1.5rem; margin-bottom: 2.5rem; }
	.flow-step { display: flex; gap: 1rem; align-items: flex-start; background: var(--bg-surface); border: 1px solid var(--border); padding: 1.1rem 1.25rem; border-radius: var(--radius-lg); }
	.flow-arrow { text-align: center; color: var(--text-subtle); font-size: 1.2rem; padding: 0.25rem 0; }
	.step-num { width: 28px; height: 28px; border-radius: 50%; background: var(--brand-dim); border: 1px solid var(--brand-glow); color: var(--brand); font-weight: 700; font-size: 0.8rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.1rem; }
	.step-title { font-weight: 600; font-size: 0.95rem; color: var(--text); margin: 0; }
	.step-desc { font-size: 0.85rem; color: var(--text-muted); margin: 0.3rem 0 0; }
</style>

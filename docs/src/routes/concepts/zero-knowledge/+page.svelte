<script lang="ts">
	import { docsState } from '$lib/state.svelte';
</script>

<svelte:head>
	<title>{docsState.lang === 'ID' ? 'Arsitektur Zero-Knowledge' : 'Zero-Knowledge Architecture'} – VaultProtocol Docs</title>
</svelte:head>

<h1>{docsState.lang === 'ID' ? 'Arsitektur Zero-Knowledge' : 'Zero-Knowledge Architecture'}</h1>
<p>
	{#if docsState.lang === 'ID'}
		VaultProtocol dibangun di atas model Zero-Knowledge yang ketat. Halaman ini menjelaskan apa artinya, bagaimana cara kerjanya, dan jaminan keamanan yang diberikannya.
	{:else}
		VaultProtocol is built on a strict Zero-Knowledge model. This page explains what that means, how it
		works, and the security guarantees it provides.
	{/if}
</p>

<hr />

<h2>{docsState.lang === 'ID' ? 'Apa itu Zero-Knowledge?' : 'What is Zero-Knowledge?'}</h2>
<p>
	{#if docsState.lang === 'ID'}
		Dalam sistem Zero-Knowledge, server dapat memverifikasi bahwa pengguna memiliki hak akses tanpa pernah mempelajari isi data. Dalam praktiknya, ini berarti:
	{:else}
		In a Zero-Knowledge system, the server can verify that a user has access rights without ever learning
		the contents of the data. In practice, this means:
	{/if}
</p>
<ul>
	<li>
		{#if docsState.lang === 'ID'}
			Master Password Anda <strong>tidak pernah dikirimkan</strong> ke server
		{:else}
			Your Master Password is <strong>never transmitted</strong> to the server
		{/if}
	</li>
	<li>
		{#if docsState.lang === 'ID'}
			Semua data <strong>dienkripsi sebelum meninggalkan perangkat Anda</strong> (tersimpan murni di perangkat)
		{:else}
			All data is <strong>encrypted before it leaves your device</strong> (stored purely on-device)
		{/if}
	</li>
	<li>
		{#if docsState.lang === 'ID'}
			Penyimpanan lokal hanya menyimpan <strong>gumpalan ciphertext</strong> yang buram
		{:else}
			Local storage holds only opaque <strong>ciphertext blobs</strong>
		{/if}
	</li>
	<li>
		{#if docsState.lang === 'ID'}
			Bahkan jika data diekspor, tidak ada <strong>data yang dapat dibaca</strong> tanpa Master Password
		{:else}
			Even if data is exported, it exposes <strong>no readable data</strong> without the Master Password
		{/if}
	</li>
</ul>

<h2>{docsState.lang === 'ID' ? 'Alur Enkripsi' : 'The Encryption Flow'}</h2>

<div class="flow">
	<div class="flow-step">
		<div class="step-num">1</div>
		<div>
			<p class="step-title">{docsState.lang === 'ID' ? 'Turunan Kunci' : 'Key Derivation'}</p>
			<p class="step-desc">
				{#if docsState.lang === 'ID'}
					Master Password Anda diproses melalui <code>PBKDF2-SHA256</code> dengan <strong>100.000 iterasi</strong> dan salt kriptografi yang unik. Outputnya adalah kunci enkripsi simetris 256-bit yang hanya ada di RAM. Ini secara masif memperlambat serangan brute-force.
				{:else}
					Your Master Password is run through <code>PBKDF2-SHA256</code> with <strong>100,000 iterations</strong> and a unique cryptographic salt. The output is a 256-bit symmetric encryption key that exists only in RAM. This massively slows down any brute-force attacks.
				{/if}
			</p>
		</div>
	</div>
	<div class="flow-arrow">↓</div>
	<div class="flow-step">
		<div class="step-num">2</div>
		<div>
			<p class="step-title">{docsState.lang === 'ID' ? 'Enkripsi Klien' : 'Client-Side Encryption'}</p>
			<p class="step-desc">
				{#if docsState.lang === 'ID'}
					Data teks biasa Anda dienkripsi menggunakan <code>AES-GCM 256-bit</code> dengan IV 96-bit yang dihasilkan secara acak. Outputnya mencakup tag otentikasi 128-bit untuk verifikasi integritas.
				{:else}
					Your plaintext data is encrypted using <code>AES-GCM 256-bit</code> with a randomly generated 96-bit IV. The output includes a 128-bit authentication tag for integrity verification.
				{/if}
			</p>
		</div>
	</div>
	<div class="flow-arrow">↓</div>
	<div class="flow-step">
		<div class="step-num">3</div>
		<div>
			<p class="step-title">{docsState.lang === 'ID' ? 'Penyimpanan Aman' : 'Secure Storage'}</p>
			<p class="step-desc">
				{#if docsState.lang === 'ID'}
					Hanya <code>ciphertext</code>, <code>iv</code>, dan <code>tag</code> otentikasi yang disimpan di <code>localStorage</code> browser. Tidak ada teks biasa, tidak ada kunci.
				{:else}
					Only the <code>ciphertext</code>, <code>iv</code>, and authentication <code>tag</code> are stored in the browser's <code>localStorage</code>. No plaintext, no key.
				{/if}
			</p>
		</div>
	</div>
</div>

<h2>{docsState.lang === 'ID' ? 'Jaminan Keamanan' : 'Security Guarantees'}</h2>
<table>
	<thead>
		<tr>
			<th>{docsState.lang === 'ID' ? 'Ancaman' : 'Threat'}</th>
			<th>{docsState.lang === 'ID' ? 'Perlindungan' : 'Protection'}</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>{docsState.lang === 'ID' ? 'Kebocoran Ekspor' : 'Export Leakage'}</td>
			<td>{docsState.lang === 'ID' ? 'Semua data dienkripsi; hanya ciphertext yang terekspos' : 'All data is encrypted; only ciphertext is exposed'}</td>
		</tr>
		<tr>
			<td>{docsState.lang === 'ID' ? 'Manipulasi Data' : 'Data Tampering'}</td>
			<td>{docsState.lang === 'ID' ? 'Ditolak secara otomatis oleh tag otentikasi GCM' : 'Automatically rejected by GCM authentication tag'}</td>
		</tr>
		<tr>
			<td>{docsState.lang === 'ID' ? 'Dump Memori' : 'Memory Dump'}</td>
			<td>{docsState.lang === 'ID' ? 'Kunci hanya ada di RAM sementara, dihapus saat sesi berakhir' : 'Keys are ephemeral RAM only, cleared on session end'}</td>
		</tr>
		<tr>
			<td>{docsState.lang === 'ID' ? 'Kata Sandi Lemah' : 'Weak Passwords'}</td>
			<td>{docsState.lang === 'ID' ? 'PBKDF2 dengan 100.000 iterasi memperlambat brute force' : 'PBKDF2 with 100,000 iterations slows brute force'}</td>
		</tr>
		<tr>
			<td>{docsState.lang === 'ID' ? 'Kebocoran Brankas Lokal' : 'Local Vault Leakage'}</td>
			<td>{docsState.lang === 'ID' ? 'Local Storage diisolasi via Namespace Master Password SHA-256' : 'Local Storage isolated via SHA-256 Master Password Namespace'}</td>
		</tr>
	</tbody>
</table>

<div class="callout callout-info">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
	<span>
		{#if docsState.lang === 'ID'}
			Kelemahan dari Zero-Knowledge adalah <strong>pemulihan kata sandi tidak mungkin dilakukan</strong>. Jika Anda kehilangan Master Password, data Anda tidak dapat diakses secara permanen – karena memang didesain seperti itu.
		{:else}
			The tradeoff of Zero-Knowledge is that <strong>password recovery is impossible</strong>. If you lose your Master Password, your data is permanently inaccessible – by design.
		{/if}
	</span>
</div>

<div class="nav-footer">
	<a href="/" class="nav-btn">← {docsState.lang === 'ID' ? 'Pengenalan' : 'Introduction'}</a>
	<a href="/concepts/key-derivation" class="nav-btn">{docsState.lang === 'ID' ? 'Turunan Kunci' : 'Key Derivation'} →</a>
</div>

<style>
	.flow { display: flex; flex-direction: column; gap: 0; margin-top: 1.5rem; }
	.flow-step { display: flex; gap: 1rem; align-items: flex-start; background: var(--bg-surface); border: 1px solid var(--border); padding: 1.1rem 1.25rem; border-radius: var(--radius-lg); }
	.flow-arrow { text-align: center; color: var(--text-subtle); font-size: 1.2rem; padding: 0.25rem 0; }
	.step-num { width: 28px; height: 28px; border-radius: 50%; background: var(--brand-dim); border: 1px solid var(--brand-glow); color: var(--brand); font-weight: 700; font-size: 0.8rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.1rem; }
	.step-title { font-weight: 600; font-size: 0.95rem; color: var(--text); margin: 0; }
	.step-desc { font-size: 0.85rem; color: var(--text-muted); margin: 0.3rem 0 0; }
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

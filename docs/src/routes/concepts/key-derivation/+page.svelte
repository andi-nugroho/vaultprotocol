<script lang="ts">
	import { docsState } from '$lib/state.svelte';
</script>

<svelte:head>
	<title>{docsState.lang === 'ID' ? 'Turunan Kunci' : 'Key Derivation'} (PBKDF2) – VaultProtocol Docs</title>
</svelte:head>

<h1>{docsState.lang === 'ID' ? 'Turunan Kunci' : 'Key Derivation'} (PBKDF2)</h1>
<p>
	{#if docsState.lang === 'ID'}
		VaultProtocol menggunakan <strong>PBKDF2-SHA256</strong> untuk menurunkan kunci simetris 256-bit yang kuat dari Master Password Anda. Kunci ini digunakan untuk mengenkripsi dan mendekripsi semua data brankas.
	{:else}
		VaultProtocol uses <strong>PBKDF2-SHA256</strong> to derive a strong 256-bit symmetric key from your Master Password. This key is used to encrypt and decrypt all vault data.
	{/if}
</p>
<hr />
<h2>{docsState.lang === 'ID' ? 'Mengapa PBKDF2?' : 'Why PBKDF2?'}</h2>
<p>
	{#if docsState.lang === 'ID'}
		Menggunakan kata sandi secara langsung sebagai kunci enkripsi tidak aman karena kata sandi cenderung pendek dan dapat ditebak. PBKDF2 memecahkan masalah ini dengan menerapkan fungsi pseudorandom ribuan kali, membuat serangan brute-force menjadi sangat mahal secara komputasi.
	{:else}
		Directly using a password as an encryption key is insecure because passwords are short and predictable. PBKDF2 solves this by applying a pseudorandom function thousands of times, making brute-force attacks computationally expensive.
	{/if}
</p>
<h2>{docsState.lang === 'ID' ? 'Parameter' : 'Parameters'}</h2>
<table>
	<thead>
		<tr>
			<th>Parameter</th>
			<th>{docsState.lang === 'ID' ? 'Nilai' : 'Value'}</th>
			<th>{docsState.lang === 'ID' ? 'Tujuan' : 'Purpose'}</th>
		</tr>
	</thead>
	<tbody>
		<tr><td>Algoritma</td><td><code>SHA-256</code></td><td>{docsState.lang === 'ID' ? 'Fungsi hash dasar' : 'Underlying hash function'}</td></tr>
		<tr><td>Iterasi</td><td><code>100,000</code></td><td>{docsState.lang === 'ID' ? 'Dioptimalkan untuk performa mobile yang cepat' : 'Optimized for fast mobile performance'}</td></tr>
		<tr><td>Salt</td><td>16 bytes (random)</td><td>{docsState.lang === 'ID' ? 'Mencegah serangan rainbow table' : 'Prevents rainbow table attacks'}</td></tr>
		<tr><td>{docsState.lang === 'ID' ? 'Panjang Kunci' : 'Key Length'}</td><td>256 bits (32 bytes)</td><td>{docsState.lang === 'ID' ? 'Ukuran kunci AES-256' : 'AES-256 key size'}</td></tr>
	</tbody>
</table>
<h2>{docsState.lang === 'ID' ? 'Implementasi Browser' : 'Browser Implementation'}</h2>
<pre><code>async function deriveKey(password, salt) {'{'}
  const keyMaterial = await crypto.subtle.importKey(
    'raw',
    new TextEncoder().encode(password),
    'PBKDF2',
    false,
    ['deriveKey']
  );

  return crypto.subtle.deriveKey(
    {'{'}
      name: 'PBKDF2',
      salt: salt,          // Uint8Array(16)
      iterations: 100_000,
      hash: 'SHA-256'
    {'}'},
    keyMaterial,
    {'{'} name: 'AES-GCM', length: 256 {'}'},
    false,                 // Key is NOT extractable
    ['encrypt', 'decrypt']
  );
{'}'}</code></pre>
<div class="callout callout-info">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
	<span>
		{#if docsState.lang === 'ID'}
			<code>CryptoKey</code> yang dihasilkan ditandai sebagai <strong>non-extractable</strong>, yang berarti tidak dapat diserialisasi atau dibaca oleh JavaScript – ia hanya hidup di penyimpanan kunci aman browser selama sesi berlangsung.
		{:else}
			The derived <code>CryptoKey</code> is marked as <strong>non-extractable</strong>, meaning it cannot be serialized or read by JavaScript – it only lives in the browser's secure key storage during the session.
		{/if}
	</span>
</div>
<div class="nav-footer">
	<a href="/concepts/zero-knowledge" class="nav-btn">← Zero-Knowledge</a>
	<a href="/concepts/encryption" class="nav-btn">AES-GCM →</a>
</div>
<style>
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

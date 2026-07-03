<script lang="ts">
	import { docsState } from '$lib/state.svelte';
</script>

<svelte:head><title>{docsState.lang === 'ID' ? 'State RAM Sementara' : 'Ephemeral RAM State'} – VaultProtocol Docs</title></svelte:head>
<h1>{docsState.lang === 'ID' ? 'State RAM Sementara' : 'Ephemeral RAM State'}</h1>
<p>
	{#if docsState.lang === 'ID'}
		Salah satu primitif keamanan inti VaultProtocol adalah memastikan bahwa kunci kriptografi <strong>tidak pernah bertahan</strong> melebihi sesi aktif.
	{:else}
		One of VaultProtocol's core security primitives is ensuring that cryptographic keys <strong>never persist</strong> beyond the active session.
	{/if}
</p>
<hr />
<h2>{docsState.lang === 'ID' ? 'Apa itu State Sementara?' : 'What is Ephemeral State?'}</h2>
<p>
	{#if docsState.lang === 'ID'}
		State sementara (ephemeral) berarti data yang hanya ada di memori volatil (RAM) dan dihancurkan secara otomatis saat tidak lagi dibutuhkan. Di VaultProtocol, kunci enkripsi turunan Anda hidup secara eksklusif sebagai objek <code>CryptoKey</code> di dalam cakupan Web Crypto API browser.
	{:else}
		Ephemeral state means data that exists only in volatile memory (RAM) and is automatically destroyed when no longer needed. In VaultProtocol, your derived encryption key lives exclusively as a <code>CryptoKey</code> object in the browser's Web Crypto API scope.
	{/if}
</p>
<h2>{docsState.lang === 'ID' ? 'Siklus Hidup Kunci' : 'Key Lifecycle'}</h2>
<table>
	<thead>
		<tr>
			<th>{docsState.lang === 'ID' ? 'Kejadian' : 'Event'}</th>
			<th>{docsState.lang === 'ID' ? 'Status Kunci' : 'Key State'}</th>
		</tr>
	</thead>
	<tbody>
		<tr><td>{docsState.lang === 'ID' ? 'Pengguna memasukkan Master Password' : 'User enters Master Password'}</td><td>{docsState.lang === 'ID' ? 'Kunci diturunkan di RAM via PBKDF2' : 'Key derived in RAM via PBKDF2'}</td></tr>
		<tr><td>{docsState.lang === 'ID' ? 'Sesi aktif' : 'Active session'}</td><td>{docsState.lang === 'ID' ? 'Kunci dipegang sebagai CryptoKey non-extractable di memori' : 'Key held as non-extractable CryptoKey in memory'}</td></tr>
		<tr><td>{docsState.lang === 'ID' ? 'Pengguna keluar' : 'User logs out'}</td><td>{docsState.lang === 'ID' ? 'Referensi kunci dibuang, segera masuk Garbage Collection' : 'Key reference dropped, GC eligible immediately'}</td></tr>
		<tr><td>{docsState.lang === 'ID' ? 'Tab browser ditutup' : 'Browser tab closed'}</td><td>{docsState.lang === 'ID' ? 'Heap V8 dibersihkan, kunci dihancurkan' : 'V8 heap cleared, key destroyed'}</td></tr>
		<tr><td>{docsState.lang === 'ID' ? 'Muat ulang halaman' : 'Page refresh'}</td><td>{docsState.lang === 'ID' ? 'Kunci hilang – pengguna harus memasukkan ulang sandi' : 'Key is gone – user must re-enter password'}</td></tr>
	</tbody>
</table>
<h2>{docsState.lang === 'ID' ? 'Mengapa Ini Penting' : 'Why This Matters'}</h2>
<ul>
	<li>
		{#if docsState.lang === 'ID'}
			Mesin yang diretas tidak dapat mengekstrak kunci setelah sesi berakhir
		{:else}
			A compromised machine cannot extract the key after session ends
		{/if}
	</li>
	<li>
		{#if docsState.lang === 'ID'}
			Tidak ada materi kunci yang ditulis ke disk, swap, atau penyimpanan browser
		{:else}
			No key material written to disk, swap, or browser storage
		{/if}
	</li>
	<li>
		{#if docsState.lang === 'ID'}
			Analisis forensik mesin pasca-sesi tidak menghasilkan kunci yang dapat digunakan
		{:else}
			Forensic analysis of the machine post-session yields no usable key
		{/if}
	</li>
</ul>
<div class="callout callout-warning">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
	<span>
		{#if docsState.lang === 'ID'}
			Ini berarti <strong>tidak ada fitur "ingat saya"</strong>. Setiap sesi mengharuskan memasukkan ulang Master Password, yang merupakan perilaku yang disengaja untuk keamanan maksimum.
		{:else}
			This means <strong>there is no "remember me"</strong> feature. Each session requires re-entering the Master Password, which is the intended behavior for maximum security.
		{/if}
	</span>
</div>
<div class="nav-footer">
	<a href="/concepts/encryption" class="nav-btn">← AES-GCM</a>
	<a href="/" class="nav-btn">{docsState.lang === 'ID' ? 'Pengenalan' : 'Introduction'} →</a>
</div>
<style>
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

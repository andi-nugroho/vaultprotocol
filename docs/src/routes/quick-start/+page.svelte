<script lang="ts">
	import { docsState } from '$lib/state.svelte';
</script>

<svelte:head>
	<title>{docsState.lang === 'ID' ? 'Mulai Cepat' : 'Quick Start'} – VaultProtocol Docs</title>
</svelte:head>

<h1>{docsState.lang === 'ID' ? 'Mulai Cepat' : 'Quick Start'}</h1>
<p>
	{#if docsState.lang === 'ID'}
		Mulai menggunakan VaultProtocol dalam hitungan menit. VaultProtocol adalah aplikasi klien 100%, yang berarti tidak ada API untuk dipanggil atau server yang perlu dikonfigurasi untuk penggunaan dasar.
	{:else}
		Get up and running with VaultProtocol in minutes. VaultProtocol is a 100% client-side application, meaning there are no APIs to call or servers to configure for basic usage.
	{/if}
</p>

<hr />

<h2>{docsState.lang === 'ID' ? 'Prasyarat' : 'Prerequisites'}</h2>
<ul>
	<li>
		{#if docsState.lang === 'ID'}
			Browser web modern (Chrome, Firefox, Safari, Edge)
		{:else}
			A modern web browser (Chrome, Firefox, Safari, Edge)
		{/if}
	</li>
	<li>
		{#if docsState.lang === 'ID'}
			Akses ke <a href="https://vaultprotocol.web.id">vaultprotocol.web.id</a> (atau server pengembangan lokal Anda)
		{:else}
			Access to <a href="https://vaultprotocol.web.id">vaultprotocol.web.id</a> (or your local development server)
		{/if}
	</li>
</ul>

<h2>{docsState.lang === 'ID' ? 'Langkah 1 – Akses Brankas' : 'Step 1 – Access the Vault'}</h2>
<p>
	{#if docsState.lang === 'ID'}
		Navigasikan ke halaman utama aplikasi. Anda akan disambut oleh layar Buka Kunci Brankas.
	{:else}
		Navigate to the main application page. You will be greeted by the Vault Unlock screen.
	{/if}
</p>
<pre><code>https://vaultprotocol.web.id/app</code></pre>

<h2>{docsState.lang === 'ID' ? 'Langkah 2 – Buat atau Buka Brankas' : 'Step 2 – Create or Unlock a Vault'}</h2>
<p>
	{#if docsState.lang === 'ID'}
		Karena VaultProtocol menggunakan arsitektur <strong>Zero-Knowledge Namespace</strong>, tidak ada proses pendaftaran. Master Password Anda <em>adalah</em> akun Anda.
	{:else}
		Since VaultProtocol uses a <strong>Zero-Knowledge Namespace</strong> architecture, there is no registration process. Your Master Password <em>is</em> your account.
	{/if}
</p>
<ul>
	<li>
		{#if docsState.lang === 'ID'}
			Jika Anda memasukkan Master Password baru, brankas kosong yang baru akan segera dibuat untuk Anda.
		{:else}
			If you enter a new Master Password, a new, empty vault is instantly created for you.
		{/if}
	</li>
	<li>
		{#if docsState.lang === 'ID'}
			Jika Anda memasukkan Master Password yang sudah ada, data Anda yang tersimpan sebelumnya akan terbuka.
		{:else}
			If you enter an existing Master Password, your previously saved data will be unlocked.
		{/if}
	</li>
</ul>

<div class="callout callout-warning">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
	<span>
		{#if docsState.lang === 'ID'}
			Jangan lupa Master Password Anda! Karena tidak pernah dikirim ke server, ia tidak dapat dipulihkan. Kehilangannya berarti kehilangan data Anda secara permanen.
		{:else}
			Do not forget your Master Password! Because it is never sent to the server, it cannot be recovered. Losing it means permanent loss of your data.
		{/if}
	</span>
</div>

<h2>{docsState.lang === 'ID' ? 'Langkah 3 – Enkripsi Data' : 'Step 3 – Encrypt Data'}</h2>
<p>
	{#if docsState.lang === 'ID'}
		Setelah berada di dalam aplikasi, Anda dapat mengenkripsi data sensitif Anda:
	{:else}
		Once inside the app, you can encrypt your sensitive data:
	{/if}
</p>
<ol>
	<li>
		{#if docsState.lang === 'ID'}
			Pilih kategori (misalnya, Kredensial Web3, Kata Sandi Akun, Catatan Aman).
		{:else}
			Select a category (e.g., Web3 Credentials, Account Passwords, Secure Notes).
		{/if}
	</li>
	<li>
		{#if docsState.lang === 'ID'}
			Ketik data rahasia Anda ke dalam kolom input.
		{:else}
			Type your secret data into the input field.
		{/if}
	</li>
	<li>
		{#if docsState.lang === 'ID'}
			Klik tombol "Enkripsi & Simpan".
		{:else}
			Click the "Encrypt & Save" button.
		{/if}
	</li>
</ol>
<p>
	{#if docsState.lang === 'ID'}
		Data Anda segera dienkripsi menggunakan <code>AES-GCM 256-bit</code> langsung di dalam RAM browser Anda sebelum disimpan ke namespace Local Storage Anda yang terisolasi.
	{:else}
		Your data is immediately encrypted using <code>AES-GCM 256-bit</code> directly in your browser's RAM before being saved to your isolated Local Storage namespace.
	{/if}
</p>

<h2>{docsState.lang === 'ID' ? 'Langkah 4 – Lihat Dasbor' : 'Step 4 – View the Dashboard'}</h2>
<p>
	{#if docsState.lang === 'ID'}
		Arahkan ke dasbor <strong>My Vault</strong> untuk melihat semua item yang Anda simpan.
	{:else}
		Navigate to the <strong>My Vault</strong> dashboard to view all your saved items.
	{/if}
</p>
<pre><code>https://vaultprotocol.web.id/app/dashboard</code></pre>
<p>
	{#if docsState.lang === 'ID'}
		Di sini, browser Anda secara otomatis mendekripsi item menggunakan kunci sesi aktif Anda dan menampilkannya di grid yang aman. Setelah selesai, klik <strong>Kunci Brankas</strong> untuk menghapus kunci sesi dari RAM dan mengamankan data Anda.
	{:else}
		Here, your browser automatically decrypts the items using your active session key and displays them in a secure grid. When you are finished, click <strong>Lock Vault</strong> to wipe the session key from RAM and secure your data.
	{/if}
</p>

<div class="callout callout-success">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
	<span>
		{#if docsState.lang === 'ID'}
			Selesai! Anda kini mengelola rahasia Anda dengan aman menggunakan kriptografi tingkat militer.
		{:else}
			All done! You are now securely managing your secrets with military-grade cryptography.
		{/if}
	</span>
</div>

<div class="nav-footer">
	<a href="/" class="nav-btn">← {docsState.lang === 'ID' ? 'Pengenalan' : 'Introduction'}</a>
	<a href="/concepts/zero-knowledge" class="nav-btn">Zero-Knowledge →</a>
</div>

<style>
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn {
		font-size: 0.85rem; color: var(--text-muted); text-decoration: none;
		padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius);
		transition: all 0.15s;
	}
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

<svelte:head><title>Ephemeral RAM State – VaultProtocol Docs</title></svelte:head>
<h1>Ephemeral RAM State</h1>
<p>One of VaultProtocol's core security primitives is ensuring that cryptographic keys <strong>never persist</strong> beyond the active session.</p>
<hr />
<h2>What is Ephemeral State?</h2>
<p>Ephemeral state means data that exists only in volatile memory (RAM) and is automatically destroyed when no longer needed. In VaultProtocol, your derived encryption key lives exclusively as a <code>CryptoKey</code> object in the browser's Web Crypto API scope.</p>
<h2>Key Lifecycle</h2>
<table>
	<thead><tr><th>Event</th><th>Key State</th></tr></thead>
	<tbody>
		<tr><td>User enters Master Password</td><td>Key derived in RAM via PBKDF2</td></tr>
		<tr><td>Active session</td><td>Key held as non-extractable CryptoKey in memory</td></tr>
		<tr><td>User logs out</td><td>Key reference dropped, GC eligible immediately</td></tr>
		<tr><td>Browser tab closed</td><td>V8 heap cleared, key destroyed</td></tr>
		<tr><td>Page refresh</td><td>Key is gone – user must re-enter password</td></tr>
	</tbody>
</table>
<h2>Why This Matters</h2>
<ul>
	<li>A compromised machine cannot extract the key after session ends</li>
	<li>No key material written to disk, swap, or browser storage</li>
	<li>Forensic analysis of the machine post-session yields no usable key</li>
</ul>
<div class="callout callout-warning">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
	<span>This means <strong>there is no "remember me"</strong> feature. Each session requires re-entering the Master Password, which is the intended behavior for maximum security.</span>
</div>
<div class="nav-footer">
	<a href="/concepts/encryption" class="nav-btn">← AES-GCM</a>
	<a href="/api/auth" class="nav-btn">API Reference →</a>
</div>
<style>
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

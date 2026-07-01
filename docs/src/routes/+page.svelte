<svelte:head>
	<title>VaultProtocol Docs – Introduction</title>
</svelte:head>

<div class="hero">
	<div class="hero-badge">
		<span class="dot"></span>
		v1.0.0-stable
	</div>
	<h1>VaultProtocol Documentation</h1>
	<p class="hero-desc">
		Official documentation for the VaultProtocol platform – a Zero-Knowledge end-to-end encrypted
		vault management system. Learn how to integrate, build, and extend using our API.
	</p>
</div>

<hr />

<h2>What is VaultProtocol?</h2>
<p>
	VaultProtocol is a privacy-first platform built from the ground up on a <strong
		>Zero-Knowledge Architecture</strong
	>. This means our servers are entirely blind to the contents of your data. All encryption and
	decryption happens exclusively on the client's device.
</p>

<div class="callout callout-info">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
	<span><strong>Zero-Knowledge by design.</strong> We cannot read your data, and neither can anyone who intercepts the network traffic. Your Master Password never leaves your device.</span>
</div>

<h2>Core Technology Stack</h2>
<table>
	<thead>
		<tr><th>Layer</th><th>Technology</th><th>Purpose</th></tr>
	</thead>
	<tbody>
		<tr><td>Key Derivation</td><td><code>PBKDF2-SHA256</code></td><td>Derives 256-bit encryption keys from Master Password</td></tr>
		<tr><td>Encryption</td><td><code>AES-GCM 256-bit</code></td><td>Authenticated encryption of all vault data</td></tr>
		<tr><td>Memory</td><td>Ephemeral RAM State</td><td>Keys are never persisted to disk or storage</td></tr>
		<tr><td>Backend</td><td>SvelteKit + Prisma</td><td>Stateless API, stores only ciphertext blobs</td></tr>
		<tr><td>Database</td><td>PostgreSQL (Neon)</td><td>Encrypted data persistence</td></tr>
	</tbody>
</table>

<h2>Quick Navigation</h2>

<div class="card-grid">
	<a href="/quick-start" class="card">
		<div class="card-icon">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--brand)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
		</div>
		<div>
			<p class="card-title">Quick Start</p>
			<p class="card-desc">Get up and running with VaultProtocol in under 5 minutes.</p>
		</div>
	</a>
	<a href="/concepts/zero-knowledge" class="card">
		<div class="card-icon">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
		</div>
		<div>
			<p class="card-title">Core Concepts</p>
			<p class="card-desc">Understand the Zero-Knowledge architecture powering the platform.</p>
		</div>
	</a>
	<a href="/api/auth" class="card">
		<div class="card-icon">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
		</div>
		<div>
			<p class="card-title">API Reference</p>
			<p class="card-desc">Full REST API documentation with request and response schemas.</p>
		</div>
	</a>
	<a href="/sdk/javascript" class="card">
		<div class="card-icon">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--amber)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
		</div>
		<div>
			<p class="card-title">JavaScript SDK</p>
			<p class="card-desc">Client-side SDK for integrating VaultProtocol into your app.</p>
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
</style>

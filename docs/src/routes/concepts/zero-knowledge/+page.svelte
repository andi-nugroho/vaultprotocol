<svelte:head>
	<title>Zero-Knowledge Architecture – VaultProtocol Docs</title>
</svelte:head>

<h1>Zero-Knowledge Architecture</h1>
<p>
	VaultProtocol is built on a strict Zero-Knowledge model. This page explains what that means, how it
	works, and the security guarantees it provides.
</p>

<hr />

<h2>What is Zero-Knowledge?</h2>
<p>
	In a Zero-Knowledge system, the server can verify that a user has access rights without ever learning
	the contents of the data. In practice, this means:
</p>
<ul>
	<li>Your Master Password is <strong>never transmitted</strong> to the server</li>
	<li>All data is <strong>encrypted before it leaves your device</strong></li>
	<li>The server stores only opaque <strong>ciphertext blobs</strong></li>
	<li>Even a full database breach exposes <strong>no readable data</strong></li>
</ul>

<h2>The Encryption Flow</h2>

<div class="flow">
	<div class="flow-step">
		<div class="step-num">1</div>
		<div>
			<p class="step-title">Key Derivation</p>
			<p class="step-desc">Your Master Password is run through <code>PBKDF2-SHA256</code> with a unique cryptographic salt. The output is a 256-bit symmetric encryption key that exists only in RAM.</p>
		</div>
	</div>
	<div class="flow-arrow">↓</div>
	<div class="flow-step">
		<div class="step-num">2</div>
		<div>
			<p class="step-title">Client-Side Encryption</p>
			<p class="step-desc">Your plaintext data is encrypted using <code>AES-GCM 256-bit</code> with a randomly generated 96-bit IV. The output includes a 128-bit authentication tag for integrity verification.</p>
		</div>
	</div>
	<div class="flow-arrow">↓</div>
	<div class="flow-step">
		<div class="step-num">3</div>
		<div>
			<p class="step-title">Secure Transmission</p>
			<p class="step-desc">Only the <code>ciphertext</code>, <code>iv</code>, and authentication <code>tag</code> are sent to the server over HTTPS. No plaintext, no key.</p>
		</div>
	</div>
	<div class="flow-arrow">↓</div>
	<div class="flow-step">
		<div class="step-num">4</div>
		<div>
			<p class="step-title">Server Storage</p>
			<p class="step-desc">The server blindly stores the encrypted blob. It has no capability to decrypt or interpret the content at any point.</p>
		</div>
	</div>
</div>

<h2>Security Guarantees</h2>
<table>
	<thead><tr><th>Threat</th><th>Protection</th></tr></thead>
	<tbody>
		<tr><td>Database breach</td><td>All data is encrypted; only ciphertext is exposed</td></tr>
		<tr><td>Man-in-the-middle</td><td>HTTPS transport + GCM authentication tag</td></tr>
		<tr><td>Server compromise</td><td>Server never holds decryption keys</td></tr>
		<tr><td>Memory dump</td><td>Keys are ephemeral RAM only, cleared on session end</td></tr>
		<tr><td>Weak passwords</td><td>PBKDF2 with high iteration count slows brute force</td></tr>
	</tbody>
</table>

<div class="callout callout-info">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
	<span>The tradeoff of Zero-Knowledge is that <strong>password recovery is impossible</strong>. If you lose your Master Password, your data is permanently inaccessible – by design.</span>
</div>

<div class="nav-footer">
	<a href="/" class="nav-btn">← Introduction</a>
	<a href="/concepts/key-derivation" class="nav-btn">Key Derivation →</a>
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

<svelte:head>
	<title>Quick Start – VaultProtocol Docs</title>
</svelte:head>

<h1>Quick Start</h1>
<p>Get up and running with the VaultProtocol API in minutes.</p>

<hr />

<h2>Prerequisites</h2>
<ul>
	<li>A registered VaultProtocol account at <a href="https://vaultprotocol.web.id">vaultprotocol.web.id</a></li>
	<li>Node.js 18+ or any HTTP client (cURL, Insomnia, Postman)</li>
</ul>

<h2>Base URL</h2>
<p>All API requests target the following base URL:</p>
<pre><code>https://vaultprotocol.web.id/api</code></pre>

<h2>Step 1 – Register an Account</h2>
<p>Send a <code>POST</code> request to create a new account. The password will be hashed server-side using Argon2id before storage.</p>
<pre><code>POST /api/auth/register

{'{'}
  "email": "you@example.com",
  "password": "YourMasterPassword123!"
{'}'}</code></pre>

<p><strong>Response</strong></p>
<pre><code>201 Created

{'{'}
  "message": "Account created successfully."
{'}'}</code></pre>

<h2>Step 2 – Login & Receive Token</h2>
<pre><code>POST /api/auth/login

{'{'}
  "email": "you@example.com",
  "password": "YourMasterPassword123!"
{'}'}</code></pre>

<p><strong>Response</strong></p>
<pre><code>200 OK

{'{'}
  "token": "eyJhbGci...",
  "expiresAt": "2026-07-02T05:00:00Z"
{'}'}</code></pre>

<div class="callout callout-warning">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
	<span>Store the token securely. Include it as a <code>Bearer</code> token in all subsequent requests via the <code>Authorization</code> header.</span>
</div>

<h2>Step 3 – Create a Vault Entry</h2>
<p>Before sending data, encrypt it client-side using AES-GCM. Then <code>POST</code> the ciphertext.</p>
<pre><code>POST /api/vault
Authorization: Bearer &lt;token&gt;

{'{'}
  "ciphertext": "U2FsdGVkX1...",
  "iv": "abc123base64==",
  "tag": "authTagBase64=="
{'}'}</code></pre>

<p><strong>Response</strong></p>
<pre><code>201 Created

{'{'}
  "id": "clx9z...",
  "createdAt": "2026-07-01T05:00:00Z"
{'}'}</code></pre>

<h2>Step 4 – Retrieve Vault Entries</h2>
<pre><code>GET /api/vault
Authorization: Bearer &lt;token&gt;</code></pre>

<p><strong>Response</strong></p>
<pre><code>200 OK

[
  {'{'}
    "id": "clx9z...",
    "ciphertext": "U2FsdGVkX1...",
    "iv": "abc123base64==",
    "tag": "authTagBase64==",
    "createdAt": "2026-07-01T05:00:00Z"
  {'}'}
]</code></pre>

<div class="callout callout-success">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
	<span>All done! Decrypt the <code>ciphertext</code> client-side using your derived key and the stored <code>iv</code>.</span>
</div>

<div class="nav-footer">
	<a href="/" class="nav-btn">← Introduction</a>
	<a href="/authentication" class="nav-btn">Authentication →</a>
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

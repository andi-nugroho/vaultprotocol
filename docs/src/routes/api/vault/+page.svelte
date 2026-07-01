<svelte:head>
	<title>Vault Endpoints – VaultProtocol API Docs</title>
</svelte:head>

<h1>Vault Endpoints</h1>
<p>
	All vault operations are prefixed with <code>/api/vault</code>. All endpoints require a valid
	<code>Authorization: Bearer &lt;token&gt;</code> header.
</p>

<div class="callout callout-danger">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
	<span><strong>Always encrypt data client-side before sending.</strong> The server stores only ciphertext blobs and cannot decrypt them.</span>
</div>

<hr />

<h2>GET /vault</h2>
<p>Retrieve all encrypted vault entries for the authenticated user.</p>

<div class="endpoint-header">
	<span class="badge badge-get">GET</span>
	<code>/api/vault</code>
</div>

<pre><code>fetch('/api/vault', {'{'}
  headers: {'{'} 'Authorization': 'Bearer &lt;token&gt;' {'}'}
{'}'});</code></pre>

<h3>Success Response (200)</h3>
<pre><code>[
  {'{'}
    "id": "clxabc123",
    "ciphertext": "U2FsdGVkX1/...",
    "iv": "randomBase64IV==",
    "tag": "gcmAuthTag==",
    "createdAt": "2026-07-01T08:00:00.000Z",
    "updatedAt": "2026-07-01T08:00:00.000Z"
  {'}'}
]</code></pre>

<hr />

<h2>POST /vault</h2>
<p>Store a new encrypted vault entry. Encrypt your data client-side and send only the ciphertext.</p>

<div class="endpoint-header">
	<span class="badge badge-post">POST</span>
	<code>/api/vault</code>
</div>

<h3>Request Body</h3>
<table>
	<thead><tr><th>Field</th><th>Type</th><th>Required</th><th>Description</th></tr></thead>
	<tbody>
		<tr><td><code>ciphertext</code></td><td>string</td><td>✓</td><td>Base64-encoded AES-GCM ciphertext</td></tr>
		<tr><td><code>iv</code></td><td>string</td><td>✓</td><td>Base64-encoded 96-bit initialization vector</td></tr>
		<tr><td><code>tag</code></td><td>string</td><td>✓</td><td>Base64-encoded 128-bit GCM authentication tag</td></tr>
	</tbody>
</table>

<pre><code>fetch('/api/vault', {'{'}
  method: 'POST',
  headers: {'{'}
    'Content-Type': 'application/json',
    'Authorization': 'Bearer &lt;token&gt;'
  {'}'},
  body: JSON.stringify({'{'}
    ciphertext: encryptedBase64,
    iv: ivBase64,
    tag: tagBase64
  {'}'})
{'}'});</code></pre>

<h3>Success Response (201)</h3>
<pre><code>{'{'}
  "id": "clxabc123",
  "createdAt": "2026-07-01T08:00:00.000Z"
{'}'}</code></pre>

<hr />

<h2>DELETE /vault/:id</h2>
<p>Permanently delete a vault entry by its ID. This action is irreversible.</p>

<div class="endpoint-header">
	<span class="badge badge-delete">DELETE</span>
	<code>/api/vault/:id</code>
</div>

<pre><code>fetch('/api/vault/clxabc123', {'{'}
  method: 'DELETE',
  headers: {'{'} 'Authorization': 'Bearer &lt;token&gt;' {'}'}
{'}'});</code></pre>

<h3>Responses</h3>
<table>
	<thead><tr><th>Status</th><th>Description</th></tr></thead>
	<tbody>
		<tr><td><code>200</code></td><td>Entry deleted successfully</td></tr>
		<tr><td><code>404</code></td><td>Entry not found or does not belong to user</td></tr>
		<tr><td><code>401</code></td><td>Missing or invalid authorization token</td></tr>
	</tbody>
</table>

<div class="nav-footer">
	<a href="/api/auth" class="nav-btn">← Auth Endpoints</a>
	<a href="/api/errors" class="nav-btn">Error Codes →</a>
</div>

<style>
	.endpoint-header { display: flex; align-items: center; gap: 0.75rem; margin: 1.25rem 0; }
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

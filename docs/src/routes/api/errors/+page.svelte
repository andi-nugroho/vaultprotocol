<svelte:head><title>Error Codes – VaultProtocol API Docs</title></svelte:head>
<h1>Error Codes</h1>
<p>All API errors return a JSON body with a <code>message</code> field and an appropriate HTTP status code.</p>
<hr />
<h2>Error Response Format</h2>
<pre><code>{'{'}
  "error": "UNAUTHORIZED",
  "message": "Invalid or expired token.",
  "statusCode": 401
{'}'}</code></pre>
<h2>HTTP Status Codes</h2>
<table>
	<thead><tr><th>Code</th><th>Error</th><th>Description</th></tr></thead>
	<tbody>
		<tr><td><code>400</code></td><td>BAD_REQUEST</td><td>Missing or invalid request body fields</td></tr>
		<tr><td><code>401</code></td><td>UNAUTHORIZED</td><td>Missing, invalid, or expired JWT token</td></tr>
		<tr><td><code>403</code></td><td>FORBIDDEN</td><td>Token valid but resource access denied</td></tr>
		<tr><td><code>404</code></td><td>NOT_FOUND</td><td>Resource does not exist or was deleted</td></tr>
		<tr><td><code>409</code></td><td>CONFLICT</td><td>Resource already exists (e.g., duplicate email)</td></tr>
		<tr><td><code>429</code></td><td>RATE_LIMITED</td><td>Too many requests – back off and retry</td></tr>
		<tr><td><code>500</code></td><td>INTERNAL_ERROR</td><td>Unexpected server error – contact support</td></tr>
	</tbody>
</table>
<div class="nav-footer">
	<a href="/api/vault" class="nav-btn">← Vault Endpoints</a>
	<a href="/sdk/javascript" class="nav-btn">JavaScript SDK →</a>
</div>
<style>
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

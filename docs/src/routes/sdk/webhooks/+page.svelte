<svelte:head><title>Webhooks – VaultProtocol Docs</title></svelte:head>
<h1>Webhooks</h1>
<p>Webhooks allow your application to receive real-time notifications when events occur in your VaultProtocol workspace. <strong>Coming in v1.1.0.</strong></p>
<hr />
<h2>Planned Events</h2>
<table>
	<thead><tr><th>Event</th><th>Description</th></tr></thead>
	<tbody>
		<tr><td><code>vault.entry.created</code></td><td>A new encrypted entry was added</td></tr>
		<tr><td><code>vault.entry.deleted</code></td><td>An entry was permanently deleted</td></tr>
		<tr><td><code>auth.login</code></td><td>A successful login from a new device/IP</td></tr>
		<tr><td><code>auth.failed</code></td><td>Multiple failed login attempts detected</td></tr>
	</tbody>
</table>
<h2>Webhook Payload</h2>
<pre><code>{'{'}
  "event": "vault.entry.created",
  "timestamp": "2026-07-01T08:00:00.000Z",
  "data": {'{'}
    "id": "clxabc123",
    "userId": "clxuser456"
  {'}'}
{'}'}</code></pre>
<div class="callout callout-warning">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
	<span>Webhook payloads will <strong>never contain plaintext vault data</strong> – only event metadata and IDs. This is a fundamental Zero-Knowledge guarantee.</span>
</div>
<div class="nav-footer">
	<a href="/sdk/javascript" class="nav-btn">← JavaScript SDK</a>
</div>
<style>
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

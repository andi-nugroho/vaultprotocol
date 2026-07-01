<svelte:head><title>Authentication – VaultProtocol Docs</title></svelte:head>
<h1>Authentication</h1>
<p>VaultProtocol uses <strong>JWT (JSON Web Tokens)</strong> for stateless session management. All protected routes require a valid token in the <code>Authorization</code> header.</p>
<hr />
<h2>Token Format</h2>
<pre><code>Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...</code></pre>
<h2>Token Lifetime</h2>
<p>Tokens are valid for <strong>24 hours</strong> from issuance. After expiry, the client must re-authenticate via <a href="/api/auth">POST /auth/login</a>.</p>
<h2>Token Payload</h2>
<pre><code>{'{'}
  "sub": "clx9z...",     // User ID
  "email": "you@example.com",
  "iat": 1751346000,      // Issued at (Unix timestamp)
  "exp": 1751432400       // Expires at (Unix timestamp)
{'}'}</code></pre>
<div class="callout callout-warning">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
	<span>Never store the JWT in <code>localStorage</code> in a production app. Prefer <code>httpOnly</code> cookies or in-memory storage to mitigate XSS risks.</span>
</div>
<div class="nav-footer">
	<a href="/quick-start" class="nav-btn">← Quick Start</a>
	<a href="/concepts/zero-knowledge" class="nav-btn">Zero-Knowledge →</a>
</div>
<style>
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

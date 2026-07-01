<svelte:head>
	<title>Auth Endpoints – VaultProtocol API Docs</title>
</svelte:head>

<h1>Auth Endpoints</h1>
<p>All authentication endpoints are prefixed with <code>/api/auth</code>. No authentication token is required for these routes.</p>

<hr />

<h2>POST /auth/register</h2>
<p>Create a new VaultProtocol user account. The password is hashed using <strong>Argon2id</strong> before being stored. The plaintext password never persists.</p>

<div class="endpoint-header">
	<span class="badge badge-post">POST</span>
	<code>/api/auth/register</code>
</div>

<h3>Request Body</h3>
<table>
	<thead><tr><th>Field</th><th>Type</th><th>Required</th><th>Description</th></tr></thead>
	<tbody>
		<tr><td><code>email</code></td><td>string</td><td>✓</td><td>Valid email address for the account</td></tr>
		<tr><td><code>password</code></td><td>string</td><td>✓</td><td>Master password (min. 8 characters)</td></tr>
	</tbody>
</table>

<pre><code>fetch('/api/auth/register', {'{'}
  method: 'POST',
  headers: {'{'} 'Content-Type': 'application/json' {'}'},
  body: JSON.stringify({'{'}
    email: 'you@example.com',
    password: 'YourMasterPassword123!'
  {'}'})
{'}'});</code></pre>

<h3>Responses</h3>
<table>
	<thead><tr><th>Status</th><th>Description</th></tr></thead>
	<tbody>
		<tr><td><code>201</code></td><td>Account created successfully</td></tr>
		<tr><td><code>400</code></td><td>Validation error (missing fields, weak password)</td></tr>
		<tr><td><code>409</code></td><td>Email already in use</td></tr>
	</tbody>
</table>

<hr />

<h2>POST /auth/login</h2>
<p>Authenticate an existing user. Returns a signed JWT token valid for 24 hours.</p>

<div class="endpoint-header">
	<span class="badge badge-post">POST</span>
	<code>/api/auth/login</code>
</div>

<h3>Request Body</h3>
<table>
	<thead><tr><th>Field</th><th>Type</th><th>Required</th><th>Description</th></tr></thead>
	<tbody>
		<tr><td><code>email</code></td><td>string</td><td>✓</td><td>Registered email address</td></tr>
		<tr><td><code>password</code></td><td>string</td><td>✓</td><td>Master password</td></tr>
	</tbody>
</table>

<pre><code>fetch('/api/auth/login', {'{'}
  method: 'POST',
  headers: {'{'} 'Content-Type': 'application/json' {'}'},
  body: JSON.stringify({'{'}
    email: 'you@example.com',
    password: 'YourMasterPassword123!'
  {'}'})
{'}'});</code></pre>

<h3>Success Response (200)</h3>
<pre><code>{'{'}
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "expiresAt": "2026-07-02T05:00:00.000Z",
  "user": {'{'}
    "id": "clx9z...",
    "email": "you@example.com"
  {'}'}
{'}'}</code></pre>

<h3>Responses</h3>
<table>
	<thead><tr><th>Status</th><th>Description</th></tr></thead>
	<tbody>
		<tr><td><code>200</code></td><td>Authenticated, token returned</td></tr>
		<tr><td><code>401</code></td><td>Invalid email or password</td></tr>
		<tr><td><code>429</code></td><td>Too many login attempts – rate limited</td></tr>
	</tbody>
</table>

<div class="callout callout-info">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
	<span>Include the token in subsequent requests as: <code>Authorization: Bearer &lt;token&gt;</code></span>
</div>

<div class="nav-footer">
	<a href="/quick-start" class="nav-btn">← Quick Start</a>
	<a href="/api/vault" class="nav-btn">Vault Endpoints →</a>
</div>

<style>
	.endpoint-header { display: flex; align-items: center; gap: 0.75rem; margin: 1.25rem 0; }
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

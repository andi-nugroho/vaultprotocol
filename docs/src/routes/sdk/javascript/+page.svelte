<svelte:head><title>JavaScript SDK – VaultProtocol Docs</title></svelte:head>
<h1>JavaScript SDK</h1>
<p>The VaultProtocol JS SDK wraps the Web Crypto API and REST endpoints into a simple, chainable interface. It runs entirely in the browser with zero server-side dependencies.</p>
<hr />
<h2>Installation</h2>
<pre><code># Coming soon – NPM package
npm install @vaultprotocol/sdk

# For now, copy the crypto utility directly from:
# https://github.com/andi-nugroho/vaultprotocol/blob/main/src/lib/utils/crypto.ts</code></pre>
<h2>Initialize the Client</h2>
<pre><code>import {'{'} VaultClient {'}'} from '@vaultprotocol/sdk';

const vault = new VaultClient({'{'}
  baseUrl: 'https://vaultprotocol.web.id/api'
{'}'});</code></pre>
<h2>Authenticate</h2>
<pre><code>const session = await vault.auth.login({'{'}
  email: 'you@example.com',
  password: 'YourMasterPassword123!'
{'}'});

// Session holds the derived encryption key in RAM
// and the JWT token for API calls</code></pre>
<h2>Encrypt & Store</h2>
<pre><code>const entry = await session.vault.create({'{'}
  plaintext: 'My super secret note'
{'}'});

// entry.id – stored in the database (encrypted)
// Plaintext never leaves the browser</code></pre>
<h2>Retrieve & Decrypt</h2>
<pre><code>const entries = await session.vault.list();

for (const entry of entries) {'{'}
  const plaintext = await session.vault.decrypt(entry);
  console.log(plaintext); // 'My super secret note'
{'}'}</code></pre>
<div class="callout callout-info">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
	<span>The SDK is in active development. For early access or contributions, visit the <a href="https://github.com/andi-nugroho/vaultprotocol" target="_blank" rel="noopener noreferrer">GitHub repository</a>.</span>
</div>
<div class="nav-footer">
	<a href="/api/errors" class="nav-btn">← Error Codes</a>
	<a href="/sdk/webhooks" class="nav-btn">Webhooks →</a>
</div>
<style>
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

<svelte:head><title>Key Derivation (PBKDF2) – VaultProtocol Docs</title></svelte:head>
<h1>Key Derivation (PBKDF2)</h1>
<p>VaultProtocol uses <strong>PBKDF2-SHA256</strong> to derive a strong 256-bit symmetric key from your Master Password. This key is used to encrypt and decrypt all vault data.</p>
<hr />
<h2>Why PBKDF2?</h2>
<p>Directly using a password as an encryption key is insecure because passwords are short and predictable. PBKDF2 solves this by applying a pseudorandom function thousands of times, making brute-force attacks computationally expensive.</p>
<h2>Parameters</h2>
<table>
	<thead><tr><th>Parameter</th><th>Value</th><th>Purpose</th></tr></thead>
	<tbody>
		<tr><td>Algorithm</td><td><code>SHA-256</code></td><td>Underlying hash function</td></tr>
		<tr><td>Iterations</td><td><code>600,000</code></td><td>NIST 2024 recommendation</td></tr>
		<tr><td>Salt</td><td>16 bytes (random)</td><td>Prevents rainbow table attacks</td></tr>
		<tr><td>Key Length</td><td>256 bits (32 bytes)</td><td>AES-256 key size</td></tr>
	</tbody>
</table>
<h2>Browser Implementation</h2>
<pre><code>async function deriveKey(password, salt) {'{'}
  const keyMaterial = await crypto.subtle.importKey(
    'raw',
    new TextEncoder().encode(password),
    'PBKDF2',
    false,
    ['deriveKey']
  );

  return crypto.subtle.deriveKey(
    {'{'}
      name: 'PBKDF2',
      salt: salt,          // Uint8Array(16)
      iterations: 600_000,
      hash: 'SHA-256'
    {'}'},
    keyMaterial,
    {'{'} name: 'AES-GCM', length: 256 {'}'},
    false,                 // Key is NOT extractable
    ['encrypt', 'decrypt']
  );
{'}'}</code></pre>
<div class="callout callout-info">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
	<span>The derived <code>CryptoKey</code> is marked as <strong>non-extractable</strong>, meaning it cannot be serialized or read by JavaScript – it only lives in the browser's secure key storage during the session.</span>
</div>
<div class="nav-footer">
	<a href="/concepts/zero-knowledge" class="nav-btn">← Zero-Knowledge</a>
	<a href="/concepts/encryption" class="nav-btn">AES-GCM →</a>
</div>
<style>
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

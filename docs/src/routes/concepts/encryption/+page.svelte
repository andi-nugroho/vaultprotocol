<svelte:head><title>AES-GCM Encryption – VaultProtocol Docs</title></svelte:head>
<h1>AES-GCM Encryption</h1>
<p>VaultProtocol uses <strong>AES-GCM 256-bit</strong> (Advanced Encryption Standard in Galois/Counter Mode) as its symmetric encryption algorithm.</p>
<hr />
<h2>Why AES-GCM?</h2>
<ul>
	<li><strong>Confidentiality</strong> – AES-CTR mode hides the plaintext</li>
	<li><strong>Integrity</strong> – GCM authentication tag detects any tampering</li>
	<li><strong>Performance</strong> – Hardware-accelerated on modern CPUs and browsers</li>
	<li><strong>Standard</strong> – NIST-approved, used in TLS 1.3</li>
</ul>
<h2>Encryption Code</h2>
<pre><code>async function encrypt(key, plaintext) {'{'}
  const iv = crypto.getRandomValues(new Uint8Array(12)); // 96-bit IV
  const encoded = new TextEncoder().encode(plaintext);

  const cipherBuffer = await crypto.subtle.encrypt(
    {'{'} name: 'AES-GCM', iv {'}'},
    key,
    encoded
  );

  // Last 16 bytes of cipherBuffer is the GCM auth tag
  return {'{'}
    ciphertext: btoa(String.fromCharCode(...new Uint8Array(cipherBuffer))),
    iv: btoa(String.fromCharCode(...iv))
  {'}'}
{'}'}</code></pre>
<h2>Decryption Code</h2>
<pre><code>async function decrypt(key, ciphertextBase64, ivBase64) {'{'}
  const cipherBuffer = Uint8Array.from(atob(ciphertextBase64), c => c.charCodeAt(0));
  const iv = Uint8Array.from(atob(ivBase64), c => c.charCodeAt(0));

  const plainBuffer = await crypto.subtle.decrypt(
    {'{'} name: 'AES-GCM', iv {'}'},
    key,
    cipherBuffer
  );

  return new TextDecoder().decode(plainBuffer);
{'}'}</code></pre>
<div class="callout callout-danger">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
	<span><strong>Never reuse an IV</strong> with the same key. Always generate a fresh random IV for each encryption operation using <code>crypto.getRandomValues()</code>.</span>
</div>
<div class="nav-footer">
	<a href="/concepts/key-derivation" class="nav-btn">← Key Derivation</a>
	<a href="/concepts/ephemeral-state" class="nav-btn">Ephemeral RAM →</a>
</div>
<style>
	.nav-footer { display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
	.nav-btn { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; padding: 0.5rem 1rem; border: 1px solid var(--border); border-radius: var(--radius); transition: all 0.15s; }
	.nav-btn:hover { color: var(--text); border-color: var(--border-focus); text-decoration: none; }
</style>

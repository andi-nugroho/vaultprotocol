# VaultProtocol Docs – `docs/`

This directory contains the official documentation site for VaultProtocol, deployed as a **separate Vercel project** on the subdomain `docs.vaultprotocol.web.id`.

## Tech Stack

- **Framework**: SvelteKit 2 + Svelte 5
- **Adapter**: `@sveltejs/adapter-static` (Pure static site for blazing speed and zero serverless function limits)
- **Styling**: Vanilla CSS with CSS variables

## Local Development

```bash
cd docs
pnpm install
pnpm run dev
```

Opens at `http://localhost:5174`

## Pages

| Route                       | Description              |
| --------------------------- | ------------------------ |
| `/`                         | Introduction & overview  |
| `/quick-start`              | Step-by-step API usage   |
| `/authentication`           | JWT token guide          |
| `/concepts/zero-knowledge`  | ZK architecture          |
| `/concepts/key-derivation`  | PBKDF2 details           |
| `/concepts/encryption`      | AES-GCM guide            |
| `/concepts/ephemeral-state` | Ephemeral RAM            |
| `/api/auth`                 | Auth endpoint reference  |
| `/api/vault`                | Vault endpoint reference |
| `/api/errors`               | HTTP error codes         |
| `/sdk/javascript`           | JS SDK docs              |
| `/sdk/webhooks`             | Webhooks (coming soon)   |

## Deploying to Vercel (Subdomain)

1. **Go to Vercel Dashboard** → "Add New Project"
2. **Select the same GitHub repo**: `andi-nugroho/vaultprotocol`
3. Set **Root Directory** to `docs`
4. Framework preset: **SvelteKit** (auto-detected)
5. Click **Deploy**

### Add the Subdomain

1. Go to project **Settings → Domains**
2. Add: `docs.vaultprotocol.web.id`
3. At your DNS provider, add a **CNAME record**:
   - Name: `docs`
   - Value: `cname.vercel-dns.com`

That's it! Vercel handles HTTPS and CDN automatically.

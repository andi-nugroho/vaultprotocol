<div align="center">
  <img src="src/lib/assets/favicon.svg" alt="VAULTPROTOCOL Logo" width="80" height="80" />

# VAULTPROTOCOL

Zero-Knowledge, non-custodial password vault and secure digital notes platform built for privacy and visual excellence.
<br />
A complete ecosystem engineered with military-grade cryptography running 100% locally in the browser with a premium dark aesthetic.

[![BUILD](https://img.shields.io/github/actions/workflow/status/andi-nugroho/vaultprotocol/ci.yml?branch=main&label=BUILD&style=for-the-badge&logo=github&color=FF6626)](https://github.com/andi-nugroho/vaultprotocol/actions)
[![STARS](https://img.shields.io/github/stars/andi-nugroho/vaultprotocol?style=for-the-badge&logo=github&color=F6BD1D)](https://github.com/andi-nugroho/vaultprotocol/stargazers)

</div>

![VAULTPROTOCOL Interface](/static/og-image.png)

- **Live System**: [vaultprotocol.web.id](https://vaultprotocol.web.id)
- **Documentation**: [docs/INTRODUCTION.md](docs/INTRODUCTION.md)

## Why VAULTPROTOCOL

- **Premium Dark UI**: Warm-canvas editorial interface designed for Web3 and enterprise security professionals.
- **Zero-Knowledge Architecture**: Your Master Password NEVER leaves your device. Used exclusively inside your browser's RAM.
- **Military-Grade Cryptography**: AES-GCM (Galois/Counter Mode) and PBKDF2 (100,000 Iterations) for uncompromising security.
- **Fast & Responsive**: Built on SvelteKit and Svelte 5 Runes for industry-leading performance and smooth transitions.
- **Hardware-Accelerated Animations**: Integrated premium GSAP scroll animations optimized for both mobile and desktop.

## Tech Stack

- **Framework**: SvelteKit + Svelte 5 Runes + TypeScript
- **Styling**: Tailwind CSS v4 + Vanilla CSS
- **Cryptography**: Web Crypto API (SubtleCrypto) / AES-GCM / PBKDF2
- **Icons**: Lucide

## Local Development

### Prerequisites

- Node.js 18+
- pnpm 8+

### Install

```bash
pnpm install
```

### Start development server

```bash
pnpm dev
```

Open [http://localhost:5173](http://localhost:5173).

## Scripts

- `pnpm dev`: Start development server
- `pnpm build`: Run production build
- `pnpm preview`: Start production preview server
- `pnpm lint`: Run ESLint and Prettier checks
- `pnpm format`: Format files using Prettier

## Architecture Overview

- `src/routes`: SvelteKit file-based routing and page components.
- `src/lib/components`: Reusable UI components including layout elements.
- `src/lib/server`: Server-side logic and API routes.
- `src/lib/utils`: Cryptography and utility functions.

## Deployment

Optimized for deployment on Vercel (Edge Network Optimized) or any Node.js environment supporting SvelteKit. Includes pre-configured CI pipeline for automated testing.

## Contributing

We welcome contributions to the VAULTPROTOCOL core system. Please read our [CONTRIBUTING.md](CONTRIBUTING.md) for details.

## License

MIT © 2026 Andi Nugroho.

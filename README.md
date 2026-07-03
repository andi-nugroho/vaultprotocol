# 🛡️ VaultProtocol

**VaultProtocol** is a premium, zero-knowledge, non-custodial password vault and secure digital notes platform. It is engineered with military-grade cryptography running 100% locally in the browser, ensuring that your data remains completely private and tamper-proof.

---

## ✨ Key Features

### 🔒 Zero-Knowledge Architecture

VaultProtocol operates on a strict zero-knowledge principle. Your Master Password NEVER leaves your device. It is used exclusively inside your browser's RAM to encrypt and decrypt your data.

### 🛡️ Military-Grade Cryptography

- **AES-GCM (Galois/Counter Mode):** Ensures both the **Confidentiality** (encryption) and **Integrity** (anti-tampering) of your data. Any modification to the ciphertext by a malicious third party will instantly fail the decryption process via MAC (Message Authentication Code) validation.
- **PBKDF2 (100,000 Iterations):** Protects your Master Password against brute-force and dictionary attacks through intensive key stretching.

### 🗄️ Local Storage Isolation

Instead of relying on traditional usernames, VaultProtocol partitions your data based on a **SHA-256 Hash** of your Master Password. This creates isolated "vault namespaces" within the same browser. Logging in with a different password automatically opens a completely separate, isolated vault, making it impossible for attackers to even know if another vault exists.

### 🎨 Premium UI/UX & Animations

- **Warm-Canvas Editorial Interface:** A dark navy aesthetic designed for Web3 and enterprise security professionals.
- **GSAP Scroll Pinning:** Smooth, hardware-accelerated scroll animations optimized for both mobile and desktop.
- **Dynamic Glow Effects:** Ambient cursor tracking effects on the Lock Screen and Global Footer to deliver a highly interactive experience.
- **Premium SVG Icons:** High-fidelity Lucide iconography replaces standard emojis for a polished look.

---

## 🚀 Getting Started

### Prerequisites

Make sure you have [Node.js](https://nodejs.org/) (v18+) and [pnpm](https://pnpm.io/) installed.

### Installation

1. **Clone the repository:**

   ```bash
   git clone https://github.com/andi-nugroho/vaultprotocol.git
   cd vaultprotocol.web.id
   ```

2. **Install dependencies:**

   ```bash
   pnpm install
   ```

3. **Start the development server:**
   ```bash
   pnpm run dev
   ```
   Navigate to `http://localhost:5173` to view the application.

---

## 🏗️ Tech Stack

- **Framework:** SvelteKit (Svelte 5 Runes `$state`, `$effect`)
- **Styling:** Tailwind CSS + Vanilla CSS (Custom Design System)
- **Animations:** GSAP (ScrollTrigger)
- **Cryptography:** Web Crypto API (SubtleCrypto) / AES-GCM / PBKDF2
- **Deployment:** Vercel (Edge Network Optimized)

---

## 🛡️ Security Testing & Penetration

For QA Engineers and Penetration Testers, a dedicated guide has been created to demonstrate the resilience of VaultProtocol against common attack vectors.

Please refer to the `Security_Test_Cases.md` (or the Artifacts generated during development) for detailed walkthroughs on:

1. **Brute Force & Dictionary Attack Protection Test** (PBKDF2 Iteration Demo)
2. **Data Tampering & Integrity Test** (AES-GCM Authentication Tag Demo)
3. **Local Storage Isolation Breach Test** (SHA-256 Namespace Separation Demo)

---

## 📜 License

This project is licensed under the MIT License.

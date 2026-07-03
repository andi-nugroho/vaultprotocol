# Product Requirements Document (PRD)

## VaultProtocol — Platform Password Vault & Secure Digital Notes

**Versi:** 1.0.0  
**Tanggal:** Juni 2026  
**Status:** Draft

---

## 1. Overview

### 1.1 Latar Belakang

VaultProtocol adalah platform berbasis Web/App yang hadir di tengah tingginya kekhawatiran akan privasi data dan peretasan. Platform ini dirancang khusus sebagai brankas kata sandi (_Password Vault_) dan penyimpan catatan digital rahasia (_Secure Digital Notes_) dengan mengusung prinsip _Zero-Knowledge Architecture_.

### 1.2 Tujuan Produk

- Menyediakan brankas digital yang 100% aman di mana proses enkripsi dan dekripsi dilakukan secara eksklusif di sisi klien (_client-side_).
- Memastikan bahwa peladen (_server_) tidak pernah menerima, memproses, atau menyimpan _Master Key_ atau data pengguna dalam bentuk _plaintext_.
- Memberikan antarmuka yang premium, editorial, dan ramah pengguna tanpa mengorbankan fondasi keamanan sekelas militer.

### 1.3 Target Pengguna

- **Developer & SysAdmin:** Membutuhkan ruang aman untuk kredensial server, _API keys_, dan _environment variables_.
- **Profesional Medis, Finansial & Hukum:** Memerlukan brankas yang mematuhi standar privasi ketat untuk dokumen legal atau data rahasia klien.
- **Privacy Advocates:** Pengguna awam yang menginginkan privasi data mutlak dari ancaman kebocoran data.

### 1.4 Nilai Utama (Value Proposition)

| Masalah                                | Solusi VaultProtocol                                                                                                                   |
| -------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| Kekhawatiran data diretas dari server  | **Zero-Knowledge Architecture**: Data dikunci langsung dari _browser_, server hanya menyimpan _ciphertext_ acak.                       |
| Pengalaman aplikasi keamanan yang kaku | **Warm-Canvas Editorial Interface**: Desain premium dengan animasi mikro (_coin falling_) yang memberi kepuasan saat memperkuat sandi. |
| Ketergantungan pada koneksi dan vendor | **Ekspor/Impor Mandiri**: Kemampuan mencadangkan seluruh isi brankas dalam format _Encrypted JSON_ untuk _offline backup_.             |

---

## 2. Requirements

### 2.1 Functional Requirements

| ID    | Requirement                                                                                                  | Prioritas |
| ----- | ------------------------------------------------------------------------------------------------------------ | --------- |
| FR-01 | Pengguna dapat mendaftar dengan membuat _Master Password_ lokal yang kuat                                    | P0        |
| FR-02 | Sistem mengevaluasi kekuatan sandi dan memicu animasi insentif visual (`Coin-Falling3.webm`) jika sandi kuat | P0        |
| FR-03 | Pengguna dapat menambahkan, mengedit, dan menghapus kata sandi atau catatan rahasia                          | P0        |
| FR-04 | Kriptografi AES-256 dieksekusi 100% di _browser_ sebelum data dikirim ke _backend_                           | P0        |
| FR-05 | Pengguna dapat melihat daftar _vault items_ di dalam antarmuka bernuansa _Dark Navy_                         | P0        |
| FR-06 | Pengguna dapat melakukan pencarian item brankas setelah data didekripsi di klien                             | P1        |
| FR-07 | Pengguna dapat mengunduh seluruh isi brankas (_Export_) dalam format _Encrypted JSON_                        | P1        |
| FR-08 | Pengguna dapat mengimpor berkas _Encrypted JSON_ untuk memulihkan keseluruhan isi brankas                    | P1        |
| FR-09 | Integrasi _Public API_ mandiri untuk sinkronisasi via aplikasi pihak ketiga (`api.vaultprotocol.web.id`)     | P2        |
| FR-10 | Halaman dokumentasi teknis publik dan panduan pengguna (`docs.vaultprotocol.web.id`)                         | P2        |

### 2.2 Non-Functional Requirements

| ID     | Requirement                                                                                                     |
| ------ | --------------------------------------------------------------------------------------------------------------- |
| NFR-01 | **Security:** _Master Key_ tidak pernah dikirimkan ke server dalam kondisi apa pun                              |
| NFR-02 | **Performance:** Algoritma Crypto-JS harus berjalan mulus tanpa menghalangi UI (_non-blocking_)                 |
| NFR-03 | **UI/UX:** Wajib mengadopsi palet warna _Warm Canvas_, _Coral CTA_, dan tipografi editorial Anthropic           |
| NFR-04 | **Asset Optimization:** Eksekusi muat aset Vektor SVG (`logo.svg`, `world-light.png`) dan WebM harus dioptimasi |
| NFR-05 | Tampilan responsif optimal di berbagai perangkat (Mobile-first hingga 1440px)                                   |

---

## 3. Core Features

### 3.1 Autentikasi (Zero-Knowledge Auth)

- Registrasi tidak menyimpan _password_ mentah. Kredensial pendaftaran (melalui enkripsi ringan sekunder) hanya ditujukan untuk otentikasi sesi (membuktikan hak akses akun kepada API).
- Kunci enkripsi data (_Master Key_) diturunkan (KDF/PBKDF2) murni dari frasa sandi secara lokal di memori klien.
- Animasi interaktif `Coin-Falling3.webm` berjalan saat _Master Key_ yang diketik pengguna dinyatakan memenuhi standar entropi keamanan tertinggi.

### 3.2 Manajemen Brankas (Vault)

- Antarmuka utama (_product chrome_) menggunakan latar _Dark Navy_ (`#181715`) memberikan kesan terisolasi, serius, dan aman.
- Mendukung tipe _item_: Kredensial Kata Sandi (URL, Username, Password) dan Catatan Teks Bebas (_Secure Notes_).
- Menyediakan fitur penyalinan ke papan klip (_Copy to Clipboard_) cerdas yang membersihkan salinan otomatis dalam 30 detik untuk mencegah pencurian oleh aplikasi lain.

### 3.3 Enkripsi & Dekripsi Client-Side (AES-256)

- Ketika aksi _Simpan_ ditekan, seluruh data formulir dirangkai menjadi objek JSON dan langsung dienkripsi dengan AES-256.
- Server _backend_ hanya menerima muatan berupa `item_id`, `user_id`, dan _encrypted blob_ (_ciphertext_).
- Ketika data ditarik dari _backend_, dekripsi (_decryption_) terjadi secara seketika (_on-the-fly_) di sisi peramban klien.

### 3.4 Ekspor / Impor Offline

- Memungkinkan ekspor seluruh _ciphertext_ milik pengguna ke dalam sebuah berkas tunggal `.json`.
- Mekanisme impor memparsing berkas `.json` lalu membongkar datanya ke memori aplikasi lokal sesudah pengguna memasukkan _Master Key_ yang tepat.

---

## 4. User Flow

### 4.1 Registrasi & Pembuatan Master Key

```
Halaman Landing (Desain Warm Canvas + world-light.png sebagai aksen)
    ↓
Klik CTA utama (Warna Coral #cc785c)
    ↓
Form Registrasi: Email & Master Password
    ↓
[Validasi Kekuatan Sandi di Klien berjalan seketika]
    ├── Sandi Lemah: Indikator Peringatan
    └── Sandi Kuat: Memutar animasi Coin-Falling3.webm
    ↓
Generasi Master Key (PBKDF2) dieksekusi secara lokal
    ↓
Pembuatan akun API di server, namun Master Key tetap di RAM Browser
```

### 4.2 Tambah Catatan & Enkripsi

```
Dashboard Utama (Dark Navy Surface)
    ↓
Klik Tombol "+ New Note"
    ↓
Isi atribut form (Judul, Teks, dll)
    ↓
Klik "Simpan"
    ↓
Browser mengenkripsi data form menggunakan Master Key (AES-256) -> Mengubahnya menjadi Ciphertext acak
    ↓
Kirim API request (POST) ke backend HANYA berisi Ciphertext
    ↓
Item tersimpan & tampil di daftar brankas
```

---

## 5. Architecture

### 5.1 Tech Stack

| Layer                | Teknologi           | Alasan                                                                                                            |
| -------------------- | ------------------- | ----------------------------------------------------------------------------------------------------------------- |
| Framework            | **SvelteKit**       | _Framework_ reaktif tanpa VDOM; ringan, sangat cepat, ideal untuk _crypto logic_ berat di sisi _client_.          |
| Bahasa               | **TypeScript**      | Memastikan _type safety_ secara _end-to-end_ untuk integritas data.                                               |
| Styling              | **Tailwind CSS**    | Praktis untuk mengimplementasikan _design tokens_ (_Warm Canvas_, _Coral_, dll).                                  |
| Kriptografi          | **Crypto-JS**       | Standar implementasi _browser-compatible_ untuk enkripsi AES-256 dan PBKDF2.                                      |
| Animasi              | **Framer / GSAP**   | Mengeksekusi transisi mikro dan pergerakan aset interaktif (`Coin-Falling3.webm`).                                |
| Database             | **PostgreSQL**      | Tangguh, handal, ideal untuk menyimpan data terstruktur pengguna & relasinya.                                     |
| ORM                  | **Prisma**          | _Type-safe interaction_ ke database. DX (_Developer Experience_) terbaik.                                         |
| Caching & Rate-Limit | **Redis (Upstash)** | Digunakan untuk _rate-limiting_ API otentikasi (mencegah _brute-force_) dan _caching_ memori berkecepatan tinggi. |
| Package Manager      | **pnpm**            | Instalasi dependensi super cepat, ketat (_strict_), dan sangat hemat ruang _disk_.                                |

### 5.2 Topologi & Ekosistem Subdomain

Untuk memastikan isolasi tugas teknis dan stabilitas, platform VaultProtocol dipecah dan diarahkan secara independen melalui arsitektur multikonteks (aplikasi web, _backend_ publik, dan portal panduan):

1. **Main Vault App:** `https://vaultprotocol.web.id` — Wadah aplikasi klien utama di mana pengguna bisa mendaftar, mengakses brankas, mengenkripsi catatan, dan mengevaluasi indikator desain.
2. **Public API Service:** `https://api.vaultprotocol.web.id` — Layanan basis peladen terpisah (_headless_) yang didedikasikan secara eksklusif untuk mendistribusikan titik akhir (_endpoints_) API Publik yang bisa digunakan pengguna atau aplikasi pihak ketiga.
3. **Documentation Hub:** `https://docs.vaultprotocol.web.id` — Portal dokumentasi teknis statis yang menyimpan _API References_, konsep _Zero-Knowledge Architecture_, dan panduan sinkronisasi produk.

### 5.3 Diagram Arsitektur

```text
┌─────────────────────────────────────────────────────┐
│                    USER (Browser)                   │
│          [ Master Key hanya ada di RAM klien ]      │
└─────────────────────┬───────────────────────────────┘
                      │ (HANYA MENGIRIM CIPHERTEXT ACAK)
                      ▼ HTTPS
┌─────────────────────────────────────────────────────┐
│                   SVELTEKIT APP                     │
│  ┌───────────────────────────────────────────────┐  │
│  │                API Endpoints                  │  │
│  │  - POST /api/auth                             │  │
│  │  - POST /api/vault                            │  │
│  └───────────────────────────────────────────────┘  │
└─────────────────────┬───────────────────────────────┘
                      │ Prisma ORM
                      ▼
┌─────────────────────────────────────────────────────┐
│                  POSTGRESQL DB                      │
│     (Hanya menyimpan Ciphertext, tidak bisa dibaca) │
└─────────────────────────────────────────────────────┘
```

---

## 6. Database Schema (Zero-Knowledge Version)

### 6.1 Prisma Schema

```prisma
generator client {
  provider = "prisma-client-js"
}

datasource db {
  provider = "postgresql"
  url      = env("DATABASE_URL")
}

model User {
  id             String      @id @default(cuid())
  email          String      @unique
  // Hashed password khusus hanya untuk otentikasi sesi API (BUKAN Master Key Enkripsi)
  authHash       String
  createdAt      DateTime    @default(now())

  vaultItems     VaultItem[]
}

model VaultItem {
  id             String   @id @default(cuid())
  userId         String
  // Seluruh data (termasuk judul, username, note) dibungkus mati di field ini
  encryptedBlob  String
  iv             String   // Initialization Vector (wajib untuk AES)
  createdAt      DateTime @default(now())
  updatedAt      DateTime @updatedAt

  user           User     @relation(fields: [userId], references: [id], onDelete: Cascade)
}
```

> **Catatan Arsitektural:** Metadata yang sangat sensitif seperti "Judul Catatan" sekalipun **wajib** dimasukkan ke dalam `encryptedBlob` agar peladen sama sekali buta (_blind_) terhadap isi atau konteks dari data tersebut.

---

## 7. Design & Technical Constraints

### 7.1 Design Constraints (Berdasarkan Panduan Referensi)

| Aset & Estetika                | Panduan Implementasi                                                                                                                                                                                                     |
| ------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| **`logo.svg` & `favicon.svg`** | Ditempatkan di pojok kiri bar navigasi (_Top Nav_). Menggunakan latar belakang kanvas bernuansa _cream_ (`#faf9f5`) dengan font editorial humanis (_StyreneB/Inter_).                                                    |
| **`world-light.png`**          | Disematkan pada _Hero Section_ halaman depan. Merupakan representasi abstrak koneksi tak terbatas untuk kebebasan sinkronisasi global yang ditawarkan platform.                                                          |
| **`Coin-Falling3.webm`**       | Berfungsi sebagai elemen visual psikologis (_rewarding experience_). Hanya diputar apabila level entropi _Master Password_ pengguna dinilai sangat tangguh oleh kalkulator di form.                                      |
| **Tombol Utama (CTA)**         | Eksklusif dilapisi warna _Coral_ (`#cc785c`) untuk menciptakan _brand voltage_ dan tegangan visual. Menghindari pemakaian warna SaaS pasaran (seperti biru cerah).                                                       |
| **Area Editor (Brankas)**      | Area pengelolaan sandi dan teks dalam aplikasi meniru estetika _code-window-card_ bernuansa gelap (_Dark Navy Surface_ `#181715`). Memberikan kesan ruang operasi bawah tanah yang mutlak aman dan _developer-friendly_. |

### 7.2 Technical Constraints

- Semua aset multimedia berukuran besar (`Coin-Falling3.webm`) harus diberi atribut penangguhan muatan (_lazy loading_ atau `preload="none"`) agar _Time-to-Interactive_ SvelteKit tetap kilat.
- Proses pembangkitan kunci lokal (_Key Derivation/PBKDF2_) umumnya memakan kalkulasi CPU selama sepersekian detik. Antarmuka harus memberikan respons umpan balik pemuatan (_loading state_) secara halus dan interaktif agar _browser_ tidak terlihat _freeze_.
- Penggunaan API peramban seperti `localStorage` atau `sessionStorage` **dilarang keras** untuk sekadar menyimpan _Master Key_. Kunci ini hanya boleh hidup secara pasif di dalam _State Memory_ aplikasi (Context) yang otomatis sirna di kala halaman disegarkan atau tab ditutup.
- **Dependency Management:** Proyek ini secara ketat mewajibkan penggunaan **`pnpm`** untuk proses instalasi dependensi demi menjaga kecepatan eksekusi (_CI/CD_) dan efisiensi ruang _node_modules_.
- **Caching & Rate Limiting:** Jalur integrasi API wajib menggunakan **Redis** (seperti Upstash) untuk membatasi laju percobaan masuk (_rate-limit_), memblokir bot, dan menyajikan _cache_ sementara untuk kueri yang sering dipanggil.

### 7.3 Environment Variables

```env
# Koneksi Prisma ke Database
DATABASE_URL="postgresql://user:pass@host:5432/vaultprotocol"
# Rahasia penandatanganan token JWT untuk akses API Endpoint
JWT_SECRET="rahasia-untuk-otentikasi-sesi-api"

# Basis URL Ekosistem Terdistribusi (CORS & Meta Data)
PUBLIC_APP_URL="https://vaultprotocol.web.id"
PUBLIC_API_URL="https://api.vaultprotocol.web.id"
PUBLIC_DOCS_URL="https://docs.vaultprotocol.web.id"
```

---

## 8. Selaras Materi Akademis (Academic Mapping)

### A. Klasifikasi Algoritma Kriptografi

- **Jenis Kriptografi:** Aplikasi ini menggunakan **Kriptografi Konvensional / Simetris (Symmetric-key Encryption)**, di mana satu kunci yang sama digunakan untuk proses enkripsi dan dekripsi secara lokal di sisi client.
- **Algoritma Utama:** Implementasi menggunakan algoritma **Rijndael (AES-256)**. Pilihan ini merujuk langsung pada materi komponen kriptografi modern tipe simetris (kunci privat) yang berbasis class penyedia kriptografi modern.

### B. Pemenuhan CIA Triad & Aspek Keamanan

Aplikasi VaultProtocol dirancang untuk memenuhi pilar pengamanan sistem komputer sebagai berikut:

1. **Confidentiality / Privacy (Kerahasiaan):** Melindungi data sensitif (catatan/password) dari penyadapan (database breach) melalui enkripsi client-side (Zero-Knowledge). Server murni hanya menyimpan opaque ciphertext blobs.
2. **Integrity (Integritas Data):** Menggunakan mode enkripsi terotentikasi (AES-GCM/CBC dengan validation tag) untuk menjamin informasi tidak dapat dimodifikasi secara ilegal saat transit (mencegah spoofing atau tampering). Jika ciphertext diubah 1 bit saja, proses dekripsi otomatis gagal.
3. **Authentication & Access Control:** Menerapkan otentikasi berbasis "What you know" (Master Key) yang diolah via fungsi derivasi PBKDF2 di memori RAM sementara. Skema ini secara otomatis membangun Role-Based Access Control yang ketat di mana hanya pemegang Master Key asli yang memiliki otorisasi untuk membaca plaintext data.

### C. Proteksi Terhadap Kriptanalisis Klasik

- Berbeda dengan algoritma kriptografi klasik (seperti Caesar Cipher atau Vigenere Cipher) yang rentan terhadap **Ciphertext-only attack** melalui metode **Analisis Frekuensi** akibat pola kemunculan huruf yang tetap (karakteristik statistik tidak tersembunyi).
- VaultProtocol kebal 100% terhadap Analisis Frekuensi dan Metode Terkaan karena algoritma Rijndael/AES-256 menghasilkan output ciphertext yang memiliki distribusi frekuensi acak sempurna (flat distribution).

---

## Appendix: Prioritas MVP vs Future

| Fitur                                       | MVP (v1.0) | Future (v2.0+) |
| ------------------------------------------- | ---------- | -------------- |
| Zero-Knowledge Master Key Generation        | ✅         | —              |
| AES-256 Client-Side Encryption              | ✅         | —              |
| UI/UX Integrasi Warm Canvas & Navy Editor   | ✅         | —              |
| Manajemen Sandi & Teks Bebas                | ✅         | —              |
| Ekspor / Impor _Encrypted JSON_             | ✅         | —              |
| Otentikasi Multi-Faktor (2FA TOTP)          | —          | ✅             |
| Otentikasi Hardware (_Passkeys_ / WebAuthn) | —          | ✅             |
| _Native Mobile App_ (Integrasi Biometrik)   | —          | ✅             |
| _Secure Sharing_ Berbasis Kunci Publik RSA  | —          | ✅             |

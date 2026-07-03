const ITERATIONS = 100_000;
const KEY_LENGTH = 256;
const DIGEST = 'SHA-256';
const ENCRYPTION_ALGORITHM = 'AES-GCM';
const IV_LENGTH = 12; // 12 bytes direkomendasikan untuk performa dan keamanan optimal AES-GCM
const SALT_LENGTH = 16;

/**
 * Menurunkan kunci AES-GCM 256-bit dari password mentah menggunakan PBKDF2.
 */
async function deriveKey(password: string, salt: Uint8Array): Promise<CryptoKey> {
	const enc = new TextEncoder();
	const keyMaterial = await crypto.subtle.importKey(
		'raw',
		enc.encode(password),
		{ name: 'PBKDF2' },
		false,
		['deriveKey']
	);

	return crypto.subtle.deriveKey(
		{
			name: 'PBKDF2',
			salt: salt as unknown as BufferSource,
			iterations: ITERATIONS,
			hash: DIGEST
		},
		keyMaterial,
		{ name: ENCRYPTION_ALGORITHM, length: KEY_LENGTH },
		false,
		['encrypt', 'decrypt']
	);
}

/**
 * Mengenkripsi teks plaintext menggunakan AES-GCM dan password pengguna.
 * Mengembalikan string Base64 yang berisi: Salt (16 bytes) + IV (12 bytes) + Ciphertext + Tag
 */
export async function encryptText(plaintext: string, password: string): Promise<string> {
	// 1. Bangkitkan Salt dan IV secara acak yang aman secara kriptografi
	const salt = crypto.getRandomValues(new Uint8Array(SALT_LENGTH));
	const iv = crypto.getRandomValues(new Uint8Array(IV_LENGTH));

	// 2. Turunkan kunci enkripsi dari password pengguna
	const key = await deriveKey(password, salt);

	// 3. Eksekusi Enkripsi
	const enc = new TextEncoder();
	const ciphertextBuffer = await crypto.subtle.encrypt(
		{
			name: ENCRYPTION_ALGORITHM,
			iv: iv
		},
		key,
		enc.encode(plaintext)
	);

	// 4. Gabungkan Salt + IV + Ciphertext menjadi satu kesatuan array
	const ciphertext = new Uint8Array(ciphertextBuffer);
	const combined = new Uint8Array(salt.length + iv.length + ciphertext.length);
	combined.set(salt, 0);
	combined.set(iv, salt.length);
	combined.set(ciphertext, salt.length + iv.length);

	// 5. Konversi ke Base64 agar mudah disalin/disimpan pengguna
	return bufferToBase64(combined);
}

/**
 * Mendekripsi string Base64 (Salt + IV + Ciphertext) menggunakan password pengguna.
 */
export async function decryptText(encryptedBase64: string, password: string): Promise<string> {
	try {
		// 1. Decode Base64 kembali menjadi Uint8Array
		const combined = base64ToBuffer(encryptedBase64);

		if (combined.length < SALT_LENGTH + IV_LENGTH) {
			throw new Error('Format data tidak valid.');
		}

		// 2. Ekstrak Salt, IV, dan Ciphertext asli
		const salt = combined.slice(0, SALT_LENGTH);
		const iv = combined.slice(SALT_LENGTH, SALT_LENGTH + IV_LENGTH);
		const ciphertext = combined.slice(SALT_LENGTH + IV_LENGTH);

		// 3. Turunkan kunci dekripsi menggunakan salt yang terekstrak
		const key = await deriveKey(password, salt);

		// 4. Eksekusi Dekripsi (secara otomatis memvalidasi tag integritas)
		const decryptedBuffer = await crypto.subtle.decrypt(
			{
				name: ENCRYPTION_ALGORITHM,
				iv: iv
			},
			key,
			ciphertext
		);

		// 5. Konversi kembali menjadi teks
		const dec = new TextDecoder();
		return dec.decode(decryptedBuffer);
	} catch (_error) {
		// Menangkap kegagalan dekripsi (baik karena password salah, atau ciphertext diubah / corrupt)
		throw new Error('Dekripsi gagal! Password salah atau data telah dimanipulasi.', {
			cause: _error
		});
	}
}

// Utilitas: Konversi ArrayBuffer ke Base64
function bufferToBase64(buffer: Uint8Array): string {
	const binString = Array.from(buffer, (x) => String.fromCodePoint(x)).join('');
	return btoa(binString);
}

// Utilitas: Konversi Base64 ke ArrayBuffer
function base64ToBuffer(base64: string): Uint8Array {
	const binString = atob(base64);
	return Uint8Array.from(binString, (m) => m.codePointAt(0)!);
}

/**
 * Mengenkripsi buffer biner (untuk pemrosesan file di server-side).
 */
export async function encryptBuffer(buffer: ArrayBuffer, password: string): Promise<Uint8Array> {
	const salt = crypto.getRandomValues(new Uint8Array(SALT_LENGTH));
	const iv = crypto.getRandomValues(new Uint8Array(IV_LENGTH));
	const key = await deriveKey(password, salt);

	const ciphertextBuffer = await crypto.subtle.encrypt(
		{ name: ENCRYPTION_ALGORITHM, iv: iv },
		key,
		buffer
	);

	const ciphertext = new Uint8Array(ciphertextBuffer);
	const combined = new Uint8Array(salt.length + iv.length + ciphertext.length);
	combined.set(salt, 0);
	combined.set(iv, salt.length);
	combined.set(ciphertext, salt.length + iv.length);
	return combined;
}

/**
 * Mendekripsi buffer biner (untuk pemrosesan file di server-side).
 */
export async function decryptBuffer(combined: Uint8Array, password: string): Promise<Uint8Array> {
	if (combined.length < SALT_LENGTH + IV_LENGTH) {
		throw new Error('Format data tidak valid.');
	}

	const salt = combined.slice(0, SALT_LENGTH);
	const iv = combined.slice(SALT_LENGTH, SALT_LENGTH + IV_LENGTH);
	const ciphertext = combined.slice(SALT_LENGTH + IV_LENGTH);

	try {
		const key = await deriveKey(password, salt);
		const decryptedBuffer = await crypto.subtle.decrypt(
			{ name: ENCRYPTION_ALGORITHM, iv: iv },
			key,
			ciphertext
		);
		return new Uint8Array(decryptedBuffer);
	} catch (_error) {
		throw new Error('Dekripsi gagal! Password salah atau data telah dimanipulasi.', {
			cause: _error
		});
	}
}

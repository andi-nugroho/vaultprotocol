import CryptoJS from 'crypto-js';

/**
 * VaultProtocol Core Cryptography
 *
 * IMPORTANT: In a true Zero-Knowledge Architecture, the Master Key NEVER leaves the client.
 * The derived key is used purely for local AES encryption/decryption.
 */

const PBKDF2_ITERATIONS = 100000;
const KEY_SIZE_WORDS = 256 / 32; // 256 bits

/**
 * Derives a strong 256-bit Master Key from the user's passphrase and email (used as salt).
 * @param passphrase The plain text master password
 * @param email The user's email, used as salt to prevent precomputed dictionary attacks
 * @returns A hex string of the derived key
 */
export function deriveMasterKey(passphrase: string, email: string): string {
	const salt = CryptoJS.enc.Utf8.parse(email.toLowerCase());

	// PBKDF2 with SHA256, 100,000 iterations for defense against brute-forcing
	const key = CryptoJS.PBKDF2(passphrase, salt, {
		keySize: KEY_SIZE_WORDS,
		iterations: PBKDF2_ITERATIONS,
		hasher: CryptoJS.algo.SHA256
	});

	return key.toString(CryptoJS.enc.Hex);
}

/**
 * Encrypts a plaintext string (e.g. JSON stringified object) using AES-256
 * @param plaintext The data to encrypt
 * @param masterKeyHex The hex string of the derived master key
 * @returns Object containing the ciphertext and the randomly generated IV
 */
export function encryptData(plaintext: string, masterKeyHex: string) {
	const key = CryptoJS.enc.Hex.parse(masterKeyHex);
	// Generate a secure random 128-bit IV for every encryption operation
	const iv = CryptoJS.lib.WordArray.random(128 / 8);

	const encrypted = CryptoJS.AES.encrypt(plaintext, key, {
		iv: iv,
		mode: CryptoJS.mode.CBC,
		padding: CryptoJS.pad.Pkcs7
	});

	return {
		ciphertext: encrypted.ciphertext.toString(CryptoJS.enc.Base64),
		iv: iv.toString(CryptoJS.enc.Hex)
	};
}

/**
 * Decrypts a ciphertext back to plaintext using AES-256
 * @param ciphertext Base64 encoded ciphertext
 * @param ivHex Hex encoded IV
 * @param masterKeyHex The hex string of the derived master key
 * @returns The decrypted plaintext string
 */
export function decryptData(ciphertext: string, ivHex: string, masterKeyHex: string): string {
	const key = CryptoJS.enc.Hex.parse(masterKeyHex);
	const iv = CryptoJS.enc.Hex.parse(ivHex);

	const cipherParams = CryptoJS.lib.CipherParams.create({
		ciphertext: CryptoJS.enc.Base64.parse(ciphertext)
	});

	const decrypted = CryptoJS.AES.decrypt(cipherParams, key, {
		iv: iv,
		mode: CryptoJS.mode.CBC,
		padding: CryptoJS.pad.Pkcs7
	});

	return decrypted.toString(CryptoJS.enc.Utf8);
}

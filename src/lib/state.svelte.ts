let sessionKey = $state<string | null>(null);
let pendingDecryptPayload = $state<string | null>(null);
let lang = $state<'EN' | 'ID'>('EN');

// Derive a short hash from sessionKey for localStorage namespace isolation
async function deriveStorageHash(key: string): Promise<string> {
	const enc = new TextEncoder();
	const hashBuffer = await crypto.subtle.digest('SHA-256', enc.encode('vault_ns_v1:' + key));
	const hashArray = Array.from(new Uint8Array(hashBuffer));
	return hashArray
		.slice(0, 8)
		.map((b) => b.toString(16).padStart(2, '0'))
		.join('');
}

let _storageHash = $state<string | null>(null);

export const vaultState = {
	get sessionKey() {
		return sessionKey;
	},
	set sessionKey(key: string | null) {
		sessionKey = key;
		_storageHash = null; // reset on key change
	},
	get isUnlocked() {
		return sessionKey !== null && sessionKey.trim() !== '';
	},
	get storageHash() {
		return _storageHash;
	},
	async ensureStorageHash(): Promise<string> {
		if (!sessionKey) return 'anonymous';
		if (_storageHash) return _storageHash;
		const h = await deriveStorageHash(sessionKey);
		_storageHash = h;
		return h;
	},
	get pendingDecryptPayload() {
		return pendingDecryptPayload;
	},
	set pendingDecryptPayload(payload: string | null) {
		pendingDecryptPayload = payload;
	},
	lock() {
		sessionKey = null;
		_storageHash = null;
	},
	get lang() {
		return lang;
	},
	set lang(value: 'EN' | 'ID') {
		lang = value;
	}
};

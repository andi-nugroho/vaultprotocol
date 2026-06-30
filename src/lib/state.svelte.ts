let masterKey = $state<string | null>(null);

export const vaultState = {
	get masterKey() {
		return masterKey;
	},
	set masterKey(key: string | null) {
		masterKey = key;
	}
};

let masterKey = $state<string | null>(null);
let lang = $state<'EN' | 'ID'>('EN');

export const vaultState = {
	get masterKey() {
		return masterKey;
	},
	set masterKey(key: string | null) {
		masterKey = key;
	},
	get lang() {
		return lang;
	},
	set lang(value: 'EN' | 'ID') {
		lang = value;
	}
};

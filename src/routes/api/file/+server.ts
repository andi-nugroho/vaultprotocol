import { error } from '@sveltejs/kit';
import type { RequestHandler } from './$types';
import { encryptBuffer, decryptBuffer } from '$lib/crypto';

export const POST: RequestHandler = async ({ request }) => {
	const data = await request.formData();
	const password = data.get('password') as string;
	const file = data.get('file') as File;
	const action = data.get('action') as 'encrypt' | 'decrypt';

	if (!password || !file || !action) {
		throw error(400, 'Semua kolom wajib diisi (password, file, action).');
	}

	// Batas maksimal 10MB
	if (file.size > 10 * 1024 * 1024) {
		throw error(400, 'Ukuran file maksimal adalah 10MB.');
	}

	try {
		const arrayBuffer = await file.arrayBuffer();
		let processedBuffer: Uint8Array;
		let filename = file.name;
		const mimeType = 'application/octet-stream';

		if (action === 'encrypt') {
			processedBuffer = await encryptBuffer(arrayBuffer, password);
			filename = `${file.name}.enc`;
		} else {
			const uint8Array = new Uint8Array(arrayBuffer);
			processedBuffer = await decryptBuffer(uint8Array, password);

			// Hapus ekstensi .enc jika ada
			if (filename.endsWith('.enc')) {
				filename = filename.slice(0, -4);
			}
			// Mime-type akan ditebak oleh browser dari ekstensi asli
		}

		return new Response(processedBuffer as BodyInit, {
			headers: {
				'Content-Type': mimeType,
				'Content-Disposition': `attachment; filename="${filename}"`
			}
		});
	} catch (err: unknown) {
		throw error(500, err instanceof Error ? err.message : 'Terjadi kesalahan saat memproses file.');
	}
};

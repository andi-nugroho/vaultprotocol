import { json } from '@sveltejs/kit';
import { prisma } from '$lib/server/prisma';
import { jwtVerify } from 'jose';
import type { RequestHandler } from './$types';
import { env } from '$env/dynamic/private';

async function authenticate(cookies: { get: (name: string) => string | undefined }) {
	const token = cookies.get('vault_session');
	if (!token) return null;
	try {
		const JWT_SECRET = new TextEncoder().encode(env.JWT_SECRET || 'fallback-secret');
		const { payload } = await jwtVerify(token, JWT_SECRET);
		return payload.userId as string;
	} catch {
		return null;
	}
}

export const GET: RequestHandler = async ({ cookies }) => {
	const userId = await authenticate(cookies);
	if (!userId) return json({ error: 'Unauthorized' }, { status: 401 });

	const items = await prisma.vaultItem.findMany({
		where: { userId },
		orderBy: { updatedAt: 'desc' }
	});

	return json({ items });
};

export const POST: RequestHandler = async ({ request, cookies }) => {
	const userId = await authenticate(cookies);
	if (!userId) return json({ error: 'Unauthorized' }, { status: 401 });

	const { encryptedBlob, iv } = await request.json();

	if (!encryptedBlob || !iv) {
		return json({ error: 'Data tidak lengkap' }, { status: 400 });
	}

	const item = await prisma.vaultItem.create({
		data: {
			userId,
			encryptedBlob,
			iv
		}
	});

	return json({ success: true, item });
};

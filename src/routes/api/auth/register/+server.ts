import { json } from '@sveltejs/kit';
import { prisma } from '$lib/server/prisma';
import type { RequestHandler } from './$types';

export const POST: RequestHandler = async ({ request }) => {
	try {
		const { email, authHash } = await request.json();

		if (!email || !authHash) {
			return json({ error: 'Email dan password dibutuhkan' }, { status: 400 });
		}

		const existingUser = await prisma.user.findUnique({ where: { email } });
		if (existingUser) {
			return json({ error: 'Email sudah terdaftar' }, { status: 400 });
		}

		const user = await prisma.user.create({
			data: {
				email,
				authHash
			}
		});

		return json({ success: true, userId: user.id });
	} catch (e) {
		console.error(e);
		return json(
			{
				error: 'Terjadi kesalahan pada server',
				details: String(e),
				stack: e instanceof Error ? e.stack : undefined
			},
			{ status: 500 }
		);
	}
};

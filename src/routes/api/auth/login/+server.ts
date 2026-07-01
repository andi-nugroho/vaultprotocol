import { json } from '@sveltejs/kit';
import { prisma } from '$lib/server/prisma';
import { SignJWT } from 'jose';
import type { RequestHandler } from './$types';
import { env } from '$env/dynamic/private';

export const POST: RequestHandler = async ({ request, cookies }) => {
	try {
		const { email, authHash } = await request.json();

		const user = await prisma.user.findUnique({ where: { email } });
		if (!user || user.authHash !== authHash) {
			return json({ error: 'Kredensial tidak valid' }, { status: 401 });
		}

		const JWT_SECRET = new TextEncoder().encode(env.JWT_SECRET || 'fallback-secret');
		const token = await new SignJWT({ userId: user.id })
			.setProtectedHeader({ alg: 'HS256' })
			.setIssuedAt()
			.setExpirationTime('2h')
			.sign(JWT_SECRET);

		cookies.set('vault_session', token, {
			path: '/',
			httpOnly: true,
			sameSite: 'strict',
			secure: process.env.NODE_ENV === 'production',
			maxAge: 60 * 60 * 2 // 2 hours
		});

		return json({ success: true });
	} catch (error) {
		console.error('Login error:', error);
		return json({ error: 'Terjadi kesalahan' }, { status: 500 });
	}
};

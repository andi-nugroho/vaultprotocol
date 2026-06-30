import { PrismaClient } from '@prisma/client';
import { Pool } from 'pg';
import { PrismaPg } from '@prisma/adapter-pg';
import { env } from '$env/dynamic/private';

let prismaClientInstance: PrismaClient;

// We use a Proxy to defer the initialization of PrismaClient until it's actually used.
// This completely prevents PrismaClientInitializationError during SvelteKit build (CI)
// because the build process never actually queries the database.
export const prisma = new Proxy({} as PrismaClient, {
	get(target, prop) {
		if (!prismaClientInstance) {
			const connStr = env.DATABASE_URL || process.env.DATABASE_URL;
			if (!connStr) {
				throw new Error('DATABASE_URL is not set in environment variables.');
			}
			const pool = new Pool({ connectionString: connStr });
			const adapter = new PrismaPg(pool as never);
			prismaClientInstance = new PrismaClient({ adapter });
		}
		// eslint-disable-next-line @typescript-eslint/no-explicit-any
		return (prismaClientInstance as any)[prop];
	}
});

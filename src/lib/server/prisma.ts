import { PrismaClient } from '@prisma/client';
import { Pool } from 'pg';
import { PrismaPg } from '@prisma/adapter-pg';
import { env } from '$env/dynamic/private';

const connectionString = env.DATABASE_URL || '';

// Prevent crashes during SvelteKit build process (e.g. GitHub Actions CI)
// where DATABASE_URL might not be present.
const pool = connectionString ? new Pool({ connectionString }) : null;
const adapter = pool ? new PrismaPg(pool as never) : null;

// Pass adapter to Prisma Client as required by Prisma 7+
// If no DATABASE_URL is present (e.g., during CI build), we pass a dummy URL
// to satisfy PrismaClient initialization checks without crashing.
export const prisma = adapter
	? new PrismaClient({ adapter })
	: new PrismaClient({
			// @ts-expect-error Prisma types and runtime are mismatched for serverless adapters
			datasourceUrl: 'postgresql://dummy:dummy@localhost:5432/dummy'
		});

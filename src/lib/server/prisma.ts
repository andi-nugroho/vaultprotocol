import { PrismaClient } from '@prisma/client';
import { Pool } from 'pg';
import { PrismaPg } from '@prisma/adapter-pg';
import { env } from '$env/dynamic/private';

const connectionString = env.DATABASE_URL;

if (!connectionString) {
	throw new Error('DATABASE_URL is not set in .env or environment variables.');
}

const pool = new Pool({ connectionString });
const adapter = new PrismaPg(pool as never);

// Pass adapter to Prisma Client as required by Prisma 7+
export const prisma = new PrismaClient({ adapter });

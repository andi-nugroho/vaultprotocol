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
export const prisma = adapter ? new PrismaClient({ adapter }) : new PrismaClient();

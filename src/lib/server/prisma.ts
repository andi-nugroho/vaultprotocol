import { PrismaClient } from '@prisma/client';
import { Pool } from 'pg';
import { PrismaPg } from '@prisma/adapter-pg';
import { env } from '$env/dynamic/private';
import * as dotenv from 'dotenv';

// Fallback to manually loading .env if Vite hasn't restarted yet
dotenv.config();

// Parse the connection string from env
const connectionString = env.DATABASE_URL || process.env.DATABASE_URL;
const pool = new Pool({ connectionString });
const adapter = new PrismaPg(pool);

// Pass adapter to Prisma Client as required by Prisma 7+
export const prisma = new PrismaClient({ adapter });

import { PrismaClient } from '@prisma/client';
import { neonConfig } from '@neondatabase/serverless';
import { PrismaNeon } from '@prisma/adapter-neon';
import { env } from '$env/dynamic/private';
import ws from 'ws';

// Required for neon serverless connections in Node.js environments
neonConfig.webSocketConstructor = ws;

// Global singleton to prevent multiple PrismaClient instances in development hot-reloads
const globalForPrisma = globalThis as unknown as { prisma: PrismaClient | undefined };

// Force recreation during this HMR cycle to ensure new config is used
if (process.env.NODE_ENV !== 'production') {
	globalForPrisma.prisma = undefined;
}

function createPrismaClient(): PrismaClient {
	const connectionString = process.env.DATABASE_URL || env.DATABASE_URL;

	// Provide a dummy connection string during CI builds where DATABASE_URL is undefined
	const safeString =
		connectionString ||
		'postgresql://dummy:dummy@ep-dummy.eu-central-1.aws.neon.tech/neondb?sslmode=require';

	if (!connectionString) {
		console.warn(
			'DATABASE_URL is not set. Prisma is using a dummy connection string for build analysis. Runtime queries will fail.'
		);
	}

	// Strip quotes if they exist
	const cleanString = safeString.replace(/^["']|["']$/g, '');

	// Initialize Neon Serverless pool configuration
	const config = { connectionString: cleanString };

	// Create Prisma Adapter for Neon Serverless
	const adapter = new PrismaNeon(config);
	return new PrismaClient({ adapter });
}

export const prisma = globalForPrisma.prisma ?? createPrismaClient();

if (process.env.NODE_ENV !== 'production') {
	globalForPrisma.prisma = prisma;
}

import { PrismaClient } from '@prisma/client';
import { neonConfig } from '@neondatabase/serverless';
import { PrismaNeon } from '@prisma/adapter-neon';
import { DATABASE_URL } from '$env/static/private';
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
	const connectionString = process.env.DATABASE_URL || DATABASE_URL;
	console.log("PRISMA CONNECTION STRING:", connectionString, "LENGTH:", connectionString?.length);
	
	if (!connectionString) {
		throw new Error('DATABASE_URL is not set in environment variables.');
	}
	// Strip quotes if they exist
	const cleanString = connectionString.replace(/^["']|["']$/g, '');
	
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

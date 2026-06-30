<script lang="ts">
	import worldLight from '$lib/assets/world-light.png';
</script>

<div class="mx-auto w-full max-w-7xl px-6 py-24 lg:px-12">
	<!-- Hero Band: 6-6 split -->
	<div class="flex flex-col gap-12 lg:flex-row lg:items-center">
		<!-- Left: Typography & CTAs -->
		<div class="flex-1 space-y-8">
			<h1
				class="font-display text-5xl leading-[1.05] tracking-tight text-[var(--color-brand-ink)] md:text-6xl lg:text-[64px]"
			>
				Brankas digital Anda,<br /> dikunci dengan pasti.
			</h1>

			<p class="max-w-xl text-lg leading-relaxed text-[var(--color-brand-body)]">
				VaultProtocol adalah platform manajemen kata sandi dan catatan rahasia berarsitektur
				*Zero-Knowledge*. Data Anda dienkripsi secara eksklusif di peramban Anda sebelum melintasi
				jaringan. Kami tidak bisa membaca rahasia Anda, begitu pula peretas.
			</p>

			<div class="flex flex-wrap items-center gap-4">
				<a
					href="/register"
					class="flex h-12 items-center justify-center rounded-md bg-[var(--color-brand-primary)] px-6 text-base font-medium text-[var(--color-brand-on-primary)] transition-colors hover:bg-[var(--color-brand-primary-active)]"
				>
					Mulai Menabung Data
				</a>
				<a
					href="https://docs.vaultprotocol.web.id"
					class="flex h-12 items-center justify-center rounded-md border border-[var(--color-brand-hairline)] bg-transparent px-6 text-base font-medium text-[var(--color-brand-ink)] transition-colors hover:bg-[var(--color-brand-surface-card)]"
				>
					Pelajari Kriptografi Kami
				</a>
			</div>
		</div>

		<!-- Right: Hero Illustration Card -->
		<div
			class="flex-1 relative flex items-center justify-center rounded-2xl bg-[var(--color-brand-surface-card)] p-8 overflow-hidden shadow-sm"
		>
			<!-- World Graphic representing secure anywhere sync -->
			<img
				src={worldLight}
				alt="Jaringan sinkronisasi aman global"
				class="w-full max-w-[500px] object-contain drop-shadow-sm opacity-90 hover:scale-105 transition-transform duration-700 ease-out"
			/>

			<!-- Floating secure note badge to add some visual depth -->
			<div
				class="absolute bottom-8 left-8 rounded-xl border border-[var(--color-brand-hairline)] bg-[var(--color-brand-canvas)] p-4 shadow-lg transition-transform hover:-translate-y-1"
			>
				<div class="flex items-center gap-3">
					<div
						class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--color-brand-primary)] text-white"
					>
						<svg
							xmlns="http://www.w3.org/2000/svg"
							width="16"
							height="16"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="2"
							stroke-linecap="round"
							stroke-linejoin="round"
							><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /><path
								d="M7 11V7a5 5 0 0 1 10 0v4"
							/></svg
						>
					</div>
					<div>
						<p class="font-sans text-sm font-semibold text-[var(--color-brand-ink)]">
							Enkripsi Klien Aktif
						</p>
						<p class="font-sans text-xs text-[var(--color-brand-muted)]">AES-256 Zero-Knowledge</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script lang="ts">
	import { vaultState } from '$lib/state.svelte';

	const content = $derived(
		{
			EN: {
				title: 'Contact Us',
				subtitle: 'Get in touch with the VaultProtocol team.',
				form: {
					name: 'Full Name',
					email: 'Email Address',
					message: 'How can we help?',
					submit: 'Send Message'
				},
				info: {
					title: 'Direct Contact',
					email: 'support@vaultprotocol.web.id',
					address: 'Jakarta, Indonesia',
					desc: 'For security vulnerabilities, please encrypt your message using our PGP key before sending it to our security team.'
				}
			},
			ID: {
				title: 'Hubungi Kami',
				subtitle: 'Terhubung dengan tim VaultProtocol.',
				form: {
					name: 'Nama Lengkap',
					email: 'Alamat Email',
					message: 'Apa yang bisa kami bantu?',
					submit: 'Kirim Pesan'
				},
				info: {
					title: 'Kontak Langsung',
					email: 'support@vaultprotocol.web.id',
					address: 'Jakarta, Indonesia',
					desc: 'Untuk kerentanan keamanan, harap enkripsi pesan Anda menggunakan kunci PGP kami sebelum mengirimkannya ke tim keamanan kami.'
				}
			}
		}[vaultState.lang]
	);
</script>

<svelte:head>
	<title>{content.title} - VaultProtocol</title>
</svelte:head>

<div
	class="relative pt-32 pb-20 px-6 lg:px-12 max-w-6xl mx-auto flex-1 flex flex-col items-center w-full"
>
	<div class="text-center mb-16">
		<h1 class="text-4xl md:text-5xl font-display font-bold tracking-tight mb-6">
			{content.title}
		</h1>
		<p class="text-lg text-[var(--color-brand-muted)] max-w-2xl mx-auto">
			{content.subtitle}
		</p>
	</div>

	<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 w-full">
		<div
			class="bg-[var(--color-brand-surface)] border border-[var(--color-brand-hairline)] rounded-2xl p-8 shadow-sm"
		>
			<form class="space-y-6" onsubmit={(e) => e.preventDefault()}>
				<div>
					<label for="name" class="block text-sm font-bold tracking-wide uppercase mb-2"
						>{content.form.name}</label
					>
					<input
						id="name"
						type="text"
						class="w-full bg-[var(--color-brand-canvas)] border border-[var(--color-brand-hairline)] rounded-xl px-4 py-3 outline-none focus:border-[var(--color-brand-primary)] transition-colors"
					/>
				</div>
				<div>
					<label for="email" class="block text-sm font-bold tracking-wide uppercase mb-2"
						>{content.form.email}</label
					>
					<input
						id="email"
						type="email"
						class="w-full bg-[var(--color-brand-canvas)] border border-[var(--color-brand-hairline)] rounded-xl px-4 py-3 outline-none focus:border-[var(--color-brand-primary)] transition-colors"
					/>
				</div>
				<div>
					<label for="message" class="block text-sm font-bold tracking-wide uppercase mb-2"
						>{content.form.message}</label
					>
					<textarea
						id="message"
						rows="5"
						class="w-full bg-[var(--color-brand-canvas)] border border-[var(--color-brand-hairline)] rounded-xl px-4 py-3 outline-none focus:border-[var(--color-brand-primary)] transition-colors resize-none"
					></textarea>
				</div>
				<button
					class="w-full bg-[var(--color-brand-primary)] text-white px-6 py-4 rounded-xl font-bold tracking-wide uppercase hover:bg-black transition-colors"
				>
					{content.form.submit}
				</button>
			</form>
		</div>

		<div class="flex flex-col justify-center space-y-10 lg:pl-10">
			<div>
				<h3 class="text-xl font-bold mb-4">{content.info.title}</h3>
				<p class="text-[var(--color-brand-muted)] leading-relaxed mb-6">
					{content.info.desc}
				</p>
				<div class="space-y-4">
					<div class="flex items-center gap-4">
						<div
							class="bg-[var(--color-brand-surface)] p-3 rounded-full border border-[var(--color-brand-hairline)]"
						>
							<svg
								xmlns="http://www.w3.org/2000/svg"
								width="20"
								height="20"
								viewBox="0 0 24 24"
								fill="none"
								stroke="currentColor"
								stroke-width="2"
								stroke-linecap="round"
								stroke-linejoin="round"
								class="text-[var(--color-brand-primary)]"
								><rect width="20" height="16" x="2" y="4" rx="2" /><path
									d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"
								/></svg
							>
						</div>
						<a
							href="mailto:{content.info.email}"
							class="font-medium hover:text-[var(--color-brand-primary)] transition-colors"
							>{content.info.email}</a
						>
					</div>
					<div class="flex items-center gap-4">
						<div
							class="bg-[var(--color-brand-surface)] p-3 rounded-full border border-[var(--color-brand-hairline)]"
						>
							<svg
								xmlns="http://www.w3.org/2000/svg"
								width="20"
								height="20"
								viewBox="0 0 24 24"
								fill="none"
								stroke="currentColor"
								stroke-width="2"
								stroke-linecap="round"
								stroke-linejoin="round"
								class="text-[var(--color-brand-primary)]"
								><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" /><circle
									cx="12"
									cy="10"
									r="3"
								/></svg
							>
						</div>
						<span class="font-medium">{content.info.address}</span>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="mt-16 text-center w-full">
		<a
			href="/"
			class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-[var(--color-brand-hairline)] hover:border-[var(--color-brand-primary)] hover:text-[var(--color-brand-primary)] transition-all font-medium"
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
				stroke-linejoin="round"><path d="m15 18-6-6 6-6" /></svg
			>
			{vaultState.lang === 'ID' ? 'Kembali ke Beranda' : 'Back to Home'}
		</a>
	</div>
</div>

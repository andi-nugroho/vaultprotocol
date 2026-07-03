<script lang="ts">
	import '../app.css';
	import { page } from '$app/stores';
	import { onMount } from 'svelte';
	import { afterNavigate } from '$app/navigation';
	import { fly, fade } from 'svelte/transition';
	import { cubicOut } from 'svelte/easing';
	import { docsState } from '$lib/state.svelte';

	let { children } = $props();

	function initCodeBlocks() {
		const pres = document.querySelectorAll('pre');
		pres.forEach((pre) => {
			if (pre.querySelector('.copy-btn')) return;

			// Add copy button
			const btn = document.createElement('button');
			btn.className = 'copy-btn';
			btn.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg> Copy`;
			btn.onclick = () => {
				const code = pre.querySelector('code')?.innerText || '';
				navigator.clipboard.writeText(code);
				btn.classList.add('copied');
				btn.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg> Copied`;
				setTimeout(() => {
					btn.classList.remove('copied');
					btn.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg> Copy`;
				}, 2000);
			};
			pre.appendChild(btn);

			// Basic syntax highlighting for JSON-like structures
			const codeEl = pre.querySelector('code');
			if (codeEl) {
				let html = codeEl.innerHTML;
				// Escape existing tags if any (basic protection)
				
				// Highlight comments (// comment)
				html = html.replace(/(\/\/.*)/g, '<span class="token comment">$1</span>');
				// Highlight strings
				html = html.replace(/(".*?"|'.*?')(?=[^>]*?(<|$))/g, '<span class="token string">$1</span>');
				// Highlight keys ("key":)
				html = html.replace(/<span class="token string">(".*?")<\/span>\s*:/g, '<span class="token key">$1</span>:');
				// Highlight numbers
				html = html.replace(/\b(\d+)\b(?=[^>]*?(<|$))/g, '<span class="token number">$1</span>');
				
				codeEl.innerHTML = html;
			}
		});
	}

	onMount(() => {
		initCodeBlocks();
	});

	afterNavigate(() => {
		initCodeBlocks();
	});

	let navSections = $derived([
		{
			title: docsState.lang === 'ID' ? 'Memulai' : 'Getting Started',
			items: [
				{ label: docsState.lang === 'ID' ? 'Pengenalan' : 'Introduction', href: '/', icon: '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>' },
				{ label: docsState.lang === 'ID' ? 'Mulai Cepat' : 'Quick Start', href: '/quick-start', icon: '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>' }
			]
		},
		{
			title: docsState.lang === 'ID' ? 'Konsep Inti' : 'Core Concepts',
			items: [
				{ label: 'Zero-Knowledge', href: '/concepts/zero-knowledge', icon: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>' },
				{ label: docsState.lang === 'ID' ? 'Turunan Kunci' : 'Key Derivation', href: '/concepts/key-derivation', icon: '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>' },
				{ label: 'AES-GCM', href: '/concepts/encryption', icon: '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>' },
				{ label: docsState.lang === 'ID' ? 'State RAM Sementara' : 'Ephemeral RAM State', href: '/concepts/ephemeral-state', icon: '<rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/>' }
			]
		}
	]);

	import ProgressBar from '$lib/components/ProgressBar.svelte';

	let mobileMenuOpen = $state(false);
</script>

<ProgressBar />

<div class="layout">
	<!-- Top Header -->
	<header class="header">
		<div class="header-inner">
			<div class="header-logo">
				<a href="https://vaultprotocol.web.id" class="logo-link" aria-label="VaultProtocol Home">
					<img src="/favicon.svg" alt="VaultProtocol Logo" width="22" height="22" />
					<span class="logo-text">Vault<span class="logo-brand">Protocol</span></span>
				</a>
				<span class="logo-divider">/</span>
				<span class="logo-section">docs</span>
			</div>

			<nav class="header-links" aria-label="External links">
				<a href="https://vaultprotocol.web.id" class="header-link">Platform</a>
				<a href="https://github.com/andi-nugroho" class="header-link" target="_blank" rel="noopener noreferrer">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
					GitHub
				</a>
				
				<!-- Language Switcher (Visual Placeholder) -->
				<div class="lang-switcher">
					<button
						class="lang-btn {docsState.lang === 'ID' ? 'active' : ''}"
						onclick={() => (docsState.lang = 'ID')}
					>
						<img src="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.3.2/flags/4x3/id.svg" alt="ID" />
						ID
					</button>
					<button
						class="lang-btn {docsState.lang === 'EN' ? 'active' : ''}"
						onclick={() => (docsState.lang = 'EN')}
					>
						<img src="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.3.2/flags/4x3/us.svg" alt="EN" />
						EN
					</button>
				</div>
			</nav>

			<button
				class="hamburger-btn"
				class:open={mobileMenuOpen}
				onclick={() => (mobileMenuOpen = !mobileMenuOpen)}
				aria-label="Toggle menu"
			>
				<span class="hamburger-line line-1"></span>
				<span class="hamburger-line line-2"></span>
				<span class="hamburger-line line-3"></span>
			</button>
		</div>
	</header>

	<div class="body">
		<!-- Snippet for sidebar content -->
		{#snippet navContent()}
			<nav>
				{#each navSections as section (section.title)}
					<div class="nav-section">
						<p class="nav-section-title">{section.title}</p>
						<ul>
							{#each section.items as item (item.href)}
								<li>
									<a
										href={item.href}
										class="nav-link"
										class:active={$page.url.pathname === item.href}
										onclick={() => (mobileMenuOpen = false)}
									>
										<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-icon">
											{@html item.icon}
										</svg>
										{item.label}
									</a>
								</li>
							{/each}
						</ul>
					</div>
				{/each}
			</nav>

			<div class="sidebar-footer">
				<p class="sidebar-version">API v1.0.0-stable</p>
				<p class="sidebar-copy">© 2026 VaultProtocol</p>
			</div>
		{/snippet}

		<!-- Desktop Sidebar -->
		<aside class="sidebar sidebar-desktop" aria-label="Documentation navigation">
			{@render navContent()}
		</aside>

		<!-- Mobile Sidebar Overlay -->
		{#if mobileMenuOpen}
			<!-- svelte-ignore a11y_click_events_have_key_events -->
			<!-- svelte-ignore a11y_no_static_element_interactions -->
			<div class="mobile-backdrop" transition:fade={{ duration: 200 }} onclick={() => (mobileMenuOpen = false)}></div>
			<aside class="sidebar sidebar-mobile" transition:fly={{ x: -300, duration: 400, easing: cubicOut }} aria-label="Mobile navigation">
				{@render navContent()}
			</aside>
		{/if}

		<!-- Content -->
		<main class="content">
			<article class="prose">
				{@render children()}
			</article>
		</main>
	</div>
</div>

<style>
	.layout { display: flex; flex-direction: column; min-height: 100vh; }

	/* Header */
	.header {
		position: fixed; top: 0; left: 0; right: 0; z-index: 50;
		height: var(--header-height);
		background: rgba(10,10,10,0.85);
		backdrop-filter: blur(12px);
		border-bottom: 1px solid var(--border);
	}
	.header-inner {
		max-width: 1280px; margin: 0 auto; padding: 0 1.5rem;
		height: 100%; display: flex; align-items: center; justify-content: space-between; gap: 1rem;
	}
	.header-logo { display: flex; align-items: center; gap: 0.5rem; }
	.logo-link {
		display: flex; align-items: center; gap: 0.5rem;
		text-decoration: none; color: var(--text); font-weight: 600; font-size: 0.95rem;
	}
	.logo-link:hover { text-decoration: none; }
	.logo-brand { color: var(--brand); }
	.logo-divider { color: var(--border); font-size: 1.2rem; margin: 0 0.25rem; }
	.logo-section { color: var(--text-muted); font-size: 0.85rem; font-family: var(--font-mono); }
	.header-links { display: flex; align-items: center; gap: 1rem; }
	.header-link {
		display: flex; align-items: center; gap: 0.4rem;
		color: var(--text-muted); font-size: 0.85rem; text-decoration: none; transition: color 0.15s;
	}
	.header-link:hover { color: var(--text); text-decoration: none; }
	
	.lang-switcher {
		display: flex; align-items: center; gap: 0.2rem;
		background: var(--bg-surface); padding: 0.2rem;
		border-radius: 20px; border: 1px solid var(--border);
		margin-left: 0.5rem;
	}
	.lang-btn {
		display: flex; align-items: center; gap: 0.3rem;
		padding: 0.25rem 0.5rem; border-radius: 20px;
		font-size: 0.75rem; font-weight: 600; font-family: var(--font-sans);
		color: var(--text-muted); background: transparent;
		border: none; cursor: pointer; transition: all 0.15s;
	}
	.lang-btn img { height: 12px; width: auto; border-radius: 2px; }
	.lang-btn:hover { color: var(--text); }
	.lang-btn.active { background: rgba(255,255,255,0.1); color: var(--text); }
	.hamburger-btn {
		display: none;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		width: 2rem;
		height: 2rem;
		gap: 5px;
		position: relative;
		z-index: 60;
		background: none;
		border: none;
		cursor: pointer;
		padding: 0;
	}
	.hamburger-line {
		display: block;
		width: 1.5rem;
		height: 2px;
		background-color: var(--text);
		transition: all 0.3s ease-in-out;
		transform-origin: center;
	}
	.hamburger-btn:hover .hamburger-line {
		background-color: var(--brand);
	}
	/* When open */
	.hamburger-btn.open .line-1 { transform: translateY(7px) rotate(45deg); }
	.hamburger-btn.open .line-2 { opacity: 0; transform: translateX(8px); }
	.hamburger-btn.open .line-3 { transform: translateY(-7px) rotate(-45deg); }

	/* Layout body */
	.body { display: flex; flex: 1; padding-top: var(--header-height); }

	/* Sidebar */
	.sidebar {
		position: fixed; top: var(--header-height); left: 0; bottom: 0;
		width: var(--sidebar-width);
		overflow-y: auto;
		border-right: 1px solid var(--border);
		padding: 1.5rem 0.75rem;
		display: flex; flex-direction: column; justify-content: space-between;
		background: var(--bg);
	}
	.sidebar-mobile { display: none; }
	.mobile-backdrop {
		position: fixed; top: var(--header-height); left: 0; right: 0; bottom: 0;
		background: rgba(0, 0, 0, 0.6);
		backdrop-filter: blur(4px);
		z-index: 35;
	}
	.nav-section { margin-bottom: 1.75rem; }
	.nav-section-title {
		font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em;
		color: var(--text-subtle); padding: 0 0.75rem; margin-bottom: 0.5rem; margin-top: 0;
	}
	.nav-section ul { list-style: none; padding: 0; }
	.nav-link {
		display: flex; align-items: center; gap: 0.6rem;
		padding: 0.45rem 0.75rem; border-radius: var(--radius);
		color: var(--text-muted); font-size: 0.85rem; text-decoration: none;
		transition: all 0.15s;
	}
	.nav-icon { opacity: 0.6; transition: opacity 0.15s; flex-shrink: 0; }
	.nav-link:hover { color: var(--text); background: var(--bg-hover); text-decoration: none; }
	.nav-link:hover .nav-icon { opacity: 1; }
	.nav-link.active { color: var(--brand); background: var(--brand-dim); font-weight: 500; }
	.nav-link.active .nav-icon { opacity: 1; stroke: var(--brand); }
	.sidebar-footer { padding: 0 0.75rem; border-top: 1px solid var(--border); padding-top: 1rem; }
	.sidebar-version { font-family: var(--font-mono); font-size: 0.72rem; color: var(--green); margin: 0; }
	.sidebar-copy { font-size: 0.7rem; color: var(--text-subtle); margin: 0.2rem 0 0; }

	/* Content */
	.content { flex: 1; margin-left: var(--sidebar-width); min-width: 0; }
	.prose { max-width: 780px; margin: 0 auto; padding: 3rem 2.5rem 6rem; }

	/* Mobile */
	@media (max-width: 768px) {
		.header-links { display: none; }
		.hamburger-btn { display: flex; }
		.sidebar-desktop { display: none; }
		.sidebar-mobile { display: flex; z-index: 40; }
		.content { margin-left: 0; }
		.prose { padding: 2rem 1.25rem 4rem; }
	}
</style>

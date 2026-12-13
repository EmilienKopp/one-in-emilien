<script lang="ts">
    import { onMount, type Snippet } from 'svelte';

    interface Props {
        children?: Snippet;
    }

    let { children }: Props = $props();

    let isDark = $state(false);

    onMount(() => {
        isDark = document.documentElement.classList.contains('dark');
    });

    function toggleTheme(): void {
        isDark = !isDark;
        document.documentElement.classList.toggle('dark', isDark);
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    }
</script>

<div class="studio flex min-h-screen flex-col">
    <header
        class="mx-auto flex w-full max-w-5xl items-center justify-between px-6 pt-8 md:px-10"
    >
        <span class="eyebrow">Emilien Kopp</span>
        <button
            type="button"
            onclick={toggleTheme}
            class="mono text-xs tracking-wider lowercase opacity-70 transition-opacity hover:opacity-100"
            aria-label="Toggle theme"
        >
            {isDark ? 'light' : 'dark'}
        </button>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-6 md:px-10">
        {@render children?.()}
    </main>

    <footer
        class="mx-auto w-full max-w-5xl px-6 pb-10 md:px-10"
    >
        <div class="rule flex flex-wrap items-center justify-between gap-2 border-t pt-6">
            <span class="eyebrow">© {new Date().getFullYear()} Emilien Kopp</span>
            <a
                href="/"
                class="mono link-underline text-xs opacity-70 hover:opacity-100"
            >
                the original site, still around &amp; still fun →
            </a>
        </div>
    </footer>
</div>

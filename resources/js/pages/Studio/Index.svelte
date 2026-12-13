<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import StudioLayout from '@/layouts/StudioLayout.svelte';

    interface IndexItem {
        no: string;
        label: string;
        note: string;
        href: string;
        ready: boolean;
    }

    const items: Array<IndexItem> = [
        {
            no: '01',
            label: 'Work',
            note: 'Case studies — decisions and their consequences',
            href: '/studio/work',
            ready: false,
        },
        {
            no: '02',
            label: 'Talks',
            note: 'Four conference decks on architecture & data',
            href: '/talks',
            ready: true,
        },
        {
            no: '03',
            label: 'Open Source',
            note: 'Packages I build and maintain in the open',
            href: '/oss',
            ready: true,
        },
        {
            no: '04',
            label: 'Writing',
            note: 'Notes on systems, modeling, and the craft',
            href: '/studio/writing',
            ready: false,
        },
    ];
</script>

<svelte:head>
    <title>Emilien Kopp — Software Architect</title>
    <meta
        name="description"
        content="Emilien Kopp, software architect near Tokyo. I design systems from domain model to deployment and keep teams aligned while doing it."
    />
</svelte:head>

<StudioLayout>
    <section class="flex flex-col justify-center pt-24 pb-20 md:min-h-[72vh] md:pt-28">
        <p class="eyebrow mb-8">Software Architect · Tokyo · EN / FR / JP</p>

        <h1 class="display text-[clamp(2.75rem,8vw,6.5rem)]">
            I design systems from<br class="hidden sm:block" />
            domain model to
            <span class="accent">deployment.</span>
        </h1>

        <p
            class="mt-8 max-w-xl text-base leading-relaxed opacity-80 md:text-lg"
        >
            And I keep teams aligned while doing it: domain modeling, clean
            layering, and the judgment calls that decide whether a system ages
            well. Full-stack engineering when the work calls for it.
        </p>
    </section>

    <nav class="pb-24" aria-label="Sections">
        {#each items as item}
            {#if item.ready}
                <Link
                    href={item.href}
                    class="index-row flex items-baseline gap-5 py-7 md:gap-8"
                >
                    <span class="mono text-sm opacity-50">{item.no}</span>
                    <span class="flex flex-1 flex-col gap-1">
                        <span class="display text-3xl md:text-5xl"
                            >{item.label}</span
                        >
                        <span class="text-sm opacity-60">{item.note}</span>
                    </span>
                    <span class="arrow mono self-center text-xl">→</span>
                </Link>
            {:else}
                <div
                    class="index-row flex cursor-default items-baseline gap-5 py-7 opacity-55 md:gap-8"
                >
                    <span class="mono text-sm opacity-50">{item.no}</span>
                    <span class="flex flex-1 flex-col gap-1">
                        <span class="display text-3xl md:text-5xl"
                            >{item.label}</span
                        >
                        <span class="text-sm opacity-60">{item.note}</span>
                    </span>
                    <span class="eyebrow self-center">soon</span>
                </div>
            {/if}
        {/each}
    </nav>
</StudioLayout>

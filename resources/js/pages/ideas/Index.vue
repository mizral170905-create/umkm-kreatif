<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowRight, ArrowUpRight, Clock, Heart, Plus, Search } from '@lucide/vue';
import { ref } from 'vue';
import EmptyState from '@/components/public/EmptyState.vue';
import IdeaCard from '@/components/public/IdeaCard.vue';
import Pagination from '@/components/public/Pagination.vue';
import { create as ideasCreate, index as ideasIndex, show as ideaShow } from '@/routes/ideas';
import { formatDate, formatNumber, initials } from '@/lib/format';
import type { Idea, Paginator } from '@/types';

const props = defineProps<{
    ideas: Paginator<Idea>;
    featured: Idea | null;
    topics: string[];
    filters: { q: string; topik: string };
    stats: { ideas: number; writers: number };
}>();

const search = ref(props.filters.q);

function apply(overrides: Record<string, string | undefined> = {}): void {
    const params: Record<string, string> = {
        q: search.value.trim(),
        topik: props.filters.topik,
        ...overrides,
    };

    const query = Object.fromEntries(
        Object.entries(params).filter(([, value]) => value !== '' && value !== undefined),
    );

    router.get(ideasIndex.url(), query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}
</script>

<template>
    <Head title="Ide, Tips & Cerita UMKM" />

    <section class="relative overflow-hidden border-b border-ink/8">
        <div
            class="pointer-events-none absolute -top-24 right-0 size-80 rounded-full bg-sage/50 blur-3xl"
        />
        <div class="relative mx-auto max-w-7xl px-5 py-12 sm:px-8 lg:py-16">
            <nav class="flex items-center gap-2 text-[11px] text-ink/45">
                <Link href="/" class="transition hover:text-forest">Beranda</Link>
                <span>/</span>
                <span class="text-ink/70">Ide & Cerita</span>
            </nav>

            <div
                class="mt-5 grid gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-end"
            >
                <div>
                    <p
                        class="mb-2.5 inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase"
                    >
                        <span class="h-px w-6 bg-terracotta/60" />
                        Jurnal komunitas
                    </p>
                    <h1
                        class="font-display text-[clamp(2.4rem,5.4vw,4rem)] leading-[0.96] tracking-tight text-balance"
                    >
                        Ilmu, pengalaman, dan
                        <span class="italic text-forest">cerita</span> dari
                        pelaku UMKM.
                    </h1>
                    <p class="mt-4 max-w-xl text-[14.5px] leading-relaxed text-ink/55">
                        Bukan teori dari jauh. Semua tulisan di sini lahir dari
                        dapur, studio, dan meja kerja orang-orang yang benar-benar
                        menjalankan usahanya.
                    </p>
                </div>

                <div
                    class="flex flex-wrap items-center gap-3 lg:justify-end"
                >
                    <div
                        class="rounded-2xl border border-ink/10 bg-white/60 px-5 py-3.5"
                    >
                        <p class="font-display text-2xl leading-none">
                            {{ formatNumber(stats.ideas) }}
                        </p>
                        <p class="mt-1 text-[10px] tracking-wide text-ink/45 uppercase">
                            tulisan
                        </p>
                    </div>
                    <div
                        class="rounded-2xl border border-ink/10 bg-white/60 px-5 py-3.5"
                    >
                        <p class="font-display text-2xl leading-none">
                            {{ formatNumber(stats.writers) }}
                        </p>
                        <p class="mt-1 text-[10px] tracking-wide text-ink/45 uppercase">
                            penulis
                        </p>
                    </div>
                    <Link
                        :href="ideasCreate()"
                        class="inline-flex h-11 items-center gap-2 rounded-full bg-forest px-5 text-[13px] font-medium text-cream transition hover:bg-forest-dark"
                    >
                        <Plus class="size-4" />
                        Tulis ide
                    </Link>
                </div>
            </div>
        </div>
    </section>

    <section v-if="featured" class="mx-auto max-w-7xl px-5 pt-12 sm:px-8">
        <Link
            :href="ideaShow(featured.slug)"
            class="group grid overflow-hidden rounded-[28px] border border-ink/8 bg-white/60 lg:grid-cols-[1.1fr_0.9fr]"
        >
            <div class="relative aspect-[16/10] overflow-hidden bg-sand lg:aspect-auto">
                <img
                    :src="featured.cover"
                    :alt="featured.title"
                    class="size-full object-cover transition duration-700 group-hover:scale-[1.03]"
                />
                <span
                    class="absolute top-4 left-4 rounded-full bg-cream/90 px-3 py-1.5 text-[10px] font-semibold tracking-[0.12em] text-forest uppercase backdrop-blur"
                >
                    Pilihan editor
                </span>
            </div>
            <div class="flex flex-col justify-center p-6 sm:p-9 lg:p-10">
                <div class="flex items-center gap-2 text-[10.5px]">
                    <span
                        class="rounded-full bg-terracotta/10 px-2.5 py-1 font-semibold tracking-[0.1em] text-terracotta uppercase"
                        >{{ featured.topic }}</span
                    >
                    <span class="text-ink/40">{{
                        formatDate(featured.published_at)
                    }}</span>
                </div>
                <h2
                    class="mt-4 font-display text-[clamp(1.8rem,3.6vw,2.8rem)] leading-[1.02] tracking-tight text-balance"
                >
                    {{ featured.title }}
                </h2>
                <p class="mt-3 line-clamp-3 text-[13.5px] leading-relaxed text-ink/55">
                    {{ featured.excerpt }}
                </p>
                <div
                    class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-[11.5px] text-ink/45"
                >
                    <span class="inline-flex items-center gap-2">
                        <span
                            class="grid size-7 place-items-center rounded-full bg-forest text-[10px] font-semibold text-cream"
                            >{{ initials(featured.author_name) }}</span
                        >
                        <span class="font-medium text-ink/70">{{
                            featured.author_name
                        }}</span>
                        <span>· {{ featured.author_role }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <Clock class="size-3.5" />
                        {{ featured.read_minutes }} menit
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <Heart class="size-3.5" />
                        {{ formatNumber(featured.likes) }}
                    </span>
                </div>
                <span
                    class="mt-6 inline-flex items-center gap-1.5 text-[13px] font-medium text-forest"
                >
                    Baca selengkapnya
                    <ArrowRight
                        class="size-4 transition group-hover:translate-x-1"
                    />
                </span>
            </div>
        </Link>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8">
        <div
            class="flex flex-col gap-4 border-b border-ink/10 pb-6 md:flex-row md:items-center md:justify-between"
        >
            <div class="no-scrollbar -mx-1 flex gap-2 overflow-x-auto px-1">
                <button
                    type="button"
                    class="shrink-0 rounded-full border px-3.5 py-1.5 text-[12px] font-medium transition"
                    :class="
                        filters.topik === ''
                            ? 'border-forest bg-forest text-cream'
                            : 'border-ink/12 bg-white/60 text-ink/60 hover:border-forest/30 hover:text-forest'
                    "
                    @click="apply({ topik: '' })"
                >
                    Semua topik
                </button>
                <button
                    v-for="topic in topics"
                    :key="topic"
                    type="button"
                    class="shrink-0 rounded-full border px-3.5 py-1.5 text-[12px] font-medium transition"
                    :class="
                        filters.topik === topic
                            ? 'border-forest bg-forest text-cream'
                            : 'border-ink/12 bg-white/60 text-ink/60 hover:border-forest/30 hover:text-forest'
                    "
                    @click="apply({ topik: topic })"
                >
                    {{ topic }}
                </button>
            </div>

            <form class="relative w-full md:max-w-xs" @submit.prevent="apply()">
                <Search
                    class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-ink/40"
                />
                <input
                    v-model="search"
                    type="search"
                    placeholder="Cari ide atau penulis…"
                    class="h-10 w-full rounded-full border border-ink/12 bg-white/70 pr-4 pl-11 text-[12.5px] outline-none transition placeholder:text-ink/35 focus:border-forest/40 focus:bg-white"
                />
            </form>
        </div>

        <div
            v-if="ideas.data.length"
            class="mt-9 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3"
        >
            <IdeaCard v-for="idea in ideas.data" :key="idea.id" :idea="idea" />
        </div>

        <EmptyState
            v-else
            title="Tulisan belum ditemukan"
            description="Coba kata kunci lain atau pilih topik yang berbeda. Kamu juga bisa menjadi orang pertama yang menulis tentang topik ini."
        >
            <Link
                :href="ideasCreate()"
                class="inline-flex h-10 items-center gap-2 rounded-full bg-forest px-5 text-[13px] font-medium text-cream transition hover:bg-forest-dark"
            >
                <Plus class="size-4" />
                Tulis ide pertama
            </Link>
        </EmptyState>

        <div class="mt-12 flex flex-col gap-4">
            <Pagination :links="ideas.links" />
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 pb-16 sm:px-8">
        <div
            class="flex flex-col items-start justify-between gap-5 rounded-[26px] bg-forest px-6 py-8 text-cream sm:flex-row sm:items-center sm:px-9"
        >
            <div>
                <p class="font-display text-[26px] leading-tight tracking-tight">
                    Ada tips yang ingin kamu bagikan?
                </p>
                <p class="mt-1 text-[13px] text-cream/60">
                    Satu tulisanmu bisa membantu ratusan UMKM lain tumbuh.
                </p>
            </div>
            <Link
                :href="ideasCreate()"
                class="inline-flex h-11 shrink-0 items-center gap-2 rounded-full bg-turmeric px-5 text-[13px] font-semibold text-forest-dark transition hover:bg-cream"
            >
                Mulai menulis
                <ArrowUpRight class="size-4" />
            </Link>
        </div>
    </section>
</template>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowRight, Search, SlidersHorizontal, X } from '@lucide/vue';
import { ref } from 'vue';
import EmptyState from '@/components/public/EmptyState.vue';
import Pagination from '@/components/public/Pagination.vue';
import ProductCard from '@/components/public/ProductCard.vue';
import { index as productsIndex } from '@/routes/products';
import type { Category, Paginator, Product } from '@/types';

const props = defineProps<{
    products: Paginator<Product>;
    categories: Category[];
    filters: { q: string; kategori: string; urutkan: string };
    resultCount: number;
}>();

const search = ref(props.filters.q);
const sort = ref(props.filters.urutkan);

const sortOptions = [
    { value: 'terbaru', label: 'Terbaru' },
    { value: 'populer', label: 'Paling populer' },
    { value: 'rating', label: 'Rating tertinggi' },
    { value: 'termurah', label: 'Harga terendah' },
    { value: 'termahal', label: 'Harga tertinggi' },
];

function apply(overrides: Record<string, string | undefined> = {}): void {
    const params: Record<string, string> = {
        q: search.value.trim(),
        kategori: props.filters.kategori,
        urutkan: sort.value,
        ...overrides,
    };

    const query = Object.fromEntries(
        Object.entries(params).filter(
            ([key, value]) =>
                value !== '' &&
                value !== undefined &&
                !(key === 'urutkan' && value === 'terbaru'),
        ),
    );

    router.get(productsIndex.url(), query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function submitSearch(): void {
    apply();
}

function selectCategory(slug: string): void {
    apply({ kategori: slug });
}

function changeSort(): void {
    apply();
}

function reset(): void {
    search.value = '';
    sort.value = 'terbaru';
    router.get(productsIndex.url(), {}, { preserveScroll: true, replace: true });
}
</script>

<template>
    <Head title="Katalog Produk Kreatif UMKM" />

    <section class="border-b border-ink/8 bg-sand/35">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 lg:py-16">
            <nav class="flex items-center gap-2 text-[11px] text-ink/45">
                <Link href="/" class="transition hover:text-forest">Beranda</Link>
                <span>/</span>
                <span class="text-ink/70">Produk</span>
            </nav>

            <div
                class="mt-5 flex flex-col gap-6 md:flex-row md:items-end md:justify-between"
            >
                <div class="max-w-2xl">
                    <p
                        class="mb-2.5 inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase"
                    >
                        <span class="h-px w-6 bg-terracotta/60" />
                        Katalog kurasi
                    </p>
                    <h1
                        class="font-display text-[clamp(2.4rem,5vw,3.7rem)] leading-[0.98] tracking-tight text-balance"
                    >
                        Produk kreatif dari seluruh Nusantara
                    </h1>
                    <p class="mt-3 max-w-lg text-[14.5px] leading-relaxed text-ink/55">
                        Temukan karya buatan tangan, bahan alami, dan cerita di
                        baliknya. Hubungi pembuatnya langsung tanpa perantara.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div
                        class="rounded-2xl border border-ink/10 bg-white/60 px-4 py-3 text-center"
                    >
                        <p class="font-display text-2xl leading-none">
                            {{ resultCount }}
                        </p>
                        <p
                            class="mt-1 text-[10px] tracking-wide text-ink/45 uppercase"
                        >
                            produk ditemukan
                        </p>
                    </div>
                </div>
            </div>

            <form class="mt-8 flex flex-col gap-3" @submit.prevent="submitSearch">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <label
                        class="flex h-12 flex-1 items-center gap-3 rounded-full border border-ink/12 bg-white/80 px-5 transition focus-within:border-forest/40 focus-within:bg-white"
                    >
                        <Search class="size-4 shrink-0 text-ink/40" />
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Cari produk, bahan, atau nama UMKM…"
                            class="min-w-0 flex-1 bg-transparent text-sm outline-none placeholder:text-ink/35"
                        />
                        <button
                            v-if="search"
                            type="button"
                            class="grid size-6 place-items-center rounded-full text-ink/40 transition hover:bg-sand hover:text-ink"
                            aria-label="Hapus pencarian"
                            @click="
                                search = '';
                                submitSearch();
                            "
                        >
                            <X class="size-3.5" />
                        </button>
                    </label>

                    <div class="flex gap-3">
                        <label
                            class="flex h-12 items-center gap-2 rounded-full border border-ink/12 bg-white/80 px-4 text-[12.5px] text-ink/60"
                        >
                            <SlidersHorizontal class="size-4 text-ink/40" />
                            <select
                                v-model="sort"
                                class="bg-transparent pr-1 text-[12.5px] font-medium text-ink outline-none"
                                aria-label="Urutkan produk"
                                @change="changeSort"
                            >
                                <option
                                    v-for="option in sortOptions"
                                    :key="option.value"
                                    :value="option.value"
                                >
                                    {{ option.label }}
                                </option>
                            </select>
                        </label>
                        <button
                            type="submit"
                            class="inline-flex h-12 items-center gap-2 rounded-full bg-forest px-6 text-[13px] font-medium text-cream transition hover:bg-forest-dark"
                        >
                            Cari
                            <ArrowRight class="size-4" />
                        </button>
                    </div>
                </div>

                <div class="no-scrollbar -mx-1 flex gap-2 overflow-x-auto px-1 pb-1">
                    <button
                        type="button"
                        class="shrink-0 rounded-full border px-3.5 py-1.5 text-[12px] font-medium transition"
                        :class="
                            filters.kategori === ''
                                ? 'border-forest bg-forest text-cream'
                                : 'border-ink/12 bg-white/60 text-ink/60 hover:border-forest/30 hover:text-forest'
                        "
                        @click="selectCategory('')"
                    >
                        Semua kategori
                    </button>
                    <button
                        v-for="category in categories"
                        :key="category.id"
                        type="button"
                        class="shrink-0 rounded-full border px-3.5 py-1.5 text-[12px] font-medium transition"
                        :class="
                            filters.kategori === category.slug
                                ? 'border-forest bg-forest text-cream'
                                : 'border-ink/12 bg-white/60 text-ink/60 hover:border-forest/30 hover:text-forest'
                        "
                        @click="selectCategory(category.slug)"
                    >
                        {{ category.name }}
                        <span class="ml-1 text-[10px] opacity-55">{{
                            category.products_count ?? 0
                        }}</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8 lg:py-16">
        <div
            v-if="products.data.length"
            class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
        >
            <ProductCard
                v-for="product in products.data"
                :key="product.id"
                :product="product"
            />
        </div>

        <EmptyState
            v-else
            title="Belum ada produk yang cocok"
            description="Coba kata kunci lain, pilih kategori berbeda, atau lihat semua produk yang tersedia."
        >
            <button
                type="button"
                class="inline-flex h-10 items-center gap-2 rounded-full bg-forest px-5 text-[13px] font-medium text-cream transition hover:bg-forest-dark"
                @click="reset"
            >
                Tampilkan semua produk
            </button>
        </EmptyState>

        <div class="mt-10 flex flex-col gap-4">
            <p
                v-if="products.total"
                class="text-center text-[11.5px] text-ink/40"
            >
                Menampilkan {{ products.from }}–{{ products.to }} dari
                {{ products.total }} produk
            </p>
            <Pagination :links="products.links" />
        </div>
    </section>
</template>

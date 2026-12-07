<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Heart } from '@lucide/vue';
import EmptyState from '@/components/public/EmptyState.vue';
import ProductCard from '@/components/public/ProductCard.vue';
import { index as productsIndex } from '@/routes/products';
import type { Paginator, Product } from '@/types';

const props = defineProps<{
    products: Paginator<Product>;
}>();
</script>

<template>
    <Head title="Favorit Saya - UMKM Kreatif" />

    <section class="mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:py-20">
        <nav class="flex items-center gap-2 text-[11px] text-ink/45">
            <Link href="/" class="transition hover:text-forest">Beranda</Link>
            <span>/</span>
            <span class="text-ink/70">Favorit</span>
        </nav>

        <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase">
                    <Heart class="size-3.5" />
                    Simpan untuk nanti
                </p>
                <h1 class="mt-3 font-display text-[clamp(2.4rem,5vw,3.6rem)] leading-[0.98] tracking-tight text-balance">
                    Produk favoritmu
                </h1>
            </div>
        </div>

        <div v-if="products.data.length" class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <ProductCard
                v-for="product in products.data"
                :key="product.id"
                :product="product"
            />
        </div>

        <EmptyState v-else class="mt-10" title="Belum ada favorit" description="Ketuk ikon hati pada produk yang ingin kamu simpan untuk dibaca lagi nanti.">
            <Link
                :href="productsIndex()"
                class="inline-flex h-10 items-center gap-2 rounded-full bg-forest px-5 text-[13px] font-medium text-cream transition hover:bg-forest-dark"
            >
                Jelajahi katalog
                <ArrowRight class="size-4" />
            </Link>
        </EmptyState>
    </section>
</template>

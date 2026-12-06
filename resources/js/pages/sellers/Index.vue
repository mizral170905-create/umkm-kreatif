<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowRight, MapPin, Search, Store } from '@lucide/vue';
import { ref } from 'vue';
import EmptyState from '@/components/public/EmptyState.vue';
import Pagination from '@/components/public/Pagination.vue';
import SellerCard from '@/components/public/SellerCard.vue';
import { index as sellersIndex } from '@/routes/sellers';
import type { Paginator, Seller } from '@/types';

const props = defineProps<{
    sellers: Paginator<Seller>;
    cities: string[];
    filters: { q: string; kota: string };
    resultCount: number;
}>();

const search = ref(props.filters.q);
const city = ref(props.filters.kota);

function apply(overrides: Record<string, string | undefined> = {}): void {
    const params: Record<string, string> = {
        q: search.value.trim(),
        kota: city.value,
        ...overrides,
    };

    const query = Object.fromEntries(
        Object.entries(params).filter(([, value]) => value !== '' && value !== undefined),
    );

    router.get(sellersIndex.url(), query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}
</script>

<template>
    <Head title="Direktori UMKM Kreatif" />

    <section class="relative overflow-hidden border-b border-ink/8 bg-sand/35">
        <div
            class="pointer-events-none absolute -right-20 -top-24 size-72 rounded-full bg-sage/50 blur-3xl"
        />
        <div class="relative mx-auto max-w-7xl px-5 py-12 sm:px-8 lg:py-16">
            <nav class="flex items-center gap-2 text-[11px] text-ink/45">
                <Link href="/" class="transition hover:text-forest">Beranda</Link>
                <span>/</span>
                <span class="text-ink/70">Direktori UMKM</span>
            </nav>

            <div class="mt-5 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p
                        class="mb-2.5 inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase"
                    >
                        <span class="h-px w-6 bg-terracotta/60" />
                        Kenali pembuatnya
                    </p>
                    <h1
                        class="font-display text-[clamp(2.4rem,5vw,3.7rem)] leading-[0.98] tracking-tight text-balance"
                    >
                        Orang-orang di balik karya lokal.
                    </h1>
                    <p class="mt-3 max-w-xl text-[14.5px] leading-relaxed text-ink/55">
                        Setiap UMKM di direktori ini dikurasi manual. Baca
                        kisahnya, lihat produknya, lalu hubungi langsung tanpa
                        perantara.
                    </p>
                </div>

                <div class="flex gap-3">
                    <div class="rounded-2xl border border-ink/10 bg-white/60 px-5 py-3.5">
                        <p class="font-display text-2xl leading-none">{{ resultCount }}</p>
                        <p class="mt-1 text-[10px] tracking-wide text-ink/45 uppercase">
                            UMKM
                        </p>
                    </div>
                    <div class="rounded-2xl border border-ink/10 bg-white/60 px-5 py-3.5">
                        <p class="font-display text-2xl leading-none">{{ cities.length }}</p>
                        <p class="mt-1 text-[10px] tracking-wide text-ink/45 uppercase">
                            kota
                        </p>
                    </div>
                </div>
            </div>

            <form
                class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center"
                @submit.prevent="apply()"
            >
                <label
                    class="flex h-12 flex-1 items-center gap-3 rounded-full border border-ink/12 bg-white/80 px-5 transition focus-within:border-forest/40 focus-within:bg-white"
                >
                    <Search class="size-4 shrink-0 text-ink/40" />
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Cari nama UMKM, kota, atau keahlian…"
                        class="min-w-0 flex-1 bg-transparent text-sm outline-none placeholder:text-ink/35"
                    />
                </label>

                <label
                    class="flex h-12 items-center gap-2 rounded-full border border-ink/12 bg-white/80 px-4 text-[12.5px] text-ink/60"
                >
                    <MapPin class="size-4 text-ink/40" />
                    <select
                        v-model="city"
                        class="bg-transparent pr-1 text-[12.5px] font-medium text-ink outline-none"
                        aria-label="Filter kota"
                        @change="apply()"
                    >
                        <option value="">Semua kota</option>
                        <option v-for="item in cities" :key="item" :value="item">
                            {{ item }}
                        </option>
                    </select>
                </label>

                <button
                    type="submit"
                    class="inline-flex h-12 items-center gap-2 rounded-full bg-forest px-6 text-[13px] font-medium text-cream transition hover:bg-forest-dark"
                >
                    Cari UMKM
                    <ArrowRight class="size-4" />
                </button>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8 lg:py-16">
        <div v-if="sellers.data.length" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <SellerCard
                v-for="seller in sellers.data"
                :key="seller.id"
                :seller="seller"
            />
        </div>

        <EmptyState
            v-else
            title="UMKM belum ditemukan"
            description="Coba nama atau kota lain. Kalau kamu pelaku UMKM, kamu bisa mulai dengan membagikan ide dan produkmu di sini."
        >
            <Link
                href="/ide/buat"
                class="inline-flex h-10 items-center gap-2 rounded-full bg-forest px-5 text-[13px] font-medium text-cream transition hover:bg-forest-dark"
            >
                <Store class="size-4" />
                Mulai kenalkan usahamu
            </Link>
        </EmptyState>

        <div class="mt-10 flex flex-col gap-4">
            <p v-if="sellers.total" class="text-center text-[11.5px] text-ink/40">
                Menampilkan {{ sellers.from }}–{{ sellers.to }} dari
                {{ sellers.total }} UMKM
            </p>
            <Pagination :links="sellers.links" />
        </div>
    </section>
</template>

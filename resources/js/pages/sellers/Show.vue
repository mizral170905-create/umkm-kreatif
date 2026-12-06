<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    BadgeCheck,
    CalendarDays,
    MapPin,
    MessageCircle,
    Quote,
    Star,
    Store,
    Users,
} from '@lucide/vue';
import Pagination from '@/components/public/Pagination.vue';
import InstagramIcon from '@/components/public/InstagramIcon.vue';
import ProductCard from '@/components/public/ProductCard.vue';
import {
    formatDate,
    formatNumber,
    initials,
    instagramLink,
    whatsappLink,
} from '@/lib/format';
import { index as sellersIndex } from '@/routes/sellers';
import type { Paginator, Product, Seller } from '@/types';

const props = defineProps<{
    seller: Seller;
    products: Paginator<Product>;
    stats: { sold: number; rating: number };
}>();

const wa = whatsappLink(
    props.seller.phone,
    `Halo ${props.seller.name}, saya menemukan profilmu di UMKM Kreatif dan ingin bertanya tentang produkmu.`,
);
</script>

<template>
    <Head :title="`${seller.name} — UMKM ${seller.city}`" />

    <section class="relative overflow-hidden border-b border-ink/8">
        <div
            class="pointer-events-none absolute -top-40 right-0 size-[460px] rounded-full bg-sage/45 blur-[90px]"
        />
        <div class="relative mx-auto max-w-7xl px-5 py-10 sm:px-8 lg:py-14">
            <nav class="flex flex-wrap items-center gap-2 text-[11px] text-ink/45">
                <Link href="/" class="transition hover:text-forest">Beranda</Link>
                <span>/</span>
                <Link :href="sellersIndex()" class="transition hover:text-forest"
                    >Direktori UMKM</Link
                >
                <span>/</span>
                <span class="truncate text-ink/70">{{ seller.name }}</span>
            </nav>

            <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_360px] lg:gap-12">
                <div>
                    <div class="flex flex-wrap items-start gap-5">
                        <span
                            class="grid size-20 shrink-0 place-items-center rounded-[24px] bg-forest font-display text-3xl text-cream shadow-[0_18px_40px_-24px_rgba(23,37,29,0.8)]"
                        >
                            {{ initials(seller.name) }}
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1
                                    class="font-display text-[clamp(2rem,4.4vw,3.1rem)] leading-[1.02] tracking-tight"
                                >
                                    {{ seller.name }}
                                </h1>
                                <span
                                    v-if="seller.is_verified"
                                    class="inline-flex items-center gap-1 rounded-full bg-forest/8 px-2.5 py-1 text-[10px] font-semibold tracking-[0.08em] text-forest uppercase"
                                >
                                    <BadgeCheck class="size-3.5" />
                                    Terverifikasi
                                </span>
                            </div>
                            <p class="mt-2 text-[13px] font-medium tracking-[0.08em] text-terracotta uppercase">
                                {{ seller.tagline }}
                            </p>
                            <div
                                class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-[11.5px] text-ink/50"
                            >
                                <span class="inline-flex items-center gap-1.5">
                                    <MapPin class="size-3.5" />
                                    {{ seller.city }}, {{ seller.province }}
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <CalendarDays class="size-3.5" />
                                    Bergabung {{ formatDate(seller.joined_at) }}
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <Users class="size-3.5" />
                                    {{ formatNumber(seller.followers) }} pengikut
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-7 max-w-2xl">
                        <p class="text-[10.5px] font-semibold tracking-[0.16em] text-ink/40 uppercase">
                            Cerita kami
                        </p>
                        <p class="mt-2.5 text-[14.5px] leading-relaxed text-ink/60">
                            {{ seller.story }}
                        </p>
                    </div>

                    <div class="mt-7 flex flex-wrap gap-2.5">
                        <a
                            :href="wa"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex h-11 items-center gap-2 rounded-full bg-forest px-5 text-[13px] font-medium text-cream transition hover:bg-forest-dark"
                        >
                            <MessageCircle class="size-4" />
                            Hubungi via WhatsApp
                        </a>
                        <a
                            v-if="seller.instagram"
                            :href="instagramLink(seller.instagram)"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex h-11 items-center gap-2 rounded-full border border-ink/15 px-5 text-[13px] font-medium text-ink/70 transition hover:border-forest/40 hover:text-forest"
                        >
                            <InstagramIcon class="size-4" />
                            @{{ seller.instagram }}
                        </a>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                    <div
                        class="rounded-[22px] border border-ink/8 bg-white/60 p-5"
                    >
                        <div class="flex items-center gap-3">
                            <span class="grid size-10 place-items-center rounded-full bg-sand">
                                <Store class="size-4 text-forest" />
                            </span>
                            <div>
                                <p class="font-display text-[26px] leading-none">
                                    {{ seller.products_count ?? products.total }}
                                </p>
                                <p class="mt-1 text-[10.5px] tracking-wide text-ink/45 uppercase">
                                    produk dipamerkan
                                </p>
                            </div>
                        </div>
                    </div>
                    <div
                        class="rounded-[22px] border border-ink/8 bg-white/60 p-5"
                    >
                        <div class="flex items-center gap-3">
                            <span class="grid size-10 place-items-center rounded-full bg-sand">
                                <Star class="size-4 fill-turmeric text-turmeric" />
                            </span>
                            <div>
                                <p class="font-display text-[26px] leading-none">
                                    {{ stats.rating || '—' }}
                                </p>
                                <p class="mt-1 text-[10.5px] tracking-wide text-ink/45 uppercase">
                                    rata-rata rating
                                </p>
                            </div>
                        </div>
                    </div>
                    <div
                        class="rounded-[22px] bg-forest p-5 text-cream sm:col-span-2 lg:col-span-1"
                    >
                        <Quote class="size-5 text-turmeric/70" />
                        <p class="mt-2 text-[12px] leading-relaxed text-cream/70">
                            “{{ seller.tagline }}” — dan cerita itu kami bawa ke
                            setiap produk.
                        </p>
                        <p class="mt-3 text-[10.5px] tracking-wide text-cream/40 uppercase">
                            {{ formatNumber(stats.sold) }} produk terjual
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8 lg:py-16">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-[11px] tracking-[0.16em] text-terracotta uppercase">
                    Etalase
                </p>
                <h2
                    class="mt-1.5 font-display text-[clamp(1.8rem,3.4vw,2.5rem)] leading-tight tracking-tight"
                >
                    Produk dari {{ seller.name }}
                </h2>
            </div>
            <Link
                :href="sellersIndex()"
                class="inline-flex items-center gap-2 text-[12.5px] font-medium text-ink/50 transition hover:text-forest"
            >
                <ArrowLeft class="size-4" />
                Direktori UMKM
            </Link>
        </div>

        <div
            v-if="products.data.length"
            class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
        >
            <ProductCard
                v-for="product in products.data"
                :key="product.id"
                :product="product"
            />
        </div>

        <div
            v-else
            class="mt-8 rounded-[24px] border border-dashed border-ink/15 bg-white/40 px-6 py-14 text-center"
        >
            <p class="font-display text-2xl">Etalase masih kosong</p>
            <p class="mt-2 text-sm text-ink/50">
                UMKM ini belum menambahkan produk. Hubungi mereka langsung untuk
                melihat katalog terbaru.
            </p>
        </div>

        <div class="mt-10 flex flex-col gap-4">
            <Pagination :links="products.links" />
        </div>
    </section>

    <section class="border-t border-ink/8 bg-white/40">
        <div
            class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-5 px-5 py-10 sm:flex-row sm:items-center sm:px-8"
        >
            <div>
                <p class="font-display text-[24px] leading-tight tracking-tight">
                    Kenali UMKM lain di kotamu
                </p>
                <p class="mt-1 text-[12.5px] text-ink/50">
                    Ada {{ products.total }} produk dan ratusan cerita lain yang
                    menunggu ditemukan.
                </p>
            </div>
            <Link
                :href="sellersIndex()"
                class="inline-flex h-11 items-center gap-2 rounded-full border border-ink/15 px-5 text-[13px] font-medium text-ink/70 transition hover:border-forest/40 hover:text-forest"
            >
                Jelajahi direktori
                <ArrowRight class="size-4" />
            </Link>
        </div>
    </section>
</template>

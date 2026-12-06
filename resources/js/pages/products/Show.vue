<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    BadgeCheck,
    Heart,
    Leaf,
    MapPin,
    MessageCircle,
    Package,
    ShieldCheck,
    Star,
    Truck,
} from '@lucide/vue';
import { computed } from 'vue';
import ProductCard from '@/components/public/ProductCard.vue';
import { formatNumber, formatRupiah, initials } from '@/lib/format';
import { index as productsIndex } from '@/routes/products';
import { show as sellerShow } from '@/routes/sellers';
import type { Product } from '@/types';

const props = defineProps<{
    product: Product;
    related: Product[];
    fromSeller: Product[];
    whatsappUrl: string;
}>();

const paragraphs = computed(() =>
    props.product.description
        .split(/\n{2,}/)
        .map((paragraph) => paragraph.trim())
        .filter(Boolean),
);

const discount = computed(() => {
    if (!props.product.compare_price) {
        return null;
    }

    return Math.round(
        (1 - props.product.price / props.product.compare_price) * 100,
    );
});

const ratingValue = computed(() => Number(props.product.rating));
</script>

<template>
    <Head :title="`${product.name} — ${product.seller.name}`" />

    <section class="mx-auto max-w-7xl px-5 py-8 sm:px-8 lg:py-12">
        <nav class="flex flex-wrap items-center gap-2 text-[11px] text-ink/45">
            <Link href="/" class="transition hover:text-forest">Beranda</Link>
            <span>/</span>
            <Link :href="productsIndex()" class="transition hover:text-forest"
                >Produk</Link
            >
            <span>/</span>
            <Link
                :href="productsIndex({ query: { kategori: product.category.slug } })"
                class="transition hover:text-forest"
                >{{ product.category.name }}</Link
            >
            <span>/</span>
            <span class="truncate text-ink/70">{{ product.name }}</span>
        </nav>

        <div class="mt-6 grid gap-10 lg:grid-cols-[1.02fr_0.98fr] lg:gap-14">
            <div>
                <div
                    class="relative overflow-hidden rounded-[28px] border border-ink/8 bg-sand"
                >
                    <img
                        :src="product.image"
                        :alt="product.name"
                        class="aspect-[4/5] size-full object-cover"
                    />
                    <span
                        v-if="product.badge"
                        class="absolute top-4 left-4 rounded-full bg-cream/90 px-3 py-1.5 text-[10.5px] font-semibold tracking-[0.12em] text-forest uppercase backdrop-blur"
                    >
                        {{ product.badge }}
                    </span>
                    <span
                        v-if="discount"
                        class="absolute top-4 right-4 rounded-full bg-terracotta px-2.5 py-1.5 text-[11px] font-semibold text-cream"
                    >
                        Hemat {{ discount }}%
                    </span>
                </div>

                <div class="mt-3 grid grid-cols-3 gap-3">
                    <div
                        class="flex flex-col items-center gap-1.5 rounded-2xl border border-ink/8 bg-white/55 px-2 py-3.5 text-center"
                    >
                        <Leaf class="size-4 text-forest" />
                        <p class="text-[10.5px] leading-tight text-ink/55">
                            Bahan alami<br />& lokal
                        </p>
                    </div>
                    <div
                        class="flex flex-col items-center gap-1.5 rounded-2xl border border-ink/8 bg-white/55 px-2 py-3.5 text-center"
                    >
                        <Truck class="size-4 text-forest" />
                        <p class="text-[10.5px] leading-tight text-ink/55">
                            Dikirim dari<br />{{ product.seller.city }}
                        </p>
                    </div>
                    <div
                        class="flex flex-col items-center gap-1.5 rounded-2xl border border-ink/8 bg-white/55 px-2 py-3.5 text-center"
                    >
                        <ShieldCheck class="size-4 text-forest" />
                        <p class="text-[10.5px] leading-tight text-ink/55">
                            UMKM<br />terverifikasi
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col">
                <p
                    class="inline-flex w-fit items-center gap-2 rounded-full border border-forest/15 bg-forest/5 px-3 py-1 text-[10.5px] font-semibold tracking-[0.12em] text-forest uppercase"
                >
                    {{ product.category.name }}
                </p>

                <h1
                    class="mt-4 font-display text-[clamp(2.1rem,4.4vw,3.2rem)] leading-[1.02] tracking-tight text-balance"
                >
                    {{ product.name }}
                </h1>

                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-[12px] text-ink/50">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="flex items-center gap-0.5">
                            <Star
                                v-for="star in 5"
                                :key="star"
                                class="size-3.5"
                                :class="
                                    star <= Math.round(ratingValue)
                                        ? 'fill-turmeric text-turmeric'
                                        : 'text-ink/20'
                                "
                            />
                        </span>
                        <span class="font-medium text-ink/70">{{
                            product.rating
                        }}</span>
                        <span>({{ product.reviews_count }} ulasan)</span>
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <Package class="size-3.5" />
                        {{ formatNumber(product.sold_count) }} terjual
                    </span>
                </div>

                <div class="mt-6 rounded-[20px] border border-ink/8 bg-white/55 p-5">
                    <div class="flex flex-wrap items-end gap-3">
                        <p
                            class="font-display text-[38px] leading-none text-forest"
                        >
                            {{ formatRupiah(product.price) }}
                        </p>
                        <p class="pb-1 text-[12px] text-ink/45">
                            / {{ product.unit }}
                        </p>
                        <p
                            v-if="product.compare_price"
                            class="pb-1.5 text-[13px] text-ink/35 line-through"
                        >
                            {{ formatRupiah(product.compare_price) }}
                        </p>
                    </div>
                    <p class="mt-2 text-[11.5px] text-ink/45">
                        Stok tersedia:
                        <span class="font-medium text-ink/65"
                            >{{ product.stock }} {{ product.unit }}</span
                        >
                        · Harga belum termasuk ongkos kirim
                    </p>

                    <div class="mt-5 flex flex-col gap-2.5 sm:flex-row">
                        <a
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex h-12 flex-1 items-center justify-center gap-2 rounded-full bg-forest px-5 text-[13.5px] font-medium text-cream transition hover:bg-forest-dark"
                        >
                            <MessageCircle class="size-4" />
                            Tanya via WhatsApp
                        </a>
                        <Link
                            :href="sellerShow(product.seller.slug)"
                            class="inline-flex h-12 items-center justify-center gap-2 rounded-full border border-ink/15 px-5 text-[13.5px] font-medium text-ink/70 transition hover:border-forest/40 hover:text-forest"
                        >
                            Kunjungi UMKM
                            <ArrowRight class="size-4" />
                        </Link>
                    </div>
                </div>

                <div
                    class="mt-5 flex items-center gap-3 rounded-[20px] border border-ink/8 bg-sand/50 p-4"
                >
                    <span
                        class="grid size-11 shrink-0 place-items-center rounded-full bg-forest font-display text-base text-cream"
                    >
                        {{ initials(product.seller.name) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="flex items-center gap-1.5 text-[13.5px] font-semibold">
                            {{ product.seller.name }}
                            <BadgeCheck
                                v-if="product.seller.is_verified"
                                class="size-3.5 text-forest"
                            />
                        </p>
                        <p class="mt-0.5 flex items-center gap-1 text-[11px] text-ink/50">
                            <MapPin class="size-3" />
                            {{ product.seller.city }}, {{ product.seller.province }}
                        </p>
                    </div>
                    <Link
                        :href="sellerShow(product.seller.slug)"
                        class="text-[11.5px] font-medium text-forest transition hover:underline"
                        >Profil</Link
                    >
                </div>

                <div class="mt-7">
                    <h2 class="text-[13px] font-semibold tracking-wide text-ink/70 uppercase">
                        Tentang produk ini
                    </h2>
                    <div class="mt-3 space-y-3 text-[13.5px] leading-relaxed text-ink/60">
                        <p v-for="(paragraph, index) in paragraphs" :key="index">
                            {{ paragraph }}
                        </p>
                    </div>
                </div>

                <div class="mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 text-[11px] text-ink/45">
                    <span class="inline-flex items-center gap-1.5">
                        <Heart class="size-3.5 text-terracotta" />
                        Dibuat dengan tangan
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <Leaf class="size-3.5 text-forest" />
                        Bahan alami pilihan
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <BadgeCheck class="size-3.5 text-forest" />
                        Penjual terverifikasi
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section
        v-if="fromSeller.length"
        class="border-t border-ink/8 bg-white/40"
    >
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-[11px] tracking-[0.16em] text-terracotta uppercase">
                        Dari UMKM yang sama
                    </p>
                    <h2
                        class="mt-1.5 font-display text-[clamp(1.7rem,3vw,2.3rem)] leading-tight tracking-tight"
                    >
                        Lebih banyak dari {{ product.seller.name }}
                    </h2>
                </div>
                <Link
                    :href="sellerShow(product.seller.slug)"
                    class="inline-flex items-center gap-1.5 text-[13px] font-medium text-forest hover:underline"
                >
                    Lihat semua produk
                    <ArrowRight class="size-4" />
                </Link>
            </div>
            <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <ProductCard
                    v-for="item in fromSeller"
                    :key="item.id"
                    :product="item"
                />
            </div>
        </div>
    </section>

    <section v-if="related.length" class="mx-auto max-w-7xl px-5 py-14 sm:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-[11px] tracking-[0.16em] text-terracotta uppercase">
                    Serupa tapi tak sama
                </p>
                <h2
                    class="mt-1.5 font-display text-[clamp(1.7rem,3vw,2.3rem)] leading-tight tracking-tight"
                >
                    Produk lain di {{ product.category.name }}
                </h2>
            </div>
            <Link
                :href="productsIndex({ query: { kategori: product.category.slug } })"
                class="inline-flex items-center gap-1.5 text-[13px] font-medium text-forest hover:underline"
            >
                Jelajahi kategori
                <ArrowRight class="size-4" />
            </Link>
        </div>
        <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <ProductCard
                v-for="item in related"
                :key="item.id"
                :product="item"
            />
        </div>

        <Link
            :href="productsIndex()"
            class="mt-10 inline-flex items-center gap-2 text-[13px] font-medium text-ink/55 transition hover:text-forest"
        >
            <ArrowLeft class="size-4" />
            Kembali ke katalog
        </Link>
    </section>
</template>

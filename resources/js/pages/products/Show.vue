<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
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
import { computed, ref } from 'vue';
import ProductCard from '@/components/public/ProductCard.vue';
import { formatDate, formatNumber, formatRupiah, initials } from '@/lib/format';
import { favorite } from '@/routes/products';
import { store as storeReview } from '@/routes/products/reviews';
import { index as productsIndex } from '@/routes/products';
import { show as sellerShow } from '@/routes/sellers';
import type { Product } from '@/types';

const props = defineProps<{
    product: Product & { reviews?: Array<{ id: number; rating: number; body: string; created_at: string; user: { id: number; name: string } }> };
    related: Product[];
    fromSeller: Product[];
    whatsappUrl: string;
    isFavorited: boolean;
    canReview: boolean;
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
const fav = ref(props.isFavorited);
const savingFav = ref(false);

const reviewForm = useForm({
    rating: 5,
    body: '',
});

function toggleFavorite(): void {
    savingFav.value = true;
    router.post(favorite.url({ product: props.product.id }), {}, {
        preserveScroll: true,
        onSuccess: () => { fav.value = !fav.value; },
        onFinish: () => { savingFav.value = false; },
    });
}

function submitReview(): void {
    reviewForm.post(storeReview.url({ product: props.product.id }), {
        preserveScroll: true,
        onSuccess: () => reviewForm.reset('body'),
    });
}
</script>

<template>
    <Head :title="`${product.name}  ${product.seller.name}`" />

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
                        <button
                            type="button"
                            class="inline-flex h-12 items-center justify-center gap-2 rounded-full border px-5 text-[13.5px] font-medium transition"
                            :class="fav ? 'border-terracotta/30 bg-terracotta/10 text-terracotta' : 'border-ink/15 text-ink/70 hover:border-terracotta/30 hover:text-terracotta'"
                            :disabled="savingFav"
                            @click="toggleFavorite"
                        >
                            <Heart class="size-4" :class="fav ? 'fill-current' : ''" />
                            {{ fav ? 'Disimpan' : 'Simpan favorit' }}
                        </button>
                    </div>
                    <div class="mt-2.5">
                        <Link
                            :href="sellerShow(product.seller.slug)"
                            class="inline-flex items-center gap-2 text-[12.5px] font-medium text-ink/55 transition hover:text-forest"
                        >
                            Kunjungi UMKM {{ product.seller.name }}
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

    <section class="border-t border-ink/8 bg-white/35">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.95fr_1.05fr]">
                <div>
                    <p class="text-[11px] tracking-[0.16em] text-terracotta uppercase">Ulasan pembeli</p>
                    <h2 class="mt-2 font-display text-[clamp(1.8rem,3vw,2.5rem)] leading-tight tracking-tight">Apa kata mereka</h2>
                    <p class="mt-3 text-[14px] leading-relaxed text-ink/55">Ulasan membantu UMKM tumbuh dan membantu pembeli lain memilih dengan yakin.</p>

                    <form v-if="canReview" class="mt-6 space-y-4 rounded-[24px] border border-ink/8 bg-cream/50 p-5" @submit.prevent="submitReview">
                        <div>
                            <label class="text-[12px] font-medium text-ink/70">Rating</label>
                            <div class="mt-2 flex gap-2">
                                <button v-for="n in 5" :key="n" type="button" class="grid size-10 place-items-center rounded-full border transition" :class="reviewForm.rating >= n ? 'border-turmeric bg-turmeric/15 text-turmeric' : 'border-ink/10 text-ink/25 hover:border-turmeric/40'" @click="reviewForm.rating = n">
                                    <Star class="size-4" :class="reviewForm.rating >= n ? 'fill-current' : ''" />
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="review-body" class="text-[12px] font-medium text-ink/70">Ulasan kamu</label>
                            <textarea id="review-body" v-model="reviewForm.body" rows="4" class="mt-2 w-full rounded-xl border border-ink/12 bg-white/70 px-4 py-3 text-sm outline-none focus:border-forest/40" placeholder="Ceritakan pengalamanmu dengan produk ini..."></textarea>
                            <p v-if="reviewForm.errors.body" class="mt-1 text-[12px] text-terracotta">{{ reviewForm.errors.body }}</p>
                        </div>
                        <button type="submit" :disabled="reviewForm.processing" class="inline-flex h-11 items-center rounded-full bg-forest px-5 text-[13px] font-medium text-cream hover:bg-forest-light disabled:opacity-60">Kirim ulasan</button>
                    </form>
                    <div v-else class="mt-6 rounded-[24px] border border-ink/8 bg-cream/50 p-5 text-[13px] text-ink/60">
                        <Link href="/login" class="font-medium text-forest underline decoration-forest/30 underline-offset-4">Masuk</Link> untuk menulis ulasan.
                    </div>
                </div>

                <div class="space-y-4">
                    <div v-if="product.reviews?.length" v-for="review in product.reviews" :key="review.id" class="rounded-[20px] border border-ink/8 bg-white/70 p-5">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="grid size-9 place-items-center rounded-full bg-forest font-display text-sm text-cream">{{ initials(review.user?.name || 'U') }}</span>
                                <div>
                                    <p class="text-[13px] font-semibold text-[#1f2a23]">{{ review.user?.name || 'Pengguna' }}</p>
                                    <p class="text-[11px] text-ink/45">{{ formatDate(review.created_at) }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-0.5 text-turmeric">
                                <Star v-for="n in 5" :key="n" class="size-3.5" :class="n <= review.rating ? 'fill-current' : 'text-ink/15'" />
                            </div>
                        </div>
                        <p class="mt-3 text-[13.5px] leading-relaxed text-ink/62">{{ review.body }}</p>
                    </div>
                    <div v-else class="rounded-[20px] border border-dashed border-ink/12 bg-cream/40 p-8 text-center text-[13px] text-ink/50">
                        Belum ada ulasan. Jadilah yang pertama berbagi pengalaman.
                    </div>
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

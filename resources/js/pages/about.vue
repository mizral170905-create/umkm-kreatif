<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BadgeCheck,
    Compass,
    HandHeart,
    Leaf,
    Quote,
    Sparkles,
    Sprout,
    Store,
    Users,
} from '@lucide/vue';
import CategoryIcon from '@/components/public/CategoryIcon.vue';
import { formatNumber, initials } from '@/lib/format';
import { index as ideasIndex } from '@/routes/ideas';
import { index as productsIndex } from '@/routes/products';
import { index as sellersIndex, show as sellerShow } from '@/routes/sellers';
import type { Category, PlatformStats, Seller } from '@/types';

defineProps<{
    stats: PlatformStats;
    categories: Category[];
    sellers: Seller[];
}>();

const values = [
    {
        icon: HandHeart,
        title: 'Manusia dulu, baru transaksi',
        body: 'Setiap produk punya pembuat. Kami menampilkan nama, kota, dan ceritanya — supaya pembeli tahu siapa yang mereka dukung.',
    },
    {
        icon: Leaf,
        title: 'Lokal, bukan sekadar label',
        body: 'Bahan, proses, dan pengrajin berasal dari Indonesia. Kami menolak kurasi yang hanya mengejar tampilan.',
    },
    {
        icon: Compass,
        title: 'Gratis untuk UMKM',
        body: 'Tidak ada biaya pendaftaran, tidak ada potongan penjualan. Hubungi pembuat langsung lewat WhatsApp.',
    },
];
</script>

<template>
    <Head title="Tentang UMKM Kreatif" />

    <section class="relative overflow-hidden border-b border-ink/8">
        <div
            class="pointer-events-none absolute -top-32 left-1/3 size-[460px] rounded-full bg-turmeric/15 blur-[100px]"
        />
        <div class="relative mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:py-20">
            <div class="grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div>
                    <nav class="flex items-center gap-2 text-[11px] text-ink/45">
                        <Link href="/" class="transition hover:text-forest">Beranda</Link>
                        <span>/</span>
                        <span class="text-ink/70">Tentang</span>
                    </nav>

                    <p
                        class="mt-6 inline-flex items-center gap-2 rounded-full border border-forest/15 bg-forest/5 px-3.5 py-1.5 text-[10.5px] font-semibold tracking-[0.16em] text-forest uppercase"
                    >
                        <Sprout class="size-3.5" />
                        Sejak 2024
                    </p>
                    <h1
                        class="mt-5 font-display text-[clamp(2.6rem,5.6vw,4.4rem)] leading-[0.95] tracking-[-0.02em] text-balance"
                    >
                        Kami percaya karya lokal layak
                        <span class="italic text-forest">ditemukan</span>.
                    </h1>
                    <p class="mt-5 max-w-lg text-[15px] leading-relaxed text-ink/60">
                        UMKM Kreatif adalah ruang terbuka untuk berbagi ide dan
                        mempromosikan produk kreatif UMKM Indonesia. Tempat
                        pengrajin, pemilik warung, dan pembuat konten bertemu
                        pembeli yang menghargai proses.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <Link
                            :href="productsIndex()"
                            class="inline-flex h-11 items-center gap-2 rounded-full bg-forest px-5 text-[13px] font-medium text-cream transition hover:bg-forest-dark"
                        >
                            Jelajahi produk
                            <ArrowRight class="size-4" />
                        </Link>
                        <Link
                            :href="ideasIndex()"
                            class="inline-flex h-11 items-center gap-2 rounded-full border border-ink/15 px-5 text-[13px] font-medium text-ink/70 transition hover:border-forest/40 hover:text-forest"
                        >
                            Baca jurnal
                        </Link>
                    </div>
                </div>

                <div class="relative">
                    <div class="grid grid-cols-2 gap-3">
                        <div
                            class="col-span-2 flex items-end justify-between rounded-[26px] bg-forest p-6 text-cream"
                        >
                            <div>
                                <p class="font-display text-[52px] leading-none">
                                    {{ formatNumber(stats.products) }}
                                </p>
                                <p class="mt-1 text-[11px] tracking-wide text-cream/50 uppercase">
                                    produk dipamerkan
                                </p>
                            </div>
                            <Store class="size-8 text-turmeric/70" />
                        </div>
                        <div
                            class="rounded-[22px] border border-ink/8 bg-white/60 p-5"
                        >
                            <Users class="size-5 text-terracotta" />
                            <p class="mt-3 font-display text-[32px] leading-none">
                                {{ formatNumber(stats.sellers) }}
                            </p>
                            <p class="mt-1 text-[10.5px] tracking-wide text-ink/45 uppercase">
                                UMKM terdaftar
                            </p>
                        </div>
                        <div
                            class="rounded-[22px] border border-ink/8 bg-white/60 p-5"
                        >
                            <Sparkles class="size-5 text-terracotta" />
                            <p class="mt-3 font-display text-[32px] leading-none">
                                {{ stats.cities }}
                            </p>
                            <p class="mt-1 text-[10.5px] tracking-wide text-ink/45 uppercase">
                                kota di Indonesia
                            </p>
                        </div>
                        <div
                            class="col-span-2 flex items-center gap-4 rounded-[22px] border border-dashed border-ink/12 bg-sand/40 p-5"
                        >
                            <span
                                class="grid size-11 shrink-0 place-items-center rounded-full bg-turmeric/30"
                            >
                                <Quote class="size-5 text-forest" />
                            </span>
                            <p class="text-[12px] leading-relaxed text-ink/60">
                                “Kami tidak ingin menjadi marketplace besar. Kami
                                ingin menjadi ruang yang membuat pembeli ingat
                                siapa yang membuat barangnya.”
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
        <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase">
                    Kenapa kami ada
                </p>
                <h2
                    class="mt-3 font-display text-[clamp(1.9rem,3.6vw,2.7rem)] leading-[1.04] tracking-tight text-balance"
                >
                    Terlalu banyak karya bagus yang tidak pernah ditemukan.
                </h2>
            </div>
            <div class="space-y-5 text-[14.5px] leading-relaxed text-ink/60">
                <p>
                    Indonesia punya jutaan UMKM. Banyak di antaranya membuat
                    produk yang benar-benar istimewa: batik yang diwarnai dengan
                    kulit mahoni, kopi yang ditanam di lereng gunung, keramik
                    yang dibakar satu per satu. Tapi sering kali mereka hanya
                    dikenal oleh tetangga dan pembeli di pasar terdekat.
                </p>
                <p>
                    Di sisi lain, ada banyak orang yang ingin membeli produk
                    lokal, tetapi tidak tahu harus mulai dari mana. Pencarian di
                    media sosial penuh dengan toko besar dan iklan. Cerita
                    pengrajin tenggelam oleh algoritma.
                </p>
                <p>
                    UMKM Kreatif hadir di antara keduanya. Kami membuat direktori
                    yang rapi, jurnal yang jujur, dan katalog yang bisa
                    dijelajahi tanpa tekanan. Tidak ada iklan berbayar yang
                    mengalahkan kualitas. Yang tampil adalah karya yang memang
                    layak dilihat.
                </p>
                <p class="font-medium text-ink/75">
                    Kami tidak menjual apa pun. Kami hanya menghubungkan orang
                    dengan pembuatnya, lalu membiarkan mereka bercakap langsung.
                </p>
            </div>
        </div>
    </section>

    <section class="border-y border-ink/8 bg-white/40">
        <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
            <div class="max-w-2xl">
                <p class="text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase">
                    Prinsip kami
                </p>
                <h2
                    class="mt-3 font-display text-[clamp(1.9rem,3.6vw,2.7rem)] leading-[1.04] tracking-tight text-balance"
                >
                    Tiga hal yang tidak kami kompromikan.
                </h2>
            </div>

            <div class="mt-9 grid gap-4 md:grid-cols-3">
                <div
                    v-for="value in values"
                    :key="value.title"
                    class="rounded-[24px] border border-ink/8 bg-cream p-6"
                >
                    <span
                        class="grid size-11 place-items-center rounded-[14px] bg-forest/8 text-forest"
                    >
                        <component :is="value.icon" class="size-5" />
                    </span>
                    <h3 class="mt-4 font-display text-[22px] leading-tight tracking-tight">
                        {{ value.title }}
                    </h3>
                    <p class="mt-2 text-[13px] leading-relaxed text-ink/55">
                        {{ value.body }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase">
                    Kategori
                </p>
                <h2 class="mt-3 font-display text-[clamp(1.8rem,3.4vw,2.5rem)] leading-tight tracking-tight">
                    Enam pintu masuk ke karya lokal
                </h2>
            </div>
            <Link
                :href="productsIndex()"
                class="inline-flex items-center gap-1.5 text-[13px] font-medium text-forest hover:underline"
            >
                Lihat semua produk
                <ArrowRight class="size-4" />
            </Link>
        </div>

        <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <Link
                v-for="category in categories"
                :key="category.id"
                :href="productsIndex({ query: { kategori: category.slug } })"
                class="group flex items-center gap-4 rounded-[20px] border border-ink/8 bg-white/55 p-4 transition hover:-translate-y-0.5 hover:border-forest/25 hover:bg-white"
            >
                <span
                    class="grid size-11 shrink-0 place-items-center rounded-[14px] bg-sand text-forest transition group-hover:bg-forest group-hover:text-cream"
                >
                    <CategoryIcon :icon="category.icon" class="size-5" />
                </span>
                <span class="min-w-0 flex-1">
                    <span class="flex items-baseline justify-between gap-2">
                        <span class="text-[14.5px] font-semibold">{{ category.name }}</span>
                        <span class="text-[11px] text-ink/40"
                            >{{ category.products_count ?? 0 }}</span
                        >
                    </span>
                    <span class="mt-0.5 block truncate text-[11.5px] text-ink/50">{{
                        category.tagline
                    }}</span>
                </span>
            </Link>
        </div>
    </section>

    <section class="bg-forest text-cream">
        <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-[11px] font-semibold tracking-[0.18em] text-turmeric uppercase">
                        Sedang tumbuh
                    </p>
                    <h2 class="mt-3 font-display text-[clamp(1.8rem,3.4vw,2.5rem)] leading-tight tracking-tight">
                        UMKM yang kami banggakan
                    </h2>
                </div>
                <Link
                    :href="sellersIndex()"
                    class="inline-flex items-center gap-1.5 text-[13px] font-medium text-cream/75 hover:text-turmeric"
                >
                    Semua UMKM
                    <ArrowRight class="size-4" />
                </Link>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-3">
                <Link
                    v-for="seller in sellers"
                    :key="seller.id"
                    :href="sellerShow(seller.slug)"
                    class="group rounded-[22px] border border-cream/12 bg-cream/5 p-6 transition hover:border-cream/25 hover:bg-cream/10"
                >
                    <div class="flex items-center justify-between">
                        <span
                            class="grid size-12 place-items-center rounded-[14px] bg-cream font-display text-lg text-forest"
                        >
                            {{ initials(seller.name) }}
                        </span>
                        <BadgeCheck v-if="seller.is_verified" class="size-4 text-turmeric" />
                    </div>
                    <p class="mt-4 text-[15px] font-semibold">{{ seller.name }}</p>
                    <p class="mt-1 text-[11px] tracking-wide text-cream/45 uppercase">
                        {{ seller.city }} · {{ seller.products_count ?? 0 }} produk
                    </p>
                    <p class="mt-3 line-clamp-2 text-[12px] leading-relaxed text-cream/60">
                        {{ seller.tagline }}
                    </p>
                </Link>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
        <div
            class="flex flex-col items-start justify-between gap-6 rounded-[28px] border border-ink/8 bg-sand/50 px-6 py-10 sm:flex-row sm:items-center sm:px-10"
        >
            <div class="max-w-xl">
                <h2 class="font-display text-[clamp(1.8rem,3.4vw,2.5rem)] leading-tight tracking-tight">
                    Mari tumbuh bersama.
                </h2>
                <p class="mt-2 text-[13.5px] leading-relaxed text-ink/55">
                    Bagikan idemu, kenalkan produkmu, atau mulai dengan membaca
                    cerita orang lain. Semua gratis.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <Link
                    href="/ide/buat"
                    class="inline-flex h-11 items-center gap-2 rounded-full bg-forest px-5 text-[13px] font-medium text-cream transition hover:bg-forest-dark"
                >
                    Bagikan ide
                    <ArrowRight class="size-4" />
                </Link>
                <Link
                    :href="sellersIndex()"
                    class="inline-flex h-11 items-center gap-2 rounded-full border border-ink/15 px-5 text-[13px] font-medium text-ink/70 transition hover:border-forest/40 hover:text-forest"
                >
                    Lihat UMKM
                </Link>
            </div>
        </div>
    </section>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    ArrowUpRight,
    BadgeCheck,
    Clock,
    Heart,
    Leaf,
    MapPin,
    Quote,
    Star,
    Store,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import CategoryIcon from '@/components/public/CategoryIcon.vue';
import ProductCard from '@/components/public/ProductCard.vue';
import SectionHeading from '@/components/public/SectionHeading.vue';
import { formatDate, formatNumber, initials } from '@/lib/format';
import { about } from '@/routes';
import { create as ideasCreate, index as ideasIndex, show as ideaShow } from '@/routes/ideas';
import { index as productsIndex, show as productShow } from '@/routes/products';
import { index as sellersIndex, show as sellerShow } from '@/routes/sellers';
import type { Category, Idea, PlatformStats, Product, Seller } from '@/types';

const props = defineProps<{
    categories: Category[];
    featuredProducts: Product[];
    ideas: Idea[];
    sellers: Seller[];
    stats: PlatformStats;
}>();

const [leadIdea, ...restIdeas] = props.ideas;
const heroProducts = computed(() => props.featuredProducts.slice(0, 3));

const marquee = [
    'Kriya tangan',
    'Kopi Nusantara',
    'Tenun & batik',
    'Rempah pilihan',
    'Keramik lokal',
    'Fesyen lambat',
    'Racikan alami',
];
</script>

<template>
    <Head title="Tempat berbagi ide & promosi produk kreatif UMKM" />

    <section class="relative overflow-hidden">
        <div
            class="pointer-events-none absolute -top-40 -right-24 size-[520px] rounded-full bg-sage/50 blur-[90px]"
        />
        <div
            class="pointer-events-none absolute top-1/3 -left-40 size-[420px] rounded-full bg-turmeric/20 blur-[100px]"
        />

        <div
            class="relative mx-auto grid max-w-7xl gap-14 px-5 pt-14 pb-16 sm:px-8 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:pt-20 lg:pb-24"
        >
            <div class="max-w-xl">
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-forest/15 bg-forest/5 px-3.5 py-1.5 text-[11px] font-semibold tracking-[0.16em] text-forest uppercase"
                >
                    <Leaf class="size-3.5" />
                    Karya lokal, cerita nyata
                </p>

                <h1
                    class="mt-6 font-display text-[clamp(2.9rem,6.4vw,5.2rem)] leading-[0.95] tracking-[-0.02em] text-balance"
                >
                    Tempat ide dan karya
                    <span class="relative inline-block">
                        <span class="relative z-10 italic text-forest"
                            >UMKM</span
                        >
                        <span
                            class="absolute inset-x-0 bottom-1 z-0 h-3 rounded-full bg-turmeric/35"
                        />
                    </span>
                    bertemu pembeli.
                </h1>

                <p
                    class="mt-6 max-w-md text-[15.5px] leading-relaxed text-ink/60"
                >
                    Ruang gratis untuk berbagi ide, memamerkan produk, dan
                    menemukan pengrajin kreatif dari seluruh Indonesia — dari
                    dapur rumahan sampai studio tenun.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <Link
                        :href="productsIndex()"
                        class="inline-flex h-12 items-center gap-2 rounded-full bg-forest px-6 text-sm font-medium text-cream transition hover:bg-forest-dark"
                    >
                        Jelajahi produk
                        <ArrowRight class="size-4" />
                    </Link>
                    <Link
                        :href="ideasIndex()"
                        class="inline-flex h-12 items-center gap-2 rounded-full border border-ink/15 px-6 text-sm font-medium text-ink/75 transition hover:border-forest/40 hover:text-forest"
                    >
                        Baca ide & cerita
                    </Link>
                </div>

                <dl
                    class="mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-ink/10 pt-6"
                >
                    <div>
                        <dt class="text-[11px] tracking-wide text-ink/45 uppercase">
                            Produk
                        </dt>
                        <dd class="mt-1 font-display text-2xl">
                            {{ formatNumber(stats.products) }}+
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[11px] tracking-wide text-ink/45 uppercase">
                            UMKM
                        </dt>
                        <dd class="mt-1 font-display text-2xl">
                            {{ formatNumber(stats.sellers) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[11px] tracking-wide text-ink/45 uppercase">
                            Kota
                        </dt>
                        <dd class="mt-1 font-display text-2xl">
                            {{ stats.cities }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="relative mx-auto w-full max-w-[520px]">
                <div
                    class="absolute -top-5 left-2 z-20 hidden rotate-[-6deg] items-center gap-2 rounded-2xl bg-cream px-3.5 py-2.5 shadow-xl shadow-ink/10 ring-1 ring-ink/8 sm:flex"
                >
                    <span
                        class="grid size-8 place-items-center rounded-full bg-turmeric/25"
                    >
                        <Star class="size-4 fill-turmeric text-turmeric" />
                    </span>
                    <div class="leading-tight">
                        <p class="text-[12px] font-semibold">4.9 rata-rata</p>
                        <p class="text-[10.5px] text-ink/50">dari pembeli nyata</p>
                    </div>
                </div>

                <div class="grid h-[440px] grid-cols-5 grid-rows-6 gap-3 sm:h-[520px]">
                    <Link
                        v-if="heroProducts[0]"
                        :href="productShow(heroProducts[0].slug)"
                        class="group relative col-span-3 row-span-4 overflow-hidden rounded-[26px] bg-sand"
                    >
                        <img
                            :src="heroProducts[0].image"
                            :alt="heroProducts[0].name"
                            class="size-full object-cover transition duration-700 group-hover:scale-105"
                        />
                        <span
                            class="absolute inset-x-3 bottom-3 flex items-center justify-between rounded-2xl bg-cream/92 px-3.5 py-2.5 backdrop-blur"
                        >
                            <span class="min-w-0">
                                <span
                                    class="block truncate text-[12.5px] font-semibold"
                                    >{{ heroProducts[0].name }}</span
                                >
                                <span class="block text-[10.5px] text-ink/50"
                                    >{{ heroProducts[0].seller.name }}</span
                                >
                            </span>
                            <ArrowUpRight class="size-4 shrink-0 text-forest" />
                        </span>
                    </Link>

                    <Link
                        v-if="heroProducts[1]"
                        :href="productShow(heroProducts[1].slug)"
                        class="group relative col-span-2 row-span-3 overflow-hidden rounded-[26px] bg-sand"
                    >
                        <img
                            :src="heroProducts[1].image"
                            :alt="heroProducts[1].name"
                            class="size-full object-cover transition duration-700 group-hover:scale-105"
                        />
                    </Link>

                    <Link
                        v-if="heroProducts[2]"
                        :href="productShow(heroProducts[2].slug)"
                        class="group relative col-span-2 row-span-3 overflow-hidden rounded-[26px] bg-sand"
                    >
                        <img
                            :src="heroProducts[2].image"
                            :alt="heroProducts[2].name"
                            class="size-full object-cover transition duration-700 group-hover:scale-105"
                        />
                        <span
                            class="absolute inset-0 flex items-end bg-gradient-to-t from-forest-dark/70 via-transparent p-3"
                        >
                            <span class="text-[11px] font-medium text-cream"
                                >Dari {{ heroProducts[2].seller.city }}</span
                            >
                        </span>
                    </Link>

                    <div
                        class="col-span-3 row-span-2 flex flex-col justify-between rounded-[26px] bg-forest p-5 text-cream"
                    >
                        <Quote class="size-6 text-turmeric/70" />
                        <p class="text-[12.5px] leading-relaxed text-cream/80">
                            “Fotonya jujur, ceritanya hangat. Barangnya datang
                            rapi dan wangi.”
                        </p>
                        <p class="text-[10.5px] tracking-wide text-cream/45 uppercase">
                            Pembeli dari Bandung
                        </p>
                    </div>
                </div>

                <div
                    class="absolute -right-3 bottom-16 z-20 hidden rotate-3 items-center gap-2 rounded-2xl bg-cream px-3.5 py-2.5 shadow-xl shadow-ink/10 ring-1 ring-ink/8 sm:flex"
                >
                    <span
                        class="grid size-8 place-items-center rounded-full bg-forest/10"
                    >
                        <BadgeCheck class="size-4 text-forest" />
                    </span>
                    <div class="leading-tight">
                        <p class="text-[12px] font-semibold">UMKM terverifikasi</p>
                        <p class="text-[10.5px] text-ink/50">dikurasi manual</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="border-y border-ink/8 bg-sand/40 py-3.5">
        <div class="overflow-hidden">
            <div class="flex w-max animate-marquee items-center gap-8 pr-8">
                <template v-for="loop in 2" :key="loop">
                    <span
                        v-for="item in marquee"
                        :key="`${loop}-${item}`"
                        class="inline-flex items-center gap-8 text-[11px] font-medium tracking-[0.18em] whitespace-nowrap text-ink/45 uppercase"
                    >
                        {{ item }}
                        <span class="size-1 rounded-full bg-terracotta/60" />
                    </span>
                </template>
            </div>
        </div>
    </div>

    <section class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p
                    class="mb-2.5 inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase"
                >
                    <span class="h-px w-6 bg-terracotta/60" />
                    Mulai dari sini
                </p>
                <h2
                    class="font-display text-[clamp(1.8rem,3.4vw,2.5rem)] leading-tight tracking-tight"
                >
                    Pilih rasa penasaranmu
                </h2>
            </div>
            <p class="max-w-sm text-sm leading-relaxed text-ink/50">
                Enam kategori, ratusan karya. Setiap produk punya pembuat yang
                bisa kamu kenal dan hubungi langsung.
            </p>
        </div>

        <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <Link
                v-for="category in categories"
                :key="category.id"
                :href="productsIndex({ query: { kategori: category.slug } })"
                class="group flex items-center gap-4 rounded-[20px] border border-ink/8 bg-white/55 p-4 transition duration-300 hover:-translate-y-0.5 hover:border-forest/25 hover:bg-white"
            >
                <span
                    class="grid size-11 shrink-0 place-items-center rounded-[14px] bg-sand text-forest transition group-hover:bg-forest group-hover:text-cream"
                >
                    <CategoryIcon :icon="category.icon" class="size-5" />
                </span>
                <span class="min-w-0 flex-1">
                    <span class="flex items-baseline justify-between gap-2">
                        <span class="text-[14.5px] font-semibold">{{
                            category.name
                        }}</span>
                        <span class="text-[11px] text-ink/40"
                            >{{ category.products_count ?? 0 }} produk</span
                        >
                    </span>
                    <span class="mt-0.5 block truncate text-[11.5px] text-ink/50">{{
                        category.tagline
                    }}</span>
                </span>
                <ArrowUpRight
                    class="size-4 shrink-0 text-ink/25 transition group-hover:text-forest"
                />
            </Link>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 pb-16 sm:px-8 lg:pb-24">
        <SectionHeading
            eyebrow="Pilihan kurator"
            title="Produk yang sedang dicari orang"
            description="Dikurasi dari UMKM terverifikasi — bahan jelas, cerita jelas, dan kualitas yang bisa dipertanggungjawabkan."
        >
            <template #action>
                <Link
                    :href="productsIndex()"
                    class="inline-flex h-11 items-center gap-2 rounded-full border border-ink/15 px-5 text-[13px] font-medium text-ink/70 transition hover:border-forest/40 hover:text-forest"
                >
                    Lihat semua produk
                    <ArrowRight class="size-4" />
                </Link>
            </template>
        </SectionHeading>

        <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <ProductCard
                v-for="product in featuredProducts"
                :key="product.id"
                :product="product"
            />
        </div>
    </section>

    <section class="border-y border-ink/8 bg-white/40">
        <div
            class="mx-auto grid max-w-7xl gap-12 px-5 py-16 sm:px-8 lg:grid-cols-[0.95fr_1.05fr] lg:py-20"
        >
            <div class="flex flex-col">
                <p
                    class="mb-2.5 inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase"
                >
                    <span class="h-px w-6 bg-terracotta/60" />
                    Jurnal komunitas
                </p>
                <h2
                    class="font-display text-[clamp(1.9rem,4vw,2.9rem)] leading-[1.05] tracking-tight text-balance"
                >
                    Ide yang tumbuh dari pengalaman nyata
                </h2>
                <p class="mt-3 max-w-md text-[14.5px] leading-relaxed text-ink/55">
                    Tips fotografi, hitungan harga, sampai cerita dapur yang
                    berubah jadi usaha. Ditulis oleh pelaku UMKM, untuk pelaku
                    UMKM.
                </p>

                <div
                    v-if="leadIdea"
                    class="mt-7 overflow-hidden rounded-[22px] border border-ink/8 bg-cream"
                >
                    <Link :href="ideaShow(leadIdea.slug)" class="group block">
                        <div class="relative aspect-[16/9] overflow-hidden">
                            <img
                                :src="leadIdea.cover"
                                :alt="leadIdea.title"
                                class="size-full object-cover transition duration-700 group-hover:scale-105"
                            />
                            <span
                                class="absolute top-3 left-3 rounded-full bg-cream/90 px-2.5 py-1 text-[10px] font-semibold tracking-[0.1em] text-forest uppercase backdrop-blur"
                                >{{ leadIdea.topic }}</span
                            >
                        </div>
                        <div class="p-5">
                            <h3
                                class="font-display text-[24px] leading-[1.12] tracking-tight"
                            >
                                {{ leadIdea.title }}
                            </h3>
                            <p class="mt-2 line-clamp-2 text-[13px] leading-relaxed text-ink/55">
                                {{ leadIdea.excerpt }}
                            </p>
                            <div
                                class="mt-4 flex items-center justify-between text-[11px] text-ink/45"
                            >
                                <span class="inline-flex items-center gap-1.5">
                                    <span
                                        class="grid size-6 place-items-center rounded-full bg-forest text-[9px] font-semibold text-cream"
                                        >{{ initials(leadIdea.author_name) }}</span
                                    >
                                    {{ leadIdea.author_name }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <Clock class="size-3.5" />
                                    {{ leadIdea.read_minutes }} menit baca
                                </span>
                            </div>
                        </div>
                    </Link>
                </div>

                <Link
                    :href="ideasIndex()"
                    class="mt-5 inline-flex items-center gap-1.5 text-[13px] font-medium text-forest transition hover:gap-2.5"
                >
                    Semua ide & cerita
                    <ArrowRight class="size-4" />
                </Link>
            </div>

            <div class="flex flex-col gap-7">
                <article
                    v-for="idea in restIdeas"
                    :key="idea.id"
                    class="group grid gap-4 border-b border-ink/10 pb-7 last:border-0 last:pb-0 sm:grid-cols-[150px_1fr]"
                >
                    <Link
                        :href="ideaShow(idea.slug)"
                        class="relative block aspect-[4/3] overflow-hidden rounded-[16px] bg-sand sm:aspect-square"
                    >
                        <img
                            :src="idea.cover"
                            :alt="idea.title"
                            loading="lazy"
                            class="size-full object-cover transition duration-700 group-hover:scale-105"
                        />
                    </Link>
                    <div class="flex flex-col justify-center">
                        <div class="flex items-center gap-2 text-[10.5px] text-ink/45">
                            <span class="font-medium tracking-[0.1em] text-terracotta uppercase">{{
                                idea.topic
                            }}</span>
                            <span class="size-1 rounded-full bg-ink/20" />
                            <span>{{ formatDate(idea.published_at) }}</span>
                        </div>
                        <h3 class="mt-2 font-display text-[21px] leading-tight tracking-tight">
                            <Link
                                :href="ideaShow(idea.slug)"
                                class="transition group-hover:text-forest"
                                >{{ idea.title }}</Link
                            >
                        </h3>
                        <p class="mt-1.5 line-clamp-2 text-[12.5px] leading-relaxed text-ink/50">
                            {{ idea.excerpt }}
                        </p>
                        <div class="mt-3 flex items-center gap-3 text-[11px] text-ink/40">
                            <span>{{ idea.author_name }}</span>
                            <span class="inline-flex items-center gap-1">
                                <Heart class="size-3" />
                                {{ formatNumber(idea.likes) }}
                            </span>
                        </div>
                    </div>
                </article>

                <Link
                    v-if="leadIdea"
                    :href="ideasCreate()"
                    class="group flex items-center gap-4 rounded-[20px] bg-sand/70 p-5 transition hover:bg-sand"
                >
                    <span
                        class="grid size-11 shrink-0 place-items-center rounded-full bg-cream text-forest"
                    >
                        <Quote class="size-5" />
                    </span>
                    <span class="flex-1">
                        <span class="block text-[13.5px] font-semibold"
                            >Punya cerita atau tips?</span
                        >
                        <span class="mt-0.5 block text-[11.5px] text-ink/55"
                            >Bagikan idemu, gratis dan terbuka untuk
                            siapa saja.</span
                        >
                    </span>
                    <ArrowRight
                        class="size-4 text-forest transition group-hover:translate-x-1"
                    />
                </Link>
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-forest text-cream">
        <div
            class="pointer-events-none absolute -right-32 -bottom-40 size-[420px] rounded-full bg-turmeric/10 blur-[80px]"
        />
        <div class="relative mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <p
                        class="mb-2.5 inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] text-turmeric uppercase"
                    >
                        <span class="h-px w-6 bg-turmeric/60" />
                        Kenali pembuatnya
                    </p>
                    <h2
                        class="font-display text-[clamp(1.9rem,4vw,2.9rem)] leading-[1.05] tracking-tight text-balance"
                    >
                        Di balik setiap produk, ada orang.
                    </h2>
                    <p class="mt-3 max-w-lg text-[14.5px] leading-relaxed text-cream/60">
                        Kunjungi profil UMKM, baca kisahnya, dan hubungi langsung
                        lewat WhatsApp. Tanpa perantara, tanpa potongan.
                    </p>
                </div>
                <Link
                    :href="sellersIndex()"
                    class="inline-flex h-11 shrink-0 items-center gap-2 rounded-full border border-cream/25 px-5 text-[13px] font-medium text-cream transition hover:border-cream/60"
                >
                    Buka direktori
                    <ArrowRight class="size-4" />
                </Link>
            </div>

            <div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <Link
                    v-for="seller in sellers"
                    :key="seller.id"
                    :href="sellerShow(seller.slug)"
                    class="group flex flex-col rounded-[20px] border border-cream/12 bg-cream/5 p-5 transition duration-300 hover:-translate-y-1 hover:border-cream/25 hover:bg-cream/10"
                >
                    <div class="flex items-start justify-between">
                        <span
                            class="grid size-12 place-items-center rounded-[14px] bg-cream font-display text-lg text-forest"
                        >
                            {{ initials(seller.name) }}
                        </span>
                        <ArrowUpRight
                            class="size-4 text-cream/30 transition group-hover:text-turmeric"
                        />
                    </div>
                    <p class="mt-4 flex items-center gap-1.5 text-[14.5px] font-semibold">
                        {{ seller.name }}
                        <BadgeCheck
                            v-if="seller.is_verified"
                            class="size-3.5 text-turmeric"
                        />
                    </p>
                    <p class="mt-1 text-[11px] tracking-wide text-cream/45 uppercase">
                        {{ seller.tagline }}
                    </p>
                    <div
                        class="mt-5 flex items-center justify-between border-t border-cream/10 pt-3.5 text-[11px] text-cream/50"
                    >
                        <span class="inline-flex items-center gap-1">
                            <MapPin class="size-3.5" />
                            {{ seller.city }}
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <Store class="size-3.5" />
                            {{ seller.products_count ?? 0 }}
                        </span>
                    </div>
                </Link>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
        <div
            class="relative overflow-hidden rounded-[30px] border border-ink/8 bg-sand/60 px-6 py-12 text-center sm:px-12 lg:py-16"
        >
            <div
                class="pointer-events-none absolute -top-20 left-1/2 size-72 -translate-x-1/2 rounded-full bg-turmeric/20 blur-3xl"
            />
            <div class="relative mx-auto max-w-2xl">
                <span
                    class="mx-auto grid size-12 place-items-center rounded-full bg-forest text-cream"
                >
                    <Users class="size-5" />
                </span>
                <h2
                    class="mt-5 font-display text-[clamp(2rem,4.4vw,3.1rem)] leading-[1.02] tracking-tight text-balance"
                >
                    Punya produk yang layak dikenal?
                </h2>
                <p class="mx-auto mt-3 max-w-lg text-[14.5px] leading-relaxed text-ink/55">
                    Bergabung gratis, tampilkan karyamu, dan temukan pembeli yang
                    menghargai proses di baliknya.
                </p>
                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    <Link
                        :href="ideasCreate()"
                        class="inline-flex h-12 items-center gap-2 rounded-full bg-forest px-6 text-sm font-medium text-cream transition hover:bg-forest-dark"
                    >
                        Mulai berbagi ide
                        <ArrowRight class="size-4" />
                    </Link>
                    <Link
                        :href="about()"
                        class="inline-flex h-12 items-center gap-2 rounded-full border border-ink/15 px-6 text-sm font-medium text-ink/70 transition hover:border-forest/40 hover:text-forest"
                    >
                        Kenali UMKM Kreatif
                    </Link>
                </div>
                <p class="mt-5 text-[11.5px] text-ink/40">
                    {{ formatNumber(stats.ideas) }} ide sudah dibagikan oleh
                    komunitas · {{ formatNumber(stats.sellers) }} UMKM dari
                    {{ stats.cities }} kota
                </p>
            </div>
        </div>
    </section>
</template>

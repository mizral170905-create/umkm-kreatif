<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpen,
    Clock,
    Heart,
    Leaf,
    Package,
    PenLine,
    Plus,
    ShoppingBag,
    Sparkles,
    Store,
} from '@lucide/vue';
import { computed } from 'vue';
import { dashboard, home } from '@/routes';
import { index as productsIndex, show as productShow } from '@/routes/products';
import { create as ideasCreate, index as ideasIndex, show as ideaShow } from '@/routes/ideas';
import { index as myProductsIndex } from '@/routes/my-products';
import { edit as mySellerEdit } from '@/routes/my-seller';
import { index as favoritesIndex } from '@/routes/favorites';
import { index as sellersIndex } from '@/routes/sellers';
import { formatDate, formatRupiah } from '@/lib/format';
import type { Auth } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});

type FavoriteItem = {
    id: number;
    name: string;
    slug: string;
    image: string;
    price: number;
};

type IdeaItem = {
    id: number;
    title: string;
    slug: string;
    cover: string;
    category: string;
    read_minutes: number;
    published_at: string | null;
};

const props = defineProps<{
    stats: {
        favorites: number;
        myProducts: number;
        publishedIdeas: number;
        totalIdeas: number;
    };
    mySeller: {
        name: string;
        slug: string;
        city: string;
        products_count: number;
    } | null;
    recentFavorites: FavoriteItem[];
    latestIdeas: IdeaItem[];
}>();

const page = usePage<{ auth: Auth }>();
const user = computed(() => page.props.auth.user);
const greetingName = computed(() => user.value?.name?.split(' ')[0] ?? 'Kawan');

const hour = new Date().getHours();
const greetingWord = hour < 11 ? 'Selamat pagi' : hour < 15 ? 'Selamat siang' : hour < 18 ? 'Selamat sore' : 'Selamat malam';

const statCards = computed(() => [
    {
        label: 'Produk disimpan',
        value: props.stats.favorites,
        note: 'favoritmu',
        icon: Heart,
        href: favoritesIndex().url,
        iconClass: 'bg-terracotta/12 text-terracotta',
        valueClass: 'text-terracotta',
    },
    {
        label: 'Produk toko',
        value: props.stats.myProducts,
        note: props.mySeller ? 'di tokomu' : 'buat toko dulu',
        icon: Package,
        href: myProductsIndex().url,
        iconClass: 'bg-forest/10 text-forest',
        valueClass: 'text-forest',
    },
    {
        label: 'Ide komunitas',
        value: props.stats.totalIdeas,
        note: 'cerita inspiratif',
        icon: BookOpen,
        href: ideasIndex().url,
        iconClass: 'bg-turmeric/15 text-amber-800',
        valueClass: 'text-amber-800',
    },
]);

const actions = [
    {
        title: 'Kelola toko',
        body: 'Atur profil UMKM dan tampilkan ceritamu.',
        href: mySellerEdit().url,
        icon: Store,
        accent: 'group-hover:bg-forest group-hover:text-cream',
    },
    {
        title: 'Produk saya',
        body: 'Tambah dan kelola produk jualanmu.',
        href: myProductsIndex().url,
        icon: ShoppingBag,
        accent: 'group-hover:bg-forest group-hover:text-cream',
    },
    {
        title: 'Tulis ide',
        body: 'Bagikan tips atau pengalaman usahamu.',
        href: ideasCreate().url,
        icon: PenLine,
        accent: 'group-hover:bg-terracotta group-hover:text-white',
    },
    {
        title: 'Jelajahi katalog',
        body: 'Temukan produk lokal pilihan komunitas.',
        href: productsIndex().url,
        icon: Sparkles,
        accent: 'group-hover:bg-turmeric group-hover:text-[#3a2a10]',
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-5 overflow-x-auto p-4 sm:gap-6">
        <!-- Hero -->
        <section class="relative overflow-hidden rounded-[30px] border border-ink/8 bg-[#fbf7f0]">
            <div class="pointer-events-none absolute -right-16 -top-16 size-72 rounded-full bg-turmeric/18 blur-3xl" />
            <div class="pointer-events-none absolute -bottom-10 left-1/3 size-56 rounded-full bg-forest/8 blur-3xl" />
            <div class="pointer-events-none absolute right-10 top-10 hidden opacity-[0.07] lg:block">
                <Leaf class="size-52 text-forest" />
            </div>

            <div class="relative grid gap-8 p-7 sm:p-9 lg:grid-cols-[1.15fr_0.85fr] lg:items-end">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-2 rounded-full border border-terracotta/15 bg-terracotta/5 px-3 py-1 text-[10px] font-semibold tracking-[0.18em] text-terracotta uppercase">
                        <span class="size-1.5 rounded-full bg-terracotta" />
                        Ruang pribadimu
                    </p>
                    <h1 class="mt-5 font-display text-[clamp(2rem,4.8vw,3.6rem)] leading-[1.02] tracking-tight text-[#1d2a22]">
                        {{ greetingWord }},
                        <span class="text-forest">{{ greetingName }}</span>.
                    </h1>
                    <p class="mt-4 max-w-xl text-[14px] leading-relaxed text-[#5a6258] sm:text-[15.5px]">
                        Senang melihatmu kembali. Kelola tokomu, simpan produk favorit, dan bagikan ide yang bisa menginspirasi pelaku UMKM lainnya.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <Link
                            :href="ideasCreate().url"
                            class="inline-flex h-11 items-center gap-2 rounded-full bg-forest px-6 text-[13.5px] font-medium text-cream shadow-[0_10px_24px_-14px_rgba(38,63,48,0.7)] transition hover:bg-forest-light"
                        >
                            <PenLine class="size-4" />
                            Tulis ide baru
                        </Link>
                        <Link
                            :href="home().url"
                            class="inline-flex h-11 items-center gap-2 rounded-full border border-ink/12 bg-white/70 px-6 text-[13.5px] font-medium text-ink/75 transition hover:border-forest/30 hover:text-forest"
                        >
                            Lihat beranda
                            <ArrowRight class="size-4" />
                        </Link>
                    </div>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-3">
                    <Link
                        v-for="stat in statCards"
                        :key="stat.label"
                        :href="stat.href"
                        class="group rounded-[22px] border border-ink/8 bg-white/75 p-4 backdrop-blur-sm transition hover:-translate-y-0.5 hover:border-forest/15 hover:shadow-[0_16px_36px_-24px_rgba(23,37,29,0.35)] sm:p-5"
                    >
                        <span class="inline-flex size-10 items-center justify-center rounded-xl" :class="stat.iconClass">
                            <component :is="stat.icon" class="size-[18px]" />
                        </span>
                        <p class="mt-4 font-display text-[2rem] leading-none tracking-tight" :class="stat.valueClass">
                            {{ stat.value }}
                        </p>
                        <p class="mt-2 text-[12px] font-medium leading-snug text-[#39423b]">{{ stat.label }}</p>
                        <p class="mt-0.5 text-[11px] text-[#7a847c]">{{ stat.note }}</p>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Toko saya + quick actions -->
        <div class="grid gap-5 xl:grid-cols-[0.9fr_1.1fr]">
            <!-- Seller card -->
            <section class="relative overflow-hidden rounded-[26px] border border-forest/12 bg-forest p-6 text-cream sm:p-7">
                <div class="pointer-events-none absolute -right-8 -top-8 size-40 rounded-full border border-white/10" />
                <div class="pointer-events-none absolute -right-2 -top-2 size-28 rounded-full border border-white/10" />
                <div class="pointer-events-none absolute bottom-0 right-6 opacity-10">
                    <Store class="size-32" />
                </div>

                <p class="inline-flex items-center gap-2 text-[10px] font-semibold tracking-[0.18em] text-cream/60 uppercase">
                    <Store class="size-3.5" />
                    Toko UMKM kamu
                </p>

                <div v-if="mySeller" class="relative mt-5">
                    <div class="flex items-start gap-4">
                        <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-white/12 font-display text-xl text-cream ring-1 ring-white/15">
                            {{ mySeller.name.split(' ').slice(0, 2).map((w: string) => w[0]).join('') }}
                        </div>
                        <div class="min-w-0">
                            <h2 class="font-display text-[1.7rem] leading-tight tracking-tight text-cream">
                                {{ mySeller.name }}
                            </h2>
                            <p class="mt-1 text-[13px] text-cream/65">{{ mySeller.city }} · {{ mySeller.products_count }} produk</p>
                        </div>
                    </div>
                    <p class="mt-5 max-w-sm text-[13px] leading-relaxed text-cream/70">
                        Tokomu sudah aktif. Terus lengkapi produk agar lebih mudah ditemukan pembeli.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <Link
                            :href="myProductsIndex().url"
                            class="inline-flex h-10 items-center gap-2 rounded-full bg-cream px-5 text-[12.5px] font-medium text-forest transition hover:bg-white"
                        >
                            <Package class="size-4" />
                            Kelola produk
                        </Link>
                        <Link
                            :href="mySellerEdit().url"
                            class="inline-flex h-10 items-center gap-2 rounded-full border border-white/20 px-5 text-[12.5px] font-medium text-cream/85 transition hover:bg-white/10"
                        >
                            Edit profil toko
                        </Link>
                    </div>
                </div>

                <div v-else class="relative mt-5">
                    <h2 class="font-display text-[1.9rem] leading-tight tracking-tight text-cream">
                        Punya usaha kreatif?
                    </h2>
                    <p class="mt-3 max-w-sm text-[13.5px] leading-relaxed text-cream/70">
                        Buat profil UMKM-mu, tampilkan produk, dan biarkan pembeli menemukan ceritamu.
                    </p>
                    <div class="mt-7">
                        <Link
                            :href="mySellerEdit().url"
                            class="inline-flex h-11 items-center gap-2 rounded-full bg-turmeric px-6 text-[13px] font-semibold text-[#2a2112] transition hover:bg-[#e4c06a]"
                        >
                            <Plus class="size-4" />
                            Buka toko sekarang
                        </Link>
                    </div>
                    <div class="mt-8 flex flex-wrap gap-x-5 gap-y-2 text-[11px] text-cream/55">
                        <span class="inline-flex items-center gap-1.5"><span class="size-1 rounded-full bg-turmeric" />Gratis</span>
                        <span class="inline-flex items-center gap-1.5"><span class="size-1 rounded-full bg-turmeric" />Mudah dikelola</span>
                        <span class="inline-flex items-center gap-1.5"><span class="size-1 rounded-full bg-turmeric" />Terhubung ke katalog</span>
                    </div>
                </div>
            </section>

            <!-- Quick actions -->
            <section class="rounded-[26px] border border-ink/8 bg-white/70 p-6 sm:p-7">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-semibold tracking-[0.18em] text-terracotta uppercase">Aksi cepat</p>
                        <h2 class="mt-2 font-display text-[1.7rem] leading-tight tracking-tight text-[#1f2a23]">Mau ngapain hari ini?</h2>
                    </div>
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <Link
                        v-for="action in actions"
                        :key="action.title"
                        :href="action.href"
                        class="group flex items-start gap-4 rounded-[20px] border border-ink/7 bg-cream/35 p-4 transition hover:-translate-y-0.5 hover:border-forest/18 hover:bg-white hover:shadow-[0_14px_30px_-24px_rgba(23,37,29,0.35)]"
                    >
                        <span
                            class="mt-0.5 inline-flex size-11 shrink-0 items-center justify-center rounded-2xl bg-white text-forest shadow-sm ring-1 ring-ink/6 transition duration-200"
                            :class="action.accent"
                        >
                            <component :is="action.icon" class="size-[18px]" />
                        </span>
                        <div class="min-w-0">
                            <p class="flex items-center gap-2 text-[14px] font-semibold text-[#1f2a23]">
                                {{ action.title }}
                                <ArrowRight class="size-3.5 text-ink/25 transition group-hover:translate-x-0.5 group-hover:text-forest" />
                            </p>
                            <p class="mt-1 text-[12.5px] leading-relaxed text-[#69726b]">{{ action.body }}</p>
                        </div>
                    </Link>
                </div>
            </section>
        </div>

        <!-- Favorites + Ideas -->
        <div class="grid gap-5 xl:grid-cols-[0.95fr_1.05fr]">
            <!-- Recent favorites -->
            <section class="rounded-[26px] border border-ink/8 bg-white/70 p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-semibold tracking-[0.18em] text-terracotta uppercase">Disimpan</p>
                        <h2 class="mt-2 font-display text-[1.6rem] leading-tight tracking-tight text-[#1f2a23]">Favorit terbarumu</h2>
                        <p class="mt-1.5 text-[13px] text-[#6a736c]">Produk yang kamu simpan untuk dilihat lagi.</p>
                    </div>
                    <Link :href="favoritesIndex().url" class="inline-flex shrink-0 items-center gap-1.5 text-[12.5px] font-medium text-forest hover:underline">
                        Lihat semua
                        <ArrowRight class="size-3.5" />
                    </Link>
                </div>

                <div v-if="recentFavorites.length" class="mt-5 space-y-3">
                    <Link
                        v-for="item in recentFavorites"
                        :key="item.id"
                        :href="productShow(item.slug).url"
                        class="group flex items-center gap-4 rounded-[18px] border border-ink/7 bg-cream/30 p-3 pr-4 transition hover:border-forest/18 hover:bg-white"
                    >
                        <img :src="item.image" :alt="item.name" class="size-[72px] shrink-0 rounded-[14px] object-cover ring-1 ring-ink/6" loading="lazy" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[14px] font-semibold text-[#1f2a23] group-hover:text-forest">{{ item.name }}</p>
                            <p class="mt-1 font-display text-[1.1rem] text-forest">{{ formatRupiah(item.price) }}</p>
                        </div>
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-terracotta/8 text-terracotta">
                            <Heart class="size-4 fill-current" />
                        </span>
                    </Link>
                </div>

                <div v-else class="mt-5 rounded-[20px] border border-dashed border-ink/12 bg-cream/35 px-6 py-10 text-center">
                    <span class="mx-auto inline-flex size-12 items-center justify-center rounded-2xl bg-terracotta/10 text-terracotta">
                        <Heart class="size-5" />
                    </span>
                    <p class="mt-4 text-[14px] font-medium text-[#2a332c]">Belum ada favorit</p>
                    <p class="mx-auto mt-1.5 max-w-xs text-[12.5px] leading-relaxed text-[#6f7871]">
                        Simpan produk yang kamu suka agar mudah ditemukan kembali.
                    </p>
                    <Link :href="productsIndex().url" class="mt-5 inline-flex items-center gap-2 rounded-full bg-forest px-5 py-2.5 text-[12.5px] font-medium text-cream hover:bg-forest-light">
                        Jelajahi produk
                        <ArrowRight class="size-3.5" />
                    </Link>
                </div>
            </section>

            <!-- Latest ideas -->
            <section class="rounded-[26px] border border-ink/8 bg-white/70 p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-semibold tracking-[0.18em] text-forest/70 uppercase">Inspirasi</p>
                        <h2 class="mt-2 font-display text-[1.6rem] leading-tight tracking-tight text-[#1f2a23]">Cerita dari komunitas</h2>
                        <p class="mt-1.5 text-[13px] text-[#6a736c]">Ide dan pengalaman segar dari pelaku UMKM.</p>
                    </div>
                    <Link :href="ideasIndex().url" class="inline-flex shrink-0 items-center gap-1.5 text-[12.5px] font-medium text-forest hover:underline">
                        Semua ide
                        <ArrowRight class="size-3.5" />
                    </Link>
                </div>

                <div class="mt-5 space-y-3">
                    <Link
                        v-for="idea in latestIdeas"
                        :key="idea.id"
                        :href="ideaShow(idea.slug).url"
                        class="group flex items-center gap-4 rounded-[18px] border border-ink/7 bg-cream/30 p-3 pr-4 transition hover:border-forest/18 hover:bg-white"
                    >
                        <img :src="idea.cover" :alt="idea.title" class="h-[72px] w-[88px] shrink-0 rounded-[14px] object-cover ring-1 ring-ink/6" loading="lazy" />
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] font-semibold tracking-[0.12em] text-terracotta uppercase">{{ idea.category }}</p>
                            <p class="mt-1 line-clamp-2 text-[13.5px] font-semibold leading-snug text-[#1f2a23] group-hover:text-forest">
                                {{ idea.title }}
                            </p>
                            <p class="mt-1.5 inline-flex items-center gap-2 text-[11px] text-[#7a847c]">
                                <span class="inline-flex items-center gap-1"><Clock class="size-3" />{{ idea.read_minutes }} mnt baca</span>
                                <span v-if="idea.published_at">{{ formatDate(idea.published_at) }}</span>
                            </p>
                        </div>
                    </Link>

                    <div v-if="!latestIdeas.length" class="rounded-[20px] border border-dashed border-ink/12 bg-cream/35 px-6 py-10 text-center text-[13px] text-ink/55">
                        Belum ada ide yang dipublikasikan.
                    </div>
                </div>

                <div class="mt-5 rounded-[18px] bg-forest/[0.04] px-4 py-4 ring-1 ring-forest/8">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 inline-flex size-9 shrink-0 items-center justify-center rounded-xl bg-turmeric/15 text-amber-800">
                                <PenLine class="size-4" />
                            </span>
                            <div>
                                <p class="text-[13px] font-semibold text-[#243028]">Punya cerita usaha?</p>
                                <p class="mt-0.5 text-[12px] text-[#6a736c]">Tulisanmu bisa jadi semangat untuk orang lain.</p>
                            </div>
                        </div>
                        <Link :href="ideasCreate().url" class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-[12px] font-medium text-forest ring-1 ring-forest/15 hover:bg-forest hover:text-cream">
                            Mulai menulis
                            <ArrowRight class="size-3.5" />
                        </Link>
                    </div>
                </div>
            </section>
        </div>

        <!-- Bottom note -->
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-[22px] border border-dashed border-ink/10 bg-cream/30 px-5 py-4">
            <p class="flex items-center gap-2 text-[12.5px] text-[#6a736c]">
                <Sparkles class="size-4 text-turmeric" />
                <span>Butuh inspirasi? Jelajahi <Link :href="sellersIndex().url" class="font-medium text-forest underline decoration-forest/25 underline-offset-4">direktori UMKM</Link> dan lihat cerita di balik produknya.</span>
            </p>
            <p class="text-[11px] text-[#8a928a]">Masuk sebagai <span class="font-medium text-[#556057]">{{ user?.email }}</span></p>
        </div>
    </div>
</template>

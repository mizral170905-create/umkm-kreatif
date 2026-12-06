<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Heart, Mail } from '@lucide/vue';
import { ref } from 'vue';
import BrandMark from '@/components/public/BrandMark.vue';
import InstagramIcon from '@/components/public/InstagramIcon.vue';
import { about, home } from '@/routes';
import { index as ideasIndex } from '@/routes/ideas';
import { index as productsIndex } from '@/routes/products';
import { index as sellersIndex } from '@/routes/sellers';

const email = ref('');
const subscribed = ref(false);

const categories = [
    { label: 'Kuliner', slug: 'kuliner' },
    { label: 'Fesyen', slug: 'fesyen' },
    { label: 'Kriya', slug: 'kriya' },
    { label: 'Kecantikan', slug: 'kecantikan' },
    { label: 'Rumah Tangga', slug: 'rumah-tangga' },
    { label: 'Aksesoris', slug: 'aksesoris' },
];

function subscribe(): void {
    if (!email.value.trim()) {
        return;
    }

    subscribed.value = true;
    email.value = '';
}
</script>

<template>
    <footer class="bg-forest-dark text-cream">
        <div class="mx-auto max-w-7xl px-5 pt-16 pb-8 sm:px-8">
            <div class="grid gap-12 lg:grid-cols-[1.4fr_1fr_1fr_1.4fr]">
                <div>
                    <Link :href="home()" class="flex items-center gap-3">
                        <BrandMark />
                        <span class="flex flex-col leading-none">
                            <span class="text-[17px] font-semibold tracking-tight"
                                >UMKM Kreatif</span
                            >
                            <span
                                class="mt-1 text-[10px] tracking-[0.18em] text-cream/45 uppercase"
                                >Karya lokal, cerita nyata</span
                            >
                        </span>
                    </Link>
                    <p
                        class="mt-5 max-w-xs text-sm leading-relaxed text-cream/60"
                    >
                        Tempat berbagi ide dan promosi produk kreatif UMKM.
                        Dibangun untuk membuat karya lokal lebih mudah ditemukan,
                        dicintai, dan dibeli.
                    </p>
                    <div class="mt-6 flex items-center gap-2.5">
                        <a
                            href="https://instagram.com"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="grid size-9 place-items-center rounded-full border border-cream/15 text-cream/70 transition hover:border-cream/40 hover:text-cream"
                            aria-label="Instagram UMKM Kreatif"
                        >
                            <InstagramIcon class="size-4" />
                        </a>
                        <a
                            href="mailto:halo@umkmkreatif.id"
                            class="grid size-9 place-items-center rounded-full border border-cream/15 text-cream/70 transition hover:border-cream/40 hover:text-cream"
                            aria-label="Email UMKM Kreatif"
                        >
                            <Mail class="size-4" />
                        </a>
                    </div>
                </div>

                <div>
                    <h3
                        class="text-[11px] font-semibold tracking-[0.18em] text-cream/40 uppercase"
                    >
                        Jelajahi
                    </h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li>
                            <Link
                                :href="productsIndex()"
                                class="text-cream/65 transition hover:text-cream"
                                >Katalog produk</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="ideasIndex()"
                                class="text-cream/65 transition hover:text-cream"
                                >Ide & cerita</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="sellersIndex()"
                                class="text-cream/65 transition hover:text-cream"
                                >Direktori UMKM</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="about()"
                                class="text-cream/65 transition hover:text-cream"
                                >Tentang kami</Link
                            >
                        </li>
                    </ul>
                </div>

                <div>
                    <h3
                        class="text-[11px] font-semibold tracking-[0.18em] text-cream/40 uppercase"
                    >
                        Kategori
                    </h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li v-for="category in categories" :key="category.slug">
                            <Link
                                :href="
                                    productsIndex({
                                        query: { kategori: category.slug },
                                    })
                                "
                                class="text-cream/65 transition hover:text-cream"
                                >{{ category.label }}</Link
                            >
                        </li>
                    </ul>
                </div>

                <div>
                    <h3
                        class="text-[11px] font-semibold tracking-[0.18em] text-cream/40 uppercase"
                    >
                        Surat dari dapur kami
                    </h3>
                    <p class="mt-4 text-sm leading-relaxed text-cream/60">
                        Satu email tiap dua pekan: cerita UMKM, tips praktis, dan
                        produk baru pilihan kurator.
                    </p>
                    <form class="mt-4" @submit.prevent="subscribe">
                        <div
                            class="flex items-center gap-2 rounded-full border border-cream/20 bg-cream/5 p-1.5 pl-4 focus-within:border-turmeric/60"
                        >
                            <input
                                v-model="email"
                                type="email"
                                required
                                placeholder="email@kamu.com"
                                class="min-w-0 flex-1 bg-transparent text-sm text-cream outline-none placeholder:text-cream/35"
                            />
                            <button
                                type="submit"
                                class="grid size-9 shrink-0 place-items-center rounded-full bg-turmeric text-forest-dark transition hover:bg-cream"
                                aria-label="Berlangganan"
                            >
                                <ArrowRight class="size-4" />
                            </button>
                        </div>
                        <p
                            v-if="subscribed"
                            class="mt-2.5 text-xs text-turmeric"
                        >
                            Terima kasih! Sampai jumpa di edisi berikutnya.
                        </p>
                        <p v-else class="mt-2.5 text-xs text-cream/35">
                            Tanpa spam. Bisa berhenti kapan saja.
                        </p>
                    </form>
                </div>
            </div>

            <div
                class="mt-14 flex flex-col gap-4 border-t border-cream/12 pt-6 text-xs text-cream/40 sm:flex-row sm:items-center sm:justify-between"
            >
                <p>© {{ new Date().getFullYear() }} UMKM Kreatif. Tumbuh bersama.</p>
                <p class="flex items-center gap-1.5">
                    Dibuat dengan
                    <Heart class="size-3.5 fill-terracotta text-terracotta" />
                    untuk pengrajin Indonesia
                </p>
                <div class="flex gap-5">
                    <a href="#" class="transition hover:text-cream"
                        >Kebijakan privasi</a
                    >
                    <a href="#" class="transition hover:text-cream">Syarat</a>
                </div>
            </div>
        </div>
    </footer>
</template>

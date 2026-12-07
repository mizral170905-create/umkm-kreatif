<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, BadgeCheck, Sparkles, Store } from '@lucide/vue';
import BrandMark from '@/components/public/BrandMark.vue';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();

const highlights = [
    'Tampilkan produk UMKM dengan cerita yang hangat',
    'Bagikan ide dan pengalaman ke komunitas',
    'Terhubung langsung dengan pembeli lewat WhatsApp',
];
</script>

<template>
    <div class="min-h-svh bg-cream text-ink">
        <div class="grid min-h-svh lg:grid-cols-[1.05fr_0.95fr]">
            <div
                class="relative hidden overflow-hidden bg-forest-dark px-10 py-10 text-cream lg:flex lg:flex-col"
            >
                <div
                    class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_15%_20%,rgba(233,180,76,0.28),transparent_34%),radial-gradient(circle_at_85%_15%,rgba(255,255,255,0.12),transparent_28%),linear-gradient(180deg,#163c2a_0%,#102c20_100%)]"
                />
                <div
                    class="pointer-events-none absolute -right-16 bottom-24 size-72 rounded-full border border-cream/10"
                />
                <div
                    class="pointer-events-none absolute -left-10 -bottom-10 size-56 rounded-full bg-turmeric/10 blur-2xl"
                />

                <Link :href="home()" class="relative z-10 flex items-center gap-3">
                    <BrandMark class="shadow-lg shadow-black/10" />
                    <span class="flex flex-col leading-none">
                        <span class="text-[18px] font-semibold tracking-tight">UMKM Kreatif</span>
                        <span class="mt-1 text-[10px] tracking-[0.2em] text-cream/55 uppercase"
                            >Karya lokal, cerita nyata</span
                        >
                    </span>
                </Link>

                <div class="relative z-10 my-auto max-w-xl py-16">
                    <p
                        class="inline-flex items-center gap-2 rounded-full border border-cream/15 bg-white/5 px-3.5 py-1.5 text-[10.5px] font-semibold tracking-[0.16em] text-turmeric uppercase"
                    >
                        <Sparkles class="size-3.5" />
                        Komunitas UMKM Indonesia
                    </p>
                    <h1
                        class="mt-6 font-display text-[clamp(2.8rem,5vw,4.6rem)] leading-[0.96] tracking-tight text-balance"
                    >
                        Tempat karya lokal
                        <span class="text-turmeric">tumbuh</span> dan ditemukan.
                    </h1>
                    <p class="mt-5 max-w-md text-[15px] leading-relaxed text-cream/68">
                        Masuk untuk berbagi ide, mengelola cerita usaha, dan
                        menjadi bagian dari ruang yang merayakan produk buatan
                        tangan Indonesia.
                    </p>

                    <div class="mt-10 space-y-3.5">
                        <div
                            v-for="item in highlights"
                            :key="item"
                            class="flex items-start gap-3 text-[13.5px] text-cream/78"
                        >
                            <span
                                class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-turmeric/15 text-turmeric"
                            >
                                <BadgeCheck class="size-3.5" />
                            </span>
                            <span class="leading-relaxed">{{ item }}</span>
                        </div>
                    </div>

                    <div class="mt-12 grid grid-cols-3 gap-4 border-t border-cream/10 pt-6">
                        <div>
                            <p class="font-display text-3xl leading-none text-turmeric">12+</p>
                            <p class="mt-1.5 text-[11px] tracking-wide text-cream/45 uppercase">Produk kurasi</p>
                        </div>
                        <div>
                            <p class="font-display text-3xl leading-none text-turmeric">10</p>
                            <p class="mt-1.5 text-[11px] tracking-wide text-cream/45 uppercase">UMKM terdaftar</p>
                        </div>
                        <div>
                            <p class="font-display text-3xl leading-none text-turmeric">9</p>
                            <p class="mt-1.5 text-[11px] tracking-wide text-cream/45 uppercase">Kota</p>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 flex items-center justify-between gap-4 text-[11px] text-cream/40">
                    <p class="flex items-center gap-2">
                        <Store class="size-3.5" />
                        Gratis untuk pelaku UMKM
                    </p>
                    <Link :href="home()" class="inline-flex items-center gap-1.5 transition hover:text-cream/75">
                        Lihat beranda
                        <ArrowRight class="size-3.5" />
                    </Link>
                </div>
            </div>

            <div class="flex min-h-svh flex-col px-5 py-6 sm:px-8 lg:px-12 lg:py-10">
                <div class="flex items-center justify-between gap-4">
                    <Link :href="home()" class="flex items-center gap-3 lg:hidden">
                        <BrandMark />
                        <span class="flex flex-col leading-none">
                            <span class="text-[17px] font-semibold tracking-tight">UMKM Kreatif</span>
                            <span class="mt-1 text-[10px] tracking-[0.18em] text-ink/45 uppercase"
                                >Karya lokal, cerita nyata</span
                            >
                        </span>
                    </Link>
                    <Link
                        :href="home()"
                        class="ml-auto hidden items-center gap-1.5 text-[12px] font-medium text-ink/45 transition hover:text-forest lg:inline-flex"
                    >
                        Kembali ke beranda
                        <ArrowRight class="size-3.5" />
                    </Link>
                </div>

                <div class="mx-auto my-auto flex w-full max-w-md flex-col py-10 lg:py-12">
                    <div class="mb-8">
                        <p
                            class="inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.16em] text-terracotta uppercase"
                        >
                            <span class="h-px w-5 bg-terracotta/60" />
                            Akun UMKM Kreatif
                        </p>
                        <h2
                            class="mt-4 font-display text-[clamp(2rem,4vw,2.9rem)] leading-[1.02] tracking-tight text-balance"
                        >
                            {{ title }}
                        </h2>
                        <p class="mt-3 max-w-sm text-[14px] leading-relaxed text-ink/55">
                            {{ description }}
                        </p>
                    </div>

                    <div
                        class="rounded-[28px] border border-ink/8 bg-white/75 p-6 shadow-[0_24px_60px_-40px_rgba(23,37,29,0.35)] backdrop-blur sm:p-7"
                    >
                        <slot />
                    </div>

                    <p class="mt-6 text-center text-[11px] leading-relaxed text-ink/38">
                        Dengan masuk, kamu ikut merawat ruang yang ramah untuk
                        pengrajin dan pembeli lokal.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
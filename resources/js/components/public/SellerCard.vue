<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight, BadgeCheck, MapPin } from '@lucide/vue';
import { formatNumber, initials } from '@/lib/format';
import { show as sellerShow } from '@/routes/sellers';
import type { Seller } from '@/types';

defineProps<{ seller: Seller }>();
</script>

<template>
    <Link
        :href="sellerShow(seller.slug)"
        class="group relative flex flex-col overflow-hidden rounded-[22px] border border-ink/8 bg-white/60 p-6 transition duration-500 hover:-translate-y-1 hover:border-forest/20 hover:bg-white hover:shadow-[0_28px_60px_-40px_rgba(23,37,29,0.5)]"
    >
        <div class="flex items-start justify-between">
            <span
                class="grid size-14 place-items-center rounded-2xl bg-forest font-display text-xl text-cream"
            >
                {{ initials(seller.name) }}
            </span>
            <ArrowUpRight
                class="size-4 text-ink/25 transition group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-forest"
            />
        </div>

        <h3 class="mt-5 flex items-center gap-1.5 text-[17px] font-semibold">
            {{ seller.name }}
            <BadgeCheck
                v-if="seller.is_verified"
                class="size-4 fill-forest/10 text-forest"
            />
        </h3>
        <p class="mt-1 text-[11px] tracking-[0.08em] text-ink/45 uppercase">
            {{ seller.tagline }}
        </p>
        <p class="mt-3 line-clamp-2 text-[13px] leading-relaxed text-ink/55">
            {{ seller.story }}
        </p>

        <div
            class="mt-5 flex items-center justify-between border-t border-ink/8 pt-4 text-[11.5px] text-ink/50"
        >
            <span class="inline-flex items-center gap-1.5">
                <MapPin class="size-3.5" />
                {{ seller.city }}
            </span>
            <span class="inline-flex items-center gap-3">
                <span
                    >{{ seller.products_count ?? 0 }} produk</span
                >
                <span
                    >{{ formatNumber(seller.followers) }} pengikut</span
                >
            </span>
        </div>
    </Link>
</template>

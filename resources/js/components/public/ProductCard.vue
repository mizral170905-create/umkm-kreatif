<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { Heart, MapPin, Star } from '@lucide/vue';
import { computed, ref } from 'vue';
import { cn } from '@/lib/utils';
import { formatNumber, formatRupiah } from '@/lib/format';
import { favorite, show as productShow } from '@/routes/products';
import type { Auth, Product } from '@/types';

const props = defineProps<{ product: Product }>();

const discount = computed(() => {
    if (!props.product.compare_price) {
        return null;
    }

    return Math.round(
        (1 - props.product.price / props.product.compare_price) * 100,
    );
});

const page = usePage<{ auth: Auth }>();
const user = computed(() => page.props.auth.user);
const favorited = ref(false);
const loading = ref(false);

function toggleFavorite(): void {
    if (!user.value) {
        return;
    }

    loading.value = true;
    router.post(
        favorite.url({ product: props.product.id }),
        {},
        {
            preserveScroll: true,
            onSuccess: () => {
                favorited.value = !favorited.value;
            },
            onFinish: () => {
                loading.value = false;
            },
        },
    );
}
</script>

<template>
    <article
        class="group relative flex flex-col overflow-hidden rounded-[22px] border border-ink/8 bg-white/70 transition duration-500 hover:-translate-y-1 hover:border-forest/20 hover:shadow-[0_28px_60px_-40px_rgba(23,37,29,0.55)]"
    >
        <Link
            :href="productShow(product.slug)"
            class="relative block aspect-[4/5] overflow-hidden bg-sand"
        >
            <img
                :src="product.image"
                :alt="product.name"
                loading="lazy"
                class="size-full object-cover transition duration-700 group-hover:scale-[1.04]"
            />
            <div
                class="absolute inset-x-0 top-0 flex items-start justify-between p-3.5"
            >
                <span
                    v-if="product.badge"
                    class="rounded-full bg-cream/90 px-2.5 py-1 text-[10px] font-semibold tracking-[0.1em] text-forest uppercase backdrop-blur"
                >
                    {{ product.badge }}
                </span>
                <span
                    v-else
                    class="rounded-full bg-cream/80 px-2.5 py-1 text-[10px] font-medium tracking-[0.1em] text-ink/60 uppercase backdrop-blur"
                >
                    {{ product.category.name }}
                </span>
                <span
                    v-if="discount"
                    class="rounded-full bg-terracotta px-2 py-1 text-[10px] font-semibold text-cream"
                >
                    -{{ discount }}%
                </span>
            </div>
        </Link>

        <button
            v-if="user"
            type="button"
            class="absolute top-3 right-3 grid size-9 place-items-center rounded-full bg-cream/85 backdrop-blur transition hover:bg-cream"
            :class="cn(
                'text-terracotta',
                favorited && 'bg-terracotta text-cream',
            )"
            :aria-label="favorited ? 'Hapus dari favorit' : 'Simpan ke favorit'"
            :disabled="loading"
            @click="toggleFavorite"
        >
            <Heart class="size-4" :fill="favorited ? 'currentColor' : 'none'" />
        </button>

        <div class="flex flex-1 flex-col p-4.5">
            <p
                class="text-[11px] font-medium tracking-[0.08em] text-ink/45 uppercase"
            >
                {{ product.seller.name }}
            </p>
            <h3 class="mt-1.5 text-[15px] leading-snug font-semibold">
                <Link
                    :href="productShow(product.slug)"
                    class="transition hover:text-forest"
                >
                    {{ product.name }}
                </Link>
            </h3>

            <div class="mt-2 flex items-center gap-3 text-xs text-ink/50">
                <span class="inline-flex items-center gap-1">
                    <Star class="size-3.5 fill-turmeric text-turmeric" />
                    <span class="font-medium text-ink/70">{{
                        product.rating
                    }}</span>
                    <span>({{ product.reviews_count }})</span>
                </span>
                <span class="inline-flex items-center gap-1">
                    <MapPin class="size-3.5" />
                    {{ product.seller.city }}
                </span>
            </div>

            <div class="mt-auto flex items-end justify-between pt-4">
                <div>
                    <p class="text-[15px] font-semibold text-forest">
                        {{ formatRupiah(product.price) }}
                        <span class="text-[11px] font-normal text-ink/40"
                            >/ {{ product.unit }}</span
                        >
                    </p>
                    <p
                        v-if="product.compare_price"
                        class="text-[11px] text-ink/35 line-through"
                    >
                        {{ formatRupiah(product.compare_price) }}
                    </p>
                </div>
                <p class="text-[11px] text-ink/40">
                    {{ formatNumber(product.sold_count) }} terjual
                </p>
            </div>
        </div>
    </article>
</template>

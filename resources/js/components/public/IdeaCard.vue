<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight, Clock, Heart } from '@lucide/vue';
import { formatDate, formatNumber } from '@/lib/format';
import { show as ideaShow } from '@/routes/ideas';
import type { Idea } from '@/types';

defineProps<{ idea: Idea }>();
</script>

<template>
    <article class="group relative flex flex-col">
        <Link
            :href="ideaShow(idea.slug)"
            class="relative block aspect-[16/10] overflow-hidden rounded-[20px] bg-sand"
        >
            <img
                :src="idea.cover"
                :alt="idea.title"
                loading="lazy"
                class="size-full object-cover transition duration-700 group-hover:scale-[1.04]"
            />
            <span
                class="absolute top-3.5 left-3.5 rounded-full bg-cream/90 px-2.5 py-1 text-[10px] font-semibold tracking-[0.1em] text-forest uppercase backdrop-blur"
            >
                {{ idea.topic }}
            </span>
        </Link>

        <div class="flex flex-1 flex-col pt-4">
            <div
                class="flex items-center gap-3 text-[11px] text-ink/45"
            >
                <span>{{ idea.author_name }}</span>
                <span class="size-1 rounded-full bg-ink/25" />
                <span class="inline-flex items-center gap-1">
                    <Clock class="size-3" />
                    {{ idea.read_minutes }} menit
                </span>
            </div>

            <h3
                class="mt-2 font-display text-[22px] leading-[1.15] tracking-tight text-balance"
            >
                <Link
                    :href="ideaShow(idea.slug)"
                    class="transition group-hover:text-forest"
                >
                    {{ idea.title }}
                </Link>
            </h3>

            <p class="mt-2 line-clamp-2 text-[13.5px] leading-relaxed text-ink/55">
                {{ idea.excerpt }}
            </p>

            <div
                class="mt-4 flex items-center justify-between border-t border-ink/8 pt-3 text-[11px] text-ink/45"
            >
                <span class="inline-flex items-center gap-3">
                    <span class="inline-flex items-center gap-1">
                        <Heart class="size-3.5" />
                        {{ formatNumber(idea.likes) }}
                    </span>
                    <span>{{ formatDate(idea.published_at) }}</span>
                </span>
                <ArrowUpRight
                    class="size-4 text-ink/30 transition group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-forest"
                />
            </div>
        </div>
    </article>
</template>

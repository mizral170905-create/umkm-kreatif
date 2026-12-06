<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { PaginatorLink } from '@/types';

defineProps<{ links: PaginatorLink[] }>();

const isArrow = (label: string): boolean =>
    label.includes('Previous') || label.includes('Next');
</script>

<template>
    <nav
        v-if="links.length > 3"
        class="flex flex-wrap items-center justify-center gap-1.5"
        aria-label="Navigasi halaman"
    >
        <template v-for="(link, index) in links" :key="index">
            <Link
                v-if="link.url"
                :href="link.url"
                preserve-scroll
                class="grid h-9 min-w-9 place-items-center rounded-full border px-3 text-[12.5px] font-medium transition"
                :class="
                    link.active
                        ? 'border-forest bg-forest text-cream'
                        : 'border-ink/12 bg-white/60 text-ink/65 hover:border-forest/30 hover:text-forest'
                "
                :aria-current="link.active ? 'page' : undefined"
            >
                <span
                    v-if="isArrow(link.label)"
                    class="text-[11px] tracking-wide uppercase"
                    >{{ link.label.includes('Previous') ? 'Sebelumnya' : 'Berikutnya' }}</span
                >
                <span v-else>{{ link.label }}</span>
            </Link>
            <span
                v-else
                class="grid h-9 min-w-9 place-items-center rounded-full px-3 text-[12.5px] text-ink/25"
            >
                {{ isArrow(link.label) ? '…' : link.label }}
            </span>
        </template>
    </nav>
</template>

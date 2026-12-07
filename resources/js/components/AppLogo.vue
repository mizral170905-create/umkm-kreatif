<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';

const name = usePage().props.name as string | undefined;
</script>

<template>
    <div
        class="flex aspect-square size-9 items-center justify-center rounded-xl bg-forest text-cream shadow-[0_8px_18px_-10px_rgba(38,63,48,0.8)] ring-1 ring-white/10"
    >
        <AppLogoIcon class="size-6 text-cream" />
    </div>
    <div class="ml-1 grid min-w-0 flex-1 text-left">
        <span class="truncate font-display text-[15px] leading-tight tracking-tight text-sidebar-foreground">
            {{ name || 'UMKM Kreatif' }}
        </span>
        <span class="truncate text-[10px] font-medium tracking-[0.14em] text-sidebar-foreground/45 uppercase">
            Ruang kreator lokal
        </span>
    </div>
</template>

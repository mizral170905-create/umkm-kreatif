<script setup lang="ts">
import { SearchX } from '@lucide/vue';

defineProps<{
    title: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="flex flex-col items-center justify-center rounded-[24px] border border-dashed border-ink/15 bg-white/40 px-6 py-16 text-center"
    >
        <span class="grid size-12 place-items-center rounded-full bg-sand">
            <SearchX class="size-5 text-forest/60" />
        </span>
        <h3 class="mt-4 font-display text-2xl tracking-tight">{{ title }}</h3>
        <p v-if="description" class="mt-2 max-w-md text-sm text-ink/55">
            {{ description }}
        </p>
        <div class="mt-5">
            <slot />
        </div>
    </div>
</template>

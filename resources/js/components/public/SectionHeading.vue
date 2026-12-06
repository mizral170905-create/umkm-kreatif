<script setup lang="ts">
defineProps<{
    eyebrow?: string;
    title: string;
    description?: string;
    align?: 'left' | 'center';
}>();
</script>

<template>
    <div
        class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between"
        :class="align === 'center' ? 'items-center text-center' : ''"
    >
        <div :class="align === 'center' ? 'mx-auto max-w-2xl' : 'max-w-2xl'">
            <p
                v-if="eyebrow"
                class="mb-2.5 inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase"
            >
                <span class="h-px w-6 bg-terracotta/60" />
                {{ eyebrow }}
            </p>
            <h2
                class="font-display text-[clamp(1.9rem,4vw,2.9rem)] leading-[1.05] tracking-tight text-balance"
            >
                {{ title }}
            </h2>
            <p
                v-if="description"
                class="mt-3 max-w-xl text-[14.5px] leading-relaxed text-ink/55"
                :class="align === 'center' ? 'mx-auto' : ''"
            >
                {{ description }}
            </p>
        </div>
        <slot name="action" />
    </div>
</template>

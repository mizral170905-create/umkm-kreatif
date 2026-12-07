<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 32 32"
        fill="none"
        :class="className"
        v-bind="$attrs"
    >
        <path
            d="M16 3.5c-4.8 0-8.8 2.4-11 6.2C3.2 12.9 3 16.5 4.2 20c1.4 4 4.6 6.8 8.8 7.8 1 .2 2 .3 3 .3 6.9 0 12.5-5.6 12.5-12.5 0-2.2-.6-4.3-1.6-6.1C24.8 5.9 20.7 3.5 16 3.5Z"
            fill="currentColor"
            fill-opacity=".14"
        />
        <path
            d="M21.8 9.2c-2.7-.4-5.6.5-7.8 2.7-2.2 2.2-3.1 5.1-2.7 7.8 2.7.4 5.6-.5 7.8-2.7 2.2-2.2 3.1-5.1 2.7-7.8Z"
            fill="currentColor"
        />
        <path
            d="M10.5 13.2c2 .1 4 .9 5.6 2.5 1.6 1.6 2.4 3.6 2.5 5.6-2-.1-4-.9-5.6-2.5-1.6-1.6-2.4-3.6-2.5-5.6Z"
            fill="currentColor"
            fill-opacity=".55"
        />
        <path
            d="M11 22.5c2.2-2.8 5.2-4.8 8.8-5.8"
            stroke="currentColor"
            stroke-width="1.4"
            stroke-linecap="round"
        />
    </svg>
</template>

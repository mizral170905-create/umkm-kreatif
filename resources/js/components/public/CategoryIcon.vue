<script setup lang="ts">
import {
    Flower2,
    Gem,
    Home,
    Palette,
    Shirt,
    Sparkles,
    Utensils,
} from '@lucide/vue';
import type { Component } from 'vue';

const props = defineProps<{ icon: string }>();

const icons: Record<string, Component> = {
    utensils: Utensils,
    shirt: Shirt,
    palette: Palette,
    sparkles: Sparkles,
    home: Home,
    gem: Gem,
    flower: Flower2,
};

const resolved = icons[props.icon] ?? Sparkles;
</script>

<template>
    <component :is="resolved" />
</template>

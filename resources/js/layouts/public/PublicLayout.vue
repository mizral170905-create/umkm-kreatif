<script setup lang="ts">
import PublicFooter from '@/components/public/PublicFooter.vue';
import PublicHeader from '@/components/public/PublicHeader.vue';
import { Toaster } from '@/components/ui/sonner';
</script>

<template>
    <div class="public-shell flex min-h-screen flex-col">
        <PublicHeader />
        <main class="flex-1">
            <slot />
        </main>
        <PublicFooter />
        <Toaster />
    </div>
</template>

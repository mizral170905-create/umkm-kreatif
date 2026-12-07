<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Compass, Sparkles } from '@lucide/vue';
import { computed } from 'vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { home } from '@/routes';
import type { BreadcrumbItem } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const page = usePage<{ auth: { user: { name: string } | null } }>();
const firstName = computed(() => page.props.auth?.user?.name?.split(' ')[0] ?? 'Kawan');
</script>

<template>
    <header
        class="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-3 border-b border-[#e7dfd1]/80 bg-[#fbf7f1]/85 px-4 backdrop-blur-md transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-13 md:px-5"
    >
        <div class="flex min-w-0 flex-1 items-center gap-2">
            <SidebarTrigger
                class="-ml-1 size-8 rounded-lg text-ink/60 hover:bg-forest/6 hover:text-forest"
            />
            <div class="hidden h-5 w-px bg-ink/10 sm:block" />
            <template v-if="breadcrumbs && breadcrumbs.length > 0">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </template>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <p class="hidden items-center gap-1.5 text-[12px] text-ink/50 lg:inline-flex">
                <Sparkles class="size-3.5 text-turmeric" />
                Halo, <span class="font-medium text-ink/75">{{ firstName }}</span>
            </p>
            <Link
                :href="home()"
                class="inline-flex h-9 items-center gap-2 rounded-full border border-forest/15 bg-white/70 px-3.5 text-[12px] font-medium text-forest transition hover:bg-forest hover:text-cream"
            >
                <Compass class="size-3.5" />
                <span class="hidden sm:inline">Lihat situs</span>
            </Link>
        </div>
    </header>
</template>

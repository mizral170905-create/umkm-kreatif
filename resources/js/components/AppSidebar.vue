<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { BookOpen, Compass, Heart, LayoutGrid, Package, Sparkles, Store } from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarGroup,
    SidebarGroupContent,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarSeparator,
} from '@/components/ui/sidebar';
import { dashboard, home } from '@/routes';
import { index as productsIndex } from '@/routes/products';
import { index as ideasIndex } from '@/routes/ideas';
import { index as favoritesIndex } from '@/routes/favorites';
import { index as myProductsIndex } from '@/routes/my-products';
import { edit as mySellerEdit } from '@/routes/my-seller';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    { title: 'Dashboard', href: dashboard(), icon: LayoutGrid },
    { title: 'Toko saya', href: mySellerEdit().url, icon: Store },
    { title: 'Produk saya', href: myProductsIndex().url, icon: Package },
    { title: 'Favorit', href: favoritesIndex().url, icon: Heart },
];

const exploreNavItems: NavItem[] = [
    { title: 'Lihat situs', href: home(), icon: Compass },
    { title: 'Katalog produk', href: productsIndex(), icon: Store },
    { title: 'Jurnal ide', href: ideasIndex(), icon: BookOpen },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset" class="border-r-0">
        <SidebarHeader class="gap-3 px-3 pt-4 pb-2">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton
                        size="lg"
                        as-child
                        class="h-auto rounded-2xl px-2 py-2 hover:bg-sidebar-accent/70"
                    >
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>

            <div
                class="mx-1 rounded-2xl border border-forest/10 bg-[linear-gradient(135deg,rgba(47,79,62,0.10),rgba(225,184,92,0.14))] px-3 py-3 group-data-[collapsible=icon]:hidden"
            >
                <p class="flex items-center gap-2 text-[10px] font-semibold tracking-[0.18em] text-forest/70 uppercase">
                    <Sparkles class="size-3.5 text-turmeric" />
                    Ruang UMKM
                </p>
                <p class="mt-2 text-[12px] leading-relaxed text-sidebar-foreground/65">
                    Kelola tokomu dan temukan inspirasi dari komunitas kreatif.
                </p>
            </div>
        </SidebarHeader>

        <SidebarContent class="gap-1 px-1">
            <NavMain :items="mainNavItems" label="Ruang saya" />
            <SidebarSeparator class="mx-3 my-2 bg-sidebar-border/70" />
            <NavMain :items="exploreNavItems" label="Jelajahi" />
        </SidebarContent>

        <SidebarFooter class="gap-3 px-3 pb-4">
            <SidebarGroup class="p-0 group-data-[collapsible=icon]:hidden">
                <SidebarGroupContent>
                    <div class="rounded-2xl border border-dashed border-sidebar-border bg-white/45 px-3 py-3">
                        <p class="font-display text-[15px] leading-tight text-sidebar-foreground">#DukungLokal</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-sidebar-foreground/55">
                            Setiap karya punya cerita. Bantu UMKM tumbuh.
                        </p>
                    </div>
                </SidebarGroupContent>
            </SidebarGroup>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>

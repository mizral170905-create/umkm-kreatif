<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    LogOut,
    Menu,
    Plus,
    Search,
    Settings,
    X,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import BrandMark from '@/components/public/BrandMark.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { initials } from '@/lib/format';
import { about, dashboard, home, login, logout, register } from '@/routes';
import {
    create as ideasCreate,
    index as ideasIndex,
} from '@/routes/ideas';
import { index as productsIndex } from '@/routes/products';
import { index as sellersIndex } from '@/routes/sellers';
import type { Auth } from '@/types';

const page = usePage<{ auth: Auth }>();
const user = computed(() => page.props.auth.user);
const mobileOpen = ref(false);
const { isCurrentOrParentUrl } = useCurrentUrl();

const navigation = [
    { label: 'Produk', href: productsIndex(), match: productsIndex() },
    { label: 'Ide & Cerita', href: ideasIndex(), match: ideasIndex() },
    { label: 'Direktori UMKM', href: sellersIndex(), match: sellersIndex() },
    { label: 'Tentang', href: about(), match: about() },
];

function isActive(match: ReturnType<typeof productsIndex>): boolean {
    return isCurrentOrParentUrl(match);
}
</script>

<template>
    <div class="bg-forest-dark text-cream">
        <div
            class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-2 text-[11px] tracking-[0.14em] uppercase sm:px-8"
        >
            <p class="flex items-center gap-2">
                <span class="size-1.5 rounded-full bg-turmeric" />
                Ruang gratis untuk UMKM kreatif Indonesia
            </p>
            <Link
                :href="sellersIndex()"
                class="hidden items-center gap-1.5 text-cream/70 transition hover:text-cream sm:flex"
            >
                Kenali pembuatnya
                <span aria-hidden="true">→</span>
            </Link>
        </div>
    </div>

    <header
        class="sticky top-0 z-50 border-b border-ink/10 bg-cream/92 backdrop-blur-md"
    >
        <div
            class="mx-auto flex h-[76px] max-w-7xl items-center justify-between gap-6 px-5 sm:px-8"
        >
            <Link :href="home()" class="group flex items-center gap-3">
                <BrandMark
                    class="transition duration-300 group-hover:-rotate-6"
                />
                <span class="flex flex-col leading-none">
                    <span class="text-[17px] font-semibold tracking-tight"
                        >UMKM Kreatif</span
                    >
                    <span
                        class="mt-1 text-[10px] tracking-[0.18em] text-ink/50 uppercase"
                        >Karya lokal, cerita nyata</span
                    >
                </span>
            </Link>

            <nav class="hidden items-center gap-7 lg:flex">
                <Link
                    v-for="item in navigation"
                    :key="item.label"
                    :href="item.href"
                    class="relative py-2 text-[13.5px] font-medium transition"
                    :class="
                        isActive(item.match)
                            ? 'text-forest'
                            : 'text-ink/70 hover:text-forest'
                    "
                >
                    {{ item.label }}
                    <span
                        v-if="isActive(item.match)"
                        class="absolute -bottom-0.5 left-0 h-px w-full bg-forest"
                    />
                </Link>
            </nav>

            <div class="flex items-center gap-2.5">
                <Link
                    :href="productsIndex()"
                    class="hidden size-10 place-items-center rounded-full border border-ink/12 text-ink/70 transition hover:border-forest/30 hover:text-forest sm:grid"
                    aria-label="Cari produk"
                >
                    <Search class="size-[17px]" />
                </Link>

                <template v-if="user">
                    <Link
                        :href="ideasCreate()"
                        class="hidden h-10 items-center gap-2 rounded-full bg-forest px-4 text-[13px] font-medium text-cream transition hover:bg-forest-dark sm:inline-flex"
                    >
                        <Plus class="size-4" />
                        Bagikan Ide
                    </Link>
                    <details class="group relative hidden sm:block">
                        <summary
                            class="grid size-10 cursor-pointer list-none place-items-center rounded-full bg-sand text-[13px] font-semibold text-forest ring-1 ring-ink/10 transition hover:ring-forest/30 [&::-webkit-details-marker]:hidden"
                            :aria-label="`Akun ${user.name}`"
                        >
                            {{ initials(user.name) }}
                        </summary>
                        <div
                            class="absolute right-0 z-50 mt-2 w-56 overflow-hidden rounded-2xl border border-ink/10 bg-white p-1.5 shadow-xl shadow-ink/10"
                        >
                            <div class="px-3 py-2.5">
                                <p class="truncate text-sm font-semibold">
                                    {{ user.name }}
                                </p>
                                <p
                                    class="truncate text-xs text-muted-foreground"
                                >
                                    {{ user.email }}
                                </p>
                            </div>
                            <div class="my-1 h-px bg-ink/8" />
                            <Link
                                :href="dashboard()"
                                class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-ink/75 transition hover:bg-sand hover:text-forest"
                            >
                                <LayoutDashboard class="size-4" />
                                Dashboard
                            </Link>
                            <Link
                                href="/settings/profile"
                                class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-ink/75 transition hover:bg-sand hover:text-forest"
                            >
                                <Settings class="size-4" />
                                Pengaturan akun
                            </Link>
                            <Link
                                :href="logout()"
                                method="post"
                                as="button"
                                class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-sm text-ink/75 transition hover:bg-sand hover:text-terracotta"
                            >
                                <LogOut class="size-4" />
                                Keluar
                            </Link>
                        </div>
                    </details>
                </template>
                <template v-else>
                    <Link
                        :href="login()"
                        class="hidden px-3 py-2 text-[13.5px] font-medium text-ink/70 transition hover:text-forest sm:block"
                    >
                        Masuk
                    </Link>
                    <Link
                        :href="register()"
                        class="hidden h-10 items-center rounded-full bg-forest px-5 text-[13px] font-medium text-cream transition hover:bg-forest-dark sm:inline-flex"
                    >
                        Gabung gratis
                    </Link>
                </template>

                <button
                    type="button"
                    class="grid size-10 place-items-center rounded-full border border-ink/12 text-ink/70 lg:hidden"
                    :aria-label="mobileOpen ? 'Tutup menu' : 'Buka menu'"
                    @click="mobileOpen = !mobileOpen"
                >
                    <X v-if="mobileOpen" class="size-5" />
                    <Menu v-else class="size-5" />
                </button>
            </div>
        </div>

        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="-translate-y-2 opacity-0"
            leave-active-class="transition duration-150 ease-in"
            leave-to-class="-translate-y-2 opacity-0"
        >
            <div
                v-if="mobileOpen"
                class="border-t border-ink/10 bg-cream px-5 py-5 sm:px-8 lg:hidden"
            >
                <nav class="grid gap-1">
                    <Link
                        v-for="item in navigation"
                        :key="item.label"
                        :href="item.href"
                        class="rounded-xl px-3 py-3 text-sm font-medium transition"
                        :class="
                            isActive(item.match)
                                ? 'bg-sand text-forest'
                                : 'text-ink/75 hover:bg-sand/60'
                        "
                        @click="mobileOpen = false"
                    >
                        {{ item.label }}
                    </Link>
                </nav>
                <div class="mt-4 grid gap-2">
                    <template v-if="user">
                        <Link
                            :href="ideasCreate()"
                            class="flex h-11 items-center justify-center gap-2 rounded-full bg-forest text-sm font-medium text-cream"
                            @click="mobileOpen = false"
                        >
                            <Plus class="size-4" />
                            Bagikan Ide
                        </Link>
                        <Link
                            :href="dashboard()"
                            class="flex h-11 items-center justify-center rounded-full border border-ink/15 text-sm font-medium"
                            @click="mobileOpen = false"
                        >
                            Dashboard
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="register()"
                            class="flex h-11 items-center justify-center rounded-full bg-forest text-sm font-medium text-cream"
                            @click="mobileOpen = false"
                        >
                            Gabung gratis
                        </Link>
                        <Link
                            :href="login()"
                            class="flex h-11 items-center justify-center rounded-full border border-ink/15 text-sm font-medium"
                            @click="mobileOpen = false"
                        >
                            Masuk
                        </Link>
                    </template>
                </div>
            </div>
        </Transition>
    </header>
</template>

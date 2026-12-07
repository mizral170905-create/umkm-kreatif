<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ArrowRight, Store, Trash2 } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { dashboard } from '@/routes';
import { destroy as mySellerDestroy, store as mySellerStore } from '@/routes/my-seller';
import { index as myProductsIndex } from '@/routes/my-products';
import type { Seller } from '@/types';

const props = defineProps<{ seller: Seller | null }>();

const form = useForm({
    name: props.seller?.name ?? '',
    city: props.seller?.city ?? '',
    province: props.seller?.province ?? '',
    tagline: props.seller?.tagline ?? '',
    story: props.seller?.story ?? '',
    phone: props.seller?.phone ?? '',
    instagram: props.seller?.instagram ?? '',
});

function submit(): void {
    form.post(mySellerStore.url(), { preserveScroll: true });
}

function destroySeller(): void {
    if (!props.seller) return;
    if (!confirm('Hapus toko ini? Profil toko dan semua produknya akan dihapus permanen. Kamu bisa membuat toko baru setelah ini.')) {
        return;
    }

    router.delete(mySellerDestroy.url(), { preserveScroll: true });
}
</script>

<template>
    <Head title="Kelola Toko UMKM" />

    <section class="mx-auto max-w-4xl px-5 py-14 sm:px-8 lg:py-20">
        <nav class="flex items-center gap-2 text-[11px] text-ink/45">
            <Link href="/" class="transition hover:text-forest">Beranda</Link>
            <span>/</span>
            <Link :href="dashboard().url" class="transition hover:text-forest">Dashboard</Link>
            <span>/</span>
            <span class="text-ink/70">Kelola toko</span>
        </nav>

        <div class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase">
                    <Store class="size-3.5" />
                    Profil UMKM kamu
                </p>
                <h1 class="mt-3 font-display text-[clamp(2.2rem,5vw,3.4rem)] leading-[0.98] tracking-tight text-balance">
                    {{ seller ? 'Perbarui profil toko' : 'Buat profil UMKM' }}
                </h1>
                <p class="mt-3 max-w-xl text-[14px] leading-relaxed text-ink/55">
                    Profil ini tampil di direktori UMKM dan jadi identitas saat kamu menambah produk.
                </p>
            </div>
            <Link
                v-if="seller"
                :href="myProductsIndex().url"
                class="inline-flex h-11 items-center gap-2 rounded-full border border-ink/12 bg-white/70 px-5 text-[13px] font-medium text-ink/75 transition hover:border-forest/30 hover:text-forest"
            >
                Kelola produk
                <ArrowRight class="size-4" />
            </Link>
        </div>

        <form class="mt-10 space-y-6 rounded-[28px] border border-ink/8 bg-white/75 p-6 shadow-[0_24px_60px_-45px_rgba(23,37,29,0.35)] sm:p-8" @submit.prevent="submit">
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="name">Nama UMKM</Label>
                    <Input id="name" v-model="form.name" class="h-12 rounded-xl border-ink/12 bg-cream/40" placeholder="Contoh: Dapur Rasa Ibu" />
                    <InputError :message="form.errors.name" />
                </div>
                <div class="grid gap-2">
                    <Label for="tagline">Tagline singkat</Label>
                    <Input id="tagline" v-model="form.tagline" class="h-12 rounded-xl border-ink/12 bg-cream/40" placeholder="Satu kalimat yang menggambarkan usahamu" />
                    <InputError :message="form.errors.tagline" />
                </div>
                <div class="grid gap-2">
                    <Label for="city">Kota</Label>
                    <Input id="city" v-model="form.city" class="h-12 rounded-xl border-ink/12 bg-cream/40" placeholder="Bandung" />
                    <InputError :message="form.errors.city" />
                </div>
                <div class="grid gap-2">
                    <Label for="province">Provinsi</Label>
                    <Input id="province" v-model="form.province" class="h-12 rounded-xl border-ink/12 bg-cream/40" placeholder="Jawa Barat" />
                    <InputError :message="form.errors.province" />
                </div>
                <div class="grid gap-2">
                    <Label for="phone">Nomor WhatsApp</Label>
                    <Input id="phone" v-model="form.phone" class="h-12 rounded-xl border-ink/12 bg-cream/40" placeholder="08xxxxxxxxxx" />
                    <InputError :message="form.errors.phone" />
                </div>
                <div class="grid gap-2">
                    <Label for="instagram">Instagram (opsional)</Label>
                    <Input id="instagram" v-model="form.instagram" class="h-12 rounded-xl border-ink/12 bg-cream/40" placeholder="@namatoko" />
                    <InputError :message="form.errors.instagram" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="story">Cerita UMKM</Label>
                <textarea
                    id="story"
                    v-model="form.story"
                    rows="6"
                    class="w-full rounded-xl border border-ink/12 bg-cream/40 px-4 py-3 text-sm outline-none transition focus:border-forest/40 focus:ring-2 focus:ring-forest/10"
                    placeholder="Ceritakan bagaimana usahamu dimulai, apa yang kamu buat, dan nilai yang kamu pegang..."
                />
                <InputError :message="form.errors.story" />
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <Button type="submit" :disabled="form.processing" class="h-12 rounded-full bg-forest px-7 text-[14px] font-medium text-cream hover:bg-forest-light">
                    {{ seller ? 'Simpan perubahan' : 'Buat profil UMKM' }}
                </Button>
                <p class="text-[12px] text-ink/45">Informasi ini bisa kamu ubah kapan saja.</p>
            </div>
        </form>

        <div v-if="seller" class="mt-6 rounded-[24px] border border-terracotta/20 bg-terracotta/[0.04] p-5 sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="max-w-xl">
                    <p class="text-[13px] font-semibold text-[#3a2a24]">Hapus toko ini</p>
                    <p class="mt-1.5 text-[12.5px] leading-relaxed text-ink/60">
                        Tindakan ini akan menghapus profil toko <span class="font-medium text-ink/75">{{ seller.name }}</span> beserta semua produknya secara permanen. Setelah itu kamu bisa membuat toko baru dari awal.
                    </p>
                </div>
                <Button
                    type="button"
                    variant="outline"
                    class="h-11 shrink-0 rounded-full border-terracotta/25 bg-white/70 px-5 text-[13px] font-medium text-terracotta hover:bg-terracotta hover:text-white"
                    @click="destroySeller"
                >
                    <Trash2 class="size-4" />
                    Hapus toko
                </Button>
            </div>
        </div>
    </section>
</template>

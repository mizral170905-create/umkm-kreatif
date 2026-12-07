<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ArrowRight, ImagePlus, Package, Plus, Trash2, X } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import EmptyState from '@/components/public/EmptyState.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatRupiah } from '@/lib/format';
import { dashboard } from '@/routes';
import { index as myProductsIndex, store as myProductStore, destroy as myProductDestroy } from '@/routes/my-products';
import { edit as mySellerEdit } from '@/routes/my-seller';
import type { Category, Product, Seller } from '@/types';

const props = defineProps<{
    seller: Seller | null;
    products: Product[];
    categories: Pick<Category, 'id' | 'name' | 'slug'>[];
}>();

const form = useForm({
    category_id: props.categories[0]?.id ?? ('' as number | string),
    name: '',
    price: '' as string | number,
    compare_price: '' as string | number,
    unit: 'pcs',
    description: '',
    image: null as File | null,
    image_url: '',
    stock: 10 as number | string,
    badge: '',
});
const f = form as any;

const fileInput = ref<HTMLInputElement | null>(null);
const filePreview = ref<string | null>(null);
const previewBroken = ref(false);

const urlPreview = computed(() => {
    const url = f.image_url.trim();
    if (!url) return null;
    if (url.startsWith('/') || url.startsWith('http://') || url.startsWith('https://') || url.startsWith('data:image/')) {
        return url;
    }
    return null;
});

const previewSrc = computed(() => filePreview.value || urlPreview.value);

watch([() => f.image_url, () => f.image], () => {
    previewBroken.value = false;
});

watch(() => f.image, (file) => {
    if (filePreview.value) URL.revokeObjectURL(filePreview.value);
    filePreview.value = file ? URL.createObjectURL(file) : null;
});

function onFileChange(event: Event): void {
    const target = event.target as HTMLInputElement;
    f.image = target.files?.[0] ?? null;
}

function clearImage(): void {
    f.image = null;
    f.image_url = '';
    if (filePreview.value) {
        URL.revokeObjectURL(filePreview.value);
        filePreview.value = null;
    }
    if (fileInput.value) fileInput.value.value = '';
}

function submit(): void {
    f.post(myProductStore.url(), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            f.reset('name', 'price', 'compare_price', 'description', 'image', 'image_url', 'badge');
            clearImage();
        },
    });
}

function remove(product: Product): void {
    if (!confirm(`Hapus produk "${product.name}"?`)) return;
    router.delete(myProductDestroy.url({ product: product.id }), { preserveScroll: true });
}
</script>

<template>
    <Head title="Produk Saya - UMKM Kreatif" />

    <section class="mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:py-20">
        <nav class="flex items-center gap-2 text-[11px] text-ink/45">
            <Link href="/" class="transition hover:text-forest">Beranda</Link>
            <span>/</span>
            <Link :href="dashboard().url" class="transition hover:text-forest">Dashboard</Link>
            <span>/</span>
            <span class="text-ink/70">Produk saya</span>
        </nav>

        <div class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] text-terracotta uppercase">
                    <Package class="size-3.5" />
                    Kelola produk
                </p>
                <h1 class="mt-3 font-display text-[clamp(2.2rem,5vw,3.4rem)] leading-[0.98] tracking-tight text-balance">
                    {{ seller ? `Produk ${seller.name}` : 'Mulai jual karya kamu' }}
                </h1>
                <p class="mt-3 max-w-xl text-[14px] leading-relaxed text-ink/55">
                    Tambahkan produk agar bisa ditemukan pembeli di katalog UMKM Kreatif.
                </p>
            </div>
            <Link v-if="!seller" :href="mySellerEdit().url" class="inline-flex h-11 items-center gap-2 rounded-full bg-forest px-5 text-[13px] font-medium text-cream hover:bg-forest-light">
                Buat profil UMKM dulu
                <ArrowRight class="size-4" />
            </Link>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-[minmax(0,1fr)_400px]">
            <div>
                <div v-if="products.length" class="grid gap-5 sm:grid-cols-2">
                    <article v-for="product in products" :key="product.id" class="overflow-hidden rounded-[24px] border border-ink/8 bg-white/75">
                        <div class="aspect-[4/4.6] overflow-hidden bg-sand">
                            <img :src="product.image" :alt="product.name" class="h-full w-full object-cover" loading="lazy" />
                        </div>
                        <div class="p-4">
                            <p class="text-[10px] font-semibold tracking-[0.12em] text-ink/40 uppercase">{{ product.category?.name }}</p>
                            <h2 class="mt-1.5 text-[15px] font-semibold text-[#1f2a23]">{{ product.name }}</h2>
                            <p class="mt-2 text-[14px] font-medium text-forest">{{ formatRupiah(product.price) }} <span class="text-[11px] font-normal text-ink/40">/ {{ product.unit }}</span></p>
                            <div class="mt-4 flex items-center justify-between gap-3">
                                <p class="text-[11px] text-ink/45">Stok {{ product.stock }}</p>
                                <button type="button" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-terracotta hover:underline" @click="remove(product)">
                                    <Trash2 class="size-3.5" />
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
                <EmptyState v-else title="Belum ada produk" description="Tambahkan produk pertamamu lewat formulir di samping." />
            </div>

            <aside class="rounded-[28px] border border-ink/8 bg-white/75 p-6 shadow-[0_24px_60px_-45px_rgba(23,37,29,0.35)] lg:sticky lg:top-28 lg:self-start">
                <div class="flex items-center gap-2">
                    <span class="grid size-9 place-items-center rounded-full bg-forest/8 text-forest"><Plus class="size-4" /></span>
                    <div>
                        <h2 class="text-[16px] font-semibold text-[#1f2a23]">Tambah produk</h2>
                        <p class="text-[12px] text-ink/45">Isi detail produk dan unggah foto langsung.</p>
                    </div>
                </div>

                <form class="mt-6 space-y-4" @submit.prevent="submit">
                    <div class="grid gap-2">
                        <Label for="name">Nama produk</Label>
                        <Input id="name" v-model="f.name" class="h-11 rounded-xl border-ink/12 bg-cream/40" placeholder="Nama produk" />
                        <InputError :message="f.errors.name" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="category_id">Kategori</Label>
                        <select id="category_id" v-model="f.category_id" class="h-11 w-full rounded-xl border border-ink/12 bg-cream/40 px-3 text-sm outline-none focus:border-forest/40">
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                        </select>
                        <InputError :message="f.errors.category_id" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="grid gap-2">
                            <Label for="price">Harga (Rp)</Label>
                            <Input id="price" v-model="f.price" type="number" min="0" class="h-11 rounded-xl border-ink/12 bg-cream/40" />
                            <InputError :message="f.errors.price" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="stock">Stok</Label>
                            <Input id="stock" v-model="f.stock" type="number" min="0" class="h-11 rounded-xl border-ink/12 bg-cream/40" />
                            <InputError :message="f.errors.stock" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="grid gap-2">
                            <Label for="unit">Satuan</Label>
                            <Input id="unit" v-model="f.unit" class="h-11 rounded-xl border-ink/12 bg-cream/40" placeholder="pcs / toples / pack" />
                            <InputError :message="f.errors.unit" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="badge">Label (opsional)</Label>
                            <Input id="badge" v-model="f.badge" class="h-11 rounded-xl border-ink/12 bg-cream/40" placeholder="Baru / Favorit" />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label>Foto produk</Label>
                        <div class="overflow-hidden rounded-2xl border border-ink/10 bg-cream/30">
                            <div v-if="previewSrc" class="relative aspect-[4/3] bg-sand">
                                <img
                                    v-if="!previewBroken"
                                    :src="previewSrc"
                                    alt="Preview foto produk"
                                    class="h-full w-full object-cover"
                                    @error="previewBroken = true"
                                />
                                <div v-else class="flex h-full flex-col items-center justify-center gap-2 px-6 text-center">
                                    <span class="grid size-11 place-items-center rounded-full bg-terracotta/10 text-terracotta">
                                        <ImagePlus class="size-5" />
                                    </span>
                                    <p class="text-[13px] font-medium text-[#2a332c]">Gambar tidak bisa dimuat</p>
                                    <p class="text-[11px] leading-relaxed text-ink/50">Cek URL/path gambar. Untuk file di komputer, gunakan tombol unggah di bawah (bukan path C:\...).</p>
                                </div>
                                <button type="button" class="absolute right-2 top-2 inline-flex size-8 items-center justify-center rounded-full bg-white/90 text-ink/70 shadow hover:text-terracotta" @click="clearImage">
                                    <X class="size-4" />
                                </button>
                            </div>
                            <label v-else class="flex cursor-pointer flex-col items-center justify-center gap-2 px-4 py-8 text-center transition hover:bg-cream/60">
                                <span class="grid size-11 place-items-center rounded-full bg-forest/8 text-forest">
                                    <ImagePlus class="size-5" />
                                </span>
                                <span class="text-[13px] font-medium text-[#2a332c]">Klik untuk unggah foto</span>
                                <span class="text-[11px] text-ink/45">JPG, PNG, atau WebP · maks. 3 MB</span>
                                <input ref="fileInput" type="file" accept="image/png,image/jpeg,image/webp" class="hidden" @change="onFileChange" />
                            </label>
                        </div>
                        <p v-if="f.image_url && !f.image && !previewBroken" class="text-[11px] text-ink/45">Preview memakai URL/path yang kamu tempel.</p>
                        <p v-if="previewBroken && f.image_url" class="text-[11px] text-terracotta">URL/path gambar tidak bisa dibaca browser. Pastikan link publik (https://...) atau path seperti <span class="font-medium">/images/foto.jpg</span>.</p>
                        <div class="flex items-center gap-3" v-if="previewSrc">
                            <label class="inline-flex cursor-pointer items-center gap-2 text-[12px] font-medium text-forest hover:underline">
                                <ImagePlus class="size-3.5" />
                                Ganti foto
                                <input ref="fileInput" type="file" accept="image/png,image/jpeg,image/webp" class="hidden" @change="onFileChange" />
                            </label>
                            <span v-if="f.image" class="truncate text-[11px] text-ink/45">{{ f.image.name }}</span>
                        </div>
                        <InputError :message="f.errors.image" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="image_url">Atau pakai URL gambar (opsional)</Label>
                        <Input
                            id="image_url"
                            :model-value="f.image_url"
                            class="h-11 rounded-xl border-ink/12 bg-cream/40"
                            placeholder="https://... atau /images/nama-foto.jpg"
                            @update:model-value="(v: string | number) => (f.image_url = String(v))"
                        />
                        <p class="text-[11px] leading-relaxed text-ink/45">Bisa tempel link gambar, atau path lokal seperti <span class="font-medium text-ink/60">/images/nama-file.jpg</span>.</p>
                        <InputError :message="f.errors?.image_url" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="description">Deskripsi</Label>
                        <textarea
                            id="description"
                            :value="f.description"
                            rows="5"
                            class="w-full rounded-xl border border-ink/12 bg-cream/40 px-3 py-2.5 text-sm outline-none focus:border-forest/40"
                            placeholder="Ceritakan bahan, proses, ukuran, dan keunikan produk..."
                            @input="f.description = ($event.target as HTMLTextAreaElement).value"
                        />
                        <InputError :message="f.errors?.description" />
                    </div>
                    <Button type="submit" :disabled="f.processing || !seller" class="h-11 w-full rounded-full bg-forest text-[13.5px] font-medium text-cream hover:bg-forest-light">
                        Simpan produk
                    </Button>
                    <p v-if="!seller" class="text-[11px] text-terracotta">Buat profil UMKM dulu sebelum menambah produk.</p>
                </form>
            </aside>
        </div>
    </section>
</template>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Check,
    Clock,
    Image as ImageIcon,
    ImagePlus,
    Lightbulb,
    Link2,
    PenLine,
    Send,
    Sparkles,
    X,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import { index as ideasIndex, show as ideasShow, update as ideasUpdate } from '@/routes/ideas';
import type { Idea } from '@/types';

const props = defineProps<{
    idea: Idea;
    topics: string[];
    covers: string[];
}>();

const form = useForm({
    _method: 'put',
    title: props.idea.title,
    topic: props.idea.topic,
    excerpt: props.idea.excerpt,
    content: props.idea.content,
    cover: props.idea.cover || (props.covers[0] ?? '/images/idea-story.svg'),
    cover_url: '',
    cover_upload: null as File | null,
});

const fileInput = ref<HTMLInputElement | null>(null);
const filePreview = ref<string | null>(null);
const previewBroken = ref(false);

const urlPreview = computed(() => {
    const url = form.cover_url.trim();
    if (!url) return null;
    if (url.startsWith('/') || url.startsWith('http://') || url.startsWith('https://') || url.startsWith('data:image/')) {
        return url;
    }
    return null;
});

const previewSrc = computed(() => filePreview.value || urlPreview.value || form.cover);

watch([() => form.cover_url, () => form.cover_upload], () => {
    previewBroken.value = false;
});

watch(() => form.cover_upload, (file) => {
    if (filePreview.value) URL.revokeObjectURL(filePreview.value);
    filePreview.value = file ? URL.createObjectURL(file) : null;
});

function onFileChange(event: Event): void {
    const target = event.target as HTMLInputElement;
    form.cover_upload = target.files?.[0] ?? null;
}

function clearUpload(): void {
    form.cover_upload = null;
    if (filePreview.value) {
        URL.revokeObjectURL(filePreview.value);
        filePreview.value = null;
    }
    if (fileInput.value) fileInput.value.value = '';
}

function pickPreset(cover: string): void {
    form.cover = cover;
    form.cover_url = '';
    clearUpload();
}

const wordCount = computed(() => form.content.trim().split(/\s+/).filter(Boolean).length);
const readMinutes = computed(() => Math.max(1, Math.ceil(wordCount.value / 200)));

const topicSuggestions = computed(() => [
    'Fotografi',
    'Kemasan',
    'Bisnis',
    'Pemasaran',
    'Kriya',
    'Cerita',
    'Legal',
    'Komunitas',
    ...props.topics,
]);

function submit(): void {
    form.post(ideasUpdate.url(props.idea.slug), {
        forceFormData: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Edit Ide" />

    <section class="mx-auto max-w-7xl px-5 py-10 sm:px-8 lg:py-14">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <Link
                :href="ideasShow(props.idea.slug)"
                class="inline-flex items-center gap-2 text-[12.5px] font-medium text-ink/50 transition hover:text-forest"
            >
                <ArrowLeft class="size-4" />
                Kembali ke ide
            </Link>
            <p class="inline-flex items-center gap-2 text-[11px] text-ink/40">
                <Sparkles class="size-3.5 text-terracotta" />
                Gratis, terbuka untuk semua anggota
            </p>
        </div>

        <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_360px] lg:gap-12">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-forest/15 bg-forest/5 px-3 py-1.5 text-[10.5px] font-semibold tracking-[0.14em] text-forest uppercase">
                    <PenLine class="size-3.5" />
                    Edit ide
                </p>
                <h1 class="mt-4 font-display text-[clamp(2.2rem,4.6vw,3.4rem)] leading-[1] tracking-tight text-balance">
                    Perbarui tulisanmu agar makin bermanfaat.
                </h1>
                <p class="mt-3 max-w-xl text-[14px] leading-relaxed text-ink/55">
                    Perubahan akan langsung tampil di halaman ide setelah disimpan.
                </p>

                <form class="mt-8 space-y-6" @submit.prevent="submit">
                    <div>
                        <label for="title" class="mb-1.5 flex items-center justify-between text-[12.5px] font-medium text-ink/75">
                            Judul ide
                            <span class="text-[10.5px] font-normal text-ink/40">{{ form.title.length }}/120</span>
                        </label>
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            maxlength="120"
                            placeholder="Contoh: Cara memotret produk hanya dengan HP"
                            class="h-12 w-full rounded-2xl border border-ink/12 bg-white/70 px-4 text-[14px] outline-none transition placeholder:text-ink/30 focus:border-forest/40 focus:bg-white"
                        />
                        <p v-if="form.errors.title" class="mt-1.5 text-[11.5px] text-terracotta">{{ form.errors.title }}</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="topic" class="mb-1.5 block text-[12.5px] font-medium text-ink/75">Topik</label>
                            <input
                                id="topic"
                                v-model="form.topic"
                                type="text"
                                list="topics"
                                maxlength="40"
                                placeholder="Fotografi, Kemasan, Bisnis..."
                                class="h-12 w-full rounded-2xl border border-ink/12 bg-white/70 px-4 text-[14px] outline-none transition placeholder:text-ink/30 focus:border-forest/40 focus:bg-white"
                            />
                            <datalist id="topics">
                                <option v-for="topic in topicSuggestions" :key="topic" :value="topic" />
                            </datalist>
                            <p v-if="form.errors.topic" class="mt-1.5 text-[11.5px] text-terracotta">{{ form.errors.topic }}</p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-[12.5px] font-medium text-ink/75">Perkiraan waktu baca</label>
                            <div class="flex h-12 items-center gap-2 rounded-2xl border border-dashed border-ink/12 bg-sand/40 px-4 text-[12.5px] text-ink/50">
                                <Clock class="size-4 text-forest/60" />
                                {{ readMinutes }} menit · {{ wordCount }} kata
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="excerpt" class="mb-1.5 flex items-center justify-between text-[12.5px] font-medium text-ink/75">
                            Ringkasan singkat
                            <span class="text-[10.5px] font-normal text-ink/40">{{ form.excerpt.length }}/300</span>
                        </label>
                        <textarea
                            id="excerpt"
                            v-model="form.excerpt"
                            rows="2"
                            maxlength="300"
                            placeholder="Satu atau dua kalimat yang membuat orang ingin membaca."
                            class="w-full resize-none rounded-2xl border border-ink/12 bg-white/70 px-4 py-3 text-[14px] leading-relaxed outline-none transition placeholder:text-ink/30 focus:border-forest/40 focus:bg-white"
                        />
                        <p v-if="form.errors.excerpt" class="mt-1.5 text-[11.5px] text-terracotta">{{ form.errors.excerpt }}</p>
                    </div>

                    <div>
                        <label for="content" class="mb-1.5 flex items-center justify-between text-[12.5px] font-medium text-ink/75">
                            Isi ide
                            <span class="text-[10.5px] font-normal text-ink/40">minimal 200 karakter</span>
                        </label>
                        <textarea
                            id="content"
                            v-model="form.content"
                            rows="14"
                            placeholder="Tulis pengalaman, langkah-langkah, atau pelajaran yang kamu dapat. Pisahkan antar paragraf dengan satu baris kosong."
                            class="w-full rounded-2xl border border-ink/12 bg-white/70 px-4 py-3.5 text-[14px] leading-[1.8] outline-none transition placeholder:text-ink/30 focus:border-forest/40 focus:bg-white"
                        />
                        <div class="mt-1.5 flex items-center justify-between">
                            <p v-if="form.errors.content" class="text-[11.5px] text-terracotta">{{ form.errors.content }}</p>
                            <p v-else class="text-[11px] text-ink/35">Tulisan yang baik punya satu ide utama dan contoh nyata.</p>
                            <span class="text-[10.5px] text-ink/35">{{ form.content.length }} karakter</span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <p class="flex items-center gap-2 text-[12.5px] font-medium text-ink/75">
                            <ImageIcon class="size-4 text-ink/40" />
                            Sampul ide
                        </p>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-ink/10 bg-white/60 p-4">
                                <p class="mb-3 text-[12px] font-medium text-[#2a332c]">Unggah dari folder</p>
                                <div class="overflow-hidden rounded-xl border border-ink/10 bg-cream/30">
                                    <div v-if="filePreview" class="relative aspect-[16/10] bg-sand">
                                        <img :src="filePreview" alt="Preview sampul" class="h-full w-full object-cover" />
                                        <button type="button" class="absolute right-2 top-2 inline-flex size-8 items-center justify-center rounded-full bg-white/90 text-ink/70 shadow hover:text-terracotta" @click="clearUpload">
                                            <X class="size-4" />
                                        </button>
                                    </div>
                                    <label v-else class="flex cursor-pointer flex-col items-center justify-center gap-2 px-4 py-7 text-center transition hover:bg-cream/60">
                                        <span class="grid size-10 place-items-center rounded-full bg-forest/8 text-forest">
                                            <ImagePlus class="size-5" />
                                        </span>
                                        <span class="text-[12.5px] font-medium text-[#2a332c]">Pilih foto sampul</span>
                                        <span class="text-[10.5px] text-ink/45">JPG, PNG, WebP · maks. 3 MB</span>
                                        <input ref="fileInput" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="hidden" @change="onFileChange" />
                                    </label>
                                </div>
                                <p v-if="form.cover_upload" class="mt-2 truncate text-[11px] text-ink/45">{{ form.cover_upload.name }}</p>
                                <p v-if="form.errors.cover_upload" class="mt-1.5 text-[11.5px] text-terracotta">{{ form.errors.cover_upload }}</p>
                            </div>

                            <div class="rounded-2xl border border-ink/10 bg-white/60 p-4">
                                <p class="mb-3 flex items-center gap-2 text-[12px] font-medium text-[#2a332c]">
                                    <Link2 class="size-3.5 text-ink/45" />
                                    Atau pakai URL gambar
                                </p>
                                <input
                                    v-model="form.cover_url"
                                    type="text"
                                    placeholder="https://... atau /images/nama-foto.jpg"
                                    class="h-11 w-full rounded-xl border border-ink/12 bg-cream/40 px-3 text-[13px] outline-none transition placeholder:text-ink/30 focus:border-forest/40"
                                />
                                <p class="mt-2 text-[10.5px] leading-relaxed text-ink/45">
                                    Tempel link gambar langsung (https://...) atau path seperti <span class="font-medium text-ink/60">/images/foto.jpg</span>.
                                </p>
                                <p v-if="form.cover_url && !form.cover_upload && previewBroken" class="mt-2 text-[11px] text-terracotta">URL/path gambar tidak bisa dimuat browser.</p>
                                <p v-if="form.errors.cover_url" class="mt-1.5 text-[11.5px] text-terracotta">{{ form.errors.cover_url }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="mb-2 text-[11.5px] font-medium text-ink/55">Atau pilih sampul bawaan</p>
                            <div class="grid grid-cols-3 gap-3 sm:grid-cols-6">
                                <button
                                    v-for="cover in covers"
                                    :key="cover"
                                    type="button"
                                    class="group relative aspect-square overflow-hidden rounded-2xl border-2 transition"
                                    :class="!form.cover_upload && !form.cover_url && form.cover === cover ? 'border-forest ring-2 ring-forest/15' : 'border-transparent opacity-80 hover:opacity-100'"
                                    :aria-label="`Pilih sampul ${cover}`"
                                    @click="pickPreset(cover)"
                                >
                                    <img :src="cover" alt="" class="size-full object-cover" />
                                    <span v-if="!form.cover_upload && !form.cover_url && form.cover === cover" class="absolute inset-0 grid place-items-center bg-forest/35">
                                        <span class="grid size-7 place-items-center rounded-full bg-cream text-forest">
                                            <Check class="size-4" />
                                        </span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-ink/10 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-ink/40">
                            Pastikan isi ide tetap jelas, sopan, dan bermanfaat untuk komunitas.
                        </p>
                        <button
                            type="submit"
                            class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-full bg-forest px-6 text-[13.5px] font-medium text-cream transition hover:bg-forest-dark disabled:opacity-60"
                            :disabled="form.processing"
                        >
                            <Send class="size-4" />
                            {{ form.processing ? 'Menyimpan...' : 'Simpan perubahan' }}
                        </button>
                    </div>
                </form>
            </div>

            <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
                <div class="overflow-hidden rounded-[24px] border border-ink/8 bg-white/60">
                    <div class="aspect-[16/10] bg-sand">
                        <img
                            v-if="!previewBroken"
                            :src="previewSrc"
                            alt="Pratinjau sampul"
                            class="size-full object-cover"
                            @error="previewBroken = true"
                        />
                        <div v-else class="flex h-full items-center justify-center px-6 text-center text-[12px] text-ink/45">
                            Preview sampul tidak bisa dimuat. Cek URL/path gambar.
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-[10px] font-semibold tracking-[0.16em] text-terracotta uppercase">
                            {{ form.topic || 'Topik kamu' }}
                        </p>
                        <p class="mt-2 font-display text-[22px] leading-tight tracking-tight">
                            {{ form.title || 'Judul ide kamu akan tampil di sini' }}
                        </p>
                        <p class="mt-2 line-clamp-3 text-[12px] leading-relaxed text-ink/50">
                            {{ form.excerpt || 'Ringkasan singkat membantu pembaca memutuskan apakah tulisan ini untuk mereka.' }}
                        </p>
                        <div class="mt-4 flex items-center gap-2 border-t border-ink/8 pt-3 text-[10.5px] text-ink/40">
                            <Clock class="size-3.5" />
                            {{ readMinutes }} menit baca
                        </div>
                    </div>
                </div>

                <div class="rounded-[24px] bg-sand/60 p-5">
                    <p class="flex items-center gap-2 text-[12px] font-semibold">
                        <Lightbulb class="size-4 text-terracotta" />
                        Tips menulis yang dibaca
                    </p>
                    <ul class="mt-3 space-y-2.5 text-[11.5px] leading-relaxed text-ink/55">
                        <li class="flex gap-2"><span class="mt-1.5 size-1 shrink-0 rounded-full bg-terracotta" />Mulai dari masalah nyata yang kamu alami sendiri.</li>
                        <li class="flex gap-2"><span class="mt-1.5 size-1 shrink-0 rounded-full bg-terracotta" />Beri contoh angka, bahan, atau langkah konkret.</li>
                        <li class="flex gap-2"><span class="mt-1.5 size-1 shrink-0 rounded-full bg-terracotta" />Tutup dengan satu pelajaran yang bisa dipraktikkan.</li>
                    </ul>
                </div>
            </aside>
        </div>
    </section>
</template>

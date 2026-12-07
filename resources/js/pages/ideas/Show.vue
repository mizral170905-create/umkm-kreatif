<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Check,
    Clock,
    Heart,
    Link2,
    MessageCircle,
    Pencil,
    PenLine,
    Quote,
    Share2,
    Trash2,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import IdeaCard from '@/components/public/IdeaCard.vue';
import { formatDate, formatNumber, initials } from '@/lib/format';
import {
    create as ideasCreate,
    destroy as ideasDestroy,
    edit as ideasEdit,
    index as ideasIndex,
    like as ideaLike,
    show as ideaShow,
} from '@/routes/ideas';
import type { Idea } from '@/types';

const props = defineProps<{
    idea: Idea;
    paragraphs: string[];
    related: Idea[];
    isLiked: boolean;
    canManage?: boolean;
}>();

const copied = ref(false);
const liking = ref(false);

const shareText = computed(
    () => `${props.idea.title} — dibaca di UMKM Kreatif`,
);

function toggleLike(): void {
    router.post(ideaLike(props.idea.slug), {}, {
        preserveScroll: true,
        preserveState: true,
        onStart: () => {
            liking.value = true;
        },
        onFinish: () => {
            liking.value = false;
        },
    });
}

async function copyLink(): Promise<void> {
    try {
        await navigator.clipboard.writeText(window.location.href);
        copied.value = true;
        window.setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch {
        copied.value = false;
    }
}

function deleteIdea(): void {
    if (!confirm('Hapus ide ini? Tindakan ini tidak bisa dibatalkan.')) {
        return;
    }

    router.delete(ideasDestroy.url(props.idea.slug));
}

const whatsappShare = computed(
    () =>
        `https://wa.me/?text=${encodeURIComponent(`${shareText.value} ${typeof window !== 'undefined' ? window.location.href : ''}`)}`,
);
</script>

<template>
    <Head :title="idea.title" />

    <article>
        <header class="border-b border-ink/8 bg-sand/30">
            <div class="mx-auto max-w-7xl px-5 pt-10 pb-12 sm:px-8 lg:pt-14">
                <nav class="flex flex-wrap items-center gap-2 text-[11px] text-ink/45">
                    <Link href="/" class="transition hover:text-forest">Beranda</Link>
                    <span>/</span>
                    <Link :href="ideasIndex()" class="transition hover:text-forest"
                        >Ide & Cerita</Link
                    >
                    <span>/</span>
                    <span class="truncate text-ink/70">{{ idea.topic }}</span>
                </nav>

                <div class="mx-auto mt-7 max-w-4xl text-center">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-terracotta/10 px-3 py-1.5 text-[10.5px] font-semibold tracking-[0.14em] text-terracotta uppercase"
                    >
                        {{ idea.topic }}
                    </span>
                    <h1
                        class="mt-5 font-display text-[clamp(2.2rem,5vw,4rem)] leading-[1.0] tracking-tight text-balance"
                    >
                        {{ idea.title }}
                    </h1>
                    <p
                        class="mx-auto mt-5 max-w-2xl text-[15px] leading-relaxed text-ink/55 text-pretty"
                    >
                        {{ idea.excerpt }}
                    </p>

                    <div
                        class="mt-7 flex flex-wrap items-center justify-center gap-x-5 gap-y-3 text-[11.5px] text-ink/45"
                    >
                        <span class="inline-flex items-center gap-2">
                            <span
                                class="grid size-8 place-items-center rounded-full bg-forest text-[10px] font-semibold text-cream"
                                >{{ initials(idea.author_name) }}</span
                            >
                            <span class="text-left leading-tight">
                                <span class="block font-medium text-ink/75">{{
                                    idea.author_name
                                }}</span>
                                <span class="block text-[10.5px]">{{
                                    idea.author_role
                                }}</span>
                            </span>
                        </span>
                        <span class="hidden size-1 rounded-full bg-ink/20 sm:block" />
                        <span>{{ formatDate(idea.published_at) }}</span>
                        <span class="inline-flex items-center gap-1">
                            <Clock class="size-3.5" />
                            {{ idea.read_minutes }} menit baca
                        </span>
                    </div>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div
                class="relative -mt-0 overflow-hidden rounded-b-[28px] border-x border-b border-ink/8 bg-sand"
            >
                <img
                    :src="idea.cover"
                    :alt="idea.title"
                    class="aspect-[16/9] w-full object-cover"
                />
            </div>

            <div class="grid gap-12 py-12 lg:grid-cols-[minmax(0,1fr)_300px] lg:gap-16">
                <div class="mx-auto w-full max-w-2xl">
                    <div class="space-y-5">
                        <p
                            v-for="(paragraph, index) in paragraphs"
                            :key="index"
                            class="text-[15.5px] leading-[1.85] text-ink/72"
                            :class="index === 0 ? 'text-[17px] leading-[1.75] text-ink/80' : ''"
                        >
                            {{ paragraph }}
                        </p>
                    </div>

                    <div
                        class="mt-10 flex flex-col items-center gap-4 rounded-[22px] border border-ink/8 bg-sand/45 px-6 py-7 text-center"
                    >
                        <Quote class="size-6 text-terracotta/70" />
                        <p class="font-display text-[24px] leading-tight tracking-tight text-balance">
                            “{{ idea.excerpt }}”
                        </p>
                        <p class="text-[11px] tracking-[0.14em] text-ink/40 uppercase">
                            {{ idea.author_name }} · {{ idea.topic }}
                        </p>
                    </div>

                    <div
                        class="mt-9 flex flex-wrap items-center justify-between gap-4 border-t border-ink/10 pt-6"
                    >
                        <div class="flex items-center gap-2.5">
                            <button
                                type="button"
                                class="inline-flex h-10 items-center gap-2 rounded-full border px-4 text-[12.5px] font-medium transition disabled:opacity-60"
                                :class="
                                    isLiked
                                        ? 'border-terracotta/30 bg-terracotta/10 text-terracotta'
                                        : 'border-ink/15 text-ink/65 hover:border-terracotta/40 hover:text-terracotta'
                                "
                                :disabled="liking"
                                @click="toggleLike"
                            >
                                <Heart
                                    class="size-4"
                                    :class="isLiked ? 'fill-terracotta' : ''"
                                />
                                {{ isLiked ? 'Disukai' : 'Suka' }}
                                <span class="text-ink/40">{{
                                    formatNumber(idea.likes)
                                }}</span>
                            </button>
                            <button
                                type="button"
                                class="inline-flex h-10 items-center gap-2 rounded-full border border-ink/15 px-4 text-[12.5px] font-medium text-ink/65 transition hover:border-forest/40 hover:text-forest"
                                @click="copyLink"
                            >
                                <Check v-if="copied" class="size-4 text-forest" />
                                <Link2 v-else class="size-4" />
                                {{ copied ? 'Tautan disalin' : 'Salin tautan' }}
                            </button>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <div v-if="canManage" class="flex items-center gap-2">
                                <Link
                                    :href="ideasEdit(idea.slug)"
                                    class="inline-flex h-9 items-center gap-1.5 rounded-full border border-ink/15 px-3.5 text-[12px] font-medium text-ink/65 transition hover:border-forest/40 hover:text-forest"
                                >
                                    <Pencil class="size-3.5" />
                                    Edit
                                </Link>
                                <button
                                    type="button"
                                    class="inline-flex h-9 items-center gap-1.5 rounded-full border border-terracotta/20 px-3.5 text-[12px] font-medium text-terracotta transition hover:bg-terracotta/5"
                                    @click="deleteIdea"
                                >
                                    <Trash2 class="size-3.5" />
                                    Hapus
                                </button>
                            </div>
                            <a
                                :href="whatsappShare"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-[12px] font-medium text-ink/50 transition hover:text-forest"
                            >
                                <Share2 class="size-4" />
                                Bagikan
                            </a>
                        </div>
                    </div>

                    <Link
                        :href="ideasIndex()"
                        class="mt-8 inline-flex items-center gap-2 text-[13px] font-medium text-ink/50 transition hover:text-forest"
                    >
                        <ArrowLeft class="size-4" />
                        Kembali ke jurnal
                    </Link>
                </div>

                <aside class="space-y-8 lg:sticky lg:top-28 lg:self-start">
                    <div class="rounded-[22px] border border-ink/8 bg-white/60 p-5">
                        <p class="text-[10.5px] font-semibold tracking-[0.16em] text-ink/40 uppercase">
                            Tentang penulis
                        </p>
                        <div class="mt-3 flex items-center gap-3">
                            <span
                                class="grid size-12 place-items-center rounded-full bg-forest font-display text-lg text-cream"
                            >
                                {{ initials(idea.author_name) }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-[13.5px] font-semibold">
                                    {{ idea.author_name }}
                                </p>
                                <p class="truncate text-[11px] text-ink/50">
                                    {{ idea.author_role }}
                                </p>
                            </div>
                        </div>
                        <p class="mt-3 text-[12px] leading-relaxed text-ink/55">
                            Menulis dari pengalaman langsung menjalankan usaha
                            kecil di Indonesia.
                        </p>
                    </div>

                    <div class="rounded-[22px] bg-forest p-5 text-cream">
                        <PenLine class="size-5 text-turmeric" />
                        <p class="mt-3 font-display text-[21px] leading-tight tracking-tight">
                            Punya pengalaman yang layak dibagikan?
                        </p>
                        <p class="mt-1.5 text-[12px] leading-relaxed text-cream/60">
                            Tulis idemu di UMKM Kreatif dan bantu pelaku usaha
                            lain bertumbuh.
                        </p>
                        <Link
                            :href="ideasCreate()"
                            class="mt-4 inline-flex h-9 items-center gap-2 rounded-full bg-cream px-4 text-[12px] font-semibold text-forest transition hover:bg-turmeric"
                        >
                            Mulai menulis
                            <ArrowRight class="size-3.5" />
                        </Link>
                    </div>

                    <div
                        v-if="related.length"
                        class="rounded-[22px] border border-ink/8 bg-white/50 p-5"
                    >
                        <p class="text-[10.5px] font-semibold tracking-[0.16em] text-ink/40 uppercase">
                            Masih tentang {{ idea.topic }}
                        </p>
                        <div class="mt-3 space-y-4">
                            <Link
                                v-for="item in related"
                                :key="item.id"
                                :href="ideaShow(item.slug)"
                                class="group flex gap-3"
                            >
                                <img
                                    :src="item.cover"
                                    :alt="item.title"
                                    loading="lazy"
                                    class="size-14 shrink-0 rounded-xl object-cover"
                                />
                                <span class="min-w-0">
                                    <span
                                        class="block text-[12.5px] leading-snug font-medium transition group-hover:text-forest"
                                        >{{ item.title }}</span
                                    >
                                    <span class="mt-1 block text-[10.5px] text-ink/40"
                                        >{{ item.read_minutes }} menit baca</span
                                    >
                                </span>
                            </Link>
                        </div>
                    </div>

                    <a
                        href="mailto:redaksi@umkmkreatif.id"
                        class="flex items-center gap-2.5 rounded-[22px] border border-dashed border-ink/15 px-5 py-4 text-[12px] text-ink/55 transition hover:border-forest/30 hover:text-forest"
                    >
                        <MessageCircle class="size-4" />
                        Ada pertanyaan? Hubungi redaksi
                    </a>
                </aside>
            </div>
        </div>
    </article>

    <section v-if="related.length" class="border-t border-ink/8 bg-white/40">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 class="font-display text-[clamp(1.7rem,3vw,2.3rem)] tracking-tight">
                    Baca juga
                </h2>
                <Link
                    :href="ideasIndex()"
                    class="inline-flex items-center gap-1.5 text-[13px] font-medium text-forest hover:underline"
                >
                    Semua tulisan
                    <ArrowRight class="size-4" />
                </Link>
            </div>
            <div class="mt-7 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                <IdeaCard v-for="item in related" :key="item.id" :idea="item" />
            </div>
        </div>
    </section>
</template>

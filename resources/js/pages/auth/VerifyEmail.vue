<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { logout } from '@/routes';
const send = { form: () => ({ action: '/email/verification-notification', method: 'post' as const }) };

defineOptions({
    layout: {
        title: 'Verifikasi email kamu',
        description: 'Kami sudah mengirim tautan verifikasi. Klik tautan di email untuk mengaktifkan akunmu.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Verifikasi email" />

    <div
        v-if="status === 'verification-link-sent'"
        class="mb-5 rounded-2xl border border-forest/12 bg-forest/[0.04] px-4 py-3 text-center text-[13px] font-medium text-forest"
    >
        Tautan verifikasi baru sudah dikirim ke alamat email yang kamu daftarkan.
    </div>

    <Form v-bind="send.form()" class="space-y-5 text-center" v-slot="{ processing }">
        <Button :disabled="processing" class="h-12 w-full rounded-full bg-forest text-[14px] font-medium text-cream hover:bg-forest-light">
            <Spinner v-if="processing" />
            Kirim ulang email verifikasi
        </Button>

        <TextLink :href="logout()" as="button" class="mx-auto block text-[13px] text-ink/50 no-underline hover:text-forest hover:underline">
            Keluar
        </TextLink>
    </Form>
</template>
<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { email } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Lupa kata sandi?',
        description: 'Masukkan email akunmu, kami akan kirim tautan untuk mengatur ulang kata sandi.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Lupa kata sandi" />

    <div
        v-if="status"
        class="mb-5 rounded-2xl border border-forest/12 bg-forest/[0.04] px-4 py-3 text-center text-[13px] font-medium text-forest"
    >
        {{ status }}
    </div>

    <div class="space-y-6">
        <Form v-bind="email.form()" v-slot="{ errors, processing }">
            <div class="grid gap-5">
                <div class="grid gap-2">
                    <Label for="email" class="text-[13px] font-medium text-ink/75">Alamat email</Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        autocomplete="off"
                        v-focus
                        placeholder="nama@email.com"
                        class="h-12 rounded-xl border-ink/12 bg-cream/40"
                    />
                    <InputError :message="errors.email" />
                </div>

                <Button class="h-12 w-full rounded-full bg-forest text-[14px] font-medium text-cream hover:bg-forest-light" :disabled="processing" data-test="email-password-reset-link-button">
                    <Spinner v-if="processing" />
                    Kirim tautan reset
                </Button>
            </div>
        </Form>

        <p class="text-center text-[13px] text-ink/50">
            <span>Atau, kembali ke </span>
            <TextLink :href="login()" class="font-medium text-forest no-underline hover:underline">halaman masuk</TextLink>
        </p>
    </div>
</template>
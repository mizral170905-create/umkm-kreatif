<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import PasskeyVerify from '@/components/PasskeyVerify.vue';

defineOptions({
    layout: {
        title: 'Masuk ke akunmu',
        description: 'Senang melihatmu lagi. Masuk untuk berbagi ide dan mengelola cerita UMKM-mu.',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Masuk" />

    <div
        v-if="status"
        class="mb-5 rounded-2xl border border-forest/12 bg-forest/[0.04] px-4 py-3 text-center text-[13px] font-medium text-forest"
    >
        {{ status }}
    </div>

    <PasskeyVerify />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-5">
            <div class="grid gap-2">
                <Label for="email" class="text-[13px] font-medium text-ink/75">Alamat email</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="nama@email.com"
                    class="h-12 rounded-xl border-ink/12 bg-cream/40"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between gap-3">
                    <Label for="password" class="text-[13px] font-medium text-ink/75">Kata sandi</Label>
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-[12px] text-forest no-underline hover:underline"
                        :tabindex="5"
                    >
                        Lupa kata sandi?
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="h-12 rounded-xl border-ink/12 bg-cream/40"
                />
                <InputError :message="errors.password" />
            </div>

            <Label for="remember" class="flex w-fit cursor-pointer items-center gap-2.5 text-[13px] text-ink/60">
                <Checkbox id="remember" name="remember" :tabindex="3" class="rounded-[5px]" />
                <span>Ingat saya</span>
            </Label>

            <Button
                type="submit"
                class="mt-1 h-12 w-full rounded-full bg-forest text-[14px] font-medium text-cream hover:bg-forest-light"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                Masuk
            </Button>
        </div>

        <p class="text-center text-[13px] text-ink/50">
            Belum punya akun?
            <TextLink :href="register()" :tabindex="5" class="font-medium text-forest no-underline hover:underline">Daftar sekarang</TextLink>
        </p>
    </Form>
</template>
<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Buat akun baru',
        description: 'Daftar untuk mulai berbagi ide, menyimpan cerita, dan terhubung dengan komunitas UMKM Kreatif.',
    },
});
</script>

<template>
    <Head title="Daftar" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-5">
            <div class="grid gap-2">
                <Label for="name" class="text-[13px] font-medium text-ink/75">Nama lengkap</Label>
                <Input
                    id="name"
                    type="text"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="name"
                    name="name"
                    placeholder="Nama kamu"
                    class="h-12 rounded-xl border-ink/12 bg-cream/40"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email" class="text-[13px] font-medium text-ink/75">Alamat email</Label>
                <Input
                    id="email"
                    type="email"
                    required
                    :tabindex="2"
                    autocomplete="email"
                    name="email"
                    placeholder="nama@email.com"
                    class="h-12 rounded-xl border-ink/12 bg-cream/40"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password" class="text-[13px] font-medium text-ink/75">Kata sandi</Label>
                <PasswordInput
                    id="password"
                    required
                    :tabindex="3"
                    autocomplete="new-password"
                    name="password"
                    :hint="passwordRules"
                    placeholder="Buat kata sandi"
                    class="h-12 rounded-xl border-ink/12 bg-cream/40"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation" class="text-[13px] font-medium text-ink/75">Konfirmasi kata sandi</Label>
                <PasswordInput
                    id="password_confirmation"
                    required
                    :tabindex="4"
                    autocomplete="new-password"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    class="h-12 rounded-xl border-ink/12 bg-cream/40"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="mt-1 h-12 w-full rounded-full bg-forest text-[14px] font-medium text-cream hover:bg-forest-light"
                tabindex="5"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                Buat akun
            </Button>
        </div>

        <p class="text-center text-[13px] text-ink/50">
            Sudah punya akun?
            <TextLink :href="login()" class="font-medium text-forest no-underline hover:underline" :tabindex="6">Masuk</TextLink>
        </p>
    </Form>
</template>
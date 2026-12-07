<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { update } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Atur ulang kata sandi',
        description: 'Buat kata sandi baru untuk akunmu agar bisa masuk kembali dengan aman.',
    },
});

const props = defineProps<{
    token: string;
    email: string;
    passwordRules: string;
}>();

const inputEmail = ref(props.email);
</script>

<template>
    <Head title="Atur ulang kata sandi" />

    <Form
        v-bind="update.form()"
        :transform="(data) => ({ ...data, token, email })"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
    >
        <div class="grid gap-5">
            <div class="grid gap-2">
                <Label for="email" class="text-[13px] font-medium text-ink/75">Email</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    autocomplete="email"
                    v-model="inputEmail"
                    readonly
                    class="h-12 rounded-xl border-ink/12 bg-cream/40"
                />
                <InputError :message="errors.email" class="mt-1" />
            </div>

            <div class="grid gap-2">
                <Label for="password" class="text-[13px] font-medium text-ink/75">Kata sandi baru</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    class="h-12 rounded-xl border-ink/12 bg-cream/40"
                    v-focus
                    :hint="passwordRules"
                    placeholder="Kata sandi baru"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation" class="text-[13px] font-medium text-ink/75">Konfirmasi kata sandi</Label>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    class="h-12 rounded-xl border-ink/12 bg-cream/40"
                    placeholder="Ulangi kata sandi baru"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button type="submit" class="mt-1 h-12 w-full rounded-full bg-forest text-[14px] font-medium text-cream hover:bg-forest-light" :disabled="processing" data-test="reset-password-button">
                <Spinner v-if="processing" />
                Simpan kata sandi baru
            </Button>
        </div>
    </Form>
</template>
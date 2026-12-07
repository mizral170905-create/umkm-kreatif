<script setup lang="ts">
import { Form, Head, setLayoutProps } from '@inertiajs/vue3';
import { computed, ref, watchEffect } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { InputOTP, InputOTPGroup, InputOTPSlot } from '@/components/ui/input-otp';
import { store } from '@/routes/two-factor/login';
import type { TwoFactorConfigContent } from '@/types';

const showRecoveryInput = ref<boolean>(false);
const code = ref<string>('');

const authConfigContent = computed<TwoFactorConfigContent>(() => {
    if (showRecoveryInput.value) {
        return {
            title: 'Kode pemulihan',
            description: 'Masukkan salah satu kode pemulihan darurat untuk mengonfirmasi akses ke akunmu.',
            buttonText: 'pakai kode autentikasi',
        };
    }

    return {
        title: 'Kode autentikasi',
        description: 'Masukkan kode dari aplikasi autentikator kamu.',
        buttonText: 'pakai kode pemulihan',
    };
});

watchEffect(() => {
    setLayoutProps({
        title: authConfigContent.value.title,
        description: authConfigContent.value.description,
    });
});

const toggleRecoveryMode = (clearErrors: () => void): void => {
    showRecoveryInput.value = !showRecoveryInput.value;
    clearErrors();
    code.value = '';
};
</script>

<template>
    <Head title="Autentikasi dua faktor" />

    <div class="space-y-6">
        <template v-if="!showRecoveryInput">
            <Form v-bind="store.form()" class="space-y-5" reset-on-error @error="code = ''" #default="{ errors, processing, clearErrors }">
                <input type="hidden" name="code" :value="code" />
                <div class="flex flex-col items-center justify-center space-y-3 text-center">
                    <div class="flex w-full items-center justify-center">
                        <InputOTP id="otp" v-model="code" :maxlength="6" :disabled="processing" v-focus>
                            <InputOTPGroup>
                                <InputOTPSlot v-for="index in 6" :key="index" :index="index - 1" />
                            </InputOTPGroup>
                        </InputOTP>
                    </div>
                    <InputError :message="errors.code" />
                </div>
                <Button type="submit" class="h-12 w-full rounded-full bg-forest text-[14px] font-medium text-cream hover:bg-forest-light" :disabled="processing">Lanjutkan</Button>
                <div class="text-center text-[13px] text-ink/50">
                    <span>atau </span>
                    <button type="button" class="text-forest underline decoration-forest/30 underline-offset-4 hover:decoration-forest" @click="() => toggleRecoveryMode(clearErrors)">{{ authConfigContent.buttonText }}</button>
                </div>
            </Form>
        </template>

        <template v-else>
            <Form v-bind="store.form()" class="space-y-5" reset-on-error #default="{ errors, processing, clearErrors }">
                <Input name="recovery_code" type="text" placeholder="Masukkan kode pemulihan" v-focus required class="h-12 rounded-xl border-ink/12 bg-cream/40" />
                <InputError :message="errors.recovery_code" />
                <Button type="submit" class="h-12 w-full rounded-full bg-forest text-[14px] font-medium text-cream hover:bg-forest-light" :disabled="processing">Lanjutkan</Button>

                <div class="text-center text-[13px] text-ink/50">
                    <span>atau </span>
                    <button type="button" class="text-forest underline decoration-forest/30 underline-offset-4 hover:decoration-forest" @click="() => toggleRecoveryMode(clearErrors)">{{ authConfigContent.buttonText }}</button>
                </div>
            </Form>
        </template>
    </div>
</template>
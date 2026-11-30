<script setup>
import { ref } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import {
    IconMail,
    IconLock,
    IconLockCheck,
    IconEye,
    IconEyeOff,
    IconLoader2,
    IconCheck,
    IconArrowLeft,
} from "@tabler/icons-vue";

import AuthLayout from "@/Layouts/AuthLayout.vue";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import InputError from "@/Components/InputError.vue";

import { Button } from "@/Components/ui/button";
import { Card, CardContent } from "@/Components/ui/card";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";

defineOptions({
    layout: AuthLayout,
});

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

const form = useForm({
    token: props.token,
    email: props.email,
    password: "",
    password_confirmation: "",
});

const submit = () => {
    form.post(route("password.store"), {
        onFinish: () => form.reset("password", "password_confirmation"),
    });
};
</script>

<template>
    <Head title="Reset Password - Sistem Helpdesk IT" />

    <div class="mx-auto w-full max-w-xl">
        <Card class="overflow-hidden border border-slate-200/90 shadow-xl dark:border-slate-800 rounded-2xl">
            <!-- Decorative Top Gradient Accent -->
            <div class="h-2 w-full bg-gradient-to-r from-cyan-500 via-cyan-600 to-blue-600"></div>

            <CardContent class="p-6 sm:p-10">
                <!-- Header -->
                <div class="flex flex-col items-center text-center">
                    <ApplicationLogo />

                    <div class="mt-6 flex size-14 items-center justify-center rounded-2xl bg-cyan-50 text-cyan-600 border border-cyan-100 shadow-sm dark:bg-cyan-950/40 dark:border-cyan-800/60 dark:text-cyan-400">
                        <IconLockCheck class="size-7" />
                    </div>

                    <h1 class="mt-4 text-2xl font-bold tracking-tight text-foreground">
                        Atur Ulang Password
                    </h1>

                    <p class="mt-2 text-sm text-muted-foreground leading-relaxed max-w-md">
                        Silakan buat kata sandi baru untuk akun <strong>Sistem Helpdesk IT</strong> Anda.
                    </p>
                </div>

                <!-- Form -->
                <form @submit.prevent="submit" class="mt-6 space-y-4">
                    <!-- Email -->
                    <div class="space-y-1.5">
                        <Label for="email" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                            Email Akun
                        </Label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                <IconMail class="size-4" />
                            </div>
                            <Input
                                id="email"
                                v-model="form.email"
                                type="email"
                                required
                                autofocus
                                autocomplete="username"
                                :disabled="form.processing"
                                class="pl-10 h-10 border-slate-200 focus-visible:ring-cyan-500 dark:border-slate-700"
                            />
                        </div>
                        <InputError :message="form.errors.email" />
                    </div>

                    <!-- New Password -->
                    <div class="space-y-1.5">
                        <Label for="password" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                            Password Baru
                        </Label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                <IconLock class="size-4" />
                            </div>
                            <Input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                placeholder="Minimal 8 karakter"
                                required
                                autocomplete="new-password"
                                :disabled="form.processing"
                                class="pl-10 pr-10 h-10 border-slate-200 focus-visible:ring-cyan-500 dark:border-slate-700"
                            />
                            <button
                                type="button"
                                tabindex="-1"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-muted-foreground hover:text-foreground transition-colors"
                            >
                                <IconEyeOff v-if="showPassword" class="size-4" />
                                <IconEye v-else class="size-4" />
                            </button>
                        </div>
                        <InputError :message="form.errors.password" />
                    </div>

                    <!-- Password Confirmation -->
                    <div class="space-y-1.5">
                        <Label for="password_confirmation" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                            Konfirmasi Password Baru
                        </Label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                <IconLockCheck class="size-4" />
                            </div>
                            <Input
                                id="password_confirmation"
                                v-model="form.password_confirmation"
                                :type="showPasswordConfirmation ? 'text' : 'password'"
                                placeholder="Ketik ulang password baru"
                                required
                                autocomplete="new-password"
                                :disabled="form.processing"
                                class="pl-10 pr-10 h-10 border-slate-200 focus-visible:ring-cyan-500 dark:border-slate-700"
                            />
                            <button
                                type="button"
                                tabindex="-1"
                                @click="showPasswordConfirmation = !showPasswordConfirmation"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-muted-foreground hover:text-foreground transition-colors"
                            >
                                <IconEyeOff v-if="showPasswordConfirmation" class="size-4" />
                                <IconEye v-else class="size-4" />
                            </button>
                        </div>
                        <InputError :message="form.errors.password_confirmation" />
                    </div>

                    <!-- Submit Button -->
                    <Button
                        type="submit"
                        class="w-full h-10 gap-2 bg-gradient-to-r from-cyan-600 to-cyan-500 text-white font-semibold shadow-md hover:from-cyan-700 hover:to-cyan-600 transition-all duration-200 mt-2"
                        :disabled="form.processing"
                    >
                        <IconLoader2 v-if="form.processing" class="size-4 animate-spin" />
                        <span>{{ form.processing ? "Menyimpan Password..." : "Simpan Password Baru" }}</span>
                        <IconCheck v-if="!form.processing" class="size-4" />
                    </Button>

                    <!-- Back to Login -->
                    <div class="pt-2 text-center">
                        <Link
                            :href="route('login')"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-600 hover:text-cyan-700 hover:underline dark:text-cyan-400"
                        >
                            <IconArrowLeft class="size-3.5" />
                            <span>Batal dan Kembali ke Login</span>
                        </Link>
                    </div>
                </form>
            </CardContent>
        </Card>
    </div>
</template>

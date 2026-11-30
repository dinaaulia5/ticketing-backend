<script setup>
import { ref } from "vue";
import { Head, useForm } from "@inertiajs/vue3";
import {
    IconLock,
    IconEye,
    IconEyeOff,
    IconLoader2,
    IconShieldLock,
    IconArrowRight,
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

const showPassword = ref(false);

const form = useForm({
    password: "",
});

const submit = () => {
    form.post(route("password.confirm"), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Konfirmasi Password - Sistem Helpdesk IT" />

    <div class="mx-auto w-full max-w-xl">
        <Card class="overflow-hidden border border-slate-200/90 shadow-xl dark:border-slate-800 rounded-2xl">
            <!-- Decorative Top Gradient Accent -->
            <div class="h-2 w-full bg-gradient-to-r from-cyan-500 via-cyan-600 to-blue-600"></div>

            <CardContent class="p-6 sm:p-10">
                <div class="flex flex-col items-center text-center">
                    <ApplicationLogo />

                    <div class="mt-6 flex size-14 items-center justify-center rounded-2xl bg-cyan-50 text-cyan-600 border border-cyan-100 shadow-sm dark:bg-cyan-950/40 dark:border-cyan-800/60 dark:text-cyan-400">
                        <IconShieldLock class="size-7" />
                    </div>

                    <h1 class="mt-4 text-2xl font-bold tracking-tight text-foreground">
                        Konfirmasi Keamanan
                    </h1>

                    <p class="mt-2 text-sm text-muted-foreground leading-relaxed max-w-md">
                        Ini adalah area terlindungi pada <strong>Sistem Helpdesk IT</strong>. Silakan konfirmasi kata sandi Anda sebelum melanjutkan.
                    </p>
                </div>

                <form @submit.prevent="submit" class="mt-6 space-y-4">
                    <div class="space-y-1.5">
                        <Label for="password" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                            Password Anda
                        </Label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                <IconLock class="size-4" />
                            </div>
                            <Input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                placeholder="••••••••"
                                required
                                autocomplete="current-password"
                                autofocus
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

                    <Button
                        type="submit"
                        class="w-full h-10 gap-2 bg-gradient-to-r from-cyan-600 to-cyan-500 text-white font-semibold shadow-md hover:from-cyan-700 hover:to-cyan-600 transition-all duration-200 mt-2"
                        :disabled="form.processing"
                    >
                        <IconLoader2 v-if="form.processing" class="size-4 animate-spin" />
                        <span>{{ form.processing ? "Mengonfirmasi..." : "Konfirmasi Password" }}</span>
                        <IconArrowRight v-if="!form.processing" class="size-4" />
                    </Button>
                </form>
            </CardContent>
        </Card>
    </div>
</template>

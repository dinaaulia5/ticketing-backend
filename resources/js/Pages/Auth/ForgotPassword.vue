<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import {
    IconMail,
    IconArrowLeft,
    IconLoader2,
    IconKey,
    IconSend,
    IconHeadset,
} from "@tabler/icons-vue";

import AuthLayout from "@/Layouts/AuthLayout.vue";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import InputError from "@/Components/InputError.vue";

import { Alert, AlertDescription } from "@/Components/ui/alert";
import { Button } from "@/Components/ui/button";
import { Card, CardContent } from "@/Components/ui/card";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";

defineOptions({
    layout: AuthLayout,
});

defineProps({
    status: {
        type: String,
        default: "",
    },
});

const form = useForm({
    email: "",
});

const submit = () => {
    form.post(route("password.email"));
};
</script>

<template>
    <Head title="Lupa Password - Sistem Helpdesk IT" />

    <div class="mx-auto w-full max-w-xl">
        <Card class="overflow-hidden border border-slate-200/90 shadow-xl dark:border-slate-800 rounded-2xl">
            <!-- Decorative Top Gradient Accent -->
            <div class="h-2 w-full bg-gradient-to-r from-cyan-500 via-cyan-600 to-blue-600"></div>

            <CardContent class="p-6 sm:p-10">
                <!-- Header -->
                <div class="flex flex-col items-center text-center">
                    <ApplicationLogo />

                    <div class="mt-6 flex size-14 items-center justify-center rounded-2xl bg-cyan-50 text-cyan-600 border border-cyan-100 shadow-sm dark:bg-cyan-950/40 dark:border-cyan-800/60 dark:text-cyan-400">
                        <IconKey class="size-7" />
                    </div>

                    <h1 class="mt-4 text-2xl font-bold tracking-tight text-foreground">
                        Lupa Password Akun?
                    </h1>

                    <p class="mt-2 text-sm text-muted-foreground leading-relaxed max-w-md">
                        Masukkan alamat email yang terdaftar pada <strong>Sistem Helpdesk IT</strong>. Kami akan mengirimkan tautan untuk mengatur ulang password Anda.
                    </p>

                    <!-- Status Notification -->
                    <Alert
                        v-if="status"
                        class="mt-5 w-full border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800/40 dark:bg-emerald-950/30 dark:text-emerald-300"
                    >
                        <AlertDescription class="text-xs font-medium">
                            {{ status }}
                        </AlertDescription>
                    </Alert>
                </div>

                <!-- Form -->
                <form @submit.prevent="submit" class="mt-6 space-y-5">
                    <div class="space-y-2">
                        <Label for="email" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                            Email Terdaftar
                        </Label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                <IconMail class="size-4" />
                            </div>
                            <Input
                                id="email"
                                v-model="form.email"
                                type="email"
                                placeholder="karyawan@perusahaan.com"
                                required
                                autofocus
                                autocomplete="username"
                                :disabled="form.processing"
                                class="pl-10 h-10 border-slate-200 focus-visible:ring-cyan-500 dark:border-slate-700"
                            />
                        </div>
                        <InputError :message="form.errors.email" />
                    </div>

                    <!-- Submit Button -->
                    <Button
                        type="submit"
                        class="w-full h-10 gap-2 bg-gradient-to-r from-cyan-600 to-cyan-500 text-white font-semibold shadow-md hover:from-cyan-700 hover:to-cyan-600 transition-all duration-200"
                        :disabled="form.processing"
                    >
                        <IconLoader2 v-if="form.processing" class="size-4 animate-spin" />
                        <span>{{ form.processing ? "Mengirim Tautan..." : "Kirim Tautan Reset Password" }}</span>
                        <IconSend v-if="!form.processing" class="size-4" />
                    </Button>

                    <!-- Back to Login -->
                    <div class="pt-2 text-center">
                        <Link
                            :href="route('login')"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-600 hover:text-cyan-700 hover:underline dark:text-cyan-400"
                        >
                            <IconArrowLeft class="size-3.5" />
                            <span>Kembali ke Halaman Login</span>
                        </Link>
                    </div>
                </form>

                <!-- Help Desk Support Info Card -->
                <div class="mt-8 rounded-xl border border-slate-100 bg-slate-50/80 p-3.5 text-xs text-muted-foreground dark:border-slate-800 dark:bg-slate-900/40">
                    <div class="flex items-start gap-2.5">
                        <IconHeadset class="size-4 text-cyan-600 dark:text-cyan-400 shrink-0 mt-0.5" />
                        <div>
                            <span class="font-semibold text-foreground">Kendala Akun Tidak Terkirim?</span>
                            <p class="mt-0.5 text-[11px] leading-relaxed">
                                Pastikan email yang dimasukkan telah terdaftar. Jika akun terkunci atau email tidak masuk, silakan hubungi tim Helpdesk di Ext. 1400.
                            </p>
                        </div>
                    </div>
                </div>
            </CardContent>
        </Card>

        <!-- Footer -->
        <div class="mt-6 text-center text-xs text-muted-foreground">
            Sistem Helpdesk &bull; Divisi Teknologi Informasi
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import {
    IconUser,
    IconMail,
    IconLock,
    IconLockCheck,
    IconEye,
    IconEyeOff,
    IconLoader2,
    IconArrowRight,
} from "@tabler/icons-vue";

import AuthLayout from "@/Layouts/AuthLayout.vue";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import InputError from "@/Components/InputError.vue";
import AuthSideBanner from "./Components/AuthSideBanner.vue";

import { Alert, AlertDescription } from "@/Components/ui/alert";
import { Button } from "@/Components/ui/button";
import { Card, CardContent } from "@/Components/ui/card";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";

defineOptions({
    layout: AuthLayout,
});

const props = defineProps({
    status: String,
});

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
});

const onHandleSubmit = () => {
    form.post(route("register"), {
        onFinish: () => {
            form.reset("password", "password_confirmation");
        },
    });
};
</script>

<template>
    <Head title="Pendaftaran Akun - Sistem Helpdesk IT" />

    <div class="flex flex-col gap-6">
        <Card class="overflow-hidden border border-slate-200/90 shadow-xl dark:border-slate-800 rounded-2xl">
            <CardContent class="grid p-0 md:grid-cols-2">
                <!-- FORM COLUMN -->
                <div class="flex flex-col justify-between p-6 sm:p-8 lg:p-10">
                    <form @submit.prevent="onHandleSubmit" class="space-y-5">
                        <!-- Logo & Heading -->
                        <div class="flex flex-col items-center text-center sm:items-start sm:text-left">
                            <ApplicationLogo />

                            <div class="mt-6 space-y-1">
                                <h1 class="text-2xl font-bold tracking-tight text-foreground">
                                    Daftar Akun Karyawan
                                </h1>
                                <p class="text-sm text-muted-foreground">
                                    Buat akun baru untuk mengakses portal pelaporan dan permohonan layanan IT.
                                </p>
                            </div>

                            <Alert
                                v-if="status"
                                class="mt-4 w-full border-cyan-200 bg-cyan-50 text-cyan-800 dark:border-cyan-800/40 dark:bg-cyan-950/30 dark:text-cyan-300"
                            >
                                <AlertDescription class="text-xs font-medium">
                                    {{ status }}
                                </AlertDescription>
                            </Alert>
                        </div>

                        <!-- Inputs -->
                        <div class="space-y-3.5">
                            <!-- Name -->
                            <div class="space-y-1.5">
                                <Label for="name" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                    Nama Lengkap Karyawan
                                </Label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                        <IconUser class="size-4" />
                                    </div>
                                    <Input
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        placeholder="Nama Lengkap Anda"
                                        autocomplete="name"
                                        autofocus
                                        :disabled="form.processing"
                                        class="pl-10 h-10 border-slate-200 focus-visible:ring-cyan-500 dark:border-slate-700"
                                    />
                                </div>
                                <InputError :message="form.errors.name" />
                            </div>

                            <!-- Email -->
                            <div class="space-y-1.5">
                                <Label for="email" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                    Email Perusahaan / Aktif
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
                                        autocomplete="username"
                                        :disabled="form.processing"
                                        class="pl-10 h-10 border-slate-200 focus-visible:ring-cyan-500 dark:border-slate-700"
                                    />
                                </div>
                                <InputError :message="form.errors.email" />
                            </div>

                            <!-- Password -->
                            <div class="space-y-1.5">
                                <Label for="password" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                    Password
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
                                    Konfirmasi Password
                                </Label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                        <IconLockCheck class="size-4" />
                                    </div>
                                    <Input
                                        id="password_confirmation"
                                        v-model="form.password_confirmation"
                                        :type="showPasswordConfirmation ? 'text' : 'password'"
                                        placeholder="Ketik ulang password"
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
                        </div>

                        <!-- Submit Button -->
                        <Button
                            type="submit"
                            class="w-full h-10 gap-2 bg-gradient-to-r from-cyan-600 to-cyan-500 text-white font-semibold shadow-md hover:from-cyan-700 hover:to-cyan-600 transition-all duration-200"
                            :disabled="form.processing"
                        >
                            <IconLoader2 v-if="form.processing" class="size-4 animate-spin" />
                            <span>{{ form.processing ? "Mendaftarkan Akun..." : "Daftar Akun Baru" }}</span>
                            <IconArrowRight v-if="!form.processing" class="size-4" />
                        </Button>

                        <!-- Login Prompt -->
                        <div class="text-center text-xs text-muted-foreground pt-2 border-t border-slate-100 dark:border-slate-800">
                            Sudah memiliki akun terdaftar?
                            <Link
                                :href="route('login')"
                                class="font-semibold text-cyan-600 hover:text-cyan-700 hover:underline dark:text-cyan-400 ml-1"
                            >
                                Masuk ke Portal
                            </Link>
                        </div>
                    </form>

                    <!-- Footer Note -->
                    <div class="mt-6 text-center sm:text-left text-[11px] text-muted-foreground">
                        Sistem Helpdesk & IT Asset Management &bull; Hak Cipta &copy; {{ new Date().getFullYear() }}
                    </div>
                </div>

                <!-- RIGHT BRANDING COLUMN -->
                <AuthSideBanner
                    title="Pendaftaran Akun Pengguna IT"
                    subtitle="Dapatkan akses terpusat untuk pelaporan kendala teknis, permohonan lisensi software, dan inventaris fasilitas kantor."
                />
            </CardContent>
        </Card>

        <!-- Terms Footer -->
        <div class="text-center text-xs text-muted-foreground">
            Dengan mendaftar, Anda menyetujui kebijakan operasional dan keamanan data IT perusahaan.
        </div>
    </div>
</template>

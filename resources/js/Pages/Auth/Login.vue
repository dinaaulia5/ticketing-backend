<script setup>
import { ref } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import Swal from "sweetalert2";
import {
    IconId,
    IconLock,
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
    canResetPassword: {
        type: Boolean,
        default: false,
    },
    status: {
        type: String,
        default: "",
    },
});

const showPassword = ref(false);

const form = useForm({
    nup: "",
    password: "",
    remember: false,
});

const login = () => {
    form.post(route("login"), {
        onStart: () => {
            form.clearErrors();
        },
        onSuccess: () => {
            Swal.fire({
                icon: "success",
                title: "Login Berhasil",
                text: "Selamat datang di Sistem Helpdesk IT!",
                timer: 1400,
                showConfirmButton: false,
            });
        },
        onError: () => {
            Swal.fire({
                icon: "error",
                title: "Login Gagal",
                text:
                    form.errors.nup ||
                    form.errors.password ||
                    "NUP / Email atau Password yang Anda masukkan tidak valid.",
                confirmButtonColor: "#0891b2",
            });
        },
        onFinish: () => {
            form.reset("password");
        },
    });
};
</script>

<template>
    <Head title="Login - Sistem Helpdesk IT" />

    <div class="flex flex-col gap-6">
        <Card class="overflow-hidden border border-slate-200/90 shadow-xl dark:border-slate-800 rounded-2xl">
            <CardContent class="grid p-0 md:grid-cols-2">
                <!-- FORM COLUMN -->
                <div class="flex flex-col justify-between p-6 sm:p-8 lg:p-10">
                    <form @submit.prevent="login" class="space-y-6">
                        <!-- Logo & Heading -->
                        <div class="flex flex-col items-center text-center sm:items-start sm:text-left">
                            <ApplicationLogo />

                            <div class="mt-6 space-y-1">
                                <h1 class="text-2xl font-bold tracking-tight text-foreground">
                                    Selamat Datang
                                </h1>
                                <p class="text-sm text-muted-foreground">
                                    Masuk ke <strong>Sistem Helpdesk IT</strong> menggunakan <strong>NUP</strong> atau <strong>Email</strong> Anda.
                                </p>
                            </div>

                            <!-- Status Notification (e.g. Password Reset Success) -->
                            <Alert
                                v-if="props.status"
                                class="mt-4 w-full border-cyan-200 bg-cyan-50 text-cyan-800 dark:border-cyan-800/40 dark:bg-cyan-950/30 dark:text-cyan-300"
                            >
                                <AlertDescription class="text-xs font-medium">
                                    {{ props.status }}
                                </AlertDescription>
                            </Alert>
                        </div>

                        <!-- Inputs -->
                        <div class="space-y-4">
                            <!-- NUP atau Email -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <Label for="nup" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                        NUP atau Email
                                    </Label>
                                    <span class="text-[11px] text-muted-foreground">NUP / Email</span>
                                </div>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                        <IconId class="size-4" />
                                    </div>
                                    <Input
                                        id="nup"
                                        name="nup"
                                        v-model="form.nup"
                                        type="text"
                                        placeholder="Contoh: 51017 atau user@gmail.com"
                                        autocomplete="username"
                                        autofocus
                                        :disabled="form.processing"
                                        class="pl-10 h-10 border-slate-200 focus-visible:ring-cyan-500 dark:border-slate-700"
                                    />
                                </div>
                                <InputError :message="form.errors.nup" />
                            </div>

                            <!-- Password -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <Label for="password" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                        Password
                                    </Label>
                                    <Link
                                        v-if="props.canResetPassword"
                                        :href="route('password.request')"
                                        class="text-xs font-medium text-cyan-600 hover:text-cyan-700 hover:underline dark:text-cyan-400"
                                    >
                                        Lupa Password?
                                    </Link>
                                </div>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                        <IconLock class="size-4" />
                                    </div>
                                    <Input
                                        id="password"
                                        v-model="form.password"
                                        :type="showPassword ? 'text' : 'password'"
                                        placeholder="••••••••"
                                        autocomplete="current-password"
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

                            <!-- Remember Me -->
                            <div class="flex items-center space-x-2 pt-1">
                                <input
                                    id="remember"
                                    v-model="form.remember"
                                    type="checkbox"
                                    class="size-4 rounded border-slate-300 text-cyan-600 focus:ring-cyan-500 dark:border-slate-700"
                                    :disabled="form.processing"
                                />
                                <Label for="remember" class="text-xs text-muted-foreground font-normal cursor-pointer select-none">
                                    Ingat sesi saya di perangkat ini
                                </Label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <Button
                            type="submit"
                            class="w-full h-10 gap-2 bg-gradient-to-r from-cyan-600 to-cyan-500 text-white font-semibold shadow-md hover:from-cyan-700 hover:to-cyan-600 transition-all duration-200"
                            :disabled="form.processing"
                        >
                            <IconLoader2 v-if="form.processing" class="size-4 animate-spin" />
                            <span>{{ form.processing ? "Memverifikasi NUP..." : "Masuk ke Sistem" }}</span>
                            <IconArrowRight v-if="!form.processing" class="size-4" />
                        </Button>

                        <!-- Register Prompt -->
                        <div class="text-center text-xs text-muted-foreground pt-2 border-t border-slate-100 dark:border-slate-800">
                            Belum memiliki akun Helpdesk?
                            <Link
                                :href="route('register')"
                                class="font-semibold text-cyan-600 hover:text-cyan-700 hover:underline dark:text-cyan-400 ml-1"
                            >
                                Daftar Sekarang
                            </Link>
                        </div>
                    </form>

                    <!-- Footer Note -->
                    <div class="mt-8 text-center sm:text-left text-[11px] text-muted-foreground">
                        Sistem Helpdesk & IT Asset Management &bull; Hak Cipta &copy; {{ new Date().getFullYear() }}
                    </div>
                </div>

                <!-- RIGHT BRANDING COLUMN -->
                <AuthSideBanner
                    title="Dukungan Teknis & Solusi IT Cepat"
                    subtitle="Masuk dengan NUP atau Email terdaftar untuk mengajukan tiket kendala, permohonan perangkat, atau memantau progres perbaikan."
                />
            </CardContent>
        </Card>

        <!-- Privacy & Terms Footer -->
        <div class="text-center text-xs text-muted-foreground">
            Aplikasi Internal Perusahaan &bull; Akses terbatas untuk karyawan dan staf IT resmi.
        </div>
    </div>
</template>

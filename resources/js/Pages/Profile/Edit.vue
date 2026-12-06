<script setup>
import { computed, ref } from "vue";
import { Head, useForm, usePage } from "@inertiajs/vue3";
import { toast } from "vue-sonner";

import AppLayout from "@/Layouts/AppLayout.vue";
import Banner from "@/Components/Banner.vue";
import BreadcrumbHeader from "@/Components/BreadcrumbHeader.vue";
import InputError from "@/Components/InputError.vue";

import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/Components/ui/card";
import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { Avatar, AvatarFallback, AvatarImage } from "@/Components/ui/avatar";

import {
    IconUser,
    IconLock,
    IconBriefcase,
    IconBuilding,
    IconIdBadge2,
    IconPhone,
    IconMail,
    IconShield,
    IconCheck,
    IconEye,
    IconEyeOff,
} from "@tabler/icons-vue";

import { flashMessage } from "@/lib/utils";

defineOptions({
    layout: AppLayout,
});

defineProps({
    mustVerifyEmail: {
        type: Boolean,
        default: false,
    },
    status: {
        type: String,
        default: "",
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user ?? {});
const roles = computed(() => page.props.auth?.roles ?? []);
const employee = computed(() => user.value?.employee ?? null);

const userInitials = computed(() => {
    const name = user.value?.name ?? "U";
    return name
        .split(" ")
        .slice(0, 2)
        .map((n) => n[0])
        .join("")
        .toUpperCase();
});

const breadcrumbs = [
    { label: "Dashboard", href: route("dashboard") },
    { label: "Profil & Pengaturan Akun" },
];

// ============================
// Form Informasi Profil
// ============================
const profileForm = useForm({
    name: user.value?.name ?? "",
    email: user.value?.email ?? "",
    phone: employee.value?.phone ?? "",
});

const submitProfile = () => {
    profileForm.patch(route("profile.update"), {
        preserveScroll: true,
        onSuccess: (respPage) => {
            const flash = flashMessage(respPage);
            toast[flash?.type ?? "success"](
                flash?.message ?? "Profil akun berhasil diperbarui.",
            );
        },
    });
};

// ============================
// Form Ubah Password
// ============================
const showCurrentPass = ref(false);
const showNewPass = ref(false);
const showConfirmPass = ref(false);

const passwordForm = useForm({
    current_password: "",
    password: "",
    password_confirmation: "",
});

const submitPassword = () => {
    passwordForm.put(route("password.update"), {
        preserveScroll: true,
        onSuccess: (respPage) => {
            passwordForm.reset();
            const flash = flashMessage(respPage);
            toast[flash?.type ?? "success"](
                flash?.message ?? "Kata sandi berhasil diperbarui.",
            );
        },
        onError: () => {
            if (passwordForm.errors.password) {
                passwordForm.reset("password", "password_confirmation");
            }
            if (passwordForm.errors.current_password) {
                passwordForm.reset("current_password");
            }
        },
    });
};
</script>

<template>
    <div class="flex w-full flex-col gap-y-6 pb-20">
        <Head title="Profil Saya & Pengaturan Akun" />

        <BreadcrumbHeader :items="breadcrumbs" />

        <Banner
            title="Profil & Pengaturan Akun"
            sub-title="Kelola informasi kontak notifikasi, data akun, dan keamanan kata sandi Anda."
        />

        <!-- Kartu Ringkasan Identitas & Kepegawaian -->
        <Card class="rounded-2xl border border-slate-200/90 dark:border-border shadow-xs">
            <CardContent class="p-6">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-4">
                        <Avatar class="size-16 border-2 border-cyan-500/30 shadow-xs">
                            <AvatarImage :src="user?.avatar" />
                            <AvatarFallback class="bg-cyan-500 text-lg font-bold text-white">
                                {{ userInitials }}
                            </AvatarFallback>
                        </Avatar>

                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-lg font-bold text-foreground">
                                    {{ user?.name }}
                                </h3>
                                <span
                                    v-for="role in roles"
                                    :key="role"
                                    class="inline-flex items-center gap-1 rounded-full border border-cyan-500/30 bg-cyan-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-cyan-700 dark:text-cyan-300"
                                >
                                    <IconShield class="size-3" />
                                    {{ role }}
                                </span>
                            </div>

                            <p class="text-sm text-muted-foreground flex items-center gap-1.5">
                                <IconMail class="size-4 text-cyan-600 dark:text-cyan-400" />
                                <span>{{ user?.email }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Detail Kepegawaian (Read-Only) -->
                    <div
                        v-if="employee"
                        class="grid grid-cols-2 sm:grid-cols-3 gap-4 rounded-xl border border-border/80 bg-muted/30 px-4 py-3 text-xs"
                    >
                        <div class="space-y-0.5">
                            <span class="flex items-center gap-1 text-muted-foreground">
                                <IconIdBadge2 class="size-3.5 text-cyan-600" />
                                NUP
                            </span>
                            <p class="font-mono font-semibold text-foreground">
                                {{ employee.nup ?? "-" }}
                            </p>
                        </div>

                        <div class="space-y-0.5">
                            <span class="flex items-center gap-1 text-muted-foreground">
                                <IconBriefcase class="size-3.5 text-cyan-600" />
                                Jabatan
                            </span>
                            <p class="font-semibold text-foreground truncate max-w-[180px]" :title="employee.position">
                                {{ employee.position ?? "-" }}
                            </p>
                        </div>

                        <div class="space-y-0.5 col-span-2 sm:col-span-1">
                            <span class="flex items-center gap-1 text-muted-foreground">
                                <IconBuilding class="size-3.5 text-cyan-600" />
                                Divisi
                            </span>
                            <p class="font-semibold text-foreground truncate max-w-[180px]" :title="employee.division">
                                {{ employee.division ?? "-" }}
                            </p>
                        </div>
                    </div>
                </div>
            </CardContent>
        </Card>

        <!-- Grid 2 Kolom: Edit Profil & Ubah Password -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 items-start">
            <!-- Form 1: Informasi Akun & Kontak -->
            <Card class="rounded-2xl border border-slate-200/90 dark:border-border shadow-xs">
                <CardHeader class="border-b border-border/70 bg-muted/20 px-6 py-4">
                    <CardTitle class="flex items-center gap-2 text-base font-bold">
                        <div class="rounded-lg bg-cyan-500/10 p-1.5 text-cyan-600 dark:text-cyan-400">
                            <IconUser class="size-4" />
                        </div>
                        <span>Informasi Akun &amp; Kontak</span>
                    </CardTitle>
                    <CardDescription class="text-xs">
                        Email dan nomor WhatsApp digunakan untuk menerima notifikasi perkembangan tiket.
                    </CardDescription>
                </CardHeader>

                <CardContent class="p-6">
                    <form @submit.prevent="submitProfile" class="space-y-4">
                        <div class="space-y-1.5">
                            <Label for="name" class="text-xs font-semibold">
                                Nama Lengkap <span class="text-destructive">*</span>
                            </Label>
                            <Input
                                id="name"
                                v-model="profileForm.name"
                                type="text"
                                required
                                placeholder="Masukkan nama lengkap"
                            />
                            <InputError :message="profileForm.errors.name" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="email" class="text-xs font-semibold">
                                Alamat Email <span class="text-destructive">*</span>
                            </Label>
                            <Input
                                id="email"
                                v-model="profileForm.email"
                                type="email"
                                required
                                placeholder="nama@company.id"
                            />
                            <InputError :message="profileForm.errors.email" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="phone" class="text-xs font-semibold flex items-center gap-1.5">
                                <IconPhone class="size-3.5 text-cyan-600" />
                                <span>No. Telepon / WhatsApp</span>
                            </Label>
                            <Input
                                id="phone"
                                v-model="profileForm.phone"
                                type="text"
                                :disabled="!employee"
                                placeholder="Contoh: 082298469495"
                            />
                            <p v-if="!employee" class="text-[11px] text-muted-foreground">
                                Akun ini belum terhubung ke data pegawai.
                            </p>
                            <InputError :message="profileForm.errors.phone" />
                        </div>

                        <div class="flex justify-end pt-2 border-t border-border/60">
                            <Button
                                type="submit"
                                variant="cyan"
                                :disabled="profileForm.processing"
                            >
                                <IconCheck class="size-4 mr-1.5" />
                                {{ profileForm.processing ? "Menyimpan..." : "Simpan Perubahan" }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>

            <!-- Form 2: Ubah Kata Sandi -->
            <Card class="rounded-2xl border border-slate-200/90 dark:border-border shadow-xs">
                <CardHeader class="border-b border-border/70 bg-muted/20 px-6 py-4">
                    <CardTitle class="flex items-center gap-2 text-base font-bold">
                        <div class="rounded-lg bg-cyan-500/10 p-1.5 text-cyan-600 dark:text-cyan-400">
                            <IconLock class="size-4" />
                        </div>
                        <span>Keamanan &amp; Ubah Kata Sandi</span>
                    </CardTitle>
                    <CardDescription class="text-xs">
                        Gunakan kata sandi minimal 8 karakter untuk menjaga keamanan akun Anda.
                    </CardDescription>
                </CardHeader>

                <CardContent class="p-6">
                    <form @submit.prevent="submitPassword" class="space-y-4">
                        <div class="space-y-1.5">
                            <Label for="current_password" class="text-xs font-semibold">
                                Kata Sandi Saat Ini <span class="text-destructive">*</span>
                            </Label>
                            <div class="relative">
                                <Input
                                    id="current_password"
                                    v-model="passwordForm.current_password"
                                    :type="showCurrentPass ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi saat ini"
                                    class="pr-10"
                                />
                                <button
                                    type="button"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground"
                                    @click="showCurrentPass = !showCurrentPass"
                                >
                                    <IconEyeOff v-if="showCurrentPass" class="size-4" />
                                    <IconEye v-else class="size-4" />
                                </button>
                            </div>
                            <InputError :message="passwordForm.errors.current_password" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="password" class="text-xs font-semibold">
                                Kata Sandi Baru <span class="text-destructive">*</span>
                            </Label>
                            <div class="relative">
                                <Input
                                    id="password"
                                    v-model="passwordForm.password"
                                    :type="showNewPass ? 'text' : 'password'"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter"
                                    class="pr-10"
                                />
                                <button
                                    type="button"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground"
                                    @click="showNewPass = !showNewPass"
                                >
                                    <IconEyeOff v-if="showNewPass" class="size-4" />
                                    <IconEye v-else class="size-4" />
                                </button>
                            </div>
                            <InputError :message="passwordForm.errors.password" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="password_confirmation" class="text-xs font-semibold">
                                Konfirmasi Kata Sandi Baru <span class="text-destructive">*</span>
                            </Label>
                            <div class="relative">
                                <Input
                                    id="password_confirmation"
                                    v-model="passwordForm.password_confirmation"
                                    :type="showConfirmPass ? 'text' : 'password'"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ulangi kata sandi baru"
                                    class="pr-10"
                                />
                                <button
                                    type="button"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground"
                                    @click="showConfirmPass = !showConfirmPass"
                                >
                                    <IconEyeOff v-if="showConfirmPass" class="size-4" />
                                    <IconEye v-else class="size-4" />
                                </button>
                            </div>
                            <InputError :message="passwordForm.errors.password_confirmation" />
                        </div>

                        <div class="flex justify-end pt-2 border-t border-border/60">
                            <Button
                                type="submit"
                                variant="cyan"
                                :disabled="passwordForm.processing"
                            >
                                <IconLock class="size-4 mr-1.5" />
                                {{ passwordForm.processing ? "Memperbarui..." : "Perbarui Kata Sandi" }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </div>
</template>

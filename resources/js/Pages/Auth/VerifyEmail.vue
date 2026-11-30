<script setup>
import { computed } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import {
    IconMailCheck,
    IconLoader2,
    IconSend,
    IconLogout,
} from "@tabler/icons-vue";

import AuthLayout from "@/Layouts/AuthLayout.vue";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";

import { Alert, AlertDescription } from "@/Components/ui/alert";
import { Button } from "@/Components/ui/button";
import { Card, CardContent } from "@/Components/ui/card";

defineOptions({
    layout: AuthLayout,
});

const props = defineProps({
    status: {
        type: String,
        default: "",
    },
});

const form = useForm({});

const submit = () => {
    form.post(route("verification.send"));
};

const verificationLinkSent = computed(
    () => props.status === "verification-link-sent",
);
</script>

<template>
    <Head title="Verifikasi Email - Sistem Helpdesk IT" />

    <div class="mx-auto w-full max-w-xl">
        <Card class="overflow-hidden border border-slate-200/90 shadow-xl dark:border-slate-800 rounded-2xl">
            <!-- Decorative Top Gradient Accent -->
            <div class="h-2 w-full bg-gradient-to-r from-cyan-500 via-cyan-600 to-blue-600"></div>

            <CardContent class="p-6 sm:p-10">
                <div class="flex flex-col items-center text-center">
                    <ApplicationLogo />

                    <div class="mt-6 flex size-14 items-center justify-center rounded-2xl bg-cyan-50 text-cyan-600 border border-cyan-100 shadow-sm dark:bg-cyan-950/40 dark:border-cyan-800/60 dark:text-cyan-400">
                        <IconMailCheck class="size-7" />
                    </div>

                    <h1 class="mt-4 text-2xl font-bold tracking-tight text-foreground">
                        Verifikasi Alamat Email
                    </h1>

                    <p class="mt-2 text-sm text-muted-foreground leading-relaxed max-w-md">
                        Terima kasih telah mendaftar di <strong>Sistem Helpdesk IT</strong>. Sebelum memulai, silakan verifikasi alamat email Anda dengan mengklik tautan yang baru saja kami kirimkan.
                    </p>

                    <!-- Alert Notification -->
                    <Alert
                        v-if="verificationLinkSent"
                        class="mt-5 w-full border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800/40 dark:bg-emerald-950/30 dark:text-emerald-300"
                    >
                        <AlertDescription class="text-xs font-medium">
                            Tautan verifikasi baru telah berhasil dikirim ke alamat email Anda.
                        </AlertDescription>
                    </Alert>
                </div>

                <form @submit.prevent="submit" class="mt-6 space-y-4">
                    <Button
                        type="submit"
                        class="w-full h-10 gap-2 bg-gradient-to-r from-cyan-600 to-cyan-500 text-white font-semibold shadow-md hover:from-cyan-700 hover:to-cyan-600 transition-all duration-200"
                        :disabled="form.processing"
                    >
                        <IconLoader2 v-if="form.processing" class="size-4 animate-spin" />
                        <span>{{ form.processing ? "Mengirim Ulang..." : "Kirim Ulang Email Verifikasi" }}</span>
                        <IconSend v-if="!form.processing" class="size-4" />
                    </Button>

                    <div class="pt-2 text-center">
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600 hover:text-rose-700 hover:underline dark:text-rose-400"
                        >
                            <IconLogout class="size-3.5" />
                            <span>Keluar dari Akun (Logout)</span>
                        </Link>
                    </div>
                </form>
            </CardContent>
        </Card>
    </div>
</template>

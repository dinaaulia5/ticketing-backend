<script setup>
import { ref } from "vue";
import { Head, router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import BreadcrumbHeader from "@/Components/BreadcrumbHeader.vue";
import HeaderTitle from "@/Components/HeaderTitle.vue";
import { Button } from "@/Components/ui/button";
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
    CardDescription,
} from "@/Components/ui/card";
import {
    IconClockHour4,
    IconPencil,
    IconAlertTriangle,
    IconCheck,
    IconFlame,
    IconBolt,
    IconInfoCircle,
    IconShieldCheck,
    IconPercentage,
    IconHourglassEmpty,
    IconCircleX,
    IconSparkles,
} from "@tabler/icons-vue";
import EditModal from "./EditModal.vue";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    policies: {
        type: Object,
        default: () => ({ data: [] }),
    },
    pageSettings: {
        type: Object,
        required: true,
    },
    items: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Object,
        default: () => ({
            total_policies: 4,
            active_policies: 4,
            total_running: 0,
            total_breached: 0,
            total_achieved: 0,
            compliance_rate: 100,
        }),
    },
});

const editModalOpen = ref(false);
const selectedPolicy = ref(null);

const openEditModal = (policy) => {
    selectedPolicy.value = policy;
    editModalOpen.value = true;
};

const togglePolicy = (policy) => {
    router.patch(
        route("sla-policies.toggle", policy.id),
        {},
        {
            preserveScroll: true,
        },
    );
};

const getPriorityTheme = (priority) => {
    switch (priority) {
        case "critical":
            return {
                title: "Prioritas Kritis (Critical)",
                border: "border-rose-300 dark:border-rose-900",
                badgeBg: "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800",
                icon: IconFlame,
                iconColor: "text-rose-500",
                cardBg: "bg-rose-500/5",
                tagColor: "bg-rose-500",
            };
        case "high":
            return {
                title: "Prioritas Tinggi (High)",
                border: "border-amber-300 dark:border-amber-900",
                badgeBg: "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800",
                icon: IconBolt,
                iconColor: "text-amber-500",
                cardBg: "bg-amber-500/5",
                tagColor: "bg-amber-500",
            };
        case "medium":
            return {
                title: "Prioritas Sedang (Medium)",
                border: "border-cyan-300 dark:border-cyan-900",
                badgeBg: "bg-cyan-50 text-cyan-700 border-cyan-200 dark:bg-cyan-950/60 dark:text-cyan-300 dark:border-cyan-800",
                icon: IconClockHour4,
                iconColor: "text-cyan-500",
                cardBg: "bg-cyan-500/5",
                tagColor: "bg-cyan-500",
            };
        default:
            return {
                title: "Prioritas Rendah (Low)",
                border: "border-slate-300 dark:border-slate-800",
                badgeBg: "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800",
                icon: IconInfoCircle,
                iconColor: "text-emerald-500",
                cardBg: "bg-emerald-500/5",
                tagColor: "bg-emerald-500",
            };
    }
};
</script>

<template>
    <Head :title="pageSettings.title" />

    <div class="space-y-6">
        <!-- Breadcrumb & Header -->
        <BreadcrumbHeader :items="items" />

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <HeaderTitle
                :title="pageSettings.title"
                :subtitle="pageSettings.subtitle"
                :icon="IconClockHour4"
            />
        </div>

        <!-- KPI SUMMARY CARDS -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <!-- 1. Tingkat Kepatuhan SLA -->
            <Card class="border-2 border-slate-200/90 dark:border-slate-800 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-cyan-500 to-blue-500"></div>
                <CardContent class="p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                            Kepatuhan SLA (ITIL)
                        </p>
                        <h3 class="text-2xl font-black text-foreground mt-1">
                            {{ stats.compliance_rate }}%
                        </h3>
                        <p class="text-[11px] font-medium text-emerald-600 dark:text-emerald-400 mt-0.5">
                            Target Standar: ≥ 95.0%
                        </p>
                    </div>
                    <div class="size-12 rounded-xl bg-cyan-50 dark:bg-cyan-950/50 flex items-center justify-center text-cyan-600 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-800">
                        <IconPercentage class="size-6" />
                    </div>
                </CardContent>
            </Card>

            <!-- 2. Tiket Berjalan dalam SLA -->
            <Card class="border-2 border-slate-200/90 dark:border-slate-800 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-cyan-500"></div>
                <CardContent class="p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                            Tiket Berjalan (Running)
                        </p>
                        <h3 class="text-2xl font-black text-cyan-600 dark:text-cyan-400 mt-1">
                            {{ stats.total_running }}
                        </h3>
                        <p class="text-[11px] text-muted-foreground mt-0.5">
                            Dalam batas hitung mundur
                        </p>
                    </div>
                    <div class="size-12 rounded-xl bg-cyan-500/10 flex items-center justify-center text-cyan-600 dark:text-cyan-400 border border-cyan-500/20">
                        <IconHourglassEmpty class="size-6 animate-pulse" />
                    </div>
                </CardContent>
            </Card>

            <!-- 3. Tiket Tepat Waktu (Achieved) -->
            <Card class="border-2 border-slate-200/90 dark:border-slate-800 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                <CardContent class="p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                            Tepat Waktu (Achieved)
                        </p>
                        <h3 class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1">
                            {{ stats.total_achieved }}
                        </h3>
                        <p class="text-[11px] text-muted-foreground mt-0.5">
                            Selesai sebelum target
                        </p>
                    </div>
                    <div class="size-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                        <IconShieldCheck class="size-6" />
                    </div>
                </CardContent>
            </Card>

            <!-- 4. Tiket Terlambat (Breached) -->
            <Card class="border-2 border-slate-200/90 dark:border-slate-800 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-rose-500"></div>
                <CardContent class="p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                            Terlambat (Breached)
                        </p>
                        <h3 class="text-2xl font-black text-rose-600 dark:text-rose-400 mt-1">
                            {{ stats.total_breached }}
                        </h3>
                        <p class="text-[11px] text-muted-foreground mt-0.5">
                            Melebihi target batas waktu
                        </p>
                    </div>
                    <div class="size-12 rounded-xl bg-rose-500/10 flex items-center justify-center text-rose-600 dark:text-rose-400 border border-rose-500/20">
                        <IconCircleX class="size-6" />
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- INFO CALLOUT -->
        <div class="rounded-xl border border-cyan-200 bg-cyan-50/60 p-4 dark:border-cyan-900/60 dark:bg-cyan-950/20 flex items-start gap-3.5">
            <div class="p-2 rounded-lg bg-cyan-100 text-cyan-700 dark:bg-cyan-900/50 dark:text-cyan-300 shrink-0 mt-0.5">
                <IconSparkles class="size-5" />
            </div>
            <div class="text-xs leading-relaxed text-slate-700 dark:text-slate-300">
                <span class="font-bold text-cyan-950 dark:text-cyan-200">Cara Kerja SLA Otomatis di Helpdesk IT:</span>
                Setiap kali tiket dibuat, sistem akan otomatis mengaitkan tiket ke salah satu kebijakan SLA di bawah berdasarkan prioritas tiket.
                Batas waktu penyelesaian (*due time*) akan dihitung secara otomatis, dan countdown waktu dapat dilihat langsung oleh karyawan & teknisi di halaman detail tiket.
            </div>
        </div>

        <!-- GRID DAFTAR KEBIJAKAN SLA (2x2) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <Card
                v-for="policy in policies.data"
                :key="policy.id"
                class="border-2 transition-all duration-200 hover:shadow-md relative overflow-hidden"
                :class="[
                    getPriorityTheme(policy.priority).border,
                    policy.is_active ? '' : 'opacity-60 bg-muted/20'
                ]"
            >
                <!-- Top Color Strip -->
                <div
                    class="h-1.5 w-full"
                    :class="getPriorityTheme(policy.priority).tagColor"
                ></div>

                <CardHeader class="p-5 pb-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div
                                class="p-2.5 rounded-xl border flex items-center justify-center"
                                :class="[
                                    getPriorityTheme(policy.priority).badgeBg,
                                    getPriorityTheme(policy.priority).cardBg,
                                ]"
                            >
                                <component
                                    :is="getPriorityTheme(policy.priority).icon"
                                    class="size-6"
                                    :class="getPriorityTheme(policy.priority).iconColor"
                                />
                            </div>
                            <div>
                                <CardTitle class="text-base font-bold text-foreground">
                                    {{ policy.name }}
                                </CardTitle>
                                <span
                                    class="inline-block px-2.5 py-0.5 mt-1 rounded-full text-[11px] font-bold uppercase tracking-wider border"
                                    :class="getPriorityTheme(policy.priority).badgeBg"
                                >
                                    {{ policy.priority }}
                                </span>
                            </div>
                        </div>

                        <!-- Active Badge -->
                        <div class="flex items-center gap-2">
                            <span
                                class="text-[10px] font-bold px-2 py-0.5 rounded-full border"
                                :class="
                                    policy.is_active
                                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-400'
                                        : 'bg-slate-100 text-slate-500 border-slate-200 dark:bg-slate-800 dark:text-slate-400'
                                "
                            >
                                {{ policy.is_active ? "Aktif" : "Nonaktif" }}
                            </span>
                        </div>
                    </div>

                    <CardDescription class="text-xs text-muted-foreground mt-3 leading-relaxed">
                        {{ policy.description || "Tidak ada deskripsi kriteria khusus." }}
                    </CardDescription>
                </CardHeader>

                <CardContent class="p-5 pt-2 space-y-4">
                    <!-- TARGET TIME BOXES -->
                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <!-- Waktu Respon -->
                        <div class="rounded-xl border border-border/80 bg-muted/40 p-3">
                            <span class="text-[11px] font-semibold text-muted-foreground block">
                                ⚡ Waktu Respon Awal
                            </span>
                            <span class="text-sm font-black text-foreground mt-1 block">
                                {{ policy.response_time_formatted }}
                            </span>
                            <span class="text-[10px] text-muted-foreground">
                                Maksimal {{ policy.response_time }} menit
                            </span>
                        </div>

                        <!-- Waktu Penyelesaian -->
                        <div class="rounded-xl border border-cyan-200 dark:border-cyan-900 bg-cyan-50/40 dark:bg-cyan-950/20 p-3">
                            <span class="text-[11px] font-semibold text-cyan-800 dark:text-cyan-300 block">
                                ⏱️ Waktu Penyelesaian
                            </span>
                            <span class="text-sm font-black text-cyan-700 dark:text-cyan-300 mt-1 block">
                                {{ policy.resolution_time_formatted }}
                            </span>
                            <span class="text-[10px] text-cyan-600/80 dark:text-cyan-400/80">
                                Maksimal {{ policy.resolution_time }} menit
                            </span>
                        </div>
                    </div>

                    <!-- TICKET STATS ON THIS POLICY -->
                    <div class="flex items-center justify-between text-xs py-2 px-3 rounded-lg bg-slate-100 dark:bg-slate-900 text-muted-foreground">
                        <span>Tiket Aktif: <strong class="text-foreground">{{ policy.running_tickets_count }}</strong></span>
                        <span>Tepat Waktu: <strong class="text-emerald-600 dark:text-emerald-400">{{ policy.achieved_tickets_count }}</strong></span>
                        <span>Terlambat: <strong class="text-rose-600 dark:text-rose-400">{{ policy.breached_tickets_count }}</strong></span>
                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="flex items-center justify-end gap-2 pt-1 border-t border-border/60">
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            @click="togglePolicy(policy)"
                            class="text-xs h-8"
                        >
                            {{ policy.is_active ? "Nonaktifkan" : "Aktifkan" }}
                        </Button>

                        <Button
                            type="button"
                            size="sm"
                            @click="openEditModal(policy)"
                            class="text-xs h-8 bg-cyan-600 hover:bg-cyan-700 text-white gap-1.5 shadow-sm"
                        >
                            <IconPencil class="size-3.5" />
                            Ubah Waktu Target
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    </div>

    <!-- Edit Modal Component -->
    <EditModal
        v-model:open="editModalOpen"
        :policy="selectedPolicy"
    />
</template>

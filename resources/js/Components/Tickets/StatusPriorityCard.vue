<script setup>
import { computed } from "vue";
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";
import {
    IconActivity,
    IconClock,
    IconShieldCheck,
    IconAlertTriangle,
    IconPlayerPause,
} from "@tabler/icons-vue";
import { formatDateIndo } from "@/lib/utils";

const props = defineProps({
    ticket: {
        type: Object,
        required: true,
    },
});

const statusMeta = {
    open: { label: "Open", class: "bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/40 dark:text-blue-300 dark:border-blue-800" },
    in_progress: { label: "In Progress", class: "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800" },
    pending: { label: "Pending", class: "bg-orange-50 text-orange-700 border-orange-200 dark:bg-orange-950/40 dark:text-orange-300 dark:border-orange-800" },
    resolved: { label: "Resolved", class: "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800" },
    closed: { label: "Closed", class: "bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700" },
};

const priorityMeta = {
    critical: { label: "Critical / Kritis", class: "bg-red-50 text-red-700 border-red-200 dark:bg-red-950/40 dark:text-red-300 dark:border-red-800" },
    high: { label: "High / Tinggi", class: "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800" },
    medium: { label: "Medium / Sedang", class: "bg-cyan-50 text-cyan-700 border-cyan-200 dark:bg-cyan-950/40 dark:text-cyan-300 dark:border-cyan-800" },
    low: { label: "Low / Rendah", class: "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800" },
};

const sla = computed(() => {
    return props.ticket.sla_tracking ?? null;
});

const slaStatusMeta = computed(() => {
    if (!sla.value) return null;
    const s = sla.value.status;
    switch (s) {
        case "running":
            return {
                label: "SLA Berjalan",
                class: "bg-cyan-50 text-cyan-700 border-cyan-200 dark:bg-cyan-950/50 dark:text-cyan-300 dark:border-cyan-800",
                icon: IconClock,
            };
        case "paused":
            return {
                label: "SLA Dijeda (Pending)",
                class: "bg-orange-50 text-orange-700 border-orange-200 dark:bg-orange-950/50 dark:text-orange-300 dark:border-orange-800",
                icon: IconPlayerPause,
            };
        case "met":
        case "achieved":
            return {
                label: "SLA Tercapai Tepat Waktu",
                class: "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800",
                icon: IconShieldCheck,
            };
        case "breached":
            return {
                label: "SLA Terlampaui (Breached)",
                class: "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-800",
                icon: IconAlertTriangle,
            };
        default:
            return {
                label: s || "Aktif",
                class: "bg-slate-100 text-slate-700 border-slate-200",
                icon: IconClock,
            };
    }
});

const remainingTimeText = computed(() => {
    if (!sla.value || !sla.value.due_time) return null;
    if (sla.value.status === "paused") return "Timer dijeda (tiket pending)";
    if (sla.value.status === "met" || sla.value.status === "achieved") return "Selesai tepat waktu";
    if (sla.value.status === "breached") return "Batas waktu SLA terlampaui";

    const due = new Date(sla.value.due_time).getTime();
    const now = Date.now();
    const diffMs = due - now;

    if (diffMs <= 0) {
        return "Melewati batas tenggat waktu!";
    }

    const hours = Math.floor(diffMs / (1000 * 60 * 60));
    const mins = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
    if (hours > 24) {
        const days = Math.floor(hours / 24);
        return `Sisa ${days} hari lagi`;
    }
    return `Sisa ${hours} jam ${mins} menit`;
});
</script>

<template>
    <Card class="rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm overflow-hidden bg-white dark:bg-slate-900">
        <!-- Header -->
        <CardHeader class="px-6 py-4.5 border-b border-slate-200/90 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-850/50">
            <CardTitle class="flex items-center gap-2.5 text-base font-bold text-slate-900 dark:text-slate-50">
                <div class="p-1.5 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 text-cyan-600 dark:text-cyan-400 border border-cyan-100 dark:border-cyan-900/50">
                    <IconActivity class="h-4.5 w-4.5" />
                </div>
                <span>Status & Pelacakan SLA</span>
            </CardTitle>
        </CardHeader>

        <!-- Content -->
        <CardContent class="p-6 space-y-5">
            <!-- 1. Baris Status & Prioritas -->
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/30 space-y-2">
                    <span class="text-slate-500 dark:text-slate-400 font-medium block">Status Tiket</span>
                    <div>
                        <span
                            :class="[
                                'inline-flex items-center px-3 py-1 rounded-full font-semibold border text-xs shadow-xs',
                                statusMeta[ticket.status]?.class ?? 'bg-slate-100 text-slate-700',
                            ]"
                        >
                            {{ statusMeta[ticket.status]?.label ?? ticket.status }}
                        </span>
                    </div>
                </div>

                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/30 space-y-2">
                    <span class="text-slate-500 dark:text-slate-400 font-medium block">Prioritas Layanan</span>
                    <div>
                        <span
                            :class="[
                                'inline-flex items-center px-3 py-1 rounded-full font-semibold border text-xs shadow-xs',
                                priorityMeta[ticket.priority]?.class ?? 'bg-slate-100 text-slate-700',
                            ]"
                        >
                            {{ priorityMeta[ticket.priority]?.label ?? "Belum ditentukan" }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- 2. Matriks Impact & Urgency -->
            <div class="grid grid-cols-2 gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/30 text-xs">
                <div class="flex items-center justify-between pr-2">
                    <span class="text-slate-500 dark:text-slate-400">Urgensi (Urgency):</span>
                    <span class="font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wide">
                        {{ ticket.urgency ?? "-" }}
                    </span>
                </div>

                <div class="flex items-center justify-between border-l border-slate-200 dark:border-slate-700 pl-3">
                    <span class="text-slate-500 dark:text-slate-400">Dampak (Impact):</span>
                    <span class="font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wide">
                        {{ ticket.impact ?? "-" }}
                    </span>
                </div>
            </div>

            <!-- 3. Panel Pelacakan SLA (Dibuat Kontras & Jelas) -->
            <div class="rounded-xl border-2 border-cyan-200 dark:border-cyan-800/80 bg-gradient-to-br from-cyan-50/40 via-white to-slate-50 dark:from-cyan-950/20 dark:to-slate-900 p-5 space-y-3.5 shadow-xs">
                <div class="flex items-center justify-between border-b border-cyan-200/80 dark:border-cyan-800/60 pb-3">
                    <div class="flex items-center gap-2 text-xs font-bold text-cyan-950 dark:text-cyan-200">
                        <IconClock class="h-4.5 w-4.5 text-cyan-600 dark:text-cyan-400" />
                        <span>SLA IT Service</span>
                    </div>

                    <span
                        v-if="slaStatusMeta"
                        :class="[
                            'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border shadow-xs',
                            slaStatusMeta.class,
                        ]"
                    >
                        <component :is="slaStatusMeta.icon" class="h-3.5 w-3.5" />
                        {{ slaStatusMeta.label }}
                    </span>
                    <span
                        v-else
                        class="px-2.5 py-0.5 rounded-md text-xs bg-slate-100 text-slate-600 border border-slate-200"
                    >
                        SLA Standar
                    </span>
                </div>

                <!-- Info Kebijakan & Tenggat Waktu -->
                <div class="space-y-2.5 text-xs">
                    <div v-if="sla?.policy" class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Kebijakan:</span>
                        <strong class="text-slate-900 dark:text-slate-100 font-semibold">{{ sla.policy.name }}</strong>
                    </div>

                    <div v-if="sla?.due_time" class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Tenggat Waktu (Due):</span>
                        <span class="font-bold text-slate-900 dark:text-slate-100">
                            {{ formatDateIndo(sla.due_time) }}
                        </span>
                    </div>

                    <div v-if="remainingTimeText" class="flex items-center justify-between pt-2 border-t border-cyan-200/80 dark:border-cyan-800/60">
                        <span class="text-slate-600 dark:text-slate-300 font-medium">Sisa Waktu SLA:</span>
                        <span
                            :class="[
                                'font-bold font-mono text-xs px-2 py-0.5 rounded-md',
                                sla?.status === 'breached' ? 'text-rose-600 bg-rose-50 border border-rose-200' : 'text-cyan-700 dark:text-cyan-300 bg-cyan-100/50 dark:bg-cyan-900/50 border border-cyan-200 dark:border-cyan-800',
                            ]"
                        >
                            {{ remainingTimeText }}
                        </span>
                    </div>

                    <div v-if="sla?.resolved_time" class="flex items-center justify-between text-xs text-slate-500 pt-1">
                        <span>Waktu Penyelesaian:</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200">
                            {{ formatDateIndo(sla.resolved_time) }}
                        </span>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>

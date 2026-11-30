<script setup>
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";
import {
    IconHistory,
    IconPlus,
    IconPaperclip,
    IconMessage,
    IconRefresh,
    IconUserCheck,
    IconCircleCheck,
} from "@tabler/icons-vue";

defineProps({
    histories: {
        type: Array,
        default: () => [],
    },
});

const activityLabels = {
    created: "Tiket dibuat",
    attachment_uploaded: "Lampiran diunggah",
    comment_added: "Komentar ditambahkan",
    status_changed: "Status tiket diubah",
    assignment_created: "PIC ditugaskan",
    priority_changed: "Prioritas diubah",
};

const activityIcons = {
    created: IconPlus,
    attachment_uploaded: IconPaperclip,
    comment_added: IconMessage,
    status_changed: IconRefresh,
    assignment_created: IconUserCheck,
    priority_changed: IconCircleCheck,
};

const iconColors = {
    created: "bg-cyan-50 text-cyan-700 border-cyan-200 dark:bg-cyan-950/40 dark:text-cyan-300 dark:border-cyan-800",
    attachment_uploaded: "bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700",
    comment_added: "bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/40 dark:text-blue-300 dark:border-blue-800",
    status_changed: "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800",
    assignment_created: "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800",
    priority_changed: "bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-950/40 dark:text-purple-300 dark:border-purple-800",
};

const formatDate = (date) => {
    if (!date) return "-";
    return new Intl.DateTimeFormat("id-ID", {
        weekday: "short",
        day: "2-digit",
        month: "short",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
        hour12: false,
    }).format(new Date(date));
};

const getActivityLabel = (activity) => {
    return activityLabels[activity] ?? activity;
};
</script>

<template>
    <Card class="rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm overflow-hidden bg-white dark:bg-slate-900">
        <CardHeader class="px-6 py-4.5 border-b border-slate-200/90 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-850/50">
            <CardTitle class="flex items-center gap-2.5 text-base font-bold text-slate-900 dark:text-slate-50">
                <div class="p-1.5 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 text-cyan-600 dark:text-cyan-400 border border-cyan-100 dark:border-cyan-900/50">
                    <IconHistory class="h-4.5 w-4.5" />
                </div>
                <span>Riwayat Aktivitas Tiket</span>
            </CardTitle>
        </CardHeader>

        <CardContent class="p-6">
            <!-- Empty State -->
            <div
                v-if="histories.length === 0"
                class="py-8 text-center text-xs text-slate-400"
            >
                Belum ada catatan riwayat pada tiket ini.
            </div>

            <!-- Timeline -->
            <div v-else class="space-y-0">
                <div
                    v-for="(history, index) in histories"
                    :key="history.id"
                    class="relative flex gap-3.5 pb-5 last:pb-0"
                >
                    <!-- Timeline Line -->
                    <div class="relative flex w-6 shrink-0 justify-center">
                        <div
                            v-if="index !== histories.length - 1"
                            class="absolute top-6 bottom-[-20px] w-px bg-slate-200 dark:bg-slate-800"
                        />
                        <span
                            class="relative z-10 mt-1 size-2 rounded-full bg-cyan-500 ring-4 ring-white dark:ring-slate-900"
                        />
                    </div>

                    <!-- Activity Icon -->
                    <div
                        :class="[
                            'flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border text-xs',
                            iconColors[history.activity] ?? 'bg-slate-100 text-slate-600 border-slate-200',
                        ]"
                    >
                        <component
                            :is="activityIcons[history.activity] ?? IconHistory"
                            class="h-4 w-4"
                        />
                    </div>

                    <!-- Activity Information -->
                    <div class="min-w-0 flex-1 space-y-1 text-xs">
                        <div class="flex flex-wrap items-start justify-between gap-1.5">
                            <p class="font-semibold text-slate-900 dark:text-slate-100">
                                {{ history.description || getActivityLabel(history.activity) }}
                            </p>
                            <span class="text-[11px] text-slate-400 font-mono">
                                {{ formatDate(history.created_at) }}
                            </span>
                        </div>

                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            Oleh <strong class="text-slate-700 dark:text-slate-200 font-medium">{{ history.user?.name ?? "Sistem" }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>

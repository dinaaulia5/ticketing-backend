<script setup>
import { Card, CardContent } from "@/Components/ui/card";
import {
    Ticket,
    Hourglass,
    RefreshCw,
    CheckCircle2,
    AlertCircle,
    TrendingUp,
    TrendingDown,
} from "lucide-vue-next";

defineProps({
    statistics: {
        type: Object,
        default: () => ({
            total_tickets: 148,
            total_trend: "+12% dari minggu lalu",
            open_tickets: 36,
            in_progress_tickets: 52,
            resolved_tickets: 56,
            resolved_trend: "+18%",
            overdue_sla: 4,
            overdue_trend: "-33%",
        }),
    },
});
</script>

<template>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <!-- 1. Total Tiket -->
        <Card
            class="rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
        >
            <CardContent class="p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-slate-500 dark:text-muted-foreground">
                            Total Tiket
                        </p>
                        <h3 class="mt-1.5 text-2xl font-bold tracking-tight text-slate-800 dark:text-foreground">
                            {{ statistics.total_tickets }}
                        </h3>
                        <div class="mt-2.5 flex items-center gap-1 text-xs font-semibold text-emerald-600">
                            <TrendingUp class="size-3.5" />
                            <span>{{ statistics.total_trend }}</span>
                        </div>
                    </div>
                    <div
                        class="flex size-11 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-950/40 dark:text-cyan-400"
                    >
                        <Ticket class="size-5" />
                    </div>
                </div>
            </CardContent>
        </Card>

        <!-- 2. Tiket Open -->
        <Card
            class="rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
        >
            <CardContent class="p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-slate-500 dark:text-muted-foreground">
                            Tiket Open
                        </p>
                        <h3 class="mt-1.5 text-2xl font-bold tracking-tight text-slate-800 dark:text-foreground">
                            {{ statistics.open_tickets }}
                        </h3>
                    </div>
                    <div
                        class="flex size-11 items-center justify-center rounded-xl bg-sky-50 text-sky-600 dark:bg-sky-950/40 dark:text-sky-400"
                    >
                        <Hourglass class="size-5" />
                    </div>
                </div>
            </CardContent>
        </Card>

        <!-- 3. Dalam Proses -->
        <Card
            class="rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
        >
            <CardContent class="p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-slate-500 dark:text-muted-foreground">
                            Dalam Proses
                        </p>
                        <h3 class="mt-1.5 text-2xl font-bold tracking-tight text-slate-800 dark:text-foreground">
                            {{ statistics.in_progress_tickets }}
                        </h3>
                    </div>
                    <div
                        class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-400"
                    >
                        <RefreshCw class="size-5" />
                    </div>
                </div>
            </CardContent>
        </Card>

        <!-- 4. Selesai -->
        <Card
            class="rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
        >
            <CardContent class="p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-slate-500 dark:text-muted-foreground">
                            Selesai
                        </p>
                        <h3 class="mt-1.5 text-2xl font-bold tracking-tight text-slate-800 dark:text-foreground">
                            {{ statistics.resolved_tickets }}
                        </h3>
                        <div class="mt-2.5 flex items-center gap-1 text-xs font-semibold text-emerald-600">
                            <TrendingUp class="size-3.5" />
                            <span>{{ statistics.resolved_trend }}</span>
                        </div>
                    </div>
                    <div
                        class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40 dark:text-emerald-400"
                    >
                        <CheckCircle2 class="size-5" />
                    </div>
                </div>
            </CardContent>
        </Card>

        <!-- 5. Melewati SLA -->
        <Card
            class="rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
        >
            <CardContent class="p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-slate-500 dark:text-muted-foreground">
                            Melewati SLA
                        </p>
                        <h3 class="mt-1.5 text-2xl font-bold tracking-tight text-slate-800 dark:text-foreground">
                            {{ statistics.overdue_sla }}
                        </h3>
                        <div class="mt-2.5 flex items-center gap-1 text-xs font-semibold text-rose-500">
                            <TrendingDown class="size-3.5" />
                            <span>{{ statistics.overdue_trend }}</span>
                        </div>
                    </div>
                    <div
                        class="flex size-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600 dark:bg-rose-950/40 dark:text-rose-400"
                    >
                        <AlertCircle class="size-5" />
                    </div>
                </div>
            </CardContent>
        </Card>
    </div>
</template>

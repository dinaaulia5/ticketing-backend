<script setup>
import { computed } from "vue";
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";
import { Target } from "lucide-vue-next";

const props = defineProps({
    slaRate: {
        type: Object,
        default: () => ({
            percentage: 94,
            target: 90,
        }),
    },
});

const slaRadialOptions = computed(() => ({
    chart: {
        type: "radialBar",
        height: 200,
        sparkline: { enabled: true },
        fontFamily: "inherit",
    },
    plotOptions: {
        radialBar: {
            startAngle: -120,
            endAngle: 120,
            hollow: {
                size: "68%",
            },
            track: {
                background: "#F1F5F9",
                strokeWidth: "100%",
            },
            dataLabels: {
                name: { show: false },
                value: {
                    offsetY: 8,
                    fontSize: "28px",
                    fontWeight: "700",
                    color: "#0F172A",
                    formatter: (val) => `${val}%`,
                },
            },
        },
    },
    colors: ["#0891B2"],
    stroke: {
        lineCap: "round",
    },
}));

const slaRadialSeries = computed(() => [props.slaRate.percentage ?? 94]);
</script>

<template>
    <Card
        class="flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
    >
        <CardHeader class="px-6 pt-6 pb-2">
            <CardTitle class="text-sm font-bold tracking-tight text-slate-800 dark:text-foreground">
                SLA Penyelesaian
            </CardTitle>
        </CardHeader>
        <CardContent class="flex flex-1 flex-col items-center justify-center px-6 pb-6 pt-1">
            <div class="h-[180px] w-full">
                <apexchart
                    type="radialBar"
                    height="100%"
                    :options="slaRadialOptions"
                    :series="slaRadialSeries"
                />
            </div>

            <p class="text-xs text-slate-500 dark:text-muted-foreground">
                Tiket selesai sesuai SLA
            </p>

            <!-- Target SLA Pill -->
            <div
                class="mt-3.5 flex items-center justify-center gap-1.5 rounded-full bg-cyan-50 px-3.5 py-1.5 text-xs font-semibold text-cyan-700 dark:bg-cyan-950/50 dark:text-cyan-300"
            >
                <Target class="size-3.5" />
                <span>Target SLA: &ge; {{ slaRate.target }}%</span>
            </div>
        </CardContent>
    </Card>
</template>

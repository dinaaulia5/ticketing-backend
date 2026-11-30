<script setup>
import { computed } from "vue";
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            incident: 92,
            service_request: 56,
        }),
    },
});

const serviceTypeOptions = computed(() => ({
    chart: {
        type: "bar",
        height: 220,
        toolbar: { show: false },
        fontFamily: "inherit",
    },
    colors: ["#0891B2", "#A5F3FC"],
    plotOptions: {
        bar: {
            distributed: true,
            borderRadius: 8,
            columnWidth: "40%",
            dataLabels: {
                position: "top",
            },
        },
    },
    dataLabels: {
        enabled: true,
        formatter: (val) => val,
        offsetY: -20,
        style: {
            fontSize: "12px",
            fontWeight: "700",
            colors: ["#1E293B"],
        },
    },
    legend: { show: false },
    grid: {
        borderColor: "#F1F5F9",
        strokeDashArray: 4,
        yaxis: { lines: { show: true } },
        xaxis: { lines: { show: false } },
        padding: { top: 15, right: 10, bottom: 0, left: 10 },
    },
    xaxis: {
        categories: ["Incident", "Service Request"],
        axisBorder: { show: false },
        axisTicks: { show: false },
        labels: {
            style: {
                colors: "#64748B",
                fontSize: "11px",
                fontWeight: 500,
            },
        },
    },
    yaxis: {
        min: 0,
        max: 100,
        tickAmount: 5,
        labels: {
            style: {
                colors: "#94A3B8",
                fontSize: "11px",
            },
        },
    },
    tooltip: {
        theme: "light",
        y: {
            formatter: (val) => `${val} tiket`,
        },
    },
}));

const serviceTypeSeries = computed(() => [
    {
        name: "Tiket",
        data: [
            props.stats.incident ?? 92,
            props.stats.service_request ?? 56,
        ],
    },
]);
</script>

<template>
    <Card
        class="rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
    >
        <CardHeader class="px-6 pt-6 pb-2">
            <CardTitle class="text-sm font-bold tracking-tight text-slate-800 dark:text-foreground">
                Tiket per Jenis Layanan
            </CardTitle>
        </CardHeader>
        <CardContent class="px-6 pb-6 pt-1">
            <div class="h-[220px] w-full">
                <apexchart
                    type="bar"
                    height="100%"
                    :options="serviceTypeOptions"
                    :series="serviceTypeSeries"
                />
            </div>
        </CardContent>
    </Card>
</template>

<script setup>
import { computed } from "vue";
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";

const props = defineProps({
    data: {
        type: Object,
        default: () => ({
            labels: ["Hardware", "Software", "Network", "Account", "Lainnya"],
            series: [32, 28, 18, 12, 10],
            total: 148,
        }),
    },
});

const categoryDonutOptions = computed(() => ({
    chart: {
        type: "donut",
        height: 220,
        fontFamily: "inherit",
    },
    labels: props.data.labels,
    colors: ["#06B6D4", "#3B82F6", "#14B8A6", "#F59E0B", "#94A3B8"],
    dataLabels: {
        enabled: false,
    },
    legend: {
        show: false,
    },
    stroke: {
        width: 3,
        colors: ["#FFFFFF"],
    },
    plotOptions: {
        pie: {
            donut: {
                size: "72%",
                labels: {
                    show: true,
                    name: {
                        show: true,
                        fontSize: "12px",
                        color: "#64748B",
                        offsetY: 16,
                    },
                    value: {
                        show: true,
                        fontSize: "22px",
                        fontWeight: "700",
                        color: "#0F172A",
                        offsetY: -10,
                        formatter: () => `${props.data.total ?? 0}`,
                    },
                    total: {
                        show: true,
                        label: "Tiket",
                        fontSize: "12px",
                        fontWeight: "500",
                        color: "#64748B",
                        formatter: () => `${props.data.total ?? 0}`,
                    },
                },
            },
        },
    },
    tooltip: {
        theme: "light",
        y: {
            formatter: (val) => `${val}%`,
        },
    },
}));

const paletteColors = ["#06B6D4", "#3B82F6", "#14B8A6", "#F59E0B", "#94A3B8"];

const categoryDonutSeries = computed(() => {
    const series = props.data.series ?? [];
    const hasPositive = series.some((v) => v > 0);
    return hasPositive ? series : [0];
});

const categoryLegendItems = computed(() => {
    const labels = props.data.labels ?? [];
    const series = props.data.series ?? [];
    const counts = props.data.counts ?? [];

    return labels.map((name, idx) => ({
        name,
        percentage: `${series[idx] ?? 0}%`,
        count: counts[idx] ?? null,
        color: paletteColors[idx % paletteColors.length],
    }));
});
</script>

<template>
    <Card
        class="rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
    >
        <CardHeader class="px-6 pt-6 pb-2">
            <CardTitle class="text-sm font-bold tracking-tight text-slate-800 dark:text-foreground">
                Distribusi Kategori Tiket
            </CardTitle>
        </CardHeader>
        <CardContent class="px-6 pb-6 pt-1">
            <div class="flex items-center justify-between gap-3">
                <!-- Donut Chart -->
                <div class="h-[220px] w-1/2">
                    <apexchart
                        type="donut"
                        height="100%"
                        :options="categoryDonutOptions"
                        :series="categoryDonutSeries"
                    />
                </div>

                <!-- Legend Items -->
                <div class="flex w-1/2 flex-col gap-y-2.5 pr-1">
                    <div
                        v-for="(item, idx) in categoryLegendItems"
                        :key="idx"
                        class="flex items-center justify-between text-xs"
                    >
                        <div class="flex items-center gap-2">
                            <span
                                class="size-2.5 rounded-full"
                                :style="{ backgroundColor: item.color }"
                            ></span>
                            <span class="text-slate-600 dark:text-muted-foreground">
                                {{ item.name }}
                            </span>
                        </div>
                        <span class="font-semibold text-slate-800 dark:text-foreground">
                            {{ item.percentage }}
                        </span>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>

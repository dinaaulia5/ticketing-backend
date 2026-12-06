<script setup>
import { computed } from "vue";
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";

const props = defineProps({
    chartData: {
        type: Object,
        default: () => ({
            categories: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"],
            series: [10, 16, 23, 18, 28, 20, 33],
        }),
    },
});

const peakPoint = computed(() => {
    const cats = props.chartData.categories ?? [];
    const vals = props.chartData.series ?? [];
    if (!vals.length) return { index: 0, label: "", value: 0, maxAxis: 5 };

    let maxVal = 0;
    let maxIdx = 0;
    vals.forEach((v, idx) => {
        if (v >= maxVal) {
            maxVal = v;
            maxIdx = idx;
        }
    });

    return {
        index: maxIdx,
        label: cats[maxIdx] ?? "",
        value: maxVal,
        maxAxis: Math.max(5, Math.ceil(maxVal * 1.35)),
    };
});

const trendChartOptions = computed(() => {
    const peak = peakPoint.value;
    const markersSize = (props.chartData.series ?? []).map((_, idx) =>
        peak.value > 0 && idx === peak.index ? 5 : 0,
    );

    return {
        chart: {
            type: "area",
            height: 220,
            toolbar: { show: false },
            fontFamily: "inherit",
            zoom: { enabled: false },
        },
        colors: ["#06B6D4"],
        dataLabels: {
            enabled: false,
        },
        stroke: {
            curve: "smooth",
            width: 3,
        },
        fill: {
            type: "gradient",
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.45,
                opacityTo: 0.03,
                stops: [0, 95, 100],
            },
        },
        markers: {
            size: markersSize,
            colors: ["#0891B2"],
            strokeColors: "#FFFFFF",
            strokeWidth: 2,
            hover: { size: 7 },
        },
        annotations: {
            points:
                peak.value > 0
                    ? [
                          {
                              x: peak.label,
                              y: peak.value,
                              marker: {
                                  size: 5,
                                  fillColor: "#0891B2",
                                  strokeColor: "#FFFFFF",
                                  strokeWidth: 2,
                              },
                              label: {
                                  borderColor: "#0891B2",
                                  offsetY: -8,
                                  style: {
                                      color: "#FFFFFF",
                                      background: "#0891B2",
                                      fontSize: "11px",
                                      fontWeight: "600",
                                      padding: {
                                          left: 8,
                                          right: 8,
                                          top: 4,
                                          bottom: 4,
                                      },
                                  },
                                  text: `${peak.value} tiket`,
                              },
                          },
                      ]
                    : [],
        },
        grid: {
            borderColor: "#F1F5F9",
            strokeDashArray: 4,
            yaxis: { lines: { show: true } },
            xaxis: { lines: { show: false } },
            padding: { top: 0, right: 10, bottom: 0, left: 10 },
        },
        xaxis: {
            categories: props.chartData.categories,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: {
                    colors: "#94A3B8",
                    fontSize: "12px",
                    fontWeight: 500,
                },
            },
        },
        yaxis: {
            min: 0,
            max: peak.maxAxis,
            tickAmount: 4,
            labels: {
                style: {
                    colors: "#94A3B8",
                    fontSize: "12px",
                },
                formatter: (val) => Math.round(val),
            },
        },
        tooltip: {
            theme: "light",
            y: {
                formatter: (val) => `${val} tiket`,
            },
        },
    };
});

const trendChartSeries = computed(() => [
    {
        name: "Tiket",
        data: props.chartData.series,
    },
]);
</script>

<template>
    <Card
        class="rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
    >
        <CardHeader class="px-6 pt-6 pb-2">
            <CardTitle
                class="text-sm font-bold tracking-tight text-slate-800 dark:text-foreground"
            >
                Tren Tiket (7 Hari Terakhir)
            </CardTitle>
        </CardHeader>
        <CardContent class="px-6 pb-6 pt-1">
            <div class="h-[220px] w-full">
                <apexchart
                    type="area"
                    height="100%"
                    :options="trendChartOptions"
                    :series="trendChartSeries"
                />
            </div>
        </CardContent>
    </Card>
</template>

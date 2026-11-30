<script setup>
import { Head } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";

// Modular Clean Components
import DashboardBanner from "@/Pages/Dashboard/Components/DashboardBanner.vue";
import DashboardKpiCards from "@/Pages/Dashboard/Components/DashboardKpiCards.vue";
import TicketTrendCard from "@/Pages/Dashboard/Components/TicketTrendCard.vue";
import CategoryDistributionCard from "@/Pages/Dashboard/Components/CategoryDistributionCard.vue";
import SlaResolutionCard from "@/Pages/Dashboard/Components/SlaResolutionCard.vue";
import RecentTicketsCard from "@/Pages/Dashboard/Components/RecentTicketsCard.vue";
import ServiceTypeCard from "@/Pages/Dashboard/Components/ServiceTypeCard.vue";
import QuickActionsCard from "@/Pages/Dashboard/Components/QuickActionsCard.vue";

defineOptions({
    layout: AppLayout,
});

defineProps({
    pageSettings: {
        type: Object,
        default: () => ({
            title: "Dashboard",
            subtitle: "Berikut ringkasan layanan IT di PT XYZ hari ini.",
            banner: {
                title: "Selamat Datang, Dina! 👋",
                subtitle: "Berikut ringkasan layanan IT di PT XYZ hari ini.",
            },
        }),
    },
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
    trendChart: {
        type: Object,
        default: () => ({
            categories: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"],
            series: [10, 16, 23, 18, 28, 20, 33],
        }),
    },
    categoryDistribution: {
        type: Object,
        default: () => ({
            labels: ["Hardware", "Software", "Network", "Account", "Lainnya"],
            series: [32, 28, 18, 12, 10],
            total: 148,
        }),
    },
    slaRate: {
        type: Object,
        default: () => ({
            percentage: 94,
            target: 90,
        }),
    },
    serviceTypeStats: {
        type: Object,
        default: () => ({
            incident: 92,
            service_request: 56,
        }),
    },
    recentTickets: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <div class="flex w-full flex-col gap-y-6 pb-20">
        <Head title="Dashboard - Sistem Helpdesk" />

        <!-- 1. Welcome Banner -->
        <DashboardBanner :settings="pageSettings?.banner" />

        <!-- 2. Row of 5 KPI Metric Cards -->
        <DashboardKpiCards :statistics="statistics" />

        <!-- 3. Middle Section: Trend, Category Donut & SLA Gauge -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <TicketTrendCard class="lg:col-span-5" :chart-data="trendChart" />
            <CategoryDistributionCard
                class="lg:col-span-4"
                :data="categoryDistribution"
            />
            <SlaResolutionCard class="lg:col-span-3" :sla-rate="slaRate" />
        </div>

        <!-- 4. Bottom Section: Recent Tickets, Service Type & Quick Actions -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <RecentTicketsCard class="lg:col-span-5" :tickets="recentTickets" />
            <ServiceTypeCard class="lg:col-span-4" :stats="serviceTypeStats" />
            <QuickActionsCard class="lg:col-span-3" />
        </div>
    </div>
</template>

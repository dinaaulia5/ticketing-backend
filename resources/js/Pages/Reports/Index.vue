<script setup>
import { reactive, computed } from "vue";
import { Head, router } from "@inertiajs/vue3";

import AppLayout from "@/Layouts/AppLayout.vue";
import Banner from "@/Components/Banner.vue";
import BreadcrumbHeader from "@/Components/BreadcrumbHeader.vue";
import HeaderTitle from "@/Components/HeaderTitle.vue";
import EmptyState from "@/Components/EmptyState.vue";
import PaginationTable from "@/Components/Datatable/PaginationTable.vue";
import CardStat from "@/Components/CardStat.vue";

import { Button } from "@/Components/ui/button";
import { Card, CardHeader, CardContent, CardFooter } from "@/Components/ui/card";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/Components/ui/table";

import {
    IconFileAnalytics,
    IconTicket,
    IconDevices,
    IconTool,
    IconTruckDelivery,
    IconFilter,
    IconRotateClockwise,
    IconFileSpreadsheet,
    IconPrinter,
    IconSearch,
    IconCircleCheck,
    IconClock,
    IconShieldCheck,
    IconAlertCircle,
    IconCoin,
} from "@tabler/icons-vue";

import { formatToRupiah } from "@/lib/utils";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    pageSettings: {
        type: Object,
        required: true,
    },
    items: {
        type: Array,
        default: () => [],
    },
    activeTab: {
        type: String,
        default: "tickets",
    },
    reportData: {
        type: Object,
        default: () => ({
            data: [],
            meta: {},
            links: [],
        }),
    },
    statistics: {
        type: Object,
        default: () => ({}),
    },
    categories: {
        type: Array,
        default: () => [],
    },
    locations: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const reportList = computed(() => {
    return Array.isArray(props.reportData)
        ? props.reportData
        : (props.reportData?.data ?? []);
});

const meta = computed(() => props.reportData?.meta ?? {});
const links = computed(() => props.reportData?.links ?? []);

const filterForm = reactive({
    tab: props.activeTab,
    start_date: props.filters.start_date || "",
    end_date: props.filters.end_date || "",
    status: props.filters.status || "",
    priority: props.filters.priority || "",
    ticket_type: props.filters.ticket_type || "",
    category_id: props.filters.category_id || "",
    condition: props.filters.condition || "",
    location_id: props.filters.location_id || "",
    search: props.filters.search || "",
    load: props.filters.load || 15,
});

const tabs = [
    { id: "tickets", label: "Rekap Tiket Helpdesk", icon: IconTicket },
    { id: "assets", label: "Rekap Inventaris Aset IT", icon: IconDevices },
    { id: "maintenances", label: "Rekap Pemeliharaan & Servis", icon: IconTool },
    { id: "procurements", label: "Rekap Pengadaan & Approval", icon: IconTruckDelivery },
];

const switchTab = (tabId) => {
    filterForm.tab = tabId;
    filterForm.status = "";
    filterForm.priority = "";
    filterForm.ticket_type = "";
    filterForm.category_id = "";
    filterForm.condition = "";
    filterForm.location_id = "";
    filterForm.search = "";

    applyFilter();
};

const applyFilter = () => {
    router.get(route("reports.index"), filterForm, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const resetFilter = () => {
    filterForm.start_date = "";
    filterForm.end_date = "";
    filterForm.status = "";
    filterForm.priority = "";
    filterForm.ticket_type = "";
    filterForm.category_id = "";
    filterForm.condition = "";
    filterForm.location_id = "";
    filterForm.search = "";

    applyFilter();
};

const exportCsv = () => {
    const params = new URLSearchParams(filterForm).toString();
    window.location.href = `${route("reports.export")}?${params}`;
};

const openPrintView = () => {
    const params = new URLSearchParams(filterForm).toString();
    window.open(`${route("reports.print")}?${params}`, "_blank");
};
</script>

<template>
    <div class="flex w-full flex-col gap-y-6 pb-32">
        <Head title="Laporan & Rekapitulasi Eksekutif" />

        <!-- Breadcrumb -->
        <BreadcrumbHeader :items="props.items" />

        <!-- Banner -->
        <Banner
            :title="props.pageSettings.banner.title"
            :sub-title="props.pageSettings.banner.subtitle"
        />

        <!-- Tab Selection Navigation -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
            <button
                v-for="t in tabs"
                :key="t.id"
                type="button"
                @click="switchTab(t.id)"
                class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 shrink-0 border shadow-xs"
                :class="
                    filterForm.tab === t.id
                        ? 'bg-cyan-500 text-white border-cyan-500 shadow-cyan-500/20 font-bold'
                        : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:text-foreground hover:bg-slate-50 dark:hover:bg-slate-800/60'
                "
            >
                <component :is="t.icon" class="size-4" />
                <span>{{ t.label }}</span>
            </button>
        </div>

        <!-- Dynamic Statistics KPI Cards -->
        <!-- 1. TIKET KPI -->
        <div
            v-if="filterForm.tab === 'tickets'"
            class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"
        >
            <CardStat
                :data="{
                    title: 'Total Tiket Masuk',
                    icon: IconTicket,
                    background: 'bg-gradient-to-r from-cyan-500 to-blue-600',
                    iconBackground: 'bg-cyan-600/40 text-white',
                    bars: [25, 45, 30, 60, 75, 90, 100],
                }"
            >
                {{ props.statistics.total ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Tiket Selesai / Resolved',
                    icon: IconCircleCheck,
                    background: 'bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-500',
                    iconBackground: 'bg-emerald-600/40 text-white',
                }"
            >
                {{ props.statistics.resolved ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Tiket Dalam Penanganan',
                    icon: IconClock,
                    background: 'bg-gradient-to-r from-amber-400 via-amber-500 to-amber-500',
                    iconBackground: 'bg-amber-600/40 text-white',
                }"
            >
                {{ (props.statistics.open ?? 0) + (props.statistics.in_progress ?? 0) }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Kepatuhan SLA Resolusi',
                    icon: IconShieldCheck,
                    background: 'bg-gradient-to-r from-indigo-500 to-purple-600',
                    iconBackground: 'bg-indigo-600/40 text-white',
                }"
            >
                {{ props.statistics.sla_rate ?? 100 }}%
            </CardStat>
        </div>

        <!-- 2. ASET KPI -->
        <div
            v-else-if="filterForm.tab === 'assets'"
            class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"
        >
            <CardStat
                :data="{
                    title: 'Total Inventaris Aset',
                    icon: IconDevices,
                    background: 'bg-gradient-to-r from-cyan-500 to-blue-600',
                    iconBackground: 'bg-cyan-600/40 text-white',
                    bars: [30, 40, 50, 70, 80, 95, 100],
                }"
            >
                {{ props.statistics.total ?? 0 }} Unit
            </CardStat>

            <CardStat
                :data="{
                    title: 'Total Nilai Valuasi Aset',
                    icon: IconCoin,
                    background: 'bg-gradient-to-r from-emerald-500 to-teal-600',
                    iconBackground: 'bg-emerald-600/40 text-white',
                }"
            >
                {{ formatToRupiah(props.statistics.total_valuation ?? 0) }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Aset Siap Pakai (Tersedia)',
                    icon: IconCircleCheck,
                    background: 'bg-gradient-to-r from-sky-400 to-blue-500',
                    iconBackground: 'bg-sky-600/40 text-white',
                }"
            >
                {{ props.statistics.available ?? 0 }} Unit
            </CardStat>

            <CardStat
                :data="{
                    title: 'Aset Dipinjam / Servis',
                    icon: IconAlertCircle,
                    background: 'bg-gradient-to-r from-amber-400 to-orange-500',
                    iconBackground: 'bg-amber-600/40 text-white',
                }"
            >
                {{ (props.statistics.assigned ?? 0) + (props.statistics.maintenance ?? 0) }} Unit
            </CardStat>
        </div>

        <!-- 3. PEMELIHARAAN KPI -->
        <div
            v-else-if="filterForm.tab === 'maintenances'"
            class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"
        >
            <CardStat
                :data="{
                    title: 'Total Kasus Servis',
                    icon: IconTool,
                    background: 'bg-gradient-to-r from-cyan-500 to-blue-600',
                    iconBackground: 'bg-cyan-600/40 text-white',
                    bars: [20, 35, 50, 65, 80, 90, 100],
                }"
            >
                {{ props.statistics.total ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Total Realisasi Biaya',
                    icon: IconCoin,
                    background: 'bg-gradient-to-r from-emerald-500 to-teal-600',
                    iconBackground: 'bg-emerald-600/40 text-white',
                }"
            >
                {{ formatToRupiah(props.statistics.total_cost ?? 0) }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Servis Selesai Dilakukan',
                    icon: IconCircleCheck,
                    background: 'bg-gradient-to-r from-sky-400 to-blue-500',
                    iconBackground: 'bg-sky-600/40 text-white',
                }"
            >
                {{ props.statistics.completed ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Sedang Dalam Penanganan',
                    icon: IconClock,
                    background: 'bg-gradient-to-r from-amber-400 to-orange-500',
                    iconBackground: 'bg-amber-600/40 text-white',
                }"
            >
                {{ props.statistics.in_progress ?? 0 }}
            </CardStat>
        </div>

        <!-- 4. PENGADAAN KPI -->
        <div
            v-else-if="filterForm.tab === 'procurements'"
            class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"
        >
            <CardStat
                :data="{
                    title: 'Total Pengajuan Pengadaan',
                    icon: IconTruckDelivery,
                    background: 'bg-gradient-to-r from-cyan-500 to-blue-600',
                    iconBackground: 'bg-cyan-600/40 text-white',
                    bars: [20, 35, 45, 60, 75, 85, 100],
                }"
            >
                {{ props.statistics.total ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Menunggu Persetujuan',
                    icon: IconClock,
                    background: 'bg-gradient-to-r from-amber-400 via-amber-500 to-amber-500',
                    iconBackground: 'bg-amber-600/40 text-white',
                }"
            >
                {{ props.statistics.pending ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Disetujui Pengadaan',
                    icon: IconCircleCheck,
                    background: 'bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-500',
                    iconBackground: 'bg-emerald-600/40 text-white',
                }"
            >
                {{ props.statistics.approved ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Ditolak Pengadaan',
                    icon: IconAlertCircle,
                    background: 'bg-gradient-to-r from-rose-400 via-rose-500 to-rose-500',
                    iconBackground: 'bg-rose-600/40 text-white',
                }"
            >
                {{ props.statistics.rejected ?? 0 }}
            </CardStat>
        </div>

        <!-- Filter & Action Card -->
        <Card class="border border-slate-200/90 dark:border-slate-800 shadow-xs">
            <CardContent class="p-4 space-y-4">
                <div class="flex flex-col lg:flex-row items-start lg:items-end justify-between gap-4">
                    <!-- Filters Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 w-full lg:w-auto flex-1">
                        <!-- 1. Periode Mulai -->
                        <div v-if="filterForm.tab !== 'assets'" class="space-y-1.5">
                            <Label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Dari Tanggal
                            </Label>
                            <Input
                                type="date"
                                v-model="filterForm.start_date"
                                class="h-9 text-xs"
                            />
                        </div>

                        <!-- 2. Periode Selesai -->
                        <div v-if="filterForm.tab !== 'assets'" class="space-y-1.5">
                            <Label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Sampai Tanggal
                            </Label>
                            <Input
                                type="date"
                                v-model="filterForm.end_date"
                                class="h-9 text-xs"
                            />
                        </div>

                        <!-- Filter Khusus Tiket: Status -->
                        <div v-if="filterForm.tab === 'tickets'" class="space-y-1.5">
                            <Label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Status Tiket
                            </Label>
                            <select
                                v-model="filterForm.status"
                                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-xs ring-offset-background focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            >
                                <option value="">-- Semua Status --</option>
                                <option value="open">Open</option>
                                <option value="in_progress">In Progress</option>
                                <option value="pending">Pending</option>
                                <option value="resolved">Resolved</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>

                        <!-- Filter Khusus Tiket: Kategori -->
                        <div v-if="filterForm.tab === 'tickets'" class="space-y-1.5">
                            <Label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Kategori Masalah
                            </Label>
                            <select
                                v-model="filterForm.category_id"
                                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-xs ring-offset-background focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            >
                                <option value="">-- Semua Kategori --</option>
                                <option v-for="c in categories" :key="c.id" :value="c.id">
                                    {{ c.name }}
                                </option>
                            </select>
                        </div>

                        <!-- Filter Khusus Aset: Kategori -->
                        <div v-if="filterForm.tab === 'assets'" class="space-y-1.5">
                            <Label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Kategori Aset
                            </Label>
                            <select
                                v-model="filterForm.category_id"
                                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-xs ring-offset-background focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            >
                                <option value="">-- Semua Kategori --</option>
                                <option v-for="c in categories" :key="c.id" :value="c.id">
                                    {{ c.name }}
                                </option>
                            </select>
                        </div>

                        <!-- Filter Khusus Aset: Status -->
                        <div v-if="filterForm.tab === 'assets'" class="space-y-1.5">
                            <Label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Status Aset
                            </Label>
                            <select
                                v-model="filterForm.status"
                                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-xs ring-offset-background focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            >
                                <option value="">-- Semua Status --</option>
                                <option value="available">Tersedia (Gudang)</option>
                                <option value="assigned">Dipinjam Karyawan</option>
                                <option value="maintenance">Dalam Perawatan</option>
                                <option value="disposed">Dihentikan (Afkir)</option>
                            </select>
                        </div>

                        <!-- Filter Khusus Aset: Kondisi -->
                        <div v-if="filterForm.tab === 'assets'" class="space-y-1.5">
                            <Label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Kondisi Fisik
                            </Label>
                            <select
                                v-model="filterForm.condition"
                                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-xs ring-offset-background focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            >
                                <option value="">-- Semua Kondisi --</option>
                                <option value="good">🟢 Baik / Normal</option>
                                <option value="fair">🟡 Cukup</option>
                                <option value="damaged">🔴 Rusak</option>
                            </select>
                        </div>

                        <!-- Filter Khusus Servis: Status -->
                        <div v-if="filterForm.tab === 'maintenances'" class="space-y-1.5">
                            <Label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Status Servis
                            </Label>
                            <select
                                v-model="filterForm.status"
                                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-xs ring-offset-background focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            >
                                <option value="">-- Semua Status --</option>
                                <option value="in_progress">Dalam Penanganan</option>
                                <option value="completed">Selesai Diperbaiki</option>
                            </select>
                        </div>

                        <!-- Filter Khusus Pengadaan: Status -->
                        <div v-if="filterForm.tab === 'procurements'" class="space-y-1.5">
                            <Label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Status Approval
                            </Label>
                            <select
                                v-model="filterForm.status"
                                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-xs ring-offset-background focus:outline-none focus:ring-2 focus:ring-cyan-500"
                            >
                                <option value="">-- Semua Status --</option>
                                <option value="pending">Menunggu Persetujuan</option>
                                <option value="approved">Disetujui Pengadaan</option>
                                <option value="rejected">Ditolak Pengadaan</option>
                            </select>
                        </div>

                        <!-- Search Box -->
                        <div class="space-y-1.5">
                            <Label class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Cari Kata Kunci
                            </Label>
                            <div class="relative">
                                <IconSearch class="absolute left-2.5 top-2.5 size-4 text-muted-foreground" />
                                <Input
                                    v-model="filterForm.search"
                                    placeholder="Cari kode, nomor, atau nama..."
                                    class="h-9 pl-8 text-xs"
                                    @keydown.enter="applyFilter"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-2 shrink-0 self-end">
                        <Button
                            variant="outline"
                            size="sm"
                            class="h-9 text-xs"
                            @click="resetFilter"
                            title="Reset Filter"
                        >
                            <IconRotateClockwise class="size-3.5 mr-1" />
                            Reset
                        </Button>

                        <Button
                            variant="default"
                            size="sm"
                            class="h-9 text-xs bg-slate-900 hover:bg-slate-800 text-white dark:bg-slate-100 dark:text-slate-900"
                            @click="applyFilter"
                        >
                            <IconFilter class="size-3.5 mr-1" />
                            Filter Data
                        </Button>

                        <!-- Tombol Export Excel / CSV -->
                        <Button
                            variant="outline"
                            size="sm"
                            class="h-9 text-xs text-emerald-700 dark:text-emerald-400 border-emerald-300 dark:border-emerald-800 hover:bg-emerald-50 dark:hover:bg-emerald-950/40"
                            @click="exportCsv"
                            title="Download File CSV/Excel"
                        >
                            <IconFileSpreadsheet class="size-4 mr-1 text-emerald-600" />
                            Ekspor CSV
                        </Button>

                        <!-- Tombol Cetak Dokumen PDF Resmi -->
                        <Button
                            variant="cyan"
                            size="sm"
                            class="h-9 text-xs"
                            @click="openPrintView"
                            title="Buka Cetak Dokumen Resmi"
                        >
                            <IconPrinter class="size-4 mr-1" />
                            Cetak Laporan
                        </Button>
                    </div>
                </div>
            </CardContent>
        </Card>

        <!-- Main Card Data Table -->
        <Card class="overflow-hidden border border-slate-200/90 dark:border-slate-800 shadow-xs">
            <CardHeader class="p-0">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-y-2 p-4 border-b">
                    <HeaderTitle
                        :title="tabs.find((t) => t.id === filterForm.tab)?.label || 'Rekapitulasi Data'"
                        subtitle="Tabel data hasil rekonsiliasi berdasarkan parameter filter aktif."
                        :icon="tabs.find((t) => t.id === filterForm.tab)?.icon || IconFileAnalytics"
                    />

                    <span class="text-xs font-semibold text-muted-foreground bg-muted/60 px-3 py-1 rounded-full">
                        Total Ditemukan: {{ meta.total ?? reportList.length }} Data
                    </span>
                </div>
            </CardHeader>

            <CardContent class="p-0 [&_td]:whitespace-nowrap [&_td]:px-6 [&_th]:px-6">
                <!-- Empty State -->
                <EmptyState
                    v-if="reportList.length === 0"
                    :icon="IconFileAnalytics"
                    title="Tidak Ada Data Rekapitulasi"
                    subtitle="Tidak ditemukan data yang sesuai dengan kriteria filter atau rentang tanggal yang dipilih."
                />

                <!-- 1. TABEL TIKET HELPDESK -->
                <div v-else-if="filterForm.tab === 'tickets'" class="w-full overflow-x-auto">
                    <Table class="w-full">
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-12">#</TableHead>
                                <TableHead class="font-bold">No. Tiket</TableHead>
                                <TableHead class="font-bold">Judul & Masalah</TableHead>
                                <TableHead class="font-bold">Kategori</TableHead>
                                <TableHead class="font-bold">Pelapor</TableHead>
                                <TableHead class="font-bold text-center">Prioritas</TableHead>
                                <TableHead class="font-bold text-center">Status</TableHead>
                                <TableHead class="font-bold text-center">Kepatuhan SLA</TableHead>
                                <TableHead class="font-bold">Tanggal Dibuat</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="(item, index) in reportList"
                                :key="item.id"
                                class="hover:bg-muted/40 transition-colors"
                            >
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ index + 1 + ((meta.current_page ?? 1) - 1) * (meta.per_page ?? 15) }}
                                </TableCell>
                                <TableCell class="font-mono text-xs font-semibold text-cyan-600 dark:text-cyan-400">
                                    {{ item.ticket_number }}
                                </TableCell>
                                <TableCell class="max-w-xs whitespace-normal">
                                    <span class="font-medium text-foreground block text-xs line-clamp-1">
                                        {{ item.title }}
                                    </span>
                                </TableCell>
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ item.category?.name || "-" }}
                                </TableCell>
                                <TableCell class="text-xs font-medium">
                                    {{ item.user?.name || "-" }}
                                </TableCell>
                                <TableCell class="text-center">
                                    <span
                                        class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold uppercase"
                                        :class="{
                                            'bg-rose-500/10 text-rose-600': item.priority === 'urgent' || item.priority === 'high',
                                            'bg-amber-500/10 text-amber-600': item.priority === 'medium',
                                            'bg-slate-500/10 text-slate-600': item.priority === 'low' || item.priority === 'normal',
                                        }"
                                    >
                                        {{ item.priority || "NORMAL" }}
                                    </span>
                                </TableCell>
                                <TableCell class="text-center">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                        :class="{
                                            'bg-emerald-500/10 text-emerald-600': item.status === 'resolved' || item.status === 'closed',
                                            'bg-amber-500/10 text-amber-600': item.status === 'in_progress',
                                            'bg-cyan-500/10 text-cyan-600': item.status === 'open',
                                            'bg-slate-500/10 text-slate-600': item.status === 'pending',
                                        }"
                                    >
                                        {{ item.status }}
                                    </span>
                                </TableCell>
                                <TableCell class="text-center">
                                    <span
                                        v-if="item.sla_tracking"
                                        class="inline-flex rounded-md px-2 py-0.5 text-[11px] font-semibold"
                                        :class="{
                                            'bg-emerald-500/10 text-emerald-600': item.sla_tracking.status === 'achieved',
                                            'bg-rose-500/10 text-rose-600': item.sla_tracking.status === 'breached',
                                            'bg-slate-500/10 text-slate-600': item.sla_tracking.status === 'running' || item.sla_tracking.status === 'paused',
                                        }"
                                    >
                                        {{ item.sla_tracking.status === 'achieved' ? 'Tepat Waktu' : (item.sla_tracking.status === 'breached' ? 'Terlambat' : 'Diproses') }}
                                    </span>
                                    <span v-else class="text-[11px] text-muted-foreground">-</span>
                                </TableCell>
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ item.created_at ? new Date(item.created_at).toLocaleDateString("id-ID") : "-" }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>

                <!-- 2. TABEL ASET IT -->
                <div v-else-if="filterForm.tab === 'assets'" class="w-full overflow-x-auto">
                    <Table class="w-full">
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-12">#</TableHead>
                                <TableHead class="font-bold">Kode Aset</TableHead>
                                <TableHead class="font-bold">Nama Perangkat</TableHead>
                                <TableHead class="font-bold">Kategori</TableHead>
                                <TableHead class="font-bold">Merk & Model</TableHead>
                                <TableHead class="font-bold">Lokasi</TableHead>
                                <TableHead class="font-bold text-center">Kondisi</TableHead>
                                <TableHead class="font-bold text-center">Status</TableHead>
                                <TableHead class="font-bold text-right">Nilai Pembelian</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="(item, index) in reportList"
                                :key="item.id"
                                class="hover:bg-muted/40 transition-colors"
                            >
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ index + 1 + ((meta.current_page ?? 1) - 1) * (meta.per_page ?? 15) }}
                                </TableCell>
                                <TableCell class="font-mono text-xs font-semibold text-cyan-600 dark:text-cyan-400">
                                    {{ item.asset_code }}
                                </TableCell>
                                <TableCell class="font-medium text-xs text-foreground">
                                    {{ item.name }}
                                </TableCell>
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ item.category?.name || "-" }}
                                </TableCell>
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ item.brand || "-" }} {{ item.model || "" }}
                                </TableCell>
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ item.location?.location_name || "-" }}
                                </TableCell>
                                <TableCell class="text-center">
                                    <span
                                        class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold"
                                        :class="{
                                            'bg-emerald-500/10 text-emerald-600': item.condition === 'good',
                                            'bg-amber-500/10 text-amber-600': item.condition === 'fair',
                                            'bg-rose-500/10 text-rose-600': item.condition === 'damaged',
                                        }"
                                    >
                                        {{ { good: "Baik", fair: "Cukup", damaged: "Rusak" }[item.condition] || item.condition }}
                                    </span>
                                </TableCell>
                                <TableCell class="text-center">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                        :class="{
                                            'bg-cyan-500/10 text-cyan-600': item.status === 'available',
                                            'bg-blue-500/10 text-blue-600': item.status === 'assigned',
                                            'bg-amber-500/10 text-amber-600': item.status === 'maintenance',
                                            'bg-slate-500/10 text-slate-600': item.status === 'disposed',
                                        }"
                                    >
                                        {{ { available: "Tersedia", assigned: "Dipinjam", maintenance: "Perawatan", disposed: "Afkir" }[item.status] || item.status }}
                                    </span>
                                </TableCell>
                                <TableCell class="text-xs font-medium text-right font-mono">
                                    {{ formatToRupiah(item.purchase_price) }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>

                <!-- 3. TABEL PEMELIHARAAN & SERVIS -->
                <div v-else-if="filterForm.tab === 'maintenances'" class="w-full overflow-x-auto">
                    <Table class="w-full">
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-12">#</TableHead>
                                <TableHead class="font-bold">Aset Terkait</TableHead>
                                <TableHead class="font-bold">Judul Pemeliharaan</TableHead>
                                <TableHead class="font-bold">Teknisi / Vendor</TableHead>
                                <TableHead class="font-bold text-center">Tipe Servis</TableHead>
                                <TableHead class="font-bold text-center">Status</TableHead>
                                <TableHead class="font-bold text-right">Biaya Realisasi</TableHead>
                                <TableHead class="font-bold">Tgl Pelaksanaan</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="(item, index) in reportList"
                                :key="item.id"
                                class="hover:bg-muted/40 transition-colors"
                            >
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ index + 1 + ((meta.current_page ?? 1) - 1) * (meta.per_page ?? 15) }}
                                </TableCell>
                                <TableCell>
                                    <div class="flex flex-col">
                                        <span class="font-mono text-xs font-semibold text-cyan-600 dark:text-cyan-400">
                                            {{ item.asset?.asset_code || "-" }}
                                        </span>
                                        <span class="text-xs text-muted-foreground line-clamp-1">
                                            {{ item.asset?.name || "-" }}
                                        </span>
                                    </div>
                                </TableCell>
                                <TableCell class="text-xs font-medium max-w-xs whitespace-normal">
                                    {{ item.title }}
                                </TableCell>
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ item.vendor_name || (item.performed_by?.name ?? "Internal IT") }}
                                </TableCell>
                                <TableCell class="text-center">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold bg-slate-500/10 text-slate-600">
                                        {{ item.maintenance_type || "Korektif" }}
                                    </span>
                                </TableCell>
                                <TableCell class="text-center">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                        :class="{
                                            'bg-emerald-500/10 text-emerald-600': item.status === 'completed',
                                            'bg-amber-500/10 text-amber-600': item.status === 'in_progress',
                                        }"
                                    >
                                        {{ item.status === 'completed' ? 'Selesai' : 'Dalam Pengerjaan' }}
                                    </span>
                                </TableCell>
                                <TableCell class="text-xs font-medium text-right font-mono">
                                    {{ formatToRupiah(item.cost) }}
                                </TableCell>
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ item.start_date ? new Date(item.start_date).toLocaleDateString("id-ID") : "-" }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>

                <!-- 4. TABEL PENGADAAN -->
                <div v-else-if="filterForm.tab === 'procurements'" class="w-full overflow-x-auto">
                    <Table class="w-full">
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-12">#</TableHead>
                                <TableHead class="font-bold">No. Permintaan</TableHead>
                                <TableHead class="font-bold">Kebutuhan Perangkat</TableHead>
                                <TableHead class="font-bold">Rujukan Tiket</TableHead>
                                <TableHead class="font-bold">Pemohon</TableHead>
                                <TableHead class="font-bold text-center">Status</TableHead>
                                <TableHead class="font-bold">Diverifikasi Oleh</TableHead>
                                <TableHead class="font-bold">Tgl Pengajuan</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="(item, index) in reportList"
                                :key="item.id"
                                class="hover:bg-muted/40 transition-colors"
                            >
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ index + 1 + ((meta.current_page ?? 1) - 1) * (meta.per_page ?? 15) }}
                                </TableCell>
                                <TableCell class="font-mono text-xs font-semibold text-cyan-600 dark:text-cyan-400">
                                    {{ item.request_number }}
                                </TableCell>
                                <TableCell class="text-xs font-medium max-w-xs whitespace-normal">
                                    {{ item.title }}
                                </TableCell>
                                <TableCell class="text-xs text-muted-foreground font-mono">
                                    {{ item.ticket ? `[${item.ticket.ticket_number}]` : "Pengajuan Divisi" }}
                                </TableCell>
                                <TableCell class="text-xs font-medium">
                                    {{ item.requested_by?.name || "-" }}
                                </TableCell>
                                <TableCell class="text-center">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                        :class="{
                                            'bg-amber-500/10 text-amber-600': item.status === 'pending',
                                            'bg-emerald-500/10 text-emerald-600': item.status === 'approved',
                                            'bg-rose-500/10 text-rose-600': item.status === 'rejected',
                                        }"
                                    >
                                        {{ { pending: "Menunggu Approval", approved: "Disetujui", rejected: "Ditolak" }[item.status] || item.status }}
                                    </span>
                                </TableCell>
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ item.latest_approval?.approver?.name || "Belum Diverifikasi" }}
                                </TableCell>
                                <TableCell class="text-xs text-muted-foreground">
                                    {{ item.created_at ? new Date(item.created_at).toLocaleDateString("id-ID") : "-" }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </CardContent>

            <!-- Table Pagination -->
            <CardFooter
                v-if="reportList.length > 0"
                class="flex w-full flex-col items-center justify-between gap-y-2 border-t py-3 lg:flex-row"
            >
                <p class="text-sm text-muted-foreground">
                    Menampilkan
                    <span class="font-medium text-cyan-600">
                        {{ meta.from ?? 1 }}
                    </span>
                    sampai
                    <span class="font-medium text-cyan-600">
                        {{ meta.to ?? reportList.length }}
                    </span>
                    dari
                    <span class="font-medium">
                        {{ meta.total ?? reportList.length }}
                    </span>
                    data
                </p>

                <div class="overflow-x-auto">
                    <PaginationTable
                        v-if="meta.has_pages"
                        :meta="meta"
                        :links="links"
                    />
                </div>
            </CardFooter>
        </Card>
    </div>
</template>

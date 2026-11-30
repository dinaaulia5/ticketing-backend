<script setup>
import { ref } from "vue";
import { Head } from "@inertiajs/vue3";

import AppLayout from "@/Layouts/AppLayout.vue";
import Banner from "@/Components/Banner.vue";
import BreadcrumbHeader from "@/Components/BreadcrumbHeader.vue";
import HeaderTitle from "@/Components/HeaderTitle.vue";

import { Button } from "@/Components/ui/button";
import { Card, CardHeader } from "@/Components/ui/card";
import {
    IconTool,
    IconPlus,
    IconClockCheck,
    IconCircleCheck,
    IconCurrencyDollar,
} from "@tabler/icons-vue";

import MaintenanceTab from "../Tabs/MaintenanceTab.vue";
import CreateModalMaintenance from "./Create.vue";
import CompleteModalMaintenance from "./CompleteModal.vue";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    maintenances: {
        type: Object,
        default: () => ({
            data: [],
            meta: {},
            links: [],
        }),
    },
    statistics: {
        type: Object,
        default: () => ({
            in_progress: 0,
            completed: 0,
            total_cost_formatted: "Rp 0",
        }),
    },
    allAssets: {
        type: Array,
        default: () => [],
    },
    tickets: {
        type: Array,
        default: () => [],
    },
    pageSettings: {
        type: Object,
        required: true,
    },
    items: {
        type: Array,
        default: () => [],
    },
    state: {
        type: Object,
        default: () => ({}),
    },
});

const showMaintenanceModal = ref(false);
const showCompleteMaintenanceModal = ref(false);
const selectedMaintenance = ref(null);

const openMaintenanceModal = () => {
    showMaintenanceModal.value = true;
};

const openCompleteMaintenanceModal = (maintenance) => {
    selectedMaintenance.value = maintenance;
    showCompleteMaintenanceModal.value = true;
};
</script>

<template>
    <div class="flex w-full flex-col gap-y-6 pb-32">
        <Head title="Pemeliharaan & Servis Aset" />

        <!-- Breadcrumb -->
        <BreadcrumbHeader :items="props.items" />

        <!-- Banner -->
        <Banner
            :title="props.pageSettings.banner.title || 'Pemeliharaan & Servis Aset'"
            :sub-title="props.pageSettings.banner.subtitle || 'Pantau status perbaikan, pemeliharaan berkala, dan akumulasi biaya servis inventaris IT.'"
        />

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- 1. Sedang Dalam Perbaikan -->
            <Card class="border border-slate-200/90 dark:border-slate-800 p-4 bg-white dark:bg-slate-900 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-muted-foreground font-medium">Sedang Diservis (Aktif)</p>
                        <h3 class="text-2xl font-bold text-amber-500 mt-1">{{ props.statistics.in_progress }} <span class="text-xs font-normal text-muted-foreground">Perangkat</span></h3>
                    </div>
                    <div class="flex size-10 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
                        <IconClockCheck class="size-5" />
                    </div>
                </div>
            </Card>

            <!-- 2. Selesai Diperbaiki -->
            <Card class="border border-slate-200/90 dark:border-slate-800 p-4 bg-white dark:bg-slate-900 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-muted-foreground font-medium">Selesai Diperbaiki</p>
                        <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ props.statistics.completed }} <span class="text-xs font-normal text-muted-foreground">Riwayat</span></h3>
                    </div>
                    <div class="flex size-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                        <IconCircleCheck class="size-5" />
                    </div>
                </div>
            </Card>

            <!-- 3. Total Biaya Servis Bulan Ini -->
            <Card class="border border-slate-200/90 dark:border-slate-800 p-4 bg-white dark:bg-slate-900 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-muted-foreground font-medium">Biaya Servis Bulan Ini</p>
                        <h3 class="text-2xl font-bold text-cyan-600 dark:text-cyan-400 mt-1">{{ props.statistics.total_cost_formatted }}</h3>
                    </div>
                    <div class="flex size-10 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
                        <IconCurrencyDollar class="size-5" />
                    </div>
                </div>
            </Card>
        </div>

        <!-- Main Card -->
        <Card class="overflow-hidden">
            <CardHeader class="p-0">
                <div class="flex flex-col items-start justify-between gap-y-4 p-4 lg:flex-row lg:items-center">
                    <HeaderTitle
                        title="Log Pemeliharaan & Perbaikan"
                        sub-title="Pencatatan riwayat servis berkala, perbaikan kendala, dan klaim garansi perangkat IT."
                        :icon="IconTool"
                    />

                    <!-- Tombol Catat Perawatan -->
                    <Button
                        variant="cyan"
                        size="xl"
                        @click="openMaintenanceModal"
                    >
                        <IconPlus class="size-4" />
                        Catat Perawatan
                    </Button>
                </div>
            </CardHeader>

            <!-- Table Perawatan -->
            <MaintenanceTab
                :maintenances="props.maintenances"
                :state="props.state"
                @complete="openCompleteMaintenanceModal"
            />
        </Card>

        <!-- Modals -->
        <CreateModalMaintenance
            v-model:open="showMaintenanceModal"
            :all-assets="props.allAssets"
            :tickets="props.tickets"
        />

        <CompleteModalMaintenance
            v-model:open="showCompleteMaintenanceModal"
            :maintenance="selectedMaintenance"
        />
    </div>
</template>

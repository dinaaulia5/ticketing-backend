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
    IconArrowsExchange,
    IconUserPlus,
    IconDeviceDesktop,
    IconCheck,
    IconPackage,
} from "@tabler/icons-vue";

import AssignmentTab from "../Tabs/AssignmentTab.vue";
import CreateModalAssignment from "./Create.vue";
import ReturnModalAssignment from "./ReturnModal.vue";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    assignments: {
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
            active: 0,
            returned: 0,
            available: 0,
        }),
    },
    availableAssets: {
        type: Array,
        default: () => [],
    },
    employees: {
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

const showAssignmentModal = ref(false);
const showReturnModal = ref(false);
const selectedAssignment = ref(null);

const openAssignmentModal = () => {
    showAssignmentModal.value = true;
};

const openReturnModal = (assignment) => {
    selectedAssignment.value = assignment;
    showReturnModal.value = true;
};
</script>

<template>
    <div class="flex w-full flex-col gap-y-6 pb-32">
        <Head title="Alokasi & Peminjaman Aset" />

        <!-- Breadcrumb -->
        <BreadcrumbHeader :items="props.items" />

        <!-- Banner -->
        <Banner
            :title="props.pageSettings.banner.title || 'Alokasi & Peminjaman Aset'"
            :sub-title="props.pageSettings.banner.subtitle || 'Kelola serah terima perangkat IT kepada karyawan dan riwayat pengembalian ke gudang.'"
        />

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- 1. Aset Aktif Dipinjam -->
            <Card class="border border-slate-200/90 dark:border-slate-800 p-4 bg-white dark:bg-slate-900 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-muted-foreground font-medium">Sedang Dipinjam Karyawan</p>
                        <h3 class="text-2xl font-bold text-foreground mt-1">{{ props.statistics.active }} <span class="text-xs font-normal text-muted-foreground">Unit</span></h3>
                    </div>
                    <div class="flex size-10 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
                        <IconDeviceDesktop class="size-5" />
                    </div>
                </div>
            </Card>

            <!-- 2. Telah Dikembalikan -->
            <Card class="border border-slate-200/90 dark:border-slate-800 p-4 bg-white dark:bg-slate-900 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-muted-foreground font-medium">Total Selesai / Dikembalikan</p>
                        <h3 class="text-2xl font-bold text-foreground mt-1">{{ props.statistics.returned }} <span class="text-xs font-normal text-muted-foreground">Riwayat</span></h3>
                    </div>
                    <div class="flex size-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                        <IconCheck class="size-5" />
                    </div>
                </div>
            </Card>

            <!-- 3. Stok Siap Pakai di Gudang -->
            <Card class="border border-slate-200/90 dark:border-slate-800 p-4 bg-white dark:bg-slate-900 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-muted-foreground font-medium">Stok Tersedia (Ready Stock)</p>
                        <h3 class="text-2xl font-bold text-cyan-600 dark:text-cyan-400 mt-1">{{ props.statistics.available }} <span class="text-xs font-normal text-muted-foreground">Unit Siap Pakai</span></h3>
                    </div>
                    <div class="flex size-10 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
                        <IconPackage class="size-5" />
                    </div>
                </div>
            </Card>
        </div>

        <!-- Main Card -->
        <Card class="overflow-hidden">
            <CardHeader class="p-0">
                <div class="flex flex-col items-start justify-between gap-y-4 p-4 lg:flex-row lg:items-center">
                    <HeaderTitle
                        title="Daftar Alokasi & Peminjaman"
                        sub-title="Data serah terima perangkat IT kepada karyawan aktif perusahaan."
                        :icon="IconArrowsExchange"
                    />

                    <!-- Tombol Tambah Penugasan -->
                    <Button
                        variant="cyan"
                        size="xl"
                        @click="openAssignmentModal"
                    >
                        <IconUserPlus class="size-4" />
                        Serah Terima Aset
                    </Button>
                </div>
            </CardHeader>

            <!-- Table Penugasan -->
            <AssignmentTab
                :assignments="props.assignments"
                :state="props.state"
                @return="openReturnModal"
            />
        </Card>

        <!-- Modals -->
        <CreateModalAssignment
            v-model:open="showAssignmentModal"
            :available-assets="props.availableAssets"
            :employees="props.employees"
        />

        <ReturnModalAssignment
            v-model:open="showReturnModal"
            :assignment="selectedAssignment"
        />
    </div>
</template>

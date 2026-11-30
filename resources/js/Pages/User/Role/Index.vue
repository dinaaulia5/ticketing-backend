<script setup>
import { reactive, ref, computed } from "vue";
import { Head, Link, router } from "@inertiajs/vue3";

import AppLayout from "@/Layouts/AppLayout.vue";
import Banner from "@/Components/Banner.vue";
import BreadcrumbHeader from "@/Components/BreadcrumbHeader.vue";
import HeaderTitle from "@/Components/HeaderTitle.vue";
import CardStat from "@/Components/CardStat.vue";
import { Button } from "@/Components/ui/button";

import {
    Card,
    CardHeader,
} from "@/Components/ui/card";

import {
    IconArrowsDownUp,
    IconPencil,
    IconPlus,
    IconShield,
    IconShieldCheck,
    IconTrash,
    IconKey,
    IconLock,
    IconUsers,
} from "@tabler/icons-vue";

import Create from "./Create.vue";
import RoleTab from "./Components/RoleTab.vue";
import PermissionTab from "./Components/PermissionTab.vue";
import AccessTab from "./Components/AccessTab.vue";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    roles: Object,
    permissions: Object,
    statistics: {
        type: Object,
        default: () => ({
            total_roles: 0,
            active_roles: 0,
            total_permissions: 0,
            assigned_users: 0,
        }),
    },
    defaultTab: {
        type: String,
        default: "role",
    },
    pageSettings: Object,
    items: Array,
    state: Object,
});

/*
|--------------------------------------------------------------------------
| Active Tab
|--------------------------------------------------------------------------
*/

const activeTab = ref(props.defaultTab ?? "role");

/*
|--------------------------------------------------------------------------
| Role Modal
|--------------------------------------------------------------------------
*/

const openModal = ref(false);
const modalMode = ref("create");
const selectedRole = ref(null);

const openCreateRoleModal = () => {
    modalMode.value = "create";
    selectedRole.value = null;
    openModal.value = true;
};

const openEditRoleModal = (role) => {
    modalMode.value = "edit";
    selectedRole.value = role;
    openModal.value = true;
};
</script>

<template>
    <div class="flex flex-col w-full gap-y-6 pb-32">
        <Head title="Hak Akses & Peran - Sistem Helpdesk" />

        <!-- Breadcrumb -->
        <BreadcrumbHeader :items="items" />

        <!-- Banner -->
        <Banner
            :title="pageSettings?.banner?.title ?? pageSettings?.title ?? 'Master Peran & Izin Akses'"
            :sub-title="pageSettings?.banner?.subtitle ?? pageSettings?.subtitle ?? 'Kelola hak akses dan peran jabatan dalam sistem.'"
        />

        <!-- KPI Statistics Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <CardStat
                :data="{
                    title: 'Total Peran (Roles)',
                    icon: IconShield,
                    background: 'bg-gradient-to-r from-cyan-500 to-blue-600',
                    iconBackground: 'bg-cyan-600/40 text-white',
                    bars: [25, 40, 55, 70, 85, 95, 100],
                }"
            >
                {{ props.statistics?.total_roles ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Peran Aktif',
                    icon: IconShieldCheck,
                    background: 'bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-500',
                    iconBackground: 'bg-emerald-600/40 text-white',
                }"
            >
                {{ props.statistics?.active_roles ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Total Izin Akses',
                    icon: IconKey,
                    background: 'bg-gradient-to-r from-sky-400 to-blue-500',
                    iconBackground: 'bg-sky-600/40 text-white',
                }"
            >
                {{ props.statistics?.total_permissions ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Pengguna Berperan',
                    icon: IconUsers,
                    background: 'bg-gradient-to-r from-purple-500 to-indigo-600',
                    iconBackground: 'bg-purple-600/40 text-white',
                }"
            >
                {{ props.statistics?.assigned_users ?? 0 }}
            </CardStat>
        </div>

        <!-- Navigation Tabs Switcher -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
            <button
                type="button"
                @click="activeTab = 'role'"
                class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 shrink-0 border shadow-xs"
                :class="
                    activeTab === 'role'
                        ? 'bg-cyan-500 text-white border-cyan-500 shadow-cyan-500/20 font-bold'
                        : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:text-foreground hover:bg-slate-50 dark:hover:bg-slate-800/60'
                "
            >
                <IconShield class="size-4" />
                <span>Peran Jabatan (Roles)</span>
            </button>

            <button
                type="button"
                @click="activeTab = 'permission'"
                class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 shrink-0 border shadow-xs"
                :class="
                    activeTab === 'permission'
                        ? 'bg-cyan-500 text-white border-cyan-500 shadow-cyan-500/20 font-bold'
                        : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:text-foreground hover:bg-slate-50 dark:hover:bg-slate-800/60'
                "
            >
                <IconKey class="size-4" />
                <span>Izin Akses (Permissions)</span>
            </button>

            <button
                type="button"
                @click="activeTab = 'access'"
                class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 shrink-0 border shadow-xs"
                :class="
                    activeTab === 'access'
                        ? 'bg-cyan-500 text-white border-cyan-500 shadow-cyan-500/20 font-bold'
                        : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:text-foreground hover:bg-slate-50 dark:hover:bg-slate-800/60'
                "
            >
                <IconLock class="size-4" />
                <span>Matriks Hak Akses (RBAC)</span>
            </button>
        </div>

        <!-- Main Card -->
        <Card class="overflow-hidden border border-slate-200/90 dark:border-slate-800 shadow-xs">
            <CardHeader class="p-0">
                <div
                    class="flex flex-col items-start justify-between p-4 gap-y-4 lg:flex-row lg:items-center"
                >
                    <HeaderTitle
                        :title="activeTab === 'role' ? 'Data Peran Jabatan' : activeTab === 'permission' ? 'Data Izin Akses' : 'Pengaturan Matriks Akses (RBAC)'"
                        :sub-title="activeTab === 'role' ? 'Kelola daftar peran dan jabatan dalam sistem helpdesk.' : activeTab === 'permission' ? 'Daftar izin operasional yang terdaftar pada sistem.' : 'Tentukan izin akses yang diizinkan untuk setiap peran.'"
                        :icon="activeTab === 'role' ? IconShield : activeTab === 'permission' ? IconKey : IconLock"
                    />

                    <Button
                        v-if="activeTab === 'role'"
                        variant="cyan"
                        size="xl"
                        @click="openCreateRoleModal"
                    >
                        <IconPlus class="size-4" />
                        Tambah Peran Baru
                    </Button>
                </div>
            </CardHeader>

            <!-- ========================================= -->
            <!-- TAB PERAN -->
            <!-- ========================================= -->
            <RoleTab
                v-if="activeTab === 'role'"
                :roles="props.roles"
                :state="props.state"
                @edit="openEditRoleModal"
            />

            <!-- ========================================= -->
            <!-- TAB IZIN -->
            <!-- ========================================= -->
            <PermissionTab
                v-if="activeTab === 'permission'"
                :permissions="props.permissions"
                :state="props.state"
            />

            <!-- ========================================= -->
            <!-- TAB HAK AKSES -->
            <!-- ========================================= -->
            <AccessTab
                v-if="activeTab === 'access'"
                :roles="props.roles"
            />
        </Card>

        <!-- Modal Tambah & Edit Peran -->
        <Create
            v-model:open="openModal"
            :mode="modalMode"
            :role="selectedRole"
        />
    </div>
</template>

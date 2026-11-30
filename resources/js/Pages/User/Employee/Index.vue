<script setup>
import { reactive, ref, computed } from "vue";
import { Head, router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import Banner from "@/Components/Banner.vue";
import BreadcrumbHeader from "@/Components/BreadcrumbHeader.vue";
import HeaderTitle from "@/Components/HeaderTitle.vue";
import Filter from "@/Components/Datatable/Filter.vue";
import ShowFilter from "@/Components/Datatable/ShowFilter.vue";
import AlertAction from "@/Components/AlertAction.vue";
import EmptyState from "@/Components/EmptyState.vue";
import PaginationTable from "@/Components/Datatable/PaginationTable.vue";
import { Button } from "@/Components/ui/button";
import { Badge } from "@/Components/ui/badge";

import {
    Card,
    CardContent,
    CardHeader,
} from "@/Components/ui/card";

import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/Components/ui/table";

import {
    IconArrowsDownUp,
    IconPencil,
    IconPlus,
    IconTrash,
    IconBriefcase,
} from "@tabler/icons-vue";

import { deleteAction, formatDateIndo } from "@/lib/utils";
import CreateModalEmployee from "./Create.vue";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    employees: {
        type: Object,
        default: () => ({
            data: [],
            meta: {},
            links: [],
        }),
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

const employees = computed(() => props.employees?.data ?? []);
const meta = computed(() => props.employees?.meta ?? {});
const links = computed(() => props.employees?.links ?? []);

const params = reactive({
    page: props.state.page ?? 1,
    search: props.state.search ?? "",
    load: props.state.load ?? 10,
    field: props.state.field ?? "created_at",
    direction: props.state.direction ?? "desc",
});

const onSortTable = (field) => {
    if (params.field === field) {
        params.direction = params.direction === "asc" ? "desc" : "asc";
    } else {
        params.field = field;
        params.direction = "asc";
    }

    router.get(route("employees.index"), params, {
        preserveState: true,
        preserveScroll: true,
        only: ["employees"],
    });
};

const openModal = ref(false);
const modalMode = ref("create");
const selectedEmployee = ref(null);

const openCreateModal = () => {
    modalMode.value = "create";
    selectedEmployee.value = null;
    openModal.value = true;
};

const openEditModal = (emp) => {
    modalMode.value = "edit";
    selectedEmployee.value = emp;
    openModal.value = true;
};

const handleDelete = (id) => {
    deleteAction(route("employees.destroy", id), "Karyawan");
};

const getStatusBadge = (status) => {
    switch (status) {
        case "active":
            return { label: "Aktif", class: "bg-emerald-100 text-emerald-700 hover:bg-emerald-100 border-0" };
        case "suspend":
            return { label: "Suspend", class: "bg-rose-100 text-rose-700 hover:bg-rose-100 border-0" };
        default:
            return { label: "Nonaktif", class: "bg-slate-100 text-slate-700 hover:bg-slate-100 border-0" };
    }
};
</script>

<template>
    <div class="flex flex-col w-full gap-y-6 pb-20">
        <Head title="Master Karyawan - Sistem Helpdesk" />

        <!-- Breadcrumb -->
        <BreadcrumbHeader :items="items" />

        <!-- Banner -->
        <Banner
            :title="pageSettings.banner?.title ?? pageSettings.title"
            :sub-title="pageSettings.banner?.subtitle ?? pageSettings.subtitle"
        />

        <!-- Table Card -->
        <Card class="rounded-2xl border border-slate-200/90 bg-white shadow-xs dark:border-border dark:bg-card">
            <CardHeader class="p-0">
                <div
                    class="flex flex-col items-start justify-between p-5 gap-y-4 lg:flex-row lg:items-center border-b border-slate-100 dark:border-border"
                >
                    <HeaderTitle
                        :title="pageSettings.title"
                        :sub-title="pageSettings.subtitle"
                        :icon="IconBriefcase"
                    />

                    <Button
                        variant="cyan"
                        size="xl"
                        @click="openCreateModal"
                    >
                        <IconPlus class="size-4 mr-1.5" />
                        Tambah Karyawan
                    </Button>
                </div>

                <div class="p-5 pb-3">
                    <Filter v-model:params="params" :state="state" route-name="employees.index" />
                    <ShowFilter :params="params" route-name="employees.index" />
                </div>
            </CardHeader>

            <CardContent class="p-0">
                <EmptyState
                    v-if="employees.length === 0"
                    :icon="IconBriefcase"
                    title="Tidak ada Data Karyawan"
                    subtitle="Belum ada data karyawan yang terdaftar atau sesuai filter pencarian."
                />

                <div v-else class="overflow-x-auto">
                    <Table class="w-full">
                        <TableHeader>
                            <TableRow class="border-b border-slate-100 text-xs text-muted-foreground dark:border-border">
                                <TableHead class="w-12 pl-6">#</TableHead>
                                <TableHead class="cursor-pointer" @click="onSortTable('name')">
                                    <div class="flex items-center gap-1.5">
                                        <span>Nama Karyawan</span>
                                        <IconArrowsDownUp class="size-3.5 text-muted-foreground" />
                                    </div>
                                </TableHead>
                                <TableHead class="cursor-pointer" @click="onSortTable('nup')">
                                    <div class="flex items-center gap-1.5">
                                        <span>NUP</span>
                                        <IconArrowsDownUp class="size-3.5 text-muted-foreground" />
                                    </div>
                                </TableHead>
                                <TableHead>Divisi & Jabatan</TableHead>
                                <TableHead>Departemen</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead>Akun Terhubung</TableHead>
                                <TableHead class="text-center pr-6">Aksi</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="(emp, index) in employees"
                                :key="emp.id"
                                class="border-b border-slate-50 text-xs transition-colors hover:bg-slate-50/70 dark:border-border dark:hover:bg-muted/40"
                            >
                                <TableCell class="py-3 pl-6 font-medium text-slate-500">
                                    {{ (meta.from ?? 1) + index }}
                                </TableCell>
                                <TableCell class="py-3 font-semibold text-slate-800 dark:text-foreground">
                                    {{ emp.name }}
                                </TableCell>
                                <TableCell class="py-3 text-slate-600 dark:text-muted-foreground font-mono">
                                    {{ emp.nup }}
                                </TableCell>
                                <TableCell class="py-3">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-slate-800 dark:text-foreground">{{ emp.position }}</span>
                                        <span class="text-[11px] text-muted-foreground">{{ emp.division }}</span>
                                    </div>
                                </TableCell>
                                <TableCell class="py-3">
                                    <Badge class="bg-slate-100 text-slate-700 hover:bg-slate-100 border-0 text-[11px]">
                                        {{ emp.departement_code }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="py-3">
                                    <Badge :class="getStatusBadge(emp.employee_status).class">
                                        {{ getStatusBadge(emp.employee_status).label }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="py-3">
                                    <Badge
                                        :class="emp.has_account ? 'bg-cyan-100 text-cyan-800 hover:bg-cyan-100 border-0' : 'bg-slate-100 text-slate-600 hover:bg-slate-100 border-0'"
                                        class="text-[10px]"
                                    >
                                        {{ emp.has_account ? 'Sudah Ada Akun' : 'Belum Ada Akun' }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="py-3 pr-6 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <Button
                                            variant="ghost"
                                            size="icon"
                                            class="size-8 text-slate-600 hover:text-cyan-600 dark:text-muted-foreground"
                                            @click="openEditModal(emp)"
                                            title="Edit Karyawan"
                                        >
                                            <IconPencil class="size-4" />
                                        </Button>
                                        <Button
                                            variant="ghost"
                                            size="icon"
                                            class="size-8 text-slate-600 hover:text-rose-600 dark:text-muted-foreground"
                                            @click="handleDelete(emp.id)"
                                            title="Hapus Karyawan"
                                        >
                                            <IconTrash class="size-4" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>

                <div class="p-4 border-t border-slate-100 dark:border-border">
                    <PaginationTable :meta="meta" :links="links" />
                </div>
            </CardContent>
        </Card>

        <!-- Create & Edit Modal -->
        <CreateModalEmployee
            v-model:open="openModal"
            :mode="modalMode"
            :employee="selectedEmployee"
        />
    </div>
</template>

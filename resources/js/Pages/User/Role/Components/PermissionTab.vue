<script setup>
import { reactive, computed } from "vue";
import { router } from "@inertiajs/vue3";

import Filter from "@/Components/Datatable/Filter.vue";
import ShowFilter from "@/Components/Datatable/ShowFilter.vue";
import EmptyState from "@/Components/EmptyState.vue";
import PaginationTable from "@/Components/Datatable/PaginationTable.vue";

import { Button } from "@/Components/ui/button";
import { CardContent, CardFooter } from "@/Components/ui/card";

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
    IconKey,
} from "@tabler/icons-vue";

import { formatDateIndo } from "@/lib/utils";

const props = defineProps({
    permissions: Object,
    state: Object,
});

const emit = defineEmits(["edit"]);

const permissions = computed(() => props.permissions?.data ?? []);
const permissionMeta = computed(() => props.permissions?.meta ?? {});
const permissionLinks = computed(() => props.permissions?.links ?? []);

const permissionParams = reactive({
    ...props.state,
});

const onSortPermission = (field) => {
    permissionParams.field = field;
    permissionParams.direction =
        permissionParams.direction === "asc" ? "desc" : "asc";

    router.get(route("roles.index"), permissionParams, {
        preserveState: true,
        preserveScroll: true,
        only: ["permissions"],
    });
};

const getModule = (name) => {
    if (!name) return "Sistem";
    const parts = name.split(".");
    const mod = parts[0] ?? "system";
    const labels = {
        tickets: "Tiket Helpdesk",
        "sla-policies": "Kebijakan SLA",
        assets: "Inventaris Aset IT",
        maintenances: "Pemeliharaan Aset",
        procurements: "Pengadaan Perangkat",
        employees: "Data Pegawai",
        users: "Manajemen Pengguna",
        roles: "Peran Jabatan",
        permissions: "Izin Akses",
        reports: "Laporan & Rekapitulasi",
        categories: "Kategori Master",
        locations: "Lokasi Aset",
    };
    return labels[mod] ?? (mod.charAt(0).toUpperCase() + mod.slice(1));
};

const getActionBadge = (name) => {
    if (!name) return { label: "Umum", class: "bg-slate-100 text-slate-600 border-slate-200" };
    const parts = name.split(".");
    const action = parts[1] ?? "general";
    const maps = {
        view: { label: "Lihat Data", class: "bg-sky-500/10 text-sky-600 border-sky-500/20" },
        "view-all": { label: "Lihat Semua", class: "bg-sky-500/10 text-sky-700 border-sky-500/30" },
        create: { label: "Tambah Data", class: "bg-emerald-500/10 text-emerald-600 border-emerald-500/20" },
        update: { label: "Ubah Data", class: "bg-amber-500/10 text-amber-600 border-amber-500/20" },
        "update-status": { label: "Ubah Status", class: "bg-amber-500/10 text-amber-700 border-amber-500/30" },
        assign: { label: "Tugaskan PIC", class: "bg-purple-500/10 text-purple-600 border-purple-500/20" },
        delete: { label: "Hapus Data", class: "bg-rose-500/10 text-rose-600 border-rose-500/20" },
        export: { label: "Ekspor Data", class: "bg-indigo-500/10 text-indigo-600 border-indigo-500/20" },
        approve: { label: "Persetujuan", class: "bg-cyan-500/10 text-cyan-600 border-cyan-500/20" },
    };
    return maps[action] ?? { label: action.toUpperCase(), class: "bg-slate-100 text-slate-600 border-slate-200" };
};
</script>

<template>
    <!-- Filter permission -->
    <Filter
        v-model:params="permissionParams"
        :state="state"
        route-name="roles.index"
        :only="['permissions', 'state']"
    />

    <ShowFilter :params="permissionParams" />

    <!-- Table permission -->
    <CardContent class="p-0 [&_td]:whitespace-nowrap [&_td]:px-6 [&_th]:px-6">
        <!-- Empty -->
        <EmptyState
            v-if="permissions.length === 0"
            :icon="IconKey"
            title="Belum Ada Izin Akses"
            subtitle="Belum ada data izin akses yang terdaftar atau sesuai kriteria pencarian."
        />

        <!-- Table -->
        <Table v-else class="w-full">
            <TableHeader>
                <TableRow>
                    <TableHead class="w-12">#</TableHead>

                    <TableHead>
                        <Button
                            variant="ghost"
                            class="inline-flex group"
                            @click="onSortPermission('name')"
                        >
                            Nama Izin (Permission)
                            <IconArrowsDownUp class="ml-2 size-4" />
                        </Button>
                    </TableHead>

                    <TableHead>Modul Sistem</TableHead>
                    <TableHead>Lingkup Aksi</TableHead>
                    <TableHead>Guard Name</TableHead>
                    <TableHead>Dibuat Pada</TableHead>
                </TableRow>
            </TableHeader>

            <TableBody>
                <TableRow
                    v-for="(permission, index) in permissions"
                    :key="permission.id"
                >
                    <!-- No -->
                    <TableCell>
                        {{
                            index +
                            1 +
                            ((permissionMeta.current_page ?? 1) - 1) *
                                (permissionMeta.per_page ?? 10)
                        }}
                    </TableCell>

                    <!-- Kode Izin -->
                    <TableCell class="font-medium">
                        <div class="flex items-center gap-2">
                            <div class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-cyan-100 text-cyan-700 dark:bg-cyan-950 dark:text-cyan-300">
                                <IconKey class="size-4" />
                            </div>
                            <code class="font-mono font-semibold text-xs text-cyan-600 dark:text-cyan-400 bg-cyan-50 dark:bg-cyan-950/40 px-2 py-0.5 rounded border border-cyan-200 dark:border-cyan-800">
                                {{ permission.name }}
                            </code>
                        </div>
                    </TableCell>

                    <!-- Modul Sistem -->
                    <TableCell>
                        <span class="font-medium text-slate-800 dark:text-slate-200 text-xs">
                            {{ getModule(permission.name) }}
                        </span>
                    </TableCell>

                    <!-- Lingkup Aksi -->
                    <TableCell>
                        <span
                            :class="getActionBadge(permission.name).class"
                            class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold border"
                        >
                            {{ getActionBadge(permission.name).label }}
                        </span>
                    </TableCell>

                    <!-- Guard Name -->
                    <TableCell>
                        <span class="text-xs text-muted-foreground font-mono">
                            {{ permission.guard_name ?? 'web' }}
                        </span>
                    </TableCell>

                    <!-- Dibuat -->
                    <TableCell class="text-xs text-muted-foreground">
                        {{ formatDateIndo(permission.created_at) }}
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </CardContent>

    <!-- Footer Permission -->
    <CardFooter
        class="flex flex-col items-center justify-between w-full py-3 border-t gap-y-2 lg:flex-row"
    >
        <p class="text-sm text-muted-foreground">
            Menampilkan
            <span class="font-medium text-cyan-600">
                {{ permissionMeta.from ?? 0 }}
            </span>
            sampai
            <span class="font-medium text-cyan-600">
                {{ permissionMeta.to ?? 0 }}
            </span>
            dari
            <span class="font-medium">
                {{ permissionMeta.total ?? 0 }}
            </span>
            Izin Akses
        </p>

        <div class="overflow-x-auto">
            <PaginationTable
                v-if="permissionMeta.has_pages"
                :meta="permissionMeta"
                :links="permissionLinks"
            />
        </div>
    </CardFooter>
</template>

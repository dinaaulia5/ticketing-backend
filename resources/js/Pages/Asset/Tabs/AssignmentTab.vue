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
    IconUsers,
    IconDevices,
    IconArrowBackUp,
    IconCheck,
} from "@tabler/icons-vue";

const props = defineProps({
    assignments: {
        type: [Object, Array],
        default: () => [],
    },
    state: {
        type: Object,
        default: () => ({}),
    },
});

const emit = defineEmits(["return"]);

const assignments = computed(() => {
    return Array.isArray(props.assignments)
        ? props.assignments
        : (props.assignments?.data ?? []);
});

const meta = computed(() => props.assignments?.meta ?? {});
const links = computed(() => props.assignments?.links ?? []);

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

    params.page = 1;

    router.get(route("asset-assignments.index"), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ["assignments", "state"],
    });
};
</script>

<template>
    <!-- Filter Bar -->
    <div class="px-4">
        <Filter
            v-model:params="params"
            :state="state"
            route-name="asset-assignments.index"
            :only="['assignments', 'state']"
        />

        <ShowFilter :params="params" />
    </div>

    <!-- Content Table -->
    <CardContent class="p-0 [&_td]:whitespace-nowrap [&_td]:px-6 [&_th]:px-6">
        <!-- Empty State -->
        <EmptyState
            v-if="assignments.length === 0"
            :icon="IconUsers"
            title="Belum Ada Penugasan Aset"
            subtitle="Belum ada riwayat serah terima atau peminjaman aset kepada karyawan."
        />

        <!-- Assignment Table -->
        <div v-else class="w-full overflow-x-auto">
            <Table class="w-full">
                <TableHeader class="bg-muted/30">
                    <TableRow class="hover:bg-transparent">
                        <TableHead class="w-12 font-bold text-foreground">#</TableHead>

                        <!-- Aset IT -->
                        <TableHead>
                            <Button
                                variant="ghost"
                                class="inline-flex group px-0 font-bold hover:bg-transparent text-foreground"
                                @click="onSortTable('created_at')"
                            >
                                Perangkat Aset
                                <IconArrowsDownUp class="ml-2 size-3.5 text-muted-foreground group-hover:text-foreground" />
                            </Button>
                        </TableHead>

                        <!-- Karyawan Penerima -->
                        <TableHead class="font-bold text-foreground">
                            Karyawan Penerima
                        </TableHead>

                        <!-- Tanggal Serah Terima -->
                        <TableHead>
                            <Button
                                variant="ghost"
                                class="inline-flex group px-0 font-bold hover:bg-transparent text-foreground"
                                @click="onSortTable('assigned_at')"
                            >
                                Tanggal Diserahkan
                                <IconArrowsDownUp class="ml-2 size-3.5 text-muted-foreground group-hover:text-foreground" />
                            </Button>
                        </TableHead>

                        <!-- Status Alokasi -->
                        <TableHead class="text-center font-bold text-foreground">
                            Status Alokasi
                        </TableHead>

                        <!-- Catatan -->
                        <TableHead class="font-bold text-foreground">
                            Catatan
                        </TableHead>

                        <!-- Aksi -->
                        <TableHead class="text-center font-bold text-foreground">
                            Aksi
                        </TableHead>
                    </TableRow>
                </TableHeader>

                <TableBody>
                    <TableRow
                        v-for="(item, index) in assignments"
                        :key="item.id"
                        class="hover:bg-muted/40 transition-colors"
                    >
                        <!-- Nomor -->
                        <TableCell class="text-xs font-medium text-muted-foreground">
                            {{
                                index +
                                1 +
                                ((meta.current_page ?? 1) - 1) *
                                    (meta.per_page ?? 10)
                            }}
                        </TableCell>

                        <!-- Perangkat Aset -->
                        <TableCell>
                            <div class="flex items-start gap-2.5">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 mt-0.5">
                                    <IconDevices class="size-4" />
                                </div>
                                <div>
                                    <span class="inline-block rounded bg-cyan-500/10 px-2 py-0.5 text-[11px] font-mono font-semibold text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 mb-0.5">
                                        {{ item.asset?.asset_code || "-" }}
                                    </span>
                                    <span class="font-bold text-sm text-foreground block">
                                        {{ item.asset?.name || "-" }}
                                    </span>
                                    <span class="text-xs text-muted-foreground">
                                        {{ item.asset?.brand || "" }} {{ item.asset?.model || "" }}
                                    </span>
                                </div>
                            </div>
                        </TableCell>

                        <!-- Karyawan Penerima -->
                        <TableCell>
                            <div class="flex items-center gap-2.5">
                                <div class="size-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center font-bold text-xs text-foreground border">
                                    {{ item.employee?.name?.substring(0, 1) || "K" }}
                                </div>
                                <div>
                                    <span class="font-semibold text-sm text-foreground block">
                                        {{ item.employee?.name || "-" }}
                                    </span>
                                    <span class="text-xs text-muted-foreground">
                                        NUP: {{ item.employee?.nup || "-" }}
                                    </span>
                                </div>
                            </div>
                        </TableCell>

                        <!-- Tanggal Diserahkan -->
                        <TableCell>
                            <div class="space-y-0.5 text-xs">
                                <span class="font-semibold text-foreground block">
                                    {{ item.assigned_at?.substring(0, 10) || "-" }}
                                </span>
                                <span class="text-muted-foreground text-[11px]">
                                    Oleh: {{ item.assigned_by?.name || "Admin IT" }}
                                </span>
                            </div>
                        </TableCell>

                        <!-- Status Alokasi -->
                        <TableCell class="text-center">
                            <span
                                v-if="!item.returned_at"
                                class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-3 py-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400"
                            >
                                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                Aktif Digunakan
                            </span>
                            <div v-else class="space-y-0.5">
                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 dark:bg-slate-800 border px-2.5 py-0.5 text-[11px] font-medium text-muted-foreground">
                                    <IconCheck class="size-3 text-muted-foreground" />
                                    Telah Dikembalikan
                                </span>
                                <span class="block text-[10px] text-muted-foreground">
                                    {{ item.returned_at?.substring(0, 10) }}
                                </span>
                            </div>
                        </TableCell>

                        <!-- Catatan -->
                        <TableCell>
                            <div class="max-w-xs whitespace-normal">
                                <span class="text-xs text-muted-foreground line-clamp-2">
                                    {{ item.notes || "-" }}
                                </span>
                            </div>
                        </TableCell>

                        <!-- Aksi -->
                        <TableCell class="text-center">
                            <Button
                                v-if="!item.returned_at"
                                variant="outline"
                                size="sm"
                                class="h-8 gap-1.5 text-xs font-semibold hover:border-cyan-500 hover:text-cyan-600"
                                @click="emit('return', item)"
                            >
                                <IconArrowBackUp class="size-3.5" />
                                Kembalikan Aset
                            </Button>
                            <span v-else class="text-xs text-muted-foreground italic font-medium">
                                -
                            </span>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </CardContent>

    <!-- Pagination -->
    <CardFooter
        v-if="assignments.length > 0 && meta.has_pages"
        class="flex w-full flex-col items-center justify-between gap-y-2 border-t py-3 lg:flex-row px-6"
    >
        <p class="text-xs text-muted-foreground">
            Menampilkan
            <span class="font-medium text-cyan-600">
                {{ meta.from ?? 0 }}
            </span>
            sampai
            <span class="font-medium text-cyan-600">
                {{ meta.to ?? 0 }}
            </span>
            dari
            <span class="font-medium text-foreground">
                {{ meta.total ?? 0 }}
            </span>
            alokasi penugasan
        </p>

        <div class="overflow-x-auto">
            <PaginationTable :meta="meta" :links="links" />
        </div>
    </CardFooter>
</template>

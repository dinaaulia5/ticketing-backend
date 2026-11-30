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
    IconTool,
    IconDevices,
    IconCircleCheck,
    IconTicket,
} from "@tabler/icons-vue";

const props = defineProps({
    maintenances: {
        type: [Object, Array],
        default: () => [],
    },
    state: {
        type: Object,
        default: () => ({}),
    },
});

const emit = defineEmits(["complete"]);

const maintenances = computed(() => {
    return Array.isArray(props.maintenances)
        ? props.maintenances
        : (props.maintenances?.data ?? []);
});

const meta = computed(() => props.maintenances?.meta ?? {});
const links = computed(() => props.maintenances?.links ?? []);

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

    router.get(route("asset-maintenances.index"), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ["maintenances", "state"],
    });
};

const getMaintenanceTypeBadge = (type) => {
    switch (type) {
        case "corrective":
            return {
                label: "Korektif (Kerusakan)",
                class: "bg-red-500/10 text-red-600 dark:text-red-400 border-red-500/20",
            };
        case "preventive":
            return {
                label: "Preventif (Rutin)",
                class: "bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20",
            };
        case "upgrade":
            return {
                label: "Upgrade Perangkat",
                class: "bg-purple-500/10 text-purple-600 dark:text-purple-400 border-purple-500/20",
            };
        default:
            return {
                label: type,
                class: "bg-slate-100 text-slate-600 border-slate-200",
            };
    }
};
</script>

<template>
    <!-- Filter Bar -->
    <div class="px-4">
        <Filter
            v-model:params="params"
            :state="state"
            route-name="asset-maintenances.index"
            :only="['maintenances', 'state']"
        />

        <ShowFilter :params="params" />
    </div>

    <!-- Content Table -->
    <CardContent class="p-0 [&_td]:whitespace-nowrap [&_td]:px-6 [&_th]:px-6">
        <!-- Empty State -->
        <EmptyState
            v-if="maintenances.length === 0"
            :icon="IconTool"
            title="Belum Ada Riwayat Perawatan"
            subtitle="Belum ada catatan servis, pemeliharaan berkala, atau upgrade perangkat IT."
        />

        <!-- Maintenance Table -->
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

                        <!-- Aktivitas & Kendala -->
                        <TableHead class="font-bold text-foreground">
                            Aktivitas / Kendala Servis
                        </TableHead>

                        <!-- Jenis Perawatan -->
                        <TableHead class="text-center font-bold text-foreground">
                            Jenis Perawatan
                        </TableHead>

                        <!-- Ref Tiket -->
                        <TableHead class="text-center font-bold text-foreground">
                            Ref. Tiket
                        </TableHead>

                        <!-- Vendor & Biaya -->
                        <TableHead class="font-bold text-foreground">
                            Vendor & Biaya
                        </TableHead>

                        <!-- Tanggal & Status -->
                        <TableHead class="text-center font-bold text-foreground">
                            Status Servis
                        </TableHead>

                        <!-- Aksi -->
                        <TableHead class="text-center font-bold text-foreground">
                            Aksi
                        </TableHead>
                    </TableRow>
                </TableHeader>

                <TableBody>
                    <TableRow
                        v-for="(item, index) in maintenances"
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

                        <!-- Aktivitas & Kendala -->
                        <TableCell>
                            <div class="max-w-xs whitespace-normal space-y-0.5">
                                <span class="font-bold text-sm text-foreground block">
                                    {{ item.title }}
                                </span>
                                <span class="text-xs text-muted-foreground line-clamp-2">
                                    {{ item.description || "Tidak ada rincian tambahan." }}
                                </span>
                            </div>
                        </TableCell>

                        <!-- Jenis Perawatan -->
                        <TableCell class="text-center">
                            <span
                                :class="[
                                    'inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold',
                                    getMaintenanceTypeBadge(item.maintenance_type).class,
                                ]"
                            >
                                {{ getMaintenanceTypeBadge(item.maintenance_type).label }}
                            </span>
                        </TableCell>

                        <!-- Ref Tiket -->
                        <TableCell class="text-center">
                            <span
                                v-if="item.ticket"
                                class="inline-flex items-center gap-1 rounded bg-slate-100 dark:bg-slate-800 border px-2 py-0.5 text-xs font-mono font-semibold text-cyan-600 dark:text-cyan-400"
                            >
                                <IconTicket class="size-3" />
                                #{{ item.ticket.ticket_number }}
                            </span>
                            <span v-else class="text-xs text-muted-foreground font-medium">
                                Internal IT
                            </span>
                        </TableCell>

                        <!-- Vendor & Biaya -->
                        <TableCell>
                            <div class="space-y-0.5 text-xs">
                                <span class="font-semibold text-foreground block">
                                    {{ item.cost_formatted || "Rp 0" }}
                                </span>
                                <span class="text-muted-foreground text-[11px]">
                                    {{ item.vendor_name || "Internal IT" }}
                                </span>
                            </div>
                        </TableCell>

                        <!-- Tanggal & Status -->
                        <TableCell class="text-center">
                            <div class="space-y-1">
                                <span
                                    v-if="item.status === 'in_progress'"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 px-2.5 py-0.5 text-xs font-semibold text-amber-600 dark:text-amber-400"
                                >
                                    <span class="size-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Sedang Diservis
                                </span>
                                <span
                                    v-else
                                    class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-0.5 text-xs font-semibold text-emerald-600 dark:text-emerald-400"
                                >
                                    <IconCircleCheck class="size-3" />
                                    Selesai
                                </span>
                                <span class="block text-[10px] text-muted-foreground">
                                    Mulai: {{ item.start_date || "-" }}
                                </span>
                            </div>
                        </TableCell>

                        <!-- Aksi -->
                        <TableCell class="text-center">
                            <Button
                                v-if="item.status === 'in_progress'"
                                variant="outline"
                                size="sm"
                                class="h-8 gap-1.5 text-xs font-semibold hover:border-emerald-500 hover:text-emerald-600"
                                @click="emit('complete', item)"
                            >
                                <IconCircleCheck class="size-3.5" />
                                Selesaikan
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
        v-if="maintenances.length > 0 && meta.has_pages"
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
            log perawatan
        </p>

        <div class="overflow-x-auto">
            <PaginationTable :meta="meta" :links="links" />
        </div>
    </CardFooter>
</template>

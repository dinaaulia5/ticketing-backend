<script setup>
import { reactive, computed } from "vue";
import { router } from "@inertiajs/vue3";

import Filter from "@/Components/Datatable/Filter.vue";
import ShowFilter from "@/Components/Datatable/ShowFilter.vue";
import EmptyState from "@/Components/EmptyState.vue";
import PaginationTable from "@/Components/Datatable/PaginationTable.vue";
import AlertAction from "@/Components/AlertAction.vue";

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
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from "@/Components/ui/dropdown-menu";

import {
    IconArrowsDownUp,
    IconDotsVertical,
    IconPencil,
    IconTrash,
    IconMapPin,
    IconBuildingSkyscraper,
    IconDoor,
    IconDevices,
} from "@tabler/icons-vue";

import { deleteAction } from "@/lib/utils";

const props = defineProps({
    locations: {
        type: [Object, Array],
        default: () => [],
    },

    state: {
        type: Object,
        default: () => ({}),
    },
});

const emit = defineEmits(["edit"]);

// ========================================
// LOCATION DATA
// ========================================

const locations = computed(() => {
    return Array.isArray(props.locations)
        ? props.locations
        : (props.locations?.data ?? []);
});

const meta = computed(() => {
    return props.locations?.meta ?? {};
});

const links = computed(() => {
    return props.locations?.links ?? [];
});

// ========================================
// FILTER & SORTING
// ========================================

const params = reactive({
    tab: "location",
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
    params.tab = "location";

    router.get(route("assets.index"), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ["locations", "state"],
    });
};

// ========================================
// EDIT LOCATION
// ========================================

const openEditLocation = (location) => {
    emit("edit", location);
};
</script>

<template>
    <!-- Filter Bar -->
    <div class="px-4">
        <Filter
            v-model:params="params"
            :state="state"
            route-name="assets.index"
            :only="['locations', 'state']"
        />

        <ShowFilter :params="params" />
    </div>

    <!-- Content Table -->
    <CardContent class="p-0 [&_td]:whitespace-nowrap [&_td]:px-6 [&_th]:px-6">
        <!-- Empty State -->
        <EmptyState
            v-if="locations.length === 0"
            :icon="IconMapPin"
            title="Belum Ada Lokasi Aset"
            subtitle="Belum ada lokasi atau penempatan aset yang tercatat dalam sistem."
        />

        <!-- Location Table -->
        <div v-else class="w-full overflow-x-auto">
            <Table class="w-full">
                <TableHeader class="bg-muted/30">
                    <TableRow class="hover:bg-transparent">
                        <TableHead class="w-12 font-bold text-foreground">#</TableHead>

                        <!-- Kode Lokasi -->
                        <TableHead>
                            <Button
                                variant="ghost"
                                class="inline-flex group px-0 font-bold hover:bg-transparent text-foreground"
                                @click="onSortTable('code')"
                            >
                                Kode Lokasi
                                <IconArrowsDownUp class="ml-2 size-3.5 text-muted-foreground group-hover:text-foreground" />
                            </Button>
                        </TableHead>

                        <!-- Nama Lokasi -->
                        <TableHead>
                            <Button
                                variant="ghost"
                                class="inline-flex group px-0 font-bold hover:bg-transparent text-foreground"
                                @click="onSortTable('location_name')"
                            >
                                Nama Lokasi
                                <IconArrowsDownUp class="ml-2 size-3.5 text-muted-foreground group-hover:text-foreground" />
                            </Button>
                        </TableHead>

                        <!-- Gedung & Lantai -->
                        <TableHead class="font-bold text-foreground">Gedung & Lantai</TableHead>

                        <!-- Ruangan -->
                        <TableHead class="font-bold text-foreground">Ruangan</TableHead>

                        <!-- Jumlah Aset -->
                        <TableHead class="text-center font-bold text-foreground">
                            Aset Terpasang
                        </TableHead>

                        <!-- Aksi -->
                        <TableHead class="text-center font-bold text-foreground">
                            Aksi
                        </TableHead>
                    </TableRow>
                </TableHeader>

                <TableBody>
                    <TableRow
                        v-for="(location, index) in locations"
                        :key="location.id"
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

                        <!-- Kode Lokasi -->
                        <TableCell>
                            <span
                                class="inline-flex items-center rounded-md bg-cyan-500/10 px-2.5 py-1 text-xs font-mono font-semibold text-cyan-600 dark:text-cyan-400 border border-cyan-500/20"
                            >
                                {{ location.code }}
                            </span>
                        </TableCell>

                        <!-- Nama Lokasi & Deskripsi -->
                        <TableCell>
                            <div class="flex items-start gap-2.5">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 mt-0.5">
                                    <IconMapPin class="size-4" />
                                </div>
                                <div class="space-y-0.5">
                                    <span class="font-semibold text-sm text-foreground block">
                                        {{ location.location_name }}
                                    </span>
                                    <span class="text-xs text-muted-foreground line-clamp-1">
                                        {{ location.description || "Tidak ada deskripsi tambahan." }}
                                    </span>
                                </div>
                            </div>
                        </TableCell>

                        <!-- Gedung & Lantai -->
                        <TableCell>
                            <div class="space-y-0.5 text-xs">
                                <div class="flex items-center gap-1.5 font-medium text-foreground">
                                    <IconBuildingSkyscraper class="size-3.5 text-cyan-600 dark:text-cyan-400" />
                                    <span>{{ location.building || "Gedung Utama" }}</span>
                                </div>
                                <div v-if="location.floor" class="text-muted-foreground pl-5 text-[11px]">
                                    Lantai: {{ location.floor }}
                                </div>
                            </div>
                        </TableCell>

                        <!-- Ruangan -->
                        <TableCell>
                            <div class="flex items-center gap-1.5 text-xs text-foreground">
                                <IconDoor class="size-3.5 text-muted-foreground" />
                                <span class="font-medium">{{ location.room || "-" }}</span>
                            </div>
                        </TableCell>

                        <!-- Jumlah Aset -->
                        <TableCell class="text-center">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 dark:bg-slate-800/80 px-3 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700"
                            >
                                <IconDevices class="size-3.5 text-cyan-600 dark:text-cyan-400" />
                                {{ location.assets_count ?? 0 }} Unit
                            </span>
                        </TableCell>

                        <!-- Aksi -->
                        <TableCell>
                            <div class="flex items-center justify-center">
                                <DropdownMenu>
                                    <DropdownMenuTrigger as-child>
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="icon"
                                            class="size-8 rounded-lg hover:bg-muted"
                                            title="Menu aksi"
                                        >
                                            <IconDotsVertical class="size-4" />
                                        </Button>
                                    </DropdownMenuTrigger>

                                    <DropdownMenuContent
                                        align="end"
                                        class="w-44 border border-slate-200 dark:border-slate-800 shadow-md"
                                    >
                                        <!-- Edit -->
                                        <DropdownMenuItem
                                            @select="openEditLocation(location)"
                                            class="cursor-pointer font-medium"
                                        >
                                            <IconPencil class="mr-2 size-4 text-cyan-600" />
                                            Edit Lokasi
                                        </DropdownMenuItem>

                                        <DropdownMenuSeparator />

                                        <!-- Hapus -->
                                        <AlertAction
                                            :action="
                                                () =>
                                                    deleteAction(
                                                        route(
                                                            'locations.destroy',
                                                            location.id,
                                                        ),
                                                    )
                                            "
                                        >
                                            <button
                                                type="button"
                                                class="flex w-full items-center rounded-sm px-2 py-1.5 text-sm font-medium text-red-600 outline-none transition hover:bg-red-500/10"
                                            >
                                                <IconTrash class="mr-2 size-4" />
                                                Hapus Lokasi
                                            </button>
                                        </AlertAction>
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </div>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </CardContent>

    <!-- Pagination -->
    <CardFooter
        v-if="locations.length > 0 && meta.has_pages"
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
            lokasi
        </p>

        <div class="overflow-x-auto">
            <PaginationTable :meta="meta" :links="links" />
        </div>
    </CardFooter>
</template>
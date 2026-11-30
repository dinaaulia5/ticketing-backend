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
    IconCategory,
    IconBox,
} from "@tabler/icons-vue";

import { deleteAction } from "@/lib/utils";

const props = defineProps({
    categories: {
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
// CATEGORY DATA
// ========================================

const categories = computed(() => {
    return Array.isArray(props.categories)
        ? props.categories
        : (props.categories?.data ?? []);
});

const meta = computed(() => {
    return props.categories?.meta ?? {};
});

const links = computed(() => {
    return props.categories?.links ?? [];
});

// ========================================
// FILTER & SORTING
// ========================================

const params = reactive({
    tab: "category",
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
    params.tab = "category";

    router.get(route("assets.index"), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ["categories", "state"],
    });
};

// ========================================
// EDIT CATEGORY
// ========================================

const openEditCategory = (category) => {
    emit("edit", category);
};
</script>

<template>
    <!-- Filter Bar -->
    <div class="px-4">
        <Filter
            v-model:params="params"
            :state="state"
            route-name="assets.index"
            :only="['categories', 'state']"
        />

        <ShowFilter :params="params" />
    </div>

    <!-- Content Table -->
    <CardContent class="p-0 [&_td]:whitespace-nowrap [&_td]:px-6 [&_th]:px-6">
        <!-- Empty State -->
        <EmptyState
            v-if="categories.length === 0"
            :icon="IconCategory"
            title="Belum Ada Kategori Aset"
            subtitle="Belum ada kategori aset IT yang terdaftar dalam sistem."
        />

        <!-- Category Table -->
        <div v-else class="w-full overflow-x-auto">
            <Table class="w-full">
                <TableHeader class="bg-muted/30">
                    <TableRow class="hover:bg-transparent">
                        <TableHead class="w-12 font-bold text-foreground">#</TableHead>

                        <!-- Kode Kategori -->
                        <TableHead>
                            <Button
                                variant="ghost"
                                class="inline-flex group px-0 font-bold hover:bg-transparent text-foreground"
                                @click="onSortTable('code')"
                            >
                                Kode Kategori
                                <IconArrowsDownUp class="ml-2 size-3.5 text-muted-foreground group-hover:text-foreground" />
                            </Button>
                        </TableHead>

                        <!-- Nama Kategori -->
                        <TableHead>
                            <Button
                                variant="ghost"
                                class="inline-flex group px-0 font-bold hover:bg-transparent text-foreground"
                                @click="onSortTable('name')"
                            >
                                Nama Kategori
                                <IconArrowsDownUp class="ml-2 size-3.5 text-muted-foreground group-hover:text-foreground" />
                            </Button>
                        </TableHead>

                        <!-- Deskripsi -->
                        <TableHead class="font-bold text-foreground">Deskripsi</TableHead>

                        <!-- Jumlah Aset -->
                        <TableHead class="text-center font-bold text-foreground">
                            Jumlah Unit Aset
                        </TableHead>

                        <!-- Aksi -->
                        <TableHead class="text-center font-bold text-foreground">
                            Aksi
                        </TableHead>
                    </TableRow>
                </TableHeader>

                <TableBody>
                    <TableRow
                        v-for="(category, index) in categories"
                        :key="category.id"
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

                        <!-- Kode Kategori -->
                        <TableCell>
                            <span
                                class="inline-flex items-center rounded-md bg-cyan-500/10 px-2.5 py-1 text-xs font-mono font-semibold text-cyan-600 dark:text-cyan-400 border border-cyan-500/20"
                            >
                                {{ category.code }}
                            </span>
                        </TableCell>

                        <!-- Nama Kategori -->
                        <TableCell>
                            <div class="flex items-center gap-2.5">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20">
                                    <IconCategory class="size-4" />
                                </div>
                                <span class="font-semibold text-sm text-foreground">
                                    {{ category.name }}
                                </span>
                            </div>
                        </TableCell>

                        <!-- Deskripsi -->
                        <TableCell>
                            <div class="max-w-md whitespace-normal">
                                <span class="text-xs text-muted-foreground line-clamp-2">
                                    {{ category.description || "Tidak ada deskripsi tambahan." }}
                                </span>
                            </div>
                        </TableCell>

                        <!-- Jumlah Aset -->
                        <TableCell class="text-center">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 dark:bg-slate-800/80 px-3 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700"
                            >
                                <IconBox class="size-3.5 text-cyan-600 dark:text-cyan-400" />
                                {{ category.assets_count ?? 0 }} Unit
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
                                            @select="openEditCategory(category)"
                                            class="cursor-pointer font-medium"
                                        >
                                            <IconPencil class="mr-2 size-4 text-cyan-600" />
                                            Edit Kategori
                                        </DropdownMenuItem>

                                        <DropdownMenuSeparator />

                                        <!-- Hapus -->
                                        <AlertAction
                                            :action="
                                                () =>
                                                    deleteAction(
                                                        route(
                                                            'asset-categories.destroy',
                                                            category.id,
                                                        ),
                                                    )
                                            "
                                        >
                                            <button
                                                type="button"
                                                class="flex w-full items-center rounded-sm px-2 py-1.5 text-sm font-medium text-red-600 outline-none transition hover:bg-red-500/10"
                                            >
                                                <IconTrash class="mr-2 size-4" />
                                                Hapus Kategori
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
        v-if="categories.length > 0 && meta.has_pages"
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
            kategori
        </p>

        <div class="overflow-x-auto">
            <PaginationTable :meta="meta" :links="links" />
        </div>
    </CardFooter>
</template>
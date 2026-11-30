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
    IconArrowsDownUp,
    IconPencil,
    IconShield,
    IconTrash,
} from "@tabler/icons-vue";

import { deleteAction, formatDateIndo } from "@/lib/utils";

const props = defineProps({
    roles: Object,
    state: Object,
});

const emit = defineEmits(["edit"]);

const roles = computed(() => props.roles?.data ?? []);

const roleMeta = computed(() => props.roles?.meta ?? {});

const roleLinks = computed(() => props.roles?.links ?? []);

const roleParams = reactive({
    ...props.state,
});

const onSortRole = (field) => {
    roleParams.field = field;

    roleParams.direction = roleParams.direction === "asc" ? "desc" : "asc";

    router.get(route("roles.index"), roleParams, {
        preserveState: true,
        preserveScroll: true,
        only: ["roles"],
    });
};
</script>

<template>
    <!-- Filter Role -->
    <Filter
        v-model:params="roleParams"
        :state="state"
        route-name="roles.index"
        :only="['roles', 'state']"
    />

    <ShowFilter :params="roleParams" />

    <!-- Table Role -->
    <CardContent class="p-0 [&_td]:whitespace-nowrap [&_td]:px-6 [&_th]:px-6">
        <!-- Empty -->
        <EmptyState
            v-if="roles.length === 0"
            :icon="IconShield"
            title="Tidak ada Peran"
            subtitle="Mulailah dengan menambahkan data peran."
        />

        <!-- Table -->
        <Table v-else class="w-full">
            <TableHeader>
                <TableRow>
                    <TableHead>#</TableHead>

                    <TableHead>
                        <Button
                            variant="ghost"
                            class="inline-flex group"
                            @click="onSortRole('name')"
                        >
                            Nama Peran

                            <IconArrowsDownUp class="ml-2 size-4" />
                        </Button>
                    </TableHead>

                    <TableHead>Slug</TableHead>

                    <TableHead>Deskripsi</TableHead>

                    <TableHead>Status</TableHead>

                    <TableHead>Dibuat</TableHead>

                    <TableHead>Aksi</TableHead>
                </TableRow>
            </TableHeader>

            <TableBody>
                <TableRow v-for="(role, index) in roles" :key="role.id">
                    <!-- No -->
                    <TableCell>
                        {{
                            index +
                            1 +
                            (roleMeta.current_page - 1) * roleMeta.per_page
                        }}
                    </TableCell>

                    <!-- Nama -->
                    <TableCell class="font-semibold text-slate-800 dark:text-foreground">
                        <div class="flex items-center gap-2">
                            <div class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-cyan-100 text-cyan-700 dark:bg-cyan-950 dark:text-cyan-300">
                                <IconShield class="size-4" />
                            </div>
                            <span>{{ role.name }}</span>
                        </div>
                    </TableCell>

                    <!-- Slug -->
                    <TableCell>
                        <code class="rounded bg-slate-100 dark:bg-slate-800 px-2 py-0.5 text-xs font-mono text-cyan-700 dark:text-cyan-400">
                            {{ role.slug }}
                        </code>
                    </TableCell>

                    <!-- Deskripsi -->
                    <TableCell class="text-xs text-muted-foreground max-w-xs truncate">
                        {{ role.description ?? "-" }}
                    </TableCell>

                    <!-- Status -->
                    <TableCell>
                        <span
                            :class="
                                role.is_active
                                    ? 'bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 dark:text-emerald-400'
                                    : 'bg-rose-500/10 text-rose-600 border border-rose-500/20 dark:text-rose-400'
                            "
                            class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold"
                        >
                            {{ role.is_active ? "Aktif" : "Tidak Aktif" }}
                        </span>
                    </TableCell>

                    <!-- Dibuat -->
                    <TableCell class="text-xs text-slate-600 dark:text-slate-400">
                        {{ formatDateIndo(role.created_at) }}
                    </TableCell>

                    <!-- Aksi -->
                    <TableCell>
                        <div class="flex items-center gap-1">
                            <!-- Edit -->
                            <Button
                                type="button"
                                variant="ghost"
                                size="sm"
                                class="h-8 px-2 text-cyan-600 hover:text-cyan-700 hover:bg-cyan-50 dark:hover:bg-cyan-950/40"
                                @click="emit('edit', role)"
                                title="Edit Peran"
                            >
                                <IconPencil class="size-3.5 mr-1" />
                                Edit
                            </Button>

                            <!-- Delete -->
                            <AlertAction
                                :action="
                                    () =>
                                        deleteAction(
                                            route('roles.destroy', role.id),
                                            'Peran'
                                        )
                                "
                            >
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    class="h-8 px-2 text-red-500 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-950/40"
                                    title="Hapus Peran"
                                >
                                    <IconTrash class="size-3.5 mr-1" />
                                    Hapus
                                </Button>
                            </AlertAction>
                        </div>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </CardContent>

    <!-- Footer Role -->
    <CardFooter
        class="flex flex-col items-center justify-between w-full py-3 border-t gap-y-2 lg:flex-row"
    >
        <p class="text-sm text-muted-foreground">
            Menampilkan

            <span class="font-medium text-cyan-600">
                {{ roleMeta.from ?? 0 }}
            </span>

            dari

            {{ roleMeta.total ?? 0 }}

            Peran
        </p>

        <div class="overflow-x-auto">
            <PaginationTable
                v-if="roleMeta.has_pages"
                :meta="roleMeta"
                :links="roleLinks"
            />
        </div>
    </CardFooter>
</template>

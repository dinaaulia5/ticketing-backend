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

import {
    Card,
    CardContent,
    CardFooter,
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
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from "@/Components/ui/dropdown-menu";

import {
    IconArrowsDownUp,
    IconPencil,
    IconPlus,
    IconTrash,
    IconUsers,
    IconDotsVertical,
    IconBriefcase,
    IconShield,
    IconUserCheck,
} from "@tabler/icons-vue";

import CardStat from "@/Components/CardStat.vue";
import { deleteAction, formatDateIndo } from "@/lib/utils";
import CreateModalUser from "./Create.vue";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    users: {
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
            total: 0,
            with_employee: 0,
            total_roles: 0,
            admin_count: 0,
        }),
    },
    roles: {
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

/*
|--------------------------------------------------------------------------
| User Data
|--------------------------------------------------------------------------
*/

const users = computed(() => props.users?.data ?? []);
const meta = computed(() => props.users?.meta ?? {});
const links = computed(() => props.users?.links ?? []);

/*
|--------------------------------------------------------------------------
| Filter & Sorting
|--------------------------------------------------------------------------
*/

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

    router.get(route("users.index"), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ["users", "state"],
    });
};

/*
|--------------------------------------------------------------------------
| Modal Actions
|--------------------------------------------------------------------------
*/

const openModal = ref(false);
const modalMode = ref("create");
const selectedUser = ref(null);

const openCreateModal = () => {
    modalMode.value = "create";
    selectedUser.value = null;
    openModal.value = true;
};

const openEditModal = (user) => {
    modalMode.value = "edit";
    selectedUser.value = user;
    openModal.value = true;
};

</script>

<template>
    <div class="flex flex-col w-full gap-y-6 pb-32">
        <Head title="Manajemen Pengguna - Sistem Helpdesk" />

        <!-- Breadcrumb -->
        <BreadcrumbHeader :items="items" />

        <!-- Banner -->
        <Banner
            :title="pageSettings.banner?.title ?? pageSettings.title"
            :sub-title="pageSettings.banner?.subtitle ?? pageSettings.subtitle"
        />

        <!-- KPI Statistics -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <CardStat
                :data="{
                    title: 'Total Pengguna',
                    icon: IconUsers,
                    background: 'bg-gradient-to-r from-cyan-500 to-blue-600',
                    iconBackground: 'bg-cyan-600/40 text-white',
                    bars: [30, 45, 60, 75, 85, 95, 100],
                }"
            >
                {{ props.statistics.total ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Terhubung Pegawai',
                    icon: IconBriefcase,
                    background: 'bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-500',
                    iconBackground: 'bg-emerald-600/40 text-white',
                }"
            >
                {{ props.statistics.with_employee ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Akun Admin & IT',
                    icon: IconShield,
                    background: 'bg-gradient-to-r from-sky-400 to-blue-500',
                    iconBackground: 'bg-sky-600/40 text-white',
                }"
            >
                {{ props.statistics.admin_count ?? 0 }}
            </CardStat>

            <CardStat
                :data="{
                    title: 'Peran Sistem Aktif',
                    icon: IconUserCheck,
                    background: 'bg-gradient-to-r from-purple-500 to-indigo-600',
                    iconBackground: 'bg-purple-600/40 text-white',
                }"
            >
                {{ props.statistics.total_roles ?? 0 }}
            </CardStat>
        </div>

        <!-- Table Card (Struktur & Styling identik dengan Tiket) -->
        <Card class="overflow-hidden border border-slate-200/90 dark:border-slate-800 shadow-xs">
            <!-- Header -->
            <CardHeader class="p-0">
                <div
                    class="flex flex-col items-start justify-between p-4 gap-y-4 lg:flex-row lg:items-center"
                >
                    <HeaderTitle
                        :title="pageSettings.title"
                        :sub-title="pageSettings.subtitle"
                        :icon="IconUsers"
                    />

                    <Button variant="cyan" size="xl" @click="openCreateModal">
                        <IconPlus class="size-4" />
                        {{ pageSettings.create ?? 'Tambah Pengguna' }}
                    </Button>
                </div>

                <!-- Filter -->
                <Filter
                    v-model:params="params"
                    :state="state"
                    route-name="users.index"
                    :only="['users', 'state']"
                />

                <ShowFilter :params="params" />
            </CardHeader>

            <!-- Content -->
            <CardContent
                class="p-0 [&_td]:whitespace-nowrap [&_td]:px-6 [&_th]:px-6"
            >
                <!-- Empty State -->
                <EmptyState
                    v-if="users.length === 0"
                    :icon="IconUsers"
                    title="Belum Ada Pengguna"
                    subtitle="Belum ada data pengguna yang terdaftar atau sesuai kriteria pencarian."
                />

                <!-- User Table -->
                <div v-else class="w-full overflow-x-auto">
                    <Table class="w-full">
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-12"> # </TableHead>

                                <!-- Nama Pengguna -->
                                <TableHead>
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group"
                                        @click="onSortTable('name')"
                                    >
                                        Nama Pengguna
                                        <IconArrowsDownUp class="ml-2 size-4" />
                                    </Button>
                                </TableHead>

                                <!-- Email -->
                                <TableHead>
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group"
                                        @click="onSortTable('email')"
                                    >
                                        Email
                                        <IconArrowsDownUp class="ml-2 size-4" />
                                    </Button>
                                </TableHead>

                                <!-- Pegawai Terkait -->
                                <TableHead> Pegawai Terkait </TableHead>

                                <!-- Role / Peran -->
                                <TableHead> Role / Peran </TableHead>

                                <!-- Created At -->
                                <TableHead>
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group"
                                        @click="onSortTable('created_at')"
                                    >
                                        Dibuat Pada
                                        <IconArrowsDownUp class="ml-2 size-4" />
                                    </Button>
                                </TableHead>

                                <!-- Actions -->
                                <TableHead class="text-center">
                                    Aksi
                                </TableHead>
                            </TableRow>
                        </TableHeader>

                        <TableBody>
                            <TableRow
                                v-for="(user, index) in users"
                                :key="user.id"
                            >
                                <!-- Number -->
                                <TableCell>
                                    {{
                                        index +
                                        1 +
                                        ((meta.current_page ?? 1) - 1) *
                                            (meta.per_page ?? 10)
                                    }}
                                </TableCell>

                                <!-- Nama Pengguna -->
                                <TableCell class="font-medium">
                                    <div class="flex items-center gap-2.5">
                                        <div
                                            class="flex size-8 shrink-0 items-center justify-center rounded-full bg-cyan-100 text-cyan-700 font-semibold text-xs dark:bg-cyan-950 dark:text-cyan-300"
                                        >
                                            {{ user.name?.charAt(0)?.toUpperCase() ?? 'U' }}
                                        </div>
                                        <span class="font-semibold text-slate-800 dark:text-foreground">
                                            {{ user.name }}
                                        </span>
                                    </div>
                                </TableCell>

                                <!-- Email -->
                                <TableCell>
                                    <span class="text-slate-600 dark:text-muted-foreground">
                                        {{ user.email }}
                                    </span>
                                </TableCell>

                                <!-- Pegawai Terkait -->
                                <TableCell>
                                    <div v-if="user.employee" class="flex flex-col gap-0.5">
                                        <span class="font-medium text-slate-800 dark:text-foreground">
                                            {{ user.employee.name }}
                                        </span>
                                        <div class="flex items-center gap-1.5 text-xs text-muted-foreground">
                                            <span
                                                class="inline-flex items-center rounded-md bg-cyan-500/10 px-2 py-0.5 text-[11px] font-semibold text-cyan-600 dark:text-cyan-400 font-mono"
                                            >
                                                NUP. {{ user.employee.nup }}
                                            </span>
                                            <span v-if="user.employee.division">
                                                &bull; {{ user.employee.division }}
                                            </span>
                                        </div>
                                    </div>
                                    <span v-else class="text-muted-foreground italic text-xs">
                                        - Tidak terkait -
                                    </span>
                                </TableCell>

                                <!-- Role / Peran -->
                                <TableCell>
                                    <div class="flex flex-wrap gap-1.5">
                                        <span
                                            v-for="role in user.roles"
                                            :key="role.id"
                                            class="inline-flex items-center rounded-md bg-cyan-500/10 px-2.5 py-1 text-xs font-semibold text-cyan-600 dark:text-cyan-400"
                                        >
                                            {{ role.name }}
                                        </span>
                                        <span v-if="!user.roles || user.roles.length === 0" class="text-xs text-muted-foreground">
                                            -
                                        </span>
                                    </div>
                                </TableCell>

                                <!-- Created At -->
                                <TableCell>
                                    {{ formatDateIndo(user.created_at) }}
                                </TableCell>

                                <!-- Actions DropdownMenu (Identik dengan Tiket) -->
                                <TableCell>
                                    <div class="flex items-center justify-center">
                                        <DropdownMenu>
                                            <DropdownMenuTrigger as-child>
                                                <Button
                                                    type="button"
                                                    variant="ghost"
                                                    size="icon"
                                                    class="size-9 rounded-lg"
                                                    title="Menu aksi"
                                                >
                                                    <IconDotsVertical class="size-5" />
                                                </Button>
                                            </DropdownMenuTrigger>

                                            <DropdownMenuContent
                                                align="end"
                                                class="w-40"
                                            >
                                                <!-- Edit -->
                                                <DropdownMenuItem
                                                    @select="openEditModal(user)"
                                                    class="cursor-pointer"
                                                >
                                                    <IconPencil
                                                        class="mr-2 size-4 text-cyan-500"
                                                    />
                                                    Edit
                                                </DropdownMenuItem>

                                                <DropdownMenuSeparator />

                                                <!-- Hapus -->
                                                <AlertAction
                                                    :action="
                                                        () =>
                                                            deleteAction(
                                                                route(
                                                                    'users.destroy',
                                                                    user.id,
                                                                ),
                                                                'Pengguna'
                                                            )
                                                    "
                                                >
                                                    <button
                                                        type="button"
                                                        class="flex w-full items-center rounded-sm px-2 py-1.5 text-sm text-red-500 outline-none transition hover:bg-red-500/10"
                                                    >
                                                        <IconTrash
                                                            class="mr-2 size-4"
                                                        />
                                                        Hapus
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

            <!-- Pagination (Identik dengan Tiket) -->
            <CardFooter
                v-if="users.length > 0"
                class="flex flex-col items-center justify-between w-full py-3 border-t gap-y-2 lg:flex-row"
            >
                <p class="text-sm text-muted-foreground">
                    Menampilkan
                    <span class="font-medium text-cyan-600">
                        {{ meta.from ?? 0 }}
                    </span>
                    sampai
                    <span class="font-medium text-cyan-600">
                        {{ meta.to ?? 0 }}
                    </span>
                    dari
                    <span class="font-medium">
                        {{ meta.total ?? 0 }}
                    </span>
                    Pengguna
                </p>

                <div class="overflow-x-auto">
                    <PaginationTable
                        v-if="meta.has_pages"
                        :meta="meta"
                        :links="links"
                    />
                </div>
            </CardFooter>
        </Card>

        <!-- Create & Edit Modal -->
        <CreateModalUser
            v-model:open="openModal"
            :mode="modalMode"
            :user="selectedUser"
            :roles="roles"
            :employees="employees"
        />
    </div>
</template>

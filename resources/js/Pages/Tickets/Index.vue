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
    IconArrowsDownUp,
    IconPencil,
    IconCategory,
    IconPlus,
    IconTrash,
    IconEye,
    IconTicket,
    IconCircleDot,
    IconPlayerPause,
    IconCheck,
    IconFolder,
    IconRefresh,
    IconCircleCheck,
    IconLock,
    IconClock,
    IconAlertTriangle,
    IconDotsVertical,
} from "@tabler/icons-vue";

import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from "@/Components/ui/dropdown-menu";

import { deleteAction, formatDateIndo } from "@/lib/utils";
import { can } from "@/lib/permissions";
import CreateModalTicket from "./Create.vue";
import CardStat from "@/Components/CardStat.vue";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    tickets: {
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
            open: 0,
            in_progress: 0,
            pending: 0,
            resolved: 0,
            closed: 0,
        }),
    },
    categories: {
        type: Array,
        default: () => [],
    },
    userAssets: {
        type: Array,
        default: () => [],
    },
    companyAssets: {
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
| Category Data
|--------------------------------------------------------------------------
*/

const tickets = computed(() => props.tickets?.data ?? []);
const meta = computed(() => props.tickets?.meta ?? {});
const links = computed(() => props.tickets?.links ?? []);

/*
|--------------------------------------------------------------------------
| Filter & Sorting
|--------------------------------------------------------------------------
*/

const params = reactive({
    page: props.state.page ?? 1,
    search: props.state.search ?? "",
    load: props.state.load ?? 10,
    field: props.state.field ?? "edf",
    direction: props.state.direction ?? "asc",
});

const isEdfMode = computed(() => params.field === "edf");

const switchSortMode = (mode) => {
    if (mode === "edf") {
        params.field = "edf";
        params.direction = "asc";
    } else {
        params.field = "created_at";
        params.direction = "desc";
    }

    params.page = 1;

    router.get(route("tickets.index"), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ["tickets", "state"],
    });
};

const onSortTable = (field) => {
    if (params.field === field) {
        params.direction = params.direction === "asc" ? "desc" : "asc";
    } else {
        params.field = field;
        params.direction = "asc";
    }

    params.page = 1;

    router.get(route("tickets.index"), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ["tickets", "state"],
    });
};

/*
|--------------------------------------------------------------------------
| Ticket Modal
|--------------------------------------------------------------------------
*/

const openModal = ref(false);
const modalMode = ref("create");
const selectedTicket = ref(null);

const openCreateModal = () => {
    modalMode.value = "create";
    selectedTicket.value = null;
    openModal.value = true;
};

const openEditModal = (ticket) => {
    modalMode.value = "edit";
    selectedTicket.value = ticket;
    openModal.value = true;
};

const openShowTicket = (ticket) => {
    router.get(route("tickets.show", ticket.id));
};

const getPercentage = (value) => {
    const total = props.statistics.total;

    if (!total) return "0.0";

    return ((value / total) * 100).toFixed(1);
};

const formatDurationId = (totalMinutes) => {
    const absMin = Math.max(1, Math.round(Math.abs(totalMinutes)));
    const days = Math.floor(absMin / 1440);
    const hours = Math.floor((absMin % 1440) / 60);
    const minutes = absMin % 60;

    if (days > 0) return hours > 0 ? `${days}h ${hours}j` : `${days} hari`;
    if (hours > 0) return minutes > 0 ? `${hours}j ${minutes}m` : `${hours} jam`;

    return `${minutes} menit`;
};

const getSlaBadge = (ticket) => {
    const sla = ticket.sla_tracking;

    if (!sla) {
        return {
            label: "Tanpa SLA",
            sublabel: null,
            badgeClass: "bg-slate-500/10 text-slate-600 dark:text-slate-400",
            kind: "none",
        };
    }

    if (ticket.status === "resolved" || ticket.status === "closed") {
        const isBreached =
            sla.status === "breached" ||
            Boolean(
                sla.resolved_time &&
                    sla.due_time &&
                    new Date(sla.resolved_time) > new Date(sla.due_time),
            );

        if (isBreached) {
            return {
                label: "Terlambat SLA",
                sublabel: sla.resolved_time
                    ? formatDateIndo(sla.resolved_time)
                    : null,
                badgeClass: "bg-rose-500/10 text-rose-600 dark:text-rose-400",
                kind: "done_breached",
            };
        }

        return {
            label: "Tepat Waktu",
            sublabel: sla.policy?.name || null,
            badgeClass:
                "bg-emerald-500/10 text-emerald-600 dark:text-emerald-400",
            kind: "done_ok",
        };
    }

    if (ticket.status === "pending" || sla.status === "paused") {
        return {
            label: "SLA Dijeda",
            sublabel: sla.due_time
                ? `Batas: ${formatDateIndo(sla.due_time)}`
                : "Menunggu proses",
            badgeClass: "bg-orange-500/10 text-orange-600 dark:text-orange-400",
            kind: "paused",
        };
    }

    if (!sla.due_time) {
        return {
            label: "Tanpa Tenggat",
            sublabel: null,
            badgeClass: "bg-slate-500/10 text-slate-600 dark:text-slate-400",
            kind: "none",
        };
    }

    const diffMinutes = (new Date(sla.due_time).getTime() - Date.now()) / 60000;

    if (diffMinutes < 0) {
        return {
            label: `Lewat ${formatDurationId(diffMinutes)}`,
            sublabel: formatDateIndo(sla.due_time),
            badgeClass:
                "bg-rose-500/15 text-rose-600 dark:text-rose-400 ring-1 ring-rose-500/30",
            kind: "overdue",
        };
    }

    if (diffMinutes <= 120) {
        return {
            label: `Sisa ${formatDurationId(diffMinutes)}`,
            sublabel: formatDateIndo(sla.due_time),
            badgeClass:
                "bg-amber-500/15 text-amber-700 dark:text-amber-400 ring-1 ring-amber-500/30",
            kind: "critical",
        };
    }

    return {
        label: `Sisa ${formatDurationId(diffMinutes)}`,
        sublabel: formatDateIndo(sla.due_time),
        badgeClass: "bg-cyan-500/10 text-cyan-700 dark:text-cyan-400",
        kind: "normal",
    };
};

/*
|--------------------------------------------------------------------------
| Format Date
|--------------------------------------------------------------------------
*/
</script>

<template>
    <div class="flex flex-col w-full gap-y-6 pb-32">
        <Head title="Master tickets" />

        <!-- Breadcrumb -->
        <BreadcrumbHeader :items="items" />

        <!-- Banner -->
        <Banner
            :title="pageSettings.banner.title"
            :sub-title="pageSettings.banner.subtitle"
        />

        <!-- STATISTIK -->
        <div
            class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6"
        >
            <!-- TOTAL TIKET -->
            <CardStat
                :data="{
                    title: 'Total Tiket',
                    icon: IconTicket,
                    background:
                        'bg-gradient-to-r from-blue-400 via-blue-500 to-blue-500',
                    iconBackground: 'bg-blue-600/40 text-white',
                    bars: [20, 35, 25, 50, 65, 85, 100],
                }"
            >
                {{ props.statistics.total }}
            </CardStat>

            <!-- OPEN -->
            <CardStat
                :data="{
                    title: 'Open',
                    icon: IconFolder,
                    background:
                        'bg-gradient-to-r from-sky-400 via-sky-500 to-sky-500',
                    iconBackground: 'bg-sky-600/40 text-white',
                    percentage: getPercentage(props.statistics.open),
                }"
            >
                {{ props.statistics.open }}
            </CardStat>

            <!-- IN PROGRESS -->
            <CardStat
                :data="{
                    title: 'In Progress',
                    icon: IconRefresh,
                    background:
                        'bg-gradient-to-r from-amber-400 via-amber-500 to-amber-500',
                    iconBackground: 'bg-amber-600/40 text-white',
                    percentage: getPercentage(props.statistics.in_progress),
                }"
            >
                {{ props.statistics.in_progress }}
            </CardStat>

            <!-- PENDING -->
            <CardStat
                :data="{
                    title: 'Pending',
                    icon: IconClock,
                    background:
                        'bg-gradient-to-r from-orange-400 via-orange-500 to-orange-500',
                    iconBackground: 'bg-orange-600/40 text-white',
                    percentage: getPercentage(props.statistics.pending),
                }"
            >
                {{ props.statistics.pending }}
            </CardStat>

            <!-- RESOLVED -->
            <CardStat
                :data="{
                    title: 'Resolved',
                    icon: IconCircleCheck,
                    background:
                        'bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-500',
                    iconBackground: 'bg-emerald-600/40 text-white',
                    percentage: getPercentage(props.statistics.resolved),
                }"
            >
                {{ props.statistics.resolved }}
            </CardStat>

            <!-- CLOSED -->
            <CardStat
                :data="{
                    title: 'Closed',
                    icon: IconLock,
                    background:
                        'bg-gradient-to-r from-gray-400 via-gray-500 to-gray-500',
                    iconBackground: 'bg-gray-600/40 text-white',
                    percentage: getPercentage(props.statistics.closed),
                }"
            >
                {{ props.statistics.closed }}
            </CardStat>
        </div>

        <!-- Table -->
        <Card class="overflow-hidden">
            <!-- Header -->
            <CardHeader class="p-0">
                <div
                    class="flex flex-col items-start justify-between p-4 gap-y-4 lg:flex-row lg:items-center"
                >
                    <HeaderTitle
                        :title="pageSettings.title"
                        :sub-title="pageSettings.subtitle"
                        :icon="IconCategory"
                    />

                    <Button v-if="can('tickets.create')" variant="cyan" size="xl" @click="openCreateModal">
                        <IconPlus class="size-4" />
                        {{ pageSettings.create }}
                    </Button>
                </div>

                <!-- Filter -->
                <Filter
                    v-model:params="params"
                    :state="state"
                    route-name="tickets.index"
                    :only="['tickets', 'state']"
                >
                    <div
                        class="flex items-center gap-1 rounded-lg border bg-muted/40 p-1"
                        title="EDF mengurutkan tiket aktif berdasarkan tenggat SLA paling dekat terlebih dahulu"
                    >
                        <Button
                            type="button"
                            size="sm"
                            :variant="isEdfMode ? 'cyan' : 'ghost'"
                            class="h-8 gap-1.5 text-xs font-medium"
                            @click="switchSortMode('edf')"
                        >
                            <IconClock class="size-3.5" />
                            Antrean EDF
                        </Button>
                        <Button
                            type="button"
                            size="sm"
                            :variant="!isEdfMode ? 'secondary' : 'ghost'"
                            class="h-8 gap-1.5 text-xs font-medium"
                            @click="switchSortMode('latest')"
                        >
                            <IconArrowsDownUp class="size-3.5" />
                            Terbaru
                        </Button>
                    </div>
                </Filter>

                <ShowFilter :params="params" />
            </CardHeader>

            <!-- Content -->
            <!-- Content -->
            <CardContent
                class="p-0 [&_td]:whitespace-nowrap [&_td]:px-6 [&_th]:px-6"
            >
                <!-- Empty State -->
                <EmptyState
                    v-if="tickets.length === 0"
                    :icon="IconTicket"
                    title="Belum Ada Tiket"
                    subtitle="Belum ada tiket layanan IT yang tercatat."
                />

                <!-- Ticket Table -->
                <div v-else class="w-full overflow-x-auto">
                    <Table class="w-full">
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-12"> # </TableHead>

                                <!-- Ticket Number -->
                                <TableHead>
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group"
                                        @click="onSortTable('ticket_number')"
                                    >
                                        No. Tiket
                                        <IconArrowsDownUp class="ml-2 size-4" />
                                    </Button>
                                </TableHead>

                                <!-- Title -->
                                <TableHead>
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group"
                                        @click="onSortTable('title')"
                                    >
                                        Judul Tiket
                                        <IconArrowsDownUp class="ml-2 size-4" />
                                    </Button>
                                </TableHead>

                                <!-- Type -->
                                <TableHead> Jenis </TableHead>

                                <!-- Category -->
                                <TableHead> Kategori </TableHead>

                                <!-- Priority -->
                                <TableHead>
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group"
                                        @click="onSortTable('priority')"
                                    >
                                        Prioritas
                                        <IconArrowsDownUp class="ml-2 size-4" />
                                    </Button>
                                </TableHead>

                                <!-- Status -->
                                <TableHead>
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group"
                                        @click="onSortTable('status')"
                                    >
                                        Status
                                        <IconArrowsDownUp class="ml-2 size-4" />
                                    </Button>
                                </TableHead>

                                <!-- SLA Deadline (EDF) -->
                                <TableHead>
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group"
                                        :class="
                                            isEdfMode
                                                ? 'text-cyan-600 dark:text-cyan-400'
                                                : ''
                                        "
                                        @click="switchSortMode('edf')"
                                    >
                                        Tenggat SLA
                                        <IconClock class="ml-2 size-4" />
                                    </Button>
                                </TableHead>

                                <!-- Reporter -->
                                <TableHead> Pelapor </TableHead>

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
                                v-for="(ticket, index) in tickets"
                                :key="ticket.id"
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

                                <!-- Ticket Number -->
                                <TableCell class="font-medium">
                                    <span
                                        class="inline-flex rounded-md bg-cyan-500/10 px-2.5 py-1 text-xs font-semibold text-cyan-600 dark:text-cyan-400"
                                    >
                                        {{ ticket.ticket_number }}
                                    </span>
                                </TableCell>

                                <!-- Title -->
                                <TableCell>
                                    <div
                                        class="min-w-48 max-w-72 whitespace-normal"
                                    >
                                        <span class="font-medium">
                                            {{ ticket.title }}
                                        </span>
                                    </div>
                                </TableCell>

                                <!-- Type -->
                                <TableCell>
                                    <span
                                        class="inline-flex rounded-md px-2.5 py-1 text-xs font-semibold"
                                        :class="
                                            ticket.ticket_type === 'incident'
                                                ? 'bg-blue-500/10 text-blue-600 dark:text-blue-400'
                                                : 'bg-violet-500/10 text-violet-600 dark:text-violet-400'
                                        "
                                    >
                                        {{
                                            ticket.ticket_type === "incident"
                                                ? "Incident"
                                                : "Service Request"
                                        }}
                                    </span>
                                </TableCell>

                                <!-- Category -->
                                <TableCell>
                                    {{ ticket.category?.name || "-" }}
                                </TableCell>

                                <!-- Priority -->
                                <TableCell>
                                    <span
                                        class="inline-flex min-w-20 items-center justify-center rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="{
                                            'bg-red-500/10 text-red-600 dark:text-red-400':
                                                ticket.priority ===
                                                    'critical' ||
                                                ticket.priority === 'high',

                                            'bg-amber-500/10 text-amber-600 dark:text-amber-400':
                                                ticket.priority === 'medium',

                                            'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400':
                                                ticket.priority === 'low',

                                            'bg-muted text-muted-foreground':
                                                !ticket.priority,
                                        }"
                                    >
                                        {{
                                            ticket.priority
                                                ? ticket.priority
                                                      .charAt(0)
                                                      .toUpperCase() +
                                                  ticket.priority.slice(1)
                                                : "Belum ditentukan"
                                        }}
                                    </span>
                                </TableCell>

                                <!-- Status -->
                                <TableCell>
                                    <span
                                        class="inline-flex min-w-24 items-center justify-center rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="{
                                            'bg-blue-500/10 text-blue-600 dark:text-blue-400':
                                                ticket.status === 'open',

                                            'bg-amber-500/10 text-amber-600 dark:text-amber-400':
                                                ticket.status ===
                                                    'in_progress' ||
                                                ticket.status === 'pending',

                                            'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400':
                                                ticket.status === 'resolved',

                                            'bg-gray-500/10 text-gray-600 dark:text-gray-400':
                                                ticket.status === 'closed',
                                        }"
                                    >
                                        {{
                                            {
                                                open: "Open",
                                                in_progress: "In Progress",
                                                pending: "Pending",
                                                resolved: "Resolved",
                                                closed: "Closed",
                                            }[ticket.status] || ticket.status
                                        }}
                                    </span>
                                </TableCell>

                                <!-- SLA Deadline (EDF) -->
                                <TableCell>
                                    <div class="flex flex-col gap-0.5">
                                        <span
                                            class="inline-flex w-fit items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                            :class="
                                                getSlaBadge(ticket).badgeClass
                                            "
                                        >
                                            <IconAlertTriangle
                                                v-if="
                                                    getSlaBadge(ticket).kind ===
                                                        'overdue' ||
                                                    getSlaBadge(ticket).kind ===
                                                        'critical'
                                                "
                                                class="size-3.5"
                                            />
                                            <IconPlayerPause
                                                v-else-if="
                                                    getSlaBadge(ticket).kind ===
                                                    'paused'
                                                "
                                                class="size-3.5"
                                            />
                                            <IconCircleCheck
                                                v-else-if="
                                                    getSlaBadge(ticket).kind ===
                                                    'done_ok'
                                                "
                                                class="size-3.5"
                                            />
                                            <IconClock v-else class="size-3.5" />
                                            {{ getSlaBadge(ticket).label }}
                                        </span>
                                        <span
                                            v-if="getSlaBadge(ticket).sublabel"
                                            class="text-[11px] text-muted-foreground"
                                        >
                                            {{ getSlaBadge(ticket).sublabel }}
                                        </span>
                                    </div>
                                </TableCell>

                                <!-- Reporter -->
                                <TableCell>
                                    {{ ticket.user?.name || "-" }}
                                </TableCell>

                                <!-- Created At -->
                                <TableCell>
                                    {{ formatDateIndo(ticket.created_at) }}
                                </TableCell>

                                <!-- Actions -->
                                <TableCell>
                                    <div
                                        class="flex items-center justify-center"
                                    >
                                        <DropdownMenu>
                                            <!-- Tombol titik tiga -->
                                            <DropdownMenuTrigger as-child>
                                                <Button
                                                    type="button"
                                                    variant="ghost"
                                                    size="icon"
                                                    class="size-9 rounded-lg"
                                                    title="Menu aksi"
                                                >
                                                    <IconDotsVertical
                                                        class="size-5"
                                                    />
                                                </Button>
                                            </DropdownMenuTrigger>

                                            <!-- Dropdown Menu -->
                                            <DropdownMenuContent
                                                align="end"
                                                class="w-40"
                                            >
                                                <!-- Detail -->
                                                <DropdownMenuItem
                                                    @select="
                                                        openShowTicket(ticket)
                                                    "
                                                    class="cursor-pointer"
                                                >
                                                    <IconEye
                                                        class="mr-2 size-4 text-cyan-500"
                                                    />
                                                    Detail
                                                </DropdownMenuItem>

                                                <!-- Edit -->
                                                <DropdownMenuItem
                                                    v-if="can('tickets.update')"
                                                    @select="
                                                        openEditModal(ticket)
                                                    "
                                                    class="cursor-pointer"
                                                >
                                                    <IconPencil
                                                        class="mr-2 size-4 text-blue-500"
                                                    />
                                                    Edit
                                                </DropdownMenuItem>

                                                <DropdownMenuSeparator v-if="can('tickets.delete')" />

                                                <!-- Hapus -->
                                                <AlertAction
                                                    v-if="can('tickets.delete')"
                                                    :action="
                                                        () =>
                                                            deleteAction(
                                                                route(
                                                                    'tickets.destroy',
                                                                    ticket.id,
                                                                ),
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

            <!-- Pagination -->
            <CardFooter
                v-if="tickets.length > 0"
                class="flex flex-col items-center justify-between w-full py-3 border-t gap-y-2 lg:flex-row"
            >
                <p class="text-sm text-muted-foreground">
                    Menampilkan
                    <span class="font-medium text-cyan-600">
                        {{ meta.from ?? 0 }}
                    </span>
                    dari
                    <span class="font-medium">
                        {{ meta.total ?? 0 }}
                    </span>
                    Tiket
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

        <!-- Create / Edit Ticket Modal -->
        <CreateModalTicket
            v-model:open="openModal"
            :mode="modalMode"
            :ticket="selectedTicket"
            :categories="props.categories"
            :user-assets="props.userAssets"
            :company-assets="props.companyAssets"
        />
    </div>
</template>

<script setup>
import { reactive, ref, computed } from "vue";
import { Head, router } from "@inertiajs/vue3";

import AppLayout from "@/Layouts/AppLayout.vue";
import Banner from "@/Components/Banner.vue";
import BreadcrumbHeader from "@/Components/BreadcrumbHeader.vue";
import HeaderTitle from "@/Components/HeaderTitle.vue";
import Filter from "@/Components/Datatable/Filter.vue";
import ShowFilter from "@/Components/Datatable/ShowFilter.vue";
import EmptyState from "@/Components/EmptyState.vue";
import PaginationTable from "@/Components/Datatable/PaginationTable.vue";
import AlertAction from "@/Components/AlertAction.vue";
import CardStat from "@/Components/CardStat.vue";

import { Button } from "@/Components/ui/button";
import { Card, CardHeader, CardContent, CardFooter } from "@/Components/ui/card";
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
    IconTruckDelivery,
    IconPlus,
    IconArrowsDownUp,
    IconDotsVertical,
    IconEye,
    IconPencil,
    IconShieldCheck,
    IconTrash,
    IconTicket,
    IconClock,
    IconCircleCheck,
    IconCircleX,
} from "@tabler/icons-vue";

import { deleteAction } from "@/lib/utils";
import { can } from "@/lib/permissions";
import CreateModal from "./Create.vue";
import ApprovalModal from "./ApprovalModal.vue";
import DetailModal from "./DetailModal.vue";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    procurements: {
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
            pending: 0,
            approved: 0,
            rejected: 0,
        }),
    },
    tickets: {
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

const procurementsList = computed(() => {
    return Array.isArray(props.procurements)
        ? props.procurements
        : (props.procurements?.data ?? []);
});

const meta = computed(() => props.procurements?.meta ?? {});
const links = computed(() => props.procurements?.links ?? []);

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

    router.get(route("procurement-requests.index"), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ["procurements", "state"],
    });
};

// Modal States
const showCreateModal = ref(false);
const showApprovalModal = ref(false);
const showDetailModal = ref(false);
const selectedProcurement = ref(null);

const openCreateModal = (procurement = null) => {
    selectedProcurement.value = procurement;
    showCreateModal.value = true;
};

const openApprovalModal = (procurement) => {
    selectedProcurement.value = procurement;
    showApprovalModal.value = true;
};

const openDetailModal = (procurement) => {
    selectedProcurement.value = procurement;
    showDetailModal.value = true;
};

const getPercentage = (value) => {
    const total = props.statistics.total;
    if (!total) return "0.0";
    return ((value / total) * 100).toFixed(1);
};
</script>

<template>
    <div class="flex w-full flex-col gap-y-6 pb-32">
        <Head title="Pengadaan & Persetujuan (Procurement & Approval)" />

        <!-- Breadcrumb -->
        <BreadcrumbHeader :items="props.items" />

        <!-- Banner (Persis seperti di Halaman Asset Management) -->
        <Banner
            :title="props.pageSettings.banner?.title || 'Pengadaan & Persetujuan Aset IT'"
            :sub-title="props.pageSettings.banner?.subtitle || 'Kelola pengajuan kebutuhan perangkat IT dan verifikasi persetujuan pimpinan.'"
        />

        <!-- KPI Statistics Cards (4 Cards) -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <!-- 1. TOTAL PERMINTAAN -->
            <CardStat
                :data="{
                    title: 'Total Pengadaan',
                    icon: IconTruckDelivery,
                    background: 'bg-gradient-to-r from-cyan-500 to-blue-600',
                    iconBackground: 'bg-cyan-600/40 text-white',
                    bars: [20, 35, 25, 50, 65, 85, 100],
                }"
            >
                {{ props.statistics.total }}
            </CardStat>

            <!-- 2. MENUNGGU PERSETUJUAN -->
            <CardStat
                :data="{
                    title: 'Menunggu Approval',
                    icon: IconClock,
                    background: 'bg-gradient-to-r from-amber-400 via-amber-500 to-amber-500',
                    iconBackground: 'bg-amber-600/40 text-white',
                    percentage: getPercentage(props.statistics.pending),
                }"
            >
                {{ props.statistics.pending }}
            </CardStat>

            <!-- 3. DISETUJUI PENGADAAN -->
            <CardStat
                :data="{
                    title: 'Disetujui Pengadaan',
                    icon: IconCircleCheck,
                    background: 'bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-500',
                    iconBackground: 'bg-emerald-600/40 text-white',
                    percentage: getPercentage(props.statistics.approved),
                }"
            >
                {{ props.statistics.approved }}
            </CardStat>

            <!-- 4. DITOLAK PENGADAAN -->
            <CardStat
                :data="{
                    title: 'Ditolak Pengadaan',
                    icon: IconCircleX,
                    background: 'bg-gradient-to-r from-rose-400 via-rose-500 to-rose-500',
                    iconBackground: 'bg-rose-600/40 text-white',
                    percentage: getPercentage(props.statistics.rejected),
                }"
            >
                {{ props.statistics.rejected }}
            </CardStat>
        </div>

        <!-- Main Card (Persis struktur Card Asset/Index.vue) -->
        <Card class="overflow-hidden">
            <CardHeader class="p-0">
                <!-- Header Title & Action Button -->
                <div
                    class="flex flex-col items-start justify-between gap-y-4 p-4 lg:flex-row lg:items-center"
                >
                    <HeaderTitle
                        :title="props.pageSettings.title"
                        :sub-title="props.pageSettings.subtitle"
                        :icon="IconTruckDelivery"
                    />

                    <!-- Tombol Tambah Permintaan (Variant Cyan Size XL seperti Tambah Aset) -->
                    <Button
                        v-if="can('procurements.create')"
                        variant="cyan"
                        size="xl"
                        @click="openCreateModal()"
                    >
                        <IconPlus class="size-4" />
                        Ajukan Permintaan Baru
                    </Button>
                </div>
            </CardHeader>

            <!-- Filter Area (Persis AssetTab.vue) -->
            <div class="px-4">
                <Filter
                    v-model:params="params"
                    :state="state"
                    route-name="procurement-requests.index"
                    :only="['procurements', 'state']"
                />

                <ShowFilter :params="params" />
            </div>

            <!-- Content Table (Persis Styling & Behavior AssetTab.vue) -->
            <CardContent class="p-0 [&_td]:whitespace-nowrap [&_td]:px-6 [&_th]:px-6">
                <!-- Empty State jika belum ada data -->
                <EmptyState
                    v-if="procurementsList.length === 0"
                    :icon="IconTruckDelivery"
                    title="Belum Ada Permintaan Pengadaan"
                    subtitle="Belum ada data pengajuan kebutuhan perangkat IT yang tercatat dalam sistem."
                />

                <!-- Tabel Data Pengadaan (Persis AssetTab) -->
                <div v-else class="w-full overflow-x-auto">
                    <Table class="w-full">
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-12">#</TableHead>

                                <TableHead>
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group px-0 font-bold hover:bg-transparent text-foreground"
                                        @click="onSortTable('request_number')"
                                    >
                                        No. Permintaan
                                        <IconArrowsDownUp class="ml-2 size-4 text-muted-foreground group-hover:text-foreground" />
                                    </Button>
                                </TableHead>

                                <TableHead>
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group px-0 font-bold hover:bg-transparent text-foreground"
                                        @click="onSortTable('title')"
                                    >
                                        Kebutuhan Perangkat
                                        <IconArrowsDownUp class="ml-2 size-4 text-muted-foreground group-hover:text-foreground" />
                                    </Button>
                                </TableHead>

                                <TableHead class="font-bold text-foreground">Rujukan Tiket</TableHead>

                                <TableHead class="font-bold text-foreground">Pemohon</TableHead>

                                <TableHead class="font-bold text-foreground text-center">
                                    <Button
                                        variant="ghost"
                                        class="inline-flex group px-0 font-bold hover:bg-transparent text-foreground"
                                        @click="onSortTable('status')"
                                    >
                                        Status Approval
                                        <IconArrowsDownUp class="ml-2 size-4 text-muted-foreground group-hover:text-foreground" />
                                    </Button>
                                </TableHead>

                                <TableHead class="font-bold text-foreground">Verifikasi Pimpinan</TableHead>

                                <TableHead class="text-center font-bold text-foreground">Aksi</TableHead>
                            </TableRow>
                        </TableHeader>

                        <TableBody>
                            <TableRow
                                v-for="(item, index) in procurementsList"
                                :key="item.id"
                                class="hover:bg-muted/40 transition-colors"
                            >
                                <!-- Nomor urut -->
                                <TableCell class="text-xs font-medium text-muted-foreground">
                                    {{
                                        index +
                                        1 +
                                        ((meta.current_page ?? 1) - 1) *
                                            (meta.per_page ?? 10)
                                    }}
                                </TableCell>

                                <!-- No Permintaan (Kode Cyan Monospace persis Kode Aset) -->
                                <TableCell class="font-medium">
                                    <span
                                        class="inline-flex rounded-md bg-cyan-500/10 px-2.5 py-1 text-xs font-semibold text-cyan-600 dark:text-cyan-400 font-mono"
                                    >
                                        {{ item.request_number }}
                                    </span>
                                </TableCell>

                                <!-- Kebutuhan Perangkat / Judul (Persis Nama Aset) -->
                                <TableCell>
                                    <div class="min-w-40 max-w-72 whitespace-normal">
                                        <span class="font-medium text-foreground block">
                                            {{ item.title }}
                                        </span>
                                        <span v-if="item.description" class="text-xs text-muted-foreground line-clamp-1 block">
                                            {{ item.description }}
                                        </span>
                                    </div>
                                </TableCell>

                                <!-- Rujukan Tiket Helpdesk -->
                                <TableCell>
                                    <div v-if="item.ticket" class="flex flex-col">
                                        <span class="font-mono text-xs font-semibold text-cyan-600 dark:text-cyan-400">
                                            [{{ item.ticket.ticket_number }}]
                                        </span>
                                        <span class="text-xs text-muted-foreground line-clamp-1 max-w-[180px]">
                                            {{ item.ticket.title }}
                                        </span>
                                    </div>
                                    <span v-else class="text-xs text-muted-foreground italic">
                                        Pengajuan Mandiri (Divisi)
                                    </span>
                                </TableCell>

                                <!-- Pemohon -->
                                <TableCell>
                                    <div class="flex flex-col">
                                        <span class="font-medium text-foreground">
                                            {{ item.requested_by?.name || "-" }}
                                        </span>
                                        <span class="text-xs text-muted-foreground">
                                            {{ item.created_at_formatted }}
                                        </span>
                                    </div>
                                </TableCell>

                                <!-- Status Approval (Pill persis Status Aset di AssetTab) -->
                                <TableCell class="text-center">
                                    <span
                                        class="inline-flex min-w-28 items-center justify-center rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="{
                                            'bg-amber-500/10 text-amber-600 dark:text-amber-400':
                                                item.status === 'pending',
                                            'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400':
                                                item.status === 'approved',
                                            'bg-red-500/10 text-red-600 dark:text-red-400':
                                                item.status === 'rejected',
                                        }"
                                    >
                                        {{
                                            {
                                                pending: "Menunggu Approval",
                                                approved: "Disetujui Pengadaan",
                                                rejected: "Ditolak Pengadaan",
                                            }[item.status] || item.status
                                        }}
                                    </span>
                                </TableCell>

                                <!-- Verifikasi Pimpinan -->
                                <TableCell>
                                    <div v-if="item.latest_approval" class="flex flex-col text-xs max-w-[180px]">
                                        <div class="flex items-center gap-1 font-semibold text-foreground">
                                            <IconShieldCheck class="size-3.5 text-cyan-600" />
                                            <span>{{ item.latest_approval.approver?.name || "-" }}</span>
                                        </div>
                                        <span class="text-[11px] text-muted-foreground">
                                            {{ item.latest_approval.approved_at }}
                                        </span>
                                        <span v-if="item.latest_approval.note" class="text-[11px] italic text-slate-500 truncate" :title="item.latest_approval.note">
                                            &ldquo;{{ item.latest_approval.note }}&rdquo;
                                        </span>
                                    </div>
                                    <span v-else class="text-xs text-muted-foreground italic">
                                        Belum Diverifikasi
                                    </span>
                                </TableCell>

                                <!-- Aksi (DropdownMenu persis seperti di AssetTab) -->
                                <TableCell>
                                    <div class="flex items-center justify-center gap-1.5">
                                        <!-- Quick Action: Verifikasi jika pending dan punya izin approve -->
                                        <Button
                                            v-if="item.status === 'pending' && can('procurements.approve')"
                                            variant="outline"
                                            size="sm"
                                            class="h-8 px-2.5 text-xs font-semibold text-cyan-700 bg-cyan-50 dark:bg-cyan-950/40 border-cyan-300 dark:border-cyan-800 hover:bg-cyan-100 dark:hover:bg-cyan-900/50"
                                            @click="openApprovalModal(item)"
                                            title="Verifikasi Persetujuan"
                                        >
                                            <IconShieldCheck class="size-3.5 mr-1 text-cyan-600" />
                                            Verifikasi
                                        </Button>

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

                                            <DropdownMenuContent align="end" class="w-44">
                                                <!-- Detail -->
                                                <DropdownMenuItem
                                                    @select="openDetailModal(item)"
                                                    class="cursor-pointer"
                                                >
                                                    <IconEye class="mr-2 size-4 text-cyan-500" />
                                                    Detail
                                                </DropdownMenuItem>

                                                <!-- Verifikasi (Approval) -->
                                                <DropdownMenuItem
                                                    v-if="item.status === 'pending' && can('procurements.approve')"
                                                    @select="openApprovalModal(item)"
                                                    class="cursor-pointer"
                                                >
                                                    <IconShieldCheck class="mr-2 size-4 text-cyan-600" />
                                                    Persetujuan
                                                </DropdownMenuItem>

                                                <!-- Edit -->
                                                <DropdownMenuItem
                                                    v-if="item.status === 'pending' && can('procurements.update')"
                                                    @select="openCreateModal(item)"
                                                    class="cursor-pointer"
                                                >
                                                    <IconPencil class="mr-2 size-4 text-blue-500" />
                                                    Edit
                                                </DropdownMenuItem>

                                                <DropdownMenuSeparator v-if="item.status === 'pending' && can('procurements.delete')" />

                                                <!-- Hapus -->
                                                <AlertAction
                                                    v-if="item.status === 'pending' && can('procurements.delete')"
                                                    :action="() => deleteAction(route('procurement-requests.destroy', item.id))"
                                                >
                                                    <button
                                                        type="button"
                                                        class="flex w-full items-center rounded-sm px-2 py-1.5 text-sm text-red-500 outline-none transition hover:bg-red-500/10"
                                                    >
                                                        <IconTrash class="mr-2 size-4" />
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

            <!-- Pagination (Persis AssetTab.vue) -->
            <CardFooter
                v-if="procurementsList.length > 0"
                class="flex w-full flex-col items-center justify-between gap-y-2 border-t py-3 lg:flex-row"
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
                    pengadaan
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

        <!-- Modals -->
        <CreateModal
            v-model:open="showCreateModal"
            :procurement="selectedProcurement"
            :tickets="props.tickets"
        />

        <ApprovalModal
            v-model:open="showApprovalModal"
            :procurement="selectedProcurement"
        />

        <DetailModal
            v-model:open="showDetailModal"
            :procurement="selectedProcurement"
        />
    </div>
</template>

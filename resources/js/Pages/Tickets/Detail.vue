<script setup>
import { ref, computed } from "vue";
import { Head, router, usePage, useForm } from "@inertiajs/vue3";
import { toast } from "vue-sonner";

import AppLayout from "@/Layouts/AppLayout.vue";
import BreadcrumbHeader from "@/Components/BreadcrumbHeader.vue";
import PageHeader from "@/Components/PageHeader.vue";

import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { Textarea } from "@/Components/ui/textarea";

import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from "@/Components/ui/dialog";

import {
    IconClock,
    IconUserPlus,
    IconCheck,
    IconAlertCircle,
} from "@tabler/icons-vue";

import TicketSummaryHeader from "@/Components/Tickets/TicketSummaryHeader.vue";
import InformationCard from "@/Components/Tickets/InformationCard.vue";
import AttachmentCard from "@/Components/Tickets/AttachmentCard.vue";
import AssignmentCard from "@/Components/Tickets/AssignmentCard.vue";
import HistoryCard from "@/Components/Tickets/HistoryCard.vue";
import StatusPriorityCard from "@/Components/Tickets/StatusPriorityCard.vue";
import CommentCard from "@/Components/Tickets/CommentCard.vue";
import CreateModalTicket from "./Create.vue";
import { flashMessage } from "@/lib/utils";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    ticket: {
        type: Object,
        required: true,
    },
    pageSettings: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        default: () => [],
    },
    technicians: {
        type: Array,
        default: () => [],
    },
    state: {
        type: Object,
        default: () => ({}),
    },
    items: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const auth = computed(() => page.props.auth);

const goBack = () => {
    router.get(route("tickets.index"));
};

/*
|--------------------------------------------------------------------------
| Edit Ticket Modal
|--------------------------------------------------------------------------
*/
const openModal = ref(false);
const openEditModal = () => {
    openModal.value = true;
};

/*
|--------------------------------------------------------------------------
| Status Change Modal
|--------------------------------------------------------------------------
*/
const statusModalOpen = ref(false);
const statusForm = useForm({
    status: props.ticket.status ?? "open",
    notes: "",
});

const openStatusModal = () => {
    statusForm.status = props.ticket.status;
    statusForm.notes = "";
    statusModalOpen.value = true;
};

const submitStatus = () => {
    statusForm.patch(route("tickets.status.update", props.ticket.id), {
        preserveScroll: true,
        onSuccess: (page) => {
            const flash = flashMessage(page);
            if (flash) {
                toast[flash.type ?? "success"](flash.message);
            }
            statusModalOpen.value = false;
        },
    });
};

/*
|--------------------------------------------------------------------------
| Assignment Modal
|--------------------------------------------------------------------------
*/
const assignmentModalOpen = ref(false);
const assignmentForm = useForm({
    technician_id: "",
    assignment_role: "primary",
    notes: "",
});

const openAssignmentModal = () => {
    assignmentForm.reset();
    assignmentForm.assignment_role = "primary";
    assignmentModalOpen.value = true;
};

const submitAssignment = () => {
    assignmentForm.post(route("tickets.assign", props.ticket.id), {
        preserveScroll: true,
        onSuccess: (page) => {
            const flash = flashMessage(page);
            if (flash) {
                toast[flash.type ?? "success"](flash.message);
            }
            assignmentModalOpen.value = false;
        },
    });
};
</script>

<template>
    <div class="flex w-full flex-col gap-y-7 pb-32">
        <Head :title="`Detail Tiket: ${ticket.ticket_number}`" />

        <!-- Breadcrumb -->
        <BreadcrumbHeader :items="items" />

        <!-- Page Header -->
        <PageHeader
            title="Detail Tiket"
            :description="pageSettings.subtitle || 'Lihat informasi lengkap dan perkembangan penanganan tiket IT.'"
            @back="goBack"
        />

        <!-- Ticket Summary Header -->
        <TicketSummaryHeader
            :ticket="ticket"
            @edit="openEditModal"
            @change-status="openStatusModal"
            @add-pic="openAssignmentModal"
        />

        <!-- Main Layout (2 Columns) -->
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-5 items-start">
            <!-- Kolom Kiri: Rincian, Lampiran, & Komentar -->
            <div class="space-y-6 xl:col-span-3">
                <InformationCard :ticket="ticket" />

                <AttachmentCard :attachments="ticket.attachments ?? []" />

                <CommentCard
                    :ticket="ticket"
                    :comments="ticket.comments ?? []"
                    :current-user="auth?.user ?? {}"
                />
            </div>

            <!-- Kolom Kanan: Status & SLA, PIC, & Riwayat -->
            <div class="space-y-6 xl:col-span-2">
                <StatusPriorityCard :ticket="ticket" />

                <AssignmentCard
                    :assignments="ticket.assignments ?? []"
                    @add-pic="openAssignmentModal"
                />

                <HistoryCard :histories="ticket.histories ?? []" />
            </div>
        </div>

        <!-- Edit Ticket Modal -->
        <CreateModalTicket
            v-model:open="openModal"
            mode="edit"
            :ticket="ticket"
            :categories="categories"
        />

        <!-- Ubah Status Dialog -->
        <Dialog :open="statusModalOpen" @update:open="statusModalOpen = $event">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle class="flex items-center gap-2 text-base font-bold text-foreground">
                        <IconClock class="h-5 w-5 text-cyan-600 dark:text-cyan-400" />
                        <span>Perbarui Status Tiket</span>
                    </DialogTitle>
                    <DialogDescription class="text-xs text-muted-foreground">
                        Ubah status tiket #{{ ticket.ticket_number }} untuk memperbarui tahapan penanganan tim IT.
                    </DialogDescription>
                </DialogHeader>

                <form @submit.prevent="submitStatus" class="space-y-4 pt-2">
                    <div class="space-y-1.5">
                        <Label for="status" class="text-xs font-semibold">Pilih Status Baru</Label>
                        <select
                            id="status"
                            v-model="statusForm.status"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                        >
                            <option value="open">Open (Menunggu Ditangani)</option>
                            <option value="in_progress">In Progress (Sedang Dikerjakan)</option>
                            <option value="pending">Pending (Menunggu Respon Karyawan/Vendor)</option>
                            <option value="resolved">Resolved (Telah Diselesaikan Tim IT)</option>
                            <option value="closed">Closed (Tiket Ditutup)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <Label for="status_notes" class="text-xs font-semibold">Catatan Perubahan (Opsional)</Label>
                        <Textarea
                            id="status_notes"
                            v-model="statusForm.notes"
                            placeholder="Tuliskan catatan atau solusi perbaikan..."
                            rows="3"
                            class="text-sm resize-none"
                        />
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t">
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            :disabled="statusForm.processing"
                            @click="statusModalOpen = false"
                        >
                            Batal
                        </Button>
                        <Button
                            type="submit"
                            variant="cyan"
                            size="sm"
                            :disabled="statusForm.processing"
                            class="font-medium"
                        >
                            <IconCheck class="h-4 w-4 mr-1" />
                            {{ statusForm.processing ? "Menyimpan..." : "Simpan Status" }}
                        </Button>
                    </div>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Tugaskan Teknisi Dialog -->
        <Dialog :open="assignmentModalOpen" @update:open="assignmentModalOpen = $event">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle class="flex items-center gap-2 text-base font-bold text-foreground">
                        <IconUserPlus class="h-5 w-5 text-cyan-600 dark:text-cyan-400" />
                        <span>Penugasan Teknisi (PIC)</span>
                    </DialogTitle>
                    <DialogDescription class="text-xs text-muted-foreground">
                        Tugaskan teknisi IT untuk menangani tiket #{{ ticket.ticket_number }}.
                    </DialogDescription>
                </DialogHeader>

                <form @submit.prevent="submitAssignment" class="space-y-4 pt-2">
                    <div class="space-y-1.5">
                        <Label for="technician_id" class="text-xs font-semibold">
                            Pilih Teknisi <span class="text-destructive">*</span>
                        </Label>
                        <select
                            id="technician_id"
                            v-model="assignmentForm.technician_id"
                            required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                        >
                            <option value="" disabled>-- Pilih Teknisi IT --</option>
                            <option
                                v-for="tech in technicians"
                                :key="tech.id"
                                :value="tech.id"
                            >
                                {{ tech.name }} ({{ tech.email }})
                            </option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <Label for="assignment_role" class="text-xs font-semibold">Peran Penugasan</Label>
                        <select
                            id="assignment_role"
                            v-model="assignmentForm.assignment_role"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                        >
                            <option value="primary">PIC Utama (Lead Technician)</option>
                            <option value="supporting">Teknisi Pendukung (Supporting)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <Label for="assign_notes" class="text-xs font-semibold">Instruksi / Catatan Khusus</Label>
                        <Textarea
                            id="assign_notes"
                            v-model="assignmentForm.notes"
                            placeholder="Catatan instruksi pengerjaan untuk teknisi..."
                            rows="3"
                            class="text-sm resize-none"
                        />
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t">
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            :disabled="assignmentForm.processing"
                            @click="assignmentModalOpen = false"
                        >
                            Batal
                        </Button>
                        <Button
                            type="submit"
                            variant="cyan"
                            size="sm"
                            :disabled="assignmentForm.processing || !assignmentForm.technician_id"
                            class="font-medium"
                        >
                            <IconCheck class="h-4 w-4 mr-1" />
                            {{ assignmentForm.processing ? "Menugaskan..." : "Tugaskan Teknisi" }}
                        </Button>
                    </div>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>

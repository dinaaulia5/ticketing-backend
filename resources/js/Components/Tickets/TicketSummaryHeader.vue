<script setup>
import { computed } from "vue";
import { Button } from "@/Components/ui/button";
import {
    IconTicket,
    IconPencil,
    IconClock,
    IconChevronDown,
    IconAlertTriangle,
    IconDeviceLaptop,
    IconUser,
    IconUserPlus,
    IconCopy,
    IconFolder,
} from "@tabler/icons-vue";
import { formatDateIndo } from "@/lib/utils";
import { can } from "@/lib/permissions";
import { toast } from "vue-sonner";

const props = defineProps({
    ticket: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(["edit", "change-status", "add-pic"]);

const copyTicketNumber = () => {
    if (props.ticket?.ticket_number) {
        navigator.clipboard.writeText(props.ticket.ticket_number);
        toast.success(`Nomor tiket ${props.ticket.ticket_number} berhasil disalin!`);
    }
};

const statusMeta = computed(() => {
    const s = props.ticket.status;
    switch (s) {
        case "open":
            return {
                label: "Open / Menunggu",
                class: "bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/40 dark:text-blue-300 dark:border-blue-800",
                dot: "bg-blue-500",
            };
        case "in_progress":
            return {
                label: "Sedang Ditangani",
                class: "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800",
                dot: "bg-amber-500",
            };
        case "pending":
            return {
                label: "Pending",
                class: "bg-orange-50 text-orange-700 border-orange-200 dark:bg-orange-950/40 dark:text-orange-300 dark:border-orange-800",
                dot: "bg-orange-500",
            };
        case "resolved":
            return {
                label: "Terselesaikan",
                class: "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800",
                dot: "bg-emerald-500",
            };
        case "closed":
            return {
                label: "Ditutup",
                class: "bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700",
                dot: "bg-slate-400",
            };
        default:
            return {
                label: s || "Unknown",
                class: "bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300",
                dot: "bg-slate-400",
            };
    }
});
</script>

<template>
    <div class="rounded-2xl border border-slate-200/90 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <!-- Left Info -->
            <div class="flex items-start gap-4 min-w-0">
                <div class="flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500 to-cyan-600 text-white shadow-md shadow-cyan-500/25">
                    <IconTicket class="h-6 w-6 stroke-[2.2]" />
                </div>

                <div class="min-w-0 space-y-2">
                    <!-- Ticket ID & Badges -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-50 font-mono">
                            {{ ticket.ticket_number }}
                        </span>

                        <button
                            type="button"
                            @click="copyTicketNumber"
                            class="text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 transition-colors p-1 rounded-md hover:bg-slate-100 dark:hover:bg-slate-800"
                            title="Salin Nomor Tiket"
                        >
                            <IconCopy class="h-4 w-4" />
                        </button>

                        <!-- Type Badge -->
                        <span
                            v-if="ticket.ticket_type === 'incident'"
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800"
                        >
                            <IconAlertTriangle class="h-3.5 w-3.5" />
                            Incident
                        </span>
                        <span
                            v-else
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-cyan-50 text-cyan-700 border border-cyan-200 dark:bg-cyan-950/40 dark:text-cyan-300 dark:border-cyan-800"
                        >
                            <IconDeviceLaptop class="h-3.5 w-3.5" />
                            Service Request
                        </span>

                        <!-- Status Badge -->
                        <span
                            :class="[
                                'inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold border',
                                statusMeta.class,
                            ]"
                        >
                            <span :class="['h-2 w-2 rounded-full animate-pulse', statusMeta.dot]" />
                            {{ statusMeta.label }}
                        </span>
                    </div>

                    <!-- Requester & Date Meta -->
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs text-slate-500 dark:text-slate-400 pt-0.5">
                        <div class="flex items-center gap-1.5 font-medium text-slate-700 dark:text-slate-200">
                            <IconUser class="h-4 w-4 text-cyan-600 dark:text-cyan-400" />
                            <span>{{ ticket.creator?.name ?? ticket.user?.name ?? "Pengguna" }}</span>
                            <span v-if="ticket.creator?.employee?.nup" class="text-slate-400 dark:text-slate-500 font-normal">
                                (NUP. {{ ticket.creator.employee.nup }})
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <IconClock class="h-4 w-4 text-slate-400" />
                            <span>Dibuat: {{ formatDateIndo(ticket.created_at) }}</span>
                        </div>

                        <div v-if="ticket.category?.name" class="flex items-center gap-1.5">
                            <IconFolder class="h-4 w-4 text-cyan-600 dark:text-cyan-400" />
                            <span>Kategori: <strong class="text-slate-700 dark:text-slate-200">{{ ticket.category.name }}</strong></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Actions -->
            <div
                v-if="can('tickets.update') || can('tickets.assign') || can('tickets.update-status')"
                class="flex flex-wrap items-center gap-2.5 shrink-0 pt-4 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-800"
            >
                <Button
                    v-if="can('tickets.update')"
                    type="button"
                    variant="outline"
                    size="sm"
                    class="h-9 gap-1.5 border-slate-200 dark:border-slate-700 shadow-xs"
                    @click="emit('edit')"
                >
                    <IconPencil class="h-4 w-4 text-cyan-600" />
                    <span>Edit</span>
                </Button>

                <Button
                    v-if="can('tickets.assign')"
                    type="button"
                    variant="outline"
                    size="sm"
                    class="h-9 gap-1.5 border-slate-200 dark:border-slate-700 shadow-xs"
                    @click="emit('add-pic')"
                >
                    <IconUserPlus class="h-4 w-4 text-cyan-600" />
                    <span>Tugaskan PIC</span>
                </Button>

                <Button
                    v-if="can('tickets.update-status')"
                    type="button"
                    variant="cyan"
                    size="sm"
                    class="h-9 gap-1.5 shadow-sm font-medium"
                    @click="emit('change-status')"
                >
                    <IconClock class="h-4 w-4" />
                    <span>Ubah Status</span>
                    <IconChevronDown class="h-3.5 w-3.5 opacity-80" />
                </Button>
            </div>
        </div>
    </div>
</template>
